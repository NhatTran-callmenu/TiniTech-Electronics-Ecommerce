<?php
if (empty($_GET['id']) || (int)$_GET['id']<1) {
    header('Location: admin-products.php');
    exit;
}
require 'product-form.php';
