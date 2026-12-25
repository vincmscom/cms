<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

global $site_mods, $nv_Lang;

$module = $block_config['module'];
if (defined('NV_SYSTEM') and isset($site_mods[$module])) {
    addition_module_assets($module, 'both');
    $nv_Lang->loadModule($site_mods[$module]['module_file'], loadtmp: true);

    [, $dir] = get_block_tpl_dir('block.contact_form.tpl', true, $module);
    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->setTemplateDir($dir);
    $tpl->assign('LANG', $nv_Lang);
    $tpl->assign('CONFIG', $block_config);
    $tpl->assign('CHECKSS', csrf_create($module . '_request_form'));
    $tpl->assign('CAPTCHA_ATTRS', nv_captcha_form_attrs('fcode', nv_module_captcha($module)));
    $content = $tpl->fetch('block.contact_form.tpl');
    $nv_Lang->changeLang();
}
