<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    private const SERVICE = [
        'title' => 'Dịch vụ thử', 'slug' => 'dich-vu-thu', 'subtitle' => '', 'image' => '/assets/images/plant.webp',
        'intro' => 'Giới thiệu', 'description' => 'Mô tả', 'scope' => "Bước một\n\n  Bước hai  ", 'position' => 5, 'published' => '1',
    ];

    // PNG 1x1 thật (không cần GD để tạo ảnh trong test).
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

    private array $createdUploads = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => 'editor']));
    }

    /** File thật trên đĩa để MIME được đoán từ nội dung như khi chạy thật (file fake của Laravel đoán theo đuôi). */
    private function realUpload(string $name, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'upl');
        file_put_contents($path, $content);

        return new UploadedFile($path, $name, null, null, true);
    }

    protected function tearDown(): void
    {
        array_map(fn (string $url) => @unlink(public_path($url)), $this->createdUploads);
        parent::tearDown();
    }

    #[Test]
    public function new_service_appears_on_site_with_scope_lines_trimmed(): void
    {
        $this->post('/admin/services', self::SERVICE)->assertRedirect('/admin/services');

        $this->assertSame(['Bước một', 'Bước hai'], Service::sole()->scope);
        $this->get('/dich-vu/dich-vu-thu')->assertOk()->assertSee('Dịch vụ thử');
    }

    #[Test]
    public function service_with_external_image_url_is_rejected(): void
    {
        $this->post('/admin/services', ['image' => 'https://evil.example/x.png'] + self::SERVICE)->assertSessionHasErrors('image');

        $this->assertSame(0, Service::count());
    }

    #[Test]
    public function service_with_invalid_slug_is_rejected(): void
    {
        $this->post('/admin/services', ['slug' => 'Sai Slug'] + self::SERVICE)->assertSessionHasErrors('slug');
    }

    #[Test]
    public function duplicate_slug_is_rejected(): void
    {
        $this->post('/admin/services', self::SERVICE);

        $this->post('/admin/services', self::SERVICE)->assertSessionHasErrors('slug');
    }

    #[Test]
    public function unchecked_published_box_hides_service(): void
    {
        $this->post('/admin/services', self::SERVICE);
        $service = Service::sole();

        $this->put("/admin/services/{$service->id}", array_diff_key(self::SERVICE, ['published' => true]));

        $this->assertFalse($service->fresh()->published);
    }

    #[Test]
    public function uploaded_png_replaces_image_and_is_served_from_uploads(): void
    {
        $file = $this->realUpload('anh.png', base64_decode(self::PNG));

        $this->post('/admin/services', ['image' => '', 'image_file' => $file] + self::SERVICE);

        $image = Service::sole()->image;
        $this->createdUploads[] = $image;
        $this->assertMatchesRegularExpression('#^/uploads/[0-9a-f-]{36}\.png$#', $image);
        $this->assertFileExists(public_path($image));
    }

    #[Test]
    public function script_disguised_as_png_is_rejected(): void
    {
        $file = $this->realUpload('anh.png', '<?php echo "hack"; ?>');

        $this->post('/admin/services', ['image' => '', 'image_file' => $file] + self::SERVICE)->assertSessionHasErrors('image_file');

        $this->assertSame(0, Service::count());
    }

    #[Test]
    public function new_post_appears_on_news_page(): void
    {
        $post = ['title' => 'Bài thử', 'slug' => 'bai-thu', 'category' => 'tech', 'excerpt' => 'Tóm tắt', 'body' => str_repeat('Nội dung dài. ', 300), 'published' => '1'];

        $this->post('/admin/posts', $post)->assertRedirect('/admin/posts');

        $this->get('/tin-tuc')->assertSee('Bài thử');
        $this->get('/tin-tuc/bai-thu')->assertOk()->assertSee('Kiến thức kỹ thuật');
        $this->get('/admin/posts')->assertOk()->assertSee('Bài thử');
        $this->get('/admin/posts/create')->assertOk()->assertSee('Chuyên mục');
    }

    #[Test]
    public function english_fields_are_saved_and_shown_only_on_the_english_site(): void
    {
        $service = ['title_en' => 'Test service', 'intro_en' => 'English intro', 'scope_en' => "Step one\n\n  Step two  "] + self::SERVICE;

        $this->post('/admin/services', $service)->assertRedirect('/admin/services');

        $this->assertSame(['Step one', 'Step two'], Service::sole()->scope_en);
        $this->get('/en/dich-vu/dich-vu-thu')->assertOk()->assertSee('Test service')->assertSee('English intro')->assertSee('Step two')->assertDontSee('Dịch vụ thử');
        $this->get('/dich-vu/dich-vu-thu')->assertSee('Dịch vụ thử')->assertDontSee('English intro');
    }

    #[Test]
    public function delivered_project_shows_its_specifications_on_projects_page(): void
    {
        $project = ['category' => 'done', 'title' => 'Hệ thống thử', 'client' => 'Công ty Thử', 'capacity' => '99 m³/ngày đêm', 'technology' => 'MBR', 'standard' => '',
            'description' => '', 'image' => '/assets/images/plant.webp', 'position' => 1, 'published' => '1'];

        $this->post('/admin/projects', $project)->assertRedirect('/admin/projects');

        $this->assertSame('Công ty Thử', Project::sole()->client);
        $this->get('/admin/projects/'.Project::sole()->id.'/edit')->assertOk()->assertSee('Chủ đầu tư');
        $this->get('/du-an')->assertSee('99 m³/ngày đêm')->assertSee('Công ty Thử')->assertDontSee('Đầu ra');
    }

    #[Test]
    public function editor_cannot_change_company_settings(): void
    {
        $this->put('/admin/settings', ['company' => 'X', 'address' => 'Y', 'phone' => '1', 'email' => 'x@y.vn'])->assertForbidden();

        $this->assertSame(0, Setting::count());
    }
}
