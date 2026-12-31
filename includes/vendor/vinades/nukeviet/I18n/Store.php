<?php

/**
 * VinCMS - Lớp lưu và đọc bản dịch nội dung (chế độ nội dung dùng chung)
 * Dựa trên NukeViet 5, giấy phép GNU/GPL version 2 or any later version
 *
 * Ý tưởng:
 *  - Dữ liệu chỉ nằm ở bộ bảng của ngôn ngữ gốc (vd nv5_vi_...). Các ngôn ngữ khác là "ngôn ngữ ảo":
 *    không có bảng riêng, khách vào /en/ đọc chính các dòng đó nhưng các trường văn bản được thay bằng bản dịch.
 *  - Module khai báo bảng, khóa chính và trường cần dịch trong modules/<module>/i18n.php.
 *  - Khi đọc dữ liệu ngoài site bằng $db (fetch/fetchAll), lớp này tự thay các trường đã khai báo.
 *  - Bản dịch lưu ở bảng chung <prefix>_i18n_content, có dấu sửa tay để AI không dịch đè.
 *  - Đường dẫn (alias) dịch ở tầng URL: nv_url_rewrite đổi alias gốc sang alias dịch, request_uri đổi ngược lại,
 *    nên module luôn làm việc với alias gốc, không bị vòng lặp chuyển hướng.
 */

namespace NukeViet\I18n;

use PDO;
use Throwable;

class Store
{
    public const STATUS_AI = 0;
    public const STATUS_MANUAL = 1;
    public const STATUS_SOURCE = 9;

    public const STATE_PENDING = 0;
    public const STATE_DONE = 1;
    public const STATE_ERROR = 2;

    /** Chế độ nội dung dùng chung đang bật */
    public static bool $enabled = false;

    /** Request này đang hiển thị ngôn ngữ ảo nên cần thay bản dịch */
    public static bool $active = false;

    /** Ngôn ngữ khách đang xem */
    public static string $lang = '';

    /** Ngôn ngữ gốc chứa dữ liệu */
    public static string $source = '';

    /** Các ngôn ngữ ảo */
    public static array $langs = [];

    /** op (dạng alias gốc) của trang hiện tại, dùng để tạo link sang ngôn ngữ khác */
    public static string $currentOp = '';

    /** @var \NukeViet\Core\Database|null */
    public static $db = null;

    public static string $prefix = '';

    private static array $registry = [];
    private static array $types = [];
    private static array $memo = [];
    private static array $strings = [];
    private static array $missingStr = [];
    private static array $queryMemo = [];
    private static array $aliasOut = [];
    private static array $aliasIn = [];
    private static int $suspend = 0;
    private static int $enqueueBudget = 300;
    private static array $enqueued = [];
    private static bool $shutdownSet = false;
    private static ?array $config = null;

    /**
     * Gọi ở mainfile sau khi đã có $sys_mods
     */
    public static function boot($db, string $prefix, string $langPrefix, string $viewLang, string $sourceLang, array $langs, array $sysMods, bool $isAdmin): void
    {
        self::$db = $db;
        self::$prefix = $prefix;
        self::$enabled = true;
        self::$lang = $viewLang;
        self::$source = $sourceLang;
        self::$langs = $langs;
        self::$active = (!$isAdmin and $viewLang !== $sourceLang and in_array($viewLang, $langs, true));

        self::buildRegistry($langPrefix, $sysMods);
    }

    /**
     * Đọc khai báo i18n của lõi và các module đang dùng
     */
    public static function buildRegistry(string $langPrefix, array $sysMods): void
    {
        self::$registry = self::$types = [];

        // Lõi: tên module và tiêu đề khối
        self::register([
            'module' => 'global',
            'type' => 'modules',
            'table' => $langPrefix . '_modules',
            'pk' => 'title',
            'fields' => ['custom_title' => 'text', 'site_title' => 'text', 'description' => 'text', 'keywords' => 'text'],
            'label' => 'Modules'
        ]);
        self::register([
            'module' => 'global',
            'type' => 'blocks',
            'table' => $langPrefix . '_blocks_groups',
            'pk' => 'bid',
            'fields' => ['title' => 'text'],
            'label' => 'Blocks'
        ]);

        foreach ($sysMods as $module_name => $mod) {
            $module_file = $mod['module_file'] ?? '';
            $module_data = $mod['module_data'] ?? '';
            if (!preg_match('/^[a-zA-Z0-9\_\-]+$/', $module_file) or !preg_match('/^[a-zA-Z0-9\_]+$/', $module_data)) {
                continue;
            }
            $file = NV_ROOTDIR . '/modules/' . $module_file . '/i18n.php';
            if (!is_file($file)) {
                continue;
            }
            $i18n = self::includeDeclaration($file, $module_name, $module_file, $module_data, $langPrefix);
            foreach ($i18n as $type => $spec) {
                if (!is_array($spec) or empty($spec['fields']) or !preg_match('/^[a-z0-9\_]+$/', (string) $type)) {
                    continue;
                }
                $table = $spec['table'] ?? $type;
                if (str_starts_with($table, '@')) {
                    // Bảng không theo module_data, vd '@_users_groups' => <prefix lang>_users_groups
                    $table = $langPrefix . substr($table, 1);
                } elseif (empty($spec['table_full'])) {
                    $table = $langPrefix . '_' . $module_data . '_' . $table;
                } else {
                    $table = $spec['table_full'];
                }
                $fields = [];
                $aliasFrom = [];
                foreach ($spec['fields'] as $field => $ftype) {
                    if (!preg_match('/^[a-z0-9\_]+$/', $field)) {
                        continue;
                    }
                    if (str_starts_with($ftype, 'alias')) {
                        $from = explode(':', $ftype)[1] ?? 'title';
                        $aliasFrom[$field] = $from;
                        $fields[$field] = 'alias';
                    } else {
                        $fields[$field] = in_array($ftype, ['html', 'json'], true) ? $ftype : 'text';
                    }
                }
                self::register([
                    'module' => $module_name,
                    'type' => $type,
                    'table' => $table,
                    'pk' => $spec['pk'] ?? 'id',
                    'fields' => $fields,
                    'alias_from' => $aliasFrom,
                    'where' => $spec['where'] ?? '',
                    'label' => $spec['label'] ?? $type
                ]);
            }
        }
    }

    private static function includeDeclaration(string $file, string $module_name, string $module_file, string $module_data, string $langPrefix): array
    {
        $i18n = [];
        include $file;

        return is_array($i18n) ? $i18n : [];
    }

    public static function register(array $spec): void
    {
        $spec += ['alias_from' => [], 'where' => '', 'label' => $spec['type']];
        // Khóa chính nhiều cột: 'pk' => ['set_key', 'num'], mã item = các giá trị nối bằng |
        $pks = (array) $spec['pk'];
        foreach ($pks as $pk) {
            if (!preg_match('/^[a-z0-9\_]+$/', $pk)) {
                return;
            }
        }
        if (!preg_match('/^[a-zA-Z0-9\_]+$/', $spec['table']) or empty($pks)) {
            return;
        }
        $spec['pks'] = array_values($pks);
        $spec['pk'] = count($pks) === 1 ? $pks[0] : $pks;
        $spec['table'] = strtolower($spec['table']);
        self::$registry[$spec['table']] = $spec;
        self::$types[$spec['module'] . '|' . $spec['type']] = $spec;
    }

    /**
     * Mã item của một dòng, null nếu dòng không có đủ khóa chính
     */
    public static function rowId(array $spec, array $row): ?string
    {
        $vals = [];
        foreach ($spec['pks'] as $pk) {
            if (!isset($row[$pk])) {
                return null;
            }
            $vals[] = (string) $row[$pk];
        }

        return implode('|', $vals);
    }

