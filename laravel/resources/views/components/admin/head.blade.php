{{-- Đầu màn hình. Nội dung thẻ là các nút bên phải. lead: màn hình này sửa gì, hiện ở đâu (chữ hoặc <x-slot:lead>); url: trang đó trên website. --}}
@props(['title', 'back' => null, 'backLabel' => '', 'lead' => '', 'url' => null, 'urlLabel' => 'Xem trên website'])
<header class="page-head">
@if ($back)<a class="back" href="{{ $back }}">{{ icon('back') }}<span>{{ $backLabel }}</span></a>@endif
<h1>{{ $title }}</h1>
@if ($slot->isNotEmpty())<div class="actions">{{ $slot }}</div>@endif
@if (filled((string) $lead))<p class="lead">{{ $lead }}@if ($url) <a href="{{ $url }}" target="_blank" rel="noopener">{{ $urlLabel }}{{ icon('external') }}</a>@endif</p>@endif
</header>
