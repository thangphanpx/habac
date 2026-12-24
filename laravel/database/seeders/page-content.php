<?php

/*
 * Nội dung ban đầu của các danh sách trên website (số liệu, tiêu chí, quy trình, hỏi đáp, công nghệ…).
 * Migration create_page_content_tables nạp file này một lần; sau đó nội dung được sửa trong trang quản trị.
 */
return [
    'blocks' => [
        'highlights' => [
            ['title' => 'Giải pháp tuân thủ quy chuẩn, tiêu chuẩn Việt Nam hiện hành', 'title_en' => 'Solutions that comply with current Vietnamese regulations and standards'],
            ['title' => 'Chủ động trọn chuỗi: thiết kế, chế tạo, lắp đặt, chuyển giao', 'title_en' => 'Full control of the whole process: design, fabrication, installation, handover'],
            ['title' => 'Hướng dẫn vận hành và hỗ trợ kỹ thuật sau bàn giao', 'title_en' => 'Operating guidance and technical support after handover'],
        ],
        'stats' => [
            ['title' => '15+', 'text' => 'Năm kinh nghiệm trong lĩnh vực môi trường.', 'text_en' => 'Years of experience in the environmental field.'],
            ['title' => 'Hạng III', 'title_en' => 'Class III', 'text' => 'Chứng chỉ năng lực xây dựng: thiết kế, giám sát, thi công. Hiệu lực đến 27/12/2034.', 'text_en' => 'Construction capability certificate: design, supervision, construction. Valid until 27 December 2034.'],
            ['title' => '100%', 'text' => 'Cán bộ tốt nghiệp đại học và sau đại học.', 'text_en' => 'Of our professional staff hold university or postgraduate degrees.'],
            ['title' => '250', 'subtitle' => 'm³/ngày đêm', 'subtitle_en' => 'm³/day', 'text' => 'Công suất hệ thống xử lý nước thải đã bàn giao cho Sunrise Apparel Việt Nam.', 'text_en' => 'Capacity of the wastewater treatment system delivered to Sunrise Apparel Vietnam.'],
        ],
        'pillars' => [
            ['icon' => 'shield', 'title' => 'An toàn', 'title_en' => 'Safety', 'text' => 'Giải pháp kỹ thuật tuân thủ quy chuẩn, tiêu chuẩn Việt Nam hiện hành.', 'text_en' => 'Technical solutions that comply with current Vietnamese regulations and standards.'],
            ['icon' => 'award', 'title' => 'Tin cậy', 'title_en' => 'Reliability', 'text' => 'Chủ động trọn chuỗi: thiết kế, chế tạo, lắp đặt, chuyển giao.', 'text_en' => 'Full control of the whole process: design, fabrication, installation and handover.'],
            ['icon' => 'leaf', 'title' => 'Bền vững', 'title_en' => 'Sustainability', 'text' => 'Đồng hành cùng khách hàng vì một xã hội phát triển bền vững.', 'text_en' => 'Working alongside our clients towards a sustainable society.'],
        ],
        'clients' => [
            ['title' => 'Arrow Genetics'],
            ['title' => 'PNG Việt Nam', 'title_en' => 'PNG Vietnam'],
            ['title' => 'Yamani Dynasty'],
            ['title' => 'Bao bì Thiên Hà', 'title_en' => 'Thiên Hà Packaging'],
        ],
        'fields' => [
            ['icon' => 'file', 'title' => 'Tư vấn môi trường', 'title_en' => 'Environmental consulting', 'lines' => ['Hồ sơ đề xuất chấp thuận chủ trương đầu tư', 'Giấy phép môi trường, báo cáo ĐTM', 'Báo cáo vận hành thử nghiệm, quan trắc định kỳ', 'Hồ sơ khai thác nước dưới đất, khoáng sản'], 'lines_en' => ['Application dossiers for investment policy approval', 'Environmental permits and EIA reports', 'Trial operation and periodic monitoring reports', 'Dossiers for groundwater and mineral extraction']],
            ['icon' => 'hat', 'title' => 'Thi công công trình', 'title_en' => 'Construction works', 'lines' => ['Xử lý nước cấp, nước thải sinh hoạt, công nghiệp, bệnh viện', 'Xử lý khí thải, bụi, hơi hóa chất', 'Lắp đặt trạm quan trắc tự động', 'Bảo trì, cải tạo hệ thống hiện hữu'], 'lines_en' => ['Treatment of water supply and of domestic, industrial and hospital wastewater', 'Treatment of exhaust gas, dust and chemical vapours', 'Installation of automatic monitoring stations', 'Maintenance and renovation of existing systems']],
            ['icon' => 'layers', 'title' => 'Thương mại thiết bị', 'title_en' => 'Equipment trading', 'lines' => ['Thiết bị phân tích môi trường', 'Thiết bị và dây chuyền xử lý', 'Vật tư điện nước, hóa chất', 'Thiết bị bảo hộ lao động'], 'lines_en' => ['Environmental analysis instruments', 'Treatment equipment and lines', 'Electrical and plumbing materials, chemicals', 'Personal protective equipment']],
        ],
        'figures' => [
            ['title' => '02', 'text' => 'Trình độ trên đại học', 'text_en' => 'Staff with postgraduate degrees'],
            ['title' => '05', 'text' => 'Trình độ đại học', 'text_en' => 'Staff with university degrees'],
            ['title' => '15', 'text' => 'Công nhân kỹ thuật', 'text_en' => 'Skilled technical workers'],
            ['title' => '50', 'text' => 'Lao động ngắn hạn tại công trường', 'text_en' => 'Short-term labourers on site'],
        ],
        'equipment' => [
            ['title' => 'UV-VIS Agilent Cary 60'],
            ['title' => 'Cân Mettler-Toledo', 'title_en' => 'Mettler-Toledo balance'],
            ['title' => 'Tủ sấy Memmert', 'title_en' => 'Memmert drying oven'],
            ['title' => 'Tủ ấm BOD VELP', 'title_en' => 'VELP BOD incubator'],
        ],
        'legal' => [
            ['title' => 'Giấy chứng nhận đăng ký doanh nghiệp', 'title_en' => 'Enterprise registration certificate', 'text' => 'Mã số :tax_code, Sở Kế hoạch và Đầu tư TP. Hà Nội.', 'text_en' => 'No. :tax_code, Hanoi Department of Planning and Investment.'],
            ['title' => 'Chứng chỉ năng lực hoạt động xây dựng', 'title_en' => 'Construction capability certificate', 'text' => 'Số HAD-00085978, Hạng III, hiệu lực đến 27/12/2034.', 'text_en' => 'No. HAD-00085978, Class III, valid until 27 December 2034.'],
        ],
        'steps' => [
            ['title' => 'Khảo sát và lắng nghe', 'title_en' => 'Survey and listen', 'text' => 'Tiếp nhận nhu cầu, khảo sát hiện trạng và làm rõ điều kiện kỹ thuật của công trình.', 'text_en' => 'We listen to your needs, survey the existing conditions and clarify the technical conditions of the project.'],
            ['title' => 'Đề xuất và thống nhất', 'title_en' => 'Propose and agree', 'text' => 'Trình bày phương án công nghệ, phạm vi công việc, tiến độ và chi phí.', 'text_en' => 'We present the proposed technology, scope of work, schedule and cost.'],
            ['title' => 'Triển khai và kiểm soát', 'title_en' => 'Deliver and control', 'text' => 'Thiết kế, thi công, lắp đặt theo phương án đã duyệt, phối hợp xuyên suốt.', 'text_en' => 'Design, construction and installation follow the approved solution, with coordination throughout.'],
            ['title' => 'Bàn giao và đồng hành', 'title_en' => 'Hand over and support', 'text' => 'Chạy thử, hướng dẫn vận hành và hỗ trợ kỹ thuật sau bàn giao.', 'text_en' => 'Trial run, operating guidance and technical support after handover.'],
        ],
        'faq' => [
            ['title' => 'Ngân Hà cung cấp những dịch vụ nào?', 'title_en' => 'Which services does Ngân Hà provide?', 'text' => 'Ngân Hà tư vấn hồ sơ môi trường; thiết kế, thi công hệ thống xử lý nước thải, khí thải và nước cấp; vận hành, bảo trì; cung cấp và lắp đặt thiết bị, vật tư.', 'text_en' => 'Ngân Hà prepares environmental documents; designs and builds wastewater, exhaust gas and water supply treatment systems; operates and maintains them; and supplies and installs equipment and materials.'],
            ['title' => 'Cần chuẩn bị gì để được tư vấn?', 'title_en' => 'What should I prepare to get advice?', 'text' => 'Bạn có thể cung cấp loại hình công trình, vị trí, lưu lượng dự kiến và nhu cầu xử lý. Nếu đã có bản vẽ hoặc tài liệu hiện trạng, hãy gửi thêm để đội ngũ kỹ thuật trao đổi cụ thể.', 'text_en' => 'You can tell us the type of project, its location, the expected flow and your treatment needs. If you already have drawings or documents on the existing conditions, send them too so our technical team can discuss specifics.'],
            ['title' => 'Chi phí được xác định như thế nào?', 'title_en' => 'How is the cost determined?', 'text' => 'Chi phí phụ thuộc vào công suất, đặc tính nguồn thải, công nghệ, mặt bằng và phạm vi công việc. Ngân Hà trao đổi thông tin và khảo sát trước khi đề xuất báo giá.', 'text_en' => 'Cost depends on capacity, the characteristics of the waste source, the technology, the site and the scope of work. Ngân Hà exchanges information and surveys the site before proposing a quote.'],
            ['title' => 'Có hỗ trợ sau khi bàn giao không?', 'title_en' => 'Is there support after handover?', 'text' => 'Phạm vi hướng dẫn vận hành, hỗ trợ kỹ thuật và bảo hành được thống nhất trong từng hợp đồng. Hãy trao đổi yêu cầu cụ thể với Ngân Hà trước khi triển khai.', 'text_en' => 'The scope of operating guidance, technical support and warranty is agreed in each contract. Discuss your specific requirements with Ngân Hà before the work begins.'],
        ],
        'topics' => [
            ['title' => 'Xử lý nước thải', 'title_en' => 'Wastewater treatment'],
            ['title' => 'Xử lý khí thải', 'title_en' => 'Exhaust gas treatment'],
            ['title' => 'Xử lý mùi', 'title_en' => 'Odour control'],
            ['title' => 'Tái sử dụng nước', 'title_en' => 'Water reuse'],
            ['title' => 'Hồ sơ môi trường', 'title_en' => 'Environmental documents'],
            ['title' => 'Thiết bị, vật tư', 'title_en' => 'Equipment & supplies'],
            ['title' => 'Vận hành, bảo trì', 'title_en' => 'Operation & maintenance'],
            ['title' => 'Nhu cầu khác', 'title_en' => 'Other needs'],
        ],
        // code: giá trị đã lưu trong cột category của ảnh và bài viết.
        'photo-groups' => [
            ['code' => 'water', 'title' => 'Hệ thống xử lý', 'title_en' => 'Treatment systems'],
            ['code' => 'equipment', 'title' => 'Thiết bị & đường ống', 'title_en' => 'Equipment & pipework'],
            ['code' => 'construction', 'title' => 'Thi công & lắp đặt', 'title_en' => 'Construction & installation'],
        ],
        'post-categories' => [
            ['code' => 'law', 'title' => 'Pháp luật', 'title_en' => 'Law'],
            ['code' => 'standard', 'title' => 'Quy chuẩn', 'title_en' => 'Standards'],
            ['code' => 'tech', 'title' => 'Kiến thức kỹ thuật', 'title_en' => 'Technical knowledge'],
        ],
    ],
    'technologies' => [
        [
            'slug' => 'nuoc-thai',
            'icon' => 'drop',
            'title' => 'Xử lý nước thải',
            'title_en' => 'Wastewater treatment',
            'summary' => 'Nước thải sinh hoạt, công nghiệp, bệnh viện, dược phẩm. Công nghệ sinh học kết hợp hóa lý khi cần, đầu ra theo quy chuẩn áp dụng cho từng loại nước thải.',
            'summary_en' => 'Domestic, industrial, hospital and pharmaceutical wastewater. Biological treatment combined with physico-chemical steps where needed, with effluent meeting the standard that applies to each type of wastewater.',
            'chips' => ['AO-MBBR', 'SBR', 'MBR', 'Hóa lý'],
            'chips_en' => ['AO-MBBR', 'SBR', 'MBR', 'Physico-chemical'],
            'sources' => ['Nước thải sinh hoạt của khu dân cư, tòa nhà, nhà máy', 'Nước thải sản xuất công nghiệp', 'Nước thải bệnh viện, dược phẩm'],
            'sources_en' => ['Domestic wastewater from residential areas, buildings and factories', 'Industrial process wastewater', 'Hospital and pharmaceutical wastewater'],
            'methods' => ['AO-MBBR | Bể thiếu khí và hiếu khí kết hợp giá thể vi sinh di động. Phù hợp trạm công suất nhỏ và vừa, diện tích hạn chế. Ngân Hà đã áp dụng cho các công trình từ 5 đến 250 m³/ngày đêm.', 'SBR | Xử lý sinh học theo mẻ trong cùng một bể: nạp nước, sục khí, lắng, xả. Linh hoạt khi lưu lượng và tải lượng dao động.', 'MBR | Bùn hoạt tính kết hợp màng lọc. Nước sau xử lý trong và ổn định, thuận lợi khi cần tái sử dụng.', 'Hóa lý | Keo tụ, tạo bông, lắng và trung hòa để xử lý kim loại, độ màu, chất rắn lơ lửng trước hoặc sau công đoạn sinh học.'],
            'methods_en' => ['AO-MBBR | Anoxic and aerobic tanks combined with moving-bed biofilm carriers. Suited to small and medium plants with limited space. Ngân Hà has applied it to projects from 5 to 250 m³/day.', 'SBR | Biological treatment in batches within a single tank: fill, aerate, settle, decant. Flexible when flow and load fluctuate.', 'MBR | Activated sludge combined with membrane filtration. The treated water is clear and stable, which helps when reuse is needed.', 'Physico-chemical | Coagulation, flocculation, sedimentation and neutralisation to remove metals, colour and suspended solids before or after the biological stage.'],
        ],
        [
            'slug' => 'khi-thai',
            'icon' => 'factory',
            'title' => 'Xử lý khí thải',
            'title_en' => 'Exhaust gas treatment',
            'summary' => 'Khí thải lò hơi, bụi nhà xưởng, hơi hóa chất. Thiết kế, cung cấp và lắp đặt thiết bị xử lý khí, bụi; lắp trạm quan trắc khí thải tự động, liên tục.',
            'summary_en' => 'Boiler flue gas, workshop dust and chemical vapours. We design, supply and install gas and dust treatment equipment; we also install continuous automatic emission monitoring stations.',
            'chips' => ['Lò hơi', 'Bụi nhà xưởng', 'Hơi hóa chất', 'Quan trắc tự động'],
            'chips_en' => ['Boilers', 'Workshop dust', 'Chemical vapours', 'Automatic monitoring'],
            'sources' => ['Khí thải lò hơi, lò đốt', 'Bụi từ xưởng may, xưởng gia công', 'Hơi hóa chất, dung môi trong sản xuất'],
            'sources_en' => ['Flue gas from boilers and incinerators', 'Dust from garment and fabrication workshops', 'Chemical and solvent vapours from production'],
            'methods' => ['Lọc bụi | Cyclone và lọc bụi túi vải thu bụi khô từ lò hơi, dây chuyền và nhà xưởng.', 'Tháp hấp thụ | Rửa khí bằng nước hoặc dung dịch hóa chất để xử lý khí axit và hơi hóa chất.', 'Hấp phụ than hoạt tính | Giữ lại hơi dung môi, hợp chất hữu cơ bay hơi và mùi ở nồng độ thấp.', 'Quan trắc tự động | Lắp đặt trạm quan trắc khí thải tự động, liên tục theo yêu cầu trong giấy phép môi trường.'],
            'methods_en' => ['Dust filtration | Cyclones and fabric bag filters capture dry dust from boilers, production lines and workshops.', 'Absorption towers | Gas scrubbing with water or chemical solutions to treat acid gases and chemical vapours.', 'Activated carbon adsorption | Captures solvent vapours, volatile organic compounds and odours at low concentrations.', 'Automatic monitoring | Installation of continuous automatic emission monitoring stations as required by the environmental permit.'],
        ],
        [
            'slug' => 'xu-ly-mui',
            'icon' => 'wind',
            'title' => 'Xử lý mùi',
            'title_en' => 'Odour control',
            'summary' => 'Kiểm soát mùi phát sinh từ trạm xử lý nước thải, khu tập kết chất thải và khu sản xuất. Phương án được đề xuất sau khi khảo sát nguồn phát sinh.',
            'summary_en' => 'Controlling odours from wastewater treatment plants, waste collection areas and production areas. The solution is proposed after surveying the sources.',
            'chips' => ['Thu gom mùi', 'Tháp rửa khí', 'Than hoạt tính', 'Lọc sinh học'],
            'chips_en' => ['Odour capture', 'Scrubber towers', 'Activated carbon', 'Biofiltration'],
            'sources' => ['Trạm xử lý nước thải, bể gom, bể chứa bùn', 'Khu tập kết và lưu chứa chất thải', 'Khu sản xuất, chế biến có phát sinh mùi'],
            'sources_en' => ['Wastewater treatment plants, collection tanks and sludge tanks', 'Waste collection and storage areas', 'Production and processing areas that generate odours'],
            'methods' => ['Thu gom, che kín nguồn mùi | Bao che bể và hút khí về một điểm để xử lý, thay vì để mùi phát tán tự do.', 'Tháp rửa khí | Hấp thụ các khí gây mùi như H₂S, NH₃ bằng nước hoặc dung dịch hóa chất.', 'Than hoạt tính | Hấp phụ hợp chất gây mùi ở nồng độ thấp, thường dùng làm cấp xử lý cuối.', 'Lọc sinh học | Vi sinh vật trên lớp vật liệu lọc phân hủy hợp chất gây mùi. Chi phí vận hành thấp, phù hợp nguồn mùi ổn định.'],
            'methods_en' => ['Capture and enclose odour sources | Covering tanks and drawing air to a single point for treatment, instead of letting odours spread freely.', 'Scrubber towers | Absorb odorous gases such as H₂S and NH₃ with water or chemical solutions.', 'Activated carbon | Adsorbs odorous compounds at low concentrations, usually as the final treatment stage.', 'Biofiltration | Microorganisms on a filter medium break down odorous compounds. Low operating cost, suited to stable odour sources.'],
        ],
        [
            'slug' => 'tai-su-dung-nuoc',
            'icon' => 'reuse',
            'title' => 'Tái sử dụng nước',
            'title_en' => 'Water reuse',
            'summary' => 'Xử lý tiếp nước sau xử lý để dùng lại cho tưới cây, rửa sàn, làm mát hoặc cấp lại cho sản xuất, giúp giảm lượng nước cấp và lượng xả thải.',
            'summary_en' => 'Further treating the effluent for reuse in irrigation, floor washing, cooling or return to production, reducing both fresh water use and discharge.',
            'chips' => ['Lọc áp lực', 'Màng UF', 'RO', 'Khử trùng'],
            'chips_en' => ['Pressure filtration', 'UF membrane', 'RO', 'Disinfection'],
            'sources' => ['Tưới cây, rửa đường, rửa sàn', 'Nước làm mát, cấp cho tháp giải nhiệt', 'Cấp lại cho một số công đoạn sản xuất'],
            'sources_en' => ['Irrigation, road washing and floor washing', 'Cooling water and make-up for cooling towers', 'Return to certain production stages'],
            'methods' => ['Lọc áp lực | Lọc cát và than hoạt tính loại cặn lơ lửng, màu và mùi còn lại sau xử lý sinh học.', 'Màng UF | Giữ lại cặn mịn và vi khuẩn, cho nước trong và ổn định.', 'Thẩm thấu ngược (RO) | Giảm muối hòa tan khi nước cần cấp lại cho sản xuất hoặc thiết bị nhiệt.', 'Khử trùng | Clo, tia UV hoặc ozone trước khi đưa nước vào sử dụng. Chất lượng nước được xác định theo mục đích dùng.'],
            'methods_en' => ['Pressure filtration | Sand and activated carbon filters remove the suspended solids, colour and odour left after biological treatment.', 'UF membrane | Retains fine particles and bacteria for clear, stable water.', 'Reverse osmosis (RO) | Reduces dissolved salts when the water is returned to production or thermal equipment.', 'Disinfection | Chlorine, UV or ozone before the water is put to use. Water quality is defined by its intended use.'],
        ],
    ],
];
