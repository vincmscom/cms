<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN')) {
    exit('Stop!!!');
}

$submenu['content'] = $nv_Lang->getModule('add_post');
$submenu['cat'] = $nv_Lang->getModule('categories');
$submenu['info'] = $nv_Lang->getModule('site_config');
defined('NV_IS_SPADMIN') && $submenu['notify'] = $nv_Lang->getModule('zalo_title');
