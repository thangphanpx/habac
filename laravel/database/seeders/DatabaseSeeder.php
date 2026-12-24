<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/** Nạp nội dung của website tĩnh và tạo quản trị viên đầu tiên. Chạy lại an toàn: chỉ thêm khi bảng còn trống. Nội dung mẫu là public để migration fill_missing_english đối chiếu. */
class DatabaseSeeder extends Seeder
{
    public const SERVICES = [
        ['slug' => 'tu-van-ho-so-moi-truong', 'title' => 'Tư vấn hồ sơ môi trường', 'subtitle' => 'Tư vấn', 'image' => 'consulting',
            'intro' => 'Lập và hoàn thiện hồ sơ môi trường theo quy định cho từng dự án.',
            'description' => 'Ngân Hà tiếp nhận thông tin về loại hình hoạt động, quy mô và hiện trạng dự án, xác định hồ sơ cần lập, rồi phối hợp với doanh nghiệp từ khảo sát đến khi được phê duyệt.',
            'scope' => ['Giấy phép môi trường', 'Báo cáo đánh giá tác động môi trường (ĐTM)', 'Báo cáo vận hành thử nghiệm, quan trắc định kỳ', 'Hồ sơ đề xuất chấp thuận chủ trương đầu tư', 'Hồ sơ thăm dò, khai thác nước dưới đất và khoáng sản', 'Phối hợp giải trình, bổ sung theo yêu cầu thẩm định']],
        ['slug' => 'thiet-ke-he-thong', 'title' => 'Thiết kế hệ thống', 'subtitle' => 'Thiết kế', 'image' => 'system',
            'intro' => 'Lựa chọn công nghệ theo đặc tính nguồn thải và mặt bằng thực tế.',
            'description' => 'Mỗi phương án bắt đầu từ khảo sát lưu lượng, thành phần ô nhiễm và điều kiện xây dựng. Hồ sơ thiết kế gồm công nghệ, kết cấu và điện điều khiển, đủ để thẩm định và thi công.',
            'scope' => ['Xử lý nước thải sinh hoạt, công nghiệp, bệnh viện', 'Xử lý nước cấp sinh hoạt và sản xuất', 'Xử lý khí thải lò hơi, bụi nhà xưởng', 'Thiết kế công nghệ, xây dựng và hệ thống điện điều khiển', 'Bản vẽ, thuyết minh và dự toán phục vụ thẩm định']],
        ['slug' => 'thi-cong-lap-dat', 'title' => 'Thi công, lắp đặt', 'subtitle' => 'Thi công', 'image' => 'construction',
            'intro' => 'Xây dựng trạm xử lý, cung cấp và lắp đặt thiết bị đồng bộ.',
            'description' => 'Ngân Hà chủ động trọn chuỗi thiết kế, chế tạo, lắp đặt và chuyển giao. Công trình được thi công theo phương án đã duyệt, có chạy thử và hiệu chỉnh trước khi nghiệm thu.',
            'scope' => ['Trạm xử lý bê tông cốt thép, cụm thiết bị', 'Trạm quan trắc tự động, liên tục', 'Khoan thăm dò, khai thác nước dưới đất', 'Lắp đặt thiết bị, đường ống và tủ điện điều khiển', 'Chạy thử, hiệu chỉnh và nghiệm thu']],
        ['slug' => 'van-hanh-bao-tri', 'title' => 'Vận hành, bảo trì', 'subtitle' => 'Vận hành', 'image' => 'control',
            'intro' => 'Giữ hệ thống chạy ổn định sau khi bàn giao.',
            'description' => 'Sau bàn giao, Ngân Hà hướng dẫn người vận hành, bảo trì định kỳ và xử lý sự cố. Hệ thống cũ không còn đáp ứng có thể được cải tạo, nâng cấp thay vì xây mới.',
            'scope' => ['Chạy thử, chuyển giao công nghệ', 'Bảo trì, bảo dưỡng, sửa chữa định kỳ', 'Cải tạo, nâng cấp hệ thống hiện hữu', 'Hướng dẫn và đào tạo nhân sự vận hành', 'Cung cấp vật tư, hóa chất tiêu hao']],
    ];

