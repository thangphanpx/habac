<?php

namespace Tests\Feature;

use App\Models\Block;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AdminOverviewTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(string $role): void
    {
        $this->actingAs(User::factory()->create(['role' => $role]));
    }

    #[Test]
    public function new_enquiries_are_counted_and_the_latest_ones_can_be_called(): void
    {
        $this->signIn('support');
        $this->get('/admin')->assertSee('Không có yêu cầu mới');
        foreach (range(1, 6) as $i) {
            Inquiry::create(['name' => "Khách {$i}", 'phone' => "+84 91234560{$i}", 'topic' => 'Khác']);
        }
        Inquiry::create(['name' => 'Khách cũ', 'phone' => '0900000000', 'topic' => 'Khác', 'status' => 'done']);

        $this->get('/admin')->assertSee('6 yêu cầu mới chưa xử lý')->assertSee('Khách 6')->assertSee('href="tel:0912345606"', false)
            ->assertDontSee('<b>Khách 1</b>', false)->assertDontSee('Khách cũ');
    }

    private function makeProject(string $title): Project
    {
        return Project::create(['title' => $title, 'client' => 'Công ty Thử', 'category' => 'done', 'image' => '/uploads/thu.png', 'published' => true]);
    }

    private function makePost(int $day): Post
    {
        return Post::create(['slug' => "bai-{$day}", 'title' => "Bài ngày {$day}", 'category' => 'tech', 'excerpt' => 'Tóm tắt', 'body' => 'Nội dung', 'published' => true, 'created_at' => "2026-12-{$day}"]);
    }

    #[Test]
    public function each_role_sees_only_its_own_blocks(): void
    {
        $this->makeProject('Trạm thử');
        $this->makePost(10);
        $seen = ['admin' => ['Xem tất cả', 'Nên xem lại', 'Dự án, ảnh mới thêm', 'Tin tức mới nhất', 'Việc hay làm', 'Đổi số điện thoại'], 'editor' => ['Xem tất cả', 'Nên xem lại', 'Dự án, ảnh mới thêm', 'Tin tức mới nhất', 'Việc hay làm'], 'support' => ['Xem tất cả']];

        foreach ($seen as $role => $texts) {
            $this->signIn($role);
            $page = $this->get('/admin')->assertOk();
            foreach ($seen['admin'] as $text) {
                in_array($text, $texts, true) ? $page->assertSee($text) : $page->assertDontSee($text);
            }
        }
    }

    #[Test]
    public function items_without_english_and_hidden_items_link_to_where_they_are_fixed(): void
    {
        $this->signIn('editor');
        foreach ([Project::class, Post::class, Block::class] as $model) {
            $model::query()->delete();
        }
        $project = Project::create(['title' => 'Trạm xử lý thử', 'category' => 'done', 'image' => '/a.png', 'published' => true]);
        $hiddenPhoto = Project::create(['title' => 'Ảnh thử', 'category' => 'khac', 'image' => '/a.png', 'published' => false]);
        foreach ([1, 2] as $i) {
            Block::create(['list' => 'faq', 'title' => "Hỏi gì {$i}?", 'published' => true]);
            Block::create(['list' => 'steps', 'title' => "Bước ẩn {$i}", 'published' => false]);
        }

        $this->get('/admin')
            ->assertSeeInOrder(['1 dự án chưa có bản English', 'Trạm xử lý thử'])->assertSee("href=\"/admin/projects/{$project->id}/edit\"", false)
            ->assertSee('2 mục “Câu hỏi thường gặp” chưa có bản English')->assertSee('href="/admin/faq"', false)
            ->assertSee('3 mục đang ẩn khỏi website')->assertSee("href=\"/admin/projects/{$hiddenPhoto->id}/edit\">1 ảnh công trình</a>", false)
            ->assertSee('href="/admin/steps">2 mục “Quy trình làm việc”</a>', false)
            ->assertDontSee('“Quy trình làm việc” chưa có bản English')->assertDontSee('ảnh công trình chưa có bản English');
    }

    #[Test]
    public function latest_projects_and_posts_are_listed_with_picture_date_and_edit_link(): void
    {
        $this->signIn('editor');
        $projects = array_map($this->makeProject(...), ['Trạm 1', 'Trạm 2', 'Trạm 3', 'Trạm 4']);
        $post = $this->makePost(12);
        array_map($this->makePost(...), [9, 11, 10]);

        $page = $this->get('/admin')->assertSee("href=\"/admin/projects/{$projects[3]->id}/edit\"", false)->assertSee("href=\"/admin/posts/{$post->id}/edit\"", false)
            ->assertSeeInOrder(['src="/uploads/thu.png"', 'Trạm 4', 'Công ty Thử', now()->format('d/m/Y'), 'Bài ngày 12', '12/12/2026'], false);

        $this->assertSame(['Trạm 4', 'Trạm 3', 'Trạm 2'], $page->viewData('latest')['projects'][1]->pluck('title')->all());
        $this->assertSame(['Bài ngày 12', 'Bài ngày 11', 'Bài ngày 10'], $page->viewData('latest')['posts'][1]->pluck('title')->all());
    }

    #[Test]
    public function number_of_queries_does_not_grow_with_the_content(): void
    {
        $this->signIn('admin');
        $count = function () {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->get('/admin')->assertOk();

            return count(DB::getQueryLog());
        };
        $before = $count();
        foreach (range(1, 20) as $i) {
            Block::create(['list' => 'faq', 'title' => "Hỏi gì {$i}?", 'published' => $i % 2]);
            Inquiry::create(['name' => "Khách {$i}", 'phone' => '0912345601', 'topic' => 'Khác']);
        }

        $this->assertSame($before, $count());
        $this->assertLessThanOrEqual(10, $before);
    }
}
