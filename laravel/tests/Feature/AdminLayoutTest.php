<?php

namespace Tests\Feature;

use App\Models\Block;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\Technology;
use App\Models\User;
use App\Support\ContentTypes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/** Khung trang quản trị, thành phần dùng chung và các việc nhanh ở danh sách (sắp xếp, hiện/ẩn). */
class AdminLayoutTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(string $role): void
    {
        $this->actingAs(User::factory()->create(['role' => $role]));
    }

    #[Test]
    public function menu_shows_only_what_the_role_may_open_and_counts_new_inquiries(): void
    {
        foreach (['new', 'new', 'done'] as $status) {
            Inquiry::create(['name' => 'Khách', 'phone' => '0912345678', 'topic' => 'Khác', 'status' => $status]);
        }

        $this->signIn('support');
        $this->get('/admin')->assertSee('<span class="badge-new">2<span', false)->assertSee('href="/admin/inquiries"', false)
            ->assertDontSee('href="/admin/projects"', false)->assertDontSee('href="/admin/users"', false);

        $this->signIn('editor');
        $this->get('/admin')->assertSee('href="/admin/projects"', false)
            ->assertDontSee('badge-new')->assertDontSee('href="/admin/inquiries"', false)->assertDontSee('href="/admin/settings"', false);
    }

    #[Test]
    public function every_small_list_is_reachable_with_its_item_count_and_keeps_its_menu_entry_current(): void
    {
        $this->signIn('editor');
        Block::where('list', 'steps')->skip(2)->take(100)->get()->each->delete();

        $page = $this->get('/admin/lists')->assertSeeInOrder(['Quy trình làm việc', 'Trang chủ, Giới thiệu', '2 mục']);

        $this->assertCount(13, ContentTypes::lists());
        foreach (array_keys(ContentTypes::lists()) as $type) {
            $page->assertSee("href=\"/admin/{$type}\"", false);
        }
        $this->assertMatchesRegularExpression('#href="/admin/lists"\s+aria-current="page"#', $this->get('/admin/steps')->getContent());
    }

    #[Test]
    public function errors_link_to_their_field_and_the_typed_text_comes_back_escaped(): void
    {
        $this->signIn('editor');
        $this->from('/admin/faq/create')->post('/admin/faq', ['title' => '', 'text' => '<b>đã gõ</b>', 'position' => 1]);

        $this->get('/admin/faq/create')->assertSee('còn 1 chỗ cần sửa')->assertSee('<a href="#f-title">', false)->assertSee('aria-describedby="e-title"', false)
            ->assertSee('<b>đã gõ</b>')->assertDontSee('<b>đã gõ</b>', false);
    }

    #[Test]
    public function field_of_another_form_on_the_page_ignores_the_sent_data_and_passwords_are_never_printed(): void
    {
        $this->app['request']->setLaravelSession($this->app['session.store']);
        session()->flash('_old_input', ['name' => 'Vừa gõ', 'password' => 'bi-mat']);

        $this->withViewErrors(['name' => 'Sai tên']);
        $this->blade('<x-admin.field name="name" label="Tên" value="Đang lưu" />')->assertSee('value="Vừa gõ"', false)->assertSee('Sai tên');
        $this->blade('<x-admin.field name="name" label="Tên" value="Đang lưu" :sent="false" />')->assertSee('value="Đang lưu"', false)->assertDontSee('Sai tên');
        $this->blade('<x-admin.field name="password" label="Mật khẩu" type="password" />')->assertDontSee('bi-mat');
    }

    #[Test]
    public function pair_passes_its_options_to_both_languages_and_only_requires_vietnamese(): void
    {
        $this->withViewErrors([]);

        $html = (string) $this->blade('<x-admin.pair name="text" label="Mô tả" value="A &amp; B" en="C" type="textarea" maxlength="300" required when="done" />');

        $this->assertStringContainsString('data-when="done"', $html);
        $this->assertSame(2, substr_count($html, 'maxlength="300"'));
        $this->assertSame(1, substr_count($html, 'required="required"'));
        $this->assertMatchesRegularExpression('#<label class="field en".*<textarea[^>]*name="text_en"[^>]*>C</textarea>#s', $html);
    }

    #[Test]
    public function order_of_the_sent_items_is_saved_and_the_others_keep_their_place(): void
    {
        $this->signIn('editor');
        [$a, $b, $c, $d] = $this->steps();

        $this->putJson('/admin/steps/order', ['ids' => [$d, $b]])->assertNoContent();
        $this->assertSame([$a, $d, $c, $b], $this->steps());

        $this->put('/admin/steps/order', ['ids' => [$a, $d, $c, $b], 'move' => "{$c}:up"])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame([$a, $c, $d, $b], $this->steps());

        $this->put('/admin/steps/order', ['ids' => [$a, $c, $d, $b], 'move' => "{$a}:up"])->assertSessionHasNoErrors();
        $this->assertSame([$a, $c, $d, $b], $this->steps());
    }

    #[Test]
    public function order_with_items_of_another_list_or_of_a_type_without_order_is_rejected(): void
    {
        $this->signIn('editor');
        $before = $this->steps();
        $other = Block::where('list', 'pillars')->value('id');

        foreach ([[$before[1], $other], [$before[1], $before[1]], [], ['x']] as $ids) {
            $this->putJson('/admin/steps/order', ['ids' => $ids])->assertUnprocessable();
        }
        $this->putJson('/admin/posts/order', ['ids' => [1]])->assertNotFound();

        $this->assertSame($before, $this->steps());
    }

    #[Test]
    public function switch_hides_and_shows_an_item_of_its_own_list_only(): void
    {
        $this->signIn('editor');
        $step = Block::where('list', 'steps')->first();

        $this->putJson("/admin/steps/{$step->id}/published", ['published' => '0'])->assertNoContent();
        $this->get('/dich-vu')->assertDontSee("<h3>{$step->title}</h3>", false);
        $this->put("/admin/steps/{$step->id}/published", ['published' => '1'])->assertRedirect()->assertSessionHas('status');
        $this->get('/dich-vu')->assertSee("<h3>{$step->title}</h3>", false);

        $this->putJson("/admin/faq/{$step->id}/published", ['published' => '0'])->assertNotFound();
        $this->putJson("/admin/steps/{$step->id}/published", [])->assertUnprocessable();
        $this->assertTrue($step->fresh()->published);
    }

    #[Test]
    public function project_list_names_the_client_when_deleting_and_hides_the_placeholder_photo(): void
    {
        $this->signIn('editor');
        Project::query()->delete();
        $row = ['title' => 'Hệ thống xử lý nước thải', 'image' => asset_image('construction'), 'position' => 1];
        Project::create($row + ['client' => 'Công ty A & "B"', 'category' => 'ongoing']);

        $this->get('/admin/projects')->assertSee('data-confirm-text="Công ty A &amp; &quot;B&quot;'."\n".'Mục này sẽ mất', false)
            ->assertSee('class="thumb tile"', false)->assertDontSee('construction.webp');

        Project::query()->update(['category' => 'done']); // ảnh thật của nhóm khác vẫn hiện
        $this->get('/admin/projects')->assertSee('construction.webp')->assertDontSee('class="thumb tile"', false);
    }

    #[Test]
    public function missing_english_counts_only_vietnamese_text_without_a_translation(): void
    {
        $item = new Block(['title' => 'An toàn', 'title_en' => 'Safety', 'text' => 'Đúng quy chuẩn', 'text_en' => '', 'subtitle' => '250 m³', 'icon' => 'drop']);
        $this->assertSame(['text'], $item->missingEnglish());

        $technology = new Technology(['title' => 'AO-MBBR', 'chips' => ['MBR', 'Khử mùi'], 'chips_en' => [], 'sources' => ['Bệnh viện'], 'sources_en' => ['Hospitals']]);
        $this->assertSame(['chips'], $technology->missingEnglish());
    }

    /** @return list<int> */
    private function steps(): array
    {
        return Block::where('list', 'steps')->ordered()->limit(4)->pluck('id')->all();
    }
}
