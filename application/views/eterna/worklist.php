<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Danh sách công việc lâm sàng</h4>
        <div class="text-muted small">Theo dõi công việc cần xử lý theo mức độ ưu tiên, vai trò phụ trách và thời hạn</div>
    </div>
    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addTaskModal">
        <i class="bi bi-plus-circle"></i> Tạo công việc mới
    </button>
</div>

<!-- Filter Bar -->
<div class="eterna-card p-3 mb-4">
    <form method="get" action="<?php echo site_url('eterna/worklist'); ?>" class="row g-2 align-items-end small">
        <div class="col-md-3">
            <label class="form-label mb-1">Vai trò phụ trách</label>
            <select name="role" class="form-select form-select-sm">
                <option value="all" <?php echo $filters['role'] === 'all' ? 'selected' : ''; ?>>Tất cả vai trò</option>
                <option value="doctor" <?php echo $filters['role'] === 'doctor' ? 'selected' : ''; ?>>Doctor (Bác sĩ)</option>
                <option value="coordinator" <?php echo $filters['role'] === 'coordinator' ? 'selected' : ''; ?>>Coordinator (Điều phối)</option>
                <option value="nurse" <?php echo $filters['role'] === 'nurse' ? 'selected' : ''; ?>>Nurse / KTV</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label mb-1">Mức độ ưu tiên</label>
            <select name="priority" class="form-select form-select-sm">
                <option value="all" <?php echo $filters['priority'] === 'all' ? 'selected' : ''; ?>>Tất cả</option>
                <option value="critical" <?php echo $filters['priority'] === 'critical' ? 'selected' : ''; ?>>Critical (Khẩn)</option>
                <option value="high" <?php echo $filters['priority'] === 'high' ? 'selected' : ''; ?>>High (Cao)</option>
                <option value="medium" <?php echo $filters['priority'] === 'medium' ? 'selected' : ''; ?>>Medium</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label mb-1">Trạng thái</label>
            <select name="status" class="form-select form-select-sm">
                <option value="all" <?php echo $filters['status'] === 'all' ? 'selected' : ''; ?>>Tất cả</option>
                <option value="open" <?php echo $filters['status'] === 'open' ? 'selected' : ''; ?>>Open</option>
                <option value="acknowledged" <?php echo $filters['status'] === 'acknowledged' ? 'selected' : ''; ?>>Acknowledged</option>
                <option value="resolved" <?php echo $filters['status'] === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                <option value="escalated" <?php echo $filters['status'] === 'escalated' ? 'selected' : ''; ?>>Escalated</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-sm btn-success w-100"><i class="bi bi-funnel"></i> Lọc Worklist</button>
        </div>
    </form>
</div>

<div class="eterna-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Ưu tiên</th>
                    <th>Thành viên & Sự kiện</th>
                    <th>Công việc & Lý do</th>
                    <th>Vai trò / Hạn</th>
                    <th>Trạng thái & Xử lý</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $t): ?>
                    <tr>
                        <td>
                            <span class="badge <?php echo $t['cpriority'] === 'critical' ? 'bg-danger' : ($t['cpriority'] === 'high' ? 'bg-warning text-dark' : 'bg-secondary'); ?>">
                                <?php echo strtoupper($t['cpriority']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($t['cmember_code']); ?></div>
                            <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($t['clinked_event']); ?></span>
                        </td>
                        <td style="max-width: 340px;">
                            <div class="fw-semibold"><?php echo htmlspecialchars($t['ctitle']); ?></div>
                            <div class="text-muted"><?php echo htmlspecialchars($t['creason']); ?></div>
                            <?php if (!empty($t['cresolution_note'])): ?>
                                <div class="text-success mt-1"><strong>Ghi chú xử lý:</strong> <?php echo htmlspecialchars($t['cresolution_note']); ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info-emphasis"><?php echo strtoupper($t['crole_target']); ?></span>
                            <div class="text-muted mt-1"><?php echo htmlspecialchars($t['ddue_at']); ?></div>
                        </td>
                        <td style="min-width: 240px;">
                            <div class="mb-2">
                                <span class="badge <?php echo $t['cstatus'] === 'resolved' ? 'bg-success' : ($t['cstatus'] === 'open' ? 'bg-danger' : 'bg-primary'); ?>">
                                    <?php echo strtoupper($t['cstatus']); ?>
                                </span>
                            </div>
                            <form method="post" action="<?php echo site_url('eterna/task_action'); ?>" class="d-flex flex-column gap-1">
                                <input type="hidden" name="task_id" value="<?php echo (int)$t['nid']; ?>">
                                <input type="text" name="resolution_note" class="form-control form-control-sm" placeholder="Ghi chú xác nhận/xử lý...">
                                <div class="d-flex gap-1">
                                    <button type="submit" name="status" value="acknowledged" class="btn btn-xs btn-outline-primary btn-sm py-0 px-2">Tiếp nhận</button>
                                    <button type="submit" name="status" value="resolved" class="btn btn-xs btn-success btn-sm py-0 px-2">Hoàn tất</button>
                                    <button type="submit" name="status" value="escalated" class="btn btn-xs btn-outline-danger btn-sm py-0 px-2">Chuyển cấp</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tạo công việc mới -->
<div class="modal fade" id="addTaskModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" action="<?php echo site_url('eterna/create_task'); ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tạo công việc mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3 small">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Hồ sơ thành viên *</label>
                    <select name="cmember_code" class="form-select">
                        <?php foreach ($members as $m): ?>
                            <option value="<?php echo htmlspecialchars($m['ccode']); ?>" <?php echo ($member && $m['ccode'] === $member['ccode']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($m['ccode'] . ' — ' . $m['cname']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Vai trò phụ trách</label>
                    <select name="crole_target" class="form-select">
                        <option value="doctor">Bác sĩ (Doctor)</option>
                        <option value="coordinator" selected>Điều phối viên</option>
                        <option value="nurse">Điều dưỡng / KTV</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Tiêu đề công việc *</label>
                    <input type="text" name="ctitle" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Mức độ ưu tiên</label>
                    <select name="cpriority" class="form-select">
                        <option value="critical">Khẩn (Critical)</option>
                        <option value="high">Cao (High)</option>
                        <option value="medium" selected>Trung bình</option>
                        <option value="low">Thấp</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Hạn xử lý</label>
                    <input type="datetime-local" name="ddue_at" class="form-control" value="<?php echo date('Y-m-d\T17:00', strtotime('+1 day')); ?>">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Chi tiết / Lý do *</label>
                    <textarea name="creason" rows="2" class="form-control" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-success btn-sm">Tạo công việc</button>
            </div>
        </form>
    </div>
</div>
