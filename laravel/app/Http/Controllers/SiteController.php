<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Support\LegacyUrl;
use App\Support\Roles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', [
            'services' => Service::visible()->get(),
            'products' => Product::visible()->get(),
            'projects' => Project::visible()->limit(3)->get(),
        ]);
    }

    public function about(): View
    {
        return view('site.about');
    }

    public function services(): View
    {
        return view('site.services', ['services' => Service::visible()->get()]);
    }

    public function service(string $slug): View
    {
        return view('site.service', ['service' => Service::where('published', true)->where('slug', $slug)->firstOrFail()]);
    }

    public function products(): View
    {
        return view('site.products', ['products' => Product::visible()->get()]);
    }

    public function product(string $slug): View
    {
        return view('site.product', ['product' => Product::where('published', true)->where('slug', $slug)->firstOrFail()]);
    }

    public function projects(): View
    {
        return view('site.projects', ['projects' => Project::visible()->get(), 'categories' => Roles::PROJECT_CATEGORIES]);
    }

    public function contact(Request $request): View
    {
        return view('site.contact', [
            'topics' => Roles::CONTACT_TOPICS,
            'selectedTopic' => $request->query('dich-vu'),
        ]);
    }

    public function storeInquiry(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30', function (string $attribute, mixed $value, \Closure $fail) {
                if (! preg_match('/^\d{9,15}$/', preg_replace('/[\s().+-]/', '', (string) $value))) {
                    $fail('Số điện thoại cần có từ 9 đến 15 chữ số.');
                }
            }],
            'email' => ['nullable', 'email', 'max:160'],
            'topic' => ['required', Rule::in(Roles::CONTACT_TOPICS)],
            'message' => ['nullable', 'string', 'max:2500'],
        ]);

        // Ô ẩn bị điền => bot: báo thành công nhưng không lưu.
        if (! $request->filled('website')) {
            Inquiry::create(['email' => $data['email'] ?? '', 'message' => $data['message'] ?? ''] + $data);
        }

        return redirect('/lien-he#lien-he-form')->with('sent', true);
    }

    /** URL không khớp route nào: chuyển hướng 301 nếu là URL cũ, ngược lại 404. */
    public function fallback(Request $request): RedirectResponse
    {
        $target = LegacyUrl::target($request->path());
        abort_unless($target, 404);

        return redirect($target, 301);
    }
}
