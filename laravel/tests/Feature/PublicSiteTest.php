<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