    /**
     * Biểu thức SQL tạo mã item từ bảng có bí danh $alias
     */
    public static function idSql(array $spec, string $alias = 's'): string
    {
        $parts = [];
        foreach ($spec['pks'] as $pk) {
            $parts[] = 'CAST(' . $alias . '.`' . $pk . '` AS CHAR CHARACTER SET utf8mb4)';
        }
        $expr = count($parts) === 1 ? $parts[0] : "CONCAT_WS('|', " . implode(', ', $parts) . ')';

        return $expr . ' COLLATE utf8mb4_unicode_ci';
    }

    /**
     * Điều kiện WHERE theo mã item
     */
    public static function whereId(array $spec, string $id, $db): string
    {
        $vals = count($spec['pks']) === 1 ? [$id] : explode('|', $id, count($spec['pks']));
        $w = [];
        foreach ($spec['pks'] as $i => $pk) {
            $w[] = '`' . $pk . '`=' . $db->quote((string) ($vals[$i] ?? ''));
        }

        return implode(' AND ', $w);
    }

    public static function types(): array
    {
        return self::$types;
    }

    public static function getType(string $module, string $type): ?array
    {
        return self::$types[$module . '|' . $type] ?? null;
    }

    /**
     * Ngôn ngữ dùng cho bảng dữ liệu khi xem ngôn ngữ $lang
     */
    public static function dataLang(string $lang): string
    {
        return (self::$enabled and in_array($lang, self::$langs, true)) ? self::$source : $lang;
    }

    public static function isVirtual(string $lang): bool
    {
        return self::$enabled and in_array($lang, self::$langs, true);
    }

    public static function suspend(): void
    {
        ++self::$suspend;
    }

    /**
     * Đang thay bản dịch khi đọc dữ liệu (trang ngôn ngữ ảo, không tạm dừng). Dùng khi cần ghi dữ liệu gốc, ví dụ lưu đơn hàng
     */
    public static function translating(): bool
    {
        return self::$active and self::$suspend === 0;
    }

    public static function resume(): void
    {
        self::$suspend > 0 && --self::$suspend;
    }

    private static function table(string $name): string
    {
        return self::$prefix . '_i18n_' . $name;
    }

    // ------------------------------------------------------------------
    // Đọc dữ liệu: thay trường bằng bản dịch
    // ------------------------------------------------------------------

    /**
     * Tìm khai báo ứng với câu SELECT.
     * Trả về danh sách phần cần dịch: mỗi phần là một bảng đã khai báo có trong câu truy vấn kèm các trường được phép thay.
     * Khi JOIN nhiều bảng đã khai báo, trường trùng tên giữa các bảng bị bỏ qua để không thay nhầm.
     */
    public static function matchQuery(string $sql): ?array
    {
        if (!self::$active or self::$suspend > 0 or empty(self::$registry)) {
            return null;
        }
        $key = md5($sql);
        if (array_key_exists($key, self::$queryMemo)) {
            return self::$queryMemo[$key];
        }
        $parts = null;
        if (preg_match('/^\s*\(?\s*SELECT\s/i', $sql) and preg_match_all('/\b(FROM|JOIN)\s+`?([a-zA-Z0-9\_]+)`?/i', $sql, $m)) {
            $found = [];
            foreach ($m[2] as $t) {
                $t = strtolower($t);
                if (isset(self::$registry[$t])) {
                    $found[$t] = self::$registry[$t];
                }
            }
            if (count($found) === 1) {
                $spec = reset($found);
                $parts = [['spec' => $spec, 'fields' => array_keys($spec['fields'])]];
            } elseif (count($found) > 1) {
                $count = [];
                foreach ($found as $spec) {
                    foreach (array_keys($spec['fields']) as $f) {
                        $count[$f] = ($count[$f] ?? 0) + 1;
                    }
                }
                $pks = [];
                foreach ($found as $spec) {
                    $pkKey = implode(',', $spec['pks']);
                    $pks[$pkKey] = ($pks[$pkKey] ?? 0) + 1;
                }
                $parts = [];
                foreach ($found as $spec) {
                    $fields = [];
                    foreach (array_keys($spec['fields']) as $f) {
                        $count[$f] === 1 && $fields[] = $f;
                    }
                    // Khóa chính trùng tên giữa các bảng chỉ dùng được khi cùng giá trị (vd rows.id = content.id)
                    $pkKey = implode(',', $spec['pks']);
                    if (!empty($fields) and ($pks[$pkKey] === 1 or (count($spec['pks']) === 1 and preg_match('/\.`?' . preg_quote($pkKey, '/') . '`?\s*=\s*\w+\.`?' . preg_quote($pkKey, '/') . '`?/i', $sql)))) {
                        $parts[] = ['spec' => $spec, 'fields' => $fields];
                    }
                }
                empty($parts) && $parts = null;
            }
        }
        if (count(self::$queryMemo) > 500) {
            self::$queryMemo = [];
        }
        self::$queryMemo[$key] = $parts;

        return $parts;
    }

    /**
     * Thay bản dịch cho một dòng vừa đọc
     *
     * @param array $parts kết quả matchQuery() hoặc một khai báo (spec)
     */
    public static function translateFetched(array $parts, $row)
    {
        if (!is_array($row)) {
            return $row;
        }
        isset($parts['table']) && $parts = [['spec' => $parts, 'fields' => array_keys($parts['fields'])]];
        foreach ($parts as $part) {
            $spec = $part['spec'];
            $id = self::rowId($spec, $row);
            if ($id === null) {
                continue;
            }
            $fields = self::presentFields($spec, $row, $part['fields']);
            if (empty($fields)) {
                continue;
            }
            $tr = self::load($spec, [$id])[$id] ?? null;
            if ($tr === null) {
                self::enqueue($spec['module'], $spec['type'], $id);
                continue;
            }
            foreach ($fields as $f) {
                if (isset($tr[$f]) and $tr[$f] !== '') {
                    $row[$f] = $tr[$f];
                }
            }
        }

        return $row;
    }

    /**
     * Thay bản dịch cho nhiều dòng (fetchAll), một lần đọc cho mỗi bảng
     */
    public static function translateFetchedAll(array $parts, $rows)
    {
        if (!is_array($rows) or empty($rows)) {
            return $rows;
        }
        $first = reset($rows);
        if (!is_array($first)) {
            return $rows;
        }
        isset($parts['table']) && $parts = [['spec' => $parts, 'fields' => array_keys($parts['fields'])]];
        foreach ($parts as $part) {
            $spec = $part['spec'];
            if (self::rowId($spec, $first) === null) {
                continue;
            }
            $fields = self::presentFields($spec, $first, $part['fields'], false);
            if (empty($fields)) {
                continue;
            }
            $ids = [];
            foreach ($rows as $row) {
                ($rid = self::rowId($spec, $row)) !== null && $ids[] = $rid;
            }
            $all = self::load($spec, $ids);
            foreach ($rows as $k => $row) {
                $id = self::rowId($spec, $row);
                if ($id === null) {
                    continue;
                }
                if (!isset($all[$id])) {
                    self::enqueue($spec['module'], $spec['type'], $id);
                    continue;
                }
                foreach ($fields as $f) {
                    if (isset($all[$id][$f]) and $all[$id][$f] !== '' and is_string($row[$f] ?? null) and $row[$f] !== '') {
                        $rows[$k][$f] = $all[$id][$f];
                    }
                }
            }
        }

        return $rows;
    }

    /**
     * Dùng trực tiếp trong module khi dữ liệu không đi qua $db (vd đọc từ cache riêng, JOIN nhiều bảng)
     *
     * @param string $module Tên module (title)
     * @param string $type   Khóa khai báo trong i18n.php
     * @param array  $rows   Một dòng hoặc danh sách dòng
     * @param bool   $single $rows là một dòng
     */
    public static function translateRows(string $module, string $type, array $rows, bool $single = false): array
    {
        if (!self::$active or !($spec = self::getType($module, $type))) {
            return $rows;
        }

        return $single ? self::translateFetched($spec, $rows) : self::translateFetchedAll($spec, $rows);
    }