    public const PRODUCTS = [
        ['slug' => 'may-khuay', 'title' => 'Máy khuấy', 'use_text' => 'Khuấy trộn trong bể xử lý', 'body' => 'Thiết bị khuấy trộn hỗ trợ phân bố dòng chảy và duy trì độ đồng đều trong bể. Lựa chọn theo thể tích bể, đặc tính chất lỏng và yêu cầu công nghệ.', 'criteria' => ['Thể tích, hình dạng và chiều sâu bể', 'Môi chất và yêu cầu khuấy trộn', 'Vật liệu, công suất và kiểu lắp đặt']],
        ['slug' => 'bom-dat-can', 'title' => 'Bơm đặt cạn', 'use_text' => 'Bơm chuyển và tuần hoàn', 'body' => 'Giải pháp bơm lắp đặt ngoài chất lỏng, phục vụ cấp nước, bơm chuyển hoặc tuần hoàn. Cần xác định lưu lượng và cột áp trước khi lựa chọn.', 'criteria' => ['Lưu lượng và cột áp làm việc', 'Đặc tính chất lỏng cần bơm', 'Điều kiện hút, đẩy và vị trí lắp đặt']],
        ['slug' => 'may-thoi-khi-long-tech', 'title' => 'Máy thổi khí Long Tech', 'use_text' => 'Cấp khí cho hệ thống xử lý', 'body' => 'Thiết bị cấp khí cho các công đoạn xử lý nước thải. Ngân Hà tư vấn lựa chọn theo nhu cầu cấp khí và điều kiện vận hành thực tế.', 'criteria' => ['Lưu lượng khí và áp suất yêu cầu', 'Độ sâu bể và tổn thất đường ống', 'Nguồn điện, độ ồn và chế độ vận hành']],
        ['slug' => 'may-thoi-khi-shinmaywa', 'title' => 'Máy thổi khí Shinmaywa', 'use_text' => 'Thiết bị cấp khí', 'body' => 'Tư vấn thiết bị cấp khí Shinmaywa phù hợp với phương án công nghệ. Model và cấu hình được xác nhận trong báo giá cụ thể.', 'criteria' => ['Nhu cầu oxy của hệ thống', 'Phương án bố trí và cấp khí', 'Model, phụ kiện và chế độ bảo trì']],
        ['slug' => 'bom-chim-nuoc-thai', 'title' => 'Bơm chìm nước thải', 'use_text' => 'Thu gom và vận chuyển nước thải', 'body' => 'Thiết bị bơm làm việc ngập trong chất lỏng tại hố thu hoặc bể chứa. Chọn bơm dựa trên lưu lượng, cột áp và đặc tính tạp chất trong nước thải.', 'criteria' => ['Lưu lượng và cột áp yêu cầu', 'Kích thước và tính chất tạp chất', 'Độ sâu lắp đặt và chế độ điều khiển']],
    ];

    /** [ảnh, tên hạng mục, chủ đầu tư, công suất, công nghệ, quy chuẩn đầu ra, phạm vi công việc] */
    public const DONE_PROJECTS = [
        ['sunrise', 'Hệ thống xử lý nước thải sinh hoạt', 'Công ty TNHH Sunrise Apparel Việt Nam', '250 m³/ngày đêm', 'AO-MBBR', 'Mức B, QCVN 14:2008/BTNMT', 'Tư vấn thiết kế, cung cấp thiết bị, lắp đặt, vận hành, chuyển giao công nghệ.'],
        ['thanhtrung', 'Hệ thống xử lý nước thải', 'Công ty TNHH Vận tải và Thương mại dịch vụ Thành Trung', '60 m³/ngày đêm', 'AO-MBBR, trạm BTCT', 'Mức B, QCVN 40:2011/BTNMT', 'Tư vấn thiết kế, xây dựng, cung cấp thiết bị, lắp đặt, vận hành, chuyển giao công nghệ.'],
        ['catphu', 'Hệ thống xử lý nước thải sinh hoạt', 'Chi nhánh Công ty TNHH Liên doanh Cát Phú Quảng Ninh – Phú Thọ', '5 m³/ngày đêm', 'AO-MBBR, trạm BTCT', 'Mức B, QCVN 14:2008/BTNMT', 'Tư vấn thiết kế, xây dựng, cung cấp thiết bị, lắp đặt, vận hành, chuyển giao công nghệ.'],
        ['khithai', 'Hệ thống xử lý khí thải', 'Công ty Cổ phần Gạch Thanh Uyên', '', '', '', ''],
    ];

