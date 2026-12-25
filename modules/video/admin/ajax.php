<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

nv_video_check_csrf();
$action = $nv_Request->get_title('action', 'post', '');

// Tạo liên kết tĩnh
if ($action == 'alias') {
    $type = $nv_Request->get_title('type', 'post', 'rows');
    !in_array($type, ['rows', 'cat', 'block_cat'], true) && $type = 'rows';
    nv_jsonOutput([
        'status' => 'success',
        'alias' => nv_video_alias($nv_Request->get_title('title', 'post', ''), $type, $nv_Request->get_absint('id', 'post', 0))
    ]);
}

// Nhận diện liên kết và lấy tiêu đề
if ($action == 'fetchinfo') {
    $info = nv_video_resolve($nv_Request->get_string('url', 'post', '', false, false));
    if (empty($info)) {
        nv_video_error($nv_Lang->getModule('error_url'));
    }
    if (!empty($info['unresolved'])) {
        nv_video_error($nv_Lang->getModule('error_url_short'));
    }
    [$title] = nv_video_oembed($info);
    nv_jsonOutput([
        'status' => 'success',
        'source' => $info['source'],
        'url' => $info['url'],
        'ratio' => $info['ratio'],
        'title' => $title,
        'mess' => $nv_Lang->getModule('detected', NukeViet\Module\video\Shared\Videos::SOURCES[$info['source']], $info['id'])
            . ' ' . $nv_Lang->getModule($info['source'] == 'facebook' ? 'detected_facebook' : ($title === '' ? 'detected_notitle' : 'detected_image'))
    ]);
}

nv_video_error('Wrong action');
