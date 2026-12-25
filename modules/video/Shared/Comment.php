<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

declare(strict_types=1);

namespace NukeViet\Module\video\Shared;

use NukeViet\Comment\ICommentable;

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Xác định quyền bình luận video
 */
class Comment implements ICommentable
{
    /**
     * {@inheritDoc}
     * @see \NukeViet\Comment\ICommentable::getAllowed()
     */
    public static function getAllowed(string $moduleName, string $area, string $id): ?string
    {
        global $db, $site_mods;

        if (!isset($site_mods[$moduleName]) or !preg_match('/^[1-9][0-9]*$/', $id)) {
            return null;
        }
        $modInfo = $site_mods[$moduleName];
        $funcAlias = $modInfo['alias']['detail'] ?? '';
        if (!isset($modInfo['funcs'][$funcAlias]) or $area !== (string) $modInfo['funcs'][$funcAlias]['func_id']) {
            return null;
        }

        $row = $db->query('SELECT catid, status, publtime, allowed_comm FROM ' . NV_PREFIXLANG . '_' . $modInfo['module_data'] . '_rows WHERE id = ' . (int) $id)->fetch();
        if (empty($row)) {
            return null;
        }
        $cats = Videos::getCats($moduleName);
        if (empty($cats[$row['catid']]['allowed'])) {
            return null;
        }
        if ((empty($row['status']) or $row['publtime'] > NV_CURRENTTIME) and empty($modInfo['is_modadmin'])) {
            return null;
        }

        return (string) $row['allowed_comm'];
    }
}
