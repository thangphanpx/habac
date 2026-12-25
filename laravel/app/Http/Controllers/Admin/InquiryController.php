<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Support\Roles;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    private const PER_PAGE = 50;

    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $status = $filters['status'] ?? '';
        $q = $filters['q'] ?? '';
        $found = Inquiry::query()->when($q !== '', fn (Builder $query) => $this->search($query, $q));
        $inquiries = (clone $found)
            ->when(isset(Roles::INQUIRY_STATUS[$status]), fn (Builder $query) => $query->where('status', $status))
            ->latest()->latest('id')->simplePaginate(self::PER_PAGE);
        $id = $request->integer('xem');

        return view('admin.inquiries', [
            'inquiries' => $inquiries,
            // Yêu cầu vừa đổi tình trạng vẫn mở dù không còn thuộc thẻ đang lọc. Chưa chọn thì mở yêu cầu đầu tiên (điện thoại chỉ hiện danh sách).
            'selected' => $id ? $inquiries->find($id) ?? Inquiry::find($id) : $inquiries->first(),
            'opened' => $id > 0,
            'status' => $status,
            'q' => $q,
            'counts' => $found->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'link' => fn (array $change = [], string $path = '') => rtrim("/admin/inquiries{$path}?".Arr::query([...$filters, ...$change]), '?'),
        ]);
    }

    public function update(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $back = redirect()->route('admin.inquiries', [...$this->filters($request), 'xem' => $inquiry->id]);
        // Chỉ đọc phần thân form: địa chỉ cũng có `status`, là thẻ đang lọc.
        $validator = Validator::make($request->post(), [
            'status' => ['required', Rule::in(array_keys(Roles::INQUIRY_STATUS))],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);
        if ($validator->fails()) {
            return $back->withErrors($validator)->withInput();
        }
        $data = $validator->validated();
        $inquiry->update(['status' => $data['status'], 'note' => $data['note'] ?? '']);

        return $back->with('status', "Đã lưu yêu cầu của {$inquiry->name}.");
    }

    public function destroy(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries', $this->filters($request))->with('status', 'Đã xóa yêu cầu.');
    }

    /** @return array<string, string> thẻ, từ tìm và trang đang xem, để mọi link và form quay lại đúng danh sách */
    private function filters(Request $request): array
    {
        return array_filter(Arr::only($request->query(), ['status', 'q', 'page']), 'is_string');
    }

    /** Tìm theo tên, gõ không dấu cũng được; nếu gõ toàn số thì tìm cả số điện thoại, không kể dấu cách và cách viết 0 hay +84. */
    private function search(Builder $query, string $q): void
    {
        $query->where(function (Builder $query) use ($q) {
            // SQLite không tự bỏ qua dấu tiếng Việt.
            $query->getConnection()->getPdo()->createFunction('khong_dau', fn (string $text) => Str::ascii($text), 1);
            $query->whereRaw('khong_dau(name) like ?', ['%'.Str::ascii($q).'%']);
            if (preg_match('/^[\d\s().+-]*\d[\d\s().+-]*$/', $q)) {
                $digits = preg_replace('/^(?:0084|84(?=\d{9})|0(?=\d{3}))/', '', phone_digits($q));
                $query->orWhereRaw("replace(replace(replace(replace(replace(phone, ' ', ''), '.', ''), '-', ''), '(', ''), ')', '') like ?", ["%{$digits}%"]);
            }
        });
    }
}
