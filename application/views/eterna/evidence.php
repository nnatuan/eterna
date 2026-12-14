<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 fw-bold">Cập nhật bằng chứng y khoa</h4>
        <div class="text-muted small">Sàng lọc tài liệu y khoa mới (PubMed / Guideline / Cảnh báo an toàn), đối chiếu với phác đồ hiện hành để bác sĩ thẩm định</div>
    </div>
</div>

<div class="eterna-card p-4">
    <?php foreach ($evidence_records as $ev): ?>
        <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <span class="badge bg-primary"><?php echo htmlspecialchars($ev['csource_type']); ?></span>
                    <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($ev['cexternal_id']); ?></span>
                    <span class="text-muted small ms-2">Công bố: <?php echo htmlspecialchars($ev['dpublished_at']); ?></span>
                </div>
                <span class="badge <?php echo $ev['creview_status'] === 'approved' ? 'bg-success' : ($ev['creview_status'] === 'rejected' ? 'bg-secondary' : 'bg-warning text-dark'); ?>">
                    <?php echo strtoupper($ev['creview_status']); ?>
                </span>
            </div>

            <h6 class="fw-bold"><?php echo htmlspecialchars($ev['ctitle']); ?></h6>
            <div class="small mb-2"><strong>Tóm tắt PICO:</strong> <?php echo htmlspecialchars($ev['cpico_summary']); ?></div>
            <div class="alert alert-light border small py-2 mb-2">
                <strong>So sánh / Diff với Protocol <?php echo htmlspecialchars($ev['cprotocol_code'] . ' (' . $ev['current_protocol_version'] . ')'); ?>:</strong>
                <?php echo htmlspecialchars($ev['cdiff_note']); ?>
            </div>

            <form method="post" action="<?php echo site_url('eterna/evidence_action'); ?>" class="d-flex gap-2">
                <input type="hidden" name="evidence_id" value="<?php echo (int)$ev['nid']; ?>">
                <button type="submit" name="status" value="approved" class="btn btn-sm btn-success" <?php echo $actor['crole'] !== 'doctor' ? 'disabled' : ''; ?>>
                    <i class="bi bi-check-circle"></i> Duyệt cập nhật Protocol
                </button>
                <button type="submit" name="status" value="needs_info" class="btn btn-sm btn-outline-primary" <?php echo $actor['crole'] !== 'doctor' ? 'disabled' : ''; ?>>
                    Yêu cầu thêm tài liệu
                </button>
                <button type="submit" name="status" value="rejected" class="btn btn-sm btn-outline-danger" <?php echo $actor['crole'] !== 'doctor' ? 'disabled' : ''; ?>>
                    Từ chối
                </button>
            </form>
        </div>
    <?php endforeach; ?>
</div>
