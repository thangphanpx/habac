<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Support\Roles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $inquiries = Inquiry::query()
            ->when(array_key_exists($status, Roles::INQUIRY_STATUS), fn ($query) => $query->where('status', $status))
            ->latest()->limit(500)->get();

        return view('admin.inquiries', [
            'inquiries' => $inquiries,
            'status' => $status,
            'counts' => Inquiry::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function update(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Roles::INQUIRY_STATUS))],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);
        $inquiry->update(['status' => $data['status'], 'note' => $data['note'] ?? '']);

        return back()->with('status', "Đã cập nhật yêu cầu của {$inquiry->name}.");
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return back()->with('status', 'Đã xóa yêu cầu.');
    }
}
