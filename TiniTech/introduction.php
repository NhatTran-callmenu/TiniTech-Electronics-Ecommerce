<?php
$pageTitle = 'Giới thiệu TiniTech';
include 'header.php';

// Thống kê đọc trực tiếp từ database, không sử dụng số liệu mẫu.
$aboutSummary = one(
    "SELECT COUNT(*) AS product_count,
            COUNT(DISTINCT NULLIF(TRIM(category), '')) AS category_count,
            COUNT(DISTINCT NULLIF(TRIM(brand), '')) AS brand_count
     FROM products
     WHERE is_active = 1"
);

$aboutProducts = [
    [
        'icon' => 'fa-laptop',
        'title' => 'Laptop và máy tính cá nhân',
        'description' => 'Các thiết bị phục vụ học tập, làm việc văn phòng, lập trình, thiết kế và giải trí. Ưu tiên lựa chọn theo hiệu năng, tính di động và ngân sách.'
    ],
    [
        'icon' => 'fa-desktop',
        'title' => 'PC Gaming và Workstation',
        'description' => 'Tư vấn cấu hình máy tính theo mục đích sử dụng, từ chơi game đến xử lý đồ họa và các tác vụ cần hiệu năng cao; cân nhắc khả năng nâng cấp lâu dài.'
    ],
    [
        'icon' => 'fa-tv',
        'title' => 'Màn hình máy tính',
        'description' => 'Lựa chọn màn hình theo kích thước, độ phân giải, tần số quét và nhu cầu sử dụng, giúp hoàn thiện không gian học tập, làm việc và giải trí.'
    ],
    [
        'icon' => 'fa-keyboard',
        'title' => 'Linh kiện và phụ kiện',
        'description' => 'Bàn phím, chuột, tai nghe và các thiết bị hỗ trợ giúp nâng cao trải nghiệm sử dụng, tối ưu sự thoải mái và hiệu quả làm việc.'
    ]
];

$aboutValues = [
    [
        'icon' => 'fa-shield-alt',
        'title' => 'Chất lượng và uy tín',
        'description' => 'Hướng tới sản phẩm có nguồn gốc rõ ràng, thông tin kỹ thuật minh bạch và chính sách bảo hành phù hợp.'
    ],
    [
        'icon' => 'fa-comments',
        'title' => 'Tư vấn tận tâm',
        'description' => 'Lắng nghe nhu cầu thực tế của khách hàng, hỗ trợ lựa chọn thiết bị phù hợp thay vì chỉ tập trung vào giá bán.'
    ],
    [
        'icon' => 'fa-check-circle',
        'title' => 'Minh bạch',
        'description' => 'Công khai thông tin sản phẩm, giá niêm yết, số lượng tồn kho và trạng thái đơn hàng trên hệ thống.'
    ],
    [
        'icon' => 'fa-lightbulb',
        'title' => 'Đổi mới và phát triển',
        'description' => 'Liên tục hoàn thiện trải nghiệm mua sắm, ứng dụng công nghệ vào quản lý và cải thiện chất lượng phục vụ.'
    ]
];

$aboutSteps = [
    [
        'title' => 'Tìm kiếm và lựa chọn',
        'description' => 'Khám phá danh mục, tìm kiếm sản phẩm, lọc theo hãng hoặc giá và xem thông tin chi tiết.'
    ],
    [
        'title' => 'Đặt hàng',
        'description' => 'Đăng nhập, kiểm tra giỏ hàng, số lượng sản phẩm và nhập đầy đủ thông tin người nhận.'
    ],
    [
        'title' => 'Thanh toán',
        'description' => 'Chọn phương thức thanh toán khả dụng. Hệ thống lưu đơn hàng và thông tin giao hàng trước khi thực hiện thanh toán.'
    ],
    [
        'title' => 'Theo dõi và hỗ trợ',
        'description' => 'Xem lịch sử mua hàng, kiểm tra trạng thái đơn và liên hệ TiniTech khi cần hỗ trợ kỹ thuật hoặc bảo hành.'
    ]
];