    /** [tên hạng mục, chủ đầu tư] */
    public const ONGOING_PROJECTS = [
        ['Hệ thống xử lý nước thải 250 m³/ngày đêm, giai đoạn 2', 'Công ty Sunrise Apparel'],
        ['Hệ thống xử lý nước thải 50 m³/ngày đêm', 'Hợp tác xã Đầu tư xây dựng, quản lý và khai thác chợ Lộc Hà'],
        ['Hệ thống xử lý khí thải nhà máy', 'Công ty TNHH DSBR ViNA'],
        ['Hệ thống xử lý nước thải sản xuất 50 m³/ngày đêm', 'Công ty TNHH Hanyang Digitech Vina'],
        ['Thiết kế, xin cấp phép xây dựng nhà kho và nhà xe', 'Công ty TNHH Hanyang Digitech Vina'],
        ['Hệ thống xử lý nước thải sinh hoạt 80 m³/ngày đêm', 'Dự án Công ty Cổ phần Nguyễn Đạt'],
    ];

    /** Ảnh thư viện: [ảnh, tiêu đề, mô tả, nhóm] */
    public const PHOTOS = [
        ['hero', 'Hệ thống xử lý nước thải', 'Công trình xử lý và bể công nghệ', 'water'],
        ['industrial', 'Trạm xử lý tại nhà máy', 'Hạ tầng xử lý nước thải công nghiệp', 'water'],
        ['filtration', 'Cụm lọc và đường ống', 'Lắp đặt thiết bị xử lý nước', 'equipment'],
        ['plant', 'Bể xử lý nước thải', 'Hạng mục bể và thiết bị công nghệ', 'water'],
        ['control', 'Tủ điện điều khiển', 'Điều khiển hệ thống tại công trình', 'equipment'],
        ['installation', 'Lắp đặt bồn công nghệ', 'Thi công và lắp đặt tại hiện trường', 'construction'],
        ['pipework', 'Đường ống công nghệ', 'Hệ thống đường ống và phụ kiện', 'equipment'],
        ['pumps', 'Cụm máy tại công trình', 'Bố trí thiết bị phục vụ vận hành', 'equipment'],
        ['tanks', 'Cụm bồn xử lý', 'Lắp đặt các công đoạn xử lý', 'construction'],
        ['system', 'Hệ thống lọc nước', 'Cụm thiết bị và đường ống công nghệ', 'equipment'],
        ['construction', 'Thi công bể xử lý', 'Hạng mục xây dựng tại hiện trường', 'construction'],
        ['aeration', 'Vận hành bể công nghệ', 'Hệ thống tại công trình thực tế', 'water'],
    ];

