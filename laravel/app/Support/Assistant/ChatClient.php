<?php

namespace App\Support\Assistant;

use Generator;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Exception\TimeoutException;
use GuzzleHttp\Psr7\Utils;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;
use RuntimeException;

/** Gọi dịch vụ AI theo chuẩn Chat Completions của OpenAI. Nhà cung cấp, khóa và model nằm trong .env (ASSISTANT_*). */
final class ChatClient
{
    /** Giây. Một lần gọi dịch vụ chính, rồi TRIES lần gọi dịch vụ dự phòng cùng các lần chờ ở giữa, mỗi dịch vụ thêm BODY_TIMEOUT, cộng lại phải ngắn hơn phần dư giữa Harness::MAX_SECONDS và Harness::TIME_LIMIT. */
    private const HEADER_TIMEOUT = 60;

    private const TRIES = 3;

    /** Nơi bán lại hay quá tải trong chốc lát và báo số giây cần chờ (Retry-After); lâu hơn mức này thì báo lỗi luôn. */
    private const MAX_WAIT = 10;

    private const BODY_TIMEOUT = 150;

    /** Dịch vụ chính vừa lỗi thì dùng thẳng dịch vụ dự phòng trong ngần này giây, để không phải chờ lỗi lại ở từng bước. */
    private const REST_SECONDS = 60;

    private const BROKEN = 'Kết nối với dịch vụ AI bị ngắt giữa chừng. Hãy thử lại.';

    /**
     * Trả từng đoạn chữ ngay khi nhận được; chuỗi rỗng nghĩa là vẫn đang chờ.
     * Giá trị return: các lệnh gọi công cụ, hoặc câu báo lỗi cho người dùng.
     * Dịch vụ chính luôn được gọi trước; dịch vụ dự phòng (trả phí) chỉ dùng khi dịch vụ chính lỗi mà chưa trả lời chữ nào.
     *
     * @return Generator<int, string, void, array{calls: list<array>, error: ?string}>
     */
    public function stream(array $messages, array $tools): Generator
    {
        $main = config('services.assistant');
        if (! $main['key']) {
            return $this->failed('Trợ lý chưa được bật. Hãy báo người quản trị website.');
        }
        $backup = $main['backup'] ?? null;
        if (! ($backup['key'] ?? null)) {
            return yield from $this->ask($main, $messages, $tools, self::TRIES);
        }

        if (! Cache::has('assistant-main-resting')) {
            $answer = $this->ask($main, $messages, $tools, 1);
            $said = false;
            foreach ($answer as $piece) {
                $said = $said || $piece !== '';
                yield $piece;
            }
            $result = $answer->getReturn();
            if ($said || ! ($result['down'] ?? false)) {
                return $result;
            }
            Cache::put('assistant-main-resting', true, self::REST_SECONDS);
            Log::warning('Trợ lý: dịch vụ AI chính lỗi, chuyển sang dịch vụ dự phòng.');
        }

        return yield from $this->ask($backup, $messages, $tools, self::TRIES);
    }

    /** Hỏi một dịch vụ. `down` trong kết quả nghĩa là lỗi ở dịch vụ, nên hỏi nơi khác có thể được. */
    private function ask(array $config, array $messages, array $tools, int $tries): Generator
    {
        try {
            $response = $this->send($config, $messages, $tools, $tries);
        } catch (ConnectionException|GuzzleException) {
            // Nội dung lỗi có địa chỉ của nhà cung cấp nên không ghi lại.
            Log::warning('Trợ lý: không kết nối được dịch vụ AI.');

            return $this->failed('Không kết nối được dịch vụ AI. Hãy thử lại sau ít phút.', down: true);
        }

        if (! $response->successful()) {
            return $this->refused($response->status(), rescue(fn () => $response->toPsrResponse()->getBody()->read(4096), '', false));
        }

        $calls = [];
        $finish = null;
        foreach ($this->lines($response) as $line) {
            // Đã trả lời xong mà nơi gửi không đóng kết nối.
            if ($line === null && $finish) {
                break;
            }
            $data = str_starts_with((string) $line, 'data:') ? trim(substr($line, 5)) : '';
            if ($data === '[DONE]') {
                break;
            }
            $event = json_decode($data, true);
            if (isset($event['error'])) {
                return $this->refused((int) ($event['error']['code'] ?? $event['error']['status'] ?? 0), $data);
            }
            $choice = $event['choices'][0] ?? [];
            $delta = $choice['delta'] ?? $choice['message'] ?? [];
            $finish = ($choice['finish_reason'] ?? null) ?: $finish;
            $this->collect($calls, $delta['tool_calls'] ?? []);
            yield (string) ($delta['content'] ?? '');
        }

        return match ($finish) {
            'stop', 'tool_calls' => ['calls' => $this->finished($calls), 'error' => null],
            'length' => $this->failed('Câu trả lời dài quá nên bị cắt. Hãy chia thành từng việc nhỏ hơn.'),
            'content_filter' => $this->failed('Dịch vụ AI từ chối trả lời nội dung này. Hãy viết lại yêu cầu theo cách khác.'),
            default => $this->failed(self::BROKEN, down: true),
        };
    }

