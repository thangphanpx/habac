<?php

use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Thêm tên chủ đầu tư tiếng Anh cho dự án, rồi điền bản tiếng Anh còn thiếu cho database đã có nội dung từ trước.
 * Một ô tiếng Anh chỉ được điền khi đang trống và nội dung tiếng Việt cùng ô vẫn đúng nguyên văn bản mẫu;
 * tiếng Việt đã sửa thì để trống để trang tiếng Anh hiện bản tiếng Việt mới thay vì bản dịch của nội dung cũ.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', fn (Blueprint $table) => $table->string('client_en', 200)->nullable()->after('client'));

        foreach ($this->translations() as $table => $columns) {
            foreach (DB::table($table)->get() as $row) {
                $missing = [];
                foreach ($columns as $column => $known) {
                    $english = $known[$this->normalize($row->{$this->vietnamese($column)})] ?? null;
                    // Form quản trị lưu ô tiếng Anh bỏ trống thành '' hoặc [], nên không chỉ xét NULL.
                    if ($english !== null && in_array($row->{$column}, [null, '', '[]'], true)) {
                        $missing[$column] = is_array($english) ? json_encode($english, JSON_UNESCAPED_UNICODE) : $english;
                    }
                }
                if ($missing) {
                    DB::table($table)->where('id', $row->id)->update($missing);
                }
            }
        }

        $settings = DB::table('settings')->pluck('value', 'key');
        foreach ($this->english()['settings'] as $key => $english) {
            $base = $this->vietnamese($key);
            if (blank($settings[$key] ?? null) && ($settings[$base] ?? null) === DatabaseSeeder::SETTINGS[$base]) {
                DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $english]);
            }
        }
    }

    /** @return array<string, array<string, array<string, string|list<string>>>> bảng => cột tiếng Anh => nội dung tiếng Việt mẫu => bản dịch */
    private function translations(): array
    {
        $en = $this->english();
        $samples = [];
        foreach (DatabaseSeeder::SERVICES as $service) {
            $samples[] = ['services', $service, $en['services'][$service['slug']]];
        }
        foreach (DatabaseSeeder::PRODUCTS as $product) {
            $samples[] = ['products', $product, $en['products'][$product['slug']]];
        }
        foreach (DatabaseSeeder::POSTS as $post) {
            $samples[] = ['posts', $post, $en['posts'][$post['slug']]];
        }
        foreach (DatabaseSeeder::PHOTOS as [$image, $title, $description]) {
            $samples[] = ['projects', compact('title', 'description'), array_combine(['title_en', 'description_en'], $en['photos'][$image])];
        }
        foreach (DatabaseSeeder::DONE_PROJECTS as [$image, $title, , $capacity, $technology, $standard, $description]) {
            $samples[] = ['projects', compact('title', 'capacity', 'technology', 'standard', 'description'), $en['done'][$image]];
        }
        foreach ($en['ongoing'] as $title => $english) {
            $samples[] = ['projects', compact('title'), ['title_en' => $english]];
        }
        foreach ($en['clients'] as $client => $english) {
            $samples[] = ['projects', compact('client'), ['client_en' => $english]];
        }

        $translations = [];
        foreach ($samples as [$table, $vi, $fields]) {
            foreach ($fields as $column => $english) {
                $translations[$table][$column][$this->normalize($vi[$this->vietnamese($column)])] = $english;
            }
        }

        return $translations;
    }

    private function english(): array
    {
        return require __DIR__.'/../seeders/english.php';
    }

    private function vietnamese(string $column): string
    {
        return substr($column, 0, -strlen('_en'));
    }

    /** Dạng so sánh được: MySQL tự viết lại khoảng trắng trong JSON, còn form quản trị gửi xuống dòng kiểu \r\n. */
    private function normalize(string|array|null $value): string
    {
        $list = is_array($value) ? $value : json_decode($value ?? '', true);

        return is_array($list) ? json_encode($list) : str_replace("\r\n", "\n", $value ?? '');
    }

    public function down(): void
    {
        Schema::table('projects', fn (Blueprint $table) => $table->dropColumn('client_en'));
        // Các ô khác giữ nguyên: không phân biệt được bản dịch mẫu với bản quản trị viên đã sửa.
    }
};
