<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/** Bong bóng trợ lý trong khung trang quản trị. */
class AssistantBubbleTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function bubble_suggests_only_work_the_role_may_do(): void
    {
        $examples = [
            'admin' => ['Có yêu cầu tư vấn nào mới', 'Thêm dự án mới', 'Đổi số điện thoại công ty'],
            'editor' => ['Thêm dự án mới', 'Viết một tin'],
            'support' => ['Có yêu cầu tư vấn nào mới', 'Ghi chú cho yêu cầu mới nhất'],
        ];
        foreach ($examples as $role => $expected) {
            $page = $this->actingAs(User::factory()->create(['role' => $role]))->get('/admin')->assertOk()->assertSee('data-assistant', false)->assertSee($expected);
            foreach (array_diff(array_merge(...array_values($examples)), $expected) as $other) {
                if ($role !== 'admin') {
                    $page->assertDontSee($other);
                }
            }
        }
    }

    #[Test]
    public function bubble_escapes_the_user_name_and_loads_its_files(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'name' => '<b>Hà</b>']))->get('/admin')
            ->assertSee('Xin chào &lt;b&gt;Hà&lt;/b&gt;', false)
            ->assertSee('/assets/assistant.css?v=', false)->assertSee('/assets/assistant.js?v=', false);
        $this->assertFileExists(public_path('assets/assistant.css'));
        $this->assertFileExists(public_path('assets/assistant.js'));
    }

    #[Test]
    public function bubble_is_absent_from_the_login_page_and_the_full_screen_page_editor(): void
    {
        $this->get('/admin/login')->assertOk()->assertDontSee('data-assistant', false)->assertDontSee('assistant.js');
        $this->actingAs(User::factory()->create(['role' => 'editor']))->get('/admin/pages/home')->assertOk()
            ->assertDontSee('data-assistant', false)->assertDontSee('assistant.js');
    }
}
