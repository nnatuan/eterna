<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Danh sách thành viên</h4>
        <div class="text-muted small">Quản lý toàn bộ hồ sơ đang theo dõi, tìm kiếm hoặc khởi tạo hồ sơ thành viên mới</div>
    </div>
    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#newMemberModal">
        <i class="bi bi-person-plus-fill"></i> Thêm thành viên mới
    </button>
</div>

<!-- Tìm kiếm & Lọc -->
<div class="eterna-card p-3 mb-4">
    <form method="get" action="<?php echo site_url('eterna/members'); ?>" class="row g-2 align-items-end small">
        <div class="col-md-5">
            <label class="form-label mb-1">Tìm theo mã hồ sơ, họ tên hoặc bệnh lý</label>
            <input type="text" name="q" value="<?php echo htmlspecialchars($search_q); ?>" class="form-control form-control-sm" placeholder="VD: ET-002, Nguyễn Văn A...">
        </div>
        <div class="col-md-4">
            <label class="form-label mb-1">Phân tầng ưu tiên</label>
            <select name="risk" class="form-select form-select-sm">
                <option value="all" <?php echo $filter_risk === 'all' ? 'selected' : ''; ?>>Tất cả</option>
                <option value="red" <?php echo $filter_risk === 'red' ? 'selected' : ''; ?>>Đỏ (Ưu tiên)</option>
                <option value="yellow" <?php echo $filter_risk === 'yellow' ? 'selected' : ''; ?>>Vàng (Rà soát)</option>
                <option value="green" <?php echo $filter_risk === 'green' ? 'selected' : ''; ?>>Xanh (Ổn định)</option>
                <option value="gray" <?php echo $filter_risk === 'gray' ? 'selected' : ''; ?>>Xám (Chưa đủ dữ liệu)</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-sm btn-success w-100"><i class="bi bi-search"></i> Tìm kiếm</button>
        </div>
    </form>
</div>

<div class="eterna-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Mã hồ sơ</th>
                    <th>Họ tên / Định danh</th>
                    <th>Năm sinh / Giới</th>
                    <th>Tiền sử &amp; Mục tiêu</th>
                    <th>Mức ưu tiên</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($member_list)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Không tìm thấy thành viên phù hợp.</td></tr>
                <?php else: ?>
                    <?php foreach ($member_list as $m): ?>
                        <tr>
                            <td class="fw-bold">
                                <?php echo htmlspecialchars($m['ccode']); ?>
                            </td>
                            <td>
                                <div class="fw-semibold"><?php echo htmlspecialchars($m['cname']); ?></div>
                                <div class="text-muted" style="font-size: 0.78rem;"><?php echo htmlspecialchars($m['cgroup']); ?></div>
                            </td>
                            <td><?php echo ($m['nbirth_year'] ?: '-') . ' • ' . htmlspecialchars($m['cgender']); ?></td>
                            <td style="max-width: 320px;">
                                <div><?php echo htmlspecialchars($m['cchronic_conditions'] ?: 'Chưa ghi nhận'); ?></div>
                                <div class="text-success" style="font-size: 0.78rem;">Mục tiêu: <?php echo htmlspecialchars($m['cgoal_summary'] ?: '-'); ?></div>
                            </td>
                            <td>
                                <span class="badge pw-badge-<?php echo htmlspecialchars($m['nrisk_tier']); ?> px-2 py-1">
                                    <?php echo strtoupper($m['nrisk_tier']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo site_url('eterna/select_member/' . urlencode($m['ccode'])); ?>" class="btn btn-sm <?php echo ($member && $member['ccode'] === $m['ccode']) ? 'btn-success' : 'btn-outline-success'; ?>">
                                    <?php echo ($member && $member['ccode'] === $m['ccode']) ? 'Đang xem' : 'Mở hồ sơ'; ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Thêm thành viên mới -->
<div class="modal fade" id="newMemberModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="post" action="<?php echo site_url('eterna/create_member'); ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Khởi tạo hồ sơ thành viên mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3 small">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Mã thành viên *</label>
                    <input type="text" name="ccode" class="form-control" value="ET-<?php echo date('ymd-Hi'); ?>" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Họ tên / Mã hiển thị *</label>
                    <input type="text" name="cname" class="form-control" placeholder="VD: Nguyễn Minh Tuấn" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Năm sinh</label>
                    <input type="number" name="nbirth_year" class="form-control" placeholder="1985">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Giới tính</label>
                    <select name="cgender" class="form-select">
                        <option value="Nam">Nam</option>
                        <option value="Nữ">Nữ</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nhóm thành viên</label>
                    <input type="text" name="cgroup" class="form-control" value="Longevity Member">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tiền sử dị ứng</label>
                    <input type="text" name="callergies" class="form-control" placeholder="Chưa ghi nhận dị ứng">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Bệnh lý nền / Vấn đề chính</label>
                    <input type="text" name="cchronic_conditions" class="form-control" placeholder="VD: Tiền đái tháo đường, rối loạn lipid">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Mục tiêu sức khỏe</label>
                    <input type="text" name="cgoal_summary" class="form-control" placeholder="VD: Giảm mỡ nội tạng, tối ưu HbA1c < 5.7%">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-success btn-sm">Lưu &amp; Mở hồ sơ mới</button>
            </div>
        </form>
    </div>
</div>
