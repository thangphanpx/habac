<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Nội dung trang sửa được trong quản trị: các danh sách (blocks, technologies) và chữ/ảnh riêng lẻ (texts).
 * Nội dung ban đầu nạp ngay tại đây vì server đang chạy không chạy lại seeder.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blocks', function (Blueprint $table) {
            $table->id();
            $table->string('list', 30); // highlights | stats | pillars | clients | fields | figures | equipment | legal | steps | faq | topics | photo-groups | post-categories
            $table->string('code', 20)->nullable(); // xem Block::categoryKey()
            $table->string('icon', 20)->nullable();
            $table->string('title', 200);
            $table->string('title_en', 200)->nullable();
            $table->string('subtitle', 200)->nullable();
            $table->string('subtitle_en', 200)->nullable();
            $table->text('text')->nullable();
            $table->text('text_en')->nullable();
            $table->json('lines')->nullable();
            $table->json('lines_en')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();
            $table->index(['list', 'position']);
        });

        Schema::create('technologies', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('icon', 20);
            $table->string('title', 200);
            $table->string('title_en', 200)->nullable();
            $table->text('summary');
            $table->text('summary_en')->nullable();
            foreach (['chips', 'sources', 'methods'] as $column) {
                $table->json($column);
                $table->json("{$column}_en")->nullable();
            }
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();
        });

        // Chữ đã sửa đè lên câu gốc trong view; `key` là câu tiếng Việt gốc hoặc "image:<tên>" với ảnh.
        Schema::create('texts', function (Blueprint $table) {
            $table->char('hash', 32)->primary();
            $table->text('key');
            $table->text('vi')->nullable();
            $table->text('en')->nullable();
        });

        $content = require __DIR__.'/../seeders/page-content.php';
        $now = now();
        $json = fn (array $row) => array_map(fn ($value) => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value, $row);

        $blank = array_fill_keys(['code', 'icon', 'title_en', 'subtitle', 'subtitle_en', 'text', 'text_en', 'lines', 'lines_en'], null);
        $blocks = [];
        foreach ($content['blocks'] as $list => $items) {
            foreach ($items as $position => $item) {
                $blocks[] = $json($item + $blank + ['list' => $list, 'position' => $position, 'created_at' => $now, 'updated_at' => $now]);
            }
        }
        DB::table('blocks')->insert($blocks);

        DB::table('technologies')->insert(array_map(
            fn (array $item, int $position) => $json($item + ['position' => $position, 'created_at' => $now, 'updated_at' => $now]),
            $content['technologies'], array_keys($content['technologies']),
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('texts');
        Schema::dropIfExists('technologies');
        Schema::dropIfExists('blocks');
    }
};
