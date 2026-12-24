<?php

namespace Tests\Unit;

use App\Support\Roles;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/** Câu tiếng Việt trong view công khai, code và Roles::CONTACT_TOPICS phải có bản dịch trong lang/en.json. Nội dung trong database có cột *_en riêng. */
class TranslationTest extends TestCase
{
    private const ROOT = __DIR__.'/../..';

    private const LITERAL = "'((?:[^'\\\\]|\\\\.)*)'";

    #[Test]
    public function every_vietnamese_phrase_on_public_pages_has_an_english_translation(): void
    {
        $en = json_decode(file_get_contents(self::ROOT.'/lang/en.json'), true, flags: JSON_THROW_ON_ERROR);

        $missing = array_values(array_filter($this->vietnamesePhrases(), fn (string $phrase) => ! isset($en[$phrase])));

        $this->assertSame([], $missing, 'Thiếu bản dịch trong lang/en.json');
        $this->assertSame([], array_keys(array_filter($en, fn ($value) => trim($value) === '')), 'Có bản dịch rỗng');
    }

    /** @return list<string> */
    private function vietnamesePhrases(): array
    {
        $phrases = Roles::CONTACT_TOPICS;
        foreach ($this->phpFiles('/resources/views') as $source) {
            // Lấy mọi chuỗi, không chỉ __() và t(): tên menu và trang cha được truyền qua biến.
            $phrases = [...$phrases, ...$this->literals('/'.self::LITERAL.'/', $source)];
        }
        foreach ([...$this->phpFiles('/app'), ...$this->phpFiles('/routes')] as $source) {
            $phrases = [...$phrases, ...$this->literals('/(?<![\w>:$])(?:__|t)\(\s*'.self::LITERAL.'/', $source)];
        }

        // Tên thương hiệu viết nguyên văn ở mọi ngôn ngữ.
        return array_values(array_diff(array_unique(array_filter($phrases, fn (string $text) => preg_match('/[^\x00-\x7f]/', $text) === 1)), ['Ngân Hà EC']));
    }

    /** @return list<string> nội dung các file PHP; trang quản trị chỉ có tiếng Việt nên không tính */
    private function phpFiles(string $directory): array
    {
        $sources = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::ROOT.$directory, \FilesystemIterator::SKIP_DOTS)) as $file) {
            if (! preg_match('#[/\\\\]admin[/\\\\]|admin\.blade#i', $file->getPathname())) {
                $sources[] = preg_replace('/\{\{--.*?--\}\}/s', '', file_get_contents($file->getPathname()));
            }
        }

        return $sources;
    }

    /** @return list<string> */
    private function literals(string $pattern, string $source): array
    {
        preg_match_all($pattern, $source, $matches);

        return array_map(fn (string $literal) => str_replace("\\'", "'", $literal), $matches[1]);
    }
}
