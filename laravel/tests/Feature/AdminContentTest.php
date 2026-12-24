<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Support\ContentTypes;
use Dom\HTMLDocument;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Tests\UploadsImages;

class AdminContentTest extends TestCase
{
    use RefreshDatabase, UploadsImages;

    private const SERVICE = [
        'title' => 'Dịch vụ thử', 'slug' => 'dich-vu-thu', 'subtitle' => '', 'image' => '/assets/images/plant.webp',
        'intro' => 'Giới thiệu', 'description' => 'Mô tả', 'scope' => "Bước một\n\n  Bước hai  ", 'position' => 5, 'published' => '1',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => 'editor']));
    }

    #[Test]
    public function new_service_appears_on_site_with_scope_lines_trimmed(): void
    {
        $this->post('/admin/services', self::SERVICE)->assertRedirect('/admin/services#muc-'.Service::sole()->id);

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
        $this->post('/admin/services', ['image' => '', 'image_file' => $this->pngUpload()] + self::SERVICE);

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

        $this->post('/admin/posts', $post)->assertRedirect('/admin/posts?nhom=tech#muc-'.Post::sole()->id);

        $this->get('/tin-tuc')->assertSee('Bài thử');
        $this->get('/tin-tuc/bai-thu')->assertOk()->assertSee('Kiến thức kỹ thuật');
        $this->get('/admin/posts')->assertOk()->assertSee('Bài thử');
        $this->get('/admin/posts/create')->assertOk()->assertSee('Chuyên mục');
    }

    private function savePost(string $slug, ?string $date): TestResponse
    {
        return $this->post('/admin/posts', ['title' => "Bài {$slug}", 'slug' => $slug, 'category' => 'tech', 'excerpt' => 'Tóm tắt', 'body' => 'Nội dung', 'published' => '1', 'created_at' => $date]);
    }

    #[Test]
    public function post_without_a_date_is_dated_today_in_vietnam(): void
    {
        $this->travelTo('2026-12-22 18:00:00'); // UTC; ở Việt Nam đã sang ngày 23

        $this->savePost('moi', '')->assertSessionHasNoErrors();

        $this->assertSame('2026-12-23', Post::sole()->created_at->toDateString());
        $this->savePost('hom-nay', '2026-12-23')->assertSessionHasNoErrors();
    }

    #[Test]
    public function post_date_must_be_a_real_day_from_2000_to_today(): void
    {
        $this->travelTo('2026-12-23 05:00:00');

        foreach (['2026-12-24', '1999-12-31', '2026-02-30', 'hom qua'] as $date) {
            $this->savePost('sai', $date)->assertSessionHasErrors('created_at');
        }

        $this->assertSame(0, Post::count());
    }

    #[Test]
    public function posts_are_sorted_by_date_and_saving_again_keeps_the_order(): void
    {
        $this->savePost('cu', '2026-01-05');
        $this->savePost('moi-1', '2026-03-01');
        $this->savePost('moi-2', '2026-03-01');
        $this->savePost('giua', '2026-02-01');
        $order = ['Bài moi-2', 'Bài moi-1', 'Bài giua', 'Bài cu'];
        $this->get('/tin-tuc')->assertSeeInOrder($order)->assertSee('Bài cu');

        $post = Post::where('slug', 'moi-1')->sole();
        $this->put("/admin/posts/{$post->id}", ['created_at' => '2026-03-01'] + $post->only('title', 'slug', 'category', 'excerpt', 'body') + ['published' => '1'])->assertSessionHasNoErrors();

        $this->get('/tin-tuc')->assertSeeInOrder($order);
        $this->get('/tin-tuc/moi-1')->assertSee('01/03/2026');
    }

    #[Test]
    public function english_fields_are_saved_and_shown_only_on_the_english_site(): void
    {
        $service = ['title_en' => 'Test service', 'intro_en' => 'English intro', 'scope_en' => "Step one\n\n  Step two  "] + self::SERVICE;

        $this->post('/admin/services', $service)->assertSessionHasNoErrors();

        $this->assertSame(['Step one', 'Step two'], Service::sole()->scope_en);
        $this->get('/en/dich-vu/dich-vu-thu')->assertOk()->assertSee('Test service')->assertSee('English intro')->assertSee('Step two')->assertDontSee('Dịch vụ thử');
        $this->get('/dich-vu/dich-vu-thu')->assertSee('Dịch vụ thử')->assertDontSee('English intro');
    }

    #[Test]
    public function delivered_project_shows_its_specifications_on_projects_page(): void
    {
        $project = ['category' => 'done', 'title' => 'Hệ thống thử', 'client' => 'Công ty Thử', 'capacity' => '99 m³/ngày đêm', 'technology' => 'MBR', 'standard' => '',
            'description' => '', 'image' => '/assets/images/plant.webp', 'position' => 1, 'published' => '1'];

        $this->post('/admin/projects', $project)->assertRedirect('/admin/projects?nhom=done#muc-'.Project::sole()->id);

        $this->assertSame('Công ty Thử', Project::sole()->client);
        $this->get('/admin/projects/'.Project::sole()->id.'/edit')->assertOk()->assertSee('Chủ đầu tư');
        $this->get('/du-an')->assertSee('99 m³/ngày đêm')->assertSee('Công ty Thử')->assertDontSee('Đầu ra');
    }

    #[Test]
    public function saving_any_form_without_changes_keeps_every_field(): void
    {
        $this->seed();

        foreach (ContentTypes::slugs() as $type) {
            $config = ContentTypes::get($type);
            $rows = $config['model']::query()->when(isset($config['list']), fn ($query) => $query->where('list', $type))->get();
            $this->assertNotEmpty($rows, $type);
            foreach ($type === 'projects' ? $rows->unique('category') : $rows->take(1) as $row) {
                $page = $this->get("/admin/{$type}/{$row->id}/edit")->assertOk();

                $this->put("/admin/{$type}/{$row->id}", $this->formData($page))->assertSessionHasNoErrors();

                $names = array_keys($config['fields']);
                $values = fn (Model $model) => array_map(fn (mixed $value) => $value instanceof \DateTimeInterface ? $value->format('Y-m-d') : ($value ?: null), $model->only($names));
                $this->assertSame($values($row), $values($row->fresh()), "{$type} {$row->id}");
            }
        }
    }

    /** Dữ liệu trình duyệt sẽ gửi khi bấm Lưu mà không sửa gì. */
    private function formData(TestResponse $page): array
    {
        $data = [];
        foreach (HTMLDocument::createFromString($page->getContent(), LIBXML_NOERROR)->querySelectorAll('form.form [name]:not([type=file])') as $control) {
            if (in_array($control->getAttribute('type'), ['radio', 'checkbox'], true) && ! $control->hasAttribute('checked')) {
                continue;
            }
            $data[$control->getAttribute('name')] = match ($control->localName) {
                'textarea' => $control->textContent,
                'select' => $control->querySelector('option[selected]')->getAttribute('value'),
                default => $control->getAttribute('value'),
            };
        }

        return $data;
    }

    #[Test]
    public function empty_slug_is_made_from_the_title_without_clashing_and_stays_after_a_rename(): void
    {
        $blank = ['slug' => ''];
        $this->post('/admin/services', $blank + ['title' => 'Đo đạc & quan trắc'] + self::SERVICE)->assertSessionHasNoErrors();
        $this->post('/admin/services', $blank + ['title' => 'Đo đạc, quan trắc'] + self::SERVICE)->assertSessionHasNoErrors();
        // Địa chỉ này được chuyển hướng sang trang Công nghệ xử lý.
        $this->post('/admin/services', $blank + ['title' => 'Xử lý nước thải sinh hoạt'] + self::SERVICE)->assertSessionHasNoErrors();
        $this->assertSame(['do-dac-quan-trac', 'do-dac-quan-trac-2', 'xu-ly-nuoc-thai-sinh-hoat-2'], Service::orderBy('id')->pluck('slug')->all());
        $this->get('/dich-vu/xu-ly-nuoc-thai-sinh-hoat-2')->assertOk();

        $service = Service::first();
        $this->put("/admin/services/{$service->id}", $blank + ['title' => 'Tên mới'] + self::SERVICE)->assertSessionHasNoErrors();
        $this->assertSame(['Tên mới', 'do-dac-quan-trac'], [$service->fresh()->title, $service->fresh()->slug]);

        $this->post('/admin/services', ['slug' => 'xu-ly-nuoc-thai-sinh-hoat'] + self::SERVICE)->assertSessionHasErrors('slug');
        $this->post('/admin/services', $blank + ['title' => '！？'] + self::SERVICE)->assertSessionHasNoErrors();
        $this->assertSame('muc', Service::latest('id')->first()->slug);
    }

    #[Test]
    public function picture_is_optional_only_for_ongoing_projects(): void
    {
        $project = ['title' => 'Trạm thử', 'published' => '1'];

        foreach (['done', 'water'] as $category) {
            $this->post('/admin/projects', ['category' => $category] + $project)->assertSessionHasErrors(['image' => 'Hãy chọn ảnh.']);
        }
        $this->post('/admin/projects', ['category' => 'ongoing'] + $project)->assertSessionHasNoErrors();

        $this->assertSame('/assets/images/construction.webp', Project::sole()->image);
        $this->get('/du-an')->assertSee('Trạm thử');

        // Bàn giao xong phải chọn ảnh thật, không lấy ảnh tạm làm ảnh công trình.
        $url = '/admin/projects/'.Project::sole()->id;
        $this->get("{$url}/edit")->assertDontSee('construction.webp');
        $this->put($url, ['category' => 'done', 'image' => ''] + $project)->assertSessionHasErrors(['image' => 'Hãy chọn ảnh.']);
        $this->put($url, ['category' => 'ongoing', 'image' => ''] + $project)->assertSessionHasNoErrors();
        $this->assertSame('/assets/images/construction.webp', Project::sole()->image);
    }

    #[Test]
    public function picture_sent_with_an_invalid_form_must_be_chosen_again(): void
    {
        $this->post('/admin/services', ['title' => '', 'image' => '', 'image_file' => $this->pngUpload()] + self::SERVICE)
            ->assertSessionHasErrors(['title' => 'Hãy nhập tên dịch vụ.', 'image_file' => 'Ảnh vừa chọn chưa được lưu. Hãy chọn lại ảnh.']);
    }

    #[Test]
    public function projects_are_split_in_tabs_and_a_new_one_starts_in_the_open_tab(): void
    {
        $this->seed();

        $list = $this->get('/admin/projects')->assertOk();
        foreach (['' => Project::count(), 'done' => Project::where('category', 'done')->count(), 'ongoing' => 6, 'photo' => 12] as $tab => $count) {
            $this->assertMatchesRegularExpression("#data-tab=\"{$tab}\" aria-pressed=\"false\">[^<]+<span>{$count}</span>#", $list->getContent());
        }

        foreach (['ongoing' => 'ongoing', 'photo' => 'water', 'equipment' => 'equipment'] as $tab => $category) {
            $this->get("/admin/projects/create?nhom={$tab}")->assertSee("<option value=\"{$category}\" selected>", false);
        }
        $this->get('/admin/projects/create?nhom=photo')->assertSee('Thêm ảnh công trình')->assertSee('href="/admin/projects?nhom=photo"', false);
        foreach (['?nhom=khong-co', '?nhom[]=done', ''] as $query) {
            $this->get("/admin/projects/create{$query}")->assertOk()->assertSee('href="/admin/projects"', false);
        }
    }

    #[Test]
    public function missing_english_ignores_fields_the_project_group_does_not_use(): void
    {
        $project = new Project(['title' => 'Trạm xử lý', 'client' => 'Công ty Gỗ', 'capacity' => '60 m³/ngày đêm', 'description' => 'Thi công']);

        foreach (['done' => ['title', 'client', 'description', 'capacity'], 'ongoing' => ['title', 'client'], 'water' => ['title', 'description']] as $category => $fields) {
            $this->assertEqualsCanonicalizing($fields, $project->fill(['category' => $category])->missingEnglish());
        }
    }

    #[Test]
    public function saved_message_names_the_item_and_links_to_it_only_when_it_is_visible(): void
    {
        $this->post('/admin/services', self::SERVICE)->assertSessionHas(['status' => 'Đã thêm “Dịch vụ thử”.', 'view_url' => '/dich-vu/dich-vu-thu']);

        $this->put('/admin/services/'.Service::sole()->id, ['published' => '0'] + self::SERVICE)
            ->assertSessionHas(['status' => 'Đã lưu “Dịch vụ thử”. Mục này đang ẩn trên website.', 'view_url' => null]);
    }

    #[Test]
    public function editor_cannot_change_company_settings(): void
    {
        $this->put('/admin/settings', ['company' => 'X', 'address' => 'Y', 'phone' => '1', 'email' => 'x@y.vn'])->assertForbidden();

        $this->assertSame(0, Setting::count());
    }
}
