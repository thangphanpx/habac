<?php

namespace App\Http\Middleware;

use App\Support\PageTexts;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Đường dẫn bắt đầu bằng /en là bản tiếng Anh; mọi đường dẫn khác là tiếng Việt. Đặt cả hai vế để locale không dính lại từ request trước. */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($request->is('en', 'en/*') ? 'en' : 'vi');

        if (! $this->isPreview($request)) {
            return $next($request);
        }
        $request->attributes->set('preview', true);
        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response->setContent(PageTexts::unmarkCode($response->getContent()));
    }

    /** ?xem-thu=1: trang xem thử trong khung của trình sửa trang, câu được đánh dấu (PageTexts::mark). Khách thêm vào địa chỉ thì không có gì xảy ra. */
    private function isPreview(Request $request): bool
    {
        // Mở thẳng địa chỉ này trong một thẻ trình duyệt thì cũng là trang thường, để không ai chép nhầm chữ có dấu.
        return $request->isMethod('GET') && $request->query->has('xem-thu') && $request->header('Sec-Fetch-Dest', 'iframe') === 'iframe'
            && $request->user()?->active && $request->user()->hasPermission('content');
    }
}
