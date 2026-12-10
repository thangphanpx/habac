<?php

/*
 * Nội dung mục "Công nghệ xử lý": thẻ tóm tắt ở trang chủ và phần chi tiết ở /cong-nghe.
 * methods: [tên phương pháp, mô tả].
 */
return [
    [
        'slug' => 'nuoc-thai', 'icon' => 'drop', 'title' => 'Xử lý nước thải', 'topic' => 'Xử lý nước thải',
        'summary' => 'Nước thải sinh hoạt, công nghiệp, bệnh viện, dược phẩm. Công nghệ sinh học kết hợp hóa lý khi cần, đầu ra theo quy chuẩn áp dụng cho từng loại nước thải.',
        'chips' => ['AO-MBBR', 'SBR', 'MBR', 'Hóa lý'],
        'sources' => ['Nước thải sinh hoạt của khu dân cư, tòa nhà, nhà máy', 'Nước thải sản xuất công nghiệp', 'Nước thải bệnh viện, dược phẩm'],
        'methods' => [
            ['AO-MBBR', 'Bể thiếu khí và hiếu khí kết hợp giá thể vi sinh di động. Phù hợp trạm công suất nhỏ và vừa, diện tích hạn chế. Ngân Hà đã áp dụng cho các công trình từ 5 đến 250 m³/ngày đêm.'],
            ['SBR', 'Xử lý sinh học theo mẻ trong cùng một bể: nạp nước, sục khí, lắng, xả. Linh hoạt khi lưu lượng và tải lượng dao động.'],
            ['MBR', 'Bùn hoạt tính kết hợp màng lọc. Nước sau xử lý trong và ổn định, thuận lợi khi cần tái sử dụng.'],
            ['Hóa lý', 'Keo tụ, tạo bông, lắng và trung hòa để xử lý kim loại, độ màu, chất rắn lơ lửng trước hoặc sau công đoạn sinh học.'],
        ],
    ],
    [
        'slug' => 'khi-thai', 'icon' => 'factory', 'title' => 'Xử lý khí thải', 'topic' => 'Xử lý khí thải',
        'summary' => 'Khí thải lò hơi, bụi nhà xưởng, hơi hóa chất. Thiết kế, cung cấp và lắp đặt thiết bị xử lý khí, bụi; lắp trạm quan trắc khí thải tự động, liên tục.',
        'chips' => ['Lò hơi', 'Bụi nhà xưởng', 'Hơi hóa chất', 'Quan trắc tự động'],
        'sources' => ['Khí thải lò hơi, lò đốt', 'Bụi từ xưởng may, xưởng gia công', 'Hơi hóa chất, dung môi trong sản xuất'],
        'methods' => [
            ['Lọc bụi', 'Cyclone và lọc bụi túi vải thu bụi khô từ lò hơi, dây chuyền và nhà xưởng.'],
            ['Tháp hấp thụ', 'Rửa khí bằng nước hoặc dung dịch hóa chất để xử lý khí axit và hơi hóa chất.'],
            ['Hấp phụ than hoạt tính', 'Giữ lại hơi dung môi, hợp chất hữu cơ bay hơi và mùi ở nồng độ thấp.'],
            ['Quan trắc tự động', 'Lắp đặt trạm quan trắc khí thải tự động, liên tục theo yêu cầu trong giấy phép môi trường.'],
        ],
    ],
    [
        'slug' => 'xu-ly-mui', 'icon' => 'wind', 'title' => 'Xử lý mùi', 'topic' => 'Xử lý mùi',
        'summary' => 'Kiểm soát mùi phát sinh từ trạm xử lý nước thải, khu tập kết chất thải và khu sản xuất. Phương án được đề xuất sau khi khảo sát nguồn phát sinh.',
        'chips' => ['Thu gom mùi', 'Tháp rửa khí', 'Than hoạt tính', 'Lọc sinh học'],
        'sources' => ['Trạm xử lý nước thải, bể gom, bể chứa bùn', 'Khu tập kết và lưu chứa chất thải', 'Khu sản xuất, chế biến có phát sinh mùi'],
        'methods' => [
            ['Thu gom, che kín nguồn mùi', 'Bao che bể và hút khí về một điểm để xử lý, thay vì để mùi phát tán tự do.'],
            ['Tháp rửa khí', 'Hấp thụ các khí gây mùi như H₂S, NH₃ bằng nước hoặc dung dịch hóa chất.'],
            ['Than hoạt tính', 'Hấp phụ hợp chất gây mùi ở nồng độ thấp, thường dùng làm cấp xử lý cuối.'],
            ['Lọc sinh học', 'Vi sinh vật trên lớp vật liệu lọc phân hủy hợp chất gây mùi. Chi phí vận hành thấp, phù hợp nguồn mùi ổn định.'],
        ],
    ],
    [
        'slug' => 'tai-su-dung-nuoc', 'icon' => 'reuse', 'title' => 'Tái sử dụng nước', 'topic' => 'Tái sử dụng nước',
        'summary' => 'Xử lý tiếp nước sau xử lý để dùng lại cho tưới cây, rửa sàn, làm mát hoặc cấp lại cho sản xuất, giúp giảm lượng nước cấp và lượng xả thải.',
        'chips' => ['Lọc áp lực', 'Màng UF', 'RO', 'Khử trùng'],
        'sources' => ['Tưới cây, rửa đường, rửa sàn', 'Nước làm mát, cấp cho tháp giải nhiệt', 'Cấp lại cho một số công đoạn sản xuất'],
        'methods' => [
            ['Lọc áp lực', 'Lọc cát và than hoạt tính loại cặn lơ lửng, màu và mùi còn lại sau xử lý sinh học.'],
            ['Màng UF', 'Giữ lại cặn mịn và vi khuẩn, cho nước trong và ổn định.'],
            ['Thẩm thấu ngược (RO)', 'Giảm muối hòa tan khi nước cần cấp lại cho sản xuất hoặc thiết bị nhiệt.'],
            ['Khử trùng', 'Clo, tia UV hoặc ozone trước khi đưa nước vào sử dụng. Chất lượng nước được xác định theo mục đích dùng.'],
        ],
    ],
];
