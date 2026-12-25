<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_MOD_RSS')) {
    exit('Stop!!!');
}

$rssarray = [];
foreach (NukeViet\Module\video\Shared\Videos::getCats($mod_name) as $value) {
    if ($value['allowed']) {
        $rssarray[] = [
            'catid' => $value['catid'],
            'parentid' => $value['parentid'],
            'title' => $value['title'],
            'alias' => $value['alias'],
            'link' => NukeViet\Module\video\Shared\Videos::baseUrl($mod_name) . '&amp;' . NV_OP_VARIABLE . '=' . $mod_info['alias']['rss'] . '/' . $value['alias'],
            'url' => $value['link']
        ];
    }
}
