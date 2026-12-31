<?php

/**
 * VinCMS API v1: định tuyến, token, giới hạn tần suất
 * @license GNU/GPL version 2 or any later version
 *
 * Module muốn có API chỉ cần thêm tệp modules/{module_file}/apiv1.php trả về mảng:
 * ['ten-action' => ['method' => 'GET|POST', 'auth' => 'none|optional|required', 'handler' => function (): array {}]]
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

define('VIN_API_ACCESS_TTL', 3600);
define('VIN_API_REFRESH_TTL', 2592000);
define('VIN_API_TOKENS', $db_config['prefix'] . '_apiv1_tokens');
define('VIN_API_RATE', $db_config['prefix'] . '_apiv1_rate');

class VinApiError extends Exception
{
    public function __construct(public string $errorCode, string $message, public int $status = 400, public string $field = '')
    {
        parent::__construct($message);
    }
}

function vin_api_output(int $status, array $body): never
{
    while (ob_get_level()) {
        ob_end_clean();
    }
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    header('X-Robots-Tag: noindex, nofollow');
    // API không dùng cookie
    header_remove('Set-Cookie');
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function vin_api_fail(string $code, string $message, int $status = 400, string $field = ''): never
{
    throw new VinApiError($code, $message, $status, $field);
}

/**
 * Đếm số lần gọi theo khóa trong một khoảng thời gian, vượt quá thì trả 429
 */
function vin_api_throttle(string $key, int $limit, int $seconds): void
{
    global $db;

    $hash = hash('sha256', $key);
    $window = intdiv(NV_CURRENTTIME, $seconds) * $seconds + $seconds;
    $sth = $db->prepare('INSERT INTO ' . VIN_API_RATE . ' (rkey, expires, hits) VALUES (:k, :e, 1) ON DUPLICATE KEY UPDATE hits = hits + 1');
    $sth->execute([':k' => $hash, ':e' => $window]);
    $sth = $db->prepare('SELECT hits FROM ' . VIN_API_RATE . ' WHERE rkey = :k AND expires = :e');
    $sth->execute([':k' => $hash, ':e' => $window]);
    if ((int) $sth->fetchColumn() > $limit) {
        header('Retry-After: ' . ($window - NV_CURRENTTIME));
        vin_api_fail('too_many_requests', 'Bạn thao tác quá nhanh, vui lòng thử lại sau.', 429);
    }
    if (random_int(1, 200) === 1) {
        $db->query('DELETE FROM ' . VIN_API_RATE . ' WHERE expires < ' . NV_CURRENTTIME);
        $db->query('DELETE FROM ' . VIN_API_TOKENS . ' WHERE refresh_expires < ' . NV_CURRENTTIME);
    }
}

/**
 * Đưa thân JSON vào $_POST để $nv_Request lọc dữ liệu giống hệt khi gửi từ web
 */
function vin_api_load_body(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $_POST = [];

        return;
    }
    if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 65536) {
        vin_api_fail('payload_too_large', 'Dữ liệu gửi lên quá lớn.', 413);
    }
    // Chỉ nhận JSON: form trên trang web khác không gửi được kiểu này nên không lợi dụng được trình duyệt của khách
    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
        vin_api_fail('unsupported_media_type', 'Dữ liệu gửi lên phải có Content-Type là application/json.', 415);
    }
    $data = json_decode((string) file_get_contents('php://input', false, null, 0, 65536), true, 8);
    if (!is_array($data)) {
        vin_api_fail('invalid_json', 'Dữ liệu JSON không hợp lệ.');
    }
    $scalar = function ($v) use (&$scalar) {
        if (is_array($v)) {
            return array_map($scalar, $v);
        }

        return is_bool($v) ? ($v ? '1' : '0') : (string) $v;
    };
    $_POST = array_map($scalar, $data);
}

/**
 * Chuỗi gửi lên qua POST, đã lọc như form trên web
 */
