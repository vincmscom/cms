<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


namespace NukeViet\Module\shop\Shared;

use RuntimeException;

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Địa chỉ 2 cấp (tỉnh/thành → phường/xã) dùng chung cho mọi hãng vận chuyển.
 * Khách chọn một lần theo danh sách này; mỗi addon hãng tự đối chiếu tên sang mã riêng của hãng (Area::match).
 * Danh sách nạp ở Quản trị → Vận chuyển: lấy từ API một hãng đang bật, hoặc tải tệp JSON lên.
 */
class Area
{
    public static function createSql(string $table): string
    {
        return 'CREATE TABLE IF NOT EXISTS ' . $table . " (
            id int(11) unsigned NOT NULL AUTO_INCREMENT, parent_id int(11) unsigned NOT NULL DEFAULT '0',
            name varchar(150) NOT NULL, norm varchar(150) NOT NULL DEFAULT '',
            PRIMARY KEY (id), KEY parent_id (parent_id), KEY norm (norm)) ENGINE=InnoDB";
    }

    public static function table(string $module): string
    {
        return Shop::table($module) . '_areas';
    }

    /**
     * Tên để so khớp giữa các nguồn: chữ thường, bỏ dấu, bỏ "Tỉnh", "Thành phố", "Phường", "Xã", "Đặc khu"...
     */
    public static function norm(string $name): string
    {
        $s = mb_strtolower(trim(html_entity_decode($name, ENT_QUOTES, 'UTF-8')), 'UTF-8');
        $s = str_replace('đ', 'd', $s);
        if (class_exists('Normalizer')) {
            $s = preg_replace('/\p{Mn}/u', '', \Normalizer::normalize($s, \Normalizer::FORM_D) ?: $s);
        } else {
            // Máy chủ không có PHP intl: bỏ dấu tiếng Việt bằng bảng
            foreach (['a' => 'àáạảãâầấậẩẫăằắặẳẵ', 'e' => 'èéẹẻẽêềếệểễ', 'i' => 'ìíịỉĩ', 'o' => 'òóọỏõôồốộổỗơờớợởỡ', 'u' => 'ùúụủũưừứựửữ', 'y' => 'ỳýỵỷỹ'] as $to => $chars) {
                $s = preg_replace('/[' . $chars . ']/u', $to, $s);
            }
        }
        $s = preg_replace('/^(tinh|thanh pho|tp\.?|phuong|xa|dac khu|thi tran|p\.|x\.)\s+/u', '', $s);
        $s = preg_replace('/[^a-z0-9]+/', ' ', $s);
        $s = trim($s);
        // Tên viết tắt hay dùng của hai thành phố lớn
        $s = ['hcm' => 'ho chi minh', 'tphcm' => 'ho chi minh', 'tp hcm' => 'ho chi minh', 'sai gon' => 'ho chi minh', 'saigon' => 'ho chi minh', 'hn' => 'ha noi', 'tp hn' => 'ha noi'][$s] ?? $s;

        // Phường số: "Phường 01" và "Phường 1" là một
        return preg_replace('/^0+(\d)/', '$1', $s);
    }

    /**
     * Tìm trong danh sách của một hãng ([[id, name, aliases?], ...]) mục khớp tên
     */
    public static function match(array $list, string $name): array
    {
        $key = self::norm($name);
        if ($key === '') {
            return [];
        }
        foreach ($list as $r) {
            if (self::norm((string) $r['name']) === $key) {
                return $r;
            }
            foreach ((array) ($r['aliases'] ?? []) as $a) {
                if (self::norm((string) $a) === $key) {
                    return $r;
                }
            }
        }

        return [];
    }

    public static function count(string $module): int
    {
        global $db;

        try {
            return (int) $db->query('SELECT COUNT(*) FROM ' . self::table($module) . ' WHERE parent_id = 0')->fetchColumn();
        } catch (\PDOException $e) {
            return 0;
        }
    }

    /** Danh sách tỉnh/thành: [[id, name], ...] */
    public static function provinces(string $module): array
    {
        return self::children($module, 0);
    }

    /** Phường/xã của một tỉnh */
    public static function wards(string $module, int $province_id): array
    {
        return $province_id > 0 ? self::children($module, $province_id) : [];
    }

    private static function children(string $module, int $parent): array
    {
        global $nv_Cache;

        try {
            $rows = $nv_Cache->db('SELECT id, name FROM ' . self::table($module) . ' WHERE parent_id = ' . $parent . ' ORDER BY name ASC', 'id', $module);
        } catch (\PDOException $e) {
            return [];
        }
        $out = [];
        foreach ($rows as $r) {
            $out[] = ['id' => (int) $r['id'], 'name' => (string) $r['name']];
        }
        // Sắp theo bảng chữ cái tiếng Việt
        usort($out, fn ($a, $b) => strcmp(self::norm($a['name']), self::norm($b['name'])));

        return $out;
    }

    /**
     * Địa chỉ khách chọn (mã trong bảng chung) thành [province_id, province_name, ward_id, ward_name]; chọn thiếu thì trả phần đã đúng
     */
    public static function pick(string $module, int $province_id, int $ward_id): array
    {
        $area = [];
        foreach (self::provinces($module) as $p) {
            if ($p['id'] === $province_id) {
                $area = ['province_id' => $p['id'], 'province_name' => $p['name']];
                foreach (self::wards($module, $province_id) as $w) {
                    if ($w['id'] === $ward_id) {
                        $area += ['ward_id' => $w['id'], 'ward_name' => $w['name']];
                    }
                }
            }
        }

        return $area;
    }

    public static function complete(array $area): bool
    {
        return !empty($area['province_name']) && !empty($area['ward_name']);
    }

    public static function text(array $area): string
    {
        return implode(', ', array_filter([$area['ward_name'] ?? '', $area['province_name'] ?? '']));
    }

    /**
     * Thay toàn bộ danh sách. $data = [['name' => tỉnh, 'wards' => [tên phường xã, ...]], ...]. Trả về [số tỉnh, số phường xã]
     */
    public static function import(string $module, array $data): array
    {
        global $db, $nv_Cache;

        $clean = [];
        foreach ($data as $p) {
            $name = nv_substr(trim(strip_tags((string) ($p['name'] ?? ''))), 0, 150);
            if ($name === '') {
                continue;
            }
            $wards = [];
            foreach ((array) ($p['wards'] ?? []) as $w) {
                $w = nv_substr(trim(strip_tags(is_array($w) ? (string) ($w['name'] ?? '') : (string) $w)), 0, 150);
                $w !== '' && $wards[self::norm($w)] = $w;
            }
            $wards && $clean[] = ['name' => $name, 'wards' => array_values($wards)];
        }
        if (count($clean) < 1) {
            throw new RuntimeException('Danh sách địa chỉ trống hoặc sai dạng.');
        }
        $db->query(self::createSql(self::table($module)));
        $db->beginTransaction();
        try {
            $db->query('DELETE FROM ' . self::table($module));
            $ins = $db->prepare('INSERT INTO ' . self::table($module) . ' (parent_id, name, norm) VALUES (:p, :n, :k)');
            $nw = 0;
            foreach ($clean as $p) {
                $ins->execute([':p' => 0, ':n' => $p['name'], ':k' => self::norm($p['name'])]);
                $pid = (int) $db->lastInsertId();
                foreach ($p['wards'] as $w) {
                    $ins->execute([':p' => $pid, ':n' => $w, ':k' => self::norm($w)]);
                    ++$nw;
                }
            }
            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
        $nv_Cache->delMod($module);

        return [count($clean), $nw];
    }

    /**
     * Nạp danh sách từ API của một hãng đang bật
     */
    public static function importFrom(string $module, CarrierApiInterface $carrier): array
    {
        $data = [];
        foreach ($carrier->areas('province') as $p) {
            $data[] = ['name' => $p['name'], 'wards' => array_column($carrier->areas('ward', (string) $p['id']), 'name')];
        }

        return self::import($module, $data);
    }
}
