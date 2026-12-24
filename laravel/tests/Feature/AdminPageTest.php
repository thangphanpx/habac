<?php

namespace Tests\Feature;

use App\Models\Block;
use App\Models\Setting;
use App\Models\Text;
use App\Models\User;
use App\Support\PageTexts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Tests\UploadsImages;

/** Sửa chữ và ảnh cố định của trang tại /admin/pages. */
class AdminPageTest extends TestCase
{
    use RefreshDatabase, UploadsImages;

    private const HEADING = 'Về công ty';

    private const PICTURE = 'image:pipework';

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['role' => 'editor']));
    }

    private function saveText(string $key, array $values): void
    {
        $this->put('/admin/pages/about', ['texts' => [md5($key) => $values]])->assertRedirect('/admin/pages/about')->assertSessionHasNoErrors();
    }

    #[Test]
    public function edited_text_shows_in_its_own_language(): void
    {
        $this->saveText(self::HEADING, ['vi' => 'Chúng tôi là ai', 'en' => 'Who we are']);

        $this->get('/gioi-thieu')->assertSee('<h2>Chúng tôi là ai</h2>', false)->assertDontSee('<h2>Về công ty</h2>', false)->assertDontSee('Who we are');
        $this->get('/en/gioi-thieu')->assertSee('<h2>Who we are</h2>', false)->assertDontSee('Chúng tôi là ai');
        $this->get('/admin/pages/about')->assertOk()->assertSee('Chúng tôi là ai')->assertSee('Who we are');
    }

    #[Test]
    public function language_left_empty_falls_back_to_its_original_text(): void
    {
        $this->saveText(self::HEADING, ['vi' => 'Chúng tôi là ai', 'en' => '']);

        $this->get('/en/gioi-thieu')->assertSee('<h2>About the company</h2>', false);
    }

    #[Test]
    public function clearing_both_languages_resets_the_text_to_the_original(): void
    {
        $this->saveText(self::HEADING, ['vi' => 'Chúng tôi là ai', 'en' => 'Who we are']);

        $this->saveText(self::HEADING, ['vi' => '', 'en' => '']);

        $this->assertSame(0, Text::count());
        $this->get('/gioi-thieu')->assertSee('<h2>Về công ty</h2>', false);
        $this->get('/en/gioi-thieu')->assertSee('<h2>About the company</h2>', false);
    }

    #[Test]
    public function saving_unchanged_text_or_only_one_field_leaves_the_others_as_they_were(): void
    {
        $this->saveText(self::HEADING, ['vi' => 'Chúng tôi là ai', 'en' => '']);

        $this->saveText('Tiêu chí làm việc', ['vi' => 'Tiêu chí làm việc', 'en' => '']);

        $this->assertSame([self::HEADING], Text::pluck('key')->all());
    }

    #[Test]
    public function edited_text_is_escaped_and_keeps_its_placeholder(): void
    {
        $this->saveText(self::HEADING, ['vi' => '<script>alert(1)</script>']);
        $this->saveText(':company (Ngân Hà EC) cung cấp dịch vụ tư vấn, thiết kế, xây dựng và lắp đặt hệ thống xử lý nước thải, khí thải, nước cấp, đồng thời cung cấp thiết bị môi trường.', ['vi' => 'Chào mừng đến với :company!']);
        $this->seed();

        $this->get('/gioi-thieu')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('<script>alert(1)</script>')
            ->assertSee('Chào mừng đến với Công ty TNHH Môi trường và Xây dựng Ngân Hà!');
    }

    #[Test]
    public function editing_a_page_title_does_not_rename_the_menu_tab(): void
    {
        $this->saveText('Giới thiệu', ['vi' => 'Tên trang mới', 'en' => 'New page name']);

        $this->get('/gioi-thieu')->assertSee('<title>Tên trang mới', false)->assertSee('<a href="/gioi-thieu" aria-current="page">Giới thiệu</a>', false);
        $this->get('/en/gioi-thieu')->assertSee('<title>New page name', false)->assertSee('<a href="/en/gioi-thieu" aria-current="page">About us</a>', false);
    }

    #[Test]
    public function too_long_text_is_rejected(): void
    {
        $this->put('/admin/pages/about', ['texts' => [md5(self::HEADING) => ['vi' => str_repeat('a', 1001)]]])->assertSessionHasErrors();

        $this->assertSame(0, Text::count());
    }

    #[Test]
    public function text_of_another_page_and_unknown_page_are_not_editable(): void
    {
        $this->saveText('Pháp luật, quy chuẩn và kiến thức kỹ thuật', ['vi' => 'Bị sửa']);

        $this->assertSame(0, Text::count());
        $this->get('/admin/pages/khong-co')->assertNotFound();
    }

    #[Test]
    public function form_says_where_text_that_is_not_visible_on_the_page_is_used(): void
    {
        $html = $this->get('/admin/pages/about')->getContent();
        $use = function (string $key) use ($html): string {
            preg_match('#id="cau-'.md5($key).'">\s*(?:<b class="small use">(.*?)</b>)?#', $html, $label);

            return $label[1] ?? '';
        };

        $this->assertStringContainsString('tab trình duyệt', $use('Giới thiệu'));
        $this->assertStringContainsString('Mô tả dưới tên trang trên Google', $use('Giới thiệu Ngân Hà EC: lĩnh vực hoạt động, năng lực, nhân sự và chứng chỉ trong lĩnh vực môi trường và xây dựng.'));
        $this->assertStringContainsString('Lời tả ảnh', $use('Đường ống công nghệ tại công trình'));
        $this->assertSame('', $use(self::HEADING));
    }

    #[Test]
    public function changing_one_language_reminds_the_editor_of_the_other(): void
    {
        $save = fn (array $values) => $this->followingRedirects()->put('/admin/pages/about', ['texts' => [md5(self::HEADING) => $values]])->assertOk();
        $link = ' của <a href="#cau-'.md5(self::HEADING).'"';

        $save(['vi' => 'Chúng tôi là ai', 'en' => ''])->assertSee('Bản English'.$link, false);
        $save(['vi' => 'Chúng tôi là ai', 'en' => 'Who we are'])->assertDontSee($link, false);
        $save(['vi' => '', 'en' => ''])->assertDontSee($link, false);
        $save(['vi' => '', 'en' => 'Who we are'])->assertSee('Bản tiếng Việt'.$link, false);
        $save(['vi' => 'Chúng tôi', 'en' => 'About us all'])->assertDontSee($link, false);
        $this->get('/admin/pages/about')->assertDontSee($link, false);
    }

    #[Test]
    public function every_page_form_opens(): void
    {
        $response = $this->get('/admin/pages')->assertOk();
        preg_match_all('#href="(/admin/pages/[\w-]+)"#', $response->getContent(), $links);

        $this->assertNotEmpty($links[1]);
        foreach ($links[1] as $url) {
            $this->get($url)->assertOk();
        }
    }

    #[Test]
    public function every_text_and_picture_marked_editable_in_a_public_view_is_listed_in_the_admin(): void
    {
        $listed = array_merge(...array_column(PageTexts::pages(), 'items'));

        foreach (File::allFiles(resource_path('views')) as $view) {
            preg_match_all("/(?<![\\w>:\$])(t|page_image)\\(\\s*(?:'((?:[^'\\\\]|\\\\.)*)')?/", $view->getContents(), $calls, PREG_SET_ORDER);
            foreach ($calls as $call) {
                $key = ($call[1] === 'page_image' ? PageTexts::IMAGE_PREFIX : '').stripslashes($call[2] ?? '');
                $this->assertArrayHasKey(md5($key), $listed, "{$view->getRelativePathname()}: {$call[0]}");
            }
        }
    }

    #[Test]
    public function uploaded_picture_replaces_the_original_until_it_is_reset(): void
    {
        $this->saveText(self::HEADING, ['vi' => 'Chúng tôi là ai']);
        $this->put('/admin/pages/about', ['images' => [md5(self::PICTURE) => $this->pngUpload()]])->assertRedirect('/admin/pages/about')->assertSessionHasNoErrors();

        $image = Text::where('key', self::PICTURE)->sole()->vi;
        $this->createdUploads[] = $image;
        $this->assertFileExists(public_path($image));
        foreach (['/gioi-thieu', '/en/gioi-thieu'] as $page) {
            $this->get($page)->assertSee('src="'.$image.'"', false)->assertDontSee('/assets/images/pipework.webp');
        }

        $this->put('/admin/pages/about', ['reset_images' => [md5(self::PICTURE)]])->assertRedirect('/admin/pages/about')->assertSessionHasNoErrors();

        $this->get('/gioi-thieu')->assertSee('src="/assets/images/pipework.webp"', false)->assertDontSee($image)->assertSee('Chúng tôi là ai');
    }

    #[Test]
    public function file_that_is_not_a_picture_is_rejected(): void
    {
        $this->put('/admin/pages/about', ['images' => [md5(self::PICTURE) => $this->realUpload('anh.png', '<?php echo "hack"; ?>')]])->assertSessionHasErrors(['images.'.md5(self::PICTURE) => 'File này không phải ảnh. Hãy chọn ảnh JPG, PNG, WebP hoặc GIF.']);

        $this->assertSame(0, Text::count());
    }

    #[Test]
    public function picture_is_accepted_only_for_a_picture_of_that_page(): void
    {
        foreach ([self::HEADING, 'image:tanks'] as $key) {
            $this->put('/admin/pages/about', ['images' => [md5($key) => $this->pngUpload()]]);
        }

        $this->assertSame(0, Text::count());
    }

    /** @return list<string> mã các câu và ảnh có dấu trong trang xem thử */
    private function marks(string $url): array
    {
        preg_match_all('/(?:\x{E000}|\.\w+#)([0-9a-f]{32})/u', $this->get($url)->getContent(), $marks);

        return $marks[1];
    }

    #[Test]
    public function every_phrase_is_marked_in_the_preview_or_listed_as_not_visible(): void
    {
        $this->seed();

        foreach (PageTexts::pages() as $page => $config) {
            $form = $this->get("/admin/pages/{$page}")->assertOk()->getContent();
            [$list, $hidden] = explode('hidden-phrases', $form) + [1 => ''];
            preg_match_all('/<(?:option|iframe)[^>]* data-vi="([^"]+)" data-en="([^"]+)"/', $form, $previews);
            foreach ([1, 2] as $language) {
                $marked = array_merge(...array_map($this->marks(...), $previews[$language]));
                foreach ($config['items'] as $hash => $item) {
                    $place = str_contains($hidden, "id=\"cau-{$hash}\"") ? 'hidden' : 'visible';
                    $this->assertStringContainsString("id=\"cau-{$hash}\"", $place === 'hidden' ? $hidden : $list);
                    $this->assertSame($place === 'visible', in_array($hash, $marked, true), "{$page}, {$place}: {$item['key']}");
                }
            }
        }
    }

    #[Test]
    public function only_active_users_with_the_content_permission_get_marks(): void
    {
        $this->assertNotEmpty($this->marks('/gioi-thieu?xem-thu=1'));
        $this->assertSame([], $this->marks('/gioi-thieu'));

        $this->withHeader('Sec-Fetch-Dest', 'document')->assertSame([], $this->marks('/gioi-thieu?xem-thu=1'), 'opened directly in a tab');
        $this->withHeader('Sec-Fetch-Dest', 'iframe')->assertNotEmpty($this->marks('/gioi-thieu?xem-thu=1'));

        foreach ([['role' => 'support'], ['role' => 'editor', 'active' => false]] as $attributes) {
            $this->actingAs(User::factory()->create($attributes))->assertSame([], $this->marks('/gioi-thieu?xem-thu=1'));
        }
        auth()->logout();
        foreach (['/', '/en', '/gioi-thieu', '/lien-he', '/khong-co'] as $url) {
            $this->assertSame([], $this->marks("{$url}?xem-thu=1"), $url);
        }
    }

    #[Test]
    public function marks_stay_in_visible_text_and_the_preview_is_never_stored(): void
    {
        $this->seed();

        foreach (['/', '/en', '/gioi-thieu', '/cong-nghe', '/du-an', '/tin-tuc', '/lien-he', '/khong-co'] as $url) {
            $response = $this->get("{$url}?xem-thu=1");
            $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
            preg_match_all('~<(title|script|textarea|select)\b.*?</\1>|<[^>]*>~s', $response->getContent(), $code);
            $this->assertDoesNotMatchRegularExpression('/[\x{E000}-\x{E002}]/u', implode($code[0]), $url);
        }
    }

    #[Test]
    public function contact_form_sent_with_the_preview_flag_stores_and_returns_no_marks(): void
    {
        $this->seed();

        $this->followingRedirects()->post('/lien-he?xem-thu=1', ['name' => 'An', 'phone' => '1', 'topic' => 'Xử lý mùi', 'xem-thu' => '1'])
            ->assertDontSee("\u{E000}", false);
        $this->assertDoesNotMatchRegularExpression('/[\x{E000}-\x{E002}]/u', serialize(session()->all()));
    }

    #[Test]
    public function marks_pasted_into_a_field_are_not_saved(): void
    {
        $this->saveText(self::HEADING, ['vi' => PageTexts::mark(self::HEADING, 'Chúng tôi', ['company' => 'A']), 'en' => PageTexts::mark(self::HEADING, 'About the company', [])]);

        $this->assertSame(['vi' => 'Chúng tôi', 'en' => null], Text::sole()->only(['vi', 'en']));
    }

    #[Test]
    public function preview_marks_carry_the_data_put_into_a_sentence(): void
    {
        $key = ':company (Ngân Hà EC) cung cấp dịch vụ tư vấn, thiết kế, xây dựng và lắp đặt hệ thống xử lý nước thải, khí thải, nước cấp, đồng thời cung cấp thiết bị môi trường.';
        $this->seed();
        $this->saveText($key, ['vi' => '<b>:company</b> & "bạn"']);

        $company = 'Công ty TNHH Môi trường và Xây dựng Ngân Hà';
        $this->get('/gioi-thieu?xem-thu=1')->assertSee(PageTexts::mark($key, "<b>{$company}</b> & \"bạn\"", ['company' => $company]));
    }

    #[Test]
    public function editor_shows_the_way_to_items_that_are_not_phrases(): void
    {
        $this->seed();
        $sources = function (): array {
            preg_match('#id="sources">(.*?)</script>#s', $this->get('/admin/pages/home')->getContent(), $json);

            return json_decode($json[1], true, flags: JSON_THROW_ON_ERROR);
        };
        $phone = Setting::values()['phone'];
        $stat = Block::where('list', 'stats')->where('title', '15+')->sole();
        $stat->update(['text' => '</script><script>alert(1)</script>']);

        $items = $sources()['items'];
        $this->assertSame(['Số liệu nổi bật' => "/admin/stats/{$stat->id}/edit"], $items['</script><script>alert(1)</script>']);
        $this->assertSame(['Thông tin công ty' => null], $items[$phone]);
        $this->assertSame(['Giới thiệu' => '/admin/pages/about#cau-'.md5(self::HEADING)], $sources()['phrases'][md5(self::HEADING)]);

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->assertSame(['Thông tin công ty' => '/admin/settings'], $sources()['items'][$phone]);
    }

    #[Test]
    public function page_list_links_to_the_lists_of_each_page(): void
    {
        $this->get('/admin/pages')->assertSeeInOrder(['Các trang', '/admin/pages/home', '/admin/stats', '/admin/pages/about', '/admin/fields', 'Phần xuất hiện ở nhiều trang', '/admin/pages/faq', '/admin/faq'], false);
    }
}