function vin_api_input(string $name, string $default = '', int $maxlength = 0): string
{
    global $nv_Request;

    if (isset($_POST[$name]) and is_array($_POST[$name])) {
        vin_api_fail('invalid_input', 'Kiểu dữ liệu không hợp lệ.', 400, $name);
    }

    return $nv_Request->get_title($name, 'post', $default, $maxlength);
}

/**
 * NukeViet lưu chuỗi ở dạng thực thể HTML, ứng dụng cần văn bản thuần
 */
function vin_api_text($value): string
{
    $value = preg_replace('/<br\s*\/?>/i', "\n", (string) $value);

    return trim(html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
}

/**
 * Ứng dụng gửi ngày dạng YYYY-MM-DD, đổi sang định dạng ngày của website để kiểm tra như web
 */
function vin_api_date(string $value, string $field): string
{
    if ($value === '') {
        return '';
    }
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m) or !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
        vin_api_fail('invalid_input', 'Ngày phải có dạng YYYY-MM-DD.', 400, $field);
    }

    return nv_u2d_post(mktime(0, 0, 0, (int) $m[2], (int) $m[3], (int) $m[1]));
}

function vin_api_bearer(): string
{
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');
    if (preg_match('/^Bearer\s+([A-Za-z0-9\-_]{20,100})$/', trim($header), $m)) {
        return $m[1];
    }
    // Một số hosting bỏ header Authorization nên nhận thêm X-Auth-Token
    $token = $_SERVER['HTTP_X_AUTH_TOKEN'] ?? '';

    return preg_match('/^[A-Za-z0-9\-_]{20,100}$/', $token) ? $token : '';
}

function vin_api_random(): string
{
    return rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
}

/**
 * Dấu vân tay mật khẩu: đổi mật khẩu ở bất kỳ đâu (web, quản trị, app) thì token cũ hết hiệu lực
 */
function vin_api_fingerprint(array $user): string
{
    global $global_config;

    return hash_hmac('sha256', $user['userid'] . '|' . $user['password'], $global_config['sitekey']);
}

function vin_api_token_response(string $access, string $refresh): array
{
    return [
        'token_type' => 'Bearer',
        'access_token' => $access,
        'expires_in' => VIN_API_ACCESS_TTL,
        'refresh_token' => $refresh,
        'refresh_expires_in' => VIN_API_REFRESH_TTL
    ];
}

