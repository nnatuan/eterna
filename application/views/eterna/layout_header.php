<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ETERNA Intelligence 1.0 — Clinical Copilot & Member Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --eterna-teal: #0f4c45;
            --eterna-teal-dark: #09332e;
            --eterna-bg: #f4f7f6;
            --eterna-border: #dce5e3;
        }
        body {
            background-color: var(--eterna-bg);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: #1e293b;
            letter-spacing: -0.01em;
        }
        .eterna-sidebar {
            width: 265px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--eterna-teal-dark) 0%, var(--eterna-teal) 100%);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }
        .eterna-main {
            margin-left: 265px;
            min-height: 100vh;
        }
        .eterna-nav-link {
            color: rgba(255, 255, 255, 0.82);
            padding: 10px 16px;
            border-radius: 8px;
            margin: 2px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-size: 0.92rem;
            transition: all 0.15s ease;
        }
        .eterna-nav-link:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
        }
        .eterna-nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            font-weight: 600;
        }
        .eterna-topbar {
            background: #fff;
            border-bottom: 1px solid var(--eterna-border);
            padding: 12px 24px;
        }
        .eterna-card {
            background: #fff;
            border: 1px solid var(--eterna-border);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(15, 76, 69, 0.04);
        }
        .pw-badge-red { background-color: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .pw-badge-yellow { background-color: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
        .pw-badge-green { background-color: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .pw-badge-gray { background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
        .pw-badge-na { background-color: #f8fafc; color: #94a3b8; border: 1px solid #e2e8f0; }
        @media (max-width: 991.98px) {
            .eterna-sidebar { position: static; width: 100%; min-height: auto; }
            .eterna-main { margin-left: 0; }
        }
    </style>
</head>
<body>

<aside class="eterna-sidebar d-flex flex-column py-3">
    <div class="px-3 pb-3 mb-2 border-bottom border-white border-opacity-25">
        <div class="fw-bold fs-5 tracking-tight">ETERNA <span class="fw-light">1.0</span></div>
        <div class="small text-white-50">Qcare Longevity • Clinical Portal</div>
    </div>

    <div class="px-3 mb-1 text-uppercase small text-white-50 fw-semibold" style="font-size: 0.72rem;">Lâm sàng &amp; Hồ sơ</div>
    <a href="<?php echo site_url('eterna/members'); ?>" class="eterna-nav-link <?php echo $active_nav === 'members' ? 'active' : ''; ?>">
        <i class="bi bi-people"></i> Danh sách thành viên
    </a>
    <a href="<?php echo site_url('eterna'); ?>" class="eterna-nav-link <?php echo $active_nav === 'dashboard' ? 'active' : ''; ?>">
        <i class="bi bi-speedometer2"></i> Member Dashboard
    </a>
    <a href="<?php echo site_url('eterna/timeline'); ?>" class="eterna-nav-link <?php echo $active_nav === 'timeline' ? 'active' : ''; ?>">
        <i class="bi bi-clock-history"></i> Health Timeline
    </a>
    <a href="<?php echo site_url('eterna/assessment'); ?>" class="eterna-nav-link <?php echo $active_nav === 'assessment' ? 'active' : ''; ?>">
        <i class="bi bi-diagram-3"></i> Clinical Assessment
    </a>
    <a href="<?php echo site_url('eterna/diagnostics'); ?>" class="eterna-nav-link <?php echo $active_nav === 'diagnostics' ? 'active' : ''; ?>">
        <i class="bi bi-clipboard2-pulse"></i> Diagnostic Planner
    </a>
    <a href="<?php echo site_url('eterna/interventions'); ?>" class="eterna-nav-link <?php echo $active_nav === 'interventions' ? 'active' : ''; ?>">
        <i class="bi bi-calendar2-check"></i> Intervention Planner
    </a>
    <a href="<?php echo site_url('eterna/worklist'); ?>" class="eterna-nav-link <?php echo $active_nav === 'worklist' ? 'active' : ''; ?>">
        <i class="bi bi-list-task"></i> Clinical Worklist
        <?php if (!empty($open_tasks_count)): ?>
            <span class="badge bg-danger ms-auto rounded-pill"><?php echo (int)$open_tasks_count; ?></span>
        <?php endif; ?>
    </a>

    <div class="px-3 mt-3 mb-1 text-uppercase small text-white-50 fw-semibold" style="font-size: 0.72rem;">Tri thức & Bằng chứng</div>
    <a href="<?php echo site_url('eterna/protocols'); ?>" class="eterna-nav-link <?php echo $active_nav === 'protocols' ? 'active' : ''; ?>">
        <i class="bi bi-journal-medical"></i> Protocol Library
    </a>
    <a href="<?php echo site_url('eterna/evidence'); ?>" class="eterna-nav-link <?php echo $active_nav === 'evidence' ? 'active' : ''; ?>">
        <i class="bi bi-inbox"></i> Evidence Inbox
    </a>

    <div class="mt-auto px-3 pt-3 border-top border-white border-opacity-25 small text-white-50">
        <div>Hệ thống hỗ trợ lâm sàng</div>
        <div>Phiên bản 1.0</div>
    </div>
</aside>

<div class="eterna-main">
    <header class="eterna-topbar d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="post" action="<?php echo site_url('eterna/switch_member'); ?>" class="d-flex align-items-center gap-2">
                <input type="hidden" name="redirect_to" value="<?php echo htmlspecialchars(uri_string() ? uri_string() : 'eterna'); ?>">
                <span class="small text-muted text-nowrap"><i class="bi bi-folder2-open"></i> Hồ sơ đang xem:</span>
                <select name="member_code" class="form-select form-select-sm fw-semibold" style="width: auto; min-width: 240px;" onchange="this.form.submit()">
                    <?php foreach ($members as $m): ?>
                        <option value="<?php echo htmlspecialchars($m['ccode']); ?>" <?php echo ($member && $m['ccode'] === $member['ccode']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($m['cname']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
            <a href="<?php echo site_url('eterna/members'); ?>" class="btn btn-outline-success btn-sm">
                <i class="bi bi-person-plus"></i> Quản lý / Thêm mới
            </a>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="small">
                <i class="bi bi-person-circle text-success"></i>
                <span class="fw-semibold"><?php echo htmlspecialchars($actor['cname']); ?></span>
                <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle ms-1">
                    <?php echo strtoupper(htmlspecialchars($actor['crole'])); ?>
                </span>
            </div>
            <a href="<?php echo site_url('auth/logout'); ?>" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i> Đăng xuất
            </a>
        </div>
    </header>

    <main class="p-4">
        <?php if (!empty($flash_msg)): ?>
            <div class="alert alert-<?php echo htmlspecialchars($flash_msg['type']); ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($flash_msg['text']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
