<?php

/**
 * NukeViet Content Management System
 * @version 5.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2026 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

if (!defined('NV_IS_FILE_WEBTOOLS')) {
    exit('Stop!!!');
}

$page_title = $nv_Lang->getModule('checkupdate');

$tpl = new \NukeViet\Template\NVSmarty();
$tpl->setTemplateDir(get_module_tpl_dir('checkupdate.tpl'));
$tpl->assign('LANG', $nv_Lang);
$tpl->assign('MODULE_NAME', $module_name);
$tpl->assign('OP', $op);
$tpl->assign('GCONFIG', $global_config);

// Check update qua ajax
if ($nv_Request->isset_request('i', 'get')) {
    $i = $nv_Request->get_string('i', 'get');

    if ($i == 'sysUpd' or $i == 'sysUpdRef') {
        // Check phiên bản VinCMS
        require_once NV_ROOTDIR . '/includes/core/vincms_update.php';
        $release = vincms_release_info();
        $title = $nv_Lang->getModule('checkSystem');
        if ($release === false) {
            $html = nv_theme_alert($title, $nv_Lang->getModule('vup_err_check'), 'danger');
        } elseif (empty($release)) {
            $html = nv_theme_alert($title, $nv_Lang->getModule('vup_latest', VINCMS_VERSION), 'success');
        } else {
            $message = $nv_Lang->getModule('vup_new', $release['version'], VINCMS_VERSION) . '<div class="my-2 text-start">' . nl2br(nv_htmlspecialchars((string) ($release['notes'] ?? ''))) . '</div>';
            if (is_file(NV_ROOTDIR . '/data/config/wbconnect.php')) {
                $message .= $nv_Lang->getModule('vup_managed');
            } elseif (!defined('NV_IS_GODADMIN')) {
                $message .= $nv_Lang->getModule('vup_godonly');
            } elseif (vincms_update_key() === '') {
                $message .= $nv_Lang->getModule('vup_err_nokey');
            } else {
                $message .= '<form method="post" action="' . NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=vinupdate" onsubmit="this.querySelector(\'button\').disabled=true">'
                    . '<input type="hidden" name="checkss" value="' . csrf_create($admin_info['admin_id'] . '_' . $module_name . '_vinupdate') . '">'
                    . '<div class="small mb-2">' . $nv_Lang->getModule('vup_backup_note') . '</div>'
                    . '<input type="hidden" name="confirm" value="1"><button type="submit" class="btn btn-primary">' . $nv_Lang->getModule('vup_install') . '</button></form>';
            }
            $html = nv_theme_alert($title, $message, 'warning');
        }
        // Cho quản trị tối cao biết và tắt được việc báo về vincms.com
        if (defined('NV_IS_GODADMIN') and !is_file(NV_ROOTDIR . '/data/config/wbconnect.php')) {
            require_once NV_ROOTDIR . '/includes/core/vincms_report.php';
            $off = !empty(vincms_report_state()['off']);
            $html .= '<form method="post" class="card card-body mb-3" action="' . NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=vinupdate">'
                . '<input type="hidden" name="checkss" value="' . csrf_create($admin_info['admin_id'] . '_' . $module_name . '_vinupdate') . '">'
                . '<div class="mb-2">' . $nv_Lang->getModule($off ? 'vrp_off' : 'vrp_on') . '</div>'
                . '<div><button type="submit" name="report" value="' . ($off ? 1 : 0) . '" class="btn btn-sm btn-secondary">' . $nv_Lang->getModule($off ? 'vrp_enable' : 'vrp_disable') . '</button></div></form>';
        }
        nv_htmlOutput($html);
    }

    // Check phiên bản các ứng dụng
    if ($i == 'extUpd' or $i == 'extUpdRef') {
        $exts = ($i == 'extUpd') ? nv_getExtVersion(28800) : nv_getExtVersion(120);

        $error = '';
        if ($exts === false) {
            $error = $nv_Lang->getModule('error_unknow');
        } elseif (is_string($exts)) {
            $error = $exts;
        }
        if (!empty($error)) {
            $html = nv_theme_alert($nv_Lang->getModule('checkExtensions'), $error, 'danger');
            nv_htmlOutput($html);
        }

        clearstatcache();
        $extUpdDate = filemtime(NV_ROOTDIR . '/' . NV_CACHEDIR . '/extensions.version.' . NV_LANG_INTERFACE . '.xml');
        $exts = $exts->xpath('extension');
        $static_exts = (isset($global_config['static_exts']) and is_array($global_config['static_exts'])) ? $global_config['static_exts'] : [];

        $tpl->assign('EXTUPDDATE', nv_datetime_format($extUpdDate));

        $array = [];
        foreach ($exts as $extname => $values) {
            $ext_type = (string) $values->type;
            $ext_name = (string) $values->name;

            if (!isset($static_exts[$ext_type]) or !in_array($ext_name, $static_exts[$ext_type], true)) {
                $value = [
                    'id' => (int) $values->id,
                    'type' => $ext_type,
                    'type_text' => $nv_Lang->existsModule('extType_' . $ext_type) ? $nv_Lang->getModule('extType_' . $ext_type) : $ext_type,
                    'name' => $ext_name,
                    'version' => (string) $values->version,
                    'date' => (string) $values->date,
                    'date_show' => !empty($values->date) ? nv_datetime_format(strtotime((string) $values->date)) : '',
                    'new_version' => (string) $values->new_version,
                    'new_date' => (string) $values->new_date,
                    'new_date_show' => !empty($values->new_date) ? nv_datetime_format(strtotime((string) $values->new_date)) : '',
                    'author' => (string) $values->author,
                    'license' => (string) $values->license,
                    'mode' => (string) $values->mode,
                    'message' => (string) $values->message,
                    'link' => (string) $values->link,
                    'support' => (string) $values->support,
                    'updateable' => [],
                    'origin' => ((string) $values->origin) == 'true' ? true : false,
                    'status_level' => 1,
                    'status_note' => '',
                    'note_level' => 0,
                    'up_need' => 0,
                    'up_new_version' => [],
                    'up_link' => '',
                ];

                // Xử lý lấy phiên bản update
                $updateables = $values->xpath('updateable/upds/upd');

                if (!empty($updateables)) {
                    foreach ($updateables as $updateable) {
                        $value['updateable'][] = [
                            'fid' => (string) $updateable->upd_fid,
                            'old' => explode(',', (string) $updateable->upd_old),
                            'new' => (string) $updateable->upd_new,
                        ];
                    }
                }
                unset($updateables, $updateable);

                // Thông tin cập nhật phiên bản
                if (!empty($value['new_version']) and nv_version_compare($value['version'], $value['new_version']) < 0) {
                    $value['status_level'] = 1;
                    $value['status_note'] = $nv_Lang->getModule('extNote4');

                    $updateVersion = [];
                    foreach ($value['updateable'] as $updateable) {
                        if (in_array($value['version'], $updateable['old'], true)) {
                            if (empty($updateVersion) or nv_version_compare($updateVersion['new'], $updateable['new']) < 0) {
                                $updateVersion = $updateable;
                            }
                        }
                    }
                    $value['up_need'] = 1;
                    $value['up_new_version'] = $updateVersion;
                    if (!empty($updateVersion)) {
                        $value['up_link'] = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=extensions&amp;' . NV_OP_VARIABLE . '=update&amp;eid=' . $value['id'] . '&amp;fid=' . $updateVersion['fid'] . '&amp;checkss=' . csrf_create($admin_info['admin_id'] . '_extensions_update' . '_' . $value['id'] . '_' . $updateVersion['fid']);
                    }
                } elseif (!$value['origin']) {
                    $value['status_level'] = 2;
                    $value['status_note'] = $nv_Lang->getModule('extNote1');
                    $value['note_level'] = 2;
                } else {
                    $value['status_level'] = 3;
                    $value['status_note'] = $nv_Lang->getModule('extNote5');
                }

                $array[] = $value;
            }
        }
        $tpl->assign('EXTS', $array);

        $contents = $tpl->fetch('checkupdate-ext.tpl');
        include NV_ROOTDIR . '/includes/header.php';
        echo $contents;
        include NV_ROOTDIR . '/includes/footer.php';
    }

    nv_htmlOutput('');
}

$contents = $tpl->fetch('checkupdate.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
