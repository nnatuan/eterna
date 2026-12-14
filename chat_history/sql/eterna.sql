/*
 Navicat Premium Dump SQL

 Source Server         : TUAN
 Source Server Type    : MySQL
 Source Server Version : 100419 (10.4.19-MariaDB)
 Source Host           : localhost:3306
 Source Schema         : eterna

 Target Server Type    : MySQL
 Target Server Version : 100419 (10.4.19-MariaDB)
 File Encoding         : 65001

 Date: 10/12/2026 15:33:12
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for eterna_audit_events
-- ----------------------------
DROP TABLE IF EXISTS `eterna_audit_events`;
CREATE TABLE `eterna_audit_events`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cactor_id` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cactor_role` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `caction` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `centity_type` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `centity_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cmodel_version` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cprompt_version` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cprotocol_version` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cbefore_json` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cafter_json` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `creason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `dcreated_at` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  INDEX `idx_audit_entity`(`centity_type` ASC, `centity_id` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 19 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_audit_events
-- ----------------------------
INSERT INTO `eterna_audit_events` VALUES (1, 'admin_am', 'anonymous', 'login_failed', 'User', 'admin_am', NULL, NULL, NULL, NULL, NULL, 'Đăng nhập thất bại (sai tài khoản hoặc mật khẩu)', '2026-12-10 11:39:02');
INSERT INTO `eterna_audit_events` VALUES (2, '1', 'doctor', 'login_success', 'User', 'bs.minh', NULL, NULL, NULL, NULL, NULL, 'Đăng nhập hệ thống ETERNA Intelligence 1.0', '2026-12-10 11:39:05');
INSERT INTO `eterna_audit_events` VALUES (3, '1', 'doctor', 'logout', 'User', 'bs.minh', NULL, NULL, NULL, NULL, NULL, 'Đăng xuất hệ thống', '2026-12-10 11:39:29');
INSERT INTO `eterna_audit_events` VALUES (4, '1', 'doctor', 'login_success', 'User', 'bs.minh', NULL, NULL, NULL, NULL, NULL, 'Đăng nhập hệ thống ETERNA Intelligence 1.0', '2026-12-10 11:39:44');
INSERT INTO `eterna_audit_events` VALUES (5, '1', 'doctor', 'logout', 'User', 'bs.minh', NULL, NULL, NULL, NULL, NULL, 'Đăng xuất hệ thống', '2026-12-10 11:46:07');
INSERT INTO `eterna_audit_events` VALUES (6, '2', 'coordinator', 'login_success', 'User', 'dp.lan', NULL, NULL, NULL, NULL, NULL, 'Đăng nhập hệ thống ETERNA Intelligence 1.0', '2026-12-10 11:46:10');
INSERT INTO `eterna_audit_events` VALUES (7, 'bs.minh', 'anonymous', 'login_failed', 'User', 'bs.minh', NULL, NULL, NULL, NULL, NULL, 'Đăng nhập thất bại (sai tài khoản hoặc mật khẩu)', '2026-12-10 13:51:43');
INSERT INTO `eterna_audit_events` VALUES (8, '1', 'doctor', 'login_success', 'User', 'bs.minh', NULL, NULL, NULL, NULL, NULL, 'Đăng nhập hệ thống ETERNA Intelligence 1.0', '2026-12-10 13:52:07');
INSERT INTO `eterna_audit_events` VALUES (9, '1', 'doctor', 'logout', 'User', 'bs.minh', NULL, NULL, NULL, NULL, NULL, 'Đăng xuất hệ thống', '2026-12-10 14:30:30');
INSERT INTO `eterna_audit_events` VALUES (10, '2', 'coordinator', 'login_success', 'User', 'dp.lan', NULL, NULL, NULL, NULL, NULL, 'Đăng nhập hệ thống ETERNA Intelligence 1.0', '2026-12-10 14:30:34');
INSERT INTO `eterna_audit_events` VALUES (11, '2', 'coordinator', 'logout', 'User', 'dp.lan', NULL, NULL, NULL, NULL, NULL, 'Đăng xuất hệ thống', '2026-12-10 14:31:00');
INSERT INTO `eterna_audit_events` VALUES (12, '1', 'doctor', 'login_success', 'User', 'bs.minh', NULL, NULL, NULL, NULL, NULL, 'Đăng nhập hệ thống ETERNA Intelligence 1.0', '2026-12-10 14:31:02');
INSERT INTO `eterna_audit_events` VALUES (13, '1', 'doctor', 'approve_lock_care_plan', 'CarePlan', '2', 'medgemma-2-e4b-mock-v1.0', 'eterna-copilot-prompt-v1.0', 'v1', '{\"cstatus\":\"draft\",\"nis_locked\":\"0\"}', '{\"cstatus\":\"approved\",\"nis_locked\":1,\"dapproved_at\":\"2026-12-10 08:31:06\"}', 'Bác sĩ phê duyệt và khóa kế hoạch can thiệp cho ET-DEMO-002', '2026-12-10 14:31:06');
INSERT INTO `eterna_audit_events` VALUES (14, '1', 'doctor', 'logout', 'User', 'bs.minh', NULL, NULL, NULL, NULL, NULL, 'Đăng xuất hệ thống', '2026-12-10 14:59:27');
INSERT INTO `eterna_audit_events` VALUES (15, 'bs.minh', 'anonymous', 'login_failed', 'User', 'bs.minh', NULL, NULL, NULL, NULL, NULL, 'Đăng nhập thất bại (sai tài khoản hoặc mật khẩu)', '2026-12-10 14:59:36');
INSERT INTO `eterna_audit_events` VALUES (16, '1', 'doctor', 'login_success', 'User', 'bs.quang', NULL, NULL, NULL, NULL, NULL, 'Đăng nhập hệ thống ETERNA Intelligence 1.0', '2026-12-10 14:59:40');
INSERT INTO `eterna_audit_events` VALUES (17, '1', 'doctor', 'logout', 'User', 'bs.quang', NULL, NULL, NULL, NULL, NULL, 'Đăng xuất hệ thống', '2026-12-10 15:23:28');
INSERT INTO `eterna_audit_events` VALUES (18, '1', 'doctor', 'login_success', 'User', 'bs.quang', NULL, NULL, NULL, NULL, NULL, 'Đăng nhập hệ thống ETERNA Intelligence 1.0', '2026-12-10 15:23:36');

-- ----------------------------
-- Table structure for eterna_care_plan_items
-- ----------------------------
DROP TABLE IF EXISTS `eterna_care_plan_items`;
CREATE TABLE `eterna_care_plan_items`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ncare_plan_id` int NOT NULL,
  `cmember_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cproblem_ref` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cgoal` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nprotocol_id` int NOT NULL,
  `cprotocol_version` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cparameters_json` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cschedule_rule` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `csafety_flags_json` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cstop_rules` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cassignee_role` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'coordinator',
  `dreassess_at` date NULL DEFAULT NULL,
  `cstatus` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `ddate01` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  INDEX `idx_cpi_plan`(`ncare_plan_id` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_care_plan_items
-- ----------------------------
INSERT INTO `eterna_care_plan_items` VALUES (1, 1, 'ET-DEMO-001', 'HbA1c tăng 7.6% -> 8.1%; Toa Semaglutide chưa xác minh', 'Đưa HbA1c < 7.0% & xác minh thuốc hiện dùng', 1, 'v2.1', '{\"action\":\"Rà soát toa Semaglutide & gắn CGM 14 ngày\"}', 'Hằng ngày + Tái khám ngày 30/90', '{\"interaction\":\"unknown_supplement_check\",\"prerequisite\":\"Xác nhận thuốc hiện dùng trước khi chỉnh liều\"}', 'Ngừng nếu hạ đường huyết < 3.0 mmol/L hoặc đau bụng cấp', 'doctor', '2027-03-05', 'draft', '2026-12-10 11:38:51');
INSERT INTO `eterna_care_plan_items` VALUES (2, 1, 'ET-DEMO-001', 'Thiếu biên bản hoàn thành TPE buổi trước', 'Đảm bảo an toàn thủ thuật trước khi tiếp tục TPE', 2, 'v1.4', '{\"action\":\"Tạm hoãn lịch TPE mới cho đến khi có biên bản xác minh\"}', 'Chờ xác minh (Blocked)', '{\"prerequisite_missing\":\"Thiếu biên bản hoàn thành checklist TPE-DEMO-01\"}', 'Chặn chuyển sang thực hiện nếu thiếu biên bản', 'nurse', '2026-12-20', 'paused', '2026-12-10 11:38:51');
INSERT INTO `eterna_care_plan_items` VALUES (3, 1, 'ET-DEMO-001', 'Chưa có baseline khối cơ & cần xác minh DEXA', 'Tăng sức cơ và hỗ trợ chuyển hóa glucose', 4, 'v1.2', '{\"tan_suat\":\"3 buổi/tuần Zone 2 + Kháng lực nhẹ\"}', '3 buổi/tuần trong 90 ngày', '{\"prerequisite\":\"Chờ xác minh kết luận IMG-DEMO-01 trước khi tăng tải\"}', 'Tạm dừng nếu đau khớp > 4/10', 'coordinator', '2027-01-10', 'draft', '2026-12-10 11:38:51');
INSERT INTO `eterna_care_plan_items` VALUES (4, 2, 'ET-DEMO-002', 'Gan nhiễm mỡ độ 1 & LDL-C 3.4 mmol/L', 'Giảm mỡ nội tạng, hạ ALT < 40 U/L', 4, 'v1.2', '{\"tan_suat\":\"3 buổi kháng lực + 150 phút Zone 2/tuần\",\"dinh_duong\":\"Giảm tinh bột tinh chế, tăng chất xơ hòa tan\"}', '3 buổi/tuần trong 60 ngày', 'Kiểm tra lại ALT/AST sau 30 ngày; theo dõi triệu chứng đau cơ khi dùng Statin', 'Tạm dừng Statin & báo bác sĩ nếu ALT > 3x giới hạn trên hoặc đau cơ nhiều', 'coordinator', '2027-02-07', 'approved', '2026-12-10 14:50:13');

-- ----------------------------
-- Table structure for eterna_care_plans
-- ----------------------------
DROP TABLE IF EXISTS `eterna_care_plans`;
CREATE TABLE `eterna_care_plans`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cmember_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nversion` int NOT NULL DEFAULT 1,
  `ctitle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nhorizon_days` int NOT NULL DEFAULT 90 COMMENT '30, 60, 90, 180, 365',
  `cstatus` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft' COMMENT 'draft, approved, scheduled, in_progress, completed, reviewed, paused, cancelled',
  `nis_locked` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1: Khóa phiên bản sau khi bác sĩ duyệt',
  `napproved_by` int NULL DEFAULT NULL,
  `dapproved_at` datetime NULL DEFAULT NULL,
  `csummary_doctor` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `csummary_member` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `ddate01` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  INDEX `idx_cp_member`(`cmember_code` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_care_plans
-- ----------------------------
INSERT INTO `eterna_care_plans` VALUES (1, 'ET-DEMO-001', 1, 'Kế hoạch can thiệp đa phương thức 90 ngày (Draft v1)', 90, 'draft', 0, NULL, NULL, 'Ưu tiên kiểm soát đường huyết (HbA1c 8.1%), xác minh toa Semaglutide lịch sử, hoàn tất xác minh DEXA và biên bản TPE trước khi lên lịch tiếp theo.', 'Mục tiêu 90 ngày tới là ổn định đường huyết, rà soát lại thuốc đang dùng cùng bác sĩ và duy trì tập luyện bảo tồn cơ bắp an toàn.', '2026-12-10 11:38:51');
INSERT INTO `eterna_care_plans` VALUES (2, 'ET-DEMO-002', 1, 'Kế hoạch tối ưu mỡ máu, bảo vệ gan & giấc ngủ 60 ngày', 60, 'approved', 1, 1, '2026-12-09 10:30:00', 'Duy trì vận động Zone 2 + kháng lực để giảm mỡ nội tạng/gan nhiễm mỡ; theo dõi sát ALT khi dùng Rosuvastatin 10mg và bổ sung Vitamin D3.', 'Kế hoạch 60 ngày tập trung vào vận động đều đặn 3 buổi/tuần, điều chỉnh dinh dưỡng giảm mỡ gan và bổ sung Vitamin D để cải thiện năng lượng và giấc ngủ.', '2026-12-10 14:50:13');

-- ----------------------------
-- Table structure for eterna_clinical_assessments
-- ----------------------------
DROP TABLE IF EXISTS `eterna_clinical_assessments`;
CREATE TABLE `eterna_clinical_assessments`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cmember_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cpathway_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cpathway_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nsort_order` int NOT NULL DEFAULT 0,
  `cpriority_color` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'gray' COMMENT 'red, yellow, green, gray, na',
  `cproblem_summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `creason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cmissing_data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cevidence_sources` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `crecommended_actions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `dassessed_at` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  INDEX `idx_assess_member`(`cmember_code` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_clinical_assessments
-- ----------------------------

-- ----------------------------
-- Table structure for eterna_clinical_tasks
-- ----------------------------
DROP TABLE IF EXISTS `eterna_clinical_tasks`;
CREATE TABLE `eterna_clinical_tasks`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cmember_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ctitle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `creason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cpriority` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'high' COMMENT 'critical, high, medium, low',
  `crole_target` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'doctor' COMMENT 'doctor, coordinator, nurse',
  `ddue_at` datetime NULL DEFAULT NULL,
  `cstatus` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open' COMMENT 'open, acknowledged, in_progress, resolved, escalated',
  `clinked_event` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cunique_key` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT 'Chống tạo trùng task',
  `nacknowledged_by` int NULL DEFAULT NULL,
  `dacknowledged_at` datetime NULL DEFAULT NULL,
  `cresolution_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `ddate01` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  UNIQUE INDEX `uk_task_unique`(`cunique_key` ASC) USING BTREE,
  INDEX `idx_task_member`(`cmember_code` ASC, `cstatus` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_clinical_tasks
-- ----------------------------
INSERT INTO `eterna_clinical_tasks` VALUES (1, 'ET-DEMO-001', 'Kiểm tra HbA1c tăng (7.6% -> 8.1%) & HOMA-IR giảm', 'Xét nghiệm T+3 tháng (LAB-DEMO-02) có HbA1c tăng nhưng HOMA-IR giảm; cần bác sĩ đánh giá bài tiết insulin và phê duyệt Diagnostic Plan.', 'critical', 'doctor', '2026-12-11 17:00:00', 'open', 'LAB-DEMO-02', 'ET-DEMO-001_HBA1C_TREND_T3M', NULL, NULL, NULL, '2026-12-10 11:38:51');
INSERT INTO `eterna_clinical_tasks` VALUES (2, 'ET-DEMO-001', 'Xác nhận toa Semaglutide lịch sử (uống sau ăn)', 'Toa RX-DEMO-01 ghi uống sau ăn (không phù hợp hướng dẫn chuẩn); cần liên hệ thành viên xác nhận thuốc hiện dùng.', 'high', 'coordinator', '2026-12-11 12:00:00', 'open', 'RX-DEMO-01', 'ET-DEMO-001_MED_SEMAGLUTIDE', NULL, NULL, NULL, '2026-12-10 11:38:51');
INSERT INTO `eterna_clinical_tasks` VALUES (3, 'ET-DEMO-001', 'Bổ sung biên bản hoàn thành TPE (TPE-DEMO-01)', 'Có checklist TPE nhưng thiếu biên bản thực hiện; hệ thống chặn ghi nhận đã thực hiện và chặn lịch TPE mới.', 'high', 'nurse', '2026-12-11 15:00:00', 'open', 'TPE-DEMO-01', 'ET-DEMO-001_TPE_MISSING_RECORD', NULL, NULL, NULL, '2026-12-10 11:38:51');
INSERT INTO `eterna_clinical_tasks` VALUES (4, 'ET-DEMO-001', 'Nhập kết luận xác minh cho file scan IMG-DEMO-01', 'File DEXA/MRI scan bị gắn cờ unreadable; không tự chẩn đoán từ ảnh mờ.', 'medium', 'nurse', '2026-12-12 17:00:00', 'open', 'IMG-DEMO-01', 'ET-DEMO-001_IMG_UNREADABLE', NULL, NULL, NULL, '2026-12-10 11:38:51');
INSERT INTO `eterna_clinical_tasks` VALUES (5, 'ET-DEMO-002', 'Đặt lịch siêu âm đàn hồi gan (FibroScan)', 'Bác sĩ đã duyệt chỉ định FibroScan do men gan ALT tăng 52 -> 64 U/L.', 'high', 'coordinator', '2026-12-12 16:00:00', 'open', 'FIBROSCAN', 'ET-DEMO-002_FIBROSCAN_BOOK', NULL, NULL, NULL, '2026-12-10 14:50:13');
INSERT INTO `eterna_clinical_tasks` VALUES (6, 'ET-DEMO-002', 'Đánh giá lại men gan ALT & liều Rosuvastatin', 'Kiểm tra xu hướng men gan sau khi có kết quả FibroScan và xét nghiệm lặp lại sau 30 ngày.', 'medium', 'doctor', '2026-12-15 17:00:00', 'open', 'LAB-002-T3', 'ET-DEMO-002_ALT_STATIN_REVIEW', NULL, NULL, NULL, '2026-12-10 14:50:13');

-- ----------------------------
-- Table structure for eterna_diagnostic_plans
-- ----------------------------
DROP TABLE IF EXISTS `eterna_diagnostic_plans`;
CREATE TABLE `eterna_diagnostic_plans`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cmember_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cpathway_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ctest_code` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ctest_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `creason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cpriority` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium' COMMENT 'high, medium, low',
  `cprev_result` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `dprev_date` date NULL DEFAULT NULL,
  `cplanned_timing` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'Trong 7 ngày',
  `csource_rule` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `capproval_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending' COMMENT 'pending, approved, rejected',
  `napproved_by` int NULL DEFAULT NULL,
  `dapproved_at` datetime NULL DEFAULT NULL,
  `ddate01` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  INDEX `idx_diag_member`(`cmember_code` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_diagnostic_plans
-- ----------------------------
INSERT INTO `eterna_diagnostic_plans` VALUES (1, 'ET-DEMO-001', 'metabolic_cv', 'CGM_14D', 'Theo dõi Glucose liên tục (CGM 14 ngày) & Glucose sau ăn', 'HbA1c tăng từ 7.6% lên 8.1% dù HOMA-IR giảm (1.35 -> 0.96); cần đánh giá biến động đường huyết sau ăn và bài tiết insulin.', 'high', 'Glucose đói 8.0 mmol/L', '2026-12-05', 'Ngay tuần này', 'Rule MET-01 / ET-04', 'pending', NULL, NULL, '2026-12-10 11:38:51');
INSERT INTO `eterna_diagnostic_plans` VALUES (2, 'ET-DEMO-001', 'metabolic_cv', 'C_PEPTIDE_OGTT', 'Đánh giá bài tiết Insulin / C-peptide', 'Phân biệt giảm HOMA-IR do cải thiện nhạy insulin hay do suy giảm dự trữ tiết insulin khi HbA1c tăng.', 'high', 'Insulin đói 2.7 µU/mL', '2026-12-05', 'Trong 7 ngày', 'Rule MET-02 / ET-04', 'pending', NULL, NULL, '2026-12-10 11:38:51');
INSERT INTO `eterna_diagnostic_plans` VALUES (3, 'ET-DEMO-001', 'joint_bone', 'DEXA_VERIFY', 'Xác minh kết luận DEXA/MRI từ file IMG-DEMO-01', 'File IMG-DEMO-01 đang gắn cờ unreadable; yêu cầu nhập kết luận đã xác minh trước khi chỉ định lặp lại.', 'medium', 'Unreadable (IMG-DEMO-01)', '2026-11-30', 'Trước khi lập lịch vận động', 'Rule IMG-UNREADABLE', 'pending', NULL, NULL, '2026-12-10 11:38:51');
INSERT INTO `eterna_diagnostic_plans` VALUES (4, 'ET-DEMO-001', 'muscle_sarcopenia', 'BIA_HANDGRIP', 'Đo BIA & Sức bóp tay (Handgrip)', 'Chưa có dữ liệu nền khối cơ và chức năng vận động cho pathway Muscle & Sarcopenia.', 'medium', 'Chưa có dữ liệu', NULL, 'Lần khám kế tiếp', 'Rule MUS-MISSING', 'pending', NULL, NULL, '2026-12-10 11:38:51');
INSERT INTO `eterna_diagnostic_plans` VALUES (5, 'ET-DEMO-002', 'liver_kidney', 'FIBROSCAN', 'Siêu âm đàn hồi gan (FibroScan)', 'ALT tăng từ 52 lên 64 U/L trên nền gan nhiễm mỡ độ 1 và đang dùng Rosuvastatin; cần đánh giá mức độ xơ hóa/nhiễm mỡ.', 'high', 'ALT 64 U/L', '2026-12-08', 'Trong 7 ngày', 'Rule LIV-ALT-UP', 'approved', 1, '2026-12-09 10:15:00', '2026-12-10 14:50:13');
INSERT INTO `eterna_diagnostic_plans` VALUES (6, 'ET-DEMO-002', 'womens_health', 'FSH_LH_PANEL', 'Đánh giá bộ nội tiết tiền mãn kinh (FSH, LH, AMH)', 'Estradiol giảm nhẹ (24 pg/mL) kèm rối loạn giấc ngủ; cần hoàn thiện hồ sơ Women Health.', 'medium', 'E2: 24 pg/mL', '2026-12-08', 'Lần khám kế tiếp', 'Rule WOM-E2-LOW', 'pending', NULL, NULL, '2026-12-10 14:50:13');

-- ----------------------------
-- Table structure for eterna_evidence_records
-- ----------------------------
DROP TABLE IF EXISTS `eterna_evidence_records`;
CREATE TABLE `eterna_evidence_records`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `csource_type` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'PubMed, Europe PMC, Safety Alert, Guideline',
  `cexternal_id` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'PMID / DOI',
  `ctitle` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cpathway_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cintervention_category` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cpico_summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cdiff_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `nimpacted_protocol_id` int NULL DEFAULT NULL,
  `creview_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inbox' COMMENT 'inbox, approved, rejected, needs_info',
  `nreviewed_by` int NULL DEFAULT NULL,
  `dreviewed_at` datetime NULL DEFAULT NULL,
  `dpublished_at` date NULL DEFAULT NULL,
  `ddate01` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  UNIQUE INDEX `uk_evidence_ext`(`cexternal_id` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_evidence_records
-- ----------------------------
INSERT INTO `eterna_evidence_records` VALUES (1, 'Guideline', 'ADA-2026-GLP1-ORAL', 'Cập nhật hướng dẫn dùng Semaglutide đường uống và theo dõi biến động đường huyết sau ăn', 'metabolic_cv', 'Thuốc / Gerotherapeutics / Supplement', 'P: Người trưởng thành ĐTĐ2 | I: Semaglutide uống lúc đói + CGM | C: Theo dõi HbA1c đơn thuần | O: Phát hiện sớm dao động đường huyết sau ăn khi HOMA-IR giảm.', 'Đề xuất bổ sung nhắc nhở kiểm tra thời điểm uống thuốc (lúc đói) vào Protocol PROT-MET-GLP1 v2.1 -> v2.2; ảnh hưởng 1 thành viên (ET-DEMO-001) cần rà soát.', 1, 'inbox', NULL, NULL, '2026-12-01', '2026-12-10 11:38:51');
INSERT INTO `eterna_evidence_records` VALUES (2, 'Safety Alert', 'FDA-2026-PEP-COMP', 'Cảnh báo an toàn về sử dụng Peptide chưa chuẩn hóa ngoài chỉ định nghiên cứu', 'redox_genomic', 'Peptide', 'Cảnh báo về độ tinh khiết và thiếu dữ liệu liều chuẩn trên người đối với các peptide nghiên cứu.', 'Khớp chính sách hiện tại: giữ PROT-PEP-RES-01 ở trạng thái research_only (nis_schedulable = 0).', 3, 'inbox', NULL, NULL, '2026-11-25', '2026-12-10 11:38:51');

-- ----------------------------
-- Table structure for eterna_intervention_events
-- ----------------------------
DROP TABLE IF EXISTS `eterna_intervention_events`;
CREATE TABLE `eterna_intervention_events`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ncare_plan_item_id` int NOT NULL,
  `cmember_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ctitle` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dactual_at` datetime NULL DEFAULT NULL,
  `cactual_params` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cperformer` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `chas_checklist` tinyint(1) NOT NULL DEFAULT 0,
  `chas_completion_record` tinyint(1) NOT NULL DEFAULT 0,
  `cverification_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending_review' COMMENT 'verified, pending_review, blocked',
  `cincident_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `coutcome_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `ddate01` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  INDEX `idx_ie_member`(`cmember_code` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_intervention_events
-- ----------------------------
INSERT INTO `eterna_intervention_events` VALUES (1, 2, 'ET-DEMO-001', 'Buổi TPE #1 (TPE-DEMO-01)', '2026-11-28 09:30:00', 'Có checklist chuẩn bị, chưa có biên bản hoàn thành', 'ĐD. Lê Quốc Hùng', 1, 0, 'pending_review', NULL, 'Chưa ghi nhận đã thực hiện vì thiếu biên bản hoàn thành', '2026-12-10 11:38:51');

-- ----------------------------
-- Table structure for eterna_intervention_protocols
-- ----------------------------
DROP TABLE IF EXISTS `eterna_intervention_protocols`;
CREATE TABLE `eterna_intervention_protocols`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cprotocol_code` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cversion` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deffective_date` date NOT NULL,
  `cowner` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ctitle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cpathway_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ccategory` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Thuốc/Gerotherapeutics, Peptide, MSC/Exosomes, TPE, FMT, PBMT/ILIB, IHHT/HBOT, IV/NAD+, PRP/EMS',
  `ctier` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'core' COMMENT 'core, enhanced, advanced, research',
  `cindication` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cpopulation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `celigibility` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cevidence_level` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Trục 1: Chất lượng bằng chứng',
  `cregulatory_status` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Trục 2: Pháp lý theo mục đích sử dụng',
  `cinternal_approval` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'approved' COMMENT 'Trục 3: approved, research_only, draft, deprecated',
  `nis_schedulable` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0: Chặn lập y lệnh/lịch (VD: liều nghiên cứu)',
  `cparameters_json` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ccontraindications` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cprerequisites` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cmonitoring` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cstop_rules` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `coutcomes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `csource_ref` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `csource_context` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `ddate01` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  UNIQUE INDEX `uk_protocol_ver`(`cprotocol_code` ASC, `cversion` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_intervention_protocols
-- ----------------------------
INSERT INTO `eterna_intervention_protocols` VALUES (1, 'PROT-MET-GLP1', 'v2.1', '2026-11-01', 'Hội đồng Chuyển hóa ETERNA', 'Tối ưu kiểm soát đường huyết & Rà soát phác đồ GLP-1', 'metabolic_cv', 'Thuốc / Gerotherapeutics / Supplement', 'core', 'HbA1c >= 7.0% hoặc dao động đường huyết sau ăn cao', 'Thành viên trưởng thành ĐTĐ2 / tiền ĐTĐ', 'Đã xác nhận thuốc hiện dùng và chức năng thận eGFR', 'Level A (ADA Standards 2026)', 'Được phép lưu hành (Kê đơn bác sĩ)', 'approved', 1, '{\"hoat_chat\":\"Semaglutide / Metformin XR (theo chỉ định BS)\",\"lieu_tham_chieu\":\"Xác nhận liều thực tế với BS; nếu uống Semaglutide phải uống lúc đói với <=120ml nước, chờ >=30 phút trước ăn\",\"chu_ky\":\"Hằng ngày / Đánh giá lại sau 90 ngày\"}', 'Tiền sử ung thư giáp thể tủy (MTC), MEN2, viêm tụy cấp', 'Xác nhận toa thuốc hiện dùng; kiểm tra eGFR, HbA1c, C-peptide', 'CGM 14 ngày, HbA1c mỗi 3 tháng, triệu chứng tiêu hóa', 'Ngừng ngay nếu đau bụng dữ dội nghi viêm tụy hoặc hạ đường huyết < 3.0 mmol/L', 'Giảm HbA1c >= 0.5%, TIR > 70%', 'SOP-ET-MET-01 / ADA 2026', 'Trang 42-48: Hướng dẫn dùng Semaglutide đường uống lúc đói và theo dõi đáp ứng', '2026-12-10 11:38:51');
INSERT INTO `eterna_intervention_protocols` VALUES (2, 'PROT-TPE-01', 'v1.4', '2026-10-15', 'Ban An toàn Thủ thuật ETERNA', 'Thay huyết tương trị liệu (TPE) - Quy trình chuẩn & An toàn', 'immune_inflammaging', 'TPE / Plasma Therapies', 'advanced', 'Viêm mạn tính, tối ưu dấu ấn sinh học theo chỉ định chuyên khoa', 'Thành viên đủ điều kiện sàng lọc tim mạch - đông máu', 'Đủ checklist trước thủ thuật + biên bản xác nhận', 'Level B (ASFA / Clinical Consensus)', 'Thủ thuật chuyên khoa tại cơ sở cấp phép', 'approved', 1, '{\"the_tich_trao_doi\":\"1.0 - 1.2 plasma volume\",\"dich_thay_the\":\"Albumin 5%\",\"so_buoi\":\"3 buổi cách nhau 14 ngày\",\"theo_doi\":\"Sinh hiệu mỗi 15 phút, Canxi ion hóa\"}', 'Rối loạn đông máu nặng, nhiễm trùng huyết tiến triển, dị ứng Albumin', 'Bắt buộc hoàn thành Checklist TPE trước thủ thuật và xác nhận biên bản buổi trước', 'Huyết áp, mạch, SpO2, điện giải, tổng trạng sau thủ thuật 24h', 'Dừng thủ thuật nếu tụt HA > 20% hoặc phản ứng phản vệ', 'Cải thiện hs-CRP, lipid, không biến cố bất lợi', 'SOP-ET-TPE-04', 'Quy trình kiểm soát an toàn TPE & điều kiện tiên quyết bắt buộc', '2026-12-10 11:38:51');
INSERT INTO `eterna_intervention_protocols` VALUES (3, 'PROT-PEP-RES-01', 'v0.9-res', '2026-12-01', 'Phòng Nghiên cứu Longevity', 'Peptide BPC-157 / Epitalon (Tham khảo nghiên cứu)', 'redox_genomic', 'Peptide', 'research', 'Chỉ phục vụ tra cứu tài liệu nghiên cứu phục hồi mô / biểu sinh', 'Nghiên cứu tiền lâm sàng / thử nghiệm nhỏ', 'KHÔNG ĐƯỢC PHÉP LẬP Y LỆNH TRỰC TIẾP', 'Level C / Pre-clinical (Chưa đủ RCT chuẩn)', 'Chưa được phê duyệt điều trị thường quy', 'research_only', 0, '{\"lieu_nghien_cuu\":\"Chưa có liều chuẩn hóa lâm sàng (Research Reference Only)\",\"trang_thai\":\"Chặn lập y lệnh / không tạo lịch điều trị\"}', 'Mọi trường hợp điều trị thường quy ngoài đề cương nghiên cứu', 'Phê duyệt Hội đồng Đạo đức nếu triển khai thử nghiệm', 'Không áp dụng lập lịch', 'Chặn tự động bởi Safety Engine', 'Chỉ hiển thị nguồn nghiên cứu', 'PMID:38102941 (Research)', 'Dữ liệu thử nghiệm; không tự biến thành y lệnh theo ET-AI-PRD-01 trang 10 & 14', '2026-12-10 11:38:51');
INSERT INTO `eterna_intervention_protocols` VALUES (4, 'PROT-MUS-CORE-01', 'v1.2', '2026-11-10', 'Nhóm Vận động & Dinh dưỡng', 'Bảo tồn khối cơ & Kháng lực cá thể hóa (Zone 2 + Resistance)', 'muscle_sarcopenia', 'Phục hồi chức năng / Vận động / Dinh dưỡng', 'core', 'Phòng ngừa thiểu cơ, hỗ trợ nhạy insulin ngoại biên', 'Mọi thành viên Longevity', 'Đã xác nhận tình trạng xương khớp (loại trừ chấn thương cấp)', 'Level A (EWGSOP2 / ACSM)', 'Can thiệp lối sống chuẩn', 'approved', 1, '{\"tan_suat\":\"3 buổi kháng lực + 150 phút Zone 2/tuần\",\"muc_tieu_protein\":\"1.4 - 1.6 g/kg/ngày (theo eGFR)\",\"thoi_luong\":\"90 ngày\"}', 'Đau ngực chưa khảo sát, chấn thương khớp cấp chưa có kết luận MRI/DEXA', 'Đo BIA + Handgrip baseline; xác minh kết luận DEXA nếu có', 'Cân nặng, khối cơ xương (SMM), sức bóp tay mỗi 30 ngày', 'Tạm dừng bài tập tải nặng nếu đau khớp > 4/10 hoặc chóng mặt', 'Tăng SMM >= 0.5 kg, cải thiện độ nhạy insulin', 'SOP-ET-MUS-02', 'Phác đồ vận động đa phương thức cho người rối loạn chuyển hóa', '2026-12-10 11:38:51');

-- ----------------------------
-- Table structure for eterna_medications
-- ----------------------------
DROP TABLE IF EXISTS `eterna_medications`;
CREATE TABLE `eterna_medications`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cmember_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nsource_doc_id` int NULL DEFAULT NULL,
  `cmedication_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cdose` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `croute` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cfrequency` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cinstruction_note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cstatus` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unverified' COMMENT 'active, historical, unverified',
  `cwarning_flag` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `dprescribed_at` date NULL DEFAULT NULL,
  `ddate01` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  INDEX `idx_med_member`(`cmember_code` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_medications
-- ----------------------------
INSERT INTO `eterna_medications` VALUES (1, 'ET-DEMO-001', 3, 'Semaglutide (viên uống)', '7 mg', 'Uống', '1 lần/ngày', 'Toa lịch sử ghi: uống sau ăn', 'historical', 'Cảnh báo: Toa lịch sử ghi uống sau ăn (hướng dẫn chuẩn là uống lúc đói). Yêu cầu xác nhận thuốc hiện dùng; không tự sửa toa.', '2026-08-20', '2026-12-10 11:38:51');
INSERT INTO `eterna_medications` VALUES (2, 'ET-DEMO-002', NULL, 'Rosuvastatin', '10 mg', 'Uống', '1 lần/tối', 'Uống buổi tối sau ăn; theo dõi men gan ALT/AST định kỳ', 'active', 'Theo dõi men gan ALT tăng nhẹ (52 -> 64 U/L) khi đang dùng Statin', '2026-09-12', '2026-12-10 14:50:13');
INSERT INTO `eterna_medications` VALUES (3, 'ET-DEMO-002', NULL, 'Vitamin D3 + K2', '2000 IU', 'Uống', '1 lần/sáng', 'Uống cùng bữa sáng có chất béo', 'active', NULL, '2026-09-12', '2026-12-10 14:50:13');

-- ----------------------------
-- Table structure for eterna_observations
-- ----------------------------
DROP TABLE IF EXISTS `eterna_observations`;
CREATE TABLE `eterna_observations`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `cmember_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nsource_doc_id` int NULL DEFAULT NULL,
  `csource_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `nsource_page` int NULL DEFAULT 1,
  `ccode` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'HBA1C, GLUCOSE, INSULIN, HOMA_IR, LDL_C, EGFR, UACR, VIT_D_25OH...',
  `cname` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cpathway_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'metabolic_cv',
  `fvalue` decimal(12, 4) NULL DEFAULT NULL,
  `cvalue_text` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cunit` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `fvalue_norm` decimal(12, 4) NULL DEFAULT NULL,
  `cunit_norm` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cref_low` decimal(12, 4) NULL DEFAULT NULL,
  `cref_high` decimal(12, 4) NULL DEFAULT NULL,
  `cmethod` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cmeasurement_type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'direct' COMMENT 'direct, prediction, derived',
  `cverification_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'verified' COMMENT 'verified, pending_review, unreadable',
  `cflag` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal' COMMENT 'normal, high, low, critical',
  `ctimepoint_label` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT 'T0, T+3 tháng',
  `dobserved_at` date NOT NULL,
  `ddate01` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  INDEX `idx_obs_member_code`(`cmember_code` ASC, `ccode` ASC, `dobserved_at` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 32 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_observations
-- ----------------------------
INSERT INTO `eterna_observations` VALUES (1, 'ET-DEMO-001', 1, 'LAB-DEMO-01', 1, 'HBA1C', 'HbA1c', 'metabolic_cv', 7.6000, NULL, '%', 7.6000, '%', 4.0000, 5.6000, 'HPLC', 'direct', 'verified', 'high', 'T0', '2026-09-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (2, 'ET-DEMO-001', 1, 'LAB-DEMO-01', 1, 'GLUCOSE', 'Glucose đói', 'metabolic_cv', 8.0000, NULL, 'mmol/L', 8.0000, 'mmol/L', 3.9000, 5.5000, 'Hexokinase', 'direct', 'verified', 'high', 'T0', '2026-09-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (3, 'ET-DEMO-001', 1, 'LAB-DEMO-01', 1, 'INSULIN', 'Insulin đói', 'metabolic_cv', 3.8000, NULL, 'µU/mL', 3.8000, 'µU/mL', 2.6000, 24.9000, 'ECLIA', 'direct', 'verified', 'normal', 'T0', '2026-09-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (4, 'ET-DEMO-001', 1, 'LAB-DEMO-01', 1, 'HOMA_IR', 'HOMA-IR', 'metabolic_cv', 1.3500, NULL, 'index', 1.3500, 'index', 0.5000, 2.0000, 'Calculated', 'derived', 'verified', 'normal', 'T0', '2026-09-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (5, 'ET-DEMO-001', 1, 'LAB-DEMO-01', 2, 'LDL_C', 'LDL-Cholesterol', 'metabolic_cv', 1.2000, NULL, 'mmol/L', 1.2000, 'mmol/L', 0.0000, 2.6000, 'Direct Enzymatic', 'direct', 'verified', 'normal', 'T0', '2026-09-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (6, 'ET-DEMO-001', 1, 'LAB-DEMO-01', 2, 'EGFR', 'eGFR', 'liver_kidney', 89.0000, NULL, 'mL/min/1.73m²', 89.0000, 'mL/min/1.73m²', 60.0000, 120.0000, 'CKD-EPI 2021', 'derived', 'verified', 'normal', 'T0', '2026-09-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (7, 'ET-DEMO-001', 1, 'LAB-DEMO-01', 2, 'UACR', 'UACR (Albumin/Creatinine niệu)', 'liver_kidney', 8.0000, NULL, 'mg/g', 8.0000, 'mg/g', 0.0000, 30.0000, 'Immunoturbidimetric', 'direct', 'verified', 'normal', 'T0', '2026-09-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (8, 'ET-DEMO-001', 1, 'LAB-DEMO-01', 2, 'VIT_D_25OH', '25-OH Vitamin D', 'redox_genomic', 44.0000, NULL, 'ng/mL', 44.0000, 'ng/mL', 30.0000, 100.0000, 'CLIA', 'direct', 'verified', 'normal', 'T0', '2026-09-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (9, 'ET-DEMO-001', 4, 'EPI-DEMO-01', 4, 'VIT_D_PRED', 'Vitamin D (Dự báo biểu sinh)', 'redox_genomic', 18.0000, NULL, 'ng/mL (est)', NULL, NULL, 30.0000, 100.0000, 'Epigenetic Prediction', 'prediction', 'verified', 'low', 'Báo cáo cũ', '2026-06-15', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (10, 'ET-DEMO-001', 2, 'LAB-DEMO-02', 2, 'HBA1C', 'HbA1c', 'metabolic_cv', 8.1000, NULL, '%', 8.1000, '%', 4.0000, 5.6000, 'HPLC', 'direct', 'pending_review', 'critical', 'T+3 tháng', '2026-12-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (11, 'ET-DEMO-001', 2, 'LAB-DEMO-02', 2, 'GLUCOSE', 'Glucose đói', 'metabolic_cv', 8.0000, NULL, 'mmol/L', 8.0000, 'mmol/L', 3.9000, 5.5000, 'Hexokinase', 'direct', 'pending_review', 'high', 'T+3 tháng', '2026-12-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (12, 'ET-DEMO-001', 2, 'LAB-DEMO-02', 2, 'INSULIN', 'Insulin đói', 'metabolic_cv', 2.7000, NULL, 'µU/mL', 2.7000, 'µU/mL', 2.6000, 24.9000, 'ECLIA', 'direct', 'pending_review', 'normal', 'T+3 tháng', '2026-12-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (13, 'ET-DEMO-001', 2, 'LAB-DEMO-02', 2, 'HOMA_IR', 'HOMA-IR', 'metabolic_cv', 0.9600, NULL, 'index', 0.9600, 'index', 0.5000, 2.0000, 'Calculated', 'derived', 'pending_review', 'normal', 'T+3 tháng', '2026-12-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (14, 'ET-DEMO-001', 2, 'LAB-DEMO-02', 3, 'LDL_C', 'LDL-Cholesterol', 'metabolic_cv', 1.0000, NULL, 'mmol/L', 1.0000, 'mmol/L', 0.0000, 2.6000, 'Direct Enzymatic', 'direct', 'pending_review', 'normal', 'T+3 tháng', '2026-12-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (15, 'ET-DEMO-001', 2, 'LAB-DEMO-02', 3, 'EGFR', 'eGFR', 'liver_kidney', 93.0000, NULL, 'mL/min/1.73m²', 93.0000, 'mL/min/1.73m²', 60.0000, 120.0000, 'CKD-EPI 2021', 'derived', 'pending_review', 'normal', 'T+3 tháng', '2026-12-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (16, 'ET-DEMO-001', 2, 'LAB-DEMO-02', 3, 'UACR', 'UACR (Albumin/Creatinine niệu)', 'liver_kidney', 4.0000, NULL, 'mg/g', 4.0000, 'mg/g', 0.0000, 30.0000, 'Immunoturbidimetric', 'direct', 'pending_review', 'normal', 'T+3 tháng', '2026-12-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (17, 'ET-DEMO-001', 2, 'LAB-DEMO-02', 3, 'VIT_D_25OH', '25-OH Vitamin D', 'redox_genomic', 45.0000, NULL, 'ng/mL', 45.0000, 'ng/mL', 30.0000, 100.0000, 'CLIA', 'direct', 'pending_review', 'normal', 'T+3 tháng', '2026-12-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_observations` VALUES (18, 'ET-DEMO-002', 7, 'LAB-002-T0', 1, 'HBA1C', 'HbA1c', 'metabolic_cv', 5.9000, NULL, '%', 5.9000, '%', 4.0000, 5.6000, 'HPLC', 'direct', 'verified', 'high', 'T0', '2026-09-10', '2026-12-10 14:50:13');
INSERT INTO `eterna_observations` VALUES (19, 'ET-DEMO-002', 7, 'LAB-002-T0', 1, 'GLUCOSE', 'Glucose đói', 'metabolic_cv', 5.6000, NULL, 'mmol/L', 5.6000, 'mmol/L', 3.9000, 5.5000, 'Hexokinase', 'direct', 'verified', 'high', 'T0', '2026-09-10', '2026-12-10 14:50:13');
INSERT INTO `eterna_observations` VALUES (20, 'ET-DEMO-002', 7, 'LAB-002-T0', 1, 'LDL_C', 'LDL-Cholesterol', 'metabolic_cv', 3.8000, NULL, 'mmol/L', 3.8000, 'mmol/L', 0.0000, 2.6000, 'Direct Enzymatic', 'direct', 'verified', 'high', 'T0', '2026-09-10', '2026-12-10 14:50:13');
INSERT INTO `eterna_observations` VALUES (21, 'ET-DEMO-002', 7, 'LAB-002-T0', 2, 'ALT', 'ALT (SGPT)', 'liver_kidney', 52.0000, NULL, 'U/L', 52.0000, 'U/L', 7.0000, 35.0000, 'IFCC', 'direct', 'verified', 'high', 'T0', '2026-09-10', '2026-12-10 14:50:13');
INSERT INTO `eterna_observations` VALUES (22, 'ET-DEMO-002', 7, 'LAB-002-T0', 2, 'AST', 'AST (SGOT)', 'liver_kidney', 38.0000, NULL, 'U/L', 38.0000, 'U/L', 8.0000, 33.0000, 'IFCC', 'direct', 'verified', 'high', 'T0', '2026-09-10', '2026-12-10 14:50:13');
INSERT INTO `eterna_observations` VALUES (23, 'ET-DEMO-002', 7, 'LAB-002-T0', 2, 'VIT_D_25OH', '25-OH Vitamin D', 'redox_genomic', 19.0000, NULL, 'ng/mL', 19.0000, 'ng/mL', 30.0000, 100.0000, 'CLIA', 'direct', 'verified', 'low', 'T0', '2026-09-10', '2026-12-10 14:50:13');
INSERT INTO `eterna_observations` VALUES (24, 'ET-DEMO-002', 7, 'LAB-002-T0', 3, 'ESTRADIOL', 'Estradiol (E2)', 'womens_health', 28.0000, NULL, 'pg/mL', 28.0000, 'pg/mL', 30.0000, 400.0000, 'ECLIA', 'direct', 'verified', 'low', 'T0', '2026-09-10', '2026-12-10 14:50:13');
INSERT INTO `eterna_observations` VALUES (25, 'ET-DEMO-002', 8, 'LAB-002-T3', 1, 'HBA1C', 'HbA1c', 'metabolic_cv', 5.7000, NULL, '%', 5.7000, '%', 4.0000, 5.6000, 'HPLC', 'direct', 'verified', 'high', 'T+3 tháng', '2026-12-08', '2026-12-10 14:50:13');
INSERT INTO `eterna_observations` VALUES (26, 'ET-DEMO-002', 8, 'LAB-002-T3', 1, 'GLUCOSE', 'Glucose đói', 'metabolic_cv', 5.3000, NULL, 'mmol/L', 5.3000, 'mmol/L', 3.9000, 5.5000, 'Hexokinase', 'direct', 'verified', 'normal', 'T+3 tháng', '2026-12-08', '2026-12-10 14:50:13');
INSERT INTO `eterna_observations` VALUES (27, 'ET-DEMO-002', 8, 'LAB-002-T3', 1, 'LDL_C', 'LDL-Cholesterol', 'metabolic_cv', 3.4000, NULL, 'mmol/L', 3.4000, 'mmol/L', 0.0000, 2.6000, 'Direct Enzymatic', 'direct', 'verified', 'high', 'T+3 tháng', '2026-12-08', '2026-12-10 14:50:13');
INSERT INTO `eterna_observations` VALUES (28, 'ET-DEMO-002', 8, 'LAB-002-T3', 2, 'ALT', 'ALT (SGPT)', 'liver_kidney', 64.0000, NULL, 'U/L', 64.0000, 'U/L', 7.0000, 35.0000, 'IFCC', 'direct', 'verified', 'high', 'T+3 tháng', '2026-12-08', '2026-12-10 14:50:13');
INSERT INTO `eterna_observations` VALUES (29, 'ET-DEMO-002', 8, 'LAB-002-T3', 2, 'AST', 'AST (SGOT)', 'liver_kidney', 41.0000, NULL, 'U/L', 41.0000, 'U/L', 8.0000, 33.0000, 'IFCC', 'direct', 'verified', 'high', 'T+3 tháng', '2026-12-08', '2026-12-10 14:50:13');
INSERT INTO `eterna_observations` VALUES (30, 'ET-DEMO-002', 8, 'LAB-002-T3', 2, 'VIT_D_25OH', '25-OH Vitamin D', 'redox_genomic', 22.0000, NULL, 'ng/mL', 22.0000, 'ng/mL', 30.0000, 100.0000, 'CLIA', 'direct', 'verified', 'low', 'T+3 tháng', '2026-12-08', '2026-12-10 14:50:13');
INSERT INTO `eterna_observations` VALUES (31, 'ET-DEMO-002', 8, 'LAB-002-T3', 3, 'ESTRADIOL', 'Estradiol (E2)', 'womens_health', 24.0000, NULL, 'pg/mL', 24.0000, 'pg/mL', 30.0000, 400.0000, 'ECLIA', 'direct', 'verified', 'low', 'T+3 tháng', '2026-12-08', '2026-12-10 14:50:13');

-- ----------------------------
-- Table structure for eterna_source_documents
-- ----------------------------
DROP TABLE IF EXISTS `eterna_source_documents`;
CREATE TABLE `eterna_source_documents`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `csource_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'VD: LAB-DEMO-01, IMG-DEMO-01',
  `cmember_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cdoc_type` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'lab, prescription, imaging, bia, treatment_log, epigenetic',
  `ctitle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cfile_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cfile_mime` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'application/pdf',
  `cfile_hash` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT 'Hash chống trùng & bất biến',
  `cdrive_file_id` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cparse_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'parsed' COMMENT 'parsed, pending_review, unreadable',
  `creview_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `dobserved_at` date NULL DEFAULT NULL,
  `ddate01` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  UNIQUE INDEX `uk_source_id`(`csource_id` ASC) USING BTREE,
  INDEX `idx_doc_member`(`cmember_code` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 10 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_source_documents
-- ----------------------------
INSERT INTO `eterna_source_documents` VALUES (1, 'LAB-DEMO-01', 'ET-DEMO-001', 'lab', 'Xét nghiệm tổng quát T0 (Baseline)', 'ET-DEMO-001_Lab_T0.pdf', 'application/pdf', 'sha256_demo_t0_001', NULL, 'parsed', 'Đã đối chiếu file gốc', '2026-09-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_source_documents` VALUES (2, 'LAB-DEMO-02', 'ET-DEMO-001', 'lab', 'Xét nghiệm theo dõi T+3 tháng', 'ET-DEMO-001_Lab_T3M.pdf', 'application/pdf', 'sha256_demo_t3_002', NULL, 'pending_review', 'HbA1c 8.1% cần bác sĩ rà soát xu hướng', '2026-12-05', '2026-12-10 11:38:51');
INSERT INTO `eterna_source_documents` VALUES (3, 'RX-DEMO-01', 'ET-DEMO-001', 'prescription', 'Toa thuốc lịch sử (Semaglutide uống)', 'ET-DEMO-001_Rx_History.pdf', 'application/pdf', 'sha256_demo_rx_003', NULL, 'pending_review', 'Ghi chú uống sau ăn - mâu thuẫn hướng dẫn sản phẩm, cần xác nhận thuốc hiện dùng', '2026-08-20', '2026-12-10 11:38:51');
INSERT INTO `eterna_source_documents` VALUES (4, 'EPI-DEMO-01', 'ET-DEMO-001', 'epigenetic', 'Báo cáo biểu sinh TruAge / TruHealth (Cũ)', 'ET-DEMO-001_TruHealth_Old.pdf', 'application/pdf', 'sha256_demo_epi_004', NULL, 'parsed', 'Chứa chỉ số dự báo (prediction), không đồng nhất xét nghiệm trực tiếp', '2026-06-15', '2026-12-10 11:38:51');
INSERT INTO `eterna_source_documents` VALUES (5, 'TPE-DEMO-01', 'ET-DEMO-001', 'treatment_log', 'Checklist chuẩn bị TPE (Thiếu biên bản thực hiện)', 'ET-DEMO-001_TPE_Checklist.pdf', 'application/pdf', 'sha256_demo_tpe_005', NULL, 'pending_review', 'Có checklist nhưng thiếu biên bản hoàn thành thủ thuật', '2026-11-28', '2026-12-10 11:38:51');
INSERT INTO `eterna_source_documents` VALUES (6, 'IMG-DEMO-01', 'ET-DEMO-001', 'imaging', 'Scan MRI/CT/DEXA (Ảnh scan mờ)', 'ET-DEMO-001_DEXA_Scan.jpg', 'image/jpeg', 'sha256_demo_img_006', NULL, 'unreadable', 'File scan mờ không đọc được tự động; yêu cầu nhân viên nhập kết luận xác minh của bác sĩ', '2026-11-30', '2026-12-10 11:38:51');
INSERT INTO `eterna_source_documents` VALUES (7, 'LAB-002-T0', 'ET-DEMO-002', 'lab', 'Xét nghiệm tổng quát & Nội tiết T0', 'ET-DEMO-002_Lab_T0.pdf', 'application/pdf', 'sha256_demo002_t0', NULL, 'parsed', 'Đã đối chiếu hồ sơ gốc', '2026-09-10', '2026-12-10 14:50:13');
INSERT INTO `eterna_source_documents` VALUES (8, 'LAB-002-T3', 'ET-DEMO-002', 'lab', 'Xét nghiệm theo dõi gan - mỡ máu T+3 tháng', 'ET-DEMO-002_Lab_T3M.pdf', 'application/pdf', 'sha256_demo002_t3', NULL, 'parsed', 'ALT tăng nhẹ 52 -> 64 U/L, cần bác sĩ theo dõi khi dùng Statin', '2026-12-08', '2026-12-10 14:50:13');
INSERT INTO `eterna_source_documents` VALUES (9, 'BIA-002-01', 'ET-DEMO-002', 'bia', 'Phân tích thành phần cơ thể InBody 770', 'ET-DEMO-002_BIA_Dec2026.pdf', 'application/pdf', 'sha256_demo002_bia', NULL, 'parsed', 'Tỷ lệ mỡ cơ thể 31.5%, khối cơ xương bình thường', '2026-12-08', '2026-12-10 14:50:13');

-- ----------------------------
-- Table structure for eterna_tconfig
-- ----------------------------
DROP TABLE IF EXISTS `eterna_tconfig`;
CREATE TABLE `eterna_tconfig`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cname` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cvalue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cnote` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `nstatus` tinyint(1) NOT NULL DEFAULT 1,
  `ddate01` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  UNIQUE INDEX `uk_config_code`(`ccode` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_tconfig
-- ----------------------------
INSERT INTO `eterna_tconfig` VALUES (1, 'ai_gateway_mode', 'Chế độ AI Gateway', 'mock_adapter', 'mock_adapter | medgemma_http | disabled', 1, '2026-12-10 11:38:51');
INSERT INTO `eterna_tconfig` VALUES (2, 'ai_gateway_endpoint', 'Endpoint MedGemma Adapter', 'http://127.0.0.1:8000/api/v1', 'URL FastAPI AI Gateway khi có GPU server', 1, '2026-12-10 11:38:51');
INSERT INTO `eterna_tconfig` VALUES (3, 'ai_model_version', 'Phiên bản Model', 'medgemma-2-e4b-mock-v1.0', 'Ghi nhận vào AuditEvent', 1, '2026-12-10 11:38:51');
INSERT INTO `eterna_tconfig` VALUES (4, 'ruleset_version', 'Phiên bản Clinical Rules Engine', 'eterna-rules-v1.0-20261210', 'Bộ quy tắc xác định do chuyên môn phê duyệt', 1, '2026-12-10 11:38:51');

-- ----------------------------
-- Table structure for eterna_tmember
-- ----------------------------
DROP TABLE IF EXISTS `eterna_tmember`;
CREATE TABLE `eterna_tmember`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Mã định danh duy nhất (VD: ET-DEMO-001)',
  `cname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tên hiển thị hoặc mã khử định danh',
  `nbirth_year` int NULL DEFAULT NULL,
  `cgender` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `ctenant` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ETERNA_PMH' COMMENT 'Tách tenant/cơ sở',
  `cgroup` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'Longevity Member',
  `nprimary_doctor_id` int NULL DEFAULT 1,
  `callergies` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cchronic_conditions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cgoal_summary` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `nrisk_tier` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'yellow' COMMENT 'red, yellow, green, gray',
  `nis_demo` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1: Ca giả lập / khử định danh',
  `nstatus` tinyint(1) NOT NULL DEFAULT 1,
  `ddate01` datetime NULL DEFAULT current_timestamp,
  `ddate02` datetime NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`nid`) USING BTREE,
  UNIQUE INDEX `uk_member_code`(`ccode` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_tmember
-- ----------------------------
INSERT INTO `eterna_tmember` VALUES (1, 'ET-DEMO-001', 'Thành viên Demo #001 (Khử định danh)', 1978, 'Nam', 'ETERNA_PMH', 'Longevity Executive', 1, 'Chưa ghi nhận dị ứng thuốc', 'Rối loạn chuyển hóa glucose, theo dõi tim mạch - thận', 'Kiểm soát HbA1c < 7.0%, bảo tồn khối cơ, an toàn thủ thuật TPE', 'red', 1, 1, '2026-12-10 11:38:51', NULL);
INSERT INTO `eterna_tmember` VALUES (2, 'ET-DEMO-002', 'Thành viên Demo #002 (Khử định danh)', 1983, 'Nữ', 'ETERNA_PMH', 'Longevity Premium', 1, 'Dị ứng hải sản nhẹ (nổi mề đay)', 'Rối loạn lipid máu, gan nhiễm mỡ độ 1, rối loạn giấc ngủ tiền mãn kinh', 'Đưa LDL-C < 2.6 mmol/L, hạ men gan ALT về < 40 U/L và ổn định giấc ngủ', 'yellow', 1, 1, '2026-12-10 14:50:13', NULL);

-- ----------------------------
-- Table structure for eterna_tuser
-- ----------------------------
DROP TABLE IF EXISTS `eterna_tuser`;
CREATE TABLE `eterna_tuser`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cuserid` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cpassword` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cemail` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `cname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `crole` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'doctor' COMMENT 'doctor, coordinator, nurse, admin',
  `cisadmin` tinyint(1) NOT NULL DEFAULT 0,
  `cstatus` tinyint(1) NOT NULL DEFAULT 1,
  `dlast_login` datetime NULL DEFAULT NULL,
  `ddate01` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  UNIQUE INDEX `uk_userid`(`cuserid` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_tuser
-- ----------------------------
INSERT INTO `eterna_tuser` VALUES (1, 'BS-001', 'bs.quang', '7986297c322de4801f35cdee4298ba1ae94d5700c77ebab7bde9d4274ab6970c', 'bs.quang@eterna.qcare.vn', 'Bác sĩ Lê Minh Quang', 'doctor', 0, 1, '2026-12-10 09:23:36', '2026-12-10 11:38:51');
INSERT INTO `eterna_tuser` VALUES (2, 'DP-001', 'dp.lan', '7986297c322de4801f35cdee4298ba1ae94d5700c77ebab7bde9d4274ab6970c', 'dp.lan@eterna.qcare.vn', 'Trần Ngọc Lan (Điều phối)', 'coordinator', 0, 1, '2026-12-10 08:30:34', '2026-12-10 11:38:51');
INSERT INTO `eterna_tuser` VALUES (3, 'DD-001', 'dd.hung', '7986297c322de4801f35cdee4298ba1ae94d5700c77ebab7bde9d4274ab6970c', 'dd.hung@eterna.qcare.vn', 'Lê Quốc Hùng (Điều dưỡng/KTV)', 'nurse', 0, 1, NULL, '2026-12-10 11:38:51');
INSERT INTO `eterna_tuser` VALUES (4, 'AD-001', 'admin', '7986297c322de4801f35cdee4298ba1ae94d5700c77ebab7bde9d4274ab6970c', 'it@eterna.qcare.vn', 'Quản trị ETERNA IT', 'admin', 1, 1, NULL, '2026-12-10 11:38:51');

-- ----------------------------
-- Table structure for eterna_tuser_type
-- ----------------------------
DROP TABLE IF EXISTS `eterna_tuser_type`;
CREATE TABLE `eterna_tuser_type`  (
  `nid` int NOT NULL AUTO_INCREMENT,
  `ccode` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'doctor, coordinator, nurse, admin',
  `cuser_type` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ccan_approve_clinical` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1: Chi bac si duoc duyet lam sang',
  `cnote` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `ddate01` datetime NULL DEFAULT current_timestamp,
  PRIMARY KEY (`nid`) USING BTREE,
  UNIQUE INDEX `uk_user_type_code`(`ccode` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of eterna_tuser_type
-- ----------------------------
INSERT INTO `eterna_tuser_type` VALUES (1, 'doctor', 'Bác sĩ chuyên môn', 1, 'Duyệt đánh giá, chỉ định kiểm tra, khóa kế hoạch can thiệp', '2026-12-10 11:38:51');
INSERT INTO `eterna_tuser_type` VALUES (2, 'coordinator', 'Điều phối viên', 0, 'Quản lý lịch hẹn, liên hệ thành viên, theo dõi worklist', '2026-12-10 11:38:51');
INSERT INTO `eterna_tuser_type` VALUES (3, 'nurse', 'Điều dưỡng / Kỹ thuật viên', 0, 'Nhập/xác minh dữ liệu, thực hiện thủ thuật trong phạm vi quyền', '2026-12-10 11:38:51');
INSERT INTO `eterna_tuser_type` VALUES (4, 'admin', 'Quản trị hệ thống', 0, 'Cấu hình và phân quyền, không mặc định quyền duyệt lâm sàng', '2026-12-10 11:38:51');

SET FOREIGN_KEY_CHECKS = 1;
