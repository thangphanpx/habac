<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin', 'password' => 'mat-khau-cu-123']);
        $this->actingAs($this->admin);
    }

    #[Test]
    public function admin_creates_user_with_role_and_lowercased_email(): void
    {
        $this->post('/admin/users', ['name' => 'Biên tập', 'email' => 'BT@Test.vn', 'password' => 'mat-khau-moi-123', 'role' => 'editor']);

        $this->assertSame('editor', User::where('email', 'bt@test.vn')->sole()->role);
    }

    #[Test]
    public function admin_cannot_lower_own_role(): void
    {
        $this->put("/admin/users/{$this->admin->id}", ['name' => 'A', 'role' => 'editor', 'active' => '1'])->assertSessionHasErrors('user');

        $this->assertSame('admin', $this->admin->fresh()->role);
    }

    #[Test]
    public function admin_cannot_deactivate_own_account(): void
    {
        $this->put("/admin/users/{$this->admin->id}", ['name' => 'A', 'role' => 'admin'])->assertSessionHasErrors('user');

        $this->assertTrue($this->admin->fresh()->active);
    }

    #[Test]
    public function admin_cannot_delete_own_account(): void
    {
        $this->delete("/admin/users/{$this->admin->id}")->assertSessionHasErrors('user');

        $this->assertModelExists($this->admin);
    }

    #[Test]
    public function admin_resets_other_user_password_without_touching_others(): void
    {
        $other = User::factory()->create(['role' => 'support']);

        $this->put("/admin/users/{$other->id}", ['name' => $other->name, 'role' => 'support', 'active' => '1', 'password' => 'mat-khau-moi-123']);

        $this->assertTrue(Hash::check('mat-khau-moi-123', $other->fresh()->password));
    }

    #[Test]
    public function password_change_requires_current_password(): void
    {
        $this->put('/admin/account/password', ['current' => 'sai', 'password' => 'mat-khau-moi-123', 'password_confirmation' => 'mat-khau-moi-123'])
            ->assertSessionHasErrors('current');

        $this->assertTrue(Hash::check('mat-khau-cu-123', $this->admin->fresh()->password));
    }

    #[Test]
    public function company_phone_change_appears_on_site(): void
    {
        $this->put('/admin/settings', ['company' => 'Ngân Hà', 'address' => 'Hà Nội', 'phone' => '0900 000 111', 'email' => 'lh@nganha.vn']);

        $this->get('/lien-he')->assertSee('0900 000 111')->assertSee('tel:0900000111', false);
        $this->assertSame('lh@nganha.vn', Setting::values()['email']);
    }

    #[Test]
    public function english_company_name_and_address_appear_only_on_the_english_site(): void
    {
        $this->put('/admin/settings', ['company' => 'Ngân Hà', 'company_en' => 'Ngan Ha Co', 'address' => 'Hà Nội', 'address_en' => 'Hanoi City', 'phone' => '0900 000 111', 'email' => 'lh@nganha.vn']);

        $this->get('/en/lien-he')->assertSee('Hanoi City')->assertDontSee('Hà Nội');
        $this->get('/lien-he')->assertSee('Hà Nội')->assertDontSee('Hanoi City');
    }
}
