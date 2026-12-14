-- ============================================================================
-- ETERNA INTELLIGENCE 1.0 - SEED HỒ SƠ DEMO #002 (ET-DEMO-002)
-- Đặc điểm khác biệt so với ET-DEMO-001:
--   - Nữ, sinh năm 1983, mức ưu tiên VÀNG (yellow)
--   - Vấn đề chính: Tăng LDL-C, tăng men gan ALT/AST (Liver & Kidney = Vàng),
--     thiếu Vitamin D thực sự (22 ng/mL), nội tiết tiền mãn kinh (Women's Health = Vàng)
--   - CarePlan 60 ngày đã được Bác sĩ phê duyệt & khóa phiên bản (nis_locked = 1)
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";
/*!40101 SET NAMES utf8mb4 */;

-- Xóa dữ liệu cũ của ET-DEMO-002 nếu chạy lại script (an toàn, không ảnh hưởng ET-DEMO-001)
DELETE FROM `eterna_clinical_tasks` WHERE `cmember_code` = 'ET-DEMO-002';
DELETE FROM `eterna_care_plan_items` WHERE `cmember_code` = 'ET-DEMO-002';
DELETE FROM `eterna_care_plans` WHERE `cmember_code` = 'ET-DEMO-002';
DELETE FROM `eterna_diagnostic_plans` WHERE `cmember_code` = 'ET-DEMO-002';
DELETE FROM `eterna_medications` WHERE `cmember_code` = 'ET-DEMO-002';
DELETE FROM `eterna_observations` WHERE `cmember_code` = 'ET-DEMO-002';
DELETE FROM `eterna_source_documents` WHERE `cmember_code` = 'ET-DEMO-002';
DELETE FROM `eterna_tmember` WHERE `ccode` = 'ET-DEMO-002';

-- 1. Hồ sơ thành viên ET-DEMO-002
INSERT INTO `eterna_tmember` (
  `ccode`, `cname`, `nbirth_year`, `cgender`, `ctenant`, `cgroup`,
  `nprimary_doctor_id`, `callergies`, `cchronic_conditions`, `cgoal_summary`,
  `nrisk_tier`, `nis_demo`, `nstatus`
) VALUES (
  'ET-DEMO-002', 'Thành viên Demo #002 (Khử định danh)', 1983, 'Nữ', 'ETERNA_PMH', 'Longevity Premium',
  1, 'Dị ứng hải sản nhẹ (nổi mề đay)', 'Rối loạn lipid máu, gan nhiễm mỡ độ 1, rối loạn giấc ngủ tiền mãn kinh',
  'Đưa LDL-C < 2.6 mmol/L, hạ men gan ALT về < 40 U/L và ổn định giấc ngủ',
  'yellow', 1, 1
);

-- 2. Tài liệu nguồn (Xét nghiệm + BIA, không có file unreadable)
INSERT INTO `eterna_source_documents` (
  `csource_id`, `cmember_code`, `cdoc_type`, `ctitle`, `cfile_name`, `cfile_mime`, `cfile_hash`, `cparse_status`, `creview_note`, `dobserved_at`
) VALUES
('LAB-002-T0', 'ET-DEMO-002', 'lab', 'Xét nghiệm tổng quát & Nội tiết T0', 'ET-DEMO-002_Lab_T0.pdf', 'application/pdf', 'sha256_demo002_t0', 'parsed', 'Đã đối chiếu hồ sơ gốc', '2026-09-10'),
('LAB-002-T3', 'ET-DEMO-002', 'lab', 'Xét nghiệm theo dõi gan - mỡ máu T+3 tháng', 'ET-DEMO-002_Lab_T3M.pdf', 'application/pdf', 'sha256_demo002_t3', 'parsed', 'ALT tăng nhẹ 52 -> 64 U/L, cần bác sĩ theo dõi khi dùng Statin', '2026-12-08'),
('BIA-002-01', 'ET-DEMO-002', 'bia', 'Phân tích thành phần cơ thể InBody 770', 'ET-DEMO-002_BIA_Dec2026.pdf', 'application/pdf', 'sha256_demo002_bia', 'parsed', 'Tỷ lệ mỡ cơ thể 31.5%, khối cơ xương bình thường', '2026-12-08');

SET @doc_t0_id = (SELECT `nid` FROM `eterna_source_documents` WHERE `csource_id` = 'LAB-002-T0' LIMIT 1);
SET @doc_t3_id = (SELECT `nid` FROM `eterna_source_documents` WHERE `csource_id` = 'LAB-002-T3' LIMIT 1);

-- 3. Chỉ số xét nghiệm T0 (2026-09-10) và T+3 tháng (2026-12-08)
INSERT INTO `eterna_observations` (
  `cmember_code`, `nsource_doc_id`, `csource_id`, `nsource_page`, `ccode`, `cname`, `cpathway_code`,
  `fvalue`, `cunit`, `fvalue_norm`, `cunit_norm`, `cref_low`, `cref_high`, `cmethod`,
  `cmeasurement_type`, `cverification_status`, `cflag`, `ctimepoint_label`, `dobserved_at`
) VALUES
-- T0
('ET-DEMO-002', @doc_t0_id, 'LAB-002-T0', 1, 'HBA1C', 'HbA1c', 'metabolic_cv', 5.9000, '%', 5.9000, '%', 4.0000, 5.6000, 'HPLC', 'direct', 'verified', 'high', 'T0', '2026-09-10'),
('ET-DEMO-002', @doc_t0_id, 'LAB-002-T0', 1, 'GLUCOSE', 'Glucose đói', 'metabolic_cv', 5.6000, 'mmol/L', 5.6000, 'mmol/L', 3.9000, 5.5000, 'Hexokinase', 'direct', 'verified', 'high', 'T0', '2026-09-10'),
('ET-DEMO-002', @doc_t0_id, 'LAB-002-T0', 1, 'LDL_C', 'LDL-Cholesterol', 'metabolic_cv', 3.8000, 'mmol/L', 3.8000, 'mmol/L', 0.0000, 2.6000, 'Direct Enzymatic', 'direct', 'verified', 'high', 'T0', '2026-09-10'),
('ET-DEMO-002', @doc_t0_id, 'LAB-002-T0', 2, 'ALT', 'ALT (SGPT)', 'liver_kidney', 52.0000, 'U/L', 52.0000, 'U/L', 7.0000, 35.0000, 'IFCC', 'direct', 'verified', 'high', 'T0', '2026-09-10'),
('ET-DEMO-002', @doc_t0_id, 'LAB-002-T0', 2, 'AST', 'AST (SGOT)', 'liver_kidney', 38.0000, 'U/L', 38.0000, 'U/L', 8.0000, 33.0000, 'IFCC', 'direct', 'verified', 'high', 'T0', '2026-09-10'),
('ET-DEMO-002', @doc_t0_id, 'LAB-002-T0', 2, 'VIT_D_25OH', '25-OH Vitamin D', 'redox_genomic', 19.0000, 'ng/mL', 19.0000, 'ng/mL', 30.0000, 100.0000, 'CLIA', 'direct', 'verified', 'low', 'T0', '2026-09-10'),
('ET-DEMO-002', @doc_t0_id, 'LAB-002-T0', 3, 'ESTRADIOL', 'Estradiol (E2)', 'womens_health', 28.0000, 'pg/mL', 28.0000, 'pg/mL', 30.0000, 400.0000, 'ECLIA', 'direct', 'verified', 'low', 'T0', '2026-09-10'),
-- T+3 tháng
('ET-DEMO-002', @doc_t3_id, 'LAB-002-T3', 1, 'HBA1C', 'HbA1c', 'metabolic_cv', 5.7000, '%', 5.7000, '%', 4.0000, 5.6000, 'HPLC', 'direct', 'verified', 'high', 'T+3 tháng', '2026-12-08'),
('ET-DEMO-002', @doc_t3_id, 'LAB-002-T3', 1, 'GLUCOSE', 'Glucose đói', 'metabolic_cv', 5.3000, 'mmol/L', 5.3000, 'mmol/L', 3.9000, 5.5000, 'Hexokinase', 'direct', 'verified', 'normal', 'T+3 tháng', '2026-12-08'),
('ET-DEMO-002', @doc_t3_id, 'LAB-002-T3', 1, 'LDL_C', 'LDL-Cholesterol', 'metabolic_cv', 3.4000, 'mmol/L', 3.4000, 'mmol/L', 0.0000, 2.6000, 'Direct Enzymatic', 'direct', 'verified', 'high', 'T+3 tháng', '2026-12-08'),
('ET-DEMO-002', @doc_t3_id, 'LAB-002-T3', 2, 'ALT', 'ALT (SGPT)', 'liver_kidney', 64.0000, 'U/L', 64.0000, 'U/L', 7.0000, 35.0000, 'IFCC', 'direct', 'verified', 'high', 'T+3 tháng', '2026-12-08'),
('ET-DEMO-002', @doc_t3_id, 'LAB-002-T3', 2, 'AST', 'AST (SGOT)', 'liver_kidney', 41.0000, 'U/L', 41.0000, 'U/L', 8.0000, 33.0000, 'IFCC', 'direct', 'verified', 'high', 'T+3 tháng', '2026-12-08'),
('ET-DEMO-002', @doc_t3_id, 'LAB-002-T3', 2, 'VIT_D_25OH', '25-OH Vitamin D', 'redox_genomic', 22.0000, 'ng/mL', 22.0000, 'ng/mL', 30.0000, 100.0000, 'CLIA', 'direct', 'verified', 'low', 'T+3 tháng', '2026-12-08'),
('ET-DEMO-002', @doc_t3_id, 'LAB-002-T3', 3, 'ESTRADIOL', 'Estradiol (E2)', 'womens_health', 24.0000, 'pg/mL', 24.0000, 'pg/mL', 30.0000, 400.0000, 'ECLIA', 'direct', 'verified', 'low', 'T+3 tháng', '2026-12-08');

-- 4. Thuốc đang sử dụng (Đã xác nhận, không có lỗi toa)
INSERT INTO `eterna_medications` (
  `cmember_code`, `cmedication_name`, `cdose`, `croute`, `cfrequency`, `cinstruction_note`, `cstatus`, `cwarning_flag`, `dprescribed_at`
) VALUES
('ET-DEMO-002', 'Rosuvastatin', '10 mg', 'Uống', '1 lần/tối', 'Uống buổi tối sau ăn; theo dõi men gan ALT/AST định kỳ', 'active', 'Theo dõi men gan ALT tăng nhẹ (52 -> 64 U/L) khi đang dùng Statin', '2026-09-12'),
('ET-DEMO-002', 'Vitamin D3 + K2', '2000 IU', 'Uống', '1 lần/sáng', 'Uống cùng bữa sáng có chất béo', 'active', NULL, '2026-09-12');

-- 5. Đề xuất xét nghiệm bổ sung (Đã được bác sĩ duyệt sẵn)
INSERT INTO `eterna_diagnostic_plans` (
  `cmember_code`, `cpathway_code`, `ctest_code`, `ctest_name`, `creason`, `cpriority`, `cprev_result`, `dprev_date`, `cplanned_timing`, `csource_rule`, `capproval_status`, `napproved_by`, `dapproved_at`
) VALUES
('ET-DEMO-002', 'liver_kidney', 'FIBROSCAN', 'Siêu âm đàn hồi gan (FibroScan)', 'ALT tăng từ 52 lên 64 U/L trên nền gan nhiễm mỡ độ 1 và đang dùng Rosuvastatin; cần đánh giá mức độ xơ hóa/nhiễm mỡ.', 'high', 'ALT 64 U/L', '2026-12-08', 'Trong 7 ngày', 'Rule LIV-ALT-UP', 'approved', 1, '2026-12-09 10:15:00'),
('ET-DEMO-002', 'womens_health', 'FSH_LH_PANEL', 'Đánh giá bộ nội tiết tiền mãn kinh (FSH, LH, AMH)', 'Estradiol giảm nhẹ (24 pg/mL) kèm rối loạn giấc ngủ; cần hoàn thiện hồ sơ Women Health.', 'medium', 'E2: 24 pg/mL', '2026-12-08', 'Lần khám kế tiếp', 'Rule WOM-E2-LOW', 'pending', NULL, NULL);

-- 6. Kế hoạch can thiệp 60 ngày (Đã được Bác sĩ duyệt & khóa phiên bản)
INSERT INTO `eterna_care_plans` (
  `cmember_code`, `nversion`, `ctitle`, `nhorizon_days`, `cstatus`, `nis_locked`, `napproved_by`, `dapproved_at`, `csummary_doctor`, `csummary_member`
) VALUES (
  'ET-DEMO-002', 1, 'Kế hoạch tối ưu mỡ máu, bảo vệ gan & giấc ngủ 60 ngày', 60, 'approved', 1, 1, '2026-12-09 10:30:00',
  'Duy trì vận động Zone 2 + kháng lực để giảm mỡ nội tạng/gan nhiễm mỡ; theo dõi sát ALT khi dùng Rosuvastatin 10mg và bổ sung Vitamin D3.',
  'Kế hoạch 60 ngày tập trung vào vận động đều đặn 3 buổi/tuần, điều chỉnh dinh dưỡng giảm mỡ gan và bổ sung Vitamin D để cải thiện năng lượng và giấc ngủ.'
);

SET @cp_002_id = LAST_INSERT_ID();

INSERT INTO `eterna_care_plan_items` (
  `ncare_plan_id`, `cmember_code`, `cproblem_ref`, `cgoal`, `nprotocol_id`, `cprotocol_version`, `cparameters_json`, `cschedule_rule`, `csafety_flags_json`, `cstop_rules`, `cassignee_role`, `dreassess_at`, `cstatus`
) VALUES (
  @cp_002_id, 'ET-DEMO-002', 'Gan nhiễm mỡ độ 1 & LDL-C 3.4 mmol/L', 'Giảm mỡ nội tạng, hạ ALT < 40 U/L', 4, 'v1.2',
  '{"tan_suat":"3 buổi kháng lực + 150 phút Zone 2/tuần","dinh_duong":"Giảm tinh bột tinh chế, tăng chất xơ hòa tan"}',
  '3 buổi/tuần trong 60 ngày',
  'Kiểm tra lại ALT/AST sau 30 ngày; theo dõi triệu chứng đau cơ khi dùng Statin',
  'Tạm dừng Statin & báo bác sĩ nếu ALT > 3x giới hạn trên hoặc đau cơ nhiều',
  'coordinator', '2027-02-07', 'approved'
);

-- 7. Công việc lâm sàng cho ET-DEMO-002
INSERT INTO `eterna_clinical_tasks` (
  `cmember_code`, `ctitle`, `creason`, `cpriority`, `crole_target`, `ddue_at`, `cstatus`, `clinked_event`, `cunique_key`
) VALUES
('ET-DEMO-002', 'Đặt lịch siêu âm đàn hồi gan (FibroScan)', 'Bác sĩ đã duyệt chỉ định FibroScan do men gan ALT tăng 52 -> 64 U/L.', 'high', 'coordinator', '2026-12-12 16:00:00', 'open', 'FIBROSCAN', 'ET-DEMO-002_FIBROSCAN_BOOK'),
('ET-DEMO-002', 'Đánh giá lại men gan ALT & liều Rosuvastatin', 'Kiểm tra xu hướng men gan sau khi có kết quả FibroScan và xét nghiệm lặp lại sau 30 ngày.', 'medium', 'doctor', '2026-12-15 17:00:00', 'open', 'LAB-002-T3', 'ET-DEMO-002_ALT_STATIN_REVIEW');
