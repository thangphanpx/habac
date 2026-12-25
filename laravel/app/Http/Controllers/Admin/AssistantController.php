<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Assistant\Harness;
use App\Support\ImageUpload;
use Generator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssistantController extends Controller
{
    public function __construct(private Harness $harness) {}

    public function show(Request $request): JsonResponse
    {
        return response()->json($this->harness->show($request->user()))->header('Cache-Control', 'no-store');
    }

    public function send(Request $request): StreamedResponse
    {
        $data = $request->validate([
            'message' => ['required_without:photos', 'nullable', 'string', 'max:2000'],
            'photos' => ['array', 'max:5'],
            'photos.*' => ImageUpload::RULES,
            'page' => ['nullable', 'string', 'max:300'],
        ], [
            'message.required_without' => 'Hãy nhập việc cần làm.',
            'message.max' => 'Mỗi lần nhắn tối đa 2000 ký tự.',
            'photos.max' => 'Mỗi lần gửi tối đa 5 ảnh.',
        ] + ImageUpload::messages('photos.*'));

        return $this->stream($this->harness->send($request->user(), $data['message'] ?? '', $data['photos'] ?? [], $data['page'] ?? '/admin'));
    }

    public function decide(Request $request): StreamedResponse
    {
        $data = $request->validate(['decisions' => ['present', 'array']]);

        return $this->stream($this->harness->decide($request->user(), $data['decisions']));
    }

    public function destroy(Request $request): Response|JsonResponse
    {
        return $this->harness->reset($request->user())
            ? response()->noContent()
            : response()->json(['message' => 'Trợ lý đang làm dở một việc. Hãy đợi xong rồi thử lại.'], 409);
    }

    public function photo(Request $request, string $photo): BinaryFileResponse
    {
        $path = $this->harness->photoPath($request->user(), $photo) ?? abort(404);

        // Cuộc trò chuyện mới đánh số ảnh lại từ đầu, nên trình duyệt không được giữ ảnh cũ.
        return response()->file($path, ['Cache-Control' => 'no-store'])->setPrivate();
    }

    private function stream(Generator $events): StreamedResponse
    {
        return response()->stream(function () use ($events) {
            // Người dùng đóng trang giữa chừng: Harness phải ghi xong kết quả rồi mới tự dừng.
            ignore_user_abort(true);
            foreach ($events as $event) {
                // Dòng chú thích của SSE: giữ kết nối và giúp PHP nhận ra trình duyệt đã ngắt.
                yield $event ? 'data: '.json_encode($event, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE)."\n\n" : ":\n\n";
            }
        }, headers: ['Content-Type' => 'text/event-stream', 'Cache-Control' => 'no-store']);
    }
}
