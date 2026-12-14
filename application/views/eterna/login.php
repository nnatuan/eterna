<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập — ETERNA Intelligence 1.0</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #09332e 0%, #0f4c45 55%, #16655c 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            letter-spacing: -0.01em;
            padding: 20px;
        }
        .login-card {
            max-width: 460px;
            width: 100%;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.22);
            overflow: hidden;
        }
        .login-header {
            background: #f4f7f6;
            border-bottom: 1px solid #dce5e3;
            padding: 24px 28px;
        }
        .demo-account-btn {
            font-size: 0.78rem;
            text-align: left;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-0 text-dark">ETERNA <span class="fw-light">1.0</span></h4>
                <div class="small text-muted">Qcare Intelligence • Clinical Portal</div>
            </div>
            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">Clinical Portal</span>
        </div>
    </div>

    <div class="p-4">
        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>
        <?php if (!empty($info_msg)): ?>
            <div class="alert alert-info py-2 small"><?php echo htmlspecialchars($info_msg); ?></div>
        <?php endif; ?>

        <form method="post" action="<?php echo site_url('auth/do_login'); ?>">
            <div class="mb-3">
                <label class="form-label small fw-semibold">Tên đăng nhập</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="cuserid" id="cuserid" class="form-control" placeholder="VD: bs.minh" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Mật khẩu</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="cpassword" id="cpassword" class="form-control" placeholder="Nhập mật khẩu..." required>
                </div>
            </div>
            <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
                <i class="bi bi-box-arrow-in-right"></i> Đăng nhập hệ thống
            </button>
        </form>

        <div class="mt-4 pt-3 border-top">
            <div class="small text-muted" style="line-height: 1.55;">
                <strong class="text-dark">ETERNA Intelligence</strong> là nền tảng hỗ trợ lâm sàng giúp bác sĩ và đội ngũ chăm sóc tổng hợp hồ sơ sức khỏe theo thời gian, phân tầng đánh giá đa chuyên khoa, kiểm tra tương tác an toàn và quản lý kế hoạch can thiệp cá thể hóa cho từng thành viên.
            </div>
        </div>
    </div>
</div>

</body>
</html>