// Giữ nguyên tên và vai trò đã có trong trang giới thiệu cũ.
// Mô tả nhiệm vụ theo vai trò; không dùng ảnh chân dung hoặc ảnh đại diện.
$aboutTeam = [
    [
        'name' => 'Nguyễn Thành Phát',
        'role' => 'Founder',
        'role_vi' => 'Nhà sáng lập',
        'description' => 'Định hướng thương hiệu, mục tiêu phát triển và xây dựng nền tảng hoạt động của TiniTech.'
    ],
    [
        'name' => 'Trần Minh Nhật',
        'role' => 'CEO',
        'role_vi' => 'Giám đốc điều hành',
        'description' => 'Điều phối hoạt động chung, tổ chức công việc và thúc đẩy sự phối hợp giữa các bộ phận.'
    ],
    [
        'name' => 'Nguyễn Thùy Trang',
        'role' => 'Marketing',
        'role_vi' => 'Truyền thông và tiếp thị',
        'description' => 'Phát triển nội dung truyền thông, giới thiệu sản phẩm và kết nối thương hiệu với khách hàng.'
    ],
    [
        'name' => 'Ngô Đình Trí',
        'role' => 'Công nhân',
        'role_vi' => 'Hỗ trợ vận hành',
        'description' => 'Tham gia các công việc hỗ trợ hoạt động cửa hàng và phối hợp thực hiện công việc được giao.'
    ]
];
?>

<style>
/* CSS riêng của introduction.php; không thay đổi giao diện các trang khác. */
.about-page {
    --about-blue: #1764ed;
    --about-dark: #111a2a;
    --about-text: #1b263a;
    --about-muted: #5a6980;
    --about-border: #e0e7f1;
    --about-light: #f1f5fc;
    color: var(--about-text);
}

.about-page .about-section {
    padding-top: 62px;
}

.about-page .about-section:last-child {
    padding-bottom: 62px;
}

.about-page .about-title {
    margin: 0 0 10px;
    font-size: clamp(25px, 2.5vw, 35px);
    font-weight: 750;
    line-height: 1.2;
    letter-spacing: -.035em;
}

.about-page .about-description {
    color: var(--about-muted);
    font-size: 16px;
    line-height: 1.75;
    max-width: 800px;
    margin-bottom: 25px;
}

.about-page p {
    line-height: 1.75;
}

