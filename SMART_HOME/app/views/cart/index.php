<div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h3 mb-0">Giỏ hàng của bạn</h1><a href="<?= e(base_url()) ?>" class="btn btn-outline-primary btn-sm">Tiếp tục mua sắm</a></div>
<?php if (empty($cart['lines'])): ?>
<div class="alert alert-light border text-center py-5"><h2 class="h5">Giỏ hàng đang trống</h2><p>Hãy chọn sản phẩm bạn muốn mua tại SMART HOME.</p><a href="<?= e(base_url()) ?>" class="btn btn-primary">Khám phá sản phẩm</a></div>
<?php else: ?>
<div class="row g-4"><div class="col-lg-8">
<div class="table-responsive"><table class="table align-middle bg-white"><thead><tr><th>Sản phẩm</th><th>Đơn giá</th><th style="width:190px">Số lượng</th><th>Thành tiền</th><th></th></tr></thead><tbody>
<?php foreach ($cart['lines'] as $line): ?><tr><td><div class="d-flex align-items-center gap-3"><img src="<?= e(product_image_url($line['image'],'thumb')) ?>" alt="<?= e($line['name']) ?>" class="rounded border" style="width:70px;height:70px;object-fit:contain;background:#fff"><a href="<?= e(base_url('product/detail/'.$line['product_id'])) ?>" class="text-decoration-none text-dark fw-semibold"><?= e($line['name']) ?></a></div></td><td><?= format_vnd($line['price']) ?></td><td><form method="post" action="<?= e(base_url('cart/update')) ?>" class="d-flex gap-1"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int)$line['product_id'] ?>"><input type="number" name="quantity" value="<?= (int)$line['quantity'] ?>" min="1" max="<?= (int)$line['stock'] ?>" class="form-control form-control-sm" style="width:75px"><button type="submit" class="btn btn-sm btn-outline-secondary">Cập nhật</button></form><small class="text-muted">Còn <?= (int)$line['stock'] ?> sản phẩm</small></td><td class="text-danger fw-bold"><?= format_vnd($line['line_total']) ?></td><td><form method="post" action="<?= e(base_url('cart/remove')) ?>" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int)$line['product_id'] ?>"><button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button></form></td></tr><?php endforeach; ?>
</tbody></table></div>
<form method="post" action="<?= e(base_url('cart/clear')) ?>" onsubmit="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?');"><?= csrf_field() ?><button type="submit" class="btn btn-outline-secondary btn-sm">Xóa toàn bộ giỏ hàng</button></form>
</div><div class="col-lg-4"><div class="card shadow-sm"><div class="card-body">
<h2 class="h5 mb-3">Mã giảm giá</h2><div class="input-group mb-2"><input type="text" id="couponCode" class="form-control text-uppercase" placeholder="Nhập mã giảm giá" value="<?= e($couponCode) ?>"><button type="button" id="applyCouponBtn" class="btn btn-outline-primary">Áp dụng</button></div>
<div id="couponMsg" class="small mb-3" aria-live="polite"><?php if (!empty($pricing['errors'])): ?><span class="text-danger"><?= e(implode(' ', $pricing['errors'])) ?></span><?php elseif (!empty($pricing['coupon'])): ?><span class="text-success">Đã áp dụng mã <?= e($pricing['coupon']['code']) ?>.</span><?php endif; ?></div>
<h2 class="h6 mb-2">Phương thức vận chuyển</h2><div class="form-check"><input class="form-check-input shipping-option" type="radio" name="shipping_method" id="shipStandard" value="standard" <?= $shippingMethod === 'standard' ? 'checked' : '' ?>><label class="form-check-label" for="shipStandard">Giao tiêu chuẩn (30.000 đ)</label></div>
<div class="form-check mb-3"><input class="form-check-input shipping-option" type="radio" name="shipping_method" id="shipExpress" value="express" <?= $shippingMethod === 'express' ? 'checked' : '' ?>><label class="form-check-label" for="shipExpress">Giao nhanh (50.000 đ)</label></div>
<hr><div class="d-flex justify-content-between small mb-2"><span>Tiền hàng</span><span id="sumSubtotal"><?= format_vnd($pricing['subtotal']) ?></span></div>
<div class="d-flex justify-content-between small mb-2"><span>Giảm giá</span><span id="sumDiscount" class="text-success">-<?= format_vnd($pricing['discount']) ?></span></div>
<div class="d-flex justify-content-between small mb-2"><span>Phí vận chuyển</span><span id="sumShipping"><?= $pricing['shipping_fee'] > 0 ? format_vnd($pricing['shipping_fee']) : 'Miễn phí' ?></span></div>
<div class="d-flex justify-content-between fw-bold fs-5 border-top pt-2"><span>Tổng thanh toán</span><span id="sumTotal" class="text-danger"><?= format_vnd($pricing['total']) ?></span></div>
<?php if ($pricing['subtotal'] < PricingService::FREE_SHIP_THRESHOLD): ?><p id="freeShipHint" class="small text-muted mt-2 mb-0">Mua thêm <?= format_vnd(PricingService::FREE_SHIP_THRESHOLD - $pricing['subtotal']) ?> để được miễn phí vận chuyển.</p><?php else: ?><p id="freeShipHint" class="small text-success mt-2 mb-0">Đơn hàng được miễn phí vận chuyển.</p><?php endif; ?>
<button class="btn btn-primary w-100 mt-3" disabled title="Chức năng thanh toán sẽ được xây dựng ở Buổi 8">Tiến hành thanh toán</button>
</div></div></div></div>
<script>
(function () {
    var applyBtn = document.getElementById('applyCouponBtn');
    var couponInput = document.getElementById('couponCode');
    var message = document.getElementById('couponMsg');
    function recalc() {
        var selected = document.querySelector('input[name="shipping_method"]:checked');
        var formData = new FormData();
        formData.append('csrf_token', <?= json_encode(csrf_token()) ?>);
        formData.append('coupon_code', couponInput.value.trim());
        formData.append('shipping_method', selected ? selected.value : 'standard');
        applyBtn.disabled = true;
        fetch(<?= json_encode(base_url('cart/applyCoupon')) ?>, {method: 'POST', headers: {'X-Requested-With': 'XMLHttpRequest'}, body: formData})
            .then(function (response) { if (!response.ok) throw new Error('Máy chủ trả về lỗi HTTP ' + response.status); return response.json(); })
            .then(function (data) {
                document.getElementById('sumSubtotal').textContent = data.subtotal_fmt;
                document.getElementById('sumDiscount').textContent = '- ' + data.discount_fmt;
                document.getElementById('sumShipping').textContent = data.shipping_fee > 0 ? data.shipping_fee_fmt : 'Miễn phí';
                document.getElementById('sumTotal').textContent = data.total_fmt;
                var hint = document.getElementById('freeShipHint');
                var subtotalNumber = Number(String(data.subtotal_fmt).replace(/[^0-9]/g, ''));
                if (subtotalNumber >= 500000) { hint.textContent = 'Đơn hàng được miễn phí vận chuyển.'; hint.className = 'small text-success mt-2 mb-0'; }
                else { hint.textContent = 'Đơn hàng chưa đạt ngưỡng miễn phí vận chuyển 500.000 đ.'; hint.className = 'small text-muted mt-2 mb-0'; }
                if (data.success && data.coupon_code) message.innerHTML = '<span class="text-success">Đã áp dụng mã ' + data.coupon_code + '.</span>';
                else if (data.success) message.textContent = '';
                else message.innerHTML = '<span class="text-danger">' + (data.errors || ['Không thể áp dụng mã.']).join(' ') + '</span>';
            })
            .catch(function (error) { message.textContent = error.message + '. Vui lòng thử lại.'; message.className = 'small mb-3 text-danger'; })
            .finally(function () { applyBtn.disabled = false; });
    }
    applyBtn.addEventListener('click', recalc);
    document.querySelectorAll('.shipping-option').forEach(function (radio) { radio.addEventListener('change', recalc); });
})();
</script>
<?php endif; ?>
