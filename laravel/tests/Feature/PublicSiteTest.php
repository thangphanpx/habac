<?php

namespace Tests\Feature;

use App\Models\Block;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    private const CONTACT = ['name' => 'Khách thử', 'phone' => '0912 345 678', 'topic' => 'Nhu cầu khác', 'message' => 'Xin tư vấn'];

    protected function setUp(): void
    {
        parent::setUp();
        User::factory()->create(['role' => 'admin']); // seeder chỉ tạo admin khi bảng users trống
        $this->seed();
    }

    public static function publicPages(): array
    {
        return [['/'], ['/gioi-thieu'], ['/dich-vu'], ['/dich-vu/tu-van-ho-so-moi-truong'], ['/cong-nghe'], ['/thiet-bi'], ['/thiet-bi/may-khuay'], ['/du-an'], ['/tin-tuc'], ['/tin-tuc/doc-dung-quy-chuan-nuoc-thai'], ['/lien-he']];
    }

    #[Test]
    #[DataProvider('publicPages')]
    public function public_page_renders_with_company_phone(string $path): void
    {
        $this->get($path)->assertOk()->assertSee('0987 810 694');
    }

    #[Test]
    public function every_page_renders_in_both_languages_when_all_lists_are_empty(): void
    {
        foreach ([Block::class, Technology::class, Service::class, Product::class, Project::class, Post::class] as $model) {
            $model::query()->delete();
        }

        foreach (['', '/gioi-thieu', '/dich-vu', '/cong-nghe', '/thiet-bi', '/du-an', '/tin-tuc', '/lien-he'] as $path) {
            $this->get($path ?: '/')->assertOk();
            $this->get('/en'.$path)->assertOk();
        }
    }

    #[Test]
    public function unknown_service_is_not_found(): void
    {
        $this->get('/dich-vu/khong-ton-tai')->assertNotFound();
    }

    #[Test]
    public function unpublished_service_is_hidden(): void
    {
        Service::where('slug', 'tu-van-ho-so-moi-truong')->update(['published' => false]);

        $this->get('/dich-vu/tu-van-ho-so-moi-truong')->assertNotFound();
    }

    #[Test]
    public function removed_service_url_redirects_to_technology_page(): void
    {
        $this->get('/dich-vu/xu-ly-nuoc-thai-sinh-hoat')->assertStatus(301)->assertRedirect('/cong-nghe');
    }

    #[Test]
    public function home_shows_delivered_projects_ongoing_list_and_latest_posts(): void
    {
        $this->get('/')
            ->assertSee('Công ty TNHH Sunrise Apparel Việt Nam')
            ->assertSee('250 m³/ngày đêm')
            ->assertSee('Hợp tác xã Đầu tư xây dựng, quản lý và khai thác chợ Lộc Hà')
            ->assertSee('Doanh nghiệp nào phải có giấy phép môi trường?');
    }

    #[Test]
    public function projects_page_keeps_ongoing_projects_out_of_the_photo_gallery(): void
    {
        $response = $this->get('/du-an');

        $response->assertSee('Công ty Cổ phần Gạch Thanh Uyên')->assertSee('12 hình ảnh');
        $this->assertSame(12, substr_count($response->getContent(), 'class="gallery-item"'));
    }

    #[Test]
    public function unpublished_post_is_hidden(): void
    {
        Post::where('slug', 'doc-dung-quy-chuan-nuoc-thai')->update(['published' => false]);

        $this->get('/tin-tuc/doc-dung-quy-chuan-nuoc-thai')->assertNotFound();
        $this->get('/tin-tuc')->assertDontSee('Đọc đúng quy chuẩn nước thải');
    }

    #[Test]
    public function post_body_renders_markdown_and_escapes_html(): void
    {
        Post::where('slug', 'doc-dung-quy-chuan-nuoc-thai')->update(['body' => "## Mục một\n\n<script>alert(1)</script>"]);

        $this->get('/tin-tuc/doc-dung-quy-chuan-nuoc-thai')
            ->assertSee('<h2>Mục một</h2>', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    #[Test]
    public function old_website_url_redirects_permanently(): void
    {
        $this->get('/nganhaec.com/sanpham/48920/may-khuay.html')->assertStatus(301)->assertRedirect('/thiet-bi/may-khuay');
    }

    #[Test]
    public function unknown_path_is_not_found(): void
    {
        $this->get('/khong-co-trang-nay')->assertNotFound();
    }

    #[Test]
    public function valid_contact_form_is_stored_as_new_inquiry(): void
    {
        $response = $this->post('/lien-he', self::CONTACT);

        $response->assertRedirect('/lien-he#lien-he-form')->assertSessionHas('sent');
        $this->assertSame('new', Inquiry::sole()->status);
    }

    #[Test]
    public function contact_form_with_invalid_phone_is_rejected(): void
    {
        $response = $this->post('/lien-he', ['phone' => 'abc'] + self::CONTACT);

        $response->assertSessionHasErrors('phone');
        $this->assertSame(0, Inquiry::count());
    }

    #[Test]
    public function contact_form_with_hidden_field_filled_is_not_stored(): void
    {
        $response = $this->post('/lien-he', ['website' => 'http://spam.example'] + self::CONTACT);

        $response->assertSessionHas('sent');
        $this->assertSame(0, Inquiry::count());
    }

    #[Test]
    public function sixth_contact_form_within_ten_minutes_is_throttled(): void
    {
        // Given
        foreach (range(1, 5) as $attempt) {
            $this->post('/lien-he', self::CONTACT);
        }

        // When
        $response = $this->post('/lien-he', self::CONTACT);

        // Then
        $response->assertSessionHasErrors('form');
        $this->assertSame(5, Inquiry::count());
    }

    /** Ô "Nhu cầu": có bắt khách tự chọn không, và mục nào đang được chọn. */
    private function assertTopicField(TestResponse $response, bool $mustChoose, ?string $selected): void
    {
        $response->assertOk();
        preg_match('#<select name="topic"([^>]*)>(.*?)</select>#s', $response->getContent(), $field);
        preg_match_all('#<option value="([^"]*)"[^>]*\bselected\b#', $field[2], $chosen);

        $this->assertSame($mustChoose, str_contains($field[1], 'required'));
        $this->assertSame($mustChoose, str_contains($field[2], '<option value=""'));
        $this->assertSame($selected === null ? [] : [$selected], $chosen[1]);
    }

    #[Test]
    public function contact_form_asks_for_a_topic_only_when_the_requested_one_does_not_exist(): void
    {
        foreach (['/lien-he', '/en/lien-he'] as $page) {
            $this->assertTopicField($this->get($page.'?dich-vu=Khong-co'), mustChoose: true, selected: '');
            $this->assertTopicField($this->get($page.'?'.http_build_query(['dich-vu' => 'Xử lý mùi'])), mustChoose: false, selected: 'Xử lý mùi');
            $this->assertTopicField($this->get($page), mustChoose: false, selected: null);
        }
    }

    #[Test]
    public function contact_form_without_a_topic_is_rejected(): void
    {
        $this->post('/lien-he', ['topic' => ''] + self::CONTACT)->assertSessionHasErrors('topic');

        $this->assertSame(0, Inquiry::count());
    }

    #[Test]
    public function chosen_topic_survives_an_error_on_another_field(): void
    {
        $response = $this->from('/lien-he?dich-vu=Khong-co')->followingRedirects()->post('/lien-he', ['phone' => 'abc'] + self::CONTACT);

        $this->assertTopicField($response, mustChoose: false, selected: 'Nhu cầu khác');
    }

    #[Test]
    public function topic_deleted_while_the_form_is_open_must_be_chosen_again(): void
    {
        Block::where('list', 'topics')->where('title', self::CONTACT['topic'])->delete();

        foreach (['/lien-he', '/en/lien-he'] as $page) {
            $response = $this->from($page)->followingRedirects()->post($page, self::CONTACT);

            $response->assertSee('role="alert"', false)->assertSee('Khách thử');
            $this->assertTopicField($response, mustChoose: true, selected: '');
        }
        $this->assertSame(0, Inquiry::count());
    }

    #[Test]
    public function page_title_and_meta_tags_are_escaped_exactly_once(): void
    {
        $this->get('/en/thiet-bi')->assertSee('<title>Equipment &amp; supplies | ', false)->assertDontSee('&amp;amp;', false);

        Post::where('slug', 'doc-dung-quy-chuan-nuoc-thai')->update(['title' => 'A "B" <script>alert(1)</script>', 'excerpt' => '"><script>alert(2)</script>']);

        $title = 'A &quot;B&quot; &lt;script&gt;alert(1)&lt;/script&gt; | Ngân Hà EC';
        $excerpt = '&quot;&gt;&lt;script&gt;alert(2)&lt;/script&gt;';
        $this->get('/tin-tuc/doc-dung-quy-chuan-nuoc-thai')
            ->assertSee("<title>{$title}</title>", false)
            ->assertSee('<meta property="og:title" content="'.$title.'">', false)
            ->assertSee('<meta name="description" content="'.$excerpt.'">', false)
            ->assertSee('<meta property="og:description" content="'.$excerpt.'">', false)
            ->assertDontSee('<script>alert(', false);
    }

    public static function englishPages(): array
    {
        return [['/en'], ['/en/gioi-thieu'], ['/en/dich-vu'], ['/en/dich-vu/tu-van-ho-so-moi-truong'], ['/en/cong-nghe'], ['/en/thiet-bi'], ['/en/thiet-bi/may-khuay'], ['/en/du-an'], ['/en/tin-tuc'], ['/en/tin-tuc/doc-dung-quy-chuan-nuoc-thai'], ['/en/lien-he']];
    }

    #[Test]
    #[DataProvider('englishPages')]
    public function english_page_renders_in_english_with_company_phone(string $path): void
    {
        $this->get($path)->assertOk()->assertSee('<html lang="en"', false)->assertSee('0987 810 694')->assertSee('Request a quote');
    }

    #[Test]
    public function vietnamese_page_stays_vietnamese(): void
    {
        $this->get('/')->assertSee('<html lang="vi"', false)->assertSee('Yêu cầu báo giá')->assertDontSee('Request a quote');
    }

    #[Test]
    public function english_pages_use_english_database_content_and_keep_links_under_en(): void
    {
        $this->get('/en/dich-vu/tu-van-ho-so-moi-truong')->assertSee('Environmental documentation consulting')->assertDontSee('Tư vấn hồ sơ môi trường');
        $this->get('/en/du-an')->assertSee('250 m³/day')->assertSee('Column B, QCVN 14:2008/BTNMT')->assertSee('href="/en/lien-he"', false);
        $this->get('/en')->assertSee('Ngân Hà Environment and Construction Co., Ltd')->assertSee('href="/en/cong-nghe#nuoc-thai"', false);
    }

    #[Test]
    public function english_page_falls_back_to_vietnamese_when_translation_is_empty(): void
    {
        Service::where('slug', 'tu-van-ho-so-moi-truong')->update(['title_en' => null]);

        $this->get('/en/dich-vu/tu-van-ho-so-moi-truong')->assertOk()->assertSee('Tư vấn hồ sơ môi trường');
    }

    #[Test]
    public function language_switch_links_to_the_same_page_in_the_other_language(): void
    {
        $this->get('/dich-vu')->assertSee('href="/en/dich-vu"', false);
        $this->get('/en/dich-vu')->assertSee('href="/dich-vu"', false);
        $this->get('/en/lien-he?dich-vu=X')->assertSee('href="/lien-he?dich-vu=X"', false);
        $this->get('/')->assertSee('href="/en"', false);
        $this->get('/en')->assertSee('hreflang="vi" href="'.url('/').'"', false);
    }

    #[Test]
    public function english_post_renders_english_markdown_body(): void
    {
        $this->get('/en/tin-tuc/doc-dung-quy-chuan-nuoc-thai')->assertSee('<h2>Column A and column B</h2>', false)->assertSee('Standards');
    }

    #[Test]
    public function english_removed_service_url_redirects_to_english_technology_page(): void
    {
        $this->get('/en/dich-vu/xu-ly-nuoc-thai-sinh-hoat')->assertStatus(301)->assertRedirect('/en/cong-nghe');
    }

    #[Test]
    public function english_unknown_page_is_an_english_not_found(): void
    {
        $this->get('/en/khong-co-trang-nay')->assertNotFound()->assertSee('Page not found');
    }

    #[Test]
    public function english_contact_form_stores_vietnamese_topic_and_redirects_back_to_english_page(): void
    {
        $response = $this->post('/en/lien-he', self::CONTACT);

        $response->assertRedirect('/en/lien-he#lien-he-form')->assertSessionHas('sent');
        $this->assertSame('Nhu cầu khác', Inquiry::sole()->topic);
        $this->get('/en/lien-he')->assertSee('Odour control</option>', false);
    }

    #[Test]
    public function english_contact_form_reports_errors_in_english(): void
    {
        $this->post('/en/lien-he', ['phone' => 'abc'] + self::CONTACT)->assertSessionHasErrors(['phone' => 'The phone number must have 9 to 15 digits.']);
        $this->post('/en/lien-he', ['name' => ''] + self::CONTACT)->assertSessionHasErrors(['name' => 'The name field is required.']);
    }
}
