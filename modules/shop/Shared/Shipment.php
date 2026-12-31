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

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

// CarrierApiInterface nằm trong Shipping.php
class_exists(Shipping::class);

/**
 * Kho vận đơn chung của mọi hãng
 */
class Shipment
{
    public const PHASES = ['pending', 'shipping', 'delivered', 'returned', 'cancelled'];

    public static function table(string $module): string
    {
        return Shop::table($module) . '_shipments';
    }

    /**
     * Dựng vận đơn chuẩn hóa từ một đơn của shop. Đơn chưa trả tiền (COD) thì thu hộ phần còn lại
     */
    public static function fromOrder(string $module, array $order, array $items): array
    {
        $area = (array) json_decode((string) ($order['ship_area'] ?? ''), true);
        $weight = 0;
        $unknown = 0;
        $list = [];
        foreach ($items as $it) {
            $p = Shop::product($module, (int) $it['product_id'], '', false);
            // Sản phẩm chưa nhập khối lượng: hãng dùng khối lượng mặc định trong cấu hình của hãng
            (int) ($p['weight_gram'] ?? 0) > 0 ? $weight += (int) $p['weight_gram'] * (int) $it['qty'] : $unknown += (int) $it['qty'];
            $list[] = ['name' => nv_substr(html_entity_decode((string) $it['title'], ENT_QUOTES, 'UTF-8'), 0, 200), 'quantity' => (int) $it['qty'], 'price' => (int) $it['unit_price'], 'code' => (string) $it['sku']];
        }

        return [
            'to_name' => $order['name'], 'to_phone' => preg_replace('/[^0-9]/', '', (string) $order['phone']), 'to_address' => $order['address'],
            'area' => $area, 'weight' => $weight, 'weight_unknown' => $unknown, 'length' => 20, 'width' => 15, 'height' => 10,
            'cod_amount' => $order['is_paid'] ? 0 : max(0, (int) $order['total'] - (int) $order['paid']),
            'insurance_value' => min(5000000, (int) $order['subtotal']), 'payment_type' => 1, 'required_note' => '',
            'note' => (string) $order['note'], 'items' => $list, 'client_code' => $order['code']
        ];
    }

    public static function save(string $module, string $carrier, array $booked, array $s, int $order_id = 0, int $admin_id = 0): array
    {
        global $db;

        $area = (array) ($s['area'] ?? []);
        $row = [
            'carrier' => $carrier, 'code' => (string) $booked['code'], 'order_id' => $order_id, 'status' => (string) ($booked['status'] ?? ''),
            'phase' => 'pending', 'to_name' => nv_substr((string) $s['to_name'], 0, 150), 'to_phone' => nv_substr((string) $s['to_phone'], 0, 20),
            'to_address' => nv_substr(trim($s['to_address'] . ', ' . implode(', ', array_filter([$area['ward_name'] ?? '', $area['district_name'] ?? '', $area['province_name'] ?? ''])), ', '), 0, 500),
            'content' => nv_substr(implode(', ', array_map(fn ($i) => $i['name'] . ' x' . $i['quantity'], (array) $s['items'])), 0, 2000),
            'cod_amount' => (int) $s['cod_amount'], 'fee' => (int) ($booked['fee'] ?? 0), 'data' => json_encode($s, JSON_UNESCAPED_UNICODE),
            'expected_time' => (int) ($booked['expected_time'] ?? 0), 'admin_id' => $admin_id, 'add_time' => NV_CURRENTTIME, 'edit_time' => NV_CURRENTTIME
        ];
        $cols = array_keys($row);
        $stmt = $db->prepare('INSERT INTO ' . self::table($module) . ' (' . implode(', ', $cols) . ') VALUES (:' . implode(', :', $cols) . ') ON DUPLICATE KEY UPDATE edit_time = VALUES(edit_time)');
        $stmt->execute(array_combine(array_map(fn ($c) => ':' . $c, $cols), array_values($row)));

        return self::get($module, 0, $carrier, $row['code']);
    }

    public static function get(string $module, int $id, string $carrier = '', string $code = ''): array
    {
        global $db;

        if ($id) {
            $stmt = $db->prepare('SELECT * FROM ' . self::table($module) . ' WHERE id = :id');
            $stmt->execute([':id' => $id]);
        } else {
            $stmt = $db->prepare('SELECT * FROM ' . self::table($module) . ' WHERE carrier = :c AND code = :k');
            $stmt->execute([':c' => $carrier, ':k' => $code]);
        }
        $row = $stmt->fetch();

        return $row ? self::prepare($row + ['module' => $module]) : [];
    }

