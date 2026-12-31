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

// Module chỉ chạy trên VinCMS
if (!defined('VINCMS_VERSION')) {
    exit('VinQueXam chỉ chạy trên VinCMS (https://vincms.com)');
}

use NukeViet\Module\quexam\Xam\Registry;
use NukeViet\Module\quexam\Xam\XamSet;

if (!function_exists('quexam_table')) {
    // Trạng thái câu hỏi AI
    define('QUEXAM_UNPAID', 0);
    define('QUEXAM_PAID', 1);
    define('QUEXAM_ANSWERED', 2);
    define('QUEXAM_FAILED', 3);
    define('QUEXAM_REFUNDED', 4);
    define('QUEXAM_WORKING', 5);

    // Trường của bộ quẻ quản trị sửa được (rỗng = dùng mặc định trong Registry)
    define('QUEXAM_SET_FIELDS', ['slug', 'title', 'name_short', 'han_name', 'intro', 'about', 'levels', 'extra_fields', 'skin', 'color1', 'color2', 'icon', 'image', 'list_title', 'list_intro', 'seo_title', 'seo_desc', 'seo_keywords']);

    // Đoạn đường dẫn không được dùng làm slug bộ quẻ
    define('QUEXAM_RESERVED', ['main', 'sitemap', 'danh-sach', 'rss', 'search', 'ajax']);

    function quexam_table(string $module_data): string
    {
        return NV_PREFIXLANG . '_' . $module_data;
    }

    /**
     * Mọi bộ quẻ (kể cả đang tắt), xếp theo thứ tự. Tự thêm dòng cho bộ mới có trong Registry.
     *
     * @return XamSet[] [set_key => bộ quẻ]
     */
    function quexam_sets(string $module_data, bool $reload = false): array
    {
        global $db;

        static $cache = [];
        if (isset($cache[$module_data]) and !$reload) {
            return $cache[$module_data];
        }
        $table = quexam_table($module_data) . '_sets';
        $defaults = Registry::defaults();
        $rows = [];
        $result = $db->query('SELECT * FROM ' . $table . ' ORDER BY weight, set_key');
        while ($row = $result->fetch()) {
            $rows[$row['set_key']] = $row;
        }
        $new = array_diff_key($defaults, $rows);
        if ($new) {
            $sth = $db->prepare('INSERT IGNORE INTO ' . $table . ' (set_key, is_custom, active, weight) VALUES (?, 0, 1, ?)');
            foreach ($new as $key => $def) {
                $sth->execute([$key, (int) $def['weight']]);
                $rows[$key] = ['set_key' => $key, 'is_custom' => 0, 'active' => 1, 'weight' => (int) $def['weight'], 'total' => 0];
            }
        }
        $list = [];
        foreach ($rows as $key => $row) {
            if (!empty($row['is_custom'])) {
                $base = ['key' => $key] + Registry::blank();
            } elseif (isset($defaults[$key])) {
                $base = $defaults[$key];
                // Chữ mặc định viết trong code: dịch qua kho chuỗi khi khách xem ngôn ngữ khác
                foreach (['title', 'name_short', 'intro', 'about', 'list_title', 'list_intro', 'seo_title', 'seo_desc', 'seo_keywords'] as $_f) {
                    if (isset($base[$_f]) and is_string($base[$_f]) and $base[$_f] !== '') {
                        $base[$_f] = nv_t($base[$_f], 'quexam');
                    }
                }
            } else {
                // Bộ có sẵn đã bị bỏ khỏi Registry ở bản mới: bỏ qua, giữ dữ liệu
                continue;
            }
            foreach (QUEXAM_SET_FIELDS as $f) {
                $v = trim((string) ($row[$f] ?? ''));
                if ($v === '-') {
                    $base[$f] = '';
                } elseif ($v !== '') {
                    $base[$f] = $v;
                }
            }
            if ((int) ($row['total'] ?? 0) > 0) {
                $base['total'] = (int) $row['total'];
            }
            $base['active'] = (int) $row['active'];
            $base['weight'] = (int) $row['weight'];
            $base['is_custom'] = (int) ($row['is_custom'] ?? 0);
            $base['default_total'] = (int) ($defaults[$key]['total'] ?? 0);
            if ($base['slug'] === '') {
                $base['slug'] = 'xam-' . $key;
            }
            $list[$key] = new XamSet($base);
        }
        uasort($list, static fn ($a, $b) => [$a->data()['weight'], $a->key()] <=> [$b->data()['weight'], $b->key()]);

        return $cache[$module_data] = $list;
    }

    /**
     * Bộ quẻ đang bật [slug => bộ quẻ]
     */
    function quexam_active_sets(string $module_data): array
    {
        $out = [];
        foreach (quexam_sets($module_data) as $set) {
            if ($set->active()) {
                $out[$set->slug()] = $set;
            }
        }

        return $out;
    }

    function quexam_url(string $module, string $path = '', array $query = [], bool $rewrite = true): string
    {
        $url = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module . ($path !== '' ? '&' . NV_OP_VARIABLE . '=' . $path : '');
        foreach ($query as $k => $v) {
            $url .= '&' . $k . '=' . rawurlencode((string) $v);
        }

        return $rewrite ? nv_url_rewrite($url, true) : $url;
    }

    /**
     * Các thư mục tìm tệp giao diện ngoài site của một bộ quẻ, theo thứ tự ưu tiên:
     * skins/{skin} rồi skins/default rồi thư mục gốc của module, ở giao diện đang dùng trước, giao diện mặc định sau.
     * Nhờ vậy một bộ giao diện riêng chỉ cần chứa những tệp nó muốn thay.
     */
    function quexam_tpl_dirs(string $module, string $skin = 'default'): array
    {
        global $global_config, $site_mods;

        $m = $site_mods[$module] ?? [];
        $mdirs = array_unique(array_filter([$m['module_theme'] ?? '', $m['module_file'] ?? 'quexam']));
        $themes = array_unique(array_filter([$global_config['module_theme'] ?? '', $global_config['site_theme'] ?? '', defined('NV_DEFAULT_SITE_THEME') ? NV_DEFAULT_SITE_THEME : 'default', 'default']));
        $dirs = [];
        foreach (array_unique([$skin, 'default']) as $sk) {
            foreach ($mdirs as $md) {
                foreach ($themes as $th) {
                    $dirs[] = NV_ROOTDIR . '/themes/' . $th . '/modules/' . $md . '/skins/' . $sk;
                }
            }
        }
        foreach ($mdirs as $md) {
            foreach ($themes as $th) {
                $dirs[] = NV_ROOTDIR . '/themes/' . $th . '/modules/' . $md;
            }
        }

        return array_values(array_filter(array_unique($dirs), 'is_dir'));
    }

    /**
     * Các bộ giao diện có sẵn (thư mục trong skins/)
     */
    function quexam_skins(): array
    {
        $out = [];
        foreach (glob(NV_ROOTDIR . '/themes/*/modules/quexam/skins/*', GLOB_ONLYDIR) ?: [] as $dir) {
            $name = basename($dir);
            if (preg_match('/^[a-z0-9_\-]{1,50}$/', $name)) {
                $out[$name] = $name;
            }
        }
        ksort($out);

        return ['default' => 'default'] + $out;
    }

    function quexam_tpl(string $file, string $module, array $assign, bool $admin = false, string $skin = 'default'): string
    {
        global $nv_Lang;

        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir($admin ? get_module_tpl_dir($file, false, $module) : quexam_tpl_dirs($module, $skin));
        $tpl->assign('LANG', $nv_Lang);
        foreach ($assign as $key => $value) {
            $tpl->assign($key, $value);
        }

        return $tpl->fetch($file);
    }

    /**
     * CSS riêng của bộ giao diện: themes/{giao diện}/css/quexam-{skin}.css (nếu có)
     */
    function quexam_skin_css(string $skin): void
    {
        global $my_head, $global_config;

        if ($skin === 'default') {
            return;
        }
        foreach (array_unique(array_filter([$global_config['module_theme'] ?? '', $global_config['site_theme'] ?? '', 'default'])) as $th) {
            if (is_file(NV_ROOTDIR . '/themes/' . $th . '/css/quexam-' . $skin . '.css')) {
                $my_head .= '<link rel="stylesheet" href="' . NV_STATIC_URL . 'themes/' . $th . '/css/quexam-' . $skin . '.css">' . PHP_EOL;

                return;
            }
        }
    }

    /**
     * Ảnh của bộ giao diện đặt ở themes/{giao diện}/images/quexam/{skin}/: [tên tệp không đuôi, gạch ngang thành gạch dưới => URL]
     * và ảnh từng quẻ ở thư mục con que/ (que-01.jpg...): ['que' => [số quẻ => URL]]. Tệp nào chưa có thì giao diện dùng hình vẽ thay thế.
     */
    function quexam_skin_images(string $skin): array
    {
        global $global_config;

        static $cache = [];
        if (isset($cache[$skin])) {
            return $cache[$skin];
        }
        $out = ['que' => []];
        foreach (array_reverse(array_unique(array_filter([$global_config['module_theme'] ?? '', $global_config['site_theme'] ?? '', 'default']))) as $th) {
            $dir = NV_ROOTDIR . '/themes/' . $th . '/images/quexam/' . $skin;
            foreach (glob($dir . '/*.{png,jpg,jpeg,webp,svg}', GLOB_BRACE) ?: [] as $file) {
                $out[str_replace('-', '_', pathinfo($file, PATHINFO_FILENAME))] = NV_STATIC_URL . 'themes/' . $th . '/images/quexam/' . $skin . '/' . basename($file);
            }
            foreach (glob($dir . '/que/que-*.{png,jpg,jpeg,webp}', GLOB_BRACE) ?: [] as $file) {
                if (preg_match('/^que-0*([1-9][0-9]*)$/', pathinfo($file, PATHINFO_FILENAME), $m)) {
                    $out['que'][(int) $m[1]] = NV_STATIC_URL . 'themes/' . $th . '/images/quexam/' . $skin . '/que/' . basename($file);
                }
            }
        }

        return $cache[$skin] = $out;
    }

    function quexam_money(int $amount): string
    {
        return number_format($amount, 0, ',', '.') . ' đ';
    }

    /**
     * Câu trả lời AI: chuyển văn bản thường (có **đậm**, gạch đầu dòng) sang HTML an toàn
     */
    function quexam_format_answer(string $text): string
    {
        $text = htmlspecialchars(trim(str_replace("\r", '', $text)), ENT_QUOTES, 'UTF-8');
        $text = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $text);
        $html = '';
        $inList = false;
        foreach (explode("\n", $text) as $line) {
            $line = trim($line);
            if (preg_match('/^(?:[-*•]|\d+[\.\)])\s+(.+)$/u', $line, $m)) {
                if (!$inList) {
                    $html .= '<ul>';
                    $inList = true;
                }
                $html .= '<li>' . $m[1] . '</li>';
                continue;
            }
            if ($inList) {
                $html .= '</ul>';
                $inList = false;
            }
            if ($line !== '') {
                $html .= '<p>' . preg_replace('/^#+\s*/', '', $line) . '</p>';
            }
        }

        return $html . ($inList ? '</ul>' : '');
    }

    /**
     * Gọi Google Gemini. Trả về ['ok' => bool, 'text' => string, 'error' => string, 'tokens' => int]
     */
    function quexam_gemini(array $config, string $system, string $prompt): array
    {
        $key = trim((string) ($config['gemini_key'] ?? ''));
        $model = preg_replace('/[^a-zA-Z0-9\.\-_]/', '', (string) ($config['gemini_model'] ?? '')) ?: 'gemini-2.5-flash';
        if ($key === '') {
            return ['ok' => false, 'text' => '', 'error' => 'Chưa nhập API key Gemini', 'tokens' => 0];
        }
        $body = json_encode([
            'systemInstruction' => ['parts' => [['text' => $system]]],
            'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
            'generationConfig' => [
                'temperature' => max(0, min(2, (float) ($config['ai_temperature'] ?? 0.7))),
                'maxOutputTokens' => max(128, min(8192, (int) ($config['ai_max_tokens'] ?? 2048)))
            ] + (preg_match('/^gemini-2\.5-flash/', $model) ? ['thinkingConfig' => ['thinkingBudget' => 0]] : [])
        ], JSON_UNESCAPED_UNICODE);
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent';
        $headers = ['Content-Type: application/json', 'x-goog-api-key: ' . $key];

        // Cho phép kiểm thử bằng hàm giả lập
        if (isset($GLOBALS['quexam_http_mock']) and is_callable($GLOBALS['quexam_http_mock'])) {
            [$code, $raw] = ($GLOBALS['quexam_http_mock'])($url, $headers, $body);
        } elseif (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $body,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT => 60
            ]);
            $raw = (string) curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err = curl_error($ch);
            curl_close($ch);
            if ($raw === '' and $err !== '') {
                return ['ok' => false, 'text' => '', 'error' => 'Không kết nối được Gemini: ' . $err, 'tokens' => 0];
            }
        } else {
            $ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => implode("\r\n", $headers), 'content' => $body, 'timeout' => 60, 'ignore_errors' => true]]);
            $raw = (string) @file_get_contents($url, false, $ctx);
            $code = isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m) ? (int) $m[1] : 0;
        }
        $data = json_decode($raw, true);
        if ($code !== 200 or !is_array($data)) {
            $msg = is_array($data) ? ($data['error']['message'] ?? '') : '';

            return ['ok' => false, 'text' => '', 'error' => 'Gemini trả lỗi ' . $code . ($msg !== '' ? ': ' . mb_substr($msg, 0, 200) : ''), 'tokens' => 0];
        }
        $text = '';
        foreach ($data['candidates'][0]['content']['parts'] ?? [] as $p) {
            if (empty($p['thought'])) {
                $text .= $p['text'] ?? '';
            }
        }
        if (trim($text) === '') {
            $reason = $data['candidates'][0]['finishReason'] ?? ($data['promptFeedback']['blockReason'] ?? 'không rõ');

            return ['ok' => false, 'text' => '', 'error' => 'Gemini không trả nội dung (' . $reason . ')', 'tokens' => 0];
        }

        return ['ok' => true, 'text' => trim($text), 'error' => '', 'tokens' => (int) ($data['usageMetadata']['totalTokenCount'] ?? 0)];
    }

    // Lời nhắc hệ thống mặc định khi giải quẻ xăm
    function quexam_default_prompt(): string
    {
        return "Bạn là trợ lý giải quẻ xăm.\n"
            . "Quy tắc:\n"
            . "- Trả lời bằng tiếng Việt, xưng \"em\" và gọi người hỏi là \"anh/chị\", giọng ôn hòa, dễ hiểu.\n"
            . "- Chỉ dựa trên NỘI DUNG QUẺ được cung cấp (bộ quẻ, bài thơ, lời giải, loại quẻ) và thông tin người xin quẻ nếu có. Không tự đặt thêm câu thơ hay lời giải gốc khác với nội dung đó.\n"
            . "- Nếu người xin quẻ có nêu việc muốn hỏi, điều khấn nguyện hoặc năm sinh, hãy liên hệ lời quẻ với hoàn cảnh đó.\n"
            . "- Trả lời đúng trọng tâm câu hỏi, khoảng 150 đến 300 từ, có thể dùng gạch đầu dòng.\n"
            . "- Quẻ xăm là kiến thức dân gian mang tính tham khảo: không khẳng định tuyệt đối, không gieo lo lắng, quẻ xấu thì nói nhẹ nhàng và luôn kèm lời khuyên tích cực.\n"
            . "- Không đưa lời khuyên y tế, pháp lý, đầu tư tài chính cụ thể; với các vấn đề đó hãy khuyên hỏi chuyên gia.\n"
            . "- Từ chối nhẹ nhàng những câu hỏi không liên quan đến quẻ xăm.";
    }

    function quexam_system_prompt(array $config): string
    {
        return (trim((string) ($config['ai_prompt'] ?? '')) ?: quexam_default_prompt()) . (function_exists('nv_i18n_ai_reply_rule') ? nv_i18n_ai_reply_rule() : '');
    }

    /**
     * Tạo sẵn các dòng quẻ 1..total() của một bộ (nội dung trống, quản trị nhập sau)
     */
    function quexam_que_ensure(string $module_data, XamSet $set): void
    {
        global $db;

        static $done = [];
        if (isset($done[$module_data . $set->key()])) {
            return;
        }
        $done[$module_data . $set->key()] = true;
        $table = quexam_table($module_data) . '_que';
        $sth = $db->prepare('SELECT COUNT(*) FROM ' . $table . ' WHERE set_key = ? AND num <= ?');
        $sth->execute([$set->key(), $set->total()]);
        if ((int) $sth->fetchColumn() >= $set->total()) {
            return;
        }
        $ins = $db->prepare('INSERT IGNORE INTO ' . $table . ' (set_key, num) VALUES (?, ?)');
        for ($i = 1; $i <= $set->total(); $i++) {
            $ins->execute([$set->key(), $i]);
        }
    }

    /**
     * Một quẻ. $public = true: chỉ lấy quẻ được phép hiện ngoài site
     */
    function quexam_que_get(string $module_data, XamSet $set, int $num, bool $public = true): array
    {
        global $db;

        $sth = $db->prepare('SELECT * FROM ' . quexam_table($module_data) . '_que WHERE set_key = ? AND num = ?' . ($public ? ' AND ' . $set->publicSql() : ''));
        $sth->execute([$set->key(), $num]);

        return $sth->fetch() ?: [];
    }

    /**
     * Lượt xin quẻ, chỉ trả về khi đúng mã bí mật (người khác không xem được lời khấn)
     */
    function quexam_draw_get(string $module_data, int $id, string $token): array
    {
        global $db;

        if ($id <= 0 or !preg_match('/^[a-f0-9]{32}$/', $token)) {
            return [];
        }
        $sth = $db->prepare('SELECT * FROM ' . quexam_table($module_data) . '_draw WHERE id = ?');
        $sth->execute([$id]);
        $row = $sth->fetch();

        return ($row and hash_equals($row['token'], $token)) ? $row : [];
    }

    // ---------- Ví (module ewallet) ----------

    function quexam_wallet_ready(): bool
    {
        global $site_mods;

        return isset($site_mods['ewallet']) and is_file(NV_ROOTDIR . '/modules/ewallet/Wallet.php') and is_file(NV_ROOTDIR . '/modules/ewallet/api.php');
    }

    function quexam_wallet(): ?object
    {
        global $db, $db_config;

        if (!quexam_wallet_ready()) {
            return null;
        }
        require_once NV_ROOTDIR . '/modules/ewallet/Wallet.php';
        require_once NV_ROOTDIR . '/modules/ewallet/api.php';

        return new \EWallet($db, $db_config['prefix']);
    }

    // Mã đối tượng của hóa đơn: {lang}.{module_data}.{id}, quá 40 ký tự thì rút gọn tên bảng
    function quexam_obj_id(string $module_data, int $id): string
    {
        $obj = NV_LANG_DATA . '.' . $module_data . '.' . $id;

        return strlen($obj) <= 40 ? $obj : NV_LANG_DATA . '.~' . hash('crc32b', $module_data) . '.' . $id;
    }
}
