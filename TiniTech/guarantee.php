<?php
$pageTitle = 'Chính sách bảo hành';
include 'header.php';

// Nội dung mở rộng từ chính sách bảo hành hiện có của TiniTech.
// Không thay đổi thời hạn 12 - 36 tháng hoặc điều kiện bảo hành đã công bố.

$guaranteeConditions = [
    [
        'title' => 'Còn thời hạn bảo hành',
        'description' => 'Sản phẩm vẫn còn trong thời gian bảo hành áp dụng cho thiết bị. Thời hạn cụ thể được xác định theo thông tin sản phẩm và đơn hàng.'
    ],
    [
        'title' => 'Có thông tin mua hàng',
        'description' => 'Khách hàng cung cấp hóa đơn mua hàng hoặc mã đơn hàng để TiniTech đối chiếu sản phẩm và thông tin bảo hành.'
    ],
    [
        'title' => 'Lỗi thuộc về nhà sản xuất',
        'description' => 'Sản phẩm gặp lỗi kỹ thuật do nhà sản xuất, được xác định thông qua quá trình kiểm tra và tiếp nhận bảo hành.'
    ]
];

$guaranteeExclusions = [
    [
        'title' => 'Hư hỏng do tác động bên ngoài',
        'description' => 'Sản phẩm bị rơi, va đập, vỡ hoặc vào nước dẫn đến ảnh hưởng linh kiện và khả năng hoạt động.'
    ],
    [
        'title' => 'Tem bảo hành không còn nguyên vẹn',
        'description' => 'Tem bảo hành bị rách hoặc mất, không thể đối chiếu thông tin bảo hành theo chính sách hiện có.'
    ],
    [
        'title' => 'Tự ý sửa chữa sản phẩm',
        'description' => 'Sản phẩm đã bị tự ý tháo lắp hoặc sửa chữa làm ảnh hưởng đến tình trạng thiết bị và việc xác định nguyên nhân lỗi.'
    ]
];

$guaranteeSteps = [
    [
        'icon' => 'fa-clipboard-list',
        'title' => 'Chuẩn bị thông tin',
        'description' => 'Kiểm tra thời hạn bảo hành, chuẩn bị hóa đơn hoặc mã đơn hàng, mô tả tình trạng lỗi đang gặp phải.'
    ],
    [
        'icon' => 'fa-box-open',
        'title' => 'Tiếp nhận sản phẩm',
        'description' => 'Liên hệ TiniTech để được hướng dẫn, sau đó mang sản phẩm đến cửa hàng cùng thông tin mua hàng.'
    ],
    [
        'icon' => 'fa-search',
        'title' => 'Kiểm tra và xác định lỗi',
        'description' => 'Nhân viên kiểm tra tình trạng thiết bị, đối chiếu thời hạn bảo hành và xác định nguyên nhân hư hỏng.'
    ],
    [
        'icon' => 'fa-tools',
        'title' => 'Xử lý bảo hành',
        'description' => 'Tiến hành sửa chữa hoặc đổi mới nếu sản phẩm đáp ứng điều kiện bảo hành và phù hợp với kết quả kiểm tra.'
    ]
];

$guaranteeChecklist = [
    'Sản phẩm cần được kiểm tra bảo hành.',
    'Hóa đơn mua hàng hoặc mã đơn hàng tại TiniTech.',
    'Thông tin tên và số điện thoại để liên hệ.',
    'Mô tả chi tiết lỗi, thời điểm và tình huống phát sinh lỗi.',
    'Sao lưu dữ liệu cá nhân nếu thiết bị còn truy cập được.'
];

