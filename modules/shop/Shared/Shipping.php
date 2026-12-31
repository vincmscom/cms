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
 * Giao hàng. Mỗi phương thức giao hàng gắn với một "đơn vị vận chuyển" (carrier):
 *  - manual: có sẵn, phí cố định do quản trị nhập, miễn phí khi đơn đạt mức cấu hình
 *  - các hãng (GHN, J&T, GHTK...): gói thêm khai báo 'carriers' trong addon.php (xem Addon.php).
 *    Lớp cài CarrierApiInterface thì tính phí theo địa chỉ, tạo vận đơn, in nhãn, theo dõi được.
 * Vận đơn của mọi hãng lưu chung trong bảng _shipments (lớp Shipment bên dưới).
 */
class Shipping
{
    public const CARRIERS = [
        'manual' => 'Tự giao / phí cố định'
    ];

    /**
     * Báo giá cho một phương thức giao hàng
     *
     * @param array $method  Dòng trong bảng _shipping
     * @param array $lines   Các dòng hàng
     * @param int   $amount  Tiền hàng sau giảm giá
     * @param array $address Địa chỉ nhận: address và ship_area (mã tỉnh, quận huyện, phường xã của hãng)
     * @return array [fee, note, free]
     */
    public static function quote(string $module, array $method, array $lines, int $amount, array $address = []): array
    {
        $carrier = self::carrier($module, $method['carrier'] ?? 'manual');
        $free = ((int) $method['free_over'] > 0 && $amount >= (int) $method['free_over']);
        $note = (string) $method['note'];
        $eta = '';
        $ok = true;
        $area = (array) ($address['ship_area'] ?? []);
        if ($carrier instanceof CarrierApiInterface) {
            // Hãng có API: báo giá theo địa chỉ 2 cấp khách chọn. Chưa chọn đủ địa chỉ thì tạm dùng phí cố định của phương thức
            $fee = (int) $method['fee'];
            if (Area::complete($area) and $carrier->ready()) {
                try {
                    $q = self::cachedQuote($module, $carrier, $method, self::package($module, $lines, $area, $amount));
                    $fee = (int) $q['total'];
                    $eta = (string) ($q['eta'] ?? '');
                    !empty($q['note']) && $note = (string) $q['note'];
                } catch (RuntimeException $e) {
                    // Hãng không giao tới phường xã này hoặc không trả lời: ẩn phương thức ở trang thanh toán
                    $ok = false;
                    $note = $e->getMessage();
                } catch (\Throwable $e) {
                    // Lỗi trong mã của addon (không phải hãng từ chối): ghi nhật ký, ẩn phương thức, không làm hỏng trang thanh toán
                    trigger_error('shop quote ' . ($method['carrier'] ?? '') . ': ' . $e->getMessage(), E_USER_WARNING);
                    $ok = false;
                    $note = '';
                }
            }
        } else {
            $fee = $carrier->quote($method, $lines, $amount, $address);
        }

        return ['fee' => $free ? 0 : max(0, $fee), 'note' => $note, 'free' => ($free || $fee <= 0), 'eta' => $eta, 'ok' => $ok];
    }

    /**
     * Báo giá của hãng, nhớ lại trong lượt tải trang và 10 phút trong bộ nhớ đệm: trang thanh toán hỏi mọi phương thức
     * mỗi lần tải và mỗi lần khách đổi địa chỉ, cùng một kiện hàng không cần gọi API lại
     */
    private static function cachedQuote(string $module, CarrierApiInterface $carrier, array $method, array $package): array
    {
        global $nv_Cache;

        static $memo = [];
        $key = md5(json_encode([(int) ($method['id'] ?? 0), (string) ($method['carrier'] ?? ''), $package['area'], $package['weight'], $package['weight_unknown'], $package['insurance_value']]));
        if (isset($memo[$key])) {
            return $memo[$key];
        }
        $file = 'shipquote_' . $key . '.cache';
        if (isset($nv_Cache) and ($c = $nv_Cache->getItem($module, $file, '', 600)) !== false and is_array($q = json_decode((string) $c, true))) {
            return $memo[$key] = $q;
        }
        $q = $carrier->quoteShipment($package);
        isset($nv_Cache) && $nv_Cache->setItem($module, $file, json_encode($q, JSON_UNESCAPED_UNICODE), '', 600);

        return $memo[$key] = $q;
    }

