<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN')) {
    exit('Stop!!!');
}

$submenu['content'] = $nv_Lang->getModule('add_article');
$submenu['cat'] = $nv_Lang->getModule('categories');
$submenu['groups'] = $nv_Lang->getModule('groups');
if (defined('NV_IS_SPADMIN')) {
    $submenu['config'] = $nv_Lang->getModule('config');
}
