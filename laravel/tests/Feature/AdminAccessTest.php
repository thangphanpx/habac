<?php

namespace Tests\Feature;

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
        $pages = ['/admin/services', '/admin/inquiries', '/admin/settings', '/admin/users'];
        $allowed = [
            'admin' => [200, 200, 200, 200],
            'editor' => [200, 403, 403, 403],
            'support' => [403, 200, 403, 403],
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

    #[Test]
    public function admin_home_sends_editor_to_content(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'editor']))->get('/admin')->assertRedirect('/admin/services');
    }
}
