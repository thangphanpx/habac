@extends('layouts.admin')
@section('title', 'Thông tin công ty')

@section('head')
<x-admin.head title="Thông tin công ty" lead="Số điện thoại, email, địa chỉ ở đầu trang, chân trang và trang Liên hệ. Lưu xong website đổi ngay ở mọi chỗ." url="/lien-he" />
@endsection

@section('content')
<form class="form" method="post" action="/admin/settings" data-lang="" data-guard="{{ $errors->any() ? 'dirty' : '' }}">
@csrf @method('PUT')
<section class="fields"><h2>Liên hệ</h2>
<div class="grid2">
<x-admin.field name="phone" label="Số điện thoại, Zalo" :value="$values['phone']" required maxlength="30" hint="Đầu trang, chân trang, nút gọi và nút Zalo" />
<x-admin.field name="phone2" label="Số điện thoại thứ hai" :value="$values['phone2']" maxlength="30" hint="Chân trang và phần Liên hệ. Để trống thì không hiện." />
</div>
<x-admin.field name="email" type="email" class="short" label="Email" :value="$values['email']" required maxlength="160" hint="Khách bấm vào để gửi thư cho công ty" />
</section>
<section class="fields"><div class="form-bar" style="margin: 0"><h2 style="margin-right: auto">Công ty</h2><x-admin.languages /></div>
<x-admin.pair name="company" label="Tên công ty" :value="$values['company']" :en="$values['company_en']" required maxlength="200" hint="Khi sửa, nhớ sửa cả tên English." />
<x-admin.pair name="address" type="textarea" rows="2" label="Địa chỉ văn phòng" :value="$values['address']" :en="$values['address_en']" required maxlength="300" hint="Khách bấm vào địa chỉ sẽ mở bản đồ, nên ghi đúng như trên Google Maps. Khi sửa, nhớ sửa cả địa chỉ English." />
<x-admin.field name="tax_code" class="short" label="Mã số thuế" :value="$values['tax_code']" maxlength="20" hint="Chân trang và hồ sơ pháp lý. Để trống thì không hiện." />
</section>
<x-admin.save-bar />
</form>
@endsection
