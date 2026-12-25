<?php
require_once 'config.php';
protectAdmin();
redirect('admin-posts.php?edit='.(int)($_GET['id']??0));