$guaranteeFaq = [
    [
        'question' => 'Sản phẩm được bảo hành trong bao lâu?',
        'answer' => 'Thời gian bảo hành theo chính sách hiện có của TiniTech từ 12 đến 36 tháng, tùy từng sản phẩm. Bạn cần kiểm tra thông tin của thiết bị đã mua hoặc liên hệ cửa hàng để xác định thời hạn cụ thể.'
    ],
    [
        'question' => 'Không còn hóa đơn giấy thì có được bảo hành không?',
        'answer' => 'Bạn có thể cung cấp mã đơn hàng hoặc thông tin đơn hàng trên website để TiniTech kiểm tra và đối chiếu. Sản phẩm vẫn cần đáp ứng những điều kiện bảo hành còn lại.'
    ],
    [
        'question' => 'Sản phẩm bị rơi hoặc vào nước có được bảo hành không?',
        'answer' => 'Theo chính sách hiện có, sản phẩm bị rơi vỡ hoặc vào nước thuộc trường hợp không được bảo hành. Bạn có thể liên hệ để được hướng dẫn kiểm tra tình trạng thiết bị.'
    ],
    [
        'question' => 'Sản phẩm gặp lỗi thì phải sửa chữa hay đổi mới?',
        'answer' => 'Phương án xử lý được xác định sau khi kiểm tra lỗi và điều kiện bảo hành. TiniTech thực hiện sửa chữa hoặc đổi mới theo kết quả kiểm tra và chính sách áp dụng cho sản phẩm.'
    ],
    [
        'question' => 'Mất bao lâu để hoàn tất quá trình bảo hành?',
        'answer' => 'Thời gian xử lý phụ thuộc vào tình trạng lỗi và phương án xử lý của từng sản phẩm. Bạn nên liên hệ TiniTech để được thông báo thời gian dự kiến sau khi thiết bị được kiểm tra.'
    ],
    [
        'question' => 'Tôi có thể kiểm tra thông tin đơn hàng ở đâu?',
        'answer' => 'Bạn hãy đăng nhập tài khoản trên website TiniTech, truy cập mục Đơn hàng của tôi để tìm mã đơn, thông tin sản phẩm và lịch sử mua hàng.'
    ]
];
?>

<style>
/* CSS riêng của guarantee.php: không làm thay đổi các trang khác. */
.guarantee-page {
    --warranty-blue: #1764ed;
    --warranty-text: #1b263a;
    --warranty-muted: #5a6980;
    --warranty-border: #e0e7f0;
    color: var(--warranty-text);
}

.guarantee-page p {
    line-height: 1.75;
}

.guarantee-page .warranty-section {
    padding-top: 54px;
}

.guarantee-page .warranty-last {
    padding-bottom: 56px;
}

.guarantee-page .warranty-title {
    color: var(--warranty-text);
    font-size: clamp(24px, 2.7vw, 34px);
    font-weight: 750;
    line-height: 1.25;
    letter-spacing: -.035em;
    margin: 0 0 12px;
}

.guarantee-page .warranty-description {
    color: var(--warranty-muted);
    max-width: 800px;
    margin: 0 0 23px;
    font-size: 16px;
}

