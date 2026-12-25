<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_MOD_VIDEO')) {
    exit('Stop!!!');
}

use NukeViet\Module\video\Shared\Videos;

$url = [];
foreach (nv_video_list(Videos::where($global_array_cat, 't1.'), 1000) as $row) {
    $url[] = [
        'link' => $row['link'],
        'publtime' => $row['publtime']
    ];
}

nv_xmlSitemap_generate($url);
exit();