    /** Bài viết mẫu, cần công ty rà soát trước khi đưa lên website chính thức. Bài cuối danh sách hiển thị đầu tiên. */
    public const POSTS = [
        ['slug' => 'ao-mbbr-nguyen-ly-va-truong-hop-ap-dung', 'category' => 'tech',
            'title' => 'AO-MBBR: nguyên lý và trường hợp nên áp dụng',
            'excerpt' => 'Vì sao công nghệ này phù hợp với trạm công suất nhỏ và vừa, diện tích hạn chế.',
            'body' => <<<'MD'
            AO-MBBR là công nghệ xử lý nước thải bằng vi sinh, kết hợp hai ngăn thiếu khí (Anoxic) và hiếu khí (Oxic) với giá thể vi sinh di động (MBBR).

            ## Nguyên lý

            - **Ngăn thiếu khí:** vi sinh vật khử nitrat thành khí nitơ, giúp giảm tổng nitơ trong nước thải.
            - **Ngăn hiếu khí:** vi sinh vật bám trên giá thể nhựa chuyển động trong bể, phân hủy chất hữu cơ và chuyển amoni thành nitrat.
            - **Tuần hoàn:** một phần nước sau ngăn hiếu khí được bơm về ngăn thiếu khí để tiếp tục khử nitrat.

            ## Ưu điểm

            - Mật độ vi sinh cao nên thể tích bể nhỏ hơn so với bùn hoạt tính truyền thống.
            - Chịu được dao động về lưu lượng và tải lượng ô nhiễm.
            - Vận hành đơn giản, phù hợp cơ sở không có nhân sự chuyên trách.

            ## Khi nào nên áp dụng

            Công nghệ phù hợp với nước thải sinh hoạt và nước thải có chất hữu cơ dễ phân hủy, công suất nhỏ và vừa, nơi diện tích xây dựng hạn chế. Ngân Hà đã áp dụng AO-MBBR cho các trạm từ 5 đến 250 m³/ngày đêm.

            Với nước thải có kim loại, độ màu cao hoặc chất khó phân hủy, cần thêm công đoạn hóa lý trước hoặc sau xử lý sinh học. Công nghệ cụ thể được chọn sau khi khảo sát nguồn thải.
            MD],
        ['slug' => 'doc-dung-quy-chuan-nuoc-thai', 'category' => 'standard',
            'title' => 'Đọc đúng quy chuẩn nước thải áp dụng cho cơ sở của bạn',
            'excerpt' => 'Phân biệt quy chuẩn cho nước thải sinh hoạt và công nghiệp, cột A và cột B.',
            'body' => <<<'MD'
            Trước khi thiết kế hệ thống xử lý, cần xác định nước thải của cơ sở phải đạt quy chuẩn nào. Đây là căn cứ để chọn công nghệ và cũng là giới hạn ghi trong giấy phép môi trường.

            ## Hai quy chuẩn thường gặp

            - **QCVN 14:2008/BTNMT** áp dụng cho nước thải sinh hoạt.
            - **QCVN 40:2011/BTNMT** áp dụng cho nước thải công nghiệp.

            Một số ngành có quy chuẩn riêng, ví dụ nước thải y tế, dệt nhuộm, chế biến thủy sản.

            ## Cột A và cột B

            - **Cột A:** nước thải xả vào nguồn nước được dùng cho mục đích cấp nước sinh hoạt.
            - **Cột B:** nước thải xả vào nguồn nước không dùng cho mục đích cấp nước sinh hoạt.

            Giá trị tối đa cho phép còn được nhân với các hệ số theo quy mô cơ sở, lưu lượng xả và nguồn tiếp nhận, nên hai cơ sở cùng cột vẫn có thể có giới hạn khác nhau.

            ## Lưu ý về phiên bản quy chuẩn

            Hai quy chuẩn trên đã có phiên bản mới ban hành năm 2025 (QCVN 14:2025/BTNMT và QCVN 40:2025/BTNMT), áp dụng theo lộ trình chuyển tiếp. Cơ sở đang hoạt động cần đối chiếu quy chuẩn ghi trong giấy phép môi trường của mình và thời hạn phải đáp ứng quy chuẩn mới.

            Bài viết mang tính tham khảo. Hãy liên hệ Ngân Hà để được rà soát theo hồ sơ cụ thể của cơ sở.
            MD],
        ['slug' => 'doanh-nghiep-nao-phai-co-giay-phep-moi-truong', 'category' => 'law',
            'title' => 'Doanh nghiệp nào phải có giấy phép môi trường?',
            'excerpt' => 'Cách xác định đối tượng, thời điểm phải có giấy phép và hồ sơ cần chuẩn bị.',
            'body' => <<<'MD'
            Giấy phép môi trường là văn bản cho phép cơ sở xả chất thải ra môi trường, kèm theo các yêu cầu và điều kiện về bảo vệ môi trường. Luật Bảo vệ môi trường 2020 có hiệu lực từ ngày 01/01/2022.

            ## Đối tượng phải có giấy phép

            Theo Điều 39 của Luật, giấy phép môi trường áp dụng cho:

            - Dự án đầu tư nhóm I, II và III có phát sinh nước thải, bụi, khí thải xả ra môi trường phải được xử lý, hoặc phát sinh chất thải nguy hại phải được quản lý theo quy định, khi đi vào vận hành chính thức.
            - Cơ sở, khu sản xuất, kinh doanh, dịch vụ tập trung, cụm công nghiệp đã hoạt động trước ngày Luật có hiệu lực và có tiêu chí về môi trường tương tự.

            Dự án, cơ sở có phát sinh chất thải nhưng không thuộc diện trên thường thực hiện đăng ký môi trường.

            ## Thời điểm cần có giấy phép

            Dự án thuộc diện phải lập báo cáo đánh giá tác động môi trường (ĐTM) cần có giấy phép môi trường trước khi vận hành thử nghiệm công trình xử lý chất thải. Với các trường hợp khác, thời điểm phụ thuộc vào loại dự án và thủ tục xây dựng, cần xác định theo từng hồ sơ.

            ## Cần chuẩn bị gì

            - Hồ sơ pháp lý của dự án và các quyết định, văn bản môi trường đã có.
            - Thông tin về quy mô, công suất, nguyên liệu, hóa chất sử dụng.
            - Hồ sơ thiết kế và hoàn công các công trình xử lý nước thải, khí thải, lưu giữ chất thải.

            Quy định chi tiết nằm trong các nghị định, thông tư hướng dẫn và có thể được sửa đổi. Bài viết mang tính tham khảo; hãy liên hệ Ngân Hà để được rà soát theo trường hợp cụ thể.
            MD],
    ];

