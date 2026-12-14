@extends('layouts.admin')
@section('title', 'Thông tin công ty')

@section('content')
<h1>Thông tin công ty</h1>
<form class="card form-grid" method="post" action="/admin/settings">
@csrf @method('PUT')
<label class="field">Tên công ty<input name="company" value="{{ old('company', $values['company']) }}" required maxlength="200"></label>
<label class="field">Tên công ty (English, không bắt buộc)<input name="company_en" value="{{ old('company_en', $values['company_en']) }}" maxlength="200"></label>
<label class="field">Địa chỉ văn phòng<input name="address" value="{{ old('address', $values['address']) }}" required maxlength="300"></label>
<label class="field">Địa chỉ văn phòng (English, không bắt buộc)<input name="address_en" value="{{ old('address_en', $values['address_en']) }}" maxlength="300"></label>
<label class="field">Số điện thoại / Zalo<input name="phone" value="{{ old('phone', $values['phone']) }}" required maxlength="30"></label>
<label class="field">Hotline thứ hai (không bắt buộc)<input name="phone2" value="{{ old('phone2', $values['phone2']) }}" maxlength="30"></label>
<label class="field">Email nhận liên hệ<input name="email" type="email" value="{{ old('email', $values['email']) }}" required maxlength="160"></label>
<label class="field">Mã số thuế (không bắt buộc)<input name="tax_code" value="{{ old('tax_code', $values['tax_code']) }}" maxlength="20"></label>
<div class="actions"><button class="btn">Lưu</button></div>
</form>
@endsection
