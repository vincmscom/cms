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
 * Hình thức thanh toán.
 *
 * Bản cơ bản có sẵn: thanh toán khi nhận hàng (cod) và chuyển khoản thủ công (bank, quản trị xác nhận tay).
 * Gói thêm thanh toán (ví nội bộ, QR tự xác nhận, payOS...) khai báo trong addon.php:
 *   'payments' => ['wallet' => ['title' => 'Ví nội bộ', 'class' => '\NukeViet\Module\...\Gateway']]
 * Lớp phải cài PaymentInterface; shop tạo lớp với tham số là mã hình thức.
 */
interface PaymentInterface
{
    /** Tên hiện cho khách */
    public function title(): string;

    /** Có dùng được cho khách này không (thành viên hay khách vãng lai) */
    public function available(string $module, bool $is_user): bool;

    /** Dòng giải thích dưới lựa chọn ở trang thanh toán (HTML an toàn) */
    public function note(string $module, bool $is_user): string;

    /** Đơn có bị hủy tự động khi quá hạn chưa trả hay không */
    public function expires(): bool;

    /**
     * Bắt đầu thanh toán ngay sau khi tạo đơn hoặc khi khách bấm "Thanh toán".
     * Trả về địa chỉ chuyển khách tới, hoặc '' để ở lại trang đơn hàng.
     */
    public function start(string $module, array $order): string;

    /** Đọc trạng thái bên cổng thanh toán, cập nhật đơn nếu đã trả; trả về đơn mới nhất */
    public function sync(string $module, array $order): array;

    /** Hủy yêu cầu thanh toán đang chờ. Trả về false nếu khách vừa trả xong (không được hủy đơn) */
    public function cancel(string $module, array $order): bool;

    /** Hoàn tiền khi quản trị hoàn đơn đã thanh toán; lỗi thì ném RuntimeException */
    public function refund(string $module, array $order, string $reason, int $admin_id): void;

    /** Khối thông tin hiện ở trang đơn hàng của khách khi đơn còn chờ trả (HTML an toàn, có thể rỗng) */
    public function orderInfo(string $module, array $order): string;

    /** Các dòng nhãn => giá trị hiện ở trang đơn hàng trong quản trị */
    public function adminInfo(string $module, array $order): array;
}

class Payment
{
    /**
     * Tất cả hình thức thanh toán đã bật: mã => đối tượng
     */
    public static function all(string $module): array
    {
        // Mỗi lượt tải trang dựng một lần: danh sách đơn gọi title() cho từng đơn
        static $built = [];
        if (isset($built[$module])) {
            return $built[$module];
        }
        $config = Shop::config($module);
        $list = [];
        !empty($config['pay_cod']) && $list['cod'] = new CodPayment('cod');
        !empty($config['pay_bank']) && trim($config['bank_account']) !== '' && $list['bank'] = new BankPayment('bank');
        foreach (Addon::provided($module, 'payments') as $code => $p) {
            if (!isset($list[$code]) and class_exists($p['class']) and is_subclass_of($p['class'], PaymentInterface::class)) {
                $list[$code] = new $p['class']($code);
            }
        }

        return $built[$module] = $list;
    }

    /**
     * Hình thức khách chọn được ở trang thanh toán
     */
    public static function methods(string $module, bool $is_user): array
    {
        return array_filter(self::all($module), fn (PaymentInterface $p) => $p->available($module, $is_user));
    }

    /**
     * Lớp xử lý của một đơn; hình thức đã gỡ thì dùng lớp "không rõ" để đơn vẫn xem và xử lý tay được
     */
    public static function of(string $module, string $code): PaymentInterface
    {
        static $cache = [];
        $key = $module . ':' . $code;
        if (!isset($cache[$key])) {
            $all = self::all($module);
            $cache[$key] = $all[$code] ?? match ($code) {
                'cod' => new CodPayment('cod'),
                'bank' => new BankPayment('bank'),
                default => new BankPayment($code)
            };
        }

        return $cache[$key];
    }

    public static function title(string $module, string $code): string
    {
        global $nv_Lang;

        $all = self::all($module);
        if (isset($all[$code])) {
            return $all[$code]->title();
        }
        $key = 'pay_' . $code;
        $text = $nv_Lang->getModule($key);

        return $text !== $key ? $text : $code;
    }
}

/**
 * Thanh toán khi nhận hàng: đơn không chờ trả trước, không tự hủy; quản trị giao hàng rồi thu tiền
 */
class CodPayment implements PaymentInterface
{
    public function __construct(protected string $code)
    {
    }

    public function title(): string
    {
        return $GLOBALS['nv_Lang']->getModule('pay_cod');
    }

    public function available(string $module, bool $is_user): bool
    {
        return true;
    }

    public function note(string $module, bool $is_user): string
    {
        return $GLOBALS['nv_Lang']->getModule('pay_cod_note');
    }

    public function expires(): bool
    {
        return false;
    }

    public function start(string $module, array $order): string
    {
        return '';
    }

    public function sync(string $module, array $order): array
    {
        return $order;
    }

    public function cancel(string $module, array $order): bool
    {
        return true;
    }

    public function refund(string $module, array $order, string $reason, int $admin_id): void
    {
        // Tiền thu khi giao hàng: quản trị tự trả lại cho khách
    }

    public function orderInfo(string $module, array $order): string
    {
        return '';
    }

    public function adminInfo(string $module, array $order): array
    {
        return [];
    }
}

/**
 * Chuyển khoản thủ công: hiện số tài khoản và nội dung chuyển khoản, quản trị kiểm tra rồi bấm "Đã nhận tiền"
 */
class BankPayment extends CodPayment
{
    public function title(): string
    {
        return $GLOBALS['nv_Lang']->getModule($this->code === 'bank' ? 'pay_bank' : 'pay_unknown');
    }

    public function note(string $module, bool $is_user): string
    {
        return $GLOBALS['nv_Lang']->getModule('pay_bank_note');
    }

    public function expires(): bool
    {
        return true;
    }

    public function orderInfo(string $module, array $order): string
    {
        $config = Shop::config($module);
        if ($this->code !== 'bank' or trim($config['bank_account']) === '') {
            return '';
        }
        $tpl = Shop::tpl($module, 'pay_bank.tpl');
        $tpl->assign('CONFIG', ['bank_name' => $config['bank_name'], 'bank_account' => $config['bank_account'], 'bank_holder' => $config['bank_holder'], 'bank_note' => $config['bank_note']]);
        $tpl->assign('ORDER', $order);

        return $tpl->fetch('pay_bank.tpl');
    }
}
