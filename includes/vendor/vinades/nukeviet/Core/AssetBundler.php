<?php

/**
 * VinCMS - phát triển từ NukeViet CMS 5.x
 * @license GNU/GPL version 2 or any later version
 * @see https://vincms.com
 */

namespace NukeViet\Core;

/**
 * Gộp các file CSS, JS lõi (trang nào cũng dùng) thành một file, lưu trong thư mục assets.
 *
 * - Chỉ gộp những file nằm liền nhau nên không đổi thứ tự chạy.
 * - Tên file gộp đổi khi file nguồn đổi, không cần xóa cache bằng tay.
 * - Không đọc hoặc không ghi được thì giữ nguyên các file gốc.
 */
class AssetBundler
{
    private const JS_CORE = '#^(assets/js/language/[a-z]{2}\.js|assets/js/DOMPurify/purify[0-9]?(\.min)?\.js|assets/js/(global|site)(\.min)?\.js|themes/[^/]+/js/(nv\.main|nv\.custom|bootstrap\.bundle)(\.min)?\.js)$#';
    private const CSS_CORE = '#^(assets/css/core\.[rd](\.rtl)?(\.min)?\.css|themes/[^/]+/css/style(\.[rd])?(\.rtl)?\.css)$#';

    // File gộp cũ hơn khoảng này sẽ được dọn khi tạo file gộp mới
    private const KEEP_SECONDS = 2592000;

    private $rootdir;
    private $base_siteurl;

    public function __construct(string $rootdir, string $base_siteurl)
    {
        $this->rootdir = rtrim($rootdir, '/');
        $this->base_siteurl = $base_siteurl;
    }

    /**
     * @param array $tags Danh sách thẻ <script> theo đúng thứ tự chạy
     * @param string $nonce
     * @return array
     */
    public function js(array $tags, string $nonce = ''): array
    {
        $tags = $this->moveBootstrap(array_values($tags));

        return $this->bundle($tags, 'js', function (string $url) use ($nonce) {
            return '<script' . ($nonce !== '' ? ' nonce="' . $nonce . '"' : '') . ' src="' . $url . '"></script>';
        });
    }

    /**
     * @param array $tags Danh sách thẻ <link rel="stylesheet">
     * @return array
     */
    public function css(array $tags): array
    {
        return $this->bundle(array_values($tags), 'css', function (string $url) {
            return '<link rel="stylesheet" href="' . $url . '">';
        });
    }

    /**
     * Đường dẫn tương đối (so với gốc site) nếu thẻ trỏ tới file lõi được phép gộp
     */
    private function corePath(string $tag, string $type): string
    {
        if ($type == 'js') {
            // Không đụng tới script có async, defer, module hoặc kiểu đặc biệt
            if (!preg_match('#^<script\b([^>]*)>\s*</script>$#is', trim($tag), $m) or preg_match('#\s(async|defer|data-show|integrity)\b|type\s*=\s*["\'](?!text/javascript)#i', $m[1])) {
                return '';
            }
            $attr = 'src';
        } else {
            if (preg_match('#\s(integrity|disabled)\b|\smedia\s*=\s*["\'](?!all["\'])#i', $tag)) {
                return '';
            }
            $attr = 'href';
        }
        if (!preg_match('#\s' . $attr . '\s*=\s*["\']\s*([^"\']+?)\s*["\']#i', $tag, $m) or !str_starts_with($m[1], $this->base_siteurl)) {
            return '';
        }
        $path = preg_replace('/[?#].*$/', '', substr($m[1], strlen($this->base_siteurl)));
        if (str_contains($path, '..') or !preg_match($type == 'js' ? self::JS_CORE : self::CSS_CORE, $path)) {
            return '';
        }

        return is_file($this->rootdir . '/' . $path) ? $path : '';
    }

    /**
     * Đưa Bootstrap (nằm cuối trang) lên ngay sau nv.custom.js để gộp chung
     */
    private function moveBootstrap(array $tags): array
    {
        $anchor = $bootstrap = null;
        foreach ($tags as $key => $tag) {
            $path = $this->corePath($tag, 'js');
            if (preg_match('#/js/nv\.custom(\.min)?\.js$#', $path)) {
                $anchor = $key;
            } elseif (preg_match('#/js/bootstrap\.bundle(\.min)?\.js$#', $path)) {
                $bootstrap = $key;
            }
        }
        if ($anchor === null or $bootstrap === null or $bootstrap < $anchor) {
            return $tags;
        }
        $tag = $tags[$bootstrap];
        array_splice($tags, $bootstrap, 1);
        array_splice($tags, $anchor + 1, 0, [$tag]);

        return $tags;
    }

