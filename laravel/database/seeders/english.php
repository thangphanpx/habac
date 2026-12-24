<?php

/*
 * Bản tiếng Anh của nội dung mẫu trong DatabaseSeeder, ghép vào theo slug (dịch vụ, thiết bị, bài viết),
 * theo tên ảnh (công trình đã bàn giao, thư viện ảnh), theo tên hạng mục (công trình đang triển khai)
 * hoặc theo tên chủ đầu tư (`clients`, dùng chung cho mọi công trình).
 * Cần công ty rà soát bản dịch trước khi đưa lên website chính thức.
 */
return [
    'settings' => [
        'company_en' => 'Ngân Hà Environment and Construction Co., Ltd',
        'address_en' => 'No. 15, Alley 27, Lane 302, Road 416, Kim Son, Son Tay, Hanoi',
    ],

    'services' => [
        'tu-van-ho-so-moi-truong' => [
            'title_en' => 'Environmental documentation consulting', 'subtitle_en' => 'Consulting',
            'intro_en' => 'Preparing and completing the environmental documents that regulations require for each project.',
            'description_en' => 'Ngân Hà gathers information on the type of activity, scale and current state of the project, determines which documents are needed, then works with the business from survey through to approval.',
            'scope_en' => ['Environmental permit', 'Environmental impact assessment (EIA) report', 'Trial operation and periodic monitoring reports', 'Application dossier for investment policy approval', 'Dossiers for groundwater and mineral exploration and extraction', 'Support with clarifications and additional documents requested during appraisal'],
        ],
        'thiet-ke-he-thong' => [
            'title_en' => 'System design', 'subtitle_en' => 'Design',
            'intro_en' => 'Choosing technology to suit the characteristics of the waste source and the actual site.',
            'description_en' => 'Every solution starts with a survey of flow, pollutant composition and construction conditions. The design documents cover process technology, structure and electrical control, in enough detail for appraisal and construction.',
            'scope_en' => ['Treatment of domestic, industrial and hospital wastewater', 'Treatment of water supply for domestic and production use', 'Treatment of boiler flue gas and workshop dust', 'Process, civil and electrical control system design', 'Drawings, design reports and cost estimates for appraisal'],
        ],
        'thi-cong-lap-dat' => [
            'title_en' => 'Construction and installation', 'subtitle_en' => 'Construction',
            'intro_en' => 'Building treatment plants and supplying and installing complete equipment.',
            'description_en' => 'Ngân Hà has full control of the whole process: design, fabrication, installation and handover. Works are built to the approved solution, with trial runs and adjustment before acceptance.',
            'scope_en' => ['Reinforced-concrete treatment plants and equipment units', 'Continuous automatic monitoring stations', 'Drilling for groundwater exploration and extraction', 'Installation of equipment, pipework and control cabinets', 'Trial run, adjustment and acceptance'],
        ],
        'van-hanh-bao-tri' => [
            'title_en' => 'Operation and maintenance', 'subtitle_en' => 'Operation',
            'intro_en' => 'Keeping the system running steadily after handover.',
            'description_en' => 'After handover, Ngân Hà guides the operators, carries out periodic maintenance and handles incidents. An old system that no longer meets requirements can be renovated or upgraded instead of building a new one.',
            'scope_en' => ['Trial run and technology transfer', 'Periodic maintenance, servicing and repair', 'Renovation and upgrading of existing systems', 'Guidance and training for operating staff', 'Supply of consumable materials and chemicals'],
        ],
    ],

    'products' => [
        'may-khuay' => [
            'title_en' => 'Mixer', 'use_text_en' => 'Mixing in treatment tanks',
            'body_en' => 'Mixing equipment helps distribute flow and keep the tank contents uniform. It is selected according to tank volume, liquid characteristics and process requirements.',
            'criteria_en' => ['Tank volume, shape and depth', 'Medium and mixing requirements', 'Material, power and mounting type'],
        ],
        'bom-dat-can' => [
            'title_en' => 'Dry-installed pump', 'use_text_en' => 'Transfer and recirculation pumping',
            'body_en' => 'A pump installed outside the liquid, used for supply, transfer or recirculation. Flow and head must be determined before selecting a pump.',
            'criteria_en' => ['Working flow and head', 'Characteristics of the liquid to be pumped', 'Suction and discharge conditions and installation location'],
        ],
        'may-thoi-khi-long-tech' => [
            'title_en' => 'Long Tech blower', 'use_text_en' => 'Air supply for treatment systems',
            'body_en' => 'Equipment that supplies air to wastewater treatment stages. Ngân Hà advises on selection according to air demand and actual operating conditions.',
            'criteria_en' => ['Required air flow and pressure', 'Tank depth and pipework losses', 'Power supply, noise and operating mode'],
        ],
        'may-thoi-khi-shinmaywa' => [
            'title_en' => 'Shinmaywa blower', 'use_text_en' => 'Air supply equipment',
            'body_en' => 'Advice on Shinmaywa air supply equipment that suits the technology option. The model and configuration are confirmed in a specific quote.',
            'criteria_en' => ['Oxygen demand of the system', 'Layout and air distribution plan', 'Model, accessories and maintenance regime'],
        ],
        'bom-chim-nuoc-thai' => [
            'title_en' => 'Submersible wastewater pump', 'use_text_en' => 'Collecting and transferring wastewater',
            'body_en' => 'A pump that works submerged in the liquid in a sump or storage tank. It is selected by flow, head and the nature of the solids in the wastewater.',
            'criteria_en' => ['Required flow and head', 'Size and nature of solids', 'Installation depth and control mode'],
        ],
    ],

    'done' => [
        'sunrise' => ['title_en' => 'Domestic wastewater treatment system', 'capacity_en' => '250 m³/day', 'standard_en' => 'Column B, QCVN 14:2008/BTNMT', 'description_en' => 'Design consulting, equipment supply, installation, operation and technology transfer.'],
        'thanhtrung' => ['title_en' => 'Wastewater treatment system', 'capacity_en' => '60 m³/day', 'technology_en' => 'AO-MBBR, reinforced-concrete plant', 'standard_en' => 'Column B, QCVN 40:2011/BTNMT', 'description_en' => 'Design consulting, construction, equipment supply, installation, operation and technology transfer.'],
        'catphu' => ['title_en' => 'Domestic wastewater treatment system', 'capacity_en' => '5 m³/day', 'technology_en' => 'AO-MBBR, reinforced-concrete plant', 'standard_en' => 'Column B, QCVN 14:2008/BTNMT', 'description_en' => 'Design consulting, construction, equipment supply, installation, operation and technology transfer.'],
        'khithai' => ['title_en' => 'Exhaust gas treatment system'],
    ],

    'ongoing' => [
        'Hệ thống xử lý nước thải 250 m³/ngày đêm, giai đoạn 2' => 'Wastewater treatment system, 250 m³/day, phase 2',
        'Hệ thống xử lý nước thải 50 m³/ngày đêm' => 'Wastewater treatment system, 50 m³/day',
        'Hệ thống xử lý khí thải nhà máy' => 'Factory exhaust gas treatment system',
        'Hệ thống xử lý nước thải sản xuất 50 m³/ngày đêm' => 'Process wastewater treatment system, 50 m³/day',
        'Thiết kế, xin cấp phép xây dựng nhà kho và nhà xe' => 'Design and construction permit application for a warehouse and parking shed',
        'Hệ thống xử lý nước thải sinh hoạt 80 m³/ngày đêm' => 'Domestic wastewater treatment system, 80 m³/day',
    ],

    'clients' => [
        'Công ty TNHH Sunrise Apparel Việt Nam' => 'Sunrise Apparel Vietnam Co., Ltd',
        'Công ty TNHH Vận tải và Thương mại dịch vụ Thành Trung' => 'Thành Trung Transport and Trading Services Co., Ltd',
        'Chi nhánh Công ty TNHH Liên doanh Cát Phú Quảng Ninh – Phú Thọ' => 'Cát Phú Quảng Ninh Joint Venture Co., Ltd – Phú Thọ Branch',
        'Công ty Cổ phần Gạch Thanh Uyên' => 'Thanh Uyên Brick Joint Stock Company',
        'Công ty Sunrise Apparel' => 'Sunrise Apparel',
        'Hợp tác xã Đầu tư xây dựng, quản lý và khai thác chợ Lộc Hà' => 'Lộc Hà Market Construction Investment, Management and Operation Cooperative',
        'Công ty TNHH DSBR ViNA' => 'DSBR ViNA Co., Ltd',
        'Công ty TNHH Hanyang Digitech Vina' => 'Hanyang Digitech Vina Co., Ltd',
        'Dự án Công ty Cổ phần Nguyễn Đạt' => 'Nguyễn Đạt Joint Stock Company project',
    ],

    'photos' => [
        'hero' => ['Wastewater treatment system', 'Treatment works and process tanks'],
        'industrial' => ['Treatment plant at a factory', 'Industrial wastewater treatment infrastructure'],
        'filtration' => ['Filter unit and pipework', 'Installation of water treatment equipment'],
        'plant' => ['Wastewater treatment tank', 'Tanks and process equipment'],
        'control' => ['Control cabinet', 'System control on site'],
        'installation' => ['Installing a process tank', 'Construction and installation on site'],
        'pipework' => ['Process pipework', 'Piping system and fittings'],
        'pumps' => ['Machinery on site', 'Equipment layout for operation'],
        'tanks' => ['Group of treatment tanks', 'Installing the treatment stages'],
        'system' => ['Water filtration system', 'Equipment units and process pipework'],
        'construction' => ['Building a treatment tank', 'Construction works on site'],
        'aeration' => ['Process tank in operation', 'System at an actual project site'],
    ],

    'posts' => [
        'ao-mbbr-nguyen-ly-va-truong-hop-ap-dung' => [
            'title_en' => 'AO-MBBR: how it works and when to use it',
            'excerpt_en' => 'Why this technology suits small and medium plants where space is limited.',
            'body_en' => <<<'MD'
            AO-MBBR is a biological wastewater treatment technology that combines two compartments, anoxic and aerobic (oxic), with moving-bed biofilm carriers (MBBR).

            ## How it works

            - **Anoxic compartment:** microorganisms reduce nitrate to nitrogen gas, lowering total nitrogen in the wastewater.
            - **Aerobic compartment:** microorganisms attached to plastic carriers moving in the tank break down organic matter and convert ammonium to nitrate.
            - **Recirculation:** part of the water leaving the aerobic compartment is pumped back to the anoxic compartment to keep removing nitrate.

            ## Advantages

            - High microbial density, so tank volume is smaller than with conventional activated sludge.
            - Tolerates fluctuations in flow and pollutant load.
            - Simple to operate, suitable for facilities without dedicated staff.

            ## When to use it

            The technology suits domestic wastewater and wastewater with easily biodegradable organic matter, at small and medium capacity where construction space is limited. Ngân Hà has applied AO-MBBR to plants from 5 to 250 m³/day.

            For wastewater containing metals, strong colour or hard-to-degrade substances, a physico-chemical step is needed before or after biological treatment. The specific technology is chosen after surveying the waste source.
            MD,
        ],
        'doc-dung-quy-chuan-nuoc-thai' => [
            'title_en' => 'Reading the wastewater standard that applies to your facility',
            'excerpt_en' => 'Telling apart the standards for domestic and industrial wastewater, and column A from column B.',
            'body_en' => <<<'MD'
            Before designing a treatment system, you need to determine which standard your facility's wastewater must meet. It is the basis for choosing the technology and also the limit written into the environmental permit.

            ## Two common standards

            - **QCVN 14:2008/BTNMT** applies to domestic wastewater.
            - **QCVN 40:2011/BTNMT** applies to industrial wastewater.

            Some sectors have their own standards, for example medical, textile dyeing and seafood processing wastewater.

            ## Column A and column B

            - **Column A:** wastewater discharged into water bodies used as a source of domestic water supply.
            - **Column B:** wastewater discharged into water bodies not used as a source of domestic water supply.

            The maximum permitted values are also multiplied by coefficients for facility size, discharge flow and the receiving water body, so two facilities in the same column can still have different limits.

            ## A note on standard versions

            Both standards have new versions issued in 2025 (QCVN 14:2025/BTNMT and QCVN 40:2025/BTNMT), applied under a transition schedule. Facilities already operating should check the standard stated in their own environmental permit and the deadline for meeting the new standard.

            This article is for reference only. Contact Ngân Hà for a review based on your facility's own documents.
            MD,
        ],
        'doanh-nghiep-nao-phai-co-giay-phep-moi-truong' => [
            'title_en' => 'Which businesses need an environmental permit?',
            'excerpt_en' => 'How to tell whether you are covered, when the permit is needed and what to prepare.',
            'body_en' => <<<'MD'
            An environmental permit is a document that allows a facility to discharge waste into the environment, together with requirements and conditions for environmental protection. The 2020 Law on Environmental Protection took effect on 1 January 2022.

            ## Who needs a permit

            Under Article 39 of the Law, an environmental permit applies to:

            - Investment projects in groups I, II and III that generate wastewater, dust or exhaust gas that is discharged into the environment and must be treated, or hazardous waste that must be managed as required, once they enter official operation.
            - Facilities, concentrated production, business and service zones, and industrial clusters that were already operating before the Law took effect and meet similar environmental criteria.

            Projects and facilities that generate waste but do not fall into these cases usually carry out environmental registration.

            ## When the permit is needed

            A project that must prepare an environmental impact assessment (EIA) report needs an environmental permit before trial operation of its waste treatment works. In other cases the timing depends on the type of project and construction procedures and must be determined case by case.

            ## What to prepare

            - The project's legal documents and any environmental decisions and documents it already has.
            - Information on scale, capacity, raw materials and chemicals used.
            - Design and as-built documents for the wastewater treatment, exhaust gas treatment and waste storage works.

            Detailed rules are in implementing decrees and circulars and may be amended. This article is for reference only; contact Ngân Hà to have your specific case reviewed.
            MD,
        ],
    ],
];
