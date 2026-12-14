<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Kế hoạch can thiệp cá thể hóa</h4>
        <div class="text-muted small">Phác đồ can thiệp theo lộ trình kèm kiểm tra tương tác an toàn và phê duyệt của bác sĩ</div>
    </div>
    <div class="d-flex gap-2">
        <?php if ($care_plan && !$care_plan['nis_locked']): ?>
            <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#addItemModal">
                <i class="bi bi-plus-circle"></i> Thêm hạng mục can thiệp
            </button>
            <form method="post" action="<?php echo site_url('eterna/approve_care_plan'); ?>">
                <input type="hidden" name="care_plan_id" value="<?php echo (int)$care_plan['nid']; ?>">
                <button type="submit" class="btn btn-success btn-sm" <?php echo $actor['crole'] !== 'doctor' ? 'disabled' : ''; ?>>
                    <i class="bi bi-shield-check"></i> Bác sĩ phê duyệt &amp; Khóa kế hoạch
                </button>
            </form>
        <?php elseif ($care_plan && $care_plan['nis_locked']): ?>
            <span class="badge bg-success fs-6 px-3 py-2"><i class="bi bi-lock-fill"></i> ĐÃ PHÊ DUYỆT &amp; KHÓA PHIÊN BẢN</span>
        <?php endif; ?>
    </div>
</div>

<?php if (!$care_plan): ?>
    <div class="eterna-card p-4 mb-4">
        <h5 class="fw-bold mb-2">Hồ sơ <?php echo htmlspecialchars($member_code); ?> chưa có kế hoạch can thiệp</h5>
        <p class="text-muted small mb-3">Khởi tạo kế hoạch chăm sóc cá thể hóa (30 / 60 / 90 / 180 / 365 ngày) để bắt đầu thêm các hạng mục phác đồ.</p>
        <form method="post" action="<?php echo site_url('eterna/create_care_plan'); ?>" class="row g-3 small">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Tên kế hoạch *</label>
                <input type="text" name="ctitle" class="form-control" value="Kế hoạch can thiệp đa phương thức 90 ngày" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Lộ trình (ngày)</label>
                <select name="nhorizon_days" class="form-select">
                    <option value="30">30 ngày</option>
                    <option value="60">60 ngày</option>
                    <option value="90" selected>90 ngày</option>
                    <option value="180">180 ngày</option>
                    <option value="365">365 ngày</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Tóm tắt chuyên môn (Bác sĩ)</label>
                <textarea name="csummary_doctor" rows="2" class="form-control" placeholder="Mục tiêu lâm sàng trọng tâm..."></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Tóm tắt gửi thành viên</label>
                <textarea name="csummary_member" rows="2" class="form-control" placeholder="Giải thích dễ hiểu cho thành viên..."></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-plus-lg"></i> Khởi tạo kế hoạch</button>
            </div>
        </form>
    </div>
