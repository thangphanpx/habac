<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'phone', 'email', 'topic', 'message', 'status', 'note'])]
class Inquiry extends Model
{
    protected $attributes = ['email' => '', 'message' => '', 'status' => 'new', 'note' => ''];

    /** Số để gọi và mở Zalo. Khách tự gõ: "+84 912…", "84912…", "(+84) 0912…" hay "912…" đều thành "0912…"; số nước ngoài giữ nguyên. */
    public function dial(): string
    {
        return preg_replace('/^(?:(?:\+|00)?840?(?=\d{9,10}$)|(?=[1-9]\d{8}$))/', '0', preg_replace('/[^\d+]/', '', $this->phone));
    }

    /** Lúc khách gửi, giờ Việt Nam; $older là cách ghi cho yêu cầu cũ hơn hôm qua. */
    public function sentAt(string $older = 'd/m/Y'): string
    {
        $at = $this->created_at->timezone('Asia/Ho_Chi_Minh');

        return match (true) {
            $at->isToday() => $at->format('H:i').' hôm nay',
            $at->isYesterday() => 'Hôm qua, '.$at->format('H:i'),
            default => $at->format($older),
        };
    }
}
