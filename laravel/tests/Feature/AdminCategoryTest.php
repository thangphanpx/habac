<?php

namespace Tests\Feature;

use App\Models\Block;
use App\Models\Post;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/** Nhóm ảnh công trình và chuyên mục tin tức: danh sách sửa được, ảnh và bài viết trỏ tới bằng cột category. */
class AdminCategoryTest extends TestCase
{
    use RefreshDatabase;

    private const PHOTO = ['title' => 'Ảnh thử', 'image' => '/assets/images/plant.webp', 'position' => 1, 'published' => '1'];

    private const POST = ['title' => 'Bài thử', 'slug' => 'bai-thu', 'excerpt' => 'Tóm tắt', 'body' => 'Nội dung', 'published' => '1'];

    private const GROUP = ['title' => 'Nhóm mới', 'title_en' => 'New group', 'position' => 9, 'published' => '1'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => 'editor']));
    }

    /** @return array<string, array{string, string, class-string, array, string, string}> danh sách, loại nội dung dùng nó, model, dữ liệu mẫu, một nhóm có sẵn, trang hiển thị */
    public static function categoryLists(): array
    {
        return [
            'nhóm ảnh' => ['photo-groups', 'projects', Project::class, self::PHOTO, 'water', '/du-an'],
            'chuyên mục' => ['post-categories', 'posts', Post::class, self::POST, 'law', '/tin-tuc'],
        ];
    }

    #[Test]
    #[DataProvider('categoryLists')]
    public function new_category_can_be_used_and_is_deleted_only_when_unused(string $list, string $type, string $model, array $item, string $builtIn, string $page): void
    {
        $this->post("/admin/{$list}", self::GROUP)->assertSessionHasNoErrors();
        $group = Block::where('title', 'Nhóm mới')->sole();
        $this->get("/admin/{$type}/create")->assertSee("<option value=\"{$group->id}\"", false);

        $this->post("/admin/{$type}", ['category' => (string) $group->id] + $item)->assertRedirectContains("/admin/{$type}?nhom=".($type === 'projects' ? 'photo' : $group->id).'#muc-');

        $this->get($page)->assertSee('Nhóm mới');
        $this->get('/en'.$page)->assertSee('New group');

        $this->followingRedirects()->delete("/admin/{$list}/{$group->id}")->assertSee('“Nhóm mới” vì còn 1 ');
        $this->assertModelExists($group);

        $model::query()->delete();
        $this->delete("/admin/{$list}/{$group->id}")->assertSessionHasNoErrors();
        $this->assertModelMissing($group);
    }

    #[Test]
    #[DataProvider('categoryLists')]
    public function renamed_category_keeps_its_items(string $list, string $type, string $model, array $item, string $builtIn, string $page): void
    {
        $this->post("/admin/{$type}", ['category' => $builtIn] + $item)->assertSessionHasNoErrors();
        $group = Block::where(['list' => $list, 'code' => $builtIn])->sole();

        $this->put("/admin/{$list}/{$group->id}", ['title' => 'Tên đã đổi', 'title_en' => 'Renamed'] + self::GROUP)->assertRedirect("/admin/{$list}#muc-{$group->id}");

        $this->assertSame($builtIn, $model::sole()->category);
        $this->assertSame($builtIn, $group->fresh()->categoryKey());
        $this->get($page)->assertSee('Tên đã đổi')->assertDontSee('>'.e($group->title).'<', false);
        $this->get('/en'.$page)->assertSee('Renamed');
        $this->delete("/admin/{$list}/{$group->id}")->assertSessionHasErrors();
    }

    #[Test]
    public function unknown_category_is_rejected(): void
    {
        $otherList = Block::where('list', 'steps')->first()->id;

        foreach (self::categoryLists() as [, $type, $model, $item]) {
            foreach (['khong-co', (string) $otherList, ''] as $category) {
                $this->post("/admin/{$type}", ['category' => $category] + $item)->assertSessionHasErrors('category');
            }
            $this->assertSame(0, $model::count());
        }
    }

    #[Test]
    public function pages_with_photos_and_posts_work_when_both_lists_are_empty(): void
    {
        $this->post('/admin/projects', ['category' => 'water'] + self::PHOTO);
        $this->post('/admin/posts', ['category' => 'law'] + self::POST);
        Block::whereIn('list', ['photo-groups', 'post-categories'])->delete();

        foreach (['', '/en'] as $prefix) {
            $this->get($prefix.'/du-an')->assertOk()->assertSee('Ảnh thử')->assertDontSee('class="filters"', false);
            foreach ([$prefix ?: '/', $prefix.'/tin-tuc', $prefix.'/tin-tuc/bai-thu'] as $url) {
                $this->get($url)->assertOk()->assertSee('Bài thử')->assertDontSee('<small></small>', false);
            }
        }
        $this->get('/admin/projects')->assertOk();
        $this->get('/admin/posts')->assertOk();
    }
}
