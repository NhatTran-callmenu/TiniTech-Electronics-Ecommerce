<?php
require 'store_helpers.php';
redirect(shop_link(['keyword'=>get_text('keyword'),'category'=>get_text('category')]));