    private static function presentFields(array $spec, array $row, ?array $allowed = null, bool $nonEmpty = true): array
    {
        $out = [];
        foreach ($spec['fields'] as $f => $t) {
            if ($t === 'alias' or ($allowed !== null and !in_array($f, $allowed, true)) or !array_key_exists($f, $row)) {
                continue;
            }
            if (!$nonEmpty or (is_string($row[$f]) and $row[$f] !== '')) {
                $out[] = $f;
            }
        }

        return $out;
    }

    /**
     * Đọc bản dịch của các item, có nhớ trong request
     *
     * @return array id => [field => value]; item chưa có bản dịch nào thì không có trong kết quả
     */
    private static function load(array $spec, array $ids): array
    {
        $mkey = $spec['module'] . '|' . $spec['type'] . '|' . self::$lang;
        $need = [];
        foreach (array_unique($ids) as $id) {
            if (!isset(self::$memo[$mkey][$id]) and !array_key_exists($id, self::$memo[$mkey] ?? [])) {
                $need[] = $id;
            }
        }
        if (!empty($need)) {
            self::suspend();
            try {
                foreach (array_chunk($need, 200) as $chunk) {
                    $in = implode(',', array_map([self::$db, 'quote'], $chunk));
                    $sql = 'SELECT item_id, field, value FROM ' . self::table('content') . ' WHERE module=' . self::$db->quote($spec['module']) . ' AND item_type=' . self::$db->quote($spec['type']) . ' AND lang=' . self::$db->quote(self::$lang) . ' AND item_id IN (' . $in . ')';
                    $res = self::$db->query($sql);
                    foreach ($chunk as $id) {
                        self::$memo[$mkey][$id] = null;
                    }
                    while ($r = $res->fetch(PDO::FETCH_ASSOC)) {
                        self::$memo[$mkey][$r['item_id']][$r['field']] = (string) $r['value'];
                    }
                }
            } catch (Throwable $e) {
                trigger_error('i18n load: ' . $e->getMessage(), E_USER_WARNING);
                foreach ($need as $id) {
                    self::$memo[$mkey][$id] = null;
                }
            }
            self::resume();
        }
        $out = [];
        foreach ($ids as $id) {
            if (!empty(self::$memo[$mkey][$id])) {
                $out[$id] = self::$memo[$mkey][$id];
            }
        }

        return $out;
    }

    /**
     * Xếp item vào hàng chờ dịch (chỉ thêm nếu chưa có)
     */
    public static function enqueue(string $module, string $type, string $id, ?string $lang = null): void
    {
        $lang = $lang ?? self::$lang;
        $k = $module . '|' . $type . '|' . $id . '|' . $lang;
        if (isset(self::$enqueued[$k]) or self::$enqueueBudget <= 0 or !self::$db) {
            return;
        }
        self::$enqueued[$k] = true;
        --self::$enqueueBudget;
        self::suspend();
        try {
            $sth = self::$db->prepare('INSERT IGNORE INTO ' . self::table('items') . ' (module, item_type, item_id, lang, row_hash, state, tries, error, updated) VALUES (:module, :item_type, :item_id, :lang, \'\', 0, 0, \'\', ' . NV_CURRENTTIME . ')');
            $sth->execute([':module' => $module, ':item_type' => $type, ':item_id' => $id, ':lang' => $lang]);
        } catch (Throwable $e) {
            trigger_error('i18n enqueue: ' . $e->getMessage(), E_USER_WARNING);
        }
        self::resume();
    }

    // ------------------------------------------------------------------
    // Chuỗi cố định trong code và giao diện: nv_t('...')
    // ------------------------------------------------------------------

    /**
     * Dịch một chuỗi cố định (chữ viết thẳng trong code, tpl). Khóa là chính chuỗi gốc.
     * Chưa có bản dịch thì trả chuỗi gốc và xếp vào hàng chờ.
     */
    public static function t(string $text, string $module = 'global'): string
    {
        if (!self::$active or trim($text) === '') {
            return $text;
        }
        $module = preg_replace('/[^a-zA-Z0-9\_\-]/', '', $module) ?: 'global';
        if (!isset(self::$strings[$module])) {
            self::$strings[$module] = self::loadStrings($module);
        }
        $key = md5($text);
        if (isset(self::$strings[$module][$key])) {
            return self::$strings[$module][$key];
        }
        self::$missingStr[$module][$key] = $text;
        if (!self::$shutdownSet) {
            self::$shutdownSet = true;
            register_shutdown_function([self::class, 'saveMissingStrings']);
        }

        return $text;
    }

    private static function loadStrings(string $module): array
    {
        global $nv_Cache;

        $file = 'str_' . $module . '.cache';
        if (isset($nv_Cache) and ($cache = $nv_Cache->getItem('i18n', $file, self::$lang)) !== false) {
            $data = unserialize($cache, ['allowed_classes' => false]);
            if (is_array($data)) {
                return $data;
            }
        }
        $data = [];
        self::suspend();
        try {
            $res = self::$db->query('SELECT item_id, value FROM ' . self::table('content') . ' WHERE module=' . self::$db->quote($module) . " AND item_type='_str' AND field='text' AND lang=" . self::$db->quote(self::$lang));
            while ($r = $res->fetch(PDO::FETCH_ASSOC)) {
                $r['value'] !== '' && $data[$r['item_id']] = $r['value'];
            }
        } catch (Throwable $e) {
            trigger_error('i18n strings: ' . $e->getMessage(), E_USER_WARNING);
        }
        self::resume();
        isset($nv_Cache) && $nv_Cache->setItem('i18n', $file, serialize($data), self::$lang);

        return $data;
    }

    public static function saveMissingStrings(): void
    {
        if (empty(self::$missingStr) or !self::$db) {
            return;
        }
        self::suspend();
        try {
            $src = self::$db->prepare('INSERT IGNORE INTO ' . self::table('content') . " (module, item_type, item_id, lang, field, value, src_hash, status, updated) VALUES (:module, '_str', :item_id, :lang, 'text', :value, :hash, 9, " . NV_CURRENTTIME . ')');
            $count = 0;
            foreach (self::$missingStr as $module => $list) {
                foreach ($list as $key => $text) {
                    if (++$count > 300) {
                        break 2;
                    }
                    $src->execute([':module' => $module, ':item_id' => $key, ':lang' => self::$source, ':value' => $text, ':hash' => $key]);
                    self::enqueue($module, '_str', $key);
                }
            }
        } catch (Throwable $e) {
            trigger_error('i18n save strings: ' . $e->getMessage(), E_USER_WARNING);
        }
        self::resume();
        self::$missingStr = [];
    }

    // ------------------------------------------------------------------
    // Đường dẫn
    // ------------------------------------------------------------------

    /**
     * Đổi op gốc (vd "chu-de/bai-viet-12") sang op của ngôn ngữ $lang khi tạo link
     */
    public static function mapOpOut(string $module, string $lang, string $op): string
    {
        if (!self::isVirtual($lang) or $op === '' or !self::$db) {
            return $op;
        }
        $map = self::aliasMap($module, $lang);
        if (empty($map)) {
            return $op;
        }

        return self::mapSegments($op, $map);
    }

