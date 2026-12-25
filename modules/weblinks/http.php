<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/**
 * Địa chỉ http/https hợp lệ
 */
function nv_weblinks_valid_url($url)
{
    if ($url === '' or strlen($url) > 700 or preg_match('/[\x00-\x20"\'<>\\\\`]/', $url)) {
        return false;
    }
    $p = parse_url($url);

    return !empty($p['host']) and in_array(strtolower($p['scheme'] ?? ''), ['http', 'https'], true) and !isset($p['user']) and !isset($p['pass']);
}

/**
 * IP công khai: chặn gọi vào mạng nội bộ của máy chủ (SSRF)
 */
function nv_weblinks_public_ip($ip)
{
    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        return false;
    }
    $n = ip2long($ip);
    // 100.64.0.0/10, 198.18.0.0/15, multicast
    return ($n & 0xFFC00000) !== ip2long('100.64.0.0') and ($n & 0xFFFE0000) !== ip2long('198.18.0.0') and (int) $ip < 224;
}

/**
 * Tải một địa chỉ bên ngoài, tự theo chuyển hướng để kiểm tra IP ở từng bước
 *
 * @return array code (0 nếu không kết nối được), body, type, url (địa chỉ cuối), error: ''|blocked|dns|connect|nocurl
 */
function nv_weblinks_fetch($url, $maxbytes = 300000, $timeout = 10)
{
    $result = ['code' => 0, 'body' => '', 'type' => '', 'url' => $url, 'error' => ''];
    if (!function_exists('curl_init')) {
        return ['error' => 'nocurl'] + $result;
    }
    for ($hop = 0; $hop < 5; ++$hop) {
        $result['url'] = $url;
        if (!nv_weblinks_valid_url($url)) {
            return ['error' => 'blocked'] + $result;
        }
        $p = parse_url($url);
        $host = $p['host'];
        $port = $p['port'] ?? (strtolower($p['scheme']) === 'https' ? 443 : 80);
        if (!in_array($port, [80, 443, 8080, 8443], true)) {
            return ['error' => 'blocked'] + $result;
        }
        $ascii = (function_exists('idn_to_ascii') ? idn_to_ascii($host) : $host) ?: $host;
        $ips = filter_var($ascii, FILTER_VALIDATE_IP) ? [$ascii] : (gethostbynamel($ascii) ?: []);
        if (empty($ips)) {
            return ['error' => 'dns'] + $result;
        }
        foreach ($ips as $ip) {
            if (!nv_weblinks_public_ip($ip)) {
                return ['error' => 'blocked'] + $result;
            }
        }
        $body = '';
        $location = '';
        $ch = curl_init(str_replace($host, $ascii, $url));
        curl_setopt_array($ch, [
            // Ghim đúng IP vừa kiểm tra
            CURLOPT_RESOLVE => [$ascii . ':' . $port . ':' . $ips[0]],
            CURLOPT_PROXY => '',
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_CONNECTTIMEOUT => min(5, $timeout),
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_ENCODING => '',
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; VinCMS-LinkCheck/1.0)',
            CURLOPT_HTTPHEADER => ['Accept: text/html,application/xhtml+xml,image/*,*/*;q=0.8'],
            CURLOPT_HEADERFUNCTION => function ($ch, $line) use (&$location) {
                stripos($line, 'location:') === 0 and $location = trim(substr($line, 9));

                return strlen($line);
            },
            // Đủ dung lượng cần thì ngắt
            CURLOPT_WRITEFUNCTION => function ($ch, $data) use (&$body, $maxbytes) {
                $body .= $data;

                return strlen($body) > $maxbytes ? 0 : strlen($data);
            }
        ]);
        curl_exec($ch);
        $result['code'] = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $result['type'] = (string) curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        unset($ch);

        if ($result['code'] >= 300 and $result['code'] < 400 and $location !== '') {
            $url = nv_weblinks_absolute($url, $location);
            continue;
        }
        $result['body'] = $body;
        $result['code'] or $result['error'] = 'connect';

        return $result;
    }

    // Chuyển hướng quá nhiều lần
    return $result;
}

/**
 * ok, broken hoặc unknown
 */
function nv_weblinks_state(array $res)
{
    if (in_array($res['error'], ['blocked', 'nocurl'], true) or in_array($res['code'], [401, 403, 405, 429, 503], true)) {
        return 'unknown';
    }

    return ($res['code'] >= 200 and $res['code'] < 300) ? 'ok' : 'broken';
}