.about-page .about-hero {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    margin-top: 27px;
    border-radius: 28px;
    color: #fff;
    background:
        radial-gradient(ellipse at 85% 45%, #254f8e 0%, #14243f 35%, transparent 67%),
        linear-gradient(125deg, #0b111d, #101c30);
    box-shadow: 0 18px 50px #14294c22;
}

.about-page .about-hero-inner {
    min-height: 400px;
    padding: clamp(28px, 5vw, 65px);
}

.about-page .about-eyebrow {
    color: #91baff;
    font-size: 13px;
    font-weight: 750;
    letter-spacing: .12em;
    text-transform: uppercase;
    margin-bottom: 16px;
}

.about-page .about-hero h1 {
    color: #fff;
    font-weight: 800;
    line-height: 1.13;
    letter-spacing: -.045em;
    font-size: clamp(32px, 4vw, 56px);
    margin-bottom: 19px;
}

.about-page .about-hero h1 span {
    color: #73aaff;
}

.about-page .about-hero p {
    color: #d1dbea;
    font-size: 17px;
    max-width: 640px;
    margin-bottom: 27px;
}

.about-page .about-hero-art {
    position: relative;
    display: grid;
    place-items: center;
    min-height: 290px;
    isolation: isolate;
}

.about-page .about-hero-art::before {
    content: "";
    position: absolute;
    z-index: -1;
    width: 76%;
    height: 76%;
    border-radius: 50%;
    border: 1px solid #79afff44;
    box-shadow: 0 0 50px #247bff32, inset 0 0 55px #247bff20;
    transform: rotate(-16deg);
}

.about-page .about-hero-art::after {
    content: "";
    position: absolute;
    z-index: -1;
    left: 7%;
    top: 53%;
    width: 85%;
    height: 2px;
    background: #86b8ff;
    box-shadow: 0 0 17px 3px #3987ff;
    transform: rotate(-35deg);
    opacity: .7;
}

.about-page .about-hero-photo {
    width: min(100%, 430px);
    height: 300px;
    object-fit: contain;
    filter: drop-shadow(0 18px 27px #0008);
}

.about-page .about-hero .btn-outline-light {
    border-color: #8ba0bd;
    color: #fff;
}

.about-page .about-hero .btn-outline-light:hover {
    background: #fff;
    color: var(--about-dark);
}

.about-page .about-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    border-radius: 20px;
    border: 1px solid var(--about-border);
    background: #fff;
    padding: 24px 10px;
    margin-top: 20px;
    box-shadow: 0 5px 20px #152b5808;
}

.about-page .about-stat {
    padding: 4px 12px;
    text-align: center;
    border-right: 1px solid var(--about-border);
}

.about-page .about-stat:last-child {
    border-right: 0;
}

.about-page .about-stat strong {
    display: block;
    color: var(--about-blue);
    font-size: clamp(25px, 3vw, 39px);
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 5px;
}

.about-page .about-stat span {
    color: var(--about-muted);
    font-size: 14px;
}

.about-page .about-card {
    height: 100%;
    border: 1px solid var(--about-border);
    border-radius: 20px;
    background: #fff;
    padding: 25px;
    box-shadow: 0 5px 20px #1a2d5308;
}

.about-page .about-card h3 {
    font-size: 19px;
    line-height: 1.35;
    font-weight: 700;
    margin: 0 0 10px;
}

.about-page .about-card p {
    color: var(--about-muted);
    margin: 0;
    font-size: 15px;
}

.about-page .about-card-icon {
    display: grid;
    place-items: center;
    width: 49px;
    height: 49px;
    border-radius: 15px;
    background: #eaf1ff;
    color: var(--about-blue);
    font-size: 22px;
    margin-bottom: 18px;
}

.about-page .about-intro-card {
    padding: clamp(23px, 3vw, 36px);
}

.about-page .about-intro-card p {
    font-size: 16px;
}

.about-page .about-focus {
    border: 1px solid #d8e5ff;
    background: linear-gradient(145deg, #eff5ff, #ffffff);
    border-radius: 20px;
    padding: 27px;
    height: 100%;
}

.about-page .about-focus h3 {
    font-size: 21px;
    margin-bottom: 16px;
}

.about-page .about-focus ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.about-page .about-focus li {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    color: var(--about-text);
    line-height: 1.65;
    margin-bottom: 15px;
}

.about-page .about-focus li:last-child {
    margin-bottom: 0;
}

.about-page .about-focus li i {
    color: var(--about-blue);
    font-size: 16px;
    padding-top: 5px;
}

.about-page .about-mission {
    border-top: 4px solid var(--about-blue);
}

.about-page .about-link {
    color: var(--about-blue);
    font-size: 15px;
    font-weight: 650;
    display: inline-flex;
    gap: 7px;
    align-items: center;
    margin-top: 16px;
}

.about-page .about-step {
    position: relative;
    height: 100%;
    background: #fff;
    border-radius: 18px;
    border: 1px solid var(--about-border);
    padding: 23px;
}

.about-page .about-step-number {
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: var(--about-blue);
    color: #fff;
    font-size: 20px;
    font-weight: 750;
    width: 43px;
    height: 43px;
    margin-bottom: 17px;
}

.about-page .about-step h3 {
    font-size: 18px;
    margin-bottom: 9px;
}

.about-page .about-step p {
    font-size: 15px;
    color: var(--about-muted);
    margin-bottom: 0;
}

.about-page .about-team-card {
    background: #fff;
    border: 1px solid var(--about-border);
    border-left: 4px solid var(--about-blue);
    border-radius: 18px;
    padding: 24px;
    height: 100%;
}

.about-page .about-team-role {
    display: inline-block;
    color: var(--about-blue);
    border-radius: 30px;
    background: #edf4ff;
    padding: 5px 12px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 14px;
}

.about-page .about-team-card h3 {
    color: var(--about-text);
    margin: 0 0 5px;
    font-size: 21px;
    font-weight: 750;
}

.about-page .about-team-subtitle {
    color: #516179;
    font-size: 14px;
    font-weight: 650;
    margin-bottom: 11px;
}

.about-page .about-team-card p {
    margin-bottom: 0;
    font-size: 15px;
    color: var(--about-muted);
}

.about-page .about-contact {
    background: linear-gradient(130deg, #101827, #1c3763);
    color: #fff;
    border-radius: 24px;
    padding: clamp(26px, 4vw, 46px);
}

.about-page .about-contact h2 {
    color: #fff;
    font-size: clamp(24px, 3vw, 34px);
    margin-bottom: 13px;
}

.about-page .about-contact p {
    color: #cbd8eb;
}

.about-page .about-contact-info {
    padding: 0;
    list-style: none;
    margin: 0;
}

.about-page .about-contact-info li {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0 0 14px;
    color: #ebf2ff;
}

.about-page .about-contact-info li:last-child {
    margin-bottom: 0;
}

.about-page .about-contact-info i {
    color: #8cb6ff;
    width: 20px;
    flex: 0 0 20px;
    text-align: center;
}

.about-page .about-contact-info a {
    color: #fff;
    overflow-wrap: anywhere;
}

.about-page .about-contact-info a:hover {
    color: #a9caff;
}

@media (max-width: 991px) {
    .about-page .about-section {
        padding-top: 42px;
    }

    .about-page .about-hero-inner {
        min-height: 0;
    }

    .about-page .about-hero-art {
        min-height: 225px;
    }

    .about-page .about-hero-photo {
        height: 235px;
    }
}

@media (max-width: 575px) {
    .about-page .about-hero {
        margin-top: 14px;
        border-radius: 21px;
    }

    .about-page .about-hero-inner {
        padding: 26px 20px 12px;
    }

    .about-page .about-hero h1 {
        font-size: 30px;
    }

    .about-page .about-hero p {
        font-size: 15px;
    }

    .about-page .about-hero-art {
        min-height: 190px;
    }

    .about-page .about-hero-photo {
        height: 190px;
    }

    .about-page .about-stats {
        padding: 15px 3px;
        border-radius: 16px;
    }

    .about-page .about-stat {
        padding: 4px 5px;
    }

    .about-page .about-stat span {
        font-size: 11px;
    }

    .about-page .about-section {
        padding-top: 33px;
    }

    .about-page .about-card,
    .about-page .about-step,
    .about-page .about-team-card {
        padding: 20px;
    }
}
</style>

<div class="about-page">
    <!-- Banner giới thiệu -->
    <section class="container">
        <div class="about-hero">
            <div class="about-hero-inner row g-3 align-items-center">
                <div class="col-lg-7">
                    <div class="about-eyebrow">Về TiniTech</div>
                    <h1>
                        Công nghệ phù hợp với bạn.<br>
                        <span>Trải nghiệm tốt hơn mỗi ngày.</span>
                    </h1>
                    <p>
                        TiniTech hướng đến việc xây dựng một cửa hàng công nghệ
                        trực tuyến dễ tiếp cận, nơi khách hàng có thể tìm kiếm,
                        lựa chọn và mua sắm laptop, máy tính, linh kiện và
                        phụ kiện phù hợp với học tập, công việc và giải trí.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="shop.php" class="btn btn-success">
                            Khám phá sản phẩm
                            <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        <a href="contact.php" class="btn btn-outline-light">
                            Liên hệ tư vấn
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 about-hero-art">
                    <?php
                    render_photo(
                        'pc.png',
                        'Máy tính công nghệ tại TiniTech',
                        'about-hero-photo'
                    );
                    ?>
                </div>
            </div>
        </div>

        <!-- Số liệu danh mục thực tế lấy từ database -->
        <div class="about-stats">
            <div class="about-stat">
                <strong>
                    <?= number_format((int)($aboutSummary['product_count'] ?? 0), 0, ',', '.') ?>
                </strong>
                <span>Sản phẩm đang bán</span>
            </div>
            <div class="about-stat">
                <strong>
                    <?= number_format((int)($aboutSummary['category_count'] ?? 0), 0, ',', '.') ?>
                </strong>
                <span>Danh mục sản phẩm</span>
            </div>
            <div class="about-stat">
                <strong>
                    <?= number_format((int)($aboutSummary['brand_count'] ?? 0), 0, ',', '.') ?>
                </strong>
                <span>Thương hiệu</span>
            </div>
        </div>
    </section>

    <!-- Tổng quan thương hiệu -->
    <section class="container about-section">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="about-card about-intro-card">
                    <h2 class="about-title">TiniTech là ai?</h2>
                    <p class="mb-3">
                        TiniTech là thương hiệu hướng tới lĩnh vực bán lẻ
                        thiết bị công nghệ, cung cấp các lựa chọn máy tính,
                        laptop, linh kiện và phụ kiện cho nhiều nhu cầu sử dụng
                        khác nhau. Chúng tôi mong muốn giúp khách hàng tiếp cận
                        công nghệ thuận tiện hơn thông qua một hệ thống mua sắm
                        trực tuyến thân thiện và minh bạch.
                    </p>
                    <p class="mb-3">
                        Thay vì chỉ giới thiệu sản phẩm theo giá bán, TiniTech
                        chú trọng sự phù hợp giữa ngân sách, cấu hình, hiệu năng
                        và mục đích sử dụng. Khách hàng có thể tìm hiểu thông tin
                        sản phẩm, so sánh lựa chọn, đặt hàng và theo dõi đơn
                        trực tiếp trên website.
                    </p>
                    <p>
                        Chúng tôi định hướng phát triển đồng thời chất lượng
                        sản phẩm, trải nghiệm mua sắm và dịch vụ sau bán hàng,
                        góp phần giúp khách hàng sử dụng công nghệ hiệu quả,
                        an tâm và lâu dài.
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="about-focus">
                    <h3>Điều TiniTech hướng đến</h3>
                    <ul>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Thiết bị phù hợp nhu cầu thực tế và ngân sách.</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Thông tin sản phẩm và giá bán rõ ràng.</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Quy trình mua hàng thuận tiện, dễ theo dõi.</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Hỗ trợ tư vấn và bảo hành theo chính sách.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Tầm nhìn và sứ mệnh -->
    <section class="container about-section">
        <h2 class="about-title">Tầm nhìn và sứ mệnh</h2>
        <div class="row g-4 mt-1">
            <div class="col-md-6">
                <div class="about-card about-mission">
                    <div class="about-card-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Tầm nhìn</h3>
                    <p>
                        Phát triển TiniTech trở thành địa chỉ mua sắm thiết bị
                        công nghệ đáng tin cậy, chú trọng trải nghiệm số,
                        chất lượng phục vụ và sự thuận tiện cho khách hàng.
                        Từng bước hoàn thiện hệ thống quản lý và mở rộng
                        lựa chọn sản phẩm dựa trên nhu cầu thực tế.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="about-card about-mission">
                    <div class="about-card-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Sứ mệnh</h3>
                    <p>
                        Giúp khách hàng tiếp cận công nghệ phù hợp, hiểu rõ
                        sản phẩm trước khi mua và nhận được sự hỗ trợ cần thiết
                        trong quá trình sử dụng. TiniTech hướng đến việc
                        cân bằng giữa hiệu năng, chi phí và giá trị sử dụng
                        lâu dài của thiết bị.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Nhóm sản phẩm -->
    <section class="container about-section">
        <h2 class="about-title">Sản phẩm và giải pháp công nghệ</h2>
        <p class="about-description">
            Các nhóm sản phẩm phục vụ học tập, làm việc, gaming, sáng tạo
            nội dung và hoàn thiện không gian công nghệ cá nhân.
        </p>
        <div class="row g-3">
            <?php foreach ($aboutProducts as $product): ?>
                <div class="col-md-6 col-xl-3">
                    <div class="about-card">
                        <div class="about-card-icon">
                            <i class="fas <?= h($product['icon']) ?>"></i>
                        </div>
                        <h3><?= h($product['title']) ?></h3>
                        <p><?= h($product['description']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <a href="shop.php" class="about-link">
            Xem danh mục sản phẩm
            <i class="fas fa-arrow-right"></i>
        </a>
    </section>

    <!-- Giá trị cốt lõi -->
    <section class="container about-section">
        <h2 class="about-title">Giá trị cốt lõi</h2>
        <div class="row g-3 mt-1">
            <?php foreach ($aboutValues as $item): ?>
                <div class="col-md-6 col-xl-3">
                    <div class="about-card">
                        <div class="about-card-icon">
                            <i class="fas <?= h($item['icon']) ?>"></i>
                        </div>
                        <h3><?= h($item['title']) ?></h3>
                        <p><?= h($item['description']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Dịch vụ -->
    <section class="container about-section">
        <h2 class="about-title">Dịch vụ và hỗ trợ khách hàng</h2>
        <p class="about-description">
            TiniTech chú trọng hỗ trợ khách hàng trong cả quá trình lựa chọn,
            mua sắm và sử dụng sản phẩm.
        </p>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="about-card">
                    <div class="about-card-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Tư vấn và lắp ráp PC</h3>
                    <p>
                        Hỗ trợ lựa chọn linh kiện theo ngân sách và mục đích
                        sử dụng; tư vấn sự tương thích, hiệu năng, khả năng
                        nâng cấp và các thiết bị đi kèm.
                    </p>
                    <a href="service-build-pc.php" class="about-link">
                        Xem dịch vụ
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="about-card">
                    <div class="about-card-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Chính sách bảo hành</h3>
                    <p>
                        Theo chính sách hiện có, thời gian bảo hành tùy
                        sản phẩm từ 12 đến 36 tháng. Khách hàng cần giữ
                        thông tin đơn hàng và đáp ứng các điều kiện bảo hành
                        được công bố trên website.
                    </p>
                    <a href="guarantee.php" class="about-link">
                        Xem chính sách
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="about-card">
                    <div class="about-card-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>Hỗ trợ sau mua hàng</h3>
                    <p>
                        Khách hàng có thể liên hệ để được hỗ trợ thông tin
                        sử dụng thiết bị, giải đáp thắc mắc về đơn hàng
                        và hướng dẫn xử lý các vấn đề liên quan đến sản phẩm.
                    </p>
                    <a href="contact.php" class="about-link">
                        Liên hệ hỗ trợ
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Quy trình mua hàng -->
    <section class="container about-section">
        <h2 class="about-title">Quy trình mua sắm tại TiniTech</h2>
        <div class="row g-3 mt-1">
            <?php foreach ($aboutSteps as $index => $step): ?>
                <div class="col-md-6 col-xl-3">
                    <div class="about-step">
                        <div class="about-step-number">
                            <?= $index + 1 ?>
                        </div>
                        <h3><?= h($step['title']) ?></h3>
                        <p><?= h($step['description']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <a href="my-orders.php" class="about-link">
            Theo dõi đơn hàng
            <i class="fas fa-arrow-right"></i>
        </a>
    </section>

    <!-- Đội ngũ: chỉ thông tin, không ảnh chân dung -->
    <section class="container about-section">
        <h2 class="about-title">Đội ngũ TiniTech</h2>
        <p class="about-description">
            Đội ngũ phối hợp theo từng vai trò nhằm xây dựng thương hiệu,
            điều phối hoạt động, phát triển truyền thông và hỗ trợ vận hành.
        </p>
        <div class="row g-3">
            <?php foreach ($aboutTeam as $member): ?>
                <div class="col-md-6 col-xl-3">
                    <article class="about-team-card">
                        <span class="about-team-role">
                            <?= h($member['role']) ?>
                        </span>
                        <h3><?= h($member['name']) ?></h3>
                        <div class="about-team-subtitle">
                            <?= h($member['role_vi']) ?>
                        </div>
                        <p><?= h($member['description']) ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Thông tin liên hệ -->
    <section class="container about-section">
        <div class="about-contact">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <h2>Kết nối với TiniTech</h2>
                    <p>
                        Bạn cần tư vấn lựa chọn laptop, lắp ráp PC,
                        tìm hiểu thông tin sản phẩm hoặc hỗ trợ đơn hàng?
                        Hãy liên hệ với TiniTech qua các kênh dưới đây.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="shop.php" class="btn btn-success">
                            Mua sắm ngay
                        </a>
                        <a href="contact.php" class="btn btn-outline-light">
                            Trang liên hệ
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <ul class="about-contact-info">
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:0902169760">0902 169 760</a>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:tinitech@gmail.com">
                                tinitech@gmail.com
                            </a>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>TP. Hồ Chí Minh</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'footer.php'; ?>