.guarantee-page .warranty-hero {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    margin-top: 26px;
    border-radius: 28px;
    background:
        radial-gradient(ellipse at 87% 48%, #244d89, transparent 58%),
        linear-gradient(125deg, #0b1220, #14253f);
    color: #fff;
    box-shadow: 0 16px 48px #14294c22;
}

.guarantee-page .warranty-hero-content {
    min-height: 370px;
    padding: clamp(28px, 5vw, 63px);
}

.guarantee-page .warranty-hero h1 {
    font-weight: 800;
    color: #fff;
    font-size: clamp(34px, 4.2vw, 58px);
    letter-spacing: -.045em;
    line-height: 1.12;
    margin: 0 0 19px;
}

.guarantee-page .warranty-hero h1 span {
    color: #76adff;
}

.guarantee-page .warranty-hero p {
    max-width: 600px;
    color: #d6e0ef;
    font-size: 17px;
    margin-bottom: 25px;
}

.guarantee-page .warranty-hero .btn-outline-light {
    color: #fff;
    border-color: #8ca2bf;
}

.guarantee-page .warranty-hero .btn-outline-light:hover {
    color: #111a2a;
    background-color: #fff;
}

.guarantee-page .warranty-period-wrap {
    display: grid;
    place-items: center;
    position: relative;
    min-height: 250px;
}

.guarantee-page .warranty-period-wrap::before {
    content: "";
    position: absolute;
    width: 245px;
    height: 245px;
    border: 1px solid #7caeff45;
    border-radius: 50%;
    box-shadow: 0 0 48px #226cff30, inset 0 0 48px #226cff17;
}

.guarantee-page .warranty-period {
    position: relative;
    display: flex;
    align-items: center;
    flex-direction: column;
    justify-content: center;
    width: 218px;
    height: 218px;
    border-radius: 50%;
    border: 1px solid #a7c5ff50;
    background: #142947b5;
    box-shadow: 0 15px 40px #0b142744;
    text-align: center;
    color: #fff;
}

.guarantee-page .warranty-period i {
    color: #8ab8ff;
    font-size: 35px;
    margin-bottom: 10px;
}

.guarantee-page .warranty-period strong {
    font-weight: 800;
    font-size: 47px;
    letter-spacing: -.07em;
    line-height: 1.15;
}

.guarantee-page .warranty-period span {
    font-size: 16px;
    color: #bfd7fb;
}

.guarantee-page .warranty-period small {
    color: #c5d4e9;
    font-size: 11px;
    margin-top: 5px;
}

.guarantee-page .warranty-quicklinks {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    margin-top: 19px;
    background: #fff;
    border: 1px solid var(--warranty-border);
    border-radius: 19px;
    overflow: hidden;
    box-shadow: 0 5px 18px #14294c0a;
}

.guarantee-page .warranty-quicklink {
    padding: 18px 14px;
    display: flex;
    gap: 12px;
    justify-content: center;
    align-items: center;
    text-decoration: none;
    color: var(--warranty-text);
    border-right: 1px solid var(--warranty-border);
    font-size: 14px;
    font-weight: 650;
}

.guarantee-page .warranty-quicklink:last-child {
    border-right: 0;
}

.guarantee-page .warranty-quicklink i {
    color: var(--warranty-blue);
    font-size: 18px;
}

.guarantee-page .warranty-quicklink:hover {
    background: #eef4ff;
    color: var(--warranty-blue);
}

.guarantee-page .warranty-policy-card {
    padding: 27px;
    height: 100%;
    background: #fff;
    border: 1px solid var(--warranty-border);
    border-radius: 21px;
    box-shadow: 0 5px 20px #1a2d5308;
}

.guarantee-page .warranty-policy-card h2 {
    color: var(--warranty-text);
    font-size: 22px;
    font-weight: 750;
    margin-bottom: 24px;
}

.guarantee-page .warranty-policy-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 21px;
}

.guarantee-page .warranty-policy-heading h2 {
    margin-bottom: 0;
}

.guarantee-page .warranty-policy-heading-icon {
    display: grid;
    place-items: center;
    width: 47px;
    height: 47px;
    border-radius: 14px;
    font-size: 23px;
    flex: 0 0 47px;
}

.guarantee-page .warranty-allowed {
    border-top: 4px solid #168555;
}

.guarantee-page .warranty-allowed .warranty-policy-heading-icon {
    color: #168555;
    background: #e6f7ed;
}

.guarantee-page .warranty-excluded {
    border-top: 4px solid #d34448;
}

.guarantee-page .warranty-excluded .warranty-policy-heading-icon {
    color: #c9343c;
    background: #ffeded;
}

.guarantee-page .warranty-policy-list {
    padding: 0;
    margin: 0;
    list-style: none;
}

.guarantee-page .warranty-policy-list li {
    display: flex;
    gap: 13px;
    align-items: flex-start;
    border-top: 1px solid #e9edf4;
    padding: 17px 0;
}

.guarantee-page .warranty-policy-list li:first-child {
    border-top: none;
}

.guarantee-page .warranty-policy-list li:last-child {
    padding-bottom: 0;
}

.guarantee-page .warranty-policy-list li > i {
    padding-top: 5px;
    color: #168555;
    font-size: 17px;
    flex-shrink: 0;
}

.guarantee-page .warranty-excluded .warranty-policy-list li > i {
    color: #c9343c;
}

.guarantee-page .warranty-policy-list h3 {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 5px;
}

.guarantee-page .warranty-policy-list p {
    color: var(--warranty-muted);
    font-size: 15px;
    margin: 0;
}

.guarantee-page .warranty-notice {
    display: flex;
    gap: 12px;
    border: 1px solid #d7e5ff;
    border-radius: 15px;
    background: #edf4ff;
    padding: 19px;
    color: #334b70;
    margin-top: 21px;
}

.guarantee-page .warranty-notice i {
    color: var(--warranty-blue);
    margin-top: 5px;
    flex-shrink: 0;
}

.guarantee-page .warranty-notice p {
    margin: 0;
    font-size: 15px;
}

.guarantee-page .warranty-step {
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
    background-color: #fff;
    border: 1px solid var(--warranty-border);
    border-radius: 20px;
    padding: 23px;
}

.guarantee-page .warranty-step-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 19px;
}