    private function bundle(array $tags, string $type, callable $maketag): array
    {
        $result = $group = [];
        $flush = function () use (&$result, &$group, $type, $maketag) {
            $url = count($group) > 1 ? $this->build(array_keys($group), $type) : '';
            if ($url !== '') {
                $result[] = $maketag($url);
            } else {
                array_push($result, ...array_values($group));
            }
            $group = [];
        };

        foreach ($tags as $tag) {
            $path = $this->corePath($tag, $type);
            if ($path === '') {
                $flush();
                $result[] = $tag;
            } elseif (!isset($group[$path])) {
                $group[$path] = $tag;
            }
        }
        $flush();

        return $result;
    }

    /**
     * @return string URL file gộp, rỗng nếu không tạo được
     */
    private function build(array $paths, string $type): string
    {
        $signature = $this->base_siteurl;
        foreach ($paths as $path) {
            $file = $this->rootdir . '/' . $path;
            $signature .= '|' . $path . ':' . filemtime($file) . ':' . filesize($file);
        }
        $name = 'vin-' . substr(md5($signature), 0, 16) . '.' . $type;
        $dir = $this->rootdir . '/assets/' . $type;
        $url = $this->base_siteurl . 'assets/' . $type . '/' . $name;
        if (is_file($dir . '/' . $name)) {
            return $url;
        }
        if (!is_dir($dir) or !is_writable($dir)) {
            return '';
        }

        // Dấu ; đầu file: mọi lần gộp đều chạy cùng một chế độ, không phụ thuộc 'use strict' của file đứng đầu
        $content = $type == 'js' ? ';' : '';
        foreach ($paths as $path) {
            $code = file_get_contents($this->rootdir . '/' . $path);
            if ($code === false) {
                return '';
            }
            $code = preg_replace(['/^\xEF\xBB\xBF/', '#^//[\#@] sourceMappingURL=.*$#m', '#/\*[\#@] sourceMappingURL=.*?\*/#'], '', $code);
            if ($type == 'css') {
                // @import chỉ hợp lệ ở đầu file nên không gộp được
                if (preg_match('/@import\s/i', $code)) {
                    return '';
                }
                $code = $this->fixCssUrls(preg_replace('/@charset\s+[^;]+;/i', '', $code), dirname($path));
                $content .= $code . "\n";
            } else {
                $content .= "\n" . $code . "\n;";
            }
        }
        $type == 'css' && $content = '@charset "UTF-8";' . "\n" . $content;

        $tmp = $dir . '/' . $name . '.' . bin2hex(random_bytes(4)) . '.tmp';
        if (file_put_contents($tmp, $content) !== strlen($content) or !rename($tmp, $dir . '/' . $name)) {
            is_file($tmp) && unlink($tmp);

            return '';
        }
        $this->cleanup($dir, $type, $name);

        return $url;
    }

    /**
     * Đổi url() tương đối thành đường dẫn tính từ gốc site
     */
    private function fixCssUrls(string $css, string $basedir): string
    {
        return preg_replace_callback('/url\(\s*(["\']?)(?![a-z][a-z0-9+.\-]*:|\/|\#)([^"\')]+)\1\s*\)/i', function ($m) use ($basedir) {
            $parts = [];
            preg_match('/^([^?#]*)(.*)$/s', trim($m[2]), $url);
            foreach (explode('/', $basedir . '/' . $url[1]) as $part) {
                if ($part === '..') {
                    array_pop($parts);
                } elseif ($part !== '' and $part !== '.') {
                    $parts[] = $part;
                }
            }

            return 'url(' . $m[1] . $this->base_siteurl . implode('/', $parts) . $url[2] . $m[1] . ')';
        }, $css);
    }

    private function cleanup(string $dir, string $type, string $current): void
    {
        foreach (glob($dir . '/vin-*.' . $type) ?: [] as $file) {
            if (basename($file) !== $current and filemtime($file) < time() - self::KEEP_SECONDS) {
                unlink($file);
            }
        }
    }
}