    /**
     * Đổi op dịch trên URL về op gốc trước khi module xử lý
     */
    public static function mapOpIn(string $module, string $lang, string $op): string
    {
        if (!self::isVirtual($lang) or $op === '' or !self::$db) {
            return $op;
        }
        $segments = explode('/', $op);
        $lookup = [];
        foreach ($segments as $seg) {
            [$base, , $suffix] = self::splitSegment($seg);
            if ($base === '' or preg_match('/^page\-[0-9]+$/', $base)) {
                continue;
            }
            $lookup[$base] = true;
            if ($suffix !== '' and preg_match('/^(.+)\-([0-9]+)$/', $base, $m)) {
                $lookup[$m[1]] = true;
            } elseif (preg_match('/^(.+)\-([0-9]+)$/', $base, $m)) {
                $lookup[$m[1]] = true;
            }
        }
        if (empty($lookup)) {
            return $op;
        }
        $map = [];
        self::suspend();
        try {
            $in = implode(',', array_map([self::$db, 'quote'], array_keys($lookup)));
            $res = self::$db->query('SELECT alias, src_alias FROM ' . self::table('alias') . ' WHERE module=' . self::$db->quote($module) . ' AND lang=' . self::$db->quote($lang) . ' AND alias IN (' . $in . ')');
            while ($r = $res->fetch(PDO::FETCH_ASSOC)) {
                $map[$r['alias']] = $r['src_alias'];
            }
        } catch (Throwable $e) {
            trigger_error('i18n alias in: ' . $e->getMessage(), E_USER_WARNING);
        }
        self::resume();

        return empty($map) ? $op : self::mapSegments($op, $map);
    }

    /**
     * Tách một đoạn URL thành [phần chính, '', đuôi mở rộng]
     */
    private static function splitSegment(string $seg): array
    {
        global $global_config;
        $ext = $global_config['rewrite_exturl'] ?? '';
        if ($ext !== '' and str_ends_with($seg, $ext)) {
            return [substr($seg, 0, -strlen($ext)), '', $ext];
        }

        return [$seg, '', ''];
    }

    private static function mapSegments(string $op, array $map): string
    {
        $segments = explode('/', $op);
        foreach ($segments as $i => $seg) {
            [$base, , $suffix] = self::splitSegment($seg);
            if (isset($map[$base])) {
                $segments[$i] = $map[$base] . $suffix;
            } elseif (preg_match('/^(.+)\-([0-9]+)$/', $base, $m) and isset($map[$m[1]])) {
                $segments[$i] = $map[$m[1]] . '-' . $m[2] . $suffix;
            }
        }

        return implode('/', $segments);
    }

    /**
     * Bảng alias gốc => alias dịch của một module, lưu cache theo ngôn ngữ
     */
    private static function aliasMap(string $module, string $lang): array
    {
        global $nv_Cache;

        $k = $module . '|' . $lang;
        if (isset(self::$aliasOut[$k])) {
            return self::$aliasOut[$k];
        }
        $file = 'alias_' . preg_replace('/[^a-zA-Z0-9\_\-]/', '', $module) . '.cache';
        if (isset($nv_Cache) and ($cache = $nv_Cache->getItem('i18n', $file, $lang)) !== false) {
            $data = unserialize($cache, ['allowed_classes' => false]);
            if (is_array($data)) {
                return self::$aliasOut[$k] = $data;
            }
        }
        $data = [];
        self::suspend();
        try {
            $res = self::$db->query('SELECT src_alias, alias FROM ' . self::table('alias') . ' WHERE module=' . self::$db->quote($module) . ' AND lang=' . self::$db->quote($lang));
            while ($r = $res->fetch(PDO::FETCH_ASSOC)) {
                if (!isset($data[$r['src_alias']])) {
                    $data[$r['src_alias']] = $r['alias'];
                }
            }
        } catch (Throwable $e) {
            trigger_error('i18n alias map: ' . $e->getMessage(), E_USER_WARNING);
        }
        self::resume();
        isset($nv_Cache) && $nv_Cache->setItem('i18n', $file, serialize($data), $lang);

        return self::$aliasOut[$k] = $data;
    }

    /**
     * Link của trang hiện tại ở từng ngôn ngữ (cho hreflang và nút chuyển ngôn ngữ)
     *
     * @return array lang => url tuyệt đối
     */
    public static function alternates(string $moduleName, string $op, bool $home, array $query = []): array
    {
        $out = [];
        $langs = array_merge([self::$source], self::$langs);
        foreach ($langs as $lang) {
            $url = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . $lang;
            if (!$home and $moduleName !== '') {
                $url .= '&' . NV_NAME_VARIABLE . '=' . $moduleName;
                if ($op !== '' and $op !== 'main') {
                    $url .= '&' . NV_OP_VARIABLE . '=' . $op;
                }
            }
            if (!empty($query)) {
                $url .= '&' . http_build_query($query);
            }
            $url = nv_url_rewrite($url, true);
            if (!str_starts_with($url, 'http')) {
                $url = NV_MAIN_DOMAIN . $url;
            }
            $out[$lang] = $url;
        }

        return $out;
    }

    // ------------------------------------------------------------------
    // Cấu hình và gọi AI
    // ------------------------------------------------------------------

    public static function config(): array
    {
        global $crypt;

        if (self::$config !== null) {
            return self::$config;
        }
        $cfg = [
            'provider' => 'anthropic',
            'api_key' => '',
            'api_url' => '',
            'model' => '',
            'effort' => 'low',
            'glossary' => '',
            'tone' => '',
            'auto' => 1,
            'batch_seconds' => 20,
            'translate_ui' => 1
        ];
        try {
            $res = self::$db->query('SELECT config_name, config_value FROM ' . self::$prefix . "_config WHERE lang='sys' AND module='i18n'");
            while ($r = $res->fetch(PDO::FETCH_ASSOC)) {
                $cfg[$r['config_name']] = $r['config_value'];
            }
        } catch (Throwable $e) {
        }
        if ($cfg['api_key'] !== '' and isset($crypt)) {
            $plain = $crypt->decrypt($cfg['api_key']);
            $cfg['api_key'] = is_string($plain) ? $plain : '';
        }

        return self::$config = $cfg;
    }

    public static function resetConfig(): void
    {
        self::$config = null;
    }

    public static function translator(): Translator
    {
        $cfg = self::config();

        return new Translator([
            'provider' => $cfg['provider'],
            'api_key' => $cfg['api_key'],
            'api_url' => $cfg['api_url'],
            'model' => $cfg['model'],
            'effort' => $cfg['effort'],
            'glossary' => $cfg['glossary'],
            'tone' => $cfg['tone']
        ]);
    }

    public static function langName(string $lang): string
    {
        global $language_array;

        $name = $language_array[$lang]['language'] ?? $lang;

        return $name . ' (' . $lang . ')';
    }

    // ------------------------------------------------------------------
    // Hàng chờ: quét thay đổi và dịch
    // ------------------------------------------------------------------

