<?php
$kpi_map = array();
foreach ($comparisons as $c) {
    $kpi_map[$c['ccode']] = $c;
}
$red_count = 0; $yellow_count = 0; $green_count = 0;
foreach ($pathways as $pw) {
    if ($pw['cpriority_color'] === 'red') $red_count++;
    elseif ($pw['cpriority_color'] === 'yellow') $yellow_count++;
    elseif ($pw['cpriority_color'] === 'green') $green_count++;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Member Dashboard</h4>
        <div class="text-muted small">Tổng quan hồ sơ, chỉ số mới nhất, cảnh báo an toàn & dự thảo Clinical Copilot</div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo site_url('eterna/timeline'); ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-clock-history"></i> Xem Timeline</a>
        <a href="<?php echo site_url('eterna/assessment'); ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-diagram-3"></i> 12 Pathways</a>
        <a href="<?php echo site_url('eterna/interventions'); ?>" class="btn btn-success btn-sm"><i class="bi bi-calendar2-check"></i> Kế hoạch 90 ngày</a>
    </div>
</div>

<!-- 4 KPI Cards (Wireframe trang 13 PDF) -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="eterna-card p-3 border-start border-4 border-danger">
            <div class="small text-muted">HbA1c (T+3 tháng)</div>
            <div class="fs-3 fw-bold text-danger">
                <?php echo isset($kpi_map['HBA1C']) ? $kpi_map['HBA1C']['latest_value'] . ' ' . $kpi_map['HBA1C']['cunit'] : 'N/A'; ?>
            </div>
            <div class="small text-muted">
                T0: <?php echo isset($kpi_map['HBA1C']) ? $kpi_map['HBA1C']['prev_value'] . '%' : '-'; ?>
                • <span class="text-danger fw-semibold">Ưu tiên kiểm soát</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="eterna-card p-3 border-start border-4 border-success">
            <div class="small text-muted">LDL-C (T+3 tháng)</div>
            <div class="fs-3 fw-bold text-success">
                <?php echo isset($kpi_map['LDL_C']) ? $kpi_map['LDL_C']['latest_value'] . ' ' . $kpi_map['LDL_C']['cunit'] : 'N/A'; ?>
            </div>
            <div class="small text-muted">
                T0: <?php echo isset($kpi_map['LDL_C']) ? $kpi_map['LDL_C']['prev_value'] . ' mmol/L' : '-'; ?>
                • <span class="text-success fw-semibold">Cải thiện</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="eterna-card p-3 border-start border-4 border-success">
            <div class="small text-muted">eGFR (CKD-EPI)</div>
            <div class="fs-3 fw-bold text-dark">
                <?php echo isset($kpi_map['EGFR']) ? $kpi_map['EGFR']['latest_value'] : 'N/A'; ?>
            </div>
            <div class="small text-muted">
                T0: <?php echo isset($kpi_map['EGFR']) ? $kpi_map['EGFR']['prev_value'] : '-'; ?>
                • UACR: <?php echo isset($kpi_map['UACR']) ? $kpi_map['UACR']['latest_value'] . ' mg/g' : '-'; ?>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="eterna-card p-3 border-start border-4 border-primary">
            <div class="small text-muted">25-OH Vitamin D (Đo trực tiếp)</div>
            <div class="fs-3 fw-bold text-dark">
                <?php echo isset($kpi_map['VIT_D_25OH']) ? $kpi_map['VIT_D_25OH']['latest_value'] . ' ' . $kpi_map['VIT_D_25OH']['cunit'] : 'N/A'; ?>
            </div>
            <div class="small text-muted">
                Ưu tiên hơn dự báo biểu sinh cũ
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left: Clinical Insights (AI Draft + Citations) -->
    <div class="col-lg-7">
        <div class="eterna-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-stars text-success"></i> Tổng hợp lâm sàng &amp; Gợi ý chuyên môn</h6>
            </div>

            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-doctor" type="button">Bản chuyên môn (Bác sĩ)</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-member" type="button">Bản dễ hiểu (Thành viên)</button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-doctor">
                    <div class="p-3 bg-light rounded border small" style="white-space: pre-line; line-height: 1.6;">
                        <?php echo htmlspecialchars($ai_draft['doctor_summary']); ?>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-member">
                    <div class="p-3 bg-light rounded border small" style="line-height: 1.6;">
                        <?php echo htmlspecialchars($ai_draft['member_summary']); ?>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <div class="small fw-semibold text-muted mb-2">Nguồn tài liệu tham chiếu (Bắt buộc có nguồn):</div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($ai_draft['citations'] as $cit): ?>
                        <span class="badge bg-light text-dark border">
                            <i class="bi bi-file-earmark-text"></i>
                            <?php echo htmlspecialchars($cit['source_id'] . ' (tr.' . $cit['page'] . ')'); ?>:
                            <?php echo htmlspecialchars($cit['note']); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Safety Alerts, Pathway Summary & CarePlan Status -->
    <div class="col-lg-5">
        <div class="eterna-card p-4 mb-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-shield-exclamation text-danger"></i> Cảnh báo an toàn &amp; Hồ sơ cần xác minh</h6>
            <?php foreach ($safety_alerts as $al): ?>
                <div class="alert alert-<?php echo htmlspecialchars($al['level']); ?> py-2 px-3 mb-2 small">
                    <div class="fw-bold">[<?php echo htmlspecialchars($al['code']); ?>] <?php echo htmlspecialchars($al['title']); ?></div>
                    <div><?php echo htmlspecialchars($al['detail']); ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="eterna-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-clipboard-check"></i> Trạng thái Kế hoạch & Pathways</h6>
            <div class="d-flex gap-2 mb-3">
                <span class="badge pw-badge-red px-2 py-1">Đỏ (Ưu tiên): <?php echo $red_count; ?></span>
                <span class="badge pw-badge-yellow px-2 py-1">Vàng (Rà soát): <?php echo $yellow_count; ?></span>
                <span class="badge pw-badge-green px-2 py-1">Xanh (Đủ/Ổn): <?php echo $green_count; ?></span>
            </div>

            <?php if ($care_plan): ?>
                <div class="p-3 rounded border bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-semibold"><?php echo htmlspecialchars(str_replace(' (Draft v1)', '', $care_plan['ctitle'])); ?></span>
                        <span class="badge <?php echo $care_plan['nis_locked'] ? 'bg-success' : 'bg-secondary'; ?>">
                            <?php echo $care_plan['nis_locked'] ? 'ĐÃ PHÊ DUYỆT' : 'BẢN NHÁP'; ?>
                        </span>
                    </div>
                    <div class="small text-muted mb-2">
                        Thời hạn: <?php echo (int)$care_plan['nhorizon_days']; ?> ngày • Số hạng mục: <?php echo count($care_plan_items); ?>
                    </div>
                    <a href="<?php echo site_url('eterna/interventions'); ?>" class="btn btn-sm btn-outline-success w-100">
                        Mở Intervention Planner để rà soát / phê duyệt
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
