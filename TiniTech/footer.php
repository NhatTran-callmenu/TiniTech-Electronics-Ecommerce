</main>
<!-- Mã nguồn giao diện được phát triển từ TemplateMo 559 Zay Shop (https://templatemo.com/tm-559-zay-shop). -->
<footer class="bg-dark" id="tempaltemo_footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 pt-5">
                <h2 class="h2 text-success border-bottom pb-3 border-light logo">TiniTech.</h2>
                <ul class="list-unstyled text-light footer-link-list">
                    <li>
                        <i class="fas fa-map-marker-alt fa-fw"></i>
                        TP. Hồ Chí Minh
                    </li>
                    <li>
                        <i class="fa fa-phone fa-fw"></i>
                        <a href="tel:0902169760">0902 169 760</a>
                    </li>
                    <li>
                        <i class="fa fa-envelope fa-fw"></i>
                        <a href="mailto:tinitech@gmail.com">tinitech@gmail.com</a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6 pt-5">
                <h2 class="h2 text-light border-bottom pb-3 border-light">Sản phẩm</h2>
                <ul class="list-unstyled text-light footer-link-list">
                    <?php foreach (category_list() as $cat): ?>
                    <li>
                        <a href="<?= h(shop_link(['category'=>$cat['category']])) ?>"><?= h($cat['category']) ?></a>
                    </li>
                    <?php endforeach; ?>
                    <li>
                        <a href="shop.php">Tất cả sản phẩm</a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6 pt-5">
                <h2 class="h2 text-light border-bottom pb-3 border-light">Hỗ trợ khách hàng</h2>
                <ul class="list-unstyled text-light footer-link-list">
                    <li>
                        <a href="introduction.php">Về TiniTech</a>
                    </li>
                    <li>
                        <a href="guarantee.php">Chính sách bảo hành</a>
                    </li>
                    <li>
                        <a href="service-build-pc.php">Tư vấn lắp ráp PC</a>
                    </li>
                    <li>
                        <a href="my-orders.php">Theo dõi đơn hàng</a>
                    </li>
                    <li>
                        <a href="contact.php">Liên hệ</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="w-100 bg-black py-3 mt-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-light">© <?= date('Y') ?> TiniTech</small>
        </div>
    </div>
</footer>
<script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
