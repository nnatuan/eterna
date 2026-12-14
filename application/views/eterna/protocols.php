<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Thư viện phác đồ can thiệp</h4>
        <div class="text-muted small">Quản lý 3 trục độc lập: Chất lượng bằng chứng + Pháp lý + Phê duyệt nội bộ. Tách riêng khu vực nghiên cứu.</div>
    </div>
    <?php if ($actor['crole'] === 'doctor' || $actor['crole'] === 'admin'): ?>
        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addProtocolModal">
            <i class="bi bi-plus-circle"></i> Thêm phác đồ mới
        </button>
    <?php endif; ?>
</div>

<div class="row g-3">
    <?php foreach ($protocols as $p): ?>
        <div class="col-md-6">
            <div class="eterna-card p-4 h-100 <?php echo !(int)$p['nis_schedulable'] ? 'border-warning border-2' : ''; ?>">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="badge bg-dark"><?php echo htmlspecialchars($p['cprotocol_code'] . ' • ' . $p['cversion']); ?></span>
                        <span class="badge bg-info-subtle text-info-emphasis"><?php echo strtoupper($p['ctier']); ?></span>
                        <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($p['ccategory']); ?></span>
                    </div>
                    <?php if ((int)$p['nis_schedulable'] === 0): ?>
                        <span class="badge bg-danger">CHẶN LẬP Y LỆNH (RESEARCH ONLY)</span>
                    <?php else: ?>
                        <span class="badge bg-success">ĐƯỢC PHÉP LẬP LỊCH</span>
                    <?php endif; ?>
                </div>

                <h6 class="fw-bold mb-2"><?php echo htmlspecialchars($p['ctitle']); ?></h6>
                <div class="small mb-2">
                    <div><strong>Bằng chứng:</strong> <?php echo htmlspecialchars($p['cevidence_level']); ?></div>
                    <div><strong>Pháp lý:</strong> <?php echo htmlspecialchars($p['cregulatory_status']); ?></div>
                    <div><strong>Phê duyệt nội bộ:</strong> <?php echo strtoupper($p['cinternal_approval']); ?> (Hiệu lực: <?php echo htmlspecialchars($p['deffective_date']); ?>)</div>
                </div>
                <div class="p-2 bg-light rounded border small mb-2">
                    <strong>Thông số:</strong> <?php echo htmlspecialchars($p['cparameters_json']); ?>
                </div>
                <div class="small text-danger mb-1"><strong>Chống chỉ định:</strong> <?php echo htmlspecialchars($p['ccontraindications']); ?></div>
                <div class="small text-muted"><strong>Nguồn:</strong> <?php echo htmlspecialchars($p['csource_ref'] . ' — ' . $p['csource_context']); ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Modal Thêm phác đồ mới -->
<div class="modal fade" id="addProtocolModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="post" action="<?php echo site_url('eterna/create_protocol'); ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Thêm phác đồ vào thư viện</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3 small">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Mã phác đồ *</label>
                    <input type="text" name="cprotocol_code" class="form-control" placeholder="VD: PROT-LIV-01" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Phiên bản</label>
                    <input type="text" name="cversion" class="form-control" value="v1.0">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tên phác đồ *</label>
                    <input type="text" name="ctitle" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nhóm can thiệp *</label>
                    <input type="text" name="ccategory" class="form-control" placeholder="Thuốc / Peptide / TPE / IV..." required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Phân tầng</label>
                    <select name="ctier" class="form-select">
                        <option value="core">Core</option>
                        <option value="enhanced">Enhanced</option>
                        <option value="advanced">Advanced</option>
                        <option value="research">Research (Chỉ nghiên cứu)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Phê duyệt nội bộ</label>
                    <select name="cinternal_approval" class="form-select">
                        <option value="approved">Đã duyệt (Cho phép lập lịch)</option>
                        <option value="research_only">Chỉ nghiên cứu (Chặn lập y lệnh)</option>
                        <option value="draft">Bản nháp</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Mức độ bằng chứng</label>
                    <input type="text" name="cevidence_level" class="form-control" placeholder="Level A / B / C...">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tình trạng pháp lý</label>
                    <input type="text" name="cregulatory_status" class="form-control" placeholder="Được phép lưu hành / Nghiên cứu...">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Thông số chuẩn *</label>
                    <input type="text" name="cparameters_json" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Chống chỉ định</label>
                    <input type="text" name="ccontraindications" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Mã nguồn (DOI/SOP) *</label>
                    <input type="text" name="csource_ref" class="form-control" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Trích dẫn ngữ cảnh nguồn</label>
                    <input type="text" name="csource_context" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-success btn-sm">Lưu phác đồ</button>
            </div>
        </form>
    </div>
</div>
