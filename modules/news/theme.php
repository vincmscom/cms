<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_NEWS')) {
    exit('Stop!!!');
}

function nv_news_tpl($file, array $data)
{
    global $nv_Lang, $module_name;

    global $news_display;

    nv_news_assets();

    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->setTemplateDir(get_module_tpl_dir($file));
    $tpl->assign('LANG', $nv_Lang);
    $tpl->assign('MODULE_NAME', $module_name);
    $tpl->assign('D', $news_display);
    $tpl->assign('ROOT_TPL', get_module_tpl_dir($file));
    foreach ($data as $key => $value) {
        $tpl->assign($key, $value);
    }

    return $tpl->fetch($file);
}