    /**
     * Kiện hàng chuẩn hóa từ các dòng hàng để báo giá: khối lượng theo sản phẩm (chưa nhập thì hãng dùng mặc định)
     */
    public static function package(string $module, array $lines, array $area, int $amount): array
    {
        $weight = 0;
        $unknown = 0;
        foreach ($lines as $l) {
            $g = (int) ($l['product']['weight_gram'] ?? 0);
            $g > 0 ? $weight += $g * (int) $l['qty'] : $unknown += (int) $l['qty'];
        }

        return [
            'to_name' => '', 'to_phone' => '', 'to_address' => '', 'area' => $area, 'weight' => $weight, 'weight_unknown' => $unknown,
            'length' => 20, 'width' => 15, 'height' => 10, 'cod_amount' => 0, 'insurance_value' => min(5000000, $amount),
            'payment_type' => 1, 'required_note' => '', 'note' => '', 'items' => [], 'client_code' => ''
        ];
    }

    /**
     * Gửi đơn sang hãng vận chuyển, trả về mã vận đơn ('' nếu hãng không có API)
     */
    public static function createShipment(string $module, array $order, array $items): string
    {
        $carrier = self::carrier($module, $order['carrier'] ?: 'manual');
        if (!$carrier instanceof CarrierApiInterface) {
            return $carrier->createShipment($order, $items);
        }
        $exists = Shipment::ofOrder($module, (int) $order['id'], true);
        if (!empty($exists)) {
            return $exists['code'];
        }
        $s = Shipment::fromOrder($module, $order, $items);
        $booked = $carrier->book($s);
        Shipment::save($module, $order['carrier'], $booked, $s, (int) $order['id']);

        return $booked['code'];
    }

    /**
     * Danh sách đơn vị vận chuyển: có sẵn và do gói thêm khai báo
     */
    public static function carriers(string $module): array
    {
        $list = self::CARRIERS;
        foreach (Addon::carriers($module) as $code => $c) {
            isset($list[$code]) || $list[$code] = $c['title'];
        }

        return $list;
    }

    /**
     * Các hãng có API (dùng cho trang tạo đơn tay, chọn địa chỉ khi thanh toán)
     */
    public static function apiCarriers(string $module): array
    {
        $out = [];
        foreach (array_keys(Addon::carriers($module)) as $code) {
            $c = self::carrier($module, $code);
            $c instanceof CarrierApiInterface && $c->ready() && $out[$code] = $c;
        }

        return $out;
    }

    /**
     * Đối tượng hãng vận chuyển. Lớp của addon nhận tên module shop để đọc cấu hình riêng
     */
    public static function carrier(string $module, string $code): CarrierInterface
    {
        static $cache = [];
        $k = $module . '|' . $code;
        if (isset($cache[$k])) {
            return $cache[$k];
        }
        $addon = Addon::carriers($module)[$code] ?? [];
        if (!empty($addon) and class_exists($addon['class']) and is_subclass_of($addon['class'], CarrierInterface::class)) {
            return $cache[$k] = new $addon['class']($module);
        }

        return $cache[$k] = new ManualCarrier();
    }
}

interface CarrierInterface
{
    public function quote(array $method, array $lines, int $amount, array $address): int;

    public function createShipment(array $order, array $items): string;
}

/**
 * Hãng vận chuyển có API. Vận đơn chuẩn hóa ($s) gồm:
 *   to_name, to_phone, to_address, area (địa chỉ 2 cấp theo danh sách chung: province_name, ward_name; hãng tự đối chiếu sang mã riêng bằng Area::match),
 *   weight (gram), length, width, height (cm), cod_amount, insurance_value, payment_type (1 shop trả phí, 2 người nhận trả),
 *   required_note, note, items [name, quantity, price, code], client_code
 */
interface CarrierApiInterface extends CarrierInterface
{
    public function title(): string;

    /** Đã nhập đủ thông tin kết nối */
    public function ready(): bool;

    /** Danh sách địa chỉ 2 cấp của hãng: level province | ward ($parent là mã tỉnh của hãng). Trả về [[id, name, aliases?], ...]. Hãng không có API danh sách thì trả [] */
    public function areas(string $level, string $parent = ''): array;

    /** Báo giá một vận đơn: [total, note, eta (chữ, ví dụ "2-3 ngày")]. Không giao tới địa chỉ này thì ném RuntimeException */
    public function quoteShipment(array $s): array;

    /** Tạo vận đơn: [code, fee, expected_time, status] */
    public function book(array $s): array;

    /** Hủy vận đơn */
    public function cancel(string $code): void;

    /** Trạng thái mới nhất: [status, phase] với phase là pending, shipping, delivered, returned, cancelled */
    public function track(string $code): array;

    public function statusText(string $status): string;

    /** Link in nhãn cho các mã vận đơn */
    public function printUrl(array $codes, string $size = 'A5'): string;
}

class ManualCarrier implements CarrierInterface
{
    public function quote(array $method, array $lines, int $amount, array $address): int
    {
        return (int) $method['fee'];
    }

    public function createShipment(array $order, array $items): string
    {
        return '';
    }
}
