<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/** Migration điền tiếng Anh cho database đã có nội dung từ trước khi có bản tiếng Anh. */
class FillMissingEnglishTest extends TestCase
{
    use RefreshDatabase;

    private Migration $migration;

    protected function setUp(): void
    {
        parent::setUp();
        User::factory()->create(['role' => 'admin']); // seeder chỉ tạo admin khi bảng users trống
        $this->seed();

        // Đưa database về như bản cũ: chưa có cột client_en, mọi ô tiếng Anh còn trống.
        $this->migration = require database_path('migrations/2026_12_23_000001_fill_missing_english.php');
        $this->migration->down();
        DB::table('services')->update(['title_en' => null, 'subtitle_en' => null, 'intro_en' => null, 'description_en' => null, 'scope_en' => null]);
        DB::table('products')->update(['title_en' => null, 'use_text_en' => null, 'body_en' => null, 'criteria_en' => null]);
        DB::table('projects')->update(['title_en' => null, 'description_en' => null, 'capacity_en' => null, 'technology_en' => null, 'standard_en' => null]);
        DB::table('posts')->update(['title_en' => null, 'excerpt_en' => null, 'body_en' => null]);
        DB::table('settings')->whereIn('key', ['company_en', 'address_en'])->delete();
    }

    #[Test]
    public function empty_english_is_filled_for_all_sample_content(): void
    {
        $this->migration->up();

        $this->assertSame(0, Service::whereNull('title_en')->orWhereNull('scope_en')->count());
        $this->assertSame(0, Product::whereNull('title_en')->orWhereNull('criteria_en')->count());
        $this->assertSame(0, Project::whereNull('title_en')->count());
        $this->assertSame(0, Project::where('client', '!=', '')->whereNull('client_en')->count());
        $this->assertSame(0, Post::whereNull('title_en')->orWhereNull('body_en')->count());
        $this->assertSame('Ngân Hà Environment and Construction Co., Ltd', Setting::values()['company_en']);
        $this->assertSame('Environmental permit', Service::where('slug', 'tu-van-ho-so-moi-truong')->sole()->scope_en[0]);
    }

    #[Test]
    public function fields_saved_empty_by_the_admin_form_are_filled_too(): void
    {
        DB::table('services')->update(['title_en' => '', 'scope_en' => '[]']);
        DB::table('posts')->update(['body' => DB::raw("replace(body, char(10), '\r\n')")]); // form gửi xuống dòng kiểu \r\n

        $this->migration->up();

        $this->assertSame(0, DB::table('services')->where('title_en', '')->orWhere('scope_en', '[]')->count());
        $this->assertSame(0, Post::whereNull('body_en')->count());
    }

    #[Test]
    public function english_stays_empty_where_the_vietnamese_was_edited(): void
    {
        DB::table('services')->where('slug', 'thiet-ke-he-thong')->update(['title' => 'Tên đã sửa', 'scope' => json_encode(['Phạm vi đã sửa'])]);
        DB::table('projects')->where('image', '/assets/images/sunrise.webp')->update(['capacity' => '300 m³/ngày đêm']);
        DB::table('settings')->where('key', 'company')->update(['value' => 'Tên công ty đã sửa']);

        $this->migration->up();

        $service = Service::where('slug', 'thiet-ke-he-thong')->sole();
        $this->assertEmpty($service->title_en);
        $this->assertEmpty($service->scope_en);
        $this->assertSame('Design', $service->subtitle_en);
        $project = Project::where('image', '/assets/images/sunrise.webp')->sole();
        $this->assertEmpty($project->capacity_en);
        $this->assertSame('Domestic wastewater treatment system', $project->title_en);
        $this->assertEmpty(Setting::values()['company_en']);
        $this->assertNotEmpty(Setting::values()['address_en']);
    }

    #[Test]
    public function english_that_someone_typed_is_kept(): void
    {
        DB::table('services')->where('slug', 'thiet-ke-he-thong')->update(['title_en' => 'Typed title', 'scope_en' => '["Typed scope"]']);
        DB::table('settings')->insert(['key' => 'company_en', 'value' => 'Typed company']);

        $this->migration->up();

        $service = Service::where('slug', 'thiet-ke-he-thong')->sole();
        $this->assertSame(['Typed title', ['Typed scope'], 'Design'], [$service->title_en, $service->scope_en, $service->subtitle_en]);
        $this->assertSame('Typed company', Setting::values()['company_en']);
    }

    #[Test]
    public function content_added_by_the_admin_is_left_alone(): void
    {
        $id = DB::table('projects')->insertGetId(['title' => 'Dự án tự thêm', 'client' => 'Khách mới', 'category' => 'done', 'image' => '/uploads/a.png']);

        $this->migration->up();

        $project = Project::find($id);
        $this->assertNull($project->title_en);
        $this->assertNull($project->client_en);
    }
}