    /**
     * So nội dung gốc với lần dịch trước (theo mã băm), đưa item mới hoặc đã sửa vào hàng chờ
     *
     * @return int Số item được đưa vào hàng chờ
     */
    public static function scan(int $limitPerType = 1000): int
    {
        $count = 0;
        self::suspend();
        foreach (self::$types as $spec) {
            if (!self::tableExists($spec['table'])) {
                continue;
            }
            $hash = self::hashSql($spec);
            $idExpr = self::idSql($spec, 's');
            $where = $spec['where'] !== '' ? ' AND (' . $spec['where'] . ')' : '';
            foreach (self::$langs as $lang) {
                $m = self::$db->quote($spec['module']);
                $t = self::$db->quote($spec['type']);
                $l = self::$db->quote($lang);
                try {
                    $count += (int) self::$db->exec('INSERT IGNORE INTO ' . self::table('items') . ' (module, item_type, item_id, lang, row_hash, state, tries, error, updated)
                        SELECT ' . $m . ', ' . $t . ', ' . $idExpr . ', ' . $l . ", '', 0, 0, '', " . NV_CURRENTTIME . '
                        FROM ' . $spec['table'] . ' s LEFT JOIN ' . self::table('items') . ' i ON (i.module=' . $m . ' AND i.item_type=' . $t . ' AND i.lang=' . $l . ' AND i.item_id=' . $idExpr . ')
                        WHERE i.item_id IS NULL' . $where . ' LIMIT ' . $limitPerType);
                    $count += (int) self::$db->exec('UPDATE ' . self::table('items') . ' i INNER JOIN ' . $spec['table'] . ' s ON (i.item_id=' . $idExpr . ')
                        SET i.state=0, i.tries=0, i.updated=' . NV_CURRENTTIME . '
                        WHERE i.module=' . $m . ' AND i.item_type=' . $t . ' AND i.lang=' . $l . ' AND i.state=1 AND i.row_hash<>' . $hash);
                } catch (Throwable $e) {
                    trigger_error('i18n scan ' . $spec['table'] . ': ' . $e->getMessage(), E_USER_WARNING);
                }
            }
            // Dọn bản dịch của dòng đã bị xóa ở bảng gốc
            try {
                $m = self::$db->quote($spec['module']);
                $t = self::$db->quote($spec['type']);
                $orphan = 'SELECT i.item_id FROM ' . self::table('items') . ' i LEFT JOIN ' . $spec['table'] . ' s ON (i.item_id=' . $idExpr . ') WHERE i.module=' . $m . ' AND i.item_type=' . $t . ' AND s.`' . $spec['pks'][0] . '` IS NULL LIMIT 500';
                $ids = self::$db->query($orphan)->fetchAll(PDO::FETCH_COLUMN);
                if (!empty($ids)) {
                    $in = implode(',', array_map([self::$db, 'quote'], $ids));
                    foreach (['items', 'content', 'alias'] as $tb) {
                        self::$db->exec('DELETE FROM ' . self::table($tb) . ' WHERE module=' . $m . ' AND item_type=' . $t . ' AND item_id IN (' . $in . ')');
                    }
                }
            } catch (Throwable $e) {
                trigger_error('i18n cleanup ' . $spec['table'] . ': ' . $e->getMessage(), E_USER_WARNING);
            }
        }
        self::resume();

        return $count;
    }

    private static function hashSql(array $spec): string
    {
        $parts = [];
        foreach (array_keys($spec['fields']) as $f) {
            $parts[] = "IFNULL(s.`{$f}`, '')";
        }

        return 'MD5(CONCAT_WS(CHAR(31), ' . implode(', ', $parts) . '))';
    }

    private static function hashRow(array $spec, array $row): string
    {
        $vals = [];
        foreach (array_keys($spec['fields']) as $f) {
            $vals[] = (string) ($row[$f] ?? '');
        }

        return md5(implode(chr(31), $vals));
    }

    private static array $tableExists = [];

    private static function tableExists(string $table): bool
    {
        if (!isset(self::$tableExists[$table])) {
            try {
                self::$tableExists[$table] = (bool) self::$db->query('SHOW TABLES LIKE ' . self::$db->quote($table))->fetchColumn();
            } catch (Throwable $e) {
                self::$tableExists[$table] = false;
            }
        }

        return self::$tableExists[$table];
    }

    /**
     * Dịch các item trong hàng chờ
     *
     * @param int         $seconds  Thời gian tối đa
     * @param string|null $onlyModule Chỉ dịch một module
     * @return array ['done' => n, 'errors' => n, 'left' => n, 'message' => '']
     */
    public static function process(int $seconds = 20, ?string $onlyModule = null): array
    {
        global $nv_Cache;

        $result = ['done' => 0, 'errors' => 0, 'left' => 0, 'message' => ''];
        try {
            $tr = self::translator();
        } catch (Throwable $e) {
            $result['message'] = $e->getMessage();

            return $result;
        }

        $start = microtime(true);
        $touched = [];
        self::suspend();
        while (microtime(true) - $start < $seconds) {
            $sql = 'SELECT * FROM ' . self::table('items') . ' WHERE (state=0 OR (state=2 AND tries<3 AND updated<' . (NV_CURRENTTIME - 600) . '))';
            if ($onlyModule !== null) {
                $sql .= ' AND module=' . self::$db->quote($onlyModule);
            }
            $sql .= ' AND lang IN (' . implode(',', array_map([self::$db, 'quote'], self::$langs ?: ['--'])) . ') ORDER BY state ASC, updated ASC LIMIT 30';
            $items = self::$db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
            if (empty($items)) {
                break;
            }
            // Gom theo ngôn ngữ, mỗi lô tối đa ~6000 ký tự
            $byLang = [];
            foreach ($items as $it) {
                $byLang[$it['lang']][] = $it;
            }
            foreach ($byLang as $lang => $list) {
                $batch = [];
                $size = 0;
                foreach ($list as $it) {
                    $job = self::prepareJob($it);
                    if ($job === null) {
                        continue;
                    }
                    if (empty($job['fields'])) {
                        self::finishJob($job, [], $lang);
                        ++$result['done'];
                        $touched[$job['module']] = true;
                        continue;
                    }
                    $len = 0;
                    foreach ($job['fields'] as $f) {
                        $len += mb_strlen($f['text']);
                    }
                    if (!empty($batch) and $size + $len > 6000) {
                        $r = self::runBatch($tr, $batch, $lang);
                        $result['done'] += $r[0];
                        $result['errors'] += $r[1];
                        foreach ($batch as $b) {
                            $touched[$b['module']] = true;
                        }
                        $batch = [];
                        $size = 0;
                    }
                    $batch[] = $job;
                    $size += $len;
                }
                if (!empty($batch)) {
                    $r = self::runBatch($tr, $batch, $lang);
                    $result['done'] += $r[0];
                    $result['errors'] += $r[1];
                    foreach ($batch as $b) {
                        $touched[$b['module']] = true;
                    }
                }
                if (microtime(true) - $start >= $seconds) {
                    break;
                }
            }
            if ($result['errors'] > 0 and $result['done'] == 0) {
                // Lỗi liên tục (sai khóa, hết hạn mức...) thì dừng để khỏi tốn lượt gọi
                break;
            }
        }
        self::logUsage($tr);
        $result['left'] = (int) self::$db->query('SELECT COUNT(*) FROM ' . self::table('items') . ' WHERE state=0')->fetchColumn();
        self::resume();

        if (isset($nv_Cache)) {
            foreach (array_keys($touched) as $module) {
                foreach (self::$langs as $lang) {
                    $nv_Cache->delMod($module === 'global' ? 'modules' : $module, $lang);
                }
            }
            !empty($touched) && $nv_Cache->delMod('i18n');
        }

        return $result;
    }

    /**
     * Chuẩn bị việc dịch cho một item: đọc dòng gốc, xem trường nào cần dịch lại
     */
    private static function prepareJob(array $it): ?array
    {
        $job = [
            'module' => $it['module'],
            'type' => $it['item_type'],
            'id' => $it['item_id'],
            'lang' => $it['lang'],
            'fields' => [],
            'row_hash' => '',
            'spec' => null,
            'source' => [],
            'existing' => []
        ];

        $existing = [];
        $sth = self::$db->prepare('SELECT field, value, src_hash, status FROM ' . self::table('content') . ' WHERE module=:m AND item_type=:t AND item_id=:i AND lang=:l');
        $sth->execute([':m' => $it['module'], ':t' => $it['item_type'], ':i' => $it['item_id'], ':l' => $it['lang']]);
        while ($r = $sth->fetch(PDO::FETCH_ASSOC)) {
            $existing[$r['field']] = $r;
        }
        $job['existing'] = $existing;

        if ($it['item_type'] === '_str') {
            $sth->execute([':m' => $it['module'], ':t' => '_str', ':i' => $it['item_id'], ':l' => self::$source]);
            $src = $sth->fetch(PDO::FETCH_ASSOC);
            if (empty($src)) {
                self::dropItem($it);

                return null;
            }
            $text = (string) $src['value'];
            $job['source'] = ['text' => $text];
            $job['row_hash'] = md5($text);
            if (!isset($existing['text']) or ((int) $existing['text']['status'] !== self::STATUS_MANUAL and $existing['text']['src_hash'] !== md5($text))) {
                $job['fields']['text'] = ['text' => $text, 'type' => str_contains($text, '<') ? 'html' : 'text'];
            }

            return $job;
        }

        $spec = self::getType($it['module'], $it['item_type']);
        if (!$spec) {
            // Module đã gỡ hoặc bỏ khai báo
            self::dropItem($it);

            return null;
        }
        $job['spec'] = $spec;
        $cols = array_unique(array_merge($spec['pks'], array_keys($spec['fields'])));
        $sql = 'SELECT `' . implode('`, `', $cols) . '` FROM ' . $spec['table'] . ' WHERE ' . self::whereId($spec, $it['item_id'], self::$db) . ' LIMIT 1';
        try {
            $row = self::$db->query($sql)->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            self::markError([$job], $e->getMessage());

            return null;
        }
        if (empty($row)) {
            self::dropItem($it);

            return null;
        }
        $job['source'] = $row;
        $job['row_hash'] = self::hashRow($spec, $row);
        foreach ($spec['fields'] as $f => $type) {
            if ($type === 'alias') {
                continue;
            }
            $text = (string) ($row[$f] ?? '');
            if (trim($text) === '') {
                continue;
            }
            $ex = $existing[$f] ?? null;
            if ($ex and ((int) $ex['status'] === self::STATUS_MANUAL or $ex['src_hash'] === md5($text))) {
                continue;
            }
            if ($type === 'json') {
                // Dịch từng chuỗi trong JSON, giữ nguyên khóa và cấu trúc
                $data = json_decode($text, true);
                if (!is_array($data)) {
                    $job['fields'][$f] = ['text' => $text, 'type' => 'text'];
                    continue;
                }
                $leaves = [];
                self::jsonLeaves($data, [], $leaves);
                $job['json'][$f] = ['data' => $data, 'paths' => []];
                foreach ($leaves as $n => $leaf) {
                    $job['fields'][$f . '#' . $n] = ['text' => $leaf['value'], 'type' => str_contains($leaf['value'], '<') ? 'html' : 'text'];
                    $job['json'][$f]['paths'][$n] = $leaf['path'];
                }
                continue;
            }
            $job['fields'][$f] = ['text' => $text, 'type' => $type];
        }

        return $job;
    }

    /**
     * Làm sạch bản dịch AI trả về: không cho thêm thẻ HTML mà bản gốc không có,
     * bỏ thẻ script/style/iframe, thuộc tính on*, đường dẫn javascript:
     *
     * @param bool $escape Trường văn bản thường: mã hóa ' " < > như dữ liệu gốc NukeViet lưu (get_title)
     * @param bool $filter Trường HTML: lọc lại bằng bộ lọc HTML của hệ thống (security_post)
     */
    public static function sanitize(string $source, string $out, bool $escape = true, ?bool $filter = null): string
    {
        global $nv_Request;

        if (!str_contains($source, '<')) {
            // Dữ liệu gốc lưu ở dạng thực thể HTML (' " < >) và tpl in thẳng, kể cả trong thuộc tính
            return $escape ? htmlspecialchars(strip_tags($out), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false) : strip_tags($out);
        }
        foreach (['script', 'style', 'iframe', 'object', 'embed', 'form'] as $tag) {
            if (stripos($source, '<' . $tag) === false) {
                $out = preg_replace('#<' . $tag . '\b[^>]*>.*?</' . $tag . '>#is', '', $out);
                $out = preg_replace('#</?' . $tag . '\b[^>]*>#i', '', $out);
            }
        }
        if (!preg_match('/\son[a-z]+\s*=/i', $source)) {
            $out = preg_replace('/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $out);
        }
        if (stripos($source, 'javascript:') === false) {
            $out = preg_replace('/javascript\s*:/i', '', $out);
        }
        // Lọc lại bằng bộ lọc HTML của hệ thống, như nội dung quản trị nhập vào
        $filter ??= $escape;
        if ($filter and isset($nv_Request) and is_object($nv_Request) and method_exists($nv_Request, 'security_post')) {
            $out = (string) $nv_Request->security_post($out);
        }

        return $out;
    }

    private static function jsonLeaves($data, array $path, array &$out): void
    {
        foreach ($data as $k => $v) {
            $p = array_merge($path, [$k]);
            if (is_array($v)) {
                self::jsonLeaves($v, $p, $out);
            } elseif (is_string($v) and trim($v) !== '' and !is_numeric($v) and !preg_match('#^(https?:)?//|^[\w\-/\.]+\.(jpg|jpeg|png|gif|webp|svg)$#i', $v)) {
                $out[] = ['path' => $p, 'value' => $v];
            }
        }
    }

    private static function runBatch(Translator $tr, array $batch, string $lang): array
    {
        $fields = [];
        foreach ($batch as $n => $job) {
            foreach ($job['fields'] as $f => $field) {
                $fields[$n . '__' . $f] = $field;
            }
        }
        try {
            $out = $tr->translate($fields, self::langName(self::$source), self::langName($lang));
        } catch (Throwable $e) {
            self::markError($batch, $e->getMessage());

            return [0, count($batch)];
        }
        $done = 0;
        foreach ($batch as $n => $job) {
            $values = [];
            foreach ($job['fields'] as $f => $field) {
                // Chuỗi trong trường JSON (f#n) do module tự thoát khi in: không mã hóa thêm, vẫn lọc HTML
                $values[$f] = self::sanitize($field['text'], (string) ($out[$n . '__' . $f] ?? $field['text']), !str_contains((string) $f, '#'), true);
            }
            self::finishJob($job, $values, $lang);
            ++$done;
        }

        return [$done, 0];
    }

    /**
     * Lưu kết quả dịch của một item và tạo alias
     */
    private static function finishJob(array $job, array $values, string $lang): void
    {
        if (!empty($job['json'])) {
            foreach ($job['json'] as $f => $info) {
                $data = $info['data'];
                foreach ($info['paths'] as $n => $path) {
                    if (!isset($values[$f . '#' . $n])) {
                        continue;
                    }
                    $ref = &$data;
                    foreach ($path as $k) {
                        $ref = &$ref[$k];
                    }
                    $ref = $values[$f . '#' . $n];
                    unset($ref, $values[$f . '#' . $n]);
                }
                $values[$f] = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }
        }
        $up = self::$db->prepare('INSERT INTO ' . self::table('content') . ' (module, item_type, item_id, lang, field, value, src_hash, status, updated)
            VALUES (:m, :t, :i, :l, :f, :v, :h, 0, ' . NV_CURRENTTIME . ')
            ON DUPLICATE KEY UPDATE value=IF(status=1, value, VALUES(value)), src_hash=VALUES(src_hash), updated=VALUES(updated)');
        foreach ($values as $f => $v) {
            $up->execute([':m' => $job['module'], ':t' => $job['type'], ':i' => $job['id'], ':l' => $lang, ':f' => $f, ':v' => $v, ':h' => md5((string) $job['source'][$f])]);
        }

        // Alias dịch, tạo từ trường nguồn đã dịch (vd title)
        if (!empty($job['spec']['alias_from'])) {
            foreach ($job['spec']['alias_from'] as $aliasField => $fromField) {
                $srcAlias = (string) ($job['source'][$aliasField] ?? '');
                if ($srcAlias === '') {
                    continue;
                }
                $ex = $job['existing'][$aliasField] ?? null;
                if ($ex and (int) $ex['status'] === self::STATUS_MANUAL) {
                    $alias = (string) $ex['value'];
                } else {
                    $from = $values[$fromField] ?? ($job['existing'][$fromField]['value'] ?? '');
                    $alias = function_exists('change_alias') ? strtolower(change_alias((string) $from)) : '';
                    $alias = substr($alias, 0, 240);
                }
                self::saveAlias($job, $lang, $aliasField, $srcAlias, $alias, $ex);
            }
        }

        $sth = self::$db->prepare('UPDATE ' . self::table('items') . " SET row_hash=:h, state=1, tries=0, error='', updated=" . NV_CURRENTTIME . ' WHERE module=:m AND item_type=:t AND item_id=:i AND lang=:l');
        $sth->execute([':h' => $job['row_hash'], ':m' => $job['module'], ':t' => $job['type'], ':i' => $job['id'], ':l' => $lang]);
    }

    private static function saveAlias(array $job, string $lang, string $field, string $srcAlias, string $alias, ?array $ex): void
    {
        $del = self::$db->prepare('DELETE FROM ' . self::table('alias') . ' WHERE module=:m AND lang=:l AND item_type=:t AND item_id=:i AND field=:f');
        $del->execute([':m' => $job['module'], ':l' => $lang, ':t' => $job['type'], ':i' => $job['id'], ':f' => $field]);

        // Tên không ra được alias Latin (vd tiếng Trung) hoặc trùng alias gốc thì giữ alias gốc
        if ($alias === '' or $alias === $srcAlias or !preg_match('/^[a-z0-9\-]+$/', $alias)) {
            return;
        }
        // Tránh trùng với alias của item khác trong cùng module
        $check = self::$db->prepare('SELECT COUNT(*) FROM ' . self::table('alias') . ' WHERE module=:m AND lang=:l AND alias=:a');
        $base = $alias;
        $n = 1;
        while (true) {
            $check->execute([':m' => $job['module'], ':l' => $lang, ':a' => $alias]);
            if (!$check->fetchColumn()) {
                break;
            }
            $alias = $base . '-' . (++$n);
        }
        $ins = self::$db->prepare('INSERT INTO ' . self::table('alias') . ' (module, lang, alias, src_alias, item_type, item_id, field) VALUES (:m, :l, :a, :s, :t, :i, :f)');
        $ins->execute([':m' => $job['module'], ':l' => $lang, ':a' => $alias, ':s' => $srcAlias, ':t' => $job['type'], ':i' => $job['id'], ':f' => $field]);

        if (!$ex or (int) $ex['status'] !== self::STATUS_MANUAL) {
            $up = self::$db->prepare('INSERT INTO ' . self::table('content') . ' (module, item_type, item_id, lang, field, value, src_hash, status, updated)
                VALUES (:m, :t, :i, :l, :f, :v, :h, 0, ' . NV_CURRENTTIME . ') ON DUPLICATE KEY UPDATE value=VALUES(value), src_hash=VALUES(src_hash), updated=VALUES(updated)');
            $up->execute([':m' => $job['module'], ':t' => $job['type'], ':i' => $job['id'], ':l' => $lang, ':f' => $field, ':v' => $alias, ':h' => md5($srcAlias)]);
        }
    }

    private static function markError(array $jobs, string $message): void
    {
        $sth = self::$db->prepare('UPDATE ' . self::table('items') . ' SET state=2, tries=tries+1, error=:e, updated=' . NV_CURRENTTIME . ' WHERE module=:m AND item_type=:t AND item_id=:i AND lang=:l');
        foreach ($jobs as $job) {
            $sth->execute([':e' => mb_substr($message, 0, 250), ':m' => $job['module'], ':t' => $job['type'], ':i' => $job['id'], ':l' => $job['lang']]);
        }
    }

    private static function dropItem(array $it): void
    {
        $sth = self::$db->prepare('DELETE FROM ' . self::table('items') . ' WHERE module=:m AND item_type=:t AND item_id=:i AND lang=:l');
        $sth->execute([':m' => $it['module'], ':t' => $it['item_type'], ':i' => $it['item_id'], ':l' => $it['lang']]);
    }

    private static function logUsage(Translator $tr): void
    {
        if ($tr->requests < 1) {
            return;
        }
        $cfg = self::config();
        $sth = self::$db->prepare('INSERT INTO ' . self::table('usage') . ' (day, provider, model, requests, chars) VALUES (:d, :p, :mo, :r, :c)
            ON DUPLICATE KEY UPDATE requests=requests+VALUES(requests), chars=chars+VALUES(chars)');
        $sth->execute([':d' => (int) date('Ymd', NV_CURRENTTIME), ':p' => $cfg['provider'], ':mo' => (string) $cfg['model'], ':r' => $tr->requests, ':c' => $tr->charsSent]);
    }

    // ------------------------------------------------------------------
    // Sửa tay, dịch lại, thống kê
    // ------------------------------------------------------------------

    public static function getTranslation(string $module, string $type, string $id, string $lang): array
    {
        $out = [];
        $sth = self::$db->prepare('SELECT field, value, status, updated FROM ' . self::table('content') . ' WHERE module=:m AND item_type=:t AND item_id=:i AND lang=:l');
        $sth->execute([':m' => $module, ':t' => $type, ':i' => $id, ':l' => $lang]);
        while ($r = $sth->fetch(PDO::FETCH_ASSOC)) {
            $out[$r['field']] = $r;
        }

        return $out;
    }

    /**
     * Lưu bản dịch sửa tay. $lock = true thì AI không dịch đè trường này nữa
     */
    public static function saveManual(string $module, string $type, string $id, string $lang, string $field, string $value, bool $lock = true, string $srcValue = ''): void
    {
        $sth = self::$db->prepare('INSERT INTO ' . self::table('content') . ' (module, item_type, item_id, lang, field, value, src_hash, status, updated)
            VALUES (:m, :t, :i, :l, :f, :v, :h, :s, ' . NV_CURRENTTIME . ') ON DUPLICATE KEY UPDATE value=VALUES(value), src_hash=VALUES(src_hash), status=VALUES(status), updated=VALUES(updated)');
        $sth->execute([':m' => $module, ':t' => $type, ':i' => $id, ':l' => $lang, ':f' => $field, ':v' => $value, ':h' => md5($srcValue), ':s' => $lock ? self::STATUS_MANUAL : self::STATUS_AI]);

        $spec = self::getType($module, $type);
        if ($spec and ($spec['fields'][$field] ?? '') === 'alias') {
            $job = ['module' => $module, 'type' => $type, 'id' => $id];
            $value = strtolower(change_alias($value));
            self::saveAlias($job, $lang, $field, $srcValue, $value, ['status' => self::STATUS_MANUAL]);
        }
    }

    /**
     * Đưa lại các item vào hàng chờ để dịch lại (không đụng các trường đã khóa sửa tay)
     */
    public static function requeue(string $module, ?string $type = null, ?string $lang = null, bool $force = false): int
    {
        $where = 'module=' . self::$db->quote($module);
        $type !== null && $where .= ' AND item_type=' . self::$db->quote($type);
        $lang !== null && $where .= ' AND lang=' . self::$db->quote($lang);
        if ($force) {
            // Xóa mã băm để AI dịch lại cả trường không đổi (trừ trường khóa)
            self::$db->exec('UPDATE ' . self::table('content') . " SET src_hash='' WHERE status=0 AND " . $where);
        }

        return (int) self::$db->exec('UPDATE ' . self::table('items') . ' SET state=0, tries=0, row_hash=\'\' WHERE ' . $where);
    }

    public static function stats(): array
    {
        $out = [];
        $res = self::$db->query('SELECT module, item_type, lang, state, COUNT(*) AS n FROM ' . self::table('items') . ' GROUP BY module, item_type, lang, state');
        while ($r = $res->fetch(PDO::FETCH_ASSOC)) {
            $out[$r['module'] . '|' . $r['item_type']][$r['lang']][(int) $r['state']] = (int) $r['n'];
        }

        return $out;
    }

    /**
     * Thêm các cột theo ngôn ngữ ở bảng dùng chung của hệ thống cho ngôn ngữ ảo
     * (bộ đếm truy cập, tên tác vụ tự động, mẫu email). Không tạo bộ bảng dữ liệu riêng.
     */
    /**
     * File ngôn ngữ của thư viện JS (select2, lịch chọn ngày, kiểm tra form, tải tệp, trình soạn thảo...) theo mã ngôn ngữ giao diện.
     * Mã => file tiếng Anh dùng tạm khi chưa có bản của ngôn ngữ đó
     */
    public const LANG_ASSETS = [
        'assets/js/language/%s.js' => 'assets/js/language/en.js',
        'assets/js/select2/i18n/%s.js' => 'assets/js/select2/i18n/en.js',
        'assets/js/language/jquery.ui.datepicker-%s.js' => 'assets/js/language/jquery.ui.datepicker-en.js',
        'assets/js/language/jquery.validator-%s.js' => 'assets/js/language/jquery.validator-en.js',
        'assets/js/language/plupload-%s.js' => 'assets/js/language/plupload-en.js',
        'assets/js/language/flatpickr-%s.js' => 'assets/js/language/flatpickr-en.js',
        'assets/js/language/jquery.timeago-%s.js' => 'assets/js/language/jquery.timeago-en.js',
        'assets/editors/ckeditor5-classic/language/%s.js' => 'assets/editors/ckeditor5-classic/language/en.js'
    ];

    /**
     * Ngôn ngữ mới chưa có file ngôn ngữ của thư viện JS: chép bản tiếng Anh sang tên của ngôn ngữ đó,
     * để trang không báo lỗi tải JS (vd /assets/js/select2/i18n/ko.js). Trả về các file đã tạo
     */
    public static function langAssets(string $lang): array
    {
        $made = [];
        if (!preg_match('/^[a-z]{2,3}$/', $lang) or $lang === 'en' or !defined('NV_ROOTDIR')) {
            return $made;
        }
        foreach (self::LANG_ASSETS as $pattern => $en) {
            $file = NV_ROOTDIR . '/' . sprintf($pattern, $lang);
            if (is_file($file) or !is_file(NV_ROOTDIR . '/' . $en) or !is_writable(dirname($file))) {
                continue;
            }
            $content = (string) file_get_contents(NV_ROOTDIR . '/' . $en);
            if (str_contains($pattern, 'ckeditor5')) {
                // Từ điển CKEditor theo mã ngôn ngữ: đặt tên mã mới để trình soạn thảo không báo thiếu bản dịch (chữ vẫn tiếng Anh)
                $content = (string) preg_replace('/\(\{en:\{dictionary:/', '({' . $lang . ':{dictionary:', $content, 1);
            }
            $content = '/* ' . $lang . ': chưa có bản dịch của thư viện, tạm dùng tiếng Anh. Thay file này bằng bản chính thức khi có. */' . "\n" . $content;
            if (@file_put_contents($file, $content) !== false) {
                $made[] = sprintf($pattern, $lang);
            }
        }

        return $made;
    }

    public static function prepareVirtualLang($db, string $prefix, string $lang, string $source): void
    {
        if (!preg_match('/^[a-z]{2}$/', $lang) or !preg_match('/^[a-z]{2}$/', $source)) {
            return;
        }
        $has = function ($table, $col) use ($db) {
            return (bool) $db->query('SHOW COLUMNS FROM ' . $table . ' LIKE ' . $db->quote($col))->fetchColumn();
        };
        if (!$has($prefix . '_counter', $lang . '_count')) {
            $db->exec('ALTER TABLE ' . $prefix . '_counter ADD ' . $lang . "_count INT(11) NOT NULL DEFAULT '0'");
        }
        if (!$has($prefix . '_cronjobs', $lang . '_cron_name')) {
            $db->exec('ALTER TABLE ' . $prefix . '_cronjobs ADD ' . $lang . "_cron_name VARCHAR(255) NOT NULL DEFAULT ''");
            if ($has($prefix . '_cronjobs', $source . '_cron_name')) {
                $db->exec('UPDATE ' . $prefix . '_cronjobs SET ' . $lang . '_cron_name=' . $source . '_cron_name');
            }
        }
        if (!$has($prefix . '_emailtemplates', $lang . '_content')) {
            $db->exec('ALTER TABLE ' . $prefix . '_emailtemplates ADD ' . $lang . "_title varchar(250) NOT NULL DEFAULT '', ADD " . $lang . "_subject varchar(250) NOT NULL DEFAULT '', ADD " . $lang . '_content mediumtext NOT NULL');
            if ($has($prefix . '_emailtemplates', $source . '_title')) {
                $db->exec('UPDATE ' . $prefix . '_emailtemplates SET ' . $lang . '_title=' . $source . '_title');
            }
        }
        if (!$has($prefix . '_emailtemplates_categories', $lang . '_title')) {
            $db->exec('ALTER TABLE ' . $prefix . '_emailtemplates_categories ADD ' . $lang . "_title varchar(250) NOT NULL DEFAULT ''");
            if ($has($prefix . '_emailtemplates_categories', $source . '_title')) {
                $db->exec('UPDATE ' . $prefix . '_emailtemplates_categories SET ' . $lang . '_title=' . $source . '_title');
            }
        }
    }

    /**
     * Tạo các bảng dịch nếu chưa có
     */
    public static function install($db, string $prefix): void
    {
        $charset = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
        $db->exec('CREATE TABLE IF NOT EXISTS ' . $prefix . "_i18n_content (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            module varchar(50) NOT NULL DEFAULT '',
            item_type varchar(30) NOT NULL DEFAULT '',
            item_id varchar(100) NOT NULL DEFAULT '',
            lang char(2) NOT NULL DEFAULT '',
            field varchar(50) NOT NULL DEFAULT '',
            value mediumtext NOT NULL,
            src_hash char(32) NOT NULL DEFAULT '',
            status tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '0: AI, 1: sửa tay, 9: chuỗi gốc',
            updated int(11) unsigned NOT NULL DEFAULT '0',
            PRIMARY KEY (id),
            UNIQUE KEY item_field (module, item_type, item_id, lang, field),
            KEY module_lang (module, item_type, lang)
        ) " . $charset);
        $db->exec('CREATE TABLE IF NOT EXISTS ' . $prefix . "_i18n_items (
            module varchar(50) NOT NULL DEFAULT '',
            item_type varchar(30) NOT NULL DEFAULT '',
            item_id varchar(100) NOT NULL DEFAULT '',
            lang char(2) NOT NULL DEFAULT '',
            row_hash char(32) NOT NULL DEFAULT '',
            state tinyint(1) unsigned NOT NULL DEFAULT '0' COMMENT '0: chờ dịch, 1: xong, 2: lỗi',
            tries tinyint(3) unsigned NOT NULL DEFAULT '0',
            error varchar(255) NOT NULL DEFAULT '',
            updated int(11) unsigned NOT NULL DEFAULT '0',
            PRIMARY KEY (module, item_type, item_id, lang),
            KEY state (state, updated)
        ) " . $charset);
        $db->exec('CREATE TABLE IF NOT EXISTS ' . $prefix . "_i18n_alias (
            module varchar(50) NOT NULL DEFAULT '',
            lang char(2) NOT NULL DEFAULT '',
            alias varchar(250) NOT NULL DEFAULT '',
            src_alias varchar(250) NOT NULL DEFAULT '',
            item_type varchar(30) NOT NULL DEFAULT '',
            item_id varchar(100) NOT NULL DEFAULT '',
            field varchar(50) NOT NULL DEFAULT 'alias',
            PRIMARY KEY (module, lang, alias),
            KEY src (module, lang, src_alias),
            KEY item (module, item_type, item_id)
        ) " . $charset);
        $db->exec('CREATE TABLE IF NOT EXISTS ' . $prefix . "_i18n_usage (
            day int(8) unsigned NOT NULL DEFAULT '0',
            provider varchar(20) NOT NULL DEFAULT '',
            model varchar(100) NOT NULL DEFAULT '',
            requests int(11) unsigned NOT NULL DEFAULT '0',
            chars bigint(20) unsigned NOT NULL DEFAULT '0',
            PRIMARY KEY (day, provider, model)
        ) " . $charset);
    }
}
