<?php

// Chỉ các quy tắc website đang dùng; quy tắc khác dùng bản tiếng Anh mặc định.
return [
    'required' => ':attribute là bắt buộc.',
    'required_without' => 'Cần nhập :attribute hoặc tải ảnh lên.',
    'string' => ':attribute không hợp lệ.',
    'email' => ':attribute không đúng định dạng email.',
    'unique' => ':attribute đã tồn tại.',
    'in' => ':attribute không hợp lệ.',
    'integer' => ':attribute phải là số nguyên.',
    'boolean' => ':attribute không hợp lệ.',
    'regex' => ':attribute không đúng định dạng.',
    'image' => ':attribute phải là ảnh.',
    'mimes' => ':attribute chỉ nhận định dạng: :values.',
    'date_format' => ':attribute không hợp lệ.',
    'after_or_equal' => ':attribute không được trước ngày :date.',
    'before_or_equal' => ':attribute không được sau hôm nay.',
    'uploaded' => 'Tải :attribute lên thất bại.',
    'max' => [
        'numeric' => ':attribute không được lớn hơn :max.',
        'string' => ':attribute tối đa :max ký tự.',
        'file' => ':attribute tối đa :max KB.',
    ],
    'min' => [
        'numeric' => ':attribute không được nhỏ hơn :min.',
        'string' => ':attribute cần ít nhất :min ký tự.',
    ],
    'current_password' => 'Mật khẩu hiện tại không đúng.',
    'attributes' => [
        'name' => 'Họ tên', 'phone' => 'Số điện thoại', 'email' => 'Email', 'topic' => 'Nhu cầu', 'message' => 'Nội dung',
        'password' => 'Mật khẩu', 'current' => 'Mật khẩu hiện tại', 'role' => 'Vai trò', 'status' => 'Trạng thái', 'note' => 'Ghi chú',
        'title' => 'Tên', 'slug' => 'Đường dẫn (slug)', 'subtitle' => 'Phụ đề', 'image' => 'Ảnh', 'image_file' => 'File ảnh',
        'intro' => 'Giới thiệu ngắn', 'description' => 'Mô tả', 'scope' => 'Phạm vi', 'use_text' => 'Công dụng', 'body' => 'Mô tả',
        'criteria' => 'Yêu cầu kỹ thuật', 'category' => 'Nhóm', 'position' => 'Thứ tự',
        'company' => 'Tên công ty', 'address' => 'Địa chỉ',
    ],
];
