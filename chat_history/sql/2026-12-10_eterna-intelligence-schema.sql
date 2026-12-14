-- ============================================================================
-- ETERNA INTELLIGENCE 1.0 - DATABASE SCHEMA & REFERENCE CASE SEED (ET-DEMO-001)
-- Compatible with MySQL / MariaDB (XAMPP) & CodeIgniter 3 (dbprefix: eterna_)
-- Based on: ET-AI-PRD-01 (v1.0) & customized from csdl.sql
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";

/*!40101 SET NAMES utf8mb4 */;

-- ----------------------------------------------------------------------------
-- 1. REUSED & CUSTOMIZED CORE TABLES (from csdl.sql -> prefix eterna_)
-- ----------------------------------------------------------------------------

DROP TABLE IF EXISTS `eterna_tuser_type`;
CREATE TABLE `eterna_tuser_type` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `ccode` varchar(30) NOT NULL COMMENT 'doctor, coordinator, nurse, admin',
  `cuser_type` varchar(100) NOT NULL,
  `ccan_approve_clinical` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1: Chi bac si duoc duyet lam sang',
  `cnote` varchar(500) DEFAULT NULL,
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  UNIQUE KEY `uk_user_type_code` (`ccode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `eterna_tuser_type` (`nid`, `ccode`, `cuser_type`, `ccan_approve_clinical`, `cnote`) VALUES
(1, 'doctor', 'Bác sĩ chuyên môn', 1, 'Duyệt đánh giá, chỉ định kiểm tra, khóa kế hoạch can thiệp'),
(2, 'coordinator', 'Điều phối viên', 0, 'Quản lý lịch hẹn, liên hệ thành viên, theo dõi worklist'),
(3, 'nurse', 'Điều dưỡng / Kỹ thuật viên', 0, 'Nhập/xác minh dữ liệu, thực hiện thủ thuật trong phạm vi quyền'),
(4, 'admin', 'Quản trị hệ thống', 0, 'Cấu hình và phân quyền, không mặc định quyền duyệt lâm sàng');

DROP TABLE IF EXISTS `eterna_tuser`;
CREATE TABLE `eterna_tuser` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `ccode` varchar(30) DEFAULT NULL,
  `cuserid` varchar(50) NOT NULL,
  `cpassword` varchar(255) NOT NULL,
  `cemail` varchar(150) DEFAULT NULL,
  `cname` varchar(255) NOT NULL,
  `crole` varchar(30) NOT NULL DEFAULT 'doctor' COMMENT 'doctor, coordinator, nurse, admin',
  `cisadmin` tinyint(1) NOT NULL DEFAULT 0,
  `cstatus` tinyint(1) NOT NULL DEFAULT 1,
  `dlast_login` datetime DEFAULT NULL,
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  UNIQUE KEY `uk_userid` (`cuserid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mật khẩu mẫu POC cho cả 4 tài khoản là: password (bcrypt hash)
INSERT INTO `eterna_tuser` (`nid`, `ccode`, `cuserid`, `cpassword`, `cemail`, `cname`, `crole`, `cisadmin`, `cstatus`) VALUES
(1, 'BS-001', 'bs.minh', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'bs.minh@eterna.qcare.vn', 'BS.CKII Nguyễn Hoàng Minh', 'doctor', 0, 1),
(2, 'DP-001', 'dp.lan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dp.lan@eterna.qcare.vn', 'Trần Ngọc Lan (Điều phối)', 'coordinator', 0, 1),
(3, 'DD-001', 'dd.hung', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dd.hung@eterna.qcare.vn', 'Lê Quốc Hùng (Điều dưỡng/KTV)', 'nurse', 0, 1),
(4, 'AD-001', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'it@eterna.qcare.vn', 'Quản trị ETERNA IT', 'admin', 1, 1);

DROP TABLE IF EXISTS `eterna_tconfig`;
CREATE TABLE `eterna_tconfig` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `ccode` varchar(80) NOT NULL,
  `cname` varchar(150) DEFAULT NULL,
  `cvalue` text DEFAULT NULL,
  `cnote` varchar(255) DEFAULT NULL,
  `nstatus` tinyint(1) NOT NULL DEFAULT 1,
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  UNIQUE KEY `uk_config_code` (`ccode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `eterna_tconfig` (`ccode`, `cname`, `cvalue`, `cnote`) VALUES
('ai_gateway_mode', 'Chế độ AI Gateway', 'mock_adapter', 'mock_adapter | medgemma_http | disabled'),
('ai_gateway_endpoint', 'Endpoint MedGemma Adapter', 'http://127.0.0.1:8000/api/v1', 'URL FastAPI AI Gateway khi có GPU server'),
('ai_model_version', 'Phiên bản Model', 'medgemma-2-e4b-mock-v1.0', 'Ghi nhận vào AuditEvent'),
('ruleset_version', 'Phiên bản Clinical Rules Engine', 'eterna-rules-v1.0-20261210', 'Bộ quy tắc xác định do chuyên môn phê duyệt');

-- ----------------------------------------------------------------------------
-- 2. MEMBER & HL7 FHIR R4 COMPATIBLE CLINICAL TABLES
-- ----------------------------------------------------------------------------

DROP TABLE IF EXISTS `eterna_tmember`;
CREATE TABLE `eterna_tmember` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `ccode` varchar(50) NOT NULL COMMENT 'Mã định danh duy nhất (VD: ET-DEMO-001)',
  `cname` varchar(255) NOT NULL COMMENT 'Tên hiển thị hoặc mã khử định danh',
  `nbirth_year` int(11) DEFAULT NULL,
  `cgender` varchar(20) DEFAULT NULL,
  `ctenant` varchar(80) NOT NULL DEFAULT 'ETERNA_PMH' COMMENT 'Tách tenant/cơ sở',
  `cgroup` varchar(100) DEFAULT 'Longevity Member',
  `nprimary_doctor_id` int(11) DEFAULT 1,
  `callergies` text DEFAULT NULL,
  `cchronic_conditions` text DEFAULT NULL,
  `cgoal_summary` varchar(500) DEFAULT NULL,
  `nrisk_tier` varchar(20) DEFAULT 'yellow' COMMENT 'red, yellow, green, gray',
  `nis_demo` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1: Ca giả lập / khử định danh',
  `nstatus` tinyint(1) NOT NULL DEFAULT 1,
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  `ddate02` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  UNIQUE KEY `uk_member_code` (`ccode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `eterna_tmember` (`nid`, `ccode`, `cname`, `nbirth_year`, `cgender`, `ctenant`, `cgroup`, `nprimary_doctor_id`, `callergies`, `cchronic_conditions`, `cgoal_summary`, `nrisk_tier`, `nis_demo`) VALUES
(1, 'ET-DEMO-001', 'Thành viên Demo #001 (Khử định danh)', 1978, 'Nam', 'ETERNA_PMH', 'Longevity Executive', 1, 'Chưa ghi nhận dị ứng thuốc', 'Rối loạn chuyển hóa glucose, theo dõi tim mạch - thận', 'Kiểm soát HbA1c < 7.0%, bảo tồn khối cơ, an toàn thủ thuật TPE', 'red', 1);

DROP TABLE IF EXISTS `eterna_source_documents`;
CREATE TABLE `eterna_source_documents` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `csource_id` varchar(64) NOT NULL COMMENT 'VD: LAB-DEMO-01, IMG-DEMO-01',
  `cmember_code` varchar(50) NOT NULL,
  `cdoc_type` varchar(40) NOT NULL COMMENT 'lab, prescription, imaging, bia, treatment_log, epigenetic',
  `ctitle` varchar(255) NOT NULL,
  `cfile_name` varchar(255) DEFAULT NULL,
  `cfile_mime` varchar(100) DEFAULT 'application/pdf',
  `cfile_hash` varchar(64) DEFAULT NULL COMMENT 'Hash chống trùng & bất biến',
  `cdrive_file_id` varchar(120) DEFAULT NULL,
  `cparse_status` varchar(30) NOT NULL DEFAULT 'parsed' COMMENT 'parsed, pending_review, unreadable',
  `creview_note` text DEFAULT NULL,
  `dobserved_at` date DEFAULT NULL,
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  UNIQUE KEY `uk_source_id` (`csource_id`),
  KEY `idx_doc_member` (`cmember_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `eterna_source_documents` (`nid`, `csource_id`, `cmember_code`, `cdoc_type`, `ctitle`, `cfile_name`, `cfile_mime`, `cfile_hash`, `cparse_status`, `creview_note`, `dobserved_at`) VALUES
(1, 'LAB-DEMO-01', 'ET-DEMO-001', 'lab', 'Xét nghiệm tổng quát T0 (Baseline)', 'ET-DEMO-001_Lab_T0.pdf', 'application/pdf', 'sha256_demo_t0_001', 'parsed', 'Đã đối chiếu file gốc', '2026-09-05'),
(2, 'LAB-DEMO-02', 'ET-DEMO-001', 'lab', 'Xét nghiệm theo dõi T+3 tháng', 'ET-DEMO-001_Lab_T3M.pdf', 'application/pdf', 'sha256_demo_t3_002', 'pending_review', 'HbA1c 8.1% cần bác sĩ rà soát xu hướng', '2026-12-05'),
(3, 'RX-DEMO-01', 'ET-DEMO-001', 'prescription', 'Toa thuốc lịch sử (Semaglutide uống)', 'ET-DEMO-001_Rx_History.pdf', 'application/pdf', 'sha256_demo_rx_003', 'pending_review', 'Ghi chú uống sau ăn - mâu thuẫn hướng dẫn sản phẩm, cần xác nhận thuốc hiện dùng', '2026-08-20'),
(4, 'EPI-DEMO-01', 'ET-DEMO-001', 'epigenetic', 'Báo cáo biểu sinh TruAge / TruHealth (Cũ)', 'ET-DEMO-001_TruHealth_Old.pdf', 'application/pdf', 'sha256_demo_epi_004', 'parsed', 'Chứa chỉ số dự báo (prediction), không đồng nhất xét nghiệm trực tiếp', '2026-06-15'),
(5, 'TPE-DEMO-01', 'ET-DEMO-001', 'treatment_log', 'Checklist chuẩn bị TPE (Thiếu biên bản thực hiện)', 'ET-DEMO-001_TPE_Checklist.pdf', 'application/pdf', 'sha256_demo_tpe_005', 'pending_review', 'Có checklist nhưng thiếu biên bản hoàn thành thủ thuật', '2026-11-28'),
(6, 'IMG-DEMO-01', 'ET-DEMO-001', 'imaging', 'Scan MRI/CT/DEXA (Ảnh scan mờ)', 'ET-DEMO-001_DEXA_Scan.jpg', 'image/jpeg', 'sha256_demo_img_006', 'unreadable', 'File scan mờ không đọc được tự động; yêu cầu nhân viên nhập kết luận xác minh của bác sĩ', '2026-11-30');

DROP TABLE IF EXISTS `eterna_observations`;
CREATE TABLE `eterna_observations` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `cmember_code` varchar(50) NOT NULL,
  `nsource_doc_id` int(11) DEFAULT NULL,
  `csource_id` varchar(64) DEFAULT NULL,
  `nsource_page` int(11) DEFAULT 1,
  `ccode` varchar(50) NOT NULL COMMENT 'HBA1C, GLUCOSE, INSULIN, HOMA_IR, LDL_C, EGFR, UACR, VIT_D_25OH...',
  `cname` varchar(150) NOT NULL,
  `cpathway_code` varchar(50) NOT NULL DEFAULT 'metabolic_cv',
  `fvalue` decimal(12,4) DEFAULT NULL,
  `cvalue_text` varchar(100) DEFAULT NULL,
  `cunit` varchar(40) DEFAULT NULL,
  `fvalue_norm` decimal(12,4) DEFAULT NULL,
  `cunit_norm` varchar(40) DEFAULT NULL,
  `cref_low` decimal(12,4) DEFAULT NULL,
  `cref_high` decimal(12,4) DEFAULT NULL,
  `cmethod` varchar(100) DEFAULT NULL,
  `cmeasurement_type` varchar(30) NOT NULL DEFAULT 'direct' COMMENT 'direct, prediction, derived',
  `cverification_status` varchar(30) NOT NULL DEFAULT 'verified' COMMENT 'verified, pending_review, unreadable',
  `cflag` varchar(20) NOT NULL DEFAULT 'normal' COMMENT 'normal, high, low, critical',
  `ctimepoint_label` varchar(40) DEFAULT NULL COMMENT 'T0, T+3 tháng',
  `dobserved_at` date NOT NULL,
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  KEY `idx_obs_member_code` (`cmember_code`,`ccode`,`dobserved_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Reference Case ET-DEMO-001 (Page 14 PDF)
INSERT INTO `eterna_observations` (`cmember_code`, `nsource_doc_id`, `csource_id`, `nsource_page`, `ccode`, `cname`, `cpathway_code`, `fvalue`, `cunit`, `fvalue_norm`, `cunit_norm`, `cref_low`, `cref_high`, `cmethod`, `cmeasurement_type`, `cverification_status`, `cflag`, `ctimepoint_label`, `dobserved_at`) VALUES
-- T0 (2026-09-05)
('ET-DEMO-001', 1, 'LAB-DEMO-01', 1, 'HBA1C', 'HbA1c', 'metabolic_cv', 7.6000, '%', 7.6000, '%', 4.0000, 5.6000, 'HPLC', 'direct', 'verified', 'high', 'T0', '2026-09-05'),
('ET-DEMO-001', 1, 'LAB-DEMO-01', 1, 'GLUCOSE', 'Glucose đói', 'metabolic_cv', 8.0000, 'mmol/L', 8.0000, 'mmol/L', 3.9000, 5.5000, 'Hexokinase', 'direct', 'verified', 'high', 'T0', '2026-09-05'),
('ET-DEMO-001', 1, 'LAB-DEMO-01', 1, 'INSULIN', 'Insulin đói', 'metabolic_cv', 3.8000, 'µU/mL', 3.8000, 'µU/mL', 2.6000, 24.9000, 'ECLIA', 'direct', 'verified', 'normal', 'T0', '2026-09-05'),
('ET-DEMO-001', 1, 'LAB-DEMO-01', 1, 'HOMA_IR', 'HOMA-IR', 'metabolic_cv', 1.3500, 'index', 1.3500, 'index', 0.5000, 2.0000, 'Calculated', 'derived', 'verified', 'normal', 'T0', '2026-09-05'),
('ET-DEMO-001', 1, 'LAB-DEMO-01', 2, 'LDL_C', 'LDL-Cholesterol', 'metabolic_cv', 1.2000, 'mmol/L', 1.2000, 'mmol/L', 0.0000, 2.6000, 'Direct Enzymatic', 'direct', 'verified', 'normal', 'T0', '2026-09-05'),
('ET-DEMO-001', 1, 'LAB-DEMO-01', 2, 'EGFR', 'eGFR', 'liver_kidney', 89.0000, 'mL/min/1.73m²', 89.0000, 'mL/min/1.73m²', 60.0000, 120.0000, 'CKD-EPI 2021', 'derived', 'verified', 'normal', 'T0', '2026-09-05'),
('ET-DEMO-001', 1, 'LAB-DEMO-01', 2, 'UACR', 'UACR (Albumin/Creatinine niệu)', 'liver_kidney', 8.0000, 'mg/g', 8.0000, 'mg/g', 0.0000, 30.0000, 'Immunoturbidimetric', 'direct', 'verified', 'normal', 'T0', '2026-09-05'),
('ET-DEMO-001', 1, 'LAB-DEMO-01', 2, 'VIT_D_25OH', '25-OH Vitamin D', 'redox_genomic', 44.0000, 'ng/mL', 44.0000, 'ng/mL', 30.0000, 100.0000, 'CLIA', 'direct', 'verified', 'normal', 'T0', '2026-09-05'),
-- Epigenetic prediction (old)
('ET-DEMO-001', 4, 'EPI-DEMO-01', 4, 'VIT_D_PRED', 'Vitamin D (Dự báo biểu sinh)', 'redox_genomic', 18.0000, 'ng/mL (est)', NULL, NULL, 30.0000, 100.0000, 'Epigenetic Prediction', 'prediction', 'verified', 'low', 'Báo cáo cũ', '2026-06-15'),
-- T+3 tháng (2026-12-05)
('ET-DEMO-001', 2, 'LAB-DEMO-02', 2, 'HBA1C', 'HbA1c', 'metabolic_cv', 8.1000, '%', 8.1000, '%', 4.0000, 5.6000, 'HPLC', 'direct', 'pending_review', 'critical', 'T+3 tháng', '2026-12-05'),
('ET-DEMO-001', 2, 'LAB-DEMO-02', 2, 'GLUCOSE', 'Glucose đói', 'metabolic_cv', 8.0000, 'mmol/L', 8.0000, 'mmol/L', 3.9000, 5.5000, 'Hexokinase', 'direct', 'pending_review', 'high', 'T+3 tháng', '2026-12-05'),
('ET-DEMO-001', 2, 'LAB-DEMO-02', 2, 'INSULIN', 'Insulin đói', 'metabolic_cv', 2.7000, 'µU/mL', 2.7000, 'µU/mL', 2.6000, 24.9000, 'ECLIA', 'direct', 'pending_review', 'normal', 'T+3 tháng', '2026-12-05'),
('ET-DEMO-001', 2, 'LAB-DEMO-02', 2, 'HOMA_IR', 'HOMA-IR', 'metabolic_cv', 0.9600, 'index', 0.9600, 'index', 0.5000, 2.0000, 'Calculated', 'derived', 'pending_review', 'normal', 'T+3 tháng', '2026-12-05'),
('ET-DEMO-001', 2, 'LAB-DEMO-02', 3, 'LDL_C', 'LDL-Cholesterol', 'metabolic_cv', 1.0000, 'mmol/L', 1.0000, 'mmol/L', 0.0000, 2.6000, 'Direct Enzymatic', 'direct', 'pending_review', 'normal', 'T+3 tháng', '2026-12-05'),
('ET-DEMO-001', 2, 'LAB-DEMO-02', 3, 'EGFR', 'eGFR', 'liver_kidney', 93.0000, 'mL/min/1.73m²', 93.0000, 'mL/min/1.73m²', 60.0000, 120.0000, 'CKD-EPI 2021', 'derived', 'pending_review', 'normal', 'T+3 tháng', '2026-12-05'),
('ET-DEMO-001', 2, 'LAB-DEMO-02', 3, 'UACR', 'UACR (Albumin/Creatinine niệu)', 'liver_kidney', 4.0000, 'mg/g', 4.0000, 'mg/g', 0.0000, 30.0000, 'Immunoturbidimetric', 'direct', 'pending_review', 'normal', 'T+3 tháng', '2026-12-05'),
('ET-DEMO-001', 2, 'LAB-DEMO-02', 3, 'VIT_D_25OH', '25-OH Vitamin D', 'redox_genomic', 45.0000, 'ng/mL', 45.0000, 'ng/mL', 30.0000, 100.0000, 'CLIA', 'direct', 'pending_review', 'normal', 'T+3 tháng', '2026-12-05');

DROP TABLE IF EXISTS `eterna_medications`;
CREATE TABLE `eterna_medications` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `cmember_code` varchar(50) NOT NULL,
  `nsource_doc_id` int(11) DEFAULT NULL,
  `cmedication_name` varchar(200) NOT NULL,
  `cdose` varchar(100) DEFAULT NULL,
  `croute` varchar(60) DEFAULT NULL,
  `cfrequency` varchar(100) DEFAULT NULL,
  `cinstruction_note` varchar(255) DEFAULT NULL,
  `cstatus` varchar(30) NOT NULL DEFAULT 'unverified' COMMENT 'active, historical, unverified',
  `cwarning_flag` varchar(255) DEFAULT NULL,
  `dprescribed_at` date DEFAULT NULL,
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  KEY `idx_med_member` (`cmember_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `eterna_medications` (`cmember_code`, `nsource_doc_id`, `cmedication_name`, `cdose`, `croute`, `cfrequency`, `cinstruction_note`, `cstatus`, `cwarning_flag`, `dprescribed_at`) VALUES
('ET-DEMO-001', 3, 'Semaglutide (viên uống)', '7 mg', 'Uống', '1 lần/ngày', 'Toa lịch sử ghi: uống sau ăn', 'historical', 'Cảnh báo: Toa lịch sử ghi uống sau ăn (hướng dẫn chuẩn là uống lúc đói). Yêu cầu xác nhận thuốc hiện dùng; không tự sửa toa.', '2026-08-20');

-- ----------------------------------------------------------------------------
-- 3. CLINICAL PATHWAYS ASSESSMENT & DIAGNOSTIC PLANNER (ET-03, ET-04)
-- ----------------------------------------------------------------------------

DROP TABLE IF EXISTS `eterna_clinical_assessments`;
CREATE TABLE `eterna_clinical_assessments` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `cmember_code` varchar(50) NOT NULL,
  `cpathway_code` varchar(50) NOT NULL,
  `cpathway_name` varchar(120) NOT NULL,
  `nsort_order` int(11) NOT NULL DEFAULT 0,
  `cpriority_color` varchar(20) NOT NULL DEFAULT 'gray' COMMENT 'red, yellow, green, gray, na',
  `cproblem_summary` text DEFAULT NULL,
  `creason` text DEFAULT NULL,
  `cmissing_data` text DEFAULT NULL,
  `cevidence_sources` varchar(255) DEFAULT NULL,
  `crecommended_actions` text DEFAULT NULL,
  `dassessed_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  KEY `idx_assess_member` (`cmember_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `eterna_diagnostic_plans`;
CREATE TABLE `eterna_diagnostic_plans` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `cmember_code` varchar(50) NOT NULL,
  `cpathway_code` varchar(50) NOT NULL,
  `ctest_code` varchar(60) NOT NULL,
  `ctest_name` varchar(200) NOT NULL,
  `creason` text NOT NULL,
  `cpriority` varchar(20) NOT NULL DEFAULT 'medium' COMMENT 'high, medium, low',
  `cprev_result` varchar(150) DEFAULT NULL,
  `dprev_date` date DEFAULT NULL,
  `cplanned_timing` varchar(100) DEFAULT 'Trong 7 ngày',
  `csource_rule` varchar(150) DEFAULT NULL,
  `capproval_status` varchar(30) NOT NULL DEFAULT 'pending' COMMENT 'pending, approved, rejected',
  `napproved_by` int(11) DEFAULT NULL,
  `dapproved_at` datetime DEFAULT NULL,
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  KEY `idx_diag_member` (`cmember_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `eterna_diagnostic_plans` (`cmember_code`, `cpathway_code`, `ctest_code`, `ctest_name`, `creason`, `cpriority`, `cprev_result`, `dprev_date`, `cplanned_timing`, `csource_rule`, `capproval_status`) VALUES
('ET-DEMO-001', 'metabolic_cv', 'CGM_14D', 'Theo dõi Glucose liên tục (CGM 14 ngày) & Glucose sau ăn', 'HbA1c tăng từ 7.6% lên 8.1% dù HOMA-IR giảm (1.35 -> 0.96); cần đánh giá biến động đường huyết sau ăn và bài tiết insulin.', 'high', 'Glucose đói 8.0 mmol/L', '2026-12-05', 'Ngay tuần này', 'Rule MET-01 / ET-04', 'pending'),
('ET-DEMO-001', 'metabolic_cv', 'C_PEPTIDE_OGTT', 'Đánh giá bài tiết Insulin / C-peptide', 'Phân biệt giảm HOMA-IR do cải thiện nhạy insulin hay do suy giảm dự trữ tiết insulin khi HbA1c tăng.', 'high', 'Insulin đói 2.7 µU/mL', '2026-12-05', 'Trong 7 ngày', 'Rule MET-02 / ET-04', 'pending'),
('ET-DEMO-001', 'joint_bone', 'DEXA_VERIFY', 'Xác minh kết luận DEXA/MRI từ file IMG-DEMO-01', 'File IMG-DEMO-01 đang gắn cờ unreadable; yêu cầu nhập kết luận đã xác minh trước khi chỉ định lặp lại.', 'medium', 'Unreadable (IMG-DEMO-01)', '2026-11-30', 'Trước khi lập lịch vận động', 'Rule IMG-UNREADABLE', 'pending'),
('ET-DEMO-001', 'muscle_sarcopenia', 'BIA_HANDGRIP', 'Đo BIA & Sức bóp tay (Handgrip)', 'Chưa có dữ liệu nền khối cơ và chức năng vận động cho pathway Muscle & Sarcopenia.', 'medium', 'Chưa có dữ liệu', NULL, 'Lần khám kế tiếp', 'Rule MUS-MISSING', 'pending');

-- ----------------------------------------------------------------------------
-- 4. INTERVENTION PROTOCOL LIBRARY & CARE PLANS (ET-05, ET-07)
-- ----------------------------------------------------------------------------

DROP TABLE IF EXISTS `eterna_intervention_protocols`;
CREATE TABLE `eterna_intervention_protocols` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `cprotocol_code` varchar(60) NOT NULL,
  `cversion` varchar(30) NOT NULL,
  `deffective_date` date NOT NULL,
  `cowner` varchar(120) NOT NULL,
  `ctitle` varchar(255) NOT NULL,
  `cpathway_code` varchar(50) NOT NULL,
  `ccategory` varchar(80) NOT NULL COMMENT 'Thuốc/Gerotherapeutics, Peptide, MSC/Exosomes, TPE, FMT, PBMT/ILIB, IHHT/HBOT, IV/NAD+, PRP/EMS',
  `ctier` varchar(20) NOT NULL DEFAULT 'core' COMMENT 'core, enhanced, advanced, research',
  `cindication` text DEFAULT NULL,
  `cpopulation` varchar(255) DEFAULT NULL,
  `celigibility` text DEFAULT NULL,
  `cevidence_level` varchar(100) NOT NULL COMMENT 'Trục 1: Chất lượng bằng chứng',
  `cregulatory_status` varchar(100) NOT NULL COMMENT 'Trục 2: Pháp lý theo mục đích sử dụng',
  `cinternal_approval` varchar(30) NOT NULL DEFAULT 'approved' COMMENT 'Trục 3: approved, research_only, draft, deprecated',
  `nis_schedulable` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0: Chặn lập y lệnh/lịch (VD: liều nghiên cứu)',
  `cparameters_json` text NOT NULL,
  `ccontraindications` text DEFAULT NULL,
  `cprerequisites` text DEFAULT NULL,
  `cmonitoring` text DEFAULT NULL,
  `cstop_rules` text DEFAULT NULL,
  `coutcomes` text DEFAULT NULL,
  `csource_ref` varchar(150) NOT NULL,
  `csource_context` text DEFAULT NULL,
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  UNIQUE KEY `uk_protocol_ver` (`cprotocol_code`,`cversion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `eterna_intervention_protocols` (`nid`, `cprotocol_code`, `cversion`, `deffective_date`, `cowner`, `ctitle`, `cpathway_code`, `ccategory`, `ctier`, `cindication`, `cpopulation`, `celigibility`, `cevidence_level`, `cregulatory_status`, `cinternal_approval`, `nis_schedulable`, `cparameters_json`, `ccontraindications`, `cprerequisites`, `cmonitoring`, `cstop_rules`, `coutcomes`, `csource_ref`, `csource_context`) VALUES
(1, 'PROT-MET-GLP1', 'v2.1', '2026-11-01', 'Hội đồng Chuyển hóa ETERNA', 'Tối ưu kiểm soát đường huyết & Rà soát phác đồ GLP-1', 'metabolic_cv', 'Thuốc / Gerotherapeutics / Supplement', 'core', 'HbA1c >= 7.0% hoặc dao động đường huyết sau ăn cao', 'Thành viên trưởng thành ĐTĐ2 / tiền ĐTĐ', 'Đã xác nhận thuốc hiện dùng và chức năng thận eGFR', 'Level A (ADA Standards 2026)', 'Được phép lưu hành (Kê đơn bác sĩ)', 'approved', 1, '{"hoat_chat":"Semaglutide / Metformin XR (theo chỉ định BS)","lieu_tham_chieu":"Xác nhận liều thực tế với BS; nếu uống Semaglutide phải uống lúc đói với <=120ml nước, chờ >=30 phút trước ăn","chu_ky":"Hằng ngày / Đánh giá lại sau 90 ngày"}', 'Tiền sử ung thư giáp thể tủy (MTC), MEN2, viêm tụy cấp', 'Xác nhận toa thuốc hiện dùng; kiểm tra eGFR, HbA1c, C-peptide', 'CGM 14 ngày, HbA1c mỗi 3 tháng, triệu chứng tiêu hóa', 'Ngừng ngay nếu đau bụng dữ dội nghi viêm tụy hoặc hạ đường huyết < 3.0 mmol/L', 'Giảm HbA1c >= 0.5%, TIR > 70%', 'SOP-ET-MET-01 / ADA 2026', 'Trang 42-48: Hướng dẫn dùng Semaglutide đường uống lúc đói và theo dõi đáp ứng'),
(2, 'PROT-TPE-01', 'v1.4', '2026-10-15', 'Ban An toàn Thủ thuật ETERNA', 'Thay huyết tương trị liệu (TPE) - Quy trình chuẩn & An toàn', 'immune_inflammaging', 'TPE / Plasma Therapies', 'advanced', 'Viêm mạn tính, tối ưu dấu ấn sinh học theo chỉ định chuyên khoa', 'Thành viên đủ điều kiện sàng lọc tim mạch - đông máu', 'Đủ checklist trước thủ thuật + biên bản xác nhận', 'Level B (ASFA / Clinical Consensus)', 'Thủ thuật chuyên khoa tại cơ sở cấp phép', 'approved', 1, '{"the_tich_trao_doi":"1.0 - 1.2 plasma volume","dich_thay_the":"Albumin 5%","so_buoi":"3 buổi cách nhau 14 ngày","theo_doi":"Sinh hiệu mỗi 15 phút, Canxi ion hóa"}', 'Rối loạn đông máu nặng, nhiễm trùng huyết tiến triển, dị ứng Albumin', 'Bắt buộc hoàn thành Checklist TPE trước thủ thuật và xác nhận biên bản buổi trước', 'Huyết áp, mạch, SpO2, điện giải, tổng trạng sau thủ thuật 24h', 'Dừng thủ thuật nếu tụt HA > 20% hoặc phản ứng phản vệ', 'Cải thiện hs-CRP, lipid, không biến cố bất lợi', 'SOP-ET-TPE-04', 'Quy trình kiểm soát an toàn TPE & điều kiện tiên quyết bắt buộc'),
(3, 'PROT-PEP-RES-01', 'v0.9-res', '2026-12-01', 'Phòng Nghiên cứu Longevity', 'Peptide BPC-157 / Epitalon (Tham khảo nghiên cứu)', 'redox_genomic', 'Peptide', 'research', 'Chỉ phục vụ tra cứu tài liệu nghiên cứu phục hồi mô / biểu sinh', 'Nghiên cứu tiền lâm sàng / thử nghiệm nhỏ', 'KHÔNG ĐƯỢC PHÉP LẬP Y LỆNH TRỰC TIẾP', 'Level C / Pre-clinical (Chưa đủ RCT chuẩn)', 'Chưa được phê duyệt điều trị thường quy', 'research_only', 0, '{"lieu_nghien_cuu":"Chưa có liều chuẩn hóa lâm sàng (Research Reference Only)","trang_thai":"Chặn lập y lệnh / không tạo lịch điều trị"}', 'Mọi trường hợp điều trị thường quy ngoài đề cương nghiên cứu', 'Phê duyệt Hội đồng Đạo đức nếu triển khai thử nghiệm', 'Không áp dụng lập lịch', 'Chặn tự động bởi Safety Engine', 'Chỉ hiển thị nguồn nghiên cứu', 'PMID:38102941 (Research)', 'Dữ liệu thử nghiệm; không tự biến thành y lệnh theo ET-AI-PRD-01 trang 10 & 14'),
(4, 'PROT-MUS-CORE-01', 'v1.2', '2026-11-10', 'Nhóm Vận động & Dinh dưỡng', 'Bảo tồn khối cơ & Kháng lực cá thể hóa (Zone 2 + Resistance)', 'muscle_sarcopenia', 'Phục hồi chức năng / Vận động / Dinh dưỡng', 'core', 'Phòng ngừa thiểu cơ, hỗ trợ nhạy insulin ngoại biên', 'Mọi thành viên Longevity', 'Đã xác nhận tình trạng xương khớp (loại trừ chấn thương cấp)', 'Level A (EWGSOP2 / ACSM)', 'Can thiệp lối sống chuẩn', 'approved', 1, '{"tan_suat":"3 buổi kháng lực + 150 phút Zone 2/tuần","muc_tieu_protein":"1.4 - 1.6 g/kg/ngày (theo eGFR)","thoi_luong":"90 ngày"}', 'Đau ngực chưa khảo sát, chấn thương khớp cấp chưa có kết luận MRI/DEXA', 'Đo BIA + Handgrip baseline; xác minh kết luận DEXA nếu có', 'Cân nặng, khối cơ xương (SMM), sức bóp tay mỗi 30 ngày', 'Tạm dừng bài tập tải nặng nếu đau khớp > 4/10 hoặc chóng mặt', 'Tăng SMM >= 0.5 kg, cải thiện độ nhạy insulin', 'SOP-ET-MUS-02', 'Phác đồ vận động đa phương thức cho người rối loạn chuyển hóa');

DROP TABLE IF EXISTS `eterna_care_plans`;
CREATE TABLE `eterna_care_plans` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `cmember_code` varchar(50) NOT NULL,
  `nversion` int(11) NOT NULL DEFAULT 1,
  `ctitle` varchar(255) NOT NULL,
  `nhorizon_days` int(11) NOT NULL DEFAULT 90 COMMENT '30, 60, 90, 180, 365',
  `cstatus` varchar(30) NOT NULL DEFAULT 'draft' COMMENT 'draft, approved, scheduled, in_progress, completed, reviewed, paused, cancelled',
  `nis_locked` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1: Khóa phiên bản sau khi bác sĩ duyệt',
  `napproved_by` int(11) DEFAULT NULL,
  `dapproved_at` datetime DEFAULT NULL,
  `csummary_doctor` text DEFAULT NULL,
  `csummary_member` text DEFAULT NULL,
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  KEY `idx_cp_member` (`cmember_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `eterna_care_plans` (`nid`, `cmember_code`, `nversion`, `ctitle`, `nhorizon_days`, `cstatus`, `nis_locked`, `csummary_doctor`, `csummary_member`) VALUES
(1, 'ET-DEMO-001', 1, 'Kế hoạch can thiệp đa phương thức 90 ngày', 90, 'draft', 0, 'Ưu tiên kiểm soát đường huyết (HbA1c 8.1%), xác minh toa Semaglutide lịch sử, hoàn tất xác minh DEXA và biên bản TPE trước khi lên lịch tiếp theo.', 'Mục tiêu 90 ngày tới là ổn định đường huyết, rà soát lại thuốc đang dùng cùng bác sĩ và duy trì tập luyện bảo tồn cơ bắp an toàn.');

DROP TABLE IF EXISTS `eterna_care_plan_items`;
CREATE TABLE `eterna_care_plan_items` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `ncare_plan_id` int(11) NOT NULL,
  `cmember_code` varchar(50) NOT NULL,
  `cproblem_ref` varchar(150) NOT NULL,
  `cgoal` varchar(255) NOT NULL,
  `nprotocol_id` int(11) NOT NULL,
  `cprotocol_version` varchar(30) NOT NULL,
  `cparameters_json` text NOT NULL,
  `cschedule_rule` varchar(200) DEFAULT NULL,
  `csafety_flags_json` text DEFAULT NULL,
  `cstop_rules` text DEFAULT NULL,
  `cassignee_role` varchar(30) NOT NULL DEFAULT 'coordinator',
  `dreassess_at` date DEFAULT NULL,
  `cstatus` varchar(30) NOT NULL DEFAULT 'draft',
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  KEY `idx_cpi_plan` (`ncare_plan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `eterna_care_plan_items` (`ncare_plan_id`, `cmember_code`, `cproblem_ref`, `cgoal`, `nprotocol_id`, `cprotocol_version`, `cparameters_json`, `cschedule_rule`, `csafety_flags_json`, `cstop_rules`, `cassignee_role`, `dreassess_at`, `cstatus`) VALUES
(1, 'ET-DEMO-001', 'HbA1c tăng 7.6% -> 8.1%; Toa Semaglutide chưa xác minh', 'Đưa HbA1c < 7.0% & xác minh thuốc hiện dùng', 1, 'v2.1', '{"action":"Rà soát toa Semaglutide & gắn CGM 14 ngày"}', 'Hằng ngày + Tái khám ngày 30/90', '{"interaction":"unknown_supplement_check","prerequisite":"Xác nhận thuốc hiện dùng trước khi chỉnh liều"}', 'Ngừng nếu hạ đường huyết < 3.0 mmol/L hoặc đau bụng cấp', 'doctor', '2027-03-05', 'draft'),
(1, 'ET-DEMO-001', 'Thiếu biên bản hoàn thành TPE buổi trước', 'Đảm bảo an toàn thủ thuật trước khi tiếp tục TPE', 2, 'v1.4', '{"action":"Tạm hoãn lịch TPE mới cho đến khi có biên bản xác minh"}', 'Chờ xác minh (Blocked)', '{"prerequisite_missing":"Thiếu biên bản hoàn thành checklist TPE-DEMO-01"}', 'Chặn chuyển sang thực hiện nếu thiếu biên bản', 'nurse', '2026-12-20', 'paused'),
(1, 'ET-DEMO-001', 'Chưa có baseline khối cơ & cần xác minh DEXA', 'Tăng sức cơ và hỗ trợ chuyển hóa glucose', 4, 'v1.2', '{"tan_suat":"3 buổi/tuần Zone 2 + Kháng lực nhẹ"}', '3 buổi/tuần trong 90 ngày', '{"prerequisite":"Chờ xác minh kết luận IMG-DEMO-01 trước khi tăng tải"}', 'Tạm dừng nếu đau khớp > 4/10', 'coordinator', '2027-01-10', 'draft');

DROP TABLE IF EXISTS `eterna_intervention_events`;
CREATE TABLE `eterna_intervention_events` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `ncare_plan_item_id` int(11) NOT NULL,
  `cmember_code` varchar(50) NOT NULL,
  `ctitle` varchar(200) NOT NULL,
  `dactual_at` datetime DEFAULT NULL,
  `cactual_params` text DEFAULT NULL,
  `cperformer` varchar(120) DEFAULT NULL,
  `chas_checklist` tinyint(1) NOT NULL DEFAULT 0,
  `chas_completion_record` tinyint(1) NOT NULL DEFAULT 0,
  `cverification_status` varchar(30) NOT NULL DEFAULT 'pending_review' COMMENT 'verified, pending_review, blocked',
  `cincident_note` text DEFAULT NULL,
  `coutcome_note` text DEFAULT NULL,
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  KEY `idx_ie_member` (`cmember_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `eterna_intervention_events` (`ncare_plan_item_id`, `cmember_code`, `ctitle`, `dactual_at`, `cactual_params`, `cperformer`, `chas_checklist`, `chas_completion_record`, `cverification_status`, `coutcome_note`) VALUES
(2, 'ET-DEMO-001', 'Buổi TPE #1 (TPE-DEMO-01)', '2026-11-28 09:30:00', 'Có checklist chuẩn bị, chưa có biên bản hoàn thành', 'ĐD. Lê Quốc Hùng', 1, 0, 'pending_review', 'Chưa ghi nhận đã thực hiện vì thiếu biên bản hoàn thành');

-- ----------------------------------------------------------------------------
-- 5. CLINICAL WORKLIST, LIVING EVIDENCE & AUDIT LOG (ET-08, ET-09, ET-11)
-- ----------------------------------------------------------------------------

DROP TABLE IF EXISTS `eterna_clinical_tasks`;
CREATE TABLE `eterna_clinical_tasks` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `cmember_code` varchar(50) NOT NULL,
  `ctitle` varchar(255) NOT NULL,
  `creason` text NOT NULL,
  `cpriority` varchar(20) NOT NULL DEFAULT 'high' COMMENT 'critical, high, medium, low',
  `crole_target` varchar(30) NOT NULL DEFAULT 'doctor' COMMENT 'doctor, coordinator, nurse',
  `ddue_at` datetime DEFAULT NULL,
  `cstatus` varchar(30) NOT NULL DEFAULT 'open' COMMENT 'open, acknowledged, in_progress, resolved, escalated',
  `clinked_event` varchar(120) DEFAULT NULL,
  `cunique_key` varchar(120) DEFAULT NULL COMMENT 'Chống tạo trùng task',
  `nacknowledged_by` int(11) DEFAULT NULL,
  `dacknowledged_at` datetime DEFAULT NULL,
  `cresolution_note` text DEFAULT NULL,
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  UNIQUE KEY `uk_task_unique` (`cunique_key`),
  KEY `idx_task_member` (`cmember_code`,`cstatus`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `eterna_clinical_tasks` (`cmember_code`, `ctitle`, `creason`, `cpriority`, `crole_target`, `ddue_at`, `cstatus`, `clinked_event`, `cunique_key`) VALUES
('ET-DEMO-001', 'Kiểm tra HbA1c tăng (7.6% -> 8.1%) & HOMA-IR giảm', 'Xét nghiệm T+3 tháng (LAB-DEMO-02) có HbA1c tăng nhưng HOMA-IR giảm; cần bác sĩ đánh giá bài tiết insulin và phê duyệt Diagnostic Plan.', 'critical', 'doctor', '2026-12-11 17:00:00', 'open', 'LAB-DEMO-02', 'ET-DEMO-001_HBA1C_TREND_T3M'),
('ET-DEMO-001', 'Xác nhận toa Semaglutide lịch sử (uống sau ăn)', 'Toa RX-DEMO-01 ghi uống sau ăn (không phù hợp hướng dẫn chuẩn); cần liên hệ thành viên xác nhận thuốc hiện dùng.', 'high', 'coordinator', '2026-12-11 12:00:00', 'open', 'RX-DEMO-01', 'ET-DEMO-001_MED_SEMAGLUTIDE'),
('ET-DEMO-001', 'Bổ sung biên bản hoàn thành TPE (TPE-DEMO-01)', 'Có checklist TPE nhưng thiếu biên bản thực hiện; hệ thống chặn ghi nhận đã thực hiện và chặn lịch TPE mới.', 'high', 'nurse', '2026-12-11 15:00:00', 'open', 'TPE-DEMO-01', 'ET-DEMO-001_TPE_MISSING_RECORD'),
('ET-DEMO-001', 'Nhập kết luận xác minh cho file scan IMG-DEMO-01', 'File DEXA/MRI scan bị gắn cờ unreadable; không tự chẩn đoán từ ảnh mờ.', 'medium', 'nurse', '2026-12-12 17:00:00', 'open', 'IMG-DEMO-01', 'ET-DEMO-001_IMG_UNREADABLE');

DROP TABLE IF EXISTS `eterna_evidence_records`;
CREATE TABLE `eterna_evidence_records` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `csource_type` varchar(40) NOT NULL COMMENT 'PubMed, Europe PMC, Safety Alert, Guideline',
  `cexternal_id` varchar(80) NOT NULL COMMENT 'PMID / DOI',
  `ctitle` varchar(500) NOT NULL,
  `cpathway_code` varchar(50) NOT NULL,
  `cintervention_category` varchar(80) DEFAULT NULL,
  `cpico_summary` text NOT NULL,
  `cdiff_note` text DEFAULT NULL,
  `nimpacted_protocol_id` int(11) DEFAULT NULL,
  `creview_status` varchar(30) NOT NULL DEFAULT 'inbox' COMMENT 'inbox, approved, rejected, needs_info',
  `nreviewed_by` int(11) DEFAULT NULL,
  `dreviewed_at` datetime DEFAULT NULL,
  `dpublished_at` date DEFAULT NULL,
  `ddate01` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  UNIQUE KEY `uk_evidence_ext` (`cexternal_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `eterna_evidence_records` (`csource_type`, `cexternal_id`, `ctitle`, `cpathway_code`, `cintervention_category`, `cpico_summary`, `cdiff_note`, `nimpacted_protocol_id`, `creview_status`, `dpublished_at`) VALUES
('Guideline', 'ADA-2026-GLP1-ORAL', 'Cập nhật hướng dẫn dùng Semaglutide đường uống và theo dõi biến động đường huyết sau ăn', 'metabolic_cv', 'Thuốc / Gerotherapeutics / Supplement', 'P: Người trưởng thành ĐTĐ2 | I: Semaglutide uống lúc đói + CGM | C: Theo dõi HbA1c đơn thuần | O: Phát hiện sớm dao động đường huyết sau ăn khi HOMA-IR giảm.', 'Đề xuất bổ sung nhắc nhở kiểm tra thời điểm uống thuốc (lúc đói) vào Protocol PROT-MET-GLP1 v2.1 -> v2.2; ảnh hưởng 1 thành viên (ET-DEMO-001) cần rà soát.', 1, 'inbox', '2026-12-01'),
('Safety Alert', 'FDA-2026-PEP-COMP', 'Cảnh báo an toàn về sử dụng Peptide chưa chuẩn hóa ngoài chỉ định nghiên cứu', 'redox_genomic', 'Peptide', 'Cảnh báo về độ tinh khiết và thiếu dữ liệu liều chuẩn trên người đối với các peptide nghiên cứu.', 'Khớp chính sách hiện tại: giữ PROT-PEP-RES-01 ở trạng thái research_only (nis_schedulable = 0).', 3, 'inbox', '2026-11-25');

DROP TABLE IF EXISTS `eterna_audit_events`;
CREATE TABLE `eterna_audit_events` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `cactor_id` varchar(50) NOT NULL,
  `cactor_role` varchar(30) NOT NULL,
  `caction` varchar(80) NOT NULL,
  `centity_type` varchar(60) NOT NULL,
  `centity_id` varchar(64) NOT NULL,
  `cmodel_version` varchar(80) DEFAULT NULL,
  `cprompt_version` varchar(80) DEFAULT NULL,
  `cprotocol_version` varchar(60) DEFAULT NULL,
  `cbefore_json` text DEFAULT NULL,
  `cafter_json` text DEFAULT NULL,
  `creason` text DEFAULT NULL,
  `dcreated_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`),
  KEY `idx_audit_entity` (`centity_type`,`centity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
