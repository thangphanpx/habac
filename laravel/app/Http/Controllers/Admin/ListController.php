<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Block;
use App\Support\ContentTypes;
use Illuminate\View\View;

/** Lối vào các danh sách nhỏ (số liệu, quy trình, hỏi đáp…); từng danh sách do ContentController xử lý. */
class ListController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.lists', [
            'lists' => ContentTypes::lists(),
            'counts' => Block::query()->selectRaw('list, count(*) as total')->groupBy('list')->pluck('total', 'list'),
        ]);
    }
}
