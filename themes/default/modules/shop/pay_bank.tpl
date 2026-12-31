<div class="vs-bankbox">
    <b><i class="fa-solid fa-building-columns" aria-hidden="true"></i> Chuyển khoản theo thông tin sau</b>
    <dl>
        {if $CONFIG.bank_name}<dt>Ngân hàng</dt><dd>{$CONFIG.bank_name}</dd>{/if}
        <dt>Số tài khoản</dt><dd><b>{$CONFIG.bank_account}</b></dd>
        {if $CONFIG.bank_holder}<dt>Chủ tài khoản</dt><dd>{$CONFIG.bank_holder}</dd>{/if}
        <dt>Số tiền</dt><dd><b>{$ORDER.total|money}</b></dd>
        <dt>Nội dung</dt><dd><b>{$ORDER.code}</b></dd>
    </dl>
    {if $CONFIG.bank_note}<p class="vs-muted small mb-0">{$CONFIG.bank_note}</p>{/if}
    <p class="vs-muted small mb-0">Cửa hàng kiểm tra và xác nhận đơn sau khi nhận được tiền.</p>
</div>
