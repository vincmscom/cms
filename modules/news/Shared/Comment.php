<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

declare(strict_types=1);

namespace NukeViet\Module\news\Shared;

use NukeViet\Comment\ICommentable;

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Xác định quyền bình luận bài viết
 */
class Comment implements ICommentable
{
    /**
     * {@inheritDoc}
     * @see \NukeViet\Comment\ICommentable::getAllowed()
     */
    public static function getAllowed(string $moduleName, string $area, string $id): ?string
    {
        global $db, $site_mods, $module_config;

        // Được gọi từ nhiều nơi nên chỉ dùng $site_mods
        if (!isset($site_mods[$moduleName]) or !preg_match('/^[1-9][0-9]*$/', $id)) {
            return null;
        }
        $modInfo = $site_mods[$moduleName];

        $funcAlias = $modInfo['alias']['detail'] ?? '';
        if (!isset($modInfo['funcs'][$funcAlias]) or $area !== (string) $modInfo['funcs'][$funcAlias]['func_id']) {
            return null;
        }

        $prefix = NV_PREFIXLANG . '_' . $modInfo['module_data'];
        $row = $db->query('SELECT r.status, r.publtime, c.status AS cat_status FROM ' . $prefix . '_rows r INNER JOIN ' . $prefix . '_cat c ON c.catid = r.catid WHERE r.id = ' . (int) $id)->fetch();
        if (empty($row)) {
            return null;
        }
        if (($row['status'] != 1 or $row['publtime'] > NV_CURRENTTIME or $row['cat_status'] != 1) and empty($modInfo['is_modadmin'])) {
            return null;
        }

        return (string) ($module_config[$moduleName]['allowed_comm'] ?? '6');
    }
}
