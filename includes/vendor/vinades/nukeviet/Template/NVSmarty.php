<?php

/**
 * NukeViet Content Management System
 * @version 5.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2026 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

namespace NukeViet\Template;

use Smarty\Smarty;

/**
 * Class này mặc định sửa dụng sau khi core được load
 * Các hằng, tài nguyên nghiễm nhiên dùng được
 */
class NVSmarty extends Smarty
{
    const COMPILEDIR = 'smarty-compile';
    const CACHEDIR = 'smarty-cache';

    /**
     * Smarty::__construct()
     *
     * @param mixed $config
     */
    public function __construct($config = [])
    {
        if (empty($config)) {
            global $global_config;
            $config = $global_config;
        }

        parent::__construct();

        /*
         * Bật chế độ nhà phát triển thì
         * - Bật debug
         * - //Biên dịch tpl mỗi khi truy vấn
         * - Kiểm tra thay đổi của file tpl để biên dịch lại mỗi truy vấn
         */
        if (NV_DEBUG and defined('NV_IS_ADMIN')) {
            //$this->force_compile = true;
            $this->debugging = true;
            $this->compile_check = Smarty::COMPILECHECK_ON;
        } else {
            //$this->force_compile = false;
            $this->debugging = false;
            $this->compile_check = NV_DEBUG ? Smarty::COMPILECHECK_ON : Smarty::COMPILECHECK_OFF;
        }

        $this->registerFilter('post', [self::class, 'addScriptNonce']);
        // {'Chuỗi tiếng gốc'|t} hoặc {'Chuỗi'|t:'ten_module'}: dịch chuỗi viết thẳng trong tpl (VinCMS i18n)
        $this->registerPlugin('modifier', 't', static function ($text, $module = 'global') {
            return function_exists('nv_t') ? nv_t((string) $text, (string) $module) : (string) $text;
        });
        $this->enableSecurity();
        $this->merge_compiled_includes = true;
        $this->setCompileDir(NV_ROOTDIR . '/' . NV_CACHEDIR . '/' . self::COMPILEDIR);
        $this->setCacheDir(NV_ROOTDIR . '/' . NV_CACHEDIR . '/' . self::CACHEDIR);

        /*
         * Xuất luôn một số hằng có sẵn trong hệ thống
         * Các hằng này viết hoa hết để phân biệt với biến thường
         */
        $this->assign('NV_BASE_SITEURL', NV_BASE_SITEURL);
        $this->assign('NV_BASE_ADMINURL', NV_BASE_ADMINURL);
        $this->assign('NV_NAME_VARIABLE', NV_NAME_VARIABLE);
        $this->assign('NV_OP_VARIABLE', NV_OP_VARIABLE);
        $this->assign('NV_LANG_VARIABLE', NV_LANG_VARIABLE);
        $this->assign('NV_LANG_DATA', NV_LANG_DATA);
        $this->assign('NV_LANG_INTERFACE', NV_LANG_INTERFACE);
        $this->assign('NV_ADMINDIR', NV_ADMINDIR);
        $this->assign('NV_EDITORSDIR', NV_EDITORSDIR);
        $this->assign('NV_ASSETS_DIR', NV_ASSETS_DIR);
        $this->assign('ASSETS_STATIC_URL', ASSETS_STATIC_URL);
        $this->assign('ASSETS_LANG_STATIC_URL', ASSETS_LANG_STATIC_URL);
        $this->assign('NV_UPLOADS_DIR', NV_UPLOADS_DIR);
        $this->assign('NV_FILES_DIR', NV_FILES_DIR);
        $this->assign('NV_CLIENT_IP', NV_CLIENT_IP);
        $this->assign('NV_MY_DOMAIN', NV_MY_DOMAIN);
        $this->assign('NV_STATIC_URL', NV_STATIC_URL);
        $this->assign('NV_GFX_WIDTH', NV_GFX_WIDTH);
        $this->assign('NV_GFX_HEIGHT', NV_GFX_HEIGHT);
        $this->assign('NV_GFX_NUM', NV_GFX_NUM);
        $this->assign('AUTO_MINIFIED', AUTO_MINIFIED);
    }

    /**
     * Thêm thuộc tính nonce cho thẻ script có sẵn trong file tpl khi bật CSP nonce.
     * Chạy lúc biên dịch và chỉ sửa phần HTML tĩnh, nên script chèn qua dữ liệu không được cấp nonce.
     *
     * @param string $code mã PHP đã biên dịch từ tpl
     * @return string
     */
    public static function addScriptNonce($code)
    {
        $attr = '<?php echo defined(\'NV_SCRIPT_NONCE\') ? \' nonce="\' . NV_SCRIPT_NONCE . \'"\' : \'\';?>';
        // Smarty còn xuất HTML tĩnh dưới dạng echo '<script'; khi thẻ có chứa lệnh tpl
        $concat = '\' . (defined(\'NV_SCRIPT_NONCE\') ? \' nonce="\' . NV_SCRIPT_NONCE . \'"\' : \'\') . \'';
        $result = '';
        $after_echo = false;
        foreach (token_get_all($code) as $token) {
            if (!is_array($token)) {
                $result .= $token;
                $after_echo = false;
                continue;
            }
            [$type, $text] = $token;
            if ($type === T_INLINE_HTML) {
                $text = preg_replace_callback('/<script(?=[\s>])/i', fn ($m) => $m[0] . $attr, $text);
            } elseif ($type === T_CONSTANT_ENCAPSED_STRING and $after_echo and $text[0] === "'") {
                $text = preg_replace_callback('/<script(?=[\s>\']|\\\\[rn])/i', fn ($m) => $m[0] . $concat, $text);
            }
            $type !== T_WHITESPACE && $after_echo = $type === T_ECHO;
            $result .= $text;
        }

        return $result;
    }
}
