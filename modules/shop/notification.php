<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_IS_FILE_SITEINFO')) {
    exit('Stop!!!');
}

// Thông báo quản trị: đơn mới, đã thanh toán, khách hủy
$data['title'] = $nv_Lang->getModule('notify_' . $data['type'], $data['content']['code'] ?? '', $data['content']['name'] ?? '', isset($data['content']['amount']) ? nv_number_format($data['content']['amount']) : '');
$data['link'] = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $data['module'] . '&amp;' . NV_OP_VARIABLE . '=order&amp;id=' . $data['obid'];
