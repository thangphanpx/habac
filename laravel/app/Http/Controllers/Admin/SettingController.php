<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', ['values' => Setting::values()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company' => ['required', 'string', 'max:200'],
            'company_en' => ['nullable', 'string', 'max:200'],
            'address' => ['required', 'string', 'max:300'],
            'address_en' => ['nullable', 'string', 'max:300'],
            'phone' => ['required', 'string', 'max:30'],
            'phone2' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:160'],
            'tax_code' => ['nullable', 'string', 'max:20'],
        ]);
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value ?? '']);
        }

        return back()->with('status', 'Đã lưu. Website cập nhật ngay.');
    }
}