    private function send(array $config, array $messages, array $tools, int $tries): Response
    {
        return Http::withToken($config['key'])->accept('text/event-stream')
            ->withoutRedirecting()
            ->withOptions(['stream' => true, 'read_timeout' => self::HEADER_TIMEOUT, 'stream_factory' => $this->impatientStreams()])->timeout(self::HEADER_TIMEOUT)
            ->retry($tries, fn (int $attempt, $e) => $this->waitSeconds($e) * 1000, fn ($e) => $this->waitSeconds($e) !== null, throw: false)
            ->withBody(json_encode([
                'model' => $config['model'],
                'messages' => $messages,
                'stream' => true,
                'stream_options' => ['include_usage' => true],
                'tools' => array_map(fn (array $tool) => ['type' => 'function', 'function' => [
                    'name' => $tool['name'], 'description' => $tool['description'], 'parameters' => $tool['inputSchema'],
                ]], $tools),
                'tool_choice' => 'auto',
                'reasoning_effort' => 'medium',
            ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
            ->post(rtrim($config['base_url'], '/').'/chat/completions');
    }

    /** Số giây chờ trước khi gọi lại; null nghĩa là không nên gọi lại. */
    private function waitSeconds(mixed $e): ?int
    {
        if (! $e instanceof RequestException || ! in_array($e->response->status(), [429, 502, 503, 504], true)) {
            return null;
        }
        $seconds = max(1, (int) $e->response->header('Retry-After'));

        return $seconds <= self::MAX_WAIT ? $seconds : null;
    }

    /** Từng dòng có nội dung của câu trả lời, ngay khi đến; null nghĩa là vẫn đang chờ. */
    private function lines(Response $response): Generator
    {
        // Có nơi trả cả câu trả lời bằng một JSON dù đã yêu cầu trả dần.
        $isJson = str_contains($response->header('Content-Type'), 'json');
        $body = $response->toPsrResponse()->getBody();
        $buffer = $isJson ? 'data:' : '';
        $started = time();
        while (time() - $started < self::BODY_TIMEOUT) {
            try {
                if ($body->eof()) {
                    break;
                }
                $chunk = $body->read(8192);
            } catch (TimeoutException) {
                $chunk = '';
            } catch (RuntimeException) {
                return;
            }
            if ($chunk === '') {
                yield null;
            }
            $buffer .= $chunk;
            if (! $isJson) {
                $lines = explode("\n", $buffer);
                $buffer = array_pop($lines);
                yield from array_filter($lines, fn (string $line) => trim($line) !== '');
            }
        }
        yield $buffer;
    }

    /** Chờ từng quãng 3 giây khi đọc nội dung, để biết người dùng đã bấm dừng trong lúc AI còn suy nghĩ. `read_timeout` thì tính cả lúc chờ phản hồi đầu tiên. */
    private function impatientStreams(): StreamFactoryInterface
    {
        return new class implements StreamFactoryInterface
        {
            public function createStream(string $content = ''): StreamInterface
            {
                return Utils::streamFor($content);
            }

            public function createStreamFromFile(string $filename, string $mode = 'r'): StreamInterface
            {
                return Utils::streamFor(Utils::tryFopen($filename, $mode));
            }

            public function createStreamFromResource($resource): StreamInterface
            {
                stream_set_timeout($resource, 3);

                return Utils::streamFor($resource);
            }
        };
    }

    /** Một lệnh gọi đến thành nhiều mảnh: mã và tên thường chỉ có ở mảnh đầu, tham số nối dần. */
    private function collect(array &$calls, array $pieces): void
    {
        foreach ($pieces as $position => $piece) {
            $call = &$calls[$piece['index'] ?? $position];
            $call ??= ['id' => '', 'name' => '', 'arguments' => ''];
            $call['id'] = ($piece['id'] ?? '') ?: $call['id'];
            $call['name'] .= $piece['function']['name'] ?? '';
            $call['arguments'] .= $piece['function']['arguments'] ?? '';
            unset($call);
        }
    }

    private function finished(array $calls): array
    {
        ksort($calls);

        return array_values(array_map(fn (array $call) => ['id' => $call['id'], 'type' => 'function', 'function' => [
            'name' => $call['name'], 'arguments' => trim($call['arguments']) === '' ? '{}' : $call['arguments'],
        ]], array_filter($calls, fn (array $call) => $call['name'] !== '')));
    }

    /** Chỉ dùng nội dung lỗi để nhận ra trường hợp hết tiền; không hiện và không ghi lại vì có thể chứa địa chỉ hoặc khóa. */
    private function refused(int $status, string $body): array
    {
        Log::warning('Trợ lý: dịch vụ AI báo lỗi.', ['status' => $status]);

        return $this->failed(match (true) {
            $status === 402, stripos($body, 'insufficient') !== false => 'Tài khoản dịch vụ AI đã hết tiền. Hãy báo người quản trị website.',
            $status === 429 => 'Dịch vụ AI đang nhận quá nhiều yêu cầu. Hãy thử lại sau một phút.',
            in_array($status, [400, 413, 422], true) => 'Dịch vụ AI không nhận yêu cầu này. Hãy bấm “Cuộc trò chuyện mới” rồi thử lại.',
            $status >= 300 && $status < 500 && $status !== 408 => 'Trợ lý chưa được cài đặt đúng. Hãy báo người quản trị website.',
            default => 'Dịch vụ AI đang gặp sự cố. Hãy thử lại sau ít phút.',
        }, down: true);
    }

    private function failed(string $message, bool $down = false): array
    {
        return ['calls' => [], 'error' => $message, 'down' => $down];
    }
}