    public const SETTINGS = [
        'company' => 'Công ty TNHH Môi trường và Xây dựng Ngân Hà',
        'address' => 'Số 15, ngách 27, ngõ 302, đường 416, Kim Sơn, Sơn Tây, Hà Nội',
        'phone' => '0987 810 694',
        'phone2' => '0969 186 600',
        'email' => 'nganhaec@gmail.com',
        'tax_code' => '0110717054',
    ];

    public function run(): void
    {
        $image = fn (string $name) => "/assets/images/{$name}.webp";
        $en = require __DIR__.'/english.php';

        foreach (self::SETTINGS + $en['settings'] as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        if (Service::count() === 0) {
            foreach (self::SERVICES as $position => $service) {
                Service::create(['image' => $image($service['image']), 'position' => $position] + $service + ($en['services'][$service['slug']] ?? []));
            }
        }

        if (Product::count() === 0) {
            foreach (self::PRODUCTS as $position => $product) {
                Product::create($product + ($en['products'][$product['slug']] ?? []) + ['image' => $image('pumps'), 'position' => $position]);
            }
        }

        if (Project::count() === 0) {
            $position = 0;
            foreach (self::DONE_PROJECTS as [$name, $title, $client, $capacity, $technology, $standard, $description]) {
                Project::create(['image' => $image($name), 'category' => 'done', 'position' => $position++, 'client_en' => $en['clients'][$client] ?? null] + compact('title', 'client', 'capacity', 'technology', 'standard', 'description') + ($en['done'][$name] ?? []));
            }
            foreach (self::ONGOING_PROJECTS as [$title, $client]) {
                Project::create(['image' => $image('construction'), 'category' => 'ongoing', 'position' => $position++, 'title_en' => $en['ongoing'][$title] ?? null, 'client_en' => $en['clients'][$client] ?? null] + compact('title', 'client'));
            }
            foreach (self::PHOTOS as [$name, $title, $description, $category]) {
                [$title_en, $description_en] = $en['photos'][$name] ?? [null, null];
                Project::create(['image' => $image($name), 'position' => $position++] + compact('title', 'description', 'category', 'title_en', 'description_en'));
            }
        }

        if (Post::count() === 0) {
            foreach (self::POSTS as $post) {
                Post::create($post + ($en['posts'][$post['slug']] ?? []));
            }
        }

        if (User::count() === 0) {
            $email = env('ADMIN_EMAIL');
            $password = env('ADMIN_PASSWORD');
            if (! $email || ! $password || strlen($password) < 10) {
                throw new RuntimeException('Cần ADMIN_EMAIL và ADMIN_PASSWORD (>= 10 ký tự) trong .env để tạo quản trị viên đầu tiên.');
            }
            User::create(['name' => 'Quản trị viên', 'email' => strtolower($email), 'password' => $password, 'role' => 'admin']);
            $this->command?->info("Đã tạo quản trị viên {$email}");
        }
    }
}
