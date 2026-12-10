@extends('layouts.site')
@section('title', 'Giới thiệu')
@section('description', 'Giới thiệu Ngân Hà EC: lĩnh vực hoạt động, năng lực, nhân sự và chứng chỉ trong lĩnh vực môi trường và xây dựng.')

@section('content')
@include('partials.intro', ['title' => 'Giới thiệu Ngân Hà EC', 'text' => 'Đơn vị tư vấn môi trường, thi công công trình xử lý môi trường và cung cấp thiết bị cho doanh nghiệp.'])
<section class="section"><div class="wrap split"><div class="prose">
<h2>Về công ty</h2>
<p>{{ $site['company'] }} (Ngân Hà EC) cung cấp dịch vụ tư vấn, thiết kế, xây dựng và lắp đặt hệ thống xử lý nước thải, khí thải, nước cấp, đồng thời cung cấp thiết bị môi trường.</p>
<p>Ngân Hà có hơn 15 năm kinh nghiệm, với đội ngũ chuyên gia và kỹ sư trong các lĩnh vực công nghệ môi trường, công nghệ sinh hóa và xây dựng.</p>
<p>Đội ngũ gồm thạc sĩ, kỹ sư, cử nhân các chuyên ngành môi trường, hóa phân tích, cấp thoát nước, xây dựng và điện, cùng các chuyên gia cộng tác đến từ trường đại học và trung tâm nghiên cứu trong nước.</p>
<h2>Tiêu chí làm việc</h2>
@include('partials.pillars')
</div><figure>{{ photo(asset_image('pipework'), 'Đường ống công nghệ tại công trình') }}<figcaption>Hình ảnh công trình trong thư viện Ngân Hà.</figcaption></figure></div></section>

<section class="section tech"><div class="wrap">
<div class="head"><div><p class="eyebrow">Lĩnh vực hoạt động</p><h2>Ba mảng công việc chính</h2></div><p>Doanh nghiệp có thể làm việc với Ngân Hà ở một mảng riêng lẻ hoặc giao trọn gói từ hồ sơ đến công trình.</p></div>
<div class="cards cards-3">
<article class="card"><div class="card-icon">{{ icon('file') }}</div><div><h3>Tư vấn môi trường</h3><ul class="dots"><li>Hồ sơ đề xuất chấp thuận chủ trương đầu tư</li><li>Giấy phép môi trường, báo cáo ĐTM</li><li>Báo cáo vận hành thử nghiệm, quan trắc định kỳ</li><li>Hồ sơ khai thác nước dưới đất, khoáng sản</li></ul></div></article>
<article class="card"><div class="card-icon">{{ icon('hat') }}</div><div><h3>Thi công công trình</h3><ul class="dots"><li>Xử lý nước cấp, nước thải sinh hoạt, công nghiệp, bệnh viện</li><li>Xử lý khí thải, bụi, hơi hóa chất</li><li>Lắp đặt trạm quan trắc tự động</li><li>Bảo trì, cải tạo hệ thống hiện hữu</li></ul></div></article>
<article class="card"><div class="card-icon">{{ icon('layers') }}</div><div><h3>Thương mại thiết bị</h3><ul class="dots"><li>Thiết bị phân tích môi trường</li><li>Thiết bị và dây chuyền xử lý</li><li>Vật tư điện nước, hóa chất</li><li>Thiết bị bảo hộ lao động</li></ul></div></article>
</div>
</div></section>
@include('partials.capability')
@include('partials.process')
@endsection
