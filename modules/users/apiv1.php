<?php

/**
 * VinCMS API v1: thành viên
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE') or !defined('VIN_API_TOKENS')) {
    exit('Stop!!!');
}

use NukeViet\Module\users\Shared\Emails;

require_once NV_ROOTDIR . '/modules/' . $module_file . '/functions.php';

if (!function_exists('vin_api_users_profile')) {
    function vin_api_users_profile(array $u): array
    {
        $photo = '';
        if (!empty($u['photo']) and is_file(NV_ROOTDIR . '/' . $u['photo'])) {
            $photo = NV_MY_DOMAIN . NV_BASE_SITEURL . $u['photo'];
        }

        return [
            'userid' => (int) $u['userid'],
            'username' => $u['username'],
            'email' => $u['email'],
            'phone' => vin_get_user_phone($u['userid']),
            'first_name' => vin_api_text($u['first_name']),
            'last_name' => vin_api_text($u['last_name']),
            'full_name' => vin_api_text(nv_show_name_user($u['first_name'], $u['last_name'], $u['username'])),
            'gender' => $u['gender'],
            'birthday' => empty($u['birthday']) ? '' : date('Y-m-d', (int) $u['birthday']),
            'signature' => vin_api_text($u['sig']),
            'view_mail' => (int) $u['view_mail'],
            'avatar' => $photo,
            'registered_at' => (int) $u['regdate'],
            'two_factor' => !empty($u['active2step']),
            'must_change_password' => (int) $u['pass_reset_request'] === 1
        ];
    }

    function vin_api_users_device(): string
    {
        return vin_api_input('device_name', 'Thiết bị di động', 100) ?: 'Thiết bị di động';
    }

    function vin_api_users_login(): array
    {
        global $db, $crypt, $nv_Lang, $global_config, $module_name;

        if (empty($global_config['allowuserlogin'])) {
            vin_api_fail('login_disabled', 'Website đang tắt đăng nhập.', 403);
        }
        vin_api_throttle('login|' . NV_CLIENT_IP, 20, 300);

        $login = vin_api_input('login', '', 100);
        $password = vin_api_input('password');
        if ($login === '' or $password === '') {
            vin_api_fail('invalid_input', 'Vui lòng nhập tài khoản và mật khẩu.', 400, $login === '' ? 'login' : 'password');
        }

        // Dùng chung bộ đếm đăng nhập sai với web
        $blocker = new NukeViet\Core\Blocker(NV_ROOTDIR . '/' . NV_LOGS_DIR . '/ip_logs', NV_CLIENT_IP);
        $blocker->trackLogin([$global_config['login_number_tracking'], $global_config['login_time_tracking'], $global_config['login_time_ban']], $global_config['is_login_blocker']);
        $tracker = new NukeViet\Core\LoginTracker($db, NV_USERS_GLOBALTABLE . '_login_attempts', (int) $global_config['login_number_tracking'], (int) $global_config['login_time_tracking'], (int) $global_config['login_time_ban']);
        if ($global_config['login_number_tracking'] and $blocker->is_blocklogin($login)) {
            vin_api_fail('too_many_requests', 'Đăng nhập sai quá nhiều lần, vui lòng thử lại sau.', 429);
        }

        $method = (preg_match('/^([^0-9]+[a-z0-9\_]+)$/', $global_config['login_name_type']) and module_file_exists('users/methods/' . $global_config['login_name_type'] . '.php')) ? $global_config['login_name_type'] : 'username';
        require_once NV_ROOTDIR . '/modules/users/methods/' . $method . '.php';
        $row = check_user_login($login);
        $pending = empty($row) ? check_user_login($login, true) : false;
        $key = NukeViet\Core\LoginTracker::getKey(empty($row) ? null : (int) $row['userid'], $login);
        if ($tracker->isRequired($key)) {
            vin_api_fail('captcha_required', 'Tài khoản đang bị thử mật khẩu nhiều lần. Vui lòng đăng nhập trên website để xác nhận.', 429);
        }

        if (!empty($pending) and $crypt->validate_password($password, $pending['password'])) {
            vin_api_fail('account_not_activated', $nv_Lang->getModule('account_waiting_activation'), 403);
        }
        // Vẫn tính hash khi không có tài khoản để thời gian phản hồi không làm lộ tài khoản
        $valid = empty($row) ? ($crypt->hash_password($password, $global_config['hashprefix']) === '') : $crypt->validate_password($password, $row['password']);
        if (!$valid) {
            $global_config['login_number_tracking'] && $blocker->set_loginFailed($login, NV_CURRENTTIME);
            $tracker->fail($key);
            vin_api_fail('invalid_credentials', $nv_Lang->getGlobal('loginincorrect'), 401);
        }
        if (empty($row['active'])) {
            vin_api_fail('account_suspended', $nv_Lang->getModule('login_no_active'), 403);
        }

        vin_api_needs_2fa_setup($row) && vin_api_fail('two_factor_setup_required', 'Tài khoản phải bật xác thực hai bước trên website trước khi dùng ứng dụng.', 403);
        if (!empty($row['active2step'])) {
            $otp = vin_api_input('otp', '', 10);
            $backup = vin_api_input('backup_code', '', 20);
            if ($otp === '' and $backup === '') {
                vin_api_fail('two_factor_required', 'Vui lòng nhập mã xác thực hai bước.', 401, 'otp');
            }
            $tfa = '2fa_uid_' . $row['userid'];
            $tfa_key = NukeViet\Core\LoginTracker::getScopeKey('tfa', (int) $row['userid']);
            if (($global_config['login_number_tracking'] and $blocker->is_blocklogin($tfa)) or $tracker->isRequired($tfa_key)) {
                vin_api_fail('too_many_requests', 'Nhập sai mã quá nhiều lần, vui lòng thử lại sau.', 429);
            }
            $ok = false;
            if ($otp !== '') {
                $ok = (new NukeViet\Core\GoogleAuthenticator())->verifyOpt($row['secretkey'], $otp);
            } else {
                $sth = $db->prepare('UPDATE ' . NV_MOD_TABLE . '_backupcodes SET is_used = 1, time_used = ' . NV_CURRENTTIME . ' WHERE code = :code AND userid = ' . (int) $row['userid'] . ' AND is_used = 0');
                $sth->execute([':code' => $crypt->encryptDeterministic(nv_strtolower($backup))]);
                $ok = $sth->rowCount() == 1;
            }
            if (!$ok) {
                $global_config['login_number_tracking'] && $blocker->set_loginFailed($tfa, NV_CURRENTTIME);
                $tracker->fail($tfa_key);
                vin_api_fail('invalid_otp', $nv_Lang->getGlobal('2teplogin_error_opt'), 401, 'otp');
            }
            $blocker->reset_trackLogin($tfa);
            $tracker->reset($tfa_key);
        }

        $blocker->reset_trackLogin($login);
        $tracker->reset($key);

        $sth = $db->prepare('UPDATE ' . NV_MOD_TABLE . ' SET last_login = ' . NV_CURRENTTIME . ', last_ip = :ip, last_agent = :agent WHERE userid = ' . (int) $row['userid']);
        $sth->execute([':ip' => NV_CLIENT_IP, ':agent' => substr(NV_USER_AGENT, 0, 255)]);
        $row = vin_api_load_user((int) $row['userid']);

        return vin_api_issue_tokens($row, vin_api_users_device()) + ['user' => vin_api_users_profile($row)];
    }

    function vin_api_users_refresh(): array
    {
        global $db;

        vin_api_throttle('refresh|' . NV_CLIENT_IP, 30, 300);
        $refresh = vin_api_input('refresh_token', '', 100);
        $hash = hash('sha256', $refresh);

        $sth = $db->prepare('SELECT * FROM ' . VIN_API_TOKENS . ' WHERE refresh_hash = :h OR prev_refresh_hash = :p LIMIT 1');
        $sth->execute([':h' => $hash, ':p' => $hash]);
        $session = $sth->fetch();
        if (!empty($session) and hash_equals($session['prev_refresh_hash'], $hash)) {
            // Token làm mới đã dùng rồi mà được dùng lại: coi như bị lộ, hủy phiên
            $db->query('DELETE FROM ' . VIN_API_TOKENS . ' WHERE id = ' . (int) $session['id']);
            $session = [];
        }
        $user = (empty($session) or $session['refresh_expires'] <= NV_CURRENTTIME) ? [] : vin_api_load_user((int) $session['userid']);
        if (empty($user) or !hash_equals($session['fingerprint'], vin_api_fingerprint($user))) {
            vin_api_fail('invalid_token', 'Vui lòng đăng nhập lại.', 401);
        }
        $access = vin_api_random();
        $new = vin_api_random();
        $sth = $db->prepare('UPDATE ' . VIN_API_TOKENS . ' SET access_hash = :a, refresh_hash = :r, prev_refresh_hash = :old, access_expires = :ae, refresh_expires = :re, last_used = :u, ip = :ip WHERE id = :id AND refresh_hash = :old2');
        $sth->execute([
            ':a' => hash('sha256', $access), ':r' => hash('sha256', $new), ':old' => $hash,
            ':ae' => NV_CURRENTTIME + VIN_API_ACCESS_TTL, ':re' => NV_CURRENTTIME + VIN_API_REFRESH_TTL,
            ':u' => NV_CURRENTTIME, ':ip' => NV_CLIENT_IP, ':id' => $session['id'], ':old2' => $hash
        ]);
        if ($sth->rowCount() !== 1) {
            vin_api_fail('invalid_token', 'Vui lòng đăng nhập lại.', 401);
        }

        return vin_api_token_response($access, $new);
    }

    function vin_api_users_register_info(): array
    {
        global $db, $global_config, $global_users_config, $module_name;

        $fields = [];
        foreach (nv_get_users_field_config() as $name => $f) {
            if (empty($f['show_register']) and empty($f['system'])) {
                continue;
            }
            $choices = [];
            if (is_array($f['field_choices']) and in_array($f['field_type'], ['select', 'radio', 'checkbox', 'multiselect'], true)) {
                foreach ($f['field_choices'] as $value => $label) {
                    $choices[] = ['value' => (string) $value, 'label' => vin_api_text(nv_users_field_choice($label, (string) $value))];
                }
            }
            $fields[] = [
                'name' => $name,
                'title' => vin_api_text($f['title']),
                'type' => $f['field_type'],
                'required' => !empty($f['required']),
                'custom' => empty($f['system']),
                'choices' => $choices
            ];
        }
        $questions = [];
        $sth = $db->prepare('SELECT title FROM ' . NV_MOD_TABLE . '_question WHERE lang = :lang ORDER BY weight ASC');
        $sth->execute([':lang' => NV_LANG_DATA]);
        while ($title = $sth->fetchColumn()) {
            $questions[] = vin_api_text($title);
        }
        $consents = [];
        foreach (nv_users_consent_published() as $code => $item) {
            $consents[] = [
                'code' => $code,
                'title' => vin_api_text($item['title']),
                'required' => $code == 'terms' or $code == 'privacy' or !empty($item['is_required']),
                'content_html' => $item['content']
            ];
        }
        $web = NV_MY_DOMAIN . nv_url_rewrite(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name, true);

        return [
            // 0 tắt, 1 dùng được ngay, 2 kích hoạt qua email, 3 chờ quản trị duyệt
            'registration_mode' => (int) $global_config['allowuserreg'],
            'username_length' => [(int) $global_config['nv_unickmin'], (int) $global_config['nv_unickmax']],
            'password_length' => [(int) $global_config['nv_upassmin'], (int) $global_config['nv_upassmax']],
            'fields' => $fields,
            'questions' => $questions,
            'consents' => $consents,
            'web' => [
                'lost_password' => rtrim($web, '/') . '/lostpass/',
                'data_deletion' => rtrim($web, '/') . '/datadeletion/'
            ]
        ];
    }

    function vin_api_users_register(): array
    {
        global $db, $crypt, $nv_Lang, $nv_Cache, $nv_Request, $global_config, $global_users_config, $module_name, $array_field_config;

        if (empty($global_config['allowuserreg'])) {
            vin_api_fail('registration_disabled', $nv_Lang->getModule('no_allowuserreg'), 403);
        }
        vin_api_throttle('register-try|' . NV_CLIENT_IP, 30, 3600);
        if ($global_config['max_user_number'] > 0 and $db->query('SELECT COUNT(*) FROM ' . NV_MOD_TABLE)->fetchColumn() >= $global_config['max_user_number']) {
            vin_api_fail('registration_disabled', $nv_Lang->getGlobal('limit_user_number', $global_config['max_user_number']), 403);
        }

        $data = [];
        foreach (['first_name' => 255, 'last_name' => 255, 'username' => 0, 'password' => 0, 'email' => 100, 'question' => 0, 'answer' => 255, 'gender' => 1, 'birthday' => 10, 'sig' => 0] as $name => $max) {
            $data[$name] = vin_api_input($name == 'sig' ? 'signature' : $name, '', $max);
        }
        $data['email'] = nv_strtolower($data['email']);
        $data['birthday'] = vin_api_date($data['birthday'], 'birthday');

        if (($error = nv_check_username_reg($data['username'])) != '') {
            vin_api_fail('invalid_input', $error, 400, 'username');
        }
        if (($error = nv_check_email_reg($data['email'])) != '') {
            vin_api_fail('invalid_input', $error, 400, 'email');
        }
        if (($error = nv_check_valid_pass($data['password'], $global_config['nv_upassmax'], $global_config['nv_upassmin'])) != '') {
            vin_api_fail('invalid_input', $error, 400, 'password');
        }

        $consents = nv_users_consent_published();
        if ((isset($consents['terms']) or isset($consents['privacy'])) and vin_api_input('agree') !== '1') {
            vin_api_fail('invalid_input', $nv_Lang->getModule('agreecheck_empty'), 400, 'agree');
        }

        $custom = $nv_Request->get_array('custom_fields', 'post', []);
        $array_field_config = nv_get_users_field_config();
        foreach ($array_field_config as $name => $f) {
            if (empty($f['system']) and (empty($f['show_register']) or $f['field_type'] == 'file')) {
                unset($custom[$name]);
                empty($f['show_register']) && $array_field_config[$name]['required'] = 0;
            }
        }
        foreach (['first_name', 'last_name', 'gender', 'birthday', 'sig', 'question', 'answer'] as $name) {
            $custom[$name] = $data[$name];
        }
        $query_field = ['userid' => 0];
        $valid_field = [];
        $check = fieldsCheck($custom, $data, $query_field, $valid_field);
        if ($check['status'] == 'error') {
            vin_api_fail('invalid_input', $check['mess'], 400, (string) ($check['input'] ?? ''));
        }

        // Giới hạn số tài khoản tạo được, tính sau khi dữ liệu đã hợp lệ
        vin_api_throttle('register|' . NV_CLIENT_IP, 5, 3600);
        vin_api_throttle('register-site', 100, 3600);

        $consent_info = ['versions' => [], 'time' => NV_CURRENTTIME, 'ip' => NV_CLIENT_IP];
        $selected = $nv_Request->get_typed_array('consent', 'post', 'title', []);
        foreach ($consents as $code => $item) {
            if ($code == 'terms' or $code == 'privacy' or !empty($item['is_required']) or in_array($code, $selected, true)) {
                $consent_info['versions'][] = (int) $item['version_id'];
            }
        }

        empty($data['first_name']) && $data['first_name'] = $data['username'];
        $common = [
            ':username' => $data['username'], ':md5username' => nv_md5safe($data['username']),
            ':password' => $crypt->hash_password($data['password'], $global_config['hashprefix']), ':email' => $data['email'],
            ':first_name' => $data['first_name'], ':last_name' => $data['last_name'], ':gender' => $data['gender'],
            ':birthday' => (int) $data['birthday'], ':sig' => $data['sig'], ':regdate' => NV_CURRENTTIME,
            ':question' => $data['question'], ':answer' => $data['answer'], ':idsite' => (int) $global_config['idsite']
        ];
        $mode = (int) $global_config['allowuserreg'];

        if ($mode == 2 or $mode == 3) {
            $checknum = md5(nv_genpass(10));
            $sth = $db->prepare('INSERT INTO ' . NV_MOD_TABLE . '_reg (username, md5username, password, email, first_name, last_name, gender, birthday, sig, regdate, question, answer, checknum, users_info, consent_info, idsite)
                VALUES (:username, :md5username, :password, :email, :first_name, :last_name, :gender, :birthday, :sig, :regdate, :question, :answer, :checknum, :users_info, :consent_info, :idsite)');
            $sth->execute($common + [':checknum' => $checknum, ':users_info' => json_encode($query_field, NV_JSON_ENCODE), ':consent_info' => json_encode($consent_info, NV_JSON_ENCODE)]);
            $userid = (int) $db->lastInsertId();
            if ($mode == 2) {
                $sent = nv_sendmail_from_template([$module_name, Emails::REGISTER_ACTIVE], [[
                    'to' => $data['email'],
                    'data' => [
                        'first_name' => $data['first_name'], 'last_name' => $data['last_name'], 'username' => $data['username'],
                        'email' => $data['email'], 'gender' => $data['gender'],
                        'active_deadline' => NV_CURRENTTIME + ($global_users_config['register_active_time'] ?? 86400),
                        'link' => urlRewriteWithDomain(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=active&userid=' . $userid . '&checknum=' . $checknum, NV_MY_DOMAIN)
                    ]
                ]]);

                return ['status' => 'pending_email', 'message' => strip_tags($nv_Lang->getModule($sent ? 'account_active_mess' : 'account_active_mess_error_mail'))];
            }
            nv_insert_notification($module_name, 'contact_new', ['title' => $data['username']], $userid, 0, 0, 1);

            return ['status' => 'pending_approval', 'message' => strip_tags($nv_Lang->getModule('account_register_to_admin'))];
        }

        $group = $global_users_config['active_group_newusers'] ? 7 : 4;
        $sth = $db->prepare('INSERT INTO ' . NV_MOD_TABLE . " (group_id, username, md5username, password, email, first_name, last_name, gender, photo, birthday, sig, regdate, question, answer, passlostkey, view_mail, remember, in_groups, active, checknum, last_login, last_ip, last_agent, last_openid, idsite, pass_creation_time, pass_reset_request, email_creation_time, email_verification_time, active_obj)
            VALUES (:group_id, :username, :md5username, :password, :email, :first_name, :last_name, :gender, '', :birthday, :sig, :regdate, :question, :answer, '', 0, 1, :in_groups, 1, '', 0, '', '', '', :idsite, :pass_time, 0, :email_time, -1, 'SYSTEM')");
        $sth->execute($common + [':group_id' => $group, ':in_groups' => (string) $group, ':pass_time' => NV_CURRENTTIME, ':email_time' => NV_CURRENTTIME]);
        $userid = (int) $db->lastInsertId();
        $query_field['userid'] = $userid;
        userInfoTabDb($query_field);
        nv_users_consent_save($userid, $consent_info);
        $db->query('UPDATE ' . NV_MOD_TABLE . '_groups SET numbers = numbers + 1 WHERE group_id = ' . $group);
        nv_sendmail_template_async([$module_name, Emails::NEW_INFO], [[
            'to' => $data['email'],
            'data' => [
                'first_name' => $data['first_name'], 'last_name' => $data['last_name'], 'username' => $data['username'],
                'email' => $data['email'], 'gender' => $data['gender'],
                'link' => urlRewriteWithDomain(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name, NV_MY_DOMAIN),
                'lang' => NV_LANG_INTERFACE
            ]
        ]], NV_LANG_INTERFACE);
        $nv_Cache->delMod($module_name);
        if (nv_function_exists('nv_user_register_callback')) {
            /** @disregard P1010 */
            nv_user_register_callback($userid); // phpcs:ignore
        }

        $result = ['status' => 'active', 'message' => strip_tags($nv_Lang->getModule('register_ok'))];
        $user = vin_api_load_user($userid);
        // Tài khoản bắt buộc xác thực hai bước thì không cấp token ngay
        if (!empty($global_config['auto_login_after_reg']) and !empty($global_config['allowuserlogin']) and !vin_api_needs_2fa_setup($user)) {
            $result += vin_api_issue_tokens($user, vin_api_users_device()) + ['user' => vin_api_users_profile($user)];
        }

        return $result;
    }

    function vin_api_users_profile_update(array $user): array
    {
        global $db, $nv_Lang, $nv_Cache, $global_users_config, $module_name, $array_field_config;

        vin_api_throttle('profile|' . $user['userid'], 20, 300);
        if (!empty($user['safemode'])) {
            vin_api_fail('safe_mode', 'Tài khoản đang ở chế độ an toàn, không thể chỉnh sửa.', 403);
        }
        $all = nv_get_users_field_config();
        $editable = array_filter(array_intersect_key($all, ['first_name' => 1, 'last_name' => 1, 'gender' => 1, 'birthday' => 1, 'sig' => 1]), fn ($f) => !empty($f['user_editable']));
        $data = [
            'first_name' => $user['first_name'], 'last_name' => $user['last_name'], 'gender' => $user['gender'],
            'birthday' => empty($user['birthday']) ? '' : nv_u2d_post($user['birthday']), 'sig' => (string) $user['sig']
        ];
        foreach (['first_name' => 255, 'last_name' => 255, 'gender' => 1, 'birthday' => 10, 'sig' => 0] as $name => $max) {
            if (isset($editable[$name], $_POST[$name == 'sig' ? 'signature' : $name])) {
                $data[$name] = vin_api_input($name == 'sig' ? 'signature' : $name, '', $max);
                $name == 'birthday' && $data[$name] = vin_api_date($data[$name], 'birthday');
            }
        }
        $view_mail = isset($_POST['view_mail']) ? (int) (vin_api_input('view_mail') === '1') : (int) $user['view_mail'];
        $birthday = (int) $user['birthday'];

        $array_field_config = $editable;
        $custom = array_intersect_key($data, $editable);
        $query_field = [];
        $valid_field = [];
        if (!empty($editable)) {
            $check = fieldsCheck($custom, $data, $query_field, $valid_field);
            if ($check['status'] == 'error') {
                vin_api_fail('invalid_input', $check['mess'], 400, (string) ($check['input'] ?? ''));
            }
        }
        isset($editable['birthday']) && $birthday = (int) $data['birthday'];
        empty($data['first_name']) && $data['first_name'] = $user['first_name'] ?: $user['username'];

        if (!empty($global_users_config['active_editinfo_censor'])) {
            $info = json_encode(array_merge($custom, ['view_mail' => $view_mail]), NV_JSON_ENCODE);
            $sth = $db->prepare('INSERT INTO ' . NV_MOD_TABLE . "_edit (userid, lastedit, info_basic, info_custom) VALUES (:id, :t, :info, '') ON DUPLICATE KEY UPDATE lastedit = VALUES(lastedit), info_basic = VALUES(info_basic)");
            $sth->execute([':id' => $user['userid'], ':t' => NV_CURRENTTIME, ':info' => $info]);

            return ['status' => 'pending_approval', 'message' => strip_tags($nv_Lang->getModule('editinfo_okcensor'))];
        }
        $sth = $db->prepare('UPDATE ' . NV_MOD_TABLE . ' SET first_name = :f, last_name = :l, gender = :g, sig = :s, birthday = :b, view_mail = :v, last_update = :t WHERE userid = :id');
        $sth->execute([':f' => $data['first_name'], ':l' => $data['last_name'], ':g' => $data['gender'], ':s' => $data['sig'], ':b' => $birthday, ':v' => $view_mail, ':t' => NV_CURRENTTIME, ':id' => $user['userid']]);
        $nv_Cache->delMod($module_name);

        return ['status' => 'saved', 'user' => vin_api_users_profile(vin_api_load_user((int) $user['userid']))];
    }

    function vin_api_users_change_password(array $user): array
    {
        global $db, $crypt, $nv_Lang, $global_config, $module_name;

        vin_api_throttle('password|' . $user['userid'], 5, 900);
        if (!empty($user['safemode'])) {
            vin_api_fail('safe_mode', 'Tài khoản đang ở chế độ an toàn, không thể chỉnh sửa.', 403);
        }
        $old = vin_api_input('old_password');
        $new = vin_api_input('new_password');
        // Tài khoản chỉ đăng nhập bằng mạng xã hội không có mật khẩu và không lấy được token qua API này
        if (!$crypt->validate_password($old, $user['password'])) {
            vin_api_fail('invalid_input', $nv_Lang->getGlobal('incorrect_password'), 400, 'old_password');
        }
        if (($error = nv_check_valid_pass($new, $global_config['nv_upassmax'], $global_config['nv_upassmin'])) != '') {
            vin_api_fail('invalid_input', $error, 400, 'new_password');
        }
        if (!passCmp($new, $user['password'], $user['userid'])) {
            vin_api_fail('invalid_input', $nv_Lang->getModule('password_was_used', $global_config['oldpass_num']), 400, 'new_password');
        }
        $sth = $db->prepare('UPDATE ' . NV_MOD_TABLE . " SET password = :p, passlostkey = '', pass_creation_time = " . NV_CURRENTTIME . ', pass_reset_request = 0, last_update = ' . NV_CURRENTTIME . ' WHERE userid = ' . (int) $user['userid']);
        $sth->execute([':p' => $crypt->hash_password($new, $global_config['hashprefix'])]);
        oldPassSave($user['userid'], $user['password'], $user['pass_creation_time']);
        // Đăng xuất phiên web và mọi thiết bị khác
        forcedrelogin($user['userid']);
        $db->query('DELETE FROM ' . VIN_API_TOKENS . ' WHERE userid = ' . (int) $user['userid'] . ' AND id != ' . (int) $user['session_id']);
        $fresh = vin_api_load_user((int) $user['userid']);
        $sth = $db->prepare('UPDATE ' . VIN_API_TOKENS . ' SET fingerprint = :f WHERE id = ' . (int) $user['session_id']);
        $sth->execute([':f' => vin_api_fingerprint($fresh)]);

        nv_apply_hook($module_name, 'user_change_password', [$user, $new]);
        nv_sendmail_template_async([$module_name, Emails::SELF_EDIT], [[
            'to' => $user['email'],
            'data' => [
                'first_name' => $user['first_name'], 'last_name' => $user['last_name'], 'username' => $user['username'],
                'email' => $user['email'], 'gender' => $user['gender'], 'lang' => NV_LANG_INTERFACE,
                'label' => $nv_Lang->getGlobal('password'), 'newvalue' => $new, 'send_newvalue' => $global_config['send_pass']
            ]
        ]], NV_LANG_INTERFACE);

        return ['status' => 'saved'];
    }
}

