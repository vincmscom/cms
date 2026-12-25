<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_MOD_CONTACT')) {
    exit('Stop!!!');
}

function contact_main_theme(array $user, array $topics, int $selected, array $branches, string $action, string $checkss): string
{
    global $nv_Lang, $module_config, $module_name, $global_config;

    $config = $module_config[$module_name];
    $hotline = [];
    foreach (contact_lines($config['hotline']) as $line) {
        $hotline[] = ['text' => $line, 'tel' => preg_replace('/[^0-9+]/', '', $line)];
    }

    $socials = [];
    foreach (['facebook' => 'fa-facebook-f', 'linkedin' => 'fa-linkedin-in', 'youtube' => 'fa-youtube', 'zalo' => ''] as $key => $icon) {
        if (!empty($config[$key])) {
            $socials[] = ['name' => ucfirst($key), 'url' => $config[$key], 'icon' => $icon];
        }
    }

    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->setTemplateDir(get_module_tpl_dir('main.tpl'));
    $tpl->assign('LANG', $nv_Lang);
    $tpl->assign('CONFIG', $config);
    $tpl->assign('GCONFIG', $global_config);
    $tpl->assign('HOTLINE', $hotline);
    $tpl->assign('EMAILS', contact_lines($config['emails']));
    $tpl->assign('OFFICE', contact_lines($config['office']));
    $tpl->assign('WORKTIME', contact_lines($config['worktime']));
    $tpl->assign('USER', $user);
    $tpl->assign('TOPICS', $topics);
    $tpl->assign('SELECTED', $selected);
    $tpl->assign('BRANCHES', array_values($branches));
    $tpl->assign('MAPS', array_values(array_filter($branches, static fn ($b) => !empty($b['map_url']))));
    $tpl->assign('SOCIALS', $socials);
    $tpl->assign('ACTION', $action);
    $tpl->assign('CHECKSS', $checkss);
    $tpl->assign('CAPTCHA_ATTRS', nv_captcha_form_attrs('fcode'));

    return $tpl->fetch('main.tpl');
}
