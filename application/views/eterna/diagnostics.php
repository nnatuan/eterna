<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Kế hoạch xét nghiệm &amp; Kiểm tra bổ sung</h4>
        <div class="text-muted small">Đề xuất xét nghiệm bổ sung dựa trên hồ sơ hiện có và tránh lặp lại không cần thiết. Bác sĩ xem xét, điều chỉnh lý do và phê duyệt từng mục.</div>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#addDiagModal">
            <i class="bi bi-plus-circle"></i> Thêm đề xuất kiểm tra
        </button>
        <a href="<?php echo site_url('eterna/interventions'); ?>" class="btn btn-success btn-sm">Sang Kế hoạch can thiệp <i class="bi bi-arrow-right"></i></a>
    </div>
</div>

<div class="eterna-card p-4">
    <div class="table-responsive">
        <table class="table align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Độ ưu tiên</th>
                    <th>Xét nghiệm / Kiểm tra đề xuất</th>
                    <th>Kết quả trước & Dự kiến</th>
                    <th>Lý do (Có thể chỉnh sửa)</th>
                    <th>Trạng thái duyệt</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($diagnostic_plans as $dp): ?>
                    <tr>
                        <td>
                            <span class="badge <?php echo $dp['cpriority'] === 'high' ? 'bg-danger' : 'bg-warning text-dark'; ?>">
                                <?php echo strtoupper($dp['cpriority']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($dp['ctest_name']); ?></div>
                            <div class="text-muted">Mã: <?php echo htmlspecialchars($dp['ctest_code']); ?> • Nguồn: <?php echo htmlspecialchars($dp['csource_rule']); ?></div>
                        </td>
                        <td>
                            <div>Trước: <strong><?php echo htmlspecialchars($dp['cprev_result']); ?></strong></div>
                            <div class="text-muted">Dự kiến: <?php echo htmlspecialchars($dp['cplanned_timing']); ?></div>
                        </td>
                        <td style="min-width: 300px;">
                            <form method="post" action="<?php echo site_url('eterna/diagnostic_action'); ?>" class="d-flex flex-column gap-2">
                                <input type="hidden" name="plan_id" value="<?php echo (int)$dp['nid']; ?>">
                                <textarea name="reason" rows="2" class="form-control form-control-sm"><?php echo htmlspecialchars($dp['creason']); ?></textarea>
                                <div class="d-flex gap-2">
                                    <button type="submit" name="status" value="approved" class="btn btn-sm btn-success" <?php echo $actor['crole'] !== 'doctor' ? 'disabled' : ''; ?>>
                                        <i class="bi bi-check-lg"></i> Bác sĩ duyệt
                                    </button>
                                    <button type="submit" name="status" value="rejected" class="btn btn-sm btn-outline-danger" <?php echo $actor['crole'] !== 'doctor' ? 'disabled' : ''; ?>>
                                        <i class="bi bi-x-lg"></i> Bỏ qua
                                    </button>
                                </div>
                            </form>
                        </td>
                        <td>
                            <?php if ($dp['capproval_status'] === 'approved'): ?>
                                <span class="badge bg-success">APPROVED</span>
                            <?php elseif ($dp['capproval_status'] === 'rejected'): ?>
                                <span class="badge bg-secondary">REJECTED</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">PENDING</span>
                            <?php endif; ?>
                            <?php if (!empty($dp['dapproved_at'])): ?>
                                <div class="text-muted mt-1" style="font-size: 0.75rem;"><?php echo htmlspecialchars($dp['dapproved_at']); ?></div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($actor['crole'] !== 'doctor'): ?>
        <div class="alert alert-info py-2 px-3 mt-2 mb-0 small">
            <i class="bi bi-info-circle"></i> Bạn đang thao tác với vai trò <strong><?php echo strtoupper($actor['crole']); ?></strong>. Chức năng duyệt chỉ định chỉ mở cho vai trò <strong>DOCTOR</strong>.
        </div>
    <?php endif; ?>
</div>

<!-- Modal Thêm đề xuất kiểm tra -->
<div class="modal fade" id="addDiagModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" action="<?php echo site_url('eterna/add_diagnostic_plan'); ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Thêm đề xuất xét nghiệm / kiểm tra</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3 small">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Mã kiểm tra *</label>
                    <input type="text" name="ctest_code" class="form-control" placeholder="VD: HBA1C_3M" required>
                </div>
                <div class="col-md-7">
                    <label class="form-label fw-semibold">Tên xét nghiệm / kiểm tra *</label>
                    <input type="text" name="ctest_name" class="form-control" placeholder="VD: Định lượng HbA1c" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nhóm chuyên khoa</label>
                    <select name="cpathway_code" class="form-select">
                        <?php foreach ($pathways_catalog as $pw): ?>
                            <option value="<?php echo htmlspecialchars($pw['code']); ?>"><?php echo htmlspecialchars($pw['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Độ ưu tiên</label>
                    <select name="cpriority" class="form-select">
                        <option value="high">Cao (High)</option>
                        <option value="medium" selected>Trung bình (Medium)</option>
                        <option value="low">Thấp (Low)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kết quả lần trước</label>
                    <input type="text" name="cprev_result" class="form-control" placeholder="Chưa có">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Thời điểm dự kiến</label>
                    <input type="text" name="cplanned_timing" class="form-control" value="Trong 7 ngày">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Lý do chỉ định *</label>
                    <textarea name="creason" rows="2" class="form-control" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-success btn-sm">Lưu đề xuất</button>
            </div>
        </form>
    </div>
</div>