return [
    'register-info' => ['method' => 'GET', 'auth' => 'none', 'guest_on_private' => true, 'handler' => fn () => vin_api_users_register_info()],
    'register' => ['method' => 'POST', 'auth' => 'none', 'handler' => fn () => vin_api_users_register()],
    'login' => ['method' => 'POST', 'auth' => 'none', 'guest_on_private' => true, 'handler' => fn () => vin_api_users_login()],
    'refresh' => ['method' => 'POST', 'auth' => 'none', 'guest_on_private' => true, 'handler' => fn () => vin_api_users_refresh()],
    'profile' => ['method' => 'GET', 'allow_password_reset' => true, 'handler' => fn (array $u) => ['user' => vin_api_users_profile($u)]],
    'profile-update' => ['method' => 'POST', 'handler' => fn (array $u) => vin_api_users_profile_update($u)],
    'change-password' => ['method' => 'POST', 'allow_password_reset' => true, 'handler' => fn (array $u) => vin_api_users_change_password($u)],
    'logout' => ['method' => 'POST', 'allow_password_reset' => true, 'handler' => function (array $u) {
        global $db;
        $db->query('DELETE FROM ' . VIN_API_TOKENS . ' WHERE id = ' . (int) $u['session_id']);

        return ['status' => 'logged_out'];
    }],
    'logout-all' => ['method' => 'POST', 'allow_password_reset' => true, 'handler' => function (array $u) {
        global $db;
        $db->query('DELETE FROM ' . VIN_API_TOKENS . ' WHERE userid = ' . (int) $u['userid']);

        return ['status' => 'logged_out'];
    }],
    'sessions' => ['method' => 'GET', 'handler' => function (array $u) {
        global $db;
        $list = [];
        $result = $db->query('SELECT id, device, ip, created, last_used FROM ' . VIN_API_TOKENS . ' WHERE userid = ' . (int) $u['userid'] . ' AND refresh_expires > ' . NV_CURRENTTIME . ' ORDER BY last_used DESC');
        while ($row = $result->fetch()) {
            $list[] = ['id' => (int) $row['id'], 'device' => $row['device'], 'ip' => $row['ip'], 'created_at' => (int) $row['created'], 'last_used_at' => (int) $row['last_used'], 'current' => (int) $row['id'] === $u['session_id']];
        }

        return ['sessions' => $list];
    }],
    'session-revoke' => ['method' => 'POST', 'handler' => function (array $u) {
        global $db;
        $deleted = $db->query('DELETE FROM ' . VIN_API_TOKENS . ' WHERE id = ' . (int) vin_api_input('id') . ' AND userid = ' . (int) $u['userid'])->rowCount();
        $deleted or vin_api_fail('not_found', 'Không tìm thấy thiết bị.', 404);

        return ['status' => 'revoked'];
    }]
];
