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
    public function admin_cannot_reset_own_password_without_the_current_one(): void
    {
        $this->put("/admin/users/{$this->admin->id}", ['name' => 'A', 'role' => 'admin', 'active' => '1', 'password' => 'mat-khau-moi-123'])->assertSessionHasErrors('user');

        $this->assertTrue(Hash::check('mat-khau-cu-123', $this->admin->fresh()->password));
    }

    #[Test]
    public function own_role_and_access_are_locked_on_the_users_screen(): void
    {
        $html = $this->get('/admin/users')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#<select[^>]*name="role"[^>]*disabled#', $html);
        $this->assertStringNotContainsString('type="checkbox"', $html);
        $this->assertStringNotContainsString("xoa-{$this->admin->id}", $html);
    }

    #[Test]
    public function failed_change_reopens_only_that_user_with_what_was_typed(): void
    {
        [$first, $second] = User::factory()->count(2)->create(['name' => 'Tên cũ', 'role' => 'support']);
        $this->from('/admin/users')->put("/admin/users/{$second->id}", ['form' => "user-{$second->id}", 'name' => 'Tên vừa gõ', 'role' => 'editor', 'password' => 'ngan']);

        $html = $this->get('/admin/users')->assertSee('còn 1 chỗ cần sửa')->assertDontSee('value="ngan"', false)->getContent();

        $this->assertSame(1, substr_count($html, 'value="Tên vừa gõ"'));
        $this->assertSame(1, substr_count($html, 'value="Tên cũ"'));
        $this->assertSame(1, preg_match_all('#<details class="user"\s+open#', $html));
        $this->assertSame('Tên cũ', $second->fresh()->name);
    }

    #[Test]
    public function password_change_requires_current_password_and_keeps_no_password_in_the_session(): void
    {
        $this->put('/admin/account/password', ['current_password' => 'sai-mat-khau', 'password' => 'mat-khau-moi-123', 'password_confirmation' => 'mat-khau-moi-123'])
            ->assertSessionHasErrors('current_password');

        $session = json_encode(session()->all());
        $this->assertStringNotContainsString('sai-mat-khau', $session);
        $this->assertStringNotContainsString('mat-khau-moi-123', $session);
        $this->assertTrue(Hash::check('mat-khau-cu-123', $this->admin->fresh()->password));
    }

    #[Test]
    public function password_change_reports_a_wrong_repeat_in_vietnamese_and_then_works(): void
    {
        $data = ['current_password' => 'mat-khau-cu-123', 'password' => 'mat-khau-moi-123'];

        $this->put('/admin/account/password', $data + ['password_confirmation' => 'khac'])->assertSessionHasErrors(['password' => 'Hai lần nhập mật khẩu mới chưa giống nhau.']);
        $this->put('/admin/account/password', $data + ['password_confirmation' => 'mat-khau-moi-123'])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('mat-khau-moi-123', $this->admin->fresh()->password));
    }

    #[Test]
    public function company_form_reminds_about_english_and_stores_the_address_on_one_line(): void
    {
        $this->get('/admin/settings')->assertSee('nhớ sửa cả tên English')->assertSee('nhớ sửa cả địa chỉ English');

        $this->put('/admin/settings', ['company' => 'Ngân Hà', 'address' => "Số 10\r\nHà Nội", 'phone' => '0900 000 111', 'phone2' => '', 'email' => 'lh@nganha.vn'])->assertSessionHas('view_url', '/lien-he');

        $this->assertSame('Số 10 Hà Nội', Setting::values()['address']);
        $this->assertSame('', Setting::values()['phone2']);
    }

    #[Test]
    public function company_phone_change_appears_on_site(): void
    {
        $this->put('/admin/settings', ['company' => 'Ngân Hà', 'address' => 'Hà Nội', 'phone' => '0900 000 111', 'email' => 'lh@nganha.vn']);

        $this->get('/lien-he')->assertSee('0900 000 111')->assertSee('tel:0900000111', false);
        $this->assertSame('lh@nganha.vn', Setting::values()['email']);
    }

    #[Test]
    public function company_phone_boxes_take_one_number_each(): void
    {
        $company = ['company' => 'Ngân Hà', 'address' => 'Hà Nội', 'email' => 'lh@nganha.vn'];
        foreach (['gọi văn phòng', '0911 222 333 - 0922 333 444', '12345'] as $wrong) {
            $this->put('/admin/settings', $company + ['phone' => $wrong])->assertSessionHasErrors('phone');
            $this->put('/admin/settings', $company + ['phone' => '0900 000 111', 'phone2' => $wrong])->assertSessionHasErrors('phone2');
        }
        foreach (['+84 (0) 912-345.678', '1900 1234'] as $right) {
            $this->put('/admin/settings', $company + ['phone' => $right])->assertSessionHasNoErrors();
        }
    }

    #[Test]
    public function english_company_name_and_address_appear_only_on_the_english_site(): void
    {
        $this->put('/admin/settings', ['company' => 'Ngân Hà', 'company_en' => 'Ngan Ha Co', 'address' => 'Hà Nội', 'address_en' => 'Hanoi City', 'phone' => '0900 000 111', 'email' => 'lh@nganha.vn']);

        $this->get('/en/lien-he')->assertSee('Hanoi City')->assertDontSee('Hà Nội');
        $this->get('/lien-he')->assertSee('Hà Nội')->assertDontSee('Hanoi City');
    }
}