function vin_api_issue_tokens(array $user, string $device): array
{
    global $db;

    $access = vin_api_random();
    $refresh = vin_api_random();
    $sth = $db->prepare('INSERT INTO ' . VIN_API_TOKENS . ' (userid, access_hash, refresh_hash, prev_refresh_hash, access_expires, refresh_expires, fingerprint, device, ip, created, last_used)
        VALUES (:userid, :a, :r, \'\', :ae, :re, :f, :device, :ip, :c, :u)');
    $sth->execute([
        ':userid' => $user['userid'], ':a' => hash('sha256', $access), ':r' => hash('sha256', $refresh),
        ':ae' => NV_CURRENTTIME + VIN_API_ACCESS_TTL, ':re' => NV_CURRENTTIME + VIN_API_REFRESH_TTL,
        ':f' => vin_api_fingerprint($user), ':device' => $device, ':ip' => NV_CLIENT_IP, ':c' => NV_CURRENTTIME, ':u' => NV_CURRENTTIME
    ]);
    // Mỗi tài khoản giữ tối đa 10 thiết bị
    $old = $db->query('SELECT id FROM ' . VIN_API_TOKENS . ' WHERE userid = ' . (int) $user['userid'] . ' ORDER BY last_used DESC, id DESC LIMIT 100 OFFSET 10')->fetchAll(PDO::FETCH_COLUMN);
    !empty($old) && $db->query('DELETE FROM ' . VIN_API_TOKENS . ' WHERE id IN (' . implode(',', array_map('intval', $old)) . ')');

    return vin_api_token_response($access, $refresh);
}

function vin_api_load_user(int $userid): array
{
    global $db;

    $user = $db->query('SELECT * FROM ' . NV_USERS_GLOBALTABLE . ' WHERE userid = ' . $userid)->fetch();

    return (!empty($user) and !empty($user['active'])) ? $user : [];
}

/**
 * Hệ thống hoặc nhóm bắt buộc xác thực hai bước mà tài khoản chưa bật thì không cho dùng API
 */
function vin_api_needs_2fa_setup(array $user): bool
{
    global $global_config;

    if (!empty($user['active2step'])) {
        return false;
    }
    [, $require] = nv_user_groups($user['in_groups'], true);

    return $require or in_array((int) $global_config['two_step_verification'], [2, 3], true);
}

/**
 * Xác thực token và dựng $user_info giống phiên đăng nhập trên web
 */
function vin_api_authenticate(string $token): array
{
    global $db;

    $sth = $db->prepare('SELECT * FROM ' . VIN_API_TOKENS . ' WHERE access_hash = :h AND access_expires > ' . NV_CURRENTTIME);
    $sth->execute([':h' => hash('sha256', $token)]);
    $session = $sth->fetch();
    $user = empty($session) ? [] : vin_api_load_user((int) $session['userid']);
    if (empty($user) or !hash_equals($session['fingerprint'], vin_api_fingerprint($user))) {
        vin_api_fail('invalid_token', 'Phiên đăng nhập không hợp lệ hoặc đã hết hạn.', 401);
    }
    if ($session['last_used'] < NV_CURRENTTIME - 300) {
        $db->query('UPDATE ' . VIN_API_TOKENS . ' SET last_used = ' . NV_CURRENTTIME . ' WHERE id = ' . (int) $session['id']);
    }
    $user['session_id'] = (int) $session['id'];

    return $user;
}

function vin_api_user_info(array $user): array
{
    $info = $user;
    unset($info['password'], $info['secretkey'], $info['checknum'], $info['answer'], $info['safekey'], $info['passlostkey']);
    $info['userid'] = (int) $info['userid'];
    $info['in_groups'] = nv_user_groups($info['in_groups']);
    $info['avata'] = '';
    $info['full_name'] = nv_show_name_user($info['first_name'], $info['last_name'], $info['username']);
    $info['current_openid'] = '';

    return $info;
}

function vin_api_dispatch(): array
{
    global $db, $db_config, $nv_Lang, $nv_Request, $nv_Cache, $global_config, $sys_mods, $site_mods, $module_name, $module_info, $module_file, $module_data, $module_upload, $module_captcha, $op, $array_op, $user_info;
    // Các biến mà tệp chức năng của module khai báo ở phạm vi toàn cục
    global $global_users_config, $global_array_genders, $g_csrf_key, $group_id, $module_config, $client_info, $array_field_config, $nv_BotManager, $admin_info, $db_slave, $crypt, $language_array, $global_array_cat;

    if (empty($global_config['remote_api_access'])) {
        vin_api_fail('api_disabled', 'API đang tắt. Bật tại quản trị: Cấu hình API.', 503);
    }
    if (!empty($global_config['closed_site'])) {
        vin_api_fail('site_closed', 'Website đang tạm đóng.', 503);
    }
    if (!empty($global_config['is_user_forum']) or defined('SSO_SERVER')) {
        vin_api_fail('not_supported', 'API chưa hỗ trợ tài khoản tích hợp diễn đàn/SSO.', 501);
    }
    // Token và mật khẩu chỉ được truyền qua HTTPS (trừ khi gọi từ chính máy chủ)
    global $nv_Server;
    if ($nv_Server->getOriginalProtocol() !== 'https' and !in_array(NV_CLIENT_IP, ['127.0.0.1', '::1'], true)) {
        vin_api_fail('https_required', 'API yêu cầu kết nối HTTPS.', 403);
    }
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($method, ['GET', 'POST'], true)) {
        vin_api_fail('method_not_allowed', 'Chỉ hỗ trợ GET và POST.', 405);
    }

    $route = $nv_Request->get_title('r', 'get', '');
    if (!preg_match('/^([a-z0-9\-]{1,50})\/([a-z0-9\-]{1,50})$/', $route, $m)) {
        vin_api_fail('not_found', 'Đường dẫn API không hợp lệ.', 404);
    }
    [, $module_name, $action] = $m;

    vin_api_throttle('all|' . NV_CLIENT_IP, 120, 60);
    vin_api_load_body();

    $token = vin_api_bearer();
    $account = [];
    $user_info = [];
    $token_error = null;
    if ($token !== '') {
        try {
            $account = vin_api_authenticate($token);
        } catch (VinApiError $e) {
            // Token hết hạn vẫn được gọi API không cần đăng nhập (login, refresh)
            $token_error = $e;
        }
        if (!empty($account)) {
            vin_api_needs_2fa_setup($account) && vin_api_fail('two_factor_setup_required', 'Tài khoản phải bật xác thực hai bước trên website trước khi dùng ứng dụng.', 403);
            $user_info = vin_api_user_info($account);
            define('NV_IS_USER', true);
        }
    }

    // Quyền xem module theo nhóm của người gọi, giống trên web
    $site_mods = nv_site_mods();
    if (!isset($site_mods[$module_name])) {
        vin_api_fail('not_found', 'Module không tồn tại hoặc bạn không có quyền.', 404);
    }
    $module_info = $site_mods[$module_name];
    $module_file = $module_info['module_file'];
    $module_data = $module_info['module_data'];
    $module_upload = $module_info['module_upload'];
    $module_captcha = nv_module_captcha($module_name);
    $op = 'main';
    $array_op = [];
    $global_config['module_theme'] = $global_config['site_theme'];
    $module_info['template'] = $global_config['site_theme'];

    $routes_file = NV_ROOTDIR . '/modules/' . $module_file . '/apiv1.php';
    if (!preg_match($global_config['check_module'], $module_file) or !is_file($routes_file)) {
        vin_api_fail('not_found', 'Module này chưa có API.', 404);
    }
    $nv_Lang->loadModule($module_file, false, true);
    $routes = require $routes_file;
    if (!isset($routes[$action])) {
        vin_api_fail('not_found', 'API không tồn tại.', 404);
    }
    $def = $routes[$action];
    if ($method !== $def['method']) {
        header('Allow: ' . $def['method']);
        vin_api_fail('method_not_allowed', 'API này dùng phương thức ' . $def['method'] . '.', 405);
    }
    $auth = $def['auth'] ?? 'required';
    if ($token_error !== null and $auth !== 'none') {
        throw $token_error;
    }
    if ($auth === 'required' and empty($account)) {
        vin_api_fail('unauthorized', 'Vui lòng đăng nhập.', 401);
    }
    if (!empty($global_config['private_site']) and empty($account) and empty($def['guest_on_private'])) {
        vin_api_fail('unauthorized', 'Website chỉ dành cho thành viên.', 401);
    }
    // Tài khoản bị yêu cầu đổi mật khẩu chỉ được gọi các API cho phép
    if (!empty($account) and (int) $account['pass_reset_request'] === 1 and $auth !== 'none' and empty($def['allow_password_reset'])) {
        vin_api_fail('password_change_required', 'Bạn cần đổi mật khẩu trước khi tiếp tục.', 403);
    }

    return $def['handler']($account);
}

function vin_api_run(): never
{
    try {
        vin_api_output(200, ['success' => true, 'data' => vin_api_dispatch()]);
    } catch (VinApiError $e) {
        $error = ['code' => $e->errorCode, 'message' => trim(html_entity_decode(strip_tags($e->getMessage()), ENT_QUOTES, 'UTF-8'))];
        $e->field !== '' && $error['field'] = $e->field;
        vin_api_output($e->status, ['success' => false, 'error' => $error]);
    } catch (Throwable $e) {
        trigger_error($e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
        vin_api_output(500, ['success' => false, 'error' => ['code' => 'server_error', 'message' => 'Lỗi hệ thống, vui lòng thử lại.']]);
    }
}
