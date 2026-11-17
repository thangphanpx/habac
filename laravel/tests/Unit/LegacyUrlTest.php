<?php

namespace Tests\Unit;

use App\Support\LegacyUrl;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class LegacyUrlTest extends TestCase
{
    public static function staticSiteUrls(): array
    {
        return [
            ['/dich-vu.html', '/dich-vu'],
            ['dich-vu/tu-van-ho-so-moi-truong.html', '/dich-vu/tu-van-ho-so-moi-truong'],
            ['/thiet-bi/may-khuay.html', '/thiet-bi/may-khuay'],
            ['/index.html', '/'],
        ];
    }

    public static function oldWebsiteUrls(): array
    {
        return [
            ['/nganhaec.com/sanpham/48920/may-khuay.html', '/thiet-bi/may-khuay'],
            ['/dichvu/3727/thiet-ke-he-thong-xu-ly-nuoc-thai-cong-nghiep.html', '/dich-vu/xu-ly-nuoc-thai-cong-nghiep'],
            ['/nganhaec.com/nganh/14564/tu-van-ho-so-moi-truong.html', '/dich-vu/tu-van-ho-so-moi-truong'],
            ['/gioithieu-2.html', '/gioi-thieu'],
            ['/nganhaec.com/nhomnganh/604/thiet-bi-xu-ly-nuoc-thiet-bi-moi-truong.html', '/thiet-bi'],
        ];
    }

    #[Test]
    #[DataProvider('staticSiteUrls')]
    public function static_site_html_url_redirects_to_clean_url(string $path, string $expected): void
    {
        $this->assertSame($expected, LegacyUrl::target($path));
    }

    #[Test]
    #[DataProvider('oldWebsiteUrls')]
    public function old_website_url_redirects_to_matching_page(string $path, string $expected): void
    {
        $this->assertSame($expected, LegacyUrl::target($path));
    }

    #[Test]
    public function unrelated_path_is_not_redirected(): void
    {
        $this->assertNull(LegacyUrl::target('/abc'));
        $this->assertNull(LegacyUrl::target('/random/page.html'));
    }
}
