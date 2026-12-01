<div id="homeBanner" class="carousel slide mb-5 rounded overflow-hidden" data-bs-ride="carousel"><div class="carousel-inner"><div class="carousel-item active"><div class="banner-slide text-white text-center"><div><h1 class="fw-bold">SMART HOME</h1><p class="mb-0">Thiết bị điện tử - điện lạnh chính hãng</p></div></div></div><div class="carousel-item"><div class="banner-slide banner-green text-white text-center"><div><h2 class="fw-bold">Ưu đãi hấp dẫn</h2><p class="mb-0">Mua sắm tiện lợi, giá tốt mỗi ngày</p></div></div></div><div class="carousel-item"><div class="banner-slide banner-orange text-white text-center"><div><h2 class="fw-bold">Sản phẩm chất lượng</h2><p class="mb-0">Đa dạng lựa chọn cho gia đình bạn</p></div></div></div></div><button class="carousel-control-prev" type="button" data-bs-target="#homeBanner" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button><button class="carousel-control-next" type="button" data-bs-target="#homeBanner" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button></div>
<h2 class="h4 mb-3">Sản phẩm nổi bật</h2><?php if(empty($featured)): ?><p class="text-muted mb-5">Chưa có sản phẩm nổi bật.</p><?php else: ?><div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5"><?php foreach($featured as $p): ?><?= product_card_html($p) ?><?php endforeach; ?></div><?php endif; ?>
<h2 class="h4 mb-3">Sản phẩm mới nhất</h2><?php if(empty($newest)): ?><p class="text-muted">Chưa có sản phẩm.</p><?php else: ?><div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5"><?php foreach($newest as $p): ?><?= product_card_html($p) ?><?php endforeach; ?></div><?php endif; ?>
<h2 class="h4 mb-3">Khuyến mãi đang áp dụng</h2>
<?php if (empty($coupons)): ?>
<div class="alert alert-light border">Hiện chưa có mã khuyến mãi nào đang áp dụng.</div>
<?php else: ?>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-4">
<?php foreach ($coupons as $cp): ?>
<div class="col"><div class="card h-100 border-primary"><div class="card-body">
<span class="badge bg-danger mb-2"><?= e($cp['code']) ?></span>
<h3 class="h5"><?php if ($cp['type'] === 'percent'): ?>Giảm <?= (float)$cp['value'] ?>%<?php if ($cp['max_discount'] !== null): ?> (tối đa <?= format_vnd($cp['max_discount']) ?>)<?php endif; ?><?php else: ?>Giảm <?= format_vnd($cp['value']) ?><?php endif; ?></h3>
<p class="small text-muted mb-0">Đơn từ <?= format_vnd($cp['min_order']) ?> · HSD: <?= e(date('d/m/Y', strtotime($cp['end_date']))) ?></p>
</div></div></div>
<?php endforeach; ?>
</div><?php endif; ?>