.guarantee-page .warranty-step-number {
    display: grid;
    place-items: center;
    color: #fff;
    background: var(--warranty-blue);
    width: 42px;
    height: 42px;
    border-radius: 13px;
    font-size: 20px;
    font-weight: 750;
}

.guarantee-page .warranty-step-top > i {
    color: #83a9e8;
    font-size: 27px;
}

.guarantee-page .warranty-step h3 {
    font-size: 18px;
    font-weight: 700;
    line-height: 1.35;
    margin-bottom: 9px;
}

.guarantee-page .warranty-step p {
    font-size: 15px;
    color: var(--warranty-muted);
    margin: 0;
}

.guarantee-page .warranty-checklist-card {
    height: 100%;
    background: #fff;
    border: 1px solid var(--warranty-border);
    border-radius: 20px;
    padding: 27px;
}

.guarantee-page .warranty-checklist {
    padding: 0;
    margin: 0;
    list-style: none;
}

.guarantee-page .warranty-checklist li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 13px;
    font-size: 15px;
    line-height: 1.65;
}

.guarantee-page .warranty-checklist li:last-child {
    margin-bottom: 0;
}

.guarantee-page .warranty-checklist i {
    color: var(--warranty-blue);
    margin-top: 5px;
}

.guarantee-page .warranty-check-order {
    height: 100%;
    background: linear-gradient(135deg, #f0f5ff, #fff);
    border: 1px solid #d9e6ff;
    padding: 27px;
    border-radius: 20px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
}

.guarantee-page .warranty-check-order > i {
    color: var(--warranty-blue);
    font-size: 30px;
    margin-bottom: 16px;
}

.guarantee-page .warranty-check-order h3 {
    font-size: 21px;
    margin-bottom: 11px;
}

.guarantee-page .warranty-check-order p {
    color: var(--warranty-muted);
    font-size: 15px;
    margin-bottom: 17px;
}

.guarantee-page .warranty-faq {
    display: grid;
    gap: 11px;
}

.guarantee-page .warranty-faq details {
    border: 1px solid var(--warranty-border);
    border-radius: 15px;
    background: #fff;
    overflow: hidden;
}

.guarantee-page .warranty-faq summary {
    padding: 18px 21px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    cursor: pointer;
    color: var(--warranty-text);
    font-size: 16px;
    font-weight: 650;
    list-style: none;
}

.guarantee-page .warranty-faq summary::-webkit-details-marker {
    display: none;
}

.guarantee-page .warranty-faq summary i {
    color: var(--warranty-blue);
    font-size: 15px;
    flex-shrink: 0;
    transition: transform .2s;
}

.guarantee-page .warranty-faq details[open] {
    border-color: #adc9fa;
}

.guarantee-page .warranty-faq details[open] summary {
    background: #f1f6ff;
    color: #1859bb;
}

.guarantee-page .warranty-faq details[open] summary i {
    transform: rotate(180deg);
}

.guarantee-page .warranty-faq p {
    padding: 17px 21px 20px;
    color: var(--warranty-muted);
    margin: 0;
    font-size: 15px;
}

.guarantee-page .warranty-contact {
    border-radius: 24px;
    background: linear-gradient(130deg, #101827, #1c3763);
    color: #fff;
    padding: clamp(25px, 4vw, 44px);
}

.guarantee-page .warranty-contact h2 {
    color: #fff;
    font-size: clamp(24px, 3vw, 34px);
    line-height: 1.25;
    margin-bottom: 12px;
}

.guarantee-page .warranty-contact p {
    color: #cbd8eb;
    margin-bottom: 20px;
}

.guarantee-page .warranty-contact-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.guarantee-page .warranty-contact-list li {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
    color: #e9f0fb;
    overflow-wrap: anywhere;
}

.guarantee-page .warranty-contact-list li:last-child {
    margin-bottom: 0;
}

.guarantee-page .warranty-contact-list i {
    color: #8cb6ff;
    width: 21px;
    flex: 0 0 21px;
    text-align: center;
}

.guarantee-page .warranty-contact-list a {
    color: #fff;
}

.guarantee-page .warranty-contact-list a:hover {
    color: #a9caff;
}

.guarantee-page [id] {
    scroll-margin-top: 100px;
}

@media (max-width: 991px) {
    .guarantee-page .warranty-section {
        padding-top: 40px;
    }

    .guarantee-page .warranty-hero-content {
        min-height: 0;
    }

    .guarantee-page .warranty-period-wrap {
        min-height: 235px;
    }

    .guarantee-page .warranty-period {
        width: 185px;
        height: 185px;
    }

    .guarantee-page .warranty-period-wrap::before {
        width: 210px;
        height: 210px;
    }
}

@media (max-width: 575px) {
    .guarantee-page .warranty-hero {
        margin-top: 14px;
        border-radius: 21px;
    }

    .guarantee-page .warranty-hero-content {
        padding: 24px 20px;
    }

    .guarantee-page .warranty-hero h1 {
        font-size: 31px;
    }

    .guarantee-page .warranty-hero p {
        font-size: 15px;
    }

    .guarantee-page .warranty-period-wrap {
        min-height: 200px;
    }

    .guarantee-page .warranty-period {
        width: 168px;
        height: 168px;
    }

    .guarantee-page .warranty-period-wrap::before {
        width: 188px;
        height: 188px;
    }

    .guarantee-page .warranty-period i {
        font-size: 27px;
        margin-bottom: 6px;
    }

    .guarantee-page .warranty-period strong {
        font-size: 37px;
    }

    .guarantee-page .warranty-quicklink {
        flex-direction: column;
        text-align: center;
        gap: 7px;
        font-size: 12px;
        padding: 14px 6px;
    }

    .guarantee-page .warranty-section {
        padding-top: 32px;
    }

    .guarantee-page .warranty-policy-card,
    .guarantee-page .warranty-step,
    .guarantee-page .warranty-checklist-card,
    .guarantee-page .warranty-check-order {
        padding: 19px;
    }
}
</style>

<div class="guarantee-page">
    <!-- Banner và thời hạn bảo hành -->
    <section class="container">
        <div class="warranty-hero">
            <div class="warranty-hero-content row g-4 align-items-center">
                <div class="col-lg-8">
                    <h1>
                        Chính sách bảo hành<br>
                        <span>An tâm sử dụng công nghệ.</span>
                    </h1>

                    <p>
                        TiniTech hướng đến dịch vụ bảo hành minh bạch,
                        thuận tiện và phù hợp với từng sản phẩm. Tìm hiểu
                        điều kiện áp dụng, quy trình tiếp nhận và cách
                        chuẩn bị thông tin trước khi yêu cầu bảo hành.
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="#warranty-conditions" class="btn btn-success">
                            Xem điều kiện bảo hành
                            <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        <a href="tel:0902169760" class="btn btn-outline-light">
                            <i class="fas fa-phone me-2"></i>
                            Liên hệ hỗ trợ
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 warranty-period-wrap">
                    <div class="warranty-period">
                        <i class="fas fa-shield-alt"></i>
                        <strong>12–36</strong>
                        <span>Tháng bảo hành</span>
                        <small>Tùy từng sản phẩm</small>
                    </div>
                </div>
            </div>
        </div>

        <nav class="warranty-quicklinks" aria-label="Nội dung bảo hành">
            <a class="warranty-quicklink" href="#warranty-conditions">
                <i class="fas fa-check-circle"></i>
                Điều kiện bảo hành
            </a>
            <a class="warranty-quicklink" href="#warranty-process">
                <i class="fas fa-clipboard-list"></i>
                Quy trình tiếp nhận
            </a>
            <a class="warranty-quicklink" href="#warranty-faq">
                <i class="fas fa-question-circle"></i>
                Câu hỏi thường gặp
            </a>
        </nav>
    </section>

    <!-- Thời hạn, điều kiện và trường hợp loại trừ -->
    <section class="container warranty-section" id="warranty-conditions">
        <h2 class="warranty-title">
            Điều kiện và phạm vi bảo hành
        </h2>

        <p class="warranty-description">
            Theo chính sách hiện có, thời hạn bảo hành dao động từ
            12 đến 36 tháng. Thời gian cụ thể và tình trạng bảo hành
            được đối chiếu theo sản phẩm và thông tin đơn hàng.
        </p>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="warranty-policy-card warranty-allowed">
                    <div class="warranty-policy-heading">
                        <span class="warranty-policy-heading-icon">
                            <i class="fas fa-check"></i>
                        </span>
                        <h2>Trường hợp được bảo hành</h2>
                    </div>

                    <ul class="warranty-policy-list">
                        <?php foreach ($guaranteeConditions as $condition): ?>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <div>
                                    <h3><?= h($condition['title']) ?></h3>
                                    <p><?= h($condition['description']) ?></p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="warranty-policy-card warranty-excluded">
                    <div class="warranty-policy-heading">
                        <span class="warranty-policy-heading-icon">
                            <i class="fas fa-times"></i>
                        </span>
                        <h2>Trường hợp không được bảo hành</h2>
                    </div>

                    <ul class="warranty-policy-list">
                        <?php foreach ($guaranteeExclusions as $exclusion): ?>
                            <li>
                                <i class="fas fa-times-circle"></i>
                                <div>
                                    <h3><?= h($exclusion['title']) ?></h3>
                                    <p><?= h($exclusion['description']) ?></p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="warranty-notice">
            <i class="fas fa-info-circle"></i>
            <p>
                Nếu chưa xác định được nguyên nhân lỗi, khách hàng nên
                liên hệ TiniTech trước khi tự tháo lắp hoặc sửa chữa.
                Kết quả kiểm tra thiết bị sẽ là cơ sở để xác định
                phương án xử lý bảo hành phù hợp.
            </p>
        </div>
    </section>

    <!-- Quy trình -->
    <section class="container warranty-section" id="warranty-process">
        <h2 class="warranty-title">Quy trình tiếp nhận và xử lý bảo hành</h2>

        <div class="row g-3 mt-1">
            <?php foreach ($guaranteeSteps as $index => $step): ?>
                <div class="col-md-6 col-xl-3">
                    <div class="warranty-step">
                        <div class="warranty-step-top">
                            <span class="warranty-step-number">
                                <?= $index + 1 ?>
                            </span>
                            <i class="fas <?= h($step['icon']) ?>"></i>
                        </div>
                        <h3><?= h($step['title']) ?></h3>
                        <p><?= h($step['description']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Chuẩn bị trước khi bảo hành -->
    <section class="container warranty-section">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="warranty-checklist-card">
                    <h2 class="warranty-title">
                        Cần chuẩn bị những gì?
                    </h2>

                    <p class="warranty-description">
                        Chuẩn bị đầy đủ thông tin để việc tiếp nhận
                        và xác định tình trạng bảo hành thuận tiện hơn.
                    </p>

                    <ul class="warranty-checklist">
                        <?php foreach ($guaranteeChecklist as $item): ?>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span><?= h($item) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="warranty-check-order">
                    <i class="fas fa-file-alt"></i>
                    <h3>Tìm thông tin đơn hàng</h3>
                    <p>
                        Nếu bạn mua hàng qua website TiniTech, hãy đăng nhập
                        và mở lịch sử đơn hàng để xem mã đơn, sản phẩm đã mua
                        và thông tin liên quan trước khi yêu cầu bảo hành.
                    </p>
                    <a href="my-orders.php" class="btn btn-success">
                        Đơn hàng của tôi
                        <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Câu hỏi thường gặp, dùng HTML details để mở đóng không cần JS -->
    <section class="container warranty-section" id="warranty-faq">
        <h2 class="warranty-title">Câu hỏi thường gặp</h2>
        <p class="warranty-description">
            Giải đáp các thắc mắc phổ biến về việc bảo hành sản phẩm
            tại TiniTech.
        </p>

        <div class="warranty-faq">
            <?php foreach ($guaranteeFaq as $faq): ?>
                <details>
                    <summary>
                        <span><?= h($faq['question']) ?></span>
                        <i class="fas fa-chevron-down" aria-hidden="true"></i>
                    </summary>
                    <p><?= h($faq['answer']) ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Liên hệ bảo hành -->
    <section class="container warranty-section warranty-last">
        <div class="warranty-contact">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <h2>Cần hỗ trợ bảo hành?</h2>
                    <p>
                        Vui lòng liên hệ TiniTech để được hướng dẫn kiểm tra
                        thông tin bảo hành và cách gửi hoặc mang sản phẩm
                        đến cửa hàng.
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="tel:0902169760" class="btn btn-success">
                            <i class="fas fa-phone me-2"></i>
                            Gọi hỗ trợ
                        </a>
                        <a href="contact.php" class="btn btn-outline-light">
                            Trang liên hệ
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <ul class="warranty-contact-list">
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