/**
 * Ghép địa chỉ tương đối với địa chỉ gốc
 */
function nv_weblinks_absolute($base, $href)
{
    if (preg_match('/^https?:\/\//i', $href)) {
        return $href;
    }
    $p = parse_url($base);
    if (str_starts_with($href, '//')) {
        return $p['scheme'] . ':' . $href;
    }
    $root = $p['scheme'] . '://' . $p['host'] . (isset($p['port']) ? ':' . $p['port'] : '');
    if (str_starts_with($href, '/')) {
        return $root . $href;
    }

    return $root . preg_replace('/[^\/]*$/', '', $p['path'] ?? '/') . $href;
}

/**
 * Đọc tiêu đề, mô tả, từ khoá, ảnh đại diện từ mã HTML. Trả về chữ thuần (chưa mã hoá HTML)
 */
function nv_weblinks_parse_meta($html, $type, $url)
{
    $charset = preg_match('/charset=["\']?\s*([A-Za-z0-9\-_]+)/i', $type . ' ' . substr($html, 0, 4096), $m) ? strtoupper($m[1]) : 'UTF-8';
    if ($charset !== 'UTF-8' and function_exists('iconv')) {
        $html = @iconv($charset, 'UTF-8//IGNORE', $html) ?: $html;
    }
    function_exists('mb_convert_encoding') and $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');

    $meta = [];
    preg_match_all('/<meta\s[^>]*>/i', $html, $tags);
    foreach ($tags[0] as $tag) {
        preg_match_all('/([a-z:\-]+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/i', $tag, $a, PREG_SET_ORDER);
        $attr = [];
        foreach ($a as $x) {
            $attr[strtolower($x[1])] = $x[3] ?? $x[2];
        }
        $name = strtolower($attr['property'] ?? $attr['name'] ?? '');
        $name !== '' and !isset($meta[$name]) and $meta[$name] = $attr['content'] ?? '';
    }
    $title = $meta['og:title'] ?? (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $m) ? $m[1] : '');
    $clean = fn($s, $len) => mb_substr(trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) $s, ENT_QUOTES | ENT_HTML5, 'UTF-8'))) ?? ''), 0, $len);
    $image = html_entity_decode((string) ($meta['og:image'] ?? $meta['twitter:image'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');

    // Không có ảnh đại diện thì lấy biểu tượng của trang (file .ico GD không đọc được nên bỏ qua)
    if ($image === '') {
        preg_match_all('/<link\s[^>]*>/i', $html, $links);
        foreach (['apple-touch-icon', 'icon'] as $want) {
            foreach ($links[0] as $tag) {
                if (preg_match('/rel\s*=\s*["\'](?:shortcut )?' . $want . '["\']/i', $tag) and preg_match('/href\s*=\s*["\']([^"\']+\.(?:png|jpe?g|webp|gif)(?:\?[^"\']*)?)["\']/i', $tag, $h)) {
                    $image = html_entity_decode($h[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    break 2;
                }
            }
        }
    }

    return [
        'title' => $clean($title, 250),
        'description' => $clean($meta['og:description'] ?? $meta['description'] ?? '', 300),
        'keywords' => $clean($meta['keywords'] ?? '', 250),
        'image' => $image === '' ? '' : nv_weblinks_absolute($url, $image)
    ];
}

/**
 * Tải ảnh về thư mục của module. Ảnh được vẽ lại bằng GD để bỏ mọi dữ liệu lạ kèm theo
 *
 * @return string tên file hoặc rỗng
 */
function nv_weblinks_save_image($module_upload, $url)
{
    if (!function_exists('imagecreatefromstring')) {
        return '';
    }
    $res = nv_weblinks_fetch($url, 4000000, 10);
    if ($res['code'] != 200 or strlen($res['body']) > 4000000) {
        return '';
    }
    $info = @getimagesizefromstring($res['body']);
    if (empty($info) or !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP], true) or $info[0] * $info[1] > 16000000) {
        return '';
    }
    $src = @imagecreatefromstring($res['body']);
    if (!$src) {
        return '';
    }
    $w = min(640, $info[0]);
    $h = max(1, (int) round($info[1] * $w / $info[0]));
    $dst = imagecreatetruecolor($w, $h);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $info[0], $info[1]);
    $webp = function_exists('imagewebp');
    $file = 'auto-' . substr(md5($url), 0, 16) . ($webp ? '.webp' : '.png');
    $path = NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/' . $file;

    return (($webp ? @imagewebp($dst, $path, 82) : @imagepng($dst, $path)) ? $file : '');
}
