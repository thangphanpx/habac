<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AdminInquiryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => 'support']));
    }

    private function inquiry(array $data = []): Inquiry
    {
        return Inquiry::create($data + ['name' => 'Khách Thử', 'phone' => '0912 345 601', 'topic' => 'Xử lý nước thải']);
    }

    public static function phones(): array
    {
        return [
            ['0912 345 601', '0912345601'],
            ['+84 912 345 601', '0912345601'],
            ['84912345601', '0912345601'],
            ['(+84) 0912.345.601', '0912345601'],
            ['0084 912-345-601', '0912345601'],
            ['912345601', '0912345601'],
            ['+84 24 3765 4321', '02437654321'],
            ['0842345601', '0842345601'],
            ['+1 415 555 2671', '+14155552671'],
        ];
    }

    #[Test]
    #[DataProvider('phones')]
    public function call_and_zalo_links_use_the_number_in_its_local_form(string $typed, string $dial): void
    {
        $inquiry = $this->inquiry(['phone' => $typed]);

        $this->get("/admin/inquiries?xem={$inquiry->id}")->assertSee("href=\"tel:{$dial}\"", false)
            ->assertSee('href="https://zalo.me/'.ltrim($dial, '+').'"', false)->assertSee("Gọi {$typed}");
    }

    #[Test]
    public function search_finds_a_name_or_a_number_however_it_was_typed(): void
    {
        $this->inquiry(['name' => 'Bao Nam', 'phone' => '0912 345 601']);
        $this->inquiry(['name' => 'Lan Chi', 'phone' => '+84 (987) 654-302']);
        $found = fn (string $q) => $this->get('/admin/inquiries?'.http_build_query(['q' => $q]))->assertOk()->viewData('inquiries')->pluck('name')->all();

        foreach (['0912345601', '0912 345 601', '+84912345601', '84 912 345 601', '345601', '0912.345', 'bao', 'Nam'] as $q) {
            $this->assertSame(['Bao Nam'], $found($q), $q);
        }
        foreach (['0987654302', '+84 987 654 302', '654302', '302'] as $q) {
            $this->assertSame(['Lan Chi'], $found($q), $q);
        }
        $this->inquiry(['name' => 'Đinh Đang', 'phone' => '0900000000']);
        foreach (['dinh dang', 'Đinh', 'đang', 'ĐINH', 'đính'] as $q) {
            $this->assertSame(['Đinh Đang'], $found($q), $q);
        }
        $this->assertSame([], $found('0999999999'));
        $this->assertSame([], $found('+'));
        $this->get('/admin/inquiries?q=0999999999')->assertSee('Không tìm thấy yêu cầu nào');
    }

    #[Test]
    public function tabs_count_the_search_result_and_links_keep_the_filters(): void
    {
        $this->inquiry(['name' => 'An Một']);
        $done = $this->inquiry(['name' => 'An Hai', 'status' => 'done']);
        $this->inquiry(['name' => 'Bình', 'status' => 'done']);

        $page = $this->get('/admin/inquiries?q=An&status=done');

        $this->assertSame(['An Hai'], $page->viewData('inquiries')->pluck('name')->all());
        $this->assertEquals(['done' => 1, 'new' => 1], $page->viewData('counts')->all());
        $page->assertSee("href=\"/admin/inquiries?q=An&amp;status=done&amp;xem={$done->id}\"", false)->assertSee('href="/admin/inquiries?q=An"', false);
    }

    #[Test]
    public function older_enquiries_are_reachable_page_by_page(): void
    {
        foreach (range(1, 51) as $i) {
            $this->inquiry(['name' => "Khách số {$i}"]);
        }

        $this->get('/admin/inquiries')->assertSee('Khách số 51')->assertDontSee('<b>Khách số 1</b>', false)
            ->assertSee('href="/admin/inquiries?page=2"', false)->assertDontSee('yêu cầu mới hơn');
        $this->get('/admin/inquiries?page=2')->assertSee('<b>Khách số 1</b>', false)
            ->assertSee('href="/admin/inquiries?page=1"', false)->assertDontSee('yêu cầu cũ hơn');
    }

    #[Test]
    public function first_enquiry_is_shown_beside_the_list_but_only_an_opened_one_replaces_it_on_a_phone(): void
    {
        $older = $this->inquiry(['message' => 'Nội dung cũ']);
        $this->inquiry(['message' => 'Nội dung mới']);

        $this->get('/admin/inquiries')->assertSee('<p class="message">Nội dung mới</p>', false)->assertDontSee('has-selection');
        $this->get("/admin/inquiries?xem={$older->id}")->assertSee('<p class="message">Nội dung cũ</p>', false)->assertSee('has-selection');
        $this->get('/admin/inquiries?xem=999')->assertOk()->assertDontSee('has-selection');
    }

    #[Test]
    public function one_click_saves_status_and_note_and_keeps_the_enquiry_open_in_the_same_list(): void
    {
        $inquiry = $this->inquiry();

        $this->put("/admin/inquiries/{$inquiry->id}?status=new&q=Th", ['status' => 'in_progress', 'note' => 'Đã gọi'])
            ->assertRedirect("/admin/inquiries?status=new&q=Th&xem={$inquiry->id}");

        $this->assertSame(['in_progress', 'Đã gọi'], [$inquiry->fresh()->status, $inquiry->fresh()->note]);
        $this->get("/admin/inquiries?status=new&q=Th&xem={$inquiry->id}")->assertSee('Đã gọi</textarea>', false);
    }

    #[Test]
    public function invalid_change_is_rejected_and_the_typed_note_comes_back(): void
    {
        $inquiry = $this->inquiry(['note' => 'Cũ']);
        $url = "/admin/inquiries/{$inquiry->id}?status=done";

        // Thiếu trạng thái trong form thì không được lấy thẻ đang lọc trên địa chỉ làm trạng thái mới.
        $this->put($url, ['note' => 'Vừa gõ'])->assertSessionHasErrors('status');
        $this->get("/admin/inquiries?xem={$inquiry->id}")->assertSee('Vừa gõ</textarea>', false);
        $this->put($url, ['status' => 'spam'])->assertSessionHasErrors('status');
        $this->put($url, ['status' => 'done', 'note' => str_repeat('a', 2001)])->assertSessionHasErrors('note');

        $this->assertSame(['new', 'Cũ'], [$inquiry->fresh()->status, $inquiry->fresh()->note]);
    }

    #[Test]
    public function deleting_goes_back_to_the_filtered_list(): void
    {
        $inquiry = $this->inquiry();

        $this->delete("/admin/inquiries/{$inquiry->id}?status=new")->assertRedirect('/admin/inquiries?status=new');

        $this->assertModelMissing($inquiry);
    }

    #[Test]
    public function text_typed_by_a_visitor_is_escaped(): void
    {
        $bad = '"><script>alert(1)</script>';
        $inquiry = $this->inquiry(['name' => $bad, 'topic' => $bad, 'message' => $bad, 'email' => 'a?bcc=x@example.com']);

        foreach (['/admin', "/admin/inquiries?xem={$inquiry->id}", '/admin/inquiries?'.http_build_query(['q' => $bad, 'status' => $bad])] as $url) {
            $this->get($url)->assertOk()->assertDontSee($bad, false)->assertDontSee('<script>alert', false);
        }
        $this->get('/admin/inquiries')->assertSee('href="mailto:a%3Fbcc%3Dx@example.com"', false);
    }

    #[Test]
    public function strange_addresses_do_not_break_the_page(): void
    {
        $this->inquiry();

        foreach (['q[]=a', 'status[]=new', 'status=la', 'page=abc', 'page[]=2', 'xem=abc', 'xem[]=1'] as $query) {
            $this->get("/admin/inquiries?{$query}")->assertOk()->assertSee('Khách Thử');
        }
    }

    #[Test]
    public function sent_time_is_written_for_the_office_in_vietnam(): void
    {
        $this->travelTo(Carbon::parse('2026-12-23 18:30', 'UTC')); // 01:30 ngày 24 ở Việt Nam

        foreach (['2026-12-23 17:05' => '00:05 hôm nay', '2026-12-23 09:30' => 'Hôm qua, 16:30', '2026-12-20 17:00' => '21/12/2026'] as $utc => $text) {
            $inquiry = $this->inquiry();
            $inquiry->created_at = Carbon::parse($utc, 'UTC');
            $this->assertSame($text, $inquiry->sentAt());
        }
    }
}
