<?php

namespace Tests\Feature;

use App\Models\Block;
use App\Models\Text;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public static function permissionMatrix(): array
    {
        $pages = ['/admin/services', '/admin/inquiries', '/admin/settings', '/admin/users', '/admin/pages', '/admin/pages/home', '/admin/steps', '/admin/technologies', '/admin/lists', '/admin'];
        $allowed = [
            'admin' => [200, 200, 200, 200, 200, 200, 200, 200, 200, 200],
            'editor' => [200, 403, 403, 403, 200, 200, 200, 200, 200, 200],
            'support' => [403, 200, 403, 403, 403, 403, 403, 403, 403, 200],
        ];

        return collect($allowed)->flatMap(fn (array $statuses, string $role) => collect($pages)->mapWithKeys(
            fn (string $page, int $i) => ["{$role} {$page}" => [$role, $page, $statuses[$i]]],
        ))->all();
    }

    #[Test]
    #[DataProvider('permissionMatrix')]
    public function role_sees_only_allowed_sections(string $role, string $page, int $status): void
    {
        $this->actingAs(User::factory()->create(['role' => $role]))->get($page)->assertStatus($status);
    }

    #[Test]
    public function guest_is_redirected_to_login(): void
    {
        $this->get('/admin/services')->assertRedirect('/admin/login');
    }

    #[Test]
    public function page_and_list_changes_need_the_content_permission(): void
    {
        $step = Block::where('list', 'steps')->first();
        $title = md5('Giới thiệu Ngân Hà EC');
        $picture = md5('image:pipework');
        Text::create(['hash' => $picture, 'key' => 'image:pipework', 'vi' => '/uploads/a.png']);
        $positions = Block::where('list', 'steps')->pluck('position', 'id');
        $actions = [
            ['PUT', '/admin/pages/about', ['texts' => [$title => ['vi' => 'Bị sửa']], 'reset_images' => [$picture]]],
            ['POST', '/admin/steps', ['title' => 'Bị thêm', 'text' => 'X', 'position' => 0]],
            ['PUT', "/admin/steps/{$step->id}", ['title' => 'Bị sửa', 'text' => 'X', 'position' => 0]],
            ['DELETE', "/admin/steps/{$step->id}", []],
            ['PUT', '/admin/steps/order', ['ids' => $positions->keys()->reverse()->values()->all()]],
            ['PUT', "/admin/steps/{$step->id}/published", ['published' => 0]],
        ];

        foreach ($actions as [$method, $url, $data]) {
            $this->call($method, $url, $data)->assertRedirect('/admin/login');
        }
        $this->actingAs(User::factory()->create(['role' => 'support']));
        foreach ($actions as [$method, $url, $data]) {
            $this->call($method, $url, $data)->assertForbidden();
        }

        $this->assertSame([$picture], Text::pluck('hash')->all());
        $this->assertSame($step->title, $step->fresh()->title);
        $this->assertTrue($step->fresh()->published);
        $this->assertEquals($positions, Block::where('list', 'steps')->pluck('position', 'id'));
        $this->assertDatabaseMissing('blocks', ['title' => 'Bị thêm']);
    }

    #[Test]
    public function correct_password_logs_in(): void
    {
        $user = User::factory()->create(['email' => 'a@test.vn', 'password' => 'mat-khau-dung-123', 'role' => 'support']);

        $this->post('/admin/login', ['email' => 'A@test.vn', 'password' => 'mat-khau-dung-123'])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    #[Test]
    public function wrong_password_is_rejected(): void
    {
        User::factory()->create(['email' => 'a@test.vn']);

        $this->post('/admin/login', ['email' => 'a@test.vn', 'password' => 'sai-mat-khau'])->assertSessionHasErrors('email');
        $this->from('/admin/login')->followingRedirects()->post('/admin/login', ['email' => 'a@test.vn', 'password' => 'sai-mat-khau'])->assertSee('Email hoặc mật khẩu không đúng.')->assertSee('value="a@test.vn"', false)->assertDontSee('sai-mat-khau');

        $this->assertGuest();
    }

    #[Test]
    public function inactive_user_cannot_log_in(): void
    {
        User::factory()->create(['email' => 'a@test.vn', 'password' => 'mat-khau-dung-123', 'active' => false]);

        $this->post('/admin/login', ['email' => 'a@test.vn', 'password' => 'mat-khau-dung-123']);

        $this->assertGuest();
    }

    #[Test]
    public function eleventh_failed_login_is_locked_even_with_correct_password(): void
    {
        // Given
        User::factory()->create(['email' => 'a@test.vn', 'password' => 'mat-khau-dung-123']);
        foreach (range(1, 10) as $attempt) {
            $this->post('/admin/login', ['email' => 'a@test.vn', 'password' => 'sai']);
        }

        // When
        $this->post('/admin/login', ['email' => 'a@test.vn', 'password' => 'mat-khau-dung-123']);

        // Then
        $this->assertGuest();
    }

    #[Test]
    public function deactivated_user_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->create(['role' => 'editor']);
        $this->actingAs($user);
        $user->update(['active' => false]);

        $this->get('/admin/services')->assertRedirect('/admin/login');

        $this->assertGuest();
    }

    #[Test]
    public function role_change_applies_on_next_request(): void
    {
        $user = User::factory()->create(['role' => 'editor']);
        $this->actingAs($user);
        $user->update(['role' => 'support']);

        $this->get('/admin/inquiries')->assertOk();
    }
}
