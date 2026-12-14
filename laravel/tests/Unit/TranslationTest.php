<?php

namespace Tests\Unit;

use App\Support\Roles;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/** Câu tiếng Việt trong view công khai, config/technologies.php và Roles phải có bản dịch trong lang/en.json. */
class TranslationTest extends TestCase
{
    private const ROOT = __DIR__.'/../..';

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
        $files = [self::ROOT.'/config/technologies.php'];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::ROOT.'/resources/views', \FilesystemIterator::SKIP_DOTS)) as $file) {
            // Trang quản trị chỉ có tiếng Việt.
            if (! str_contains($file->getPathname(), 'admin')) {
                $files[] = $file->getPathname();
            }
        }

        $phrases = [];
        foreach ($files as $path) {
            $source = preg_replace('/\{\{--.*?--\}\}/s', '', file_get_contents($path));
            $phrases = [...$phrases, ...$this->nonAsciiLiterals($source)];
        }
        foreach ([Roles::GALLERY_CATEGORIES, Roles::POST_CATEGORIES, Roles::CONTACT_TOPICS] as $group) {
            $phrases = [...$phrases, ...array_filter($group, fn (string $text) => preg_match('/[^\x00-\x7f]/', $text))];
        }

        // Tên thương hiệu viết nguyên văn ở mọi ngôn ngữ.
        return array_values(array_diff(array_unique($phrases), ['Ngân Hà EC']));
    }

    /** @return list<string> */
    private function nonAsciiLiterals(string $source): array
    {
        preg_match_all("/'((?:[^'\\\\]|\\\\.)*)'/", $source, $matches);

        return array_values(array_filter(
            array_map(fn (string $literal) => str_replace("\\'", "'", $literal), $matches[1]),
            fn (string $literal) => preg_match('/[^\x00-\x7f]/', $literal) === 1,
        ));
    }
}