    public static function prepare(array $row): array
    {
        $c = Shipping::carrier($row['module'], $row['carrier']);
        $row['carrier_title'] = Shipping::carriers($row['module'])[$row['carrier']] ?? $row['carrier'];
        $row['status_text'] = $c instanceof CarrierApiInterface ? $c->statusText((string) $row['status']) : $row['status'];
        $row['data_list'] = (array) json_decode((string) $row['data'], true);

        return $row;
    }

    /**
     * Vận đơn của một đơn hàng; $active chỉ lấy vận đơn chưa hủy
     */
    public static function ofOrder(string $module, int $order_id, bool $active = false): array
    {
        global $db;

        $row = $db->query('SELECT * FROM ' . self::table($module) . ' WHERE order_id = ' . $order_id . ($active ? " AND phase <> 'cancelled'" : '') . ' ORDER BY id DESC LIMIT 1')->fetch();

        return $row ? self::prepare($row + ['module' => $module]) : [];
    }

    /**
     * Ghi trạng thái mới của hãng; vận đơn gắn với đơn thì chuyển đơn: đang giao, hoàn tất
     */
    public static function update(string $module, array $sh, string $status, string $phase): array
    {
        global $db;

        in_array($phase, self::PHASES, true) || $phase = $sh['phase'];
        if ($status === $sh['status'] and $phase === $sh['phase']) {
            return $sh;
        }
        $db->prepare('UPDATE ' . self::table($module) . ' SET status = :s, phase = :p, edit_time = ' . NV_CURRENTTIME . ' WHERE id = ' . (int) $sh['id'])->execute([':s' => $status, ':p' => $phase]);
        $sh = self::get($module, (int) $sh['id']);
        if ($sh['order_id'] and ($order = Shop::order($module, (int) $sh['order_id']))) {
            $text = $sh['carrier_title'] . ' ' . $sh['code'] . ': ' . $sh['status_text'];
            $flow = Shop::FLOW[$order['status']] ?? [];
            if ($phase === 'delivered' and !in_array(Shop::COMPLETED, $flow, true) and in_array(Shop::SHIPPING, $flow, true)) {
                // Hãng báo giao xong khi đơn còn "đã thanh toán"/"đang xử lý" (lần hỏi trước chưa thấy đang giao): qua bước đang giao rồi hoàn tất
                $order = Shop::setStatus($module, $order, Shop::SHIPPING, $text, 0, ['tracking_code' => $sh['code']]);
                $flow = Shop::FLOW[$order['status']] ?? [];
            }
            if ($phase === 'delivered' and in_array(Shop::COMPLETED, $flow, true)) {
                Shop::setStatus($module, $order, Shop::COMPLETED, $text);
            } elseif ($phase === 'shipping' and in_array(Shop::SHIPPING, $flow, true)) {
                Shop::setStatus($module, $order, Shop::SHIPPING, $text, 0, ['tracking_code' => $sh['code']]);
            } else {
                Shop::log($module, (int) $order['id'], $order['status'], $text);
            }
        }

        return $sh;
    }

    /**
     * Hỏi hãng trạng thái các vận đơn đang giao (dùng khi không có webhook). Chạy tối đa 10 phút một lần, mỗi lần vài vận đơn
     */
    public static function syncActive(string $module, int $limit = 5): void
    {
        global $db, $nv_Cache;

        $flag = 'shipsync_' . NV_LANG_DATA . '.cache';
        if ($nv_Cache->getItem($module, $flag, '', 600) !== false) {
            return;
        }
        $nv_Cache->setItem($module, $flag, (string) NV_CURRENTTIME);
        try {
            $rows = $db->query('SELECT * FROM ' . self::table($module) . " WHERE phase IN ('pending', 'shipping') AND edit_time < " . (NV_CURRENTTIME - 600) . ' ORDER BY edit_time ASC LIMIT ' . $limit)->fetchAll();
        } catch (\PDOException $e) {
            return;
        }
        foreach ($rows as $row) {
            $sh = self::prepare($row + ['module' => $module]);
            $c = Shipping::carrier($module, $sh['carrier']);
            if (!$c instanceof CarrierApiInterface or !$c->ready()) {
                continue;
            }
            try {
                [$status, $phase] = $c->track($sh['code']);
                $db->query('UPDATE ' . self::table($module) . ' SET edit_time = ' . NV_CURRENTTIME . ' WHERE id = ' . (int) $sh['id']);
                $status !== '' && self::update($module, $sh, $status, $phase);
            } catch (\Throwable $e) {
                // Hãng không trả lời: dừng, lần sau hỏi lại (không để trang quản trị chờ lâu)
                break;
            }
        }
    }
}
