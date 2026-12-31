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

if (!function_exists('vote_table')) {
    function vote_table(string $module_data): string
    {
        return NV_PREFIXLANG . '_' . $module_data;
    }

    // Điều kiện các cuộc đã công khai
    function vote_public_where(): string
    {
        return 'p.act = 1 AND p.start_time <= ' . NV_CURRENTTIME;
    }

    function vote_is_open(array $poll): bool
    {
        return !empty($poll['act']) and $poll['start_time'] <= NV_CURRENTTIME and (empty($poll['end_time']) or $poll['end_time'] > NV_CURRENTTIME);
    }

    /**
     * Danh sách cuộc thăm dò kèm tên chuyên mục
     */
    function vote_polls(string $module_data, string $where, string $order, int $limit, int $offset = 0, array $params = []): array
    {
        global $db;

        $table = vote_table($module_data);
        $sth = $db->prepare('SELECT p.*, c.title AS cat_title FROM ' . $table . '_poll p LEFT JOIN ' . $table . '_cat c ON c.id = p.cat_id
            WHERE ' . $where . ' ORDER BY ' . $order . ' LIMIT ' . $limit . ' OFFSET ' . $offset);
        $sth->execute($params);

        return $sth->fetchAll();
    }

    function vote_poll(string $module_data, int $id): array
    {
        return vote_polls($module_data, vote_public_where() . ' AND p.id = ' . $id, 'p.id', 1)[0] ?? [];
    }

    /**
     * Đáp án kèm phần trăm
     */
    function vote_options(string $module_data, int $poll_id): array
    {
        global $db;

        $rows = $db->query('SELECT id, title, votes FROM ' . vote_table($module_data) . '_option WHERE poll_id = ' . $poll_id . ' ORDER BY weight, id')->fetchAll();
        $total = array_sum(array_column($rows, 'votes'));
        foreach ($rows as &$row) {
            $row['percent'] = $total ? (int) round($row['votes'] * 100 / $total) : 0;
        }

        return $rows;
    }

    // Khóa chống bình chọn trùng: thành viên theo tài khoản, khách theo IP
    function vote_voter_key(int $userid): string
    {
        global $client_info, $global_config;

        return hash('sha256', ($userid ? 'u' . $userid : 'ip' . $client_info['ip']) . '|' . $global_config['sitekey']);
    }

    function vote_has_voted(string $module_data, int $poll_id, int $userid): bool
    {
        global $db, $nv_Request;

        if (!$userid and $nv_Request->get_int($module_data . '_v' . $poll_id, 'cookie', 0)) {
            return true;
        }

        return (bool) $db->query('SELECT COUNT(*) FROM ' . vote_table($module_data) . '_log WHERE poll_id = ' . $poll_id . ' AND voter_key = ' . $db->quote(vote_voter_key($userid)))->fetchColumn();
    }

    /**
     * $mode: 0 luôn xem được, 1 sau khi bình chọn, 2 sau khi kết thúc
     */
    function vote_can_see(array $poll, int $mode, bool $voted): bool
    {
        if (defined('NV_IS_MODADMIN') or $mode === 0) {
            return true;
        }
        $ended = (!empty($poll['end_time']) and $poll['end_time'] <= NV_CURRENTTIME);

        return $ended or ($mode === 1 and $voted);
    }

    /**
     * Ghi phiếu
     *
     * @return string khóa ngôn ngữ của lỗi, rỗng nếu thành công
     */
    function vote_cast(string $module_data, array $poll, array $choices, int $userid): string
    {
        global $db, $client_info, $nv_Request;

        if (empty($poll) or !vote_is_open($poll)) {
            return 'error_closed';
        }
        if (!empty($poll['member_only']) and !$userid) {
            return 'error_login';
        }
        $valid = array_column(vote_options($module_data, (int) $poll['id']), 'id');
        $choices = array_values(array_unique(array_map('intval', $choices)));
        if (empty($choices) or array_diff($choices, array_map('intval', $valid))) {
            return 'error_choose';
        }
        if (count($choices) > max(1, (int) $poll['max_choice'])) {
            return 'error_too_many';
        }
        if (vote_has_voted($module_data, (int) $poll['id'], $userid)) {
            return 'error_voted';
        }

        $table = vote_table($module_data);
        $db->beginTransaction();
        try {
            // Khóa duy nhất (poll_id, voter_key) chặn hai yêu cầu gửi cùng lúc
            $sth = $db->prepare('INSERT IGNORE INTO ' . $table . '_log (poll_id, voter_key, userid, ip, choices, vote_time) VALUES (?, ?, ?, ?, ?, ?)');
            $sth->execute([(int) $poll['id'], vote_voter_key($userid), $userid, $client_info['ip'], implode(',', $choices), NV_CURRENTTIME]);
            if (!$sth->rowCount()) {
                $db->rollBack();

                return 'error_voted';
            }
            $db->query('UPDATE ' . $table . '_option SET votes = votes + 1 WHERE id IN (' . implode(',', $choices) . ')');
            $db->query('UPDATE ' . $table . '_poll SET voters = voters + 1 WHERE id = ' . (int) $poll['id']);
            $db->commit();
        } catch (PDOException $e) {
            $db->rollBack();
            trigger_error($e->getMessage());

            return 'error_failed';
        }
        if (!$userid) {
            $nv_Request->set_Cookie($module_data . '_v' . $poll['id'], 1, 31536000);
        }

        return '';
    }

    function vote_url(string $module, array $poll = []): string
    {
        return NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module . ($poll ? '&amp;' . NV_OP_VARIABLE . '=' . $poll['alias'] . '-' . $poll['id'] : '');
    }

    /**
     * Bổ sung dữ liệu hiển thị cho một cuộc
     */
    function vote_prepare(string $module, string $module_data, array $poll, int $mode, int $userid): array
    {
        $poll['options'] = vote_options($module_data, (int) $poll['id']);
        $poll['voted'] = vote_has_voted($module_data, (int) $poll['id'], $userid);
        $poll['open'] = vote_is_open($poll);
        $poll['can_see'] = vote_can_see($poll, $mode, $poll['voted']);
        $poll['url'] = vote_url($module, $poll);
        $poll['start_text'] = nv_date('d/m/Y', $poll['start_time']);
        $poll['end_text'] = $poll['end_time'] ? nv_date('d/m/Y', $poll['end_time']) : '';
        $poll['days_left'] = ($poll['open'] and $poll['end_time']) ? (int) ceil(($poll['end_time'] - NV_CURRENTTIME) / 86400) : 0;

        return $poll;
    }

    /**
     * Dùng chung cho trang module và block
     */
    function vote_tpl(string $file, string $module, array $assign): string
    {
        global $nv_Lang;

        $tpl = new \NukeViet\Template\NVSmarty();
        $tpl->setTemplateDir(get_module_tpl_dir($file, false, $module));
        $tpl->assign('LANG', $nv_Lang);
        foreach ($assign as $key => $value) {
            $tpl->assign($key, $value);
        }

        return $tpl->fetch($file);
    }

    // Phần biểu mẫu và kết quả của một cuộc
    function vote_box(string $module, array $poll, string $captcha, bool $quick): string
    {
        return vote_tpl('box.tpl', $module, [
            'POLL' => $poll,
            'QUICK' => $quick,
            'ACTION' => vote_url($module),
            'CHECKSS' => csrf_create($module . '_vote'),
            'CAPTCHA_ATTRS' => $captcha === '' ? '' : nv_captcha_form_attrs('fcode', $captcha)
        ]);
    }
}
