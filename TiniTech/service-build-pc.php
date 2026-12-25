<?php
$pageTitle='Dịch vụ lắp ráp PC';
include 'header.php';
?>
<div class="container mt-5 mb-5">
    <div class="row gy-5">
        <div class="col-lg-6">
            <h1 class="display-4 fw-bold text-success mb-4">
                DỊCH VỤ BUILD PC
                <br>
                CHUYÊN NGHIỆP
            </h1>
            <p class="text-muted mb-4">Chúng tôi giúp bạn tối ưu từng đồng chi phí để có cấu hình mạnh nhất trong tầm
                giá. Từ Workstation làm phim đến PC Gaming RGB rực rỡ.</p>
            <div class="list-service mb-5">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success text-white p-2 rounded-circle me-3">
                        <i class="fas fa-check"></i>
                    </div>
                    <span class="fw-bold">Tư vấn linh kiện theo ngân sách (MIỄN PHÍ)</span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success text-white p-2 rounded-circle me-3">
                        <i class="fas fa-check"></i>
                    </div>
                    <span class="fw-bold">Lắp đặt, cài đặt Windows, driver (MIỄN PHÍ)</span>
                </div>
                <div class="d-flex align-items-center">
                    <div class="bg-success text-white p-2 rounded-circle me-3">
                        <i class="fas fa-check"></i>
                    </div>
                    <span class="fw-bold">Hỗ trợ xử lý lỗi tận nhà trong 30 ngày đầu</span>
                </div>
            </div>
            <a href="tel:0902169760" class="btn btn-success btn-lg rounded-pill px-5 shadow-lg">
                <i
                    class="fas fa-phone me-2"></i>
                GỌI TƯ VẤN
            </a>
        </div>
        <div class="col-lg-6">
            <?php
            $pc=one("SELECT image,name FROM products WHERE is_active=1 AND category=? ORDER BY quantity DESC LIMIT 1","s","PC");
            render_photo($pc["image"]??"", $pc["name"]??"PC", "img-fluid rounded bg-white p-3");
            ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