<?php else: ?>
    <div class="eterna-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1"><?php echo htmlspecialchars(str_replace(' (Draft v1)', '', $care_plan['ctitle'])); ?></h5>
                <div class="small text-muted">
                    <span class="badge bg-light text-dark border me-1">Phiên bản <?php echo (int)$care_plan['nversion']; ?></span>
                    Thời hạn: <strong><?php echo (int)$care_plan['nhorizon_days']; ?> ngày</strong> •
                    Trạng thái: <span class="badge <?php echo $care_plan['nis_locked'] ? 'bg-success' : 'bg-warning text-dark'; ?>"><?php echo $care_plan['nis_locked'] ? 'ĐÃ PHÊ DUYỆT' : 'BẢN NHÁP'; ?></span>
                    <?php if (!empty($care_plan['dapproved_at'])): ?>
                        • Duyệt lúc: <?php echo htmlspecialchars($care_plan['dapproved_at']); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (!empty($care_plan['csummary_doctor'])): ?>
            <div class="alert alert-light border small mb-3">
                <strong>Tóm tắt chuyên môn:</strong> <?php echo htmlspecialchars($care_plan['csummary_doctor']); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($care_plan_items)): ?>
            <div class="text-muted small py-3">Chưa có hạng mục nào trong kế hoạch. Bấm "Thêm hạng mục can thiệp" để chọn phác đồ.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Vấn đề &amp; Mục tiêu</th>
                            <th>Phác đồ áp dụng</th>
                            <th>Thông số &amp; Lịch</th>
                            <th>Lưu ý an toàn &amp; Ngưỡng dừng</th>
                            <th>Phụ trách &amp; Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($care_plan_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($item['cproblem_ref']); ?></div>
                                    <div class="text-success">Mục tiêu: <?php echo htmlspecialchars($item['cgoal']); ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($item['protocol_title']); ?></div>
                                    <span class="badge bg-dark-subtle text-dark"><?php echo htmlspecialchars($item['cprotocol_code'] . ' • ' . $item['cprotocol_version']); ?></span>
                                    <span class="badge bg-info-subtle text-info-emphasis"><?php echo strtoupper($item['ctier']); ?></span>
                                </td>
                                <td>
                                    <div><?php echo htmlspecialchars($item['cparameters_json']); ?></div>
                                    <div class="text-muted mt-1"><i class="bi bi-calendar3"></i> <?php echo htmlspecialchars($item['cschedule_rule']); ?></div>
                                </td>
                                <td>
                                    <div class="text-warning-emphasis"><strong>Lưu ý:</strong> <?php echo htmlspecialchars($item['csafety_flags_json']); ?></div>
                                    <div class="text-danger mt-1"><strong>Ngưỡng dừng:</strong> <?php echo htmlspecialchars($item['cstop_rules']); ?></div>
                                </td>
                                <td>
                                    <div>Vai trò: <span class="badge bg-light text-dark border"><?php echo strtoupper($item['cassignee_role']); ?></span></div>
                                    <div class="mt-1">
                                        <span class="badge <?php echo $item['cstatus'] === 'approved' ? 'bg-success' : ($item['cstatus'] === 'paused' ? 'bg-danger' : 'bg-secondary'); ?>">
                                            <?php echo strtoupper($item['cstatus']); ?>
                                        </span>
                                    </div>
                                    <div class="text-muted mt-1" style="font-size: 0.75rem;">Đo lại: <?php echo htmlspecialchars($item['dreassess_at']); ?></div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal Thêm hạng mục can thiệp -->
    <div class="modal fade" id="addItemModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form method="post" action="<?php echo site_url('eterna/add_care_plan_item'); ?>" class="modal-content">
                <input type="hidden" name="care_plan_id" value="<?php echo (int)$care_plan['nid']; ?>">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Thêm hạng mục từ Thư viện phác đồ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3 small">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Chọn phác đồ *</label>
                        <select name="nprotocol_id" class="form-select" required>
                            <?php foreach ($protocols as $p): ?>
                                <option value="<?php echo (int)$p['nid']; ?>">
                                    <?php echo htmlspecialchars($p['cprotocol_code'] . ' (' . $p['cversion'] . ') — ' . $p['ctitle'] . ((int)$p['nis_schedulable'] === 0 ? ' [CHẶN LẬP LỊCH - NGHIÊN CỨU]' : '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Vấn đề cần can thiệp *</label>
                        <input type="text" name="cproblem_ref" class="form-control" placeholder="VD: HbA1c tăng chưa đạt mục tiêu" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mục tiêu *</label>
                        <input type="text" name="cgoal" class="form-control" placeholder="VD: Đưa HbA1c < 7.0%" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Lịch thực hiện</label>
                        <input type="text" name="cschedule_rule" class="form-control" placeholder="VD: Hằng ngày / 3 buổi tuần">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Phụ trách</label>
                        <select name="cassignee_role" class="form-select">
                            <option value="doctor">Bác sĩ</option>
                            <option value="coordinator">Điều phối viên</option>
                            <option value="nurse">Điều dưỡng / KTV</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Ngày đánh giá lại</label>
                        <input type="date" name="dreassess_at" class="form-control" value="<?php echo date('Y-m-d', strtotime('+90 days')); ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Thông số tùy chỉnh (để trống nếu lấy mặc định theo phác đồ)</label>
                        <input type="text" name="cparameters_json" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success btn-sm">Thêm vào kế hoạch</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<!-- Lịch sử phê duyệt -->
<div class="eterna-card p-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-journal-check"></i> Lịch sử phê duyệt &amp; Thay đổi</h6>
    <?php if (empty($audit_events)): ?>
        <div class="small text-muted">Chưa có thao tác phê duyệt/chỉnh sửa nào được ghi nhận.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Thời gian</th>
                        <th>Người thao tác (Vai trò)</th>
                        <th>Hành động</th>
                        <th>Đối tượng</th>
                        <th>Phiên bản</th>
                        <th>Lý do</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($audit_events as $ae): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($ae['dcreated_at']); ?></td>
                            <td>#<?php echo htmlspecialchars($ae['cactor_id'] . ' (' . $ae['cactor_role'] . ')'); ?></td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($ae['caction']); ?></td>
                            <td><?php echo htmlspecialchars($ae['centity_type'] . ' #' . $ae['centity_id']); ?></td>
                            <td><?php echo htmlspecialchars($ae['cprotocol_version'] ?: '-'); ?></td>
                            <td><?php echo htmlspecialchars($ae['creason']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
