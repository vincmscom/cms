<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN')) {
    exit('Stop!!!');
}

$submenu['content'] = $nv_Lang->getModule('add_item');
$submenu['cat'] = $nv_Lang->getModule('categories');
$submenu['groups'] = $nv_Lang->getModule('groups');
$submenu['report'] = $nv_Lang->getModule('reports');
if (defined('NV_IS_SPADMIN')) {
    $submenu['config'] = $nv_Lang->getModule('config');
}
