<?php
// Chuẩn bị dữ liệu biểu đồ động 100% từ $observations
$chart_dates = array();
$series_map = array();
foreach ($observations as $obs) {
    if ($obs['cmeasurement_type'] === 'prediction' || $obs['fvalue'] === null) {
        continue;
    }
    if (!in_array($obs['ccode'], array('HBA1C', 'GLUCOSE', 'HOMA_IR', 'LDL_C'), true)) {
        continue;
    }
    $d = $obs['dobserved_at'];
    if (!in_array($d, $chart_dates, true)) {
        $chart_dates[] = $d;
    }
    $series_map[$obs['ccode']][$d] = (float)$obs['fvalue'];
}
sort($chart_dates);

$chart_datasets = array();
$palette = array(
    'HBA1C' => array('label' => 'HbA1c (%)', 'color' => '#dc2626'),
    'GLUCOSE' => array('label' => 'Glucose (mmol/L)', 'color' => '#d97706'),
    'HOMA_IR' => array('label' => 'HOMA-IR', 'color' => '#2563eb'),
    'LDL_C' => array('label' => 'LDL-C (mmol/L)', 'color' => '#16a34a'),
);
foreach ($palette as $code => $meta) {
    if (!empty($series_map[$code])) {
        $pts = array();
        foreach ($chart_dates as $d) {
            $pts[] = isset($series_map[$code][$d]) ? $series_map[$code][$d] : null;
        }
        $chart_datasets[] = array(
            'label' => $meta['label'],
            'data' => $pts,
            'borderColor' => $meta['color'],
            'backgroundColor' => $meta['color'],
            'tension' => 0.2,
            'borderWidth' => 2,
            'spanGaps' => true,
        );
    }
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Health Timeline &amp; So sánh chỉ số</h4>
        <div class="text-muted small">Theo dõi diễn biến xét nghiệm, toa thuốc, hình ảnh &amp; tài liệu đính kèm của hồ sơ <?php echo htmlspecialchars($member_code); ?></div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addObsModal">
            <i class="bi bi-plus-circle"></i> Nhập kết quả xét nghiệm
        </button>
        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addMedModal">
            <i class="bi bi-capsule"></i> Ghi nhận thuốc
        </button>
        <div class="btn-group btn-group-sm">
            <?php
            $types = array('all' => 'Tất cả', 'lab' => 'Xét nghiệm', 'prescription' => 'Toa thuốc', 'imaging' => 'Hình ảnh', 'treatment_log' => 'Điều trị', 'epigenetic' => 'Biểu sinh');
            foreach ($types as $k => $label):
            ?>
                <a href="<?php echo site_url('eterna/timeline?type=' . $k); ?>" class="btn <?php echo $filter_type === $k ? 'btn-dark' : 'btn-outline-secondary'; ?>">
                    <?php echo $label; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Chart.js Biểu đồ diễn biến động -->
<div class="eterna-card p-4 mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-graph-up"></i> Biểu đồ diễn biến chỉ số theo thời gian</h6>
    <?php if (empty($chart_datasets)): ?>
        <div class="text-muted small py-4 text-center">Chưa có dữ liệu xét nghiệm chuyển hóa để vẽ biểu đồ. Hãy bấm "Nhập kết quả xét nghiệm" để thêm dữ liệu.</div>
    <?php else: ?>
        <div style="height: 250px;">
            <canvas id="biomarkerTrendChart"></canvas>
        </div>
    <?php endif; ?>
</div>

<!-- Bảng so sánh chỉ số -->
<div class="eterna-card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Bảng so sánh chỉ số xét nghiệm theo thời gian</h6>
        <span class="badge bg-info-subtle text-info-emphasis border">Đối chiếu tự động theo đơn vị chuẩn</span>
    </div>
    <?php if (empty($comparisons)): ?>
        <div class="text-muted small">Chưa có chỉ số nào được ghi nhận cho hồ sơ này.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle small">
                <thead class="table-light">
                    <tr>
                        <th>Chỉ số</th>
                        <th>Lần trước</th>
                        <th>Mới nhất</th>
                        <th>Chênh lệch</th>
                        <th>Khoảng tham chiếu</th>
                        <th>Phương pháp &amp; Nguồn</th>
                        <th>Đánh giá lâm sàng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($comparisons as $c): ?>
                        <tr>
                            <td class="fw-semibold"><?php echo htmlspecialchars($c['cname']); ?> <span class="text-muted">(<?php echo htmlspecialchars($c['ccode']); ?>)</span></td>
                            <td><?php echo $c['prev_value'] !== null ? $c['prev_value'] . ' ' . htmlspecialchars($c['cunit']) : '-'; ?></td>
                            <td class="fw-bold <?php echo ($c['cflag'] === 'critical' || $c['cflag'] === 'high') ? 'text-danger' : 'text-dark'; ?>">
                                <?php echo $c['latest_value'] . ' ' . htmlspecialchars($c['cunit']); ?>
                                <?php if ($c['cverification_status'] === 'pending_review'): ?>
                                    <span class="badge bg-warning text-dark ms-1">Chờ duyệt</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($c['delta'] !== null): ?>
                                    <?php echo ($c['delta'] > 0 ? '+' : '') . $c['delta']; ?>
                                    (<?php echo ($c['delta_pct'] > 0 ? '+' : '') . $c['delta_pct']; ?>%)
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?php echo ($c['cref_low'] !== null ? $c['cref_low'] : '-') . ' – ' . ($c['cref_high'] !== null ? $c['cref_high'] : '-') . ' ' . htmlspecialchars($c['cunit']); ?></td>
                            <td>
                                <div><?php echo htmlspecialchars($c['cmethod']); ?></div>
                                <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($c['csource_id'] . ' tr.' . $c['nsource_page']); ?></span>
                            </td>
                            <td style="max-width: 280px;"><?php echo htmlspecialchars($c['rule_note']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if (!empty($predictions)): ?>
        <div class="alert alert-secondary py-2 px-3 mt-2 mb-0 small">
            <strong>Dữ liệu dự báo tách riêng (Không đồng nhất xét nghiệm trực tiếp):</strong>
            <?php foreach ($predictions as $p): ?>
                <span class="ms-2">[<?php echo htmlspecialchars($p['csource_id']); ?>] <?php echo htmlspecialchars($p['cname'] . ': ' . $p['fvalue'] . ' ' . $p['cunit'] . ' (' . $p['dobserved_at'] . ')'); ?></span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Danh sách thuốc đã ghi nhận -->
<div class="eterna-card p-4 mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-capsule"></i> Thuốc đang sử dụng &amp; Toa lịch sử</h6>
    <?php if (empty($medications)): ?>
        <div class="text-muted small">Chưa có thông tin thuốc cho hồ sơ này.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tên thuốc</th>
                        <th>Liều / Đường dùng</th>
                        <th>Hướng dẫn &amp; Ngày kê</th>
                        <th>Trạng thái</th>
                        <th>Lưu ý an toàn</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($medications as $med): ?>
                        <tr>
                            <td class="fw-semibold"><?php echo htmlspecialchars($med['cmedication_name']); ?></td>
                            <td><?php echo htmlspecialchars($med['cdose'] . ' • ' . $med['croute'] . ' • ' . $med['cfrequency']); ?></td>
                            <td>
                                <div><?php echo htmlspecialchars($med['cinstruction_note']); ?></div>
                                <div class="text-muted"><?php echo htmlspecialchars($med['dprescribed_at']); ?></div>
                            </td>
                            <td>
                                <span class="badge <?php echo $med['cstatus'] === 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo strtoupper($med['cstatus']); ?>
                                </span>
                            </td>
                            <td class="text-warning-emphasis"><?php echo htmlspecialchars($med['cwarning_flag'] ?: '-'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Danh sách tài liệu gốc -->
<div class="eterna-card p-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-folder2-open"></i> Hồ sơ &amp; Tài liệu đính kèm</h6>
    <?php if (empty($filtered_documents)): ?>
        <div class="text-muted small">Chưa có tài liệu nào.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã nguồn</th>
                        <th>Loại</th>
                        <th>Tên tài liệu</th>
                        <th>Ngày đo/lập</th>
                        <th>Trạng thái đọc</th>
                        <th>Ghi chú / Hành động xác minh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filtered_documents as $doc): ?>
                        <tr>
                            <td class="fw-semibold"><?php echo htmlspecialchars($doc['csource_id']); ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($doc['cdoc_type']); ?></span></td>
                            <td><?php echo htmlspecialchars($doc['ctitle']); ?> <div class="text-muted" style="font-size: 0.78rem;"><?php echo htmlspecialchars($doc['cfile_name']); ?></div></td>
                            <td><?php echo htmlspecialchars($doc['dobserved_at']); ?></td>
                            <td>
                                <?php if ($doc['cparse_status'] === 'unreadable'): ?>
                                    <span class="badge bg-danger">KHÔNG ĐỌC ĐƯỢC</span>
                                <?php elseif ($doc['cparse_status'] === 'pending_review'): ?>
                                    <span class="badge bg-warning text-dark">CHỜ XÁC MINH</span>
                                <?php else: ?>
                                    <span class="badge bg-success">ĐÃ XÁC MINH</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div><?php echo htmlspecialchars($doc['creview_note']); ?></div>
                                <?php if ($doc['cparse_status'] === 'unreadable'): ?>
                                    <form method="post" action="<?php echo site_url('eterna/verify_document'); ?>" class="d-flex gap-2 mt-2">
                                        <input type="hidden" name="doc_id" value="<?php echo (int)$doc['nid']; ?>">
                                        <input type="text" name="review_note" class="form-control form-control-sm" placeholder="Nhập kết luận xác minh của bác sĩ từ file gốc..." required>
                                        <button type="submit" class="btn btn-sm btn-primary text-nowrap">Lưu xác minh</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Nhập kết quả xét nghiệm -->
<div class="modal fade" id="addObsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="post" action="<?php echo site_url('eterna/add_observation'); ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Nhập kết quả xét nghiệm mới (<?php echo htmlspecialchars($member_code); ?>)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3 small">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Mã chỉ số *</label>
                    <input type="text" name="ccode" class="form-control" placeholder="VD: HBA1C, GLUCOSE, ALT..." required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tên chỉ số *</label>
                    <input type="text" name="cname" class="form-control" placeholder="VD: HbA1c" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nhóm chuyên khoa</label>
                    <select name="cpathway_code" class="form-select">
                        <?php foreach ($pathways_catalog as $pw): ?>
                            <option value="<?php echo htmlspecialchars($pw['code']); ?>"><?php echo htmlspecialchars($pw['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Giá trị *</label>
                    <input type="number" step="0.01" name="fvalue" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Đơn vị *</label>
                    <input type="text" name="cunit" class="form-control" placeholder="%, mmol/L, mg/dL..." required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Ngưỡng dưới</label>
                    <input type="number" step="0.01" name="cref_low" class="form-control" placeholder="4.0">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Ngưỡng trên</label>
                    <input type="number" step="0.01" name="cref_high" class="form-control" placeholder="5.6">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Ngày xét nghiệm *</label>
                    <input type="date" name="dobserved_at" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Phương pháp đo</label>
                    <input type="text" name="cmethod" class="form-control" placeholder="HPLC / Enzymatic...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Loại dữ liệu</label>
                    <select name="cmeasurement_type" class="form-select">
                        <option value="direct">Đo trực tiếp (Direct)</option>
                        <option value="derived">Chỉ số tính toán (Derived)</option>
                        <option value="prediction">Dự báo (Prediction)</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Tên tài liệu / Phiếu xét nghiệm nguồn</label>
                    <input type="text" name="doc_title" class="form-control" placeholder="VD: Phiếu xét nghiệm Medlatec tháng 12/2026">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-success btn-sm">Lưu kết quả</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ghi nhận thuốc -->
<div class="modal fade" id="addMedModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" action="<?php echo site_url('eterna/add_medication'); ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Ghi nhận thuốc của thành viên</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3 small">
                <div class="col-12">
                    <label class="form-label fw-semibold">Tên thuốc / Hoạt chất *</label>
                    <input type="text" name="cmedication_name" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Liều dùng</label>
                    <input type="text" name="cdose" class="form-control" placeholder="500 mg">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Đường dùng</label>
                    <input type="text" name="croute" class="form-control" value="Uống">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tần suất</label>
                    <input type="text" name="cfrequency" class="form-control" placeholder="1 lần/ngày">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Trạng thái</label>
                    <select name="cstatus" class="form-select">
                        <option value="active">Đang sử dụng (Active)</option>
                        <option value="historical">Toa lịch sử (Historical)</option>
                        <option value="unverified">Chờ xác minh</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Ngày kê toa</label>
                    <input type="date" name="dprescribed_at" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Hướng dẫn sử dụng</label>
                    <input type="text" name="cinstruction_note" class="form-control" placeholder="VD: Uống sau ăn sáng">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Cảnh báo cần lưu ý (nếu có)</label>
                    <input type="text" name="cwarning_flag" class="form-control" placeholder="VD: Cần đối chiếu tương tác hoặc xác nhận liều">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary btn-sm">Lưu thông tin thuốc</button>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($chart_datasets)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var ctx = document.getElementById('biomarkerTrendChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_dates); ?>,
            datasets: <?php echo json_encode($chart_datasets); ?>
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
});
</script>
<?php endif; ?>
