<?php
header('Location: blog-detail.php?id='.(int)($_GET['id']??0));
exit;
