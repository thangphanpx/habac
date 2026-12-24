<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', ['values' => Setting::values()]);
    }

    public function update(Request $request): RedirectResponse
    {
        // Mỗi ô một số: nút gọi và Zalo ghép mọi chữ số trong ô thành một số. Từ 8 chữ số để nhận tổng đài 1900 xxxx.
        $phone = ['string', 'max:30', 'regex:/^(?:[\s().+-]*\d){8,15}[\s().+-]*$/'];
        $data = $request->validate([
            'company' => ['required', 'string', 'max:200'],
            'company_en' => ['nullable', 'string', 'max:200'],
            'address' => ['required', 'string', 'max:300'],
            'address_en' => ['nullable', 'string', 'max:300'],
            'phone' => ['required', ...$phone],
            'phone2' => ['nullable', ...$phone],
            'email' => ['required', 'email', 'max:160'],
            'tax_code' => ['nullable', 'string', 'max:20'],
        ], ['regex' => 'Mỗi ô chỉ nhập một số điện thoại, từ 8 đến 15 chữ số. Ví dụ: 0912 345 678']);
        // squish: ô địa chỉ gõ được nhiều dòng, còn website và link bản đồ cần một dòng.
        $rows = array_map(fn (string $key) => ['key' => $key, 'value' => Str::squish($data[$key] ?? '')], array_keys($data));
        Setting::upsert($rows, ['key'], ['value']);

        return back()->with('status', 'Đã lưu. Website cập nhật ngay.')->with('view_url', '/lien-he');
    }
}
