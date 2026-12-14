<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Đánh giá lâm sàng (12 Pathways)</h4>
        <div class="text-muted small">Phân tầng mức độ ưu tiên theo 12 nhóm chuyên khoa (Màu sắc mang tính định hướng theo dõi, không thay thế chẩn đoán của bác sĩ)</div>
    </div>
    <a href="<?php echo site_url('eterna/diagnostics'); ?>" class="btn btn-success btn-sm">Sang Diagnostic Planner <i class="bi bi-arrow-right"></i></a>
</div>

<div class="eterna-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Clinical Pathway</th>
                    <th>Mức ưu tiên</th>
                    <th>Vấn đề & Lý do</th>
                    <th>Dữ liệu thiếu</th>
                    <th>Nguồn dẫn</th>
                    <th>Đề xuất xử lý</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $color_labels = array(
                    'red' => 'ĐỎ - Ưu tiên',
                    'yellow' => 'VÀNG - Rà soát',
                    'green' => 'XANH - Ổn / Đủ',
                    'gray' => 'XÁM - Thiếu dữ liệu',
                    'na' => 'N/A - Không áp dụng',
                );
                foreach ($pathways as $pw):
                    $c = $pw['cpriority_color'];
                ?>
                    <tr>
                        <td class="text-muted"><?php echo (int)$pw['nsort_order']; ?></td>
                        <td class="fw-bold"><?php echo htmlspecialchars($pw['cpathway_name']); ?></td>
                        <td>
                            <span class="badge pw-badge-<?php echo htmlspecialchars($c); ?> px-2 py-1">
                                <?php echo isset($color_labels[$c]) ? $color_labels[$c] : strtoupper($c); ?>
                            </span>
                        </td>
                        <td style="max-width: 280px;">
                            <div class="fw-semibold"><?php echo htmlspecialchars($pw['cproblem_summary']); ?></div>
                            <div class="text-muted"><?php echo htmlspecialchars($pw['creason']); ?></div>
                        </td>
                        <td style="max-width: 200px;"><?php echo htmlspecialchars($pw['cmissing_data']); ?></td>
                        <td>
                            <?php if (!empty($pw['cevidence_sources'])): ?>
                                <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($pw['cevidence_sources']); ?></span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td style="max-width: 220px;"><?php echo htmlspecialchars($pw['crecommended_actions']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
