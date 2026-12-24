<?php

namespace Tests\Feature;

use App\Models\Block;
use App\Models\Inquiry;
use App\Models\Setting;
use App\Models\Technology;
use App\Models\User;
use App\Support\ContentTypes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/** Các danh sách trên trang: thêm, sửa, xóa trong quản trị và kết quả trên website. */
class AdminListTest extends TestCase
{
    use RefreshDatabase;

    private const STEP = ['title' => 'Bước thử', 'title_en' => 'Test step', 'text' => 'Mô tả bước', 'text_en' => 'Step description', 'position' => 9, 'published' => '1'];

    private const TOPIC = ['title' => 'Nhu cầu thử', 'title_en' => 'Test topic', 'position' => 9, 'published' => '1'];

    private const CONTACT = ['name' => 'Khách thử', 'phone' => '0912 345 678', 'topic' => 'Nhu cầu thử'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => 'editor']));
    }

    #[Test]
    public function every_list_opens_its_table_and_its_form(): void
    {
        foreach (ContentTypes::slugs() as $type) {
            $this->get("/admin/{$type}")->assertOk();
            $this->get("/admin/{$type}/create")->assertOk();
        }
    }

    #[Test]
    public function list_item_can_be_added_edited_and_deleted(): void
    {
        $this->post('/admin/steps', ['list' => 'faq'] + self::STEP)->assertRedirectContains('/admin/steps#muc-');

        $step = Block::where('title', 'Bước thử')->sole();
        $this->assertSame('steps', $step->list);
        $this->get('/dich-vu')->assertSee('<h3>Bước thử</h3>', false)->assertDontSee('Test step');
        $this->get('/en/dich-vu')->assertSee('<h3>Test step</h3>', false)->assertDontSee('Bước thử');
        $this->get("/admin/steps/{$step->id}/edit")->assertOk()->assertSee('Bước thử');

        $this->put("/admin/steps/{$step->id}", ['title' => 'Bước đã sửa', 'title_en' => ''] + self::STEP)->assertRedirect("/admin/steps#muc-{$step->id}");

        $this->get('/dich-vu')->assertSee('Bước đã sửa')->assertDontSee('Bước thử');
        $this->get('/en/dich-vu')->assertSee('<h3>Bước đã sửa</h3>', false);

        $this->delete("/admin/steps/{$step->id}")->assertRedirect('/admin/steps');

        $this->get('/dich-vu')->assertDontSee('Bước đã sửa');
    }

    #[Test]
    public function list_follows_its_order_and_hides_unpublished_items(): void
    {
        Block::where('list', 'steps')->delete();
        $this->post('/admin/steps', ['title' => 'Bước hai', 'position' => 2] + self::STEP);
        $this->post('/admin/steps', ['title' => 'Bước một', 'position' => 1] + self::STEP);
        $this->post('/admin/steps', ['title' => 'Bước ẩn', 'published' => '0'] + self::STEP);

        $this->get('/dich-vu')->assertSeeInOrder(['Bước một', 'Bước hai'])->assertDontSee('Bước ẩn');
    }

    #[Test]
    public function item_cannot_be_opened_changed_or_deleted_through_another_list(): void
    {
        $step = Block::where('list', 'steps')->first();

        $this->get("/admin/faq/{$step->id}/edit")->assertNotFound();
        $this->put("/admin/faq/{$step->id}", self::STEP)->assertNotFound();
        $this->delete("/admin/faq/{$step->id}")->assertNotFound();

        $this->assertSame($step->title, $step->fresh()->title);
    }

    #[Test]
    public function technology_can_be_added_edited_and_deleted(): void
    {
        $technology = ['title' => 'Công nghệ thử', 'title_en' => 'Test technology', 'slug' => 'cong-nghe-thu', 'icon' => 'drop', 'summary' => 'Tóm tắt thử', 'summary_en' => 'Test summary',
            'chips' => "Nhãn A\n\n Nhãn B ", 'sources' => 'Nguồn thử', 'methods' => "Cách một | Mô tả một\nCách hai", 'methods_en' => 'Method one | Description one', 'position' => 9, 'published' => '1'];

        $this->post('/admin/technologies', $technology)->assertSessionHasNoErrors();

        $row = Technology::where('slug', 'cong-nghe-thu')->sole();
        $this->assertSame(['Nhãn A', 'Nhãn B'], $row->chips);
        $this->get('/')->assertSee('Tóm tắt thử')->assertSee('Nhãn B')->assertSee('href="/cong-nghe#cong-nghe-thu"', false);
        $this->get('/cong-nghe')->assertSee('id="cong-nghe-thu"', false)->assertSee('<b>Cách một</b><span>Mô tả một</span>', false)->assertSee('<li><b>Cách hai</b></li>', false);
        $this->get('/en/cong-nghe')->assertSee('Test technology')->assertSee('<b>Method one</b><span>Description one</span>', false)->assertSee('Nguồn thử');

        $this->put("/admin/technologies/{$row->id}", ['title' => 'Công nghệ đã sửa'] + $technology)->assertRedirect("/admin/technologies#muc-{$row->id}");

        $this->get('/cong-nghe')->assertSee('Công nghệ đã sửa')->assertDontSee('Công nghệ thử');

        $this->put("/admin/technologies/{$row->id}", ['methods' => "Cách một | Mô tả\r\n | Thiếu tên"] + $technology)->assertSessionHasErrors(['methods' => 'Có phương pháp chưa ghi tên.']);

        $this->delete("/admin/technologies/{$row->id}")->assertRedirect('/admin/technologies');

        $this->get('/cong-nghe')->assertDontSee('cong-nghe-thu');
    }

    #[Test]
    public function item_without_a_position_goes_last_and_keeps_its_place_when_edited(): void
    {
        $last = Block::where('list', 'steps')->max('position');
        $this->post('/admin/steps', ['position' => ''] + self::STEP)->assertSessionHasNoErrors();
        $step = Block::where('title', 'Bước thử')->sole();
        $this->assertSame($last + 1, $step->position);

        $this->put("/admin/steps/{$step->id}", ['position' => ''] + self::STEP)->assertSessionHasNoErrors();
        $this->assertSame($last + 1, $step->fresh()->position);

        $this->from("/admin/steps/{$step->id}/edit")->followingRedirects()->put("/admin/steps/{$step->id}", ['position' => 'x'] + self::STEP)
            ->assertSee('<details class="advanced"  open', false)->assertSee('href="#f-position"', false);
    }

    #[Test]
    public function sorting_without_javascript_opens_the_sort_mode_from_the_address(): void
    {
        $this->get('/admin/steps')->assertDontSee('is-sorting')->assertSee('href="?sap-xep=1"', false);
        $this->get('/admin/steps?sap-xep=1')->assertSee('is-sorting');
        $this->get('/admin/posts?sap-xep=1')->assertDontSee('is-sorting');
    }

    #[Test]
    public function method_lines_without_a_name_are_skipped(): void
    {
        $technology = new Technology(['methods' => ['|', '| Chỉ có mô tả', 'Chỉ có tên |', 'Tên | Mô tả | có gạch', 'Không gạch']]);

        $this->assertSame([['Chỉ có tên', ''], ['Tên', 'Mô tả | có gạch'], ['Không gạch', '']], $technology->methodPairs());
    }

    #[Test]
    public function new_contact_topic_is_offered_and_stored_in_vietnamese_from_both_forms(): void
    {
        $this->post('/admin/topics', self::TOPIC)->assertSessionHasNoErrors();

        $this->get('/lien-he')->assertSee('value="Nhu cầu thử"', false)->assertSee('>Nhu cầu thử</option>', false);
        $this->get('/en/lien-he')->assertSee('value="Nhu cầu thử"', false)->assertSee('>Test topic</option>', false);
        $this->post('/lien-he', self::CONTACT)->assertSessionHas('sent');
        $this->post('/en/lien-he', self::CONTACT)->assertSessionHas('sent');

        $this->assertSame(['Nhu cầu thử', 'Nhu cầu thử'], Inquiry::pluck('topic')->all());
    }

    #[Test]
    public function unknown_or_english_contact_topic_is_rejected(): void
    {
        $this->post('/admin/topics', self::TOPIC);

        foreach (['Không có trong danh sách', 'Test topic'] as $topic) {
            $this->post('/en/lien-he', ['topic' => $topic] + self::CONTACT)->assertSessionHasErrors('topic');
        }

        $this->assertSame(0, Inquiry::count());
    }

    #[Test]
    public function topic_longer_than_the_inquiry_column_is_rejected(): void
    {
        $this->post('/admin/topics', ['title' => str_repeat('a', 61)] + self::TOPIC)->assertSessionHasErrors('title');
    }

    #[Test]
    public function capability_section_hides_an_empty_list_and_disappears_when_all_are_empty(): void
    {
        $this->get('/gioi-thieu')->assertSee('<h3>Thiết bị phân tích</h3>', false);

        Block::where('list', 'equipment')->delete();

        $this->get('/gioi-thieu')->assertSee('id="nang-luc"', false)->assertDontSee('<h3>Thiết bị phân tích</h3>', false);

        Block::whereIn('list', ['figures', 'legal'])->delete();

        foreach (['/', '/gioi-thieu', '/en', '/en/gioi-thieu'] as $page) {
            $this->get($page)->assertOk()->assertDontSee('id="nang-luc"', false);
        }
    }

    #[Test]
    public function legal_item_shows_the_tax_code_and_hides_without_one(): void
    {
        Setting::create(['key' => 'tax_code', 'value' => '0123456789']);
        $this->get('/gioi-thieu')->assertSee('Mã số 0123456789, Sở Kế hoạch')->assertDontSee(':tax_code');
        $this->get('/en/gioi-thieu')->assertSee('No. 0123456789, Hanoi')->assertDontSee(':tax_code');

        Setting::query()->update(['value' => '']);

        foreach (['/gioi-thieu' => ['Giấy chứng nhận đăng ký doanh nghiệp', 'Số HAD-00085978'], '/en/gioi-thieu' => ['Enterprise registration certificate', 'No. HAD-00085978']] as $page => [$hidden, $kept]) {
            $this->get($page)->assertDontSee(':tax_code')->assertDontSee($hidden)->assertSee($kept);
        }
    }
}
