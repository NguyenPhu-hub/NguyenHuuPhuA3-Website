<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Quản lý mã giảm giá, thời hạn và số lượt sử dụng.</p>
    <a href="<?= e(base_url('admin/coupon/add')) ?>" class="btn btn-primary">+ Thêm mã giảm giá</a>
</div>
<div class="table-responsive"><table class="table table-bordered table-hover bg-white align-middle">
<thead class="table-light"><tr><th>Mã</th><th>Loại</th><th>Giá trị</th><th>Đơn tối thiểu</th><th>Thời hạn</th><th>Đã dùng / Giới hạn</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
<tbody>
<?php if (empty($coupons)): ?><tr><td colspan="8" class="text-center text-muted">Chưa có mã giảm giá.</td></tr><?php endif; ?>
<?php foreach ($coupons as $cp): ?><tr>
<td><strong><?= e($cp['code']) ?></strong></td>
<td><?= $cp['type'] === 'percent' ? 'Phần trăm' : 'Số tiền cố định' ?></td>
<td><?= $cp['type'] === 'percent' ? (float)$cp['value'] . '%' : format_vnd($cp['value']) ?><?php if ($cp['type'] === 'percent' && $cp['max_discount'] !== null): ?><br><small class="text-muted">Tối đa <?= format_vnd($cp['max_discount']) ?></small><?php endif; ?></td>
<td><?= format_vnd($cp['min_order']) ?></td>
<td><?= e(date('d/m/Y', strtotime($cp['start_date']))) ?> - <?= e(date('d/m/Y', strtotime($cp['end_date']))) ?></td>
<td><?= (int)$cp['used_count'] ?> / <?= (int)$cp['usage_limit'] > 0 ? (int)$cp['usage_limit'] : 'Không giới hạn' ?></td>
<td><?= $cp['status'] === 'active' ? '<span class="badge bg-success">Đang hoạt động</span>' : '<span class="badge bg-secondary">Tạm ngưng</span>' ?></td>
<td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('admin/coupon/edit/'.$cp['id'])) ?>">Sửa</a>
<form method="post" action="<?= e(base_url('admin/coupon/toggle')) ?>" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$cp['id'] ?>"><button class="btn btn-sm btn-outline-secondary"><?= $cp['status'] === 'active' ? 'Tạm ngưng' : 'Kích hoạt' ?></button></form></td>
</tr><?php endforeach; ?>
</tbody></table></div>
