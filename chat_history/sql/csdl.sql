-- phpMyAdmin SQL Dump
-- version 4.9.11
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 10, 2026 at 11:07 AM
-- Server version: 10.5.29-MariaDB
-- PHP Version: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `demo`
--

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tarticle`
--

CREATE TABLE `gon_khoe_tarticle` (
  `nid` int(11) NOT NULL,
  `nid_type` int(11) DEFAULT NULL,
  `ctitle` varchar(500) DEFAULT NULL,
  `ctag` varchar(400) NOT NULL,
  `eng_ctitle` varchar(500) DEFAULT NULL,
  `alwcmt` char(1) DEFAULT NULL,
  `cshort_content` text DEFAULT NULL,
  `eng_cshort_content` text DEFAULT NULL,
  `ccontent` text DEFAULT NULL,
  `eng_ccontent` text DEFAULT NULL,
  `cimage_thumb` varchar(200) DEFAULT NULL,
  `ctype` char(1) DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cishome` char(1) DEFAULT NULL,
  `cno_delete` int(11) DEFAULT NULL,
  `cindex` char(4) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL,
  `dtime02` time DEFAULT NULL,
  `dtime01` time DEFAULT NULL,
  `cproduct` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tbanner_images`
--

CREATE TABLE `gon_khoe_tbanner_images` (
  `nid` int(11) NOT NULL,
  `ccode` varchar(50) DEFAULT NULL,
  `cbanner_images` varchar(250) DEFAULT NULL,
  `ctag` varchar(500) DEFAULT NULL,
  `cimage` varchar(100) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cindex` char(4) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL,
  `cview` varchar(100) DEFAULT NULL,
  `nid_loc_banner` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tbooking`
--

CREATE TABLE `gon_khoe_tbooking` (
  `nid` int(11) NOT NULL,
  `cfullname` varchar(250) DEFAULT NULL COMMENT 'Họ tên khách hàng / bệnh nhân',
  `cphone` varchar(20) DEFAULT NULL COMMENT 'Số điện thoại',
  `cemail` varchar(150) DEFAULT NULL COMMENT 'Email / Năm sinh & Giới tính',
  `cpackage` varchar(100) DEFAULT NULL COMMENT 'Mã gói (FAST_TRACK, check, gon3, gon5, gon10, medical, keep)',
  `nheight` int(11) DEFAULT NULL COMMENT 'Chiều cao (cm)',
  `fweight` float(5,1) DEFAULT NULL COMMENT 'Cân nặng (kg)',
  `fbmi` float(4,1) DEFAULT NULL COMMENT 'Chỉ số BMI',
  `fbmr` int(11) DEFAULT NULL COMMENT 'Chỉ số BMR (kcal)',
  `ftdee` int(11) DEFAULT NULL COMMENT 'Chỉ số TDEE (kcal)',
  `cgoal` varchar(255) DEFAULT NULL COMMENT 'Mục tiêu giảm kg / can thiệp',
  `cnote` text DEFAULT NULL COMMENT 'Ghi chú / Toàn bộ hồ sơ tiền sử bệnh nhân kê khai',
  `nstatus` int(11) DEFAULT 0 COMMENT '0: Mới tiếp nhận, 1: Bác sĩ đã xem, 2: Đã tư vấn, 3: Đã hẹn khám, 4: Hủy',
  `ddate01` datetime DEFAULT current_timestamp() COMMENT 'Ngày giờ gửi hồ sơ',
  `cip` varchar(50) DEFAULT NULL COMMENT 'IP khách hàng / bệnh nhân'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tbrand_products`
--

CREATE TABLE `gon_khoe_tbrand_products` (
  `nid` int(11) NOT NULL,
  `nid_material_products` int(11) DEFAULT NULL,
  `nid_cat_products` int(11) DEFAULT NULL,
  `ccode` varchar(50) DEFAULT NULL,
  `cbrand_products` varchar(250) DEFAULT NULL,
  `ctag` varchar(500) DEFAULT NULL,
  `cimage` varchar(100) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cindex` int(11) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL,
  `cbanner` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tcat_news`
--

CREATE TABLE `gon_khoe_tcat_news` (
  `nid` int(11) NOT NULL,
  `nid_section_news` int(11) DEFAULT NULL,
  `ccode` varchar(50) DEFAULT NULL,
  `ccat_news` varchar(250) DEFAULT NULL,
  `ctag` varchar(500) DEFAULT NULL,
  `nspecial` char(4) DEFAULT NULL,
  `cimage` varchar(100) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cindex` char(4) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tcat_package`
--

CREATE TABLE `gon_khoe_tcat_package` (
  `nid` int(11) NOT NULL,
  `nid_material_products` int(11) DEFAULT NULL,
  `ccode` varchar(50) DEFAULT NULL,
  `ccat_package` varchar(250) DEFAULT NULL,
  `eng_ccat_package` varchar(250) DEFAULT NULL,
  `ctag` varchar(500) DEFAULT NULL,
  `cimage` varchar(100) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cindex` int(11) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL,
  `cproduct_fb` varchar(250) DEFAULT NULL,
  `nspecial` char(1) DEFAULT NULL,
  `cbanner1` varchar(200) DEFAULT NULL,
  `cbanner2` varchar(200) DEFAULT NULL,
  `cbanner3` varchar(200) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tcat_product`
--

CREATE TABLE `gon_khoe_tcat_product` (
  `nid` int(11) NOT NULL,
  `ccat_products` varchar(255) NOT NULL COMMENT 'Tên nhóm DV/SP (vd: YONG HEE, Thẻ liệu trình, Triệt lông, Chăm sóc da...)',
  `ccode` varchar(50) DEFAULT NULL COMMENT 'Mã nhóm DV/SP (nếu có)',
  `nstatus` int(11) NOT NULL DEFAULT 1 COMMENT '1: Hoạt động, 0: Tạm ngưng',
  `ddate01` datetime DEFAULT current_timestamp() COMMENT 'Ngày tạo',
  `cnote` text DEFAULT NULL COMMENT 'Ghi chú'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Danh mục Nhóm Dịch Vụ / Sản Phẩm Gọn Khỏe' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tcat_products`
--

CREATE TABLE `gon_khoe_tcat_products` (
  `nid` int(11) NOT NULL,
  `nid_material_products` int(11) DEFAULT NULL,
  `ccode` varchar(50) DEFAULT NULL,
  `ccat_products` varchar(250) DEFAULT NULL,
  `eng_ccat_products` varchar(250) DEFAULT NULL,
  `ctag` varchar(500) DEFAULT NULL,
  `cimage` varchar(100) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cindex` int(11) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL,
  `cproduct_fb` varchar(250) DEFAULT NULL,
  `nspecial` char(1) DEFAULT NULL,
  `cbanner1` varchar(200) DEFAULT NULL,
  `cbanner2` varchar(200) DEFAULT NULL,
  `cbanner3` varchar(200) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tcheck_events`
--

CREATE TABLE `gon_khoe_tcheck_events` (
  `nid` int(11) NOT NULL,
  `cintake_id` varchar(64) DEFAULT NULL COMMENT 'Mã phiên hồ sơ hợp nhất (không chứa PII)',
  `cevent_name` varchar(50) NOT NULL COMMENT 'open, start, section_complete, result_viewed, submit_attempt, submit_success, submit_failure',
  `cstep` varchar(50) DEFAULT NULL COMMENT 'Bước hoặc phân đoạn tương ứng',
  `ctriage_color` varchar(20) DEFAULT NULL COMMENT 'Màu phân loại (nếu ở bước kết quả)',
  `cutm_source` varchar(150) DEFAULT NULL COMMENT 'Nguồn traffic / UTM',
  `cmeta_json` text DEFAULT NULL COMMENT 'Metadata ẩn danh phục vụ thống kê chuyển đổi',
  `ddate01` datetime DEFAULT current_timestamp(),
  `cip_hash` varchar(64) DEFAULT NULL COMMENT 'Hash ẩn danh IP'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Nhật ký sự kiện ẩn danh CHECK 5 phút & CHECK Plus' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tcheck_rulesets`
--

CREATE TABLE `gon_khoe_tcheck_rulesets` (
  `nid` int(11) NOT NULL,
  `cruleset_version` varchar(50) NOT NULL,
  `cform_version` varchar(50) DEFAULT 'check_plus_v1.1',
  `cconsent_version` varchar(50) DEFAULT 'consent_v1.0_20261031',
  `ctitle` varchar(255) DEFAULT NULL,
  `cconfig_json` longtext DEFAULT NULL,
  `nis_active` tinyint(1) DEFAULT 1,
  `ddate01` datetime DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tcolor`
--

CREATE TABLE `gon_khoe_tcolor` (
  `nid` int(11) NOT NULL,
  `nid_product` int(11) DEFAULT NULL,
  `cname` varchar(200) DEFAULT NULL,
  `fprice` float(12,0) DEFAULT NULL,
  `fprice_sale` float(12,0) DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cindex` int(11) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL,
  `ccode_color` varchar(50) DEFAULT NULL,
  `cdescription` text DEFAULT NULL,
  `nremain` int(11) DEFAULT NULL,
  `cbarcode` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tconfig`
--

CREATE TABLE `gon_khoe_tconfig` (
  `nid` int(11) NOT NULL,
  `ccode` varchar(50) DEFAULT NULL,
  `cname` varchar(50) DEFAULT NULL,
  `cvalue` varchar(500) DEFAULT NULL,
  `cnote` varchar(25) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` datetime DEFAULT NULL,
  `ddate02` datetime DEFAULT NULL,
  `cimage` varchar(500) DEFAULT NULL,
  `nstatus` int(11) DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tcookie`
--

CREATE TABLE `gon_khoe_tcookie` (
  `nid` int(11) NOT NULL,
  `cid_session` varchar(50) DEFAULT NULL,
  `nid_user` int(11) DEFAULT NULL,
  `ckey` varchar(100) DEFAULT NULL,
  `cvalue` varchar(250) DEFAULT NULL,
  `cstatus` char(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tcustomer`
--

CREATE TABLE `gon_khoe_tcustomer` (
  `nid` int(11) NOT NULL,
  `cname` varchar(100) DEFAULT NULL,
  `ccode` varchar(100) DEFAULT NULL,
  `ccode_group` varchar(100) DEFAULT NULL,
  `cap_dung_uu_dai` varchar(100) DEFAULT NULL,
  `cemail` varchar(200) DEFAULT NULL,
  `cphone` varchar(100) DEFAULT NULL,
  `cngay_sinh` varchar(200) DEFAULT NULL,
  `cgender` varchar(50) DEFAULT NULL,
  `cwebsite` varchar(100) DEFAULT NULL,
  `cimage` varchar(500) DEFAULT NULL,
  `cma_so_thue` varchar(100) DEFAULT NULL,
  `cnote` varchar(150) DEFAULT NULL,
  `caddress` varchar(250) DEFAULT NULL,
  `nstatus` char(1) DEFAULT '1',
  `ddate01` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `ddate02` datetime NOT NULL DEFAULT '1977-01-01 00:00:00'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tfast_track`
--

CREATE TABLE `gon_khoe_tfast_track` (
  `nid` int(11) NOT NULL,
  `cintake_id` varchar(64) DEFAULT NULL COMMENT 'Mã định danh hồ sơ hợp nhất CHECK 5 phút -> CHECK Plus',
  `cfullname` varchar(250) NOT NULL COMMENT 'Họ và tên bệnh nhân',
  `cphone` varchar(20) NOT NULL COMMENT 'Số điện thoại liên hệ',
  `cgender` varchar(20) DEFAULT NULL COMMENT 'Giới tính (Nam, Nữ, Khác)',
  `nbirth_year` int(11) DEFAULT NULL COMMENT 'Năm sinh',
  `nheight` float(5,1) DEFAULT NULL,
  `fweight` float(5,1) DEFAULT NULL COMMENT 'Cân nặng (kg)',
  `fbmi` float(4,1) DEFAULT NULL COMMENT 'Chỉ số BMI định hướng',
  `fwaist` float(5,1) DEFAULT NULL COMMENT 'Vòng eo (cm)',
  `ctarget_kg` varchar(50) DEFAULT NULL COMMENT 'Mức giảm kg mong muốn',
  `cconditions` text DEFAULT NULL COMMENT 'Tiền sử bệnh lý nền đã chọn',
  `cconditions_other` varchar(500) DEFAULT NULL COMMENT 'Bệnh lý nền khác ghi chú thêm',
  `cred_flags` text DEFAULT NULL COMMENT 'Dấu hiệu cảnh báo cấp cứu đã chọn',
  `cmedications` text DEFAULT NULL COMMENT 'Thuốc hoặc TPCN đang điều trị hàng ngày & liều',
  `callergies` text DEFAULT NULL COMMENT 'Tiền sử dị ứng thuốc và thực phẩm & phản ứng',
  `cpast_treatment` text DEFAULT NULL COMMENT 'Phương pháp giảm cân đã thử & tác dụng phụ',
  `cfamily_history` text DEFAULT NULL COMMENT 'Tiền sử gia đình',
  `clifestyle_json` text DEFAULT NULL COMMENT 'Vận động, giấc ngủ, hút thuốc, rượu bia',
  `clab_results` text DEFAULT NULL COMMENT 'Kết quả xét nghiệm gần đây',
  `dlab_date` varchar(30) DEFAULT NULL COMMENT 'Ngày xét nghiệm gần nhất',
  `cgoals` varchar(500) DEFAULT NULL COMMENT 'Mục tiêu chăm sóc sức khỏe của bệnh nhân',
  `cobstacle` varchar(500) DEFAULT NULL COMMENT 'Khó khăn lớn nhất khi giảm cân',
  `cnote` text DEFAULT NULL COMMENT 'Ghi chú / Thông tin khác muốn báo Bác sĩ',
  `ctriage_color` varchar(20) DEFAULT NULL COMMENT 'Phân loại 4 màu: RED, ORANGE, YELLOW, GREEN, INCOMPLETE',
  `ctriage_reasons` text DEFAULT NULL COMMENT 'Lý do phân loại màu',
  `crecommended_pkgs` varchar(255) DEFAULT NULL COMMENT 'Tối đa 2 gói gợi ý để tìm hiểu',
  `cform_version` varchar(30) DEFAULT 'check_plus_v1.1' COMMENT 'Phiên bản biểu mẫu',
  `cruleset_version` varchar(30) DEFAULT 'ruleset_v1.0_20261031' COMMENT 'Phiên bản bộ quy tắc phân loại',
  `cconsent_version` varchar(30) DEFAULT 'consent_v1.0_20261031' COMMENT 'Phiên bản đồng ý xử lý dữ liệu',
  `nconsent` tinyint(1) DEFAULT 1 COMMENT '1: Đã đồng ý xử lý dữ liệu y tế',
  `cpatient_entered_json` longtext DEFAULT NULL COMMENT 'Dữ liệu do bệnh nhân tự khai (patient_entered)',
  `ccalculated_json` text DEFAULT NULL COMMENT 'Dữ liệu hệ thống tính (calculated)',
  `cclinician_verified_json` text DEFAULT NULL COMMENT 'Dữ liệu bác sĩ xác minh (clinician_verified)',
  `cutm_source` varchar(150) DEFAULT NULL COMMENT 'Nguồn traffic / UTM',
  `crequest_hash` varchar(64) DEFAULT NULL COMMENT 'Hash chống gửi trùng',
  `cdoctor_note` text DEFAULT NULL COMMENT 'Ghi chú / Đánh giá nội bộ của Bác sĩ',
  `nstatus` int(11) DEFAULT 0 COMMENT '0: Mới tiếp nhận, 1: Đã liên hệ, 2: Bác sĩ khám 1:1, 3: Đã lên phác đồ, 4: Hủy',
  `ddate01` datetime DEFAULT current_timestamp() COMMENT 'Ngày giờ gửi hồ sơ',
  `cip` varchar(50) DEFAULT NULL COMMENT 'Địa chỉ IP bệnh nhân'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Hồ sơ GỌN KHỎE CHECK Plus – Sàng lọc & Hồ sơ sức khỏe' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tfunction`
--

CREATE TABLE `gon_khoe_tfunction` (
  `nid` int(11) NOT NULL,
  `cfunction` varchar(150) DEFAULT NULL,
  `cnote` varchar(150) DEFAULT NULL,
  `cdel` char(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tgallery_detail`
--

CREATE TABLE `gon_khoe_tgallery_detail` (
  `nid` int(11) NOT NULL,
  `nid_product` int(11) DEFAULT NULL,
  `cgallery_detail` varchar(250) DEFAULT NULL,
  `cimage_full` varchar(250) DEFAULT NULL,
  `cimage_thumb` varchar(250) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `nstatus` char(1) DEFAULT '1',
  `nindex` char(4) DEFAULT NULL,
  `ctag` varchar(200) DEFAULT NULL,
  `ddate01` datetime DEFAULT '1977-01-01 00:00:00',
  `ddate02` datetime DEFAULT '1977-01-01 00:00:00',
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tguest_online`
--

CREATE TABLE `gon_khoe_tguest_online` (
  `nid` int(11) NOT NULL,
  `csession_id` char(100) DEFAULT NULL,
  `ctime_log` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=FIXED;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tlocations`
--

CREATE TABLE `gon_khoe_tlocations` (
  `nid` int(11) NOT NULL,
  `clocation_type` varchar(20) NOT NULL DEFAULT 'gym',
  `cslug` varchar(120) NOT NULL,
  `cname` varchar(200) NOT NULL,
  `cpublic_label` varchar(120) DEFAULT NULL,
  `ch1_title` varchar(255) NOT NULL,
  `cshort_desc` text DEFAULT NULL,
  `cdescription` text DEFAULT NULL,
  `cimage` varchar(255) DEFAULT NULL,
  `cimage_alt` varchar(255) DEFAULT NULL,
  `caddress` varchar(300) DEFAULT NULL,
  `cmap_url` varchar(500) DEFAULT NULL,
  `cmap_embed` text DEFAULT NULL,
  `cworking_hours` varchar(255) DEFAULT NULL,
  `ccontact_name` varchar(150) DEFAULT NULL,
  `ccontact_phone` varchar(50) DEFAULT NULL,
  `cfaq_json` text DEFAULT NULL,
  `cservices_json` text DEFAULT NULL,
  `ccheck_src` varchar(60) DEFAULT NULL,
  `ccta_booking_label` varchar(120) DEFAULT NULL,
  `cstatus` varchar(20) NOT NULL DEFAULT 'demo',
  `nallow_booking` tinyint(1) NOT NULL DEFAULT 0,
  `norder` int(11) NOT NULL DEFAULT 0,
  `ddate01` datetime NOT NULL DEFAULT current_timestamp(),
  `ddate02` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tlocation_banner`
--

CREATE TABLE `gon_khoe_tlocation_banner` (
  `nid` int(11) NOT NULL,
  `ccode` varchar(250) DEFAULT NULL,
  `cname` varchar(250) DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cindex` char(4) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tlocation_bookings`
--

CREATE TABLE `gon_khoe_tlocation_bookings` (
  `nid` int(11) NOT NULL,
  `clocation_slug` varchar(120) NOT NULL,
  `cservice_code` varchar(80) NOT NULL,
  `cfullname` varchar(150) NOT NULL,
  `cphone` varchar(30) NOT NULL,
  `cpreferred_date` varchar(30) DEFAULT NULL,
  `cpreferred_slot` varchar(50) DEFAULT NULL,
  `cnote` varchar(500) DEFAULT NULL,
  `nstatus` tinyint(4) NOT NULL DEFAULT 0,
  `ddate01` datetime NOT NULL DEFAULT current_timestamp(),
  `ddate02` datetime DEFAULT NULL,
  `cip` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tmaterial_products`
--

CREATE TABLE `gon_khoe_tmaterial_products` (
  `nid` int(11) NOT NULL,
  `ccode` varchar(50) DEFAULT NULL,
  `cmaterial_products` varchar(250) DEFAULT NULL,
  `eng_cmaterial_products` varchar(250) DEFAULT NULL,
  `ctag` varchar(500) DEFAULT NULL,
  `cimage` varchar(100) DEFAULT NULL,
  `cimage_365` varchar(100) NOT NULL,
  `cicon` varchar(100) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `cnote_365` text DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `nspecial` int(11) DEFAULT NULL,
  `cindex` char(4) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL,
  `cproduct_fb` varchar(250) DEFAULT NULL,
  `cbanner1` varchar(250) DEFAULT NULL,
  `cbanner2` varchar(250) DEFAULT NULL,
  `cbanner3` varchar(250) DEFAULT NULL,
  `clink_banner1` varchar(250) DEFAULT NULL,
  `clink_banner2` varchar(250) DEFAULT NULL,
  `clink_banner3` varchar(250) DEFAULT NULL,
  `nid_group` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tmember`
--

CREATE TABLE `gon_khoe_tmember` (
  `nid` int(11) NOT NULL,
  `cname` varchar(255) DEFAULT NULL COMMENT 'Tên khách hàng',
  `ccode` varchar(50) DEFAULT NULL COMMENT 'Mã khách hàng',
  `ccode2` varchar(50) DEFAULT NULL COMMENT 'Mã khách hàng 2',
  `cbirthday` varchar(50) DEFAULT NULL COMMENT 'Ngày sinh',
  `cgender` varchar(20) DEFAULT NULL COMMENT 'Giới tính',
  `cemail` varchar(150) DEFAULT NULL COMMENT 'Email',
  `cphone` varchar(100) DEFAULT NULL COMMENT 'Số điện thoại',
  `djoin_date` datetime DEFAULT NULL COMMENT 'Ngày tham gia',
  `cgroup` varchar(100) DEFAULT NULL COMMENT 'Nhóm khách hàng',
  `csource` varchar(150) DEFAULT NULL COMMENT 'Nguồn khách hàng',
  `cbranch` varchar(150) DEFAULT NULL COMMENT 'Chi nhánh',
  `cnote` text DEFAULT NULL COMMENT 'Ghi chú',
  `nstatus` int(11) NOT NULL DEFAULT 1 COMMENT '1: Hoạt động, 0: Tạm ngưng',
  `ddate01` datetime DEFAULT current_timestamp() COMMENT 'Ngày tạo',
  `ddate02` datetime DEFAULT NULL COMMENT 'Ngày cập nhật'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Danh sách khách hàng thành viên Gọn Khỏe' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tmenu`
--

CREATE TABLE `gon_khoe_tmenu` (
  `nid` int(11) NOT NULL,
  `nid_parent` int(11) NOT NULL,
  `cmenu` varchar(50) NOT NULL,
  `cicon_name` varchar(100) DEFAULT NULL,
  `cnode` char(1) DEFAULT NULL,
  `csystem` char(1) DEFAULT '1',
  `nid_function` int(11) DEFAULT NULL,
  `cindex` varchar(50) NOT NULL DEFAULT '999',
  `cbasic` char(1) NOT NULL DEFAULT '1',
  `cnote` varchar(150) DEFAULT NULL,
  `cstatus` char(1) NOT NULL DEFAULT '1',
  `cdel` char(1) NOT NULL DEFAULT '0',
  `ddate01` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `ddate02` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `niduser01` int(11) NOT NULL DEFAULT 1,
  `niduser02` int(11) NOT NULL DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tmodule`
--

CREATE TABLE `gon_khoe_tmodule` (
  `nid` int(11) NOT NULL,
  `ccode` varchar(500) DEFAULT NULL,
  `cmodule` varchar(250) DEFAULT NULL,
  `ctag` varchar(500) DEFAULT NULL,
  `cimage` varchar(100) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `eng_cnote` text DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cindex` char(4) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL,
  `clink` varchar(500) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tnews`
--

CREATE TABLE `gon_khoe_tnews` (
  `nid` int(11) NOT NULL,
  `nid_section_news` int(11) DEFAULT NULL,
  `nid_cat_news` int(11) NOT NULL,
  `ccode` varchar(250) DEFAULT NULL,
  `ctitle` varchar(250) DEFAULT NULL,
  `cview` varchar(4) DEFAULT NULL,
  `cauthor` varchar(300) DEFAULT NULL,
  `ctag` varchar(500) DEFAULT NULL,
  `nhit` int(11) DEFAULT NULL,
  `nimg` char(1) DEFAULT NULL,
  `alwcmt` char(1) DEFAULT NULL,
  `cshort_content` text DEFAULT NULL,
  `ccontent` text DEFAULT NULL,
  `cimage_height` varchar(200) DEFAULT NULL,
  `cimage_thumb` varchar(200) DEFAULT NULL,
  `cimage_fb` varchar(200) DEFAULT NULL,
  `cimage_iphone` varchar(200) DEFAULT NULL,
  `nactive` int(11) DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `chome` char(1) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `cindex` char(4) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ctime` varchar(10) DEFAULT '0',
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL,
  `cmphq` char(1) DEFAULT '0',
  `cmp365` char(1) DEFAULT NULL,
  `cdate` varchar(100) DEFAULT NULL,
  `cproduct_str_id` varchar(200) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_torder`
--

CREATE TABLE `gon_khoe_torder` (
  `nid` int(11) NOT NULL,
  `ccode` varchar(50) NOT NULL COMMENT 'Mã đơn hàng (vd: ĐH-94079)',
  `dorder_date` datetime DEFAULT NULL COMMENT 'Ngày giờ lập đơn hàng',
  `cmember_code` varchar(50) DEFAULT NULL COMMENT 'Mã khách hàng gốc (vd: KH-39261)',
  `cmember_code2` varchar(50) DEFAULT NULL COMMENT 'Mã khách hàng 2',
  `cfullname` varchar(255) DEFAULT NULL COMMENT 'Họ tên khách hàng tại thời điểm mua',
  `cphone` varchar(100) DEFAULT NULL COMMENT 'Số điện thoại khách hàng tại thời điểm mua',
  `cemail` varchar(150) DEFAULT NULL COMMENT 'Email khách hàng tại thời điểm mua',
  `caddress` varchar(255) DEFAULT NULL COMMENT 'Địa chỉ khách hàng tại thời điểm mua',
  `csource` varchar(150) DEFAULT NULL COMMENT 'Nguồn khách hàng',
  `cgroup` varchar(100) DEFAULT NULL COMMENT 'Nhóm khách hàng',
  `cbranch` varchar(150) DEFAULT NULL COMMENT 'Tên chi nhánh thực hiện',
  `ftotal_price` decimal(15,2) DEFAULT 0.00 COMMENT 'Tổng giá trị đơn hàng / thẻ liệu trình trước chiết khấu',
  `fdiscount` decimal(15,2) DEFAULT 0.00 COMMENT 'Chiết khấu đơn hàng',
  `fvat` decimal(15,2) DEFAULT 0.00 COMMENT 'Thuế VAT',
  `ftotal_amount` decimal(15,2) DEFAULT 0.00 COMMENT 'Thành tiền thực tế đơn hàng',
  `fpay_atm` decimal(15,2) DEFAULT 0.00 COMMENT 'Cà thẻ ATM',
  `fpay_transfer` decimal(15,2) DEFAULT 0.00 COMMENT 'Chuyển khoản',
  `fpay_momo` decimal(15,2) DEFAULT 0.00 COMMENT 'MOMO',
  `fpay_mpos` decimal(15,2) DEFAULT 0.00 COMMENT 'MPOS (ATM, Visa, Master,...)',
  `fpay_payon` decimal(15,2) DEFAULT 0.00 COMMENT 'PAYON (QR Code)',
  `fpay_payoo` decimal(15,2) DEFAULT 0.00 COMMENT 'PAYOO',
  `fpay_payoo_qr` decimal(15,2) DEFAULT 0.00 COMMENT 'PAYOO (QR Code)',
  `fpay_cash` decimal(15,2) DEFAULT 0.00 COMMENT 'Tiền mặt',
  `fpay_home_credit` decimal(15,2) DEFAULT 0.00 COMMENT 'Trả góp Home Credit',
  `fpay_other` decimal(15,2) DEFAULT 0.00 COMMENT 'Phương thức thanh toán khác',
  `fpay_point_tt` decimal(15,2) DEFAULT 0.00 COMMENT 'Tài khoản TT',
  `fpay_point_reward` decimal(15,2) DEFAULT 0.00 COMMENT 'Tài khoản thưởng',
  `cnote` text DEFAULT NULL COMMENT 'Ghi chú đơn hàng',
  `nstatus` int(11) NOT NULL DEFAULT 1 COMMENT '1: Hoàn tất, 0: Tạm hoãn',
  `ddate01` datetime DEFAULT current_timestamp() COMMENT 'Ngày ghi nhận hệ thống'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Bảng Đơn Hàng & Doanh Thu Chi Nhánh Gọn Khỏe' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_torder_detail`
--

CREATE TABLE `gon_khoe_torder_detail` (
  `nid` int(11) NOT NULL,
  `nid_order` int(11) NOT NULL COMMENT 'ID đơn hàng (gon_khoe_torder.nid)',
  `corder_code` varchar(50) NOT NULL COMMENT 'Mã đơn hàng (vd: ĐH-94079)',
  `nid_product` int(11) DEFAULT 0 COMMENT 'ID sản phẩm/dịch vụ (gon_khoe_tproducts.nid)',
  `cproduct_code` varchar(50) DEFAULT NULL COMMENT 'Mã DV/SP',
  `cproduct_code2` varchar(50) DEFAULT NULL COMMENT 'Mã DV/SP 2',
  `cproduct_name` varchar(255) DEFAULT NULL COMMENT 'Tên sản phẩm / dịch vụ',
  `ccat_name` varchar(255) DEFAULT NULL COMMENT 'Tên nhóm DV/SP',
  `nquantity` int(11) DEFAULT 1 COMMENT 'Số lượng',
  `nso_buoi_lt` int(11) DEFAULT 0 COMMENT 'Số buổi liệu trình',
  `fprice` decimal(15,2) DEFAULT 0.00 COMMENT 'Đơn giá DV/SP',
  `fdiscount` decimal(15,2) DEFAULT 0.00 COMMENT 'Chiết khấu DV/SP',
  `fsubtotal` decimal(15,2) DEFAULT 0.00 COMMENT 'Thành tiền DV/SP',
  `ccommission` varchar(255) DEFAULT NULL COMMENT 'Hoa hồng nhân viên kỹ thuật thực hiện',
  `cnote` text DEFAULT NULL COMMENT 'Ghi chú chi tiết / Thẻ liệu trình sử dụng',
  `dorder_date` datetime DEFAULT NULL COMMENT 'Ngày giờ thực hiện',
  `cbranch` varchar(150) DEFAULT NULL COMMENT 'Tên chi nhánh',
  `ddate01` datetime DEFAULT current_timestamp() COMMENT 'Ngày tạo'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Bảng Chi Tiết Sản Phẩm & Dịch Vụ Theo Đơn Hàng Gọn Khỏe' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_torder_status`
--

CREATE TABLE `gon_khoe_torder_status` (
  `nid` int(11) NOT NULL,
  `ccode` varchar(50) DEFAULT NULL,
  `corder_status` varchar(250) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cindex` char(4) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tpackage`
--

CREATE TABLE `gon_khoe_tpackage` (
  `nid` int(11) NOT NULL,
  `nid_material_package` int(11) DEFAULT NULL,
  `nid_cat_package` int(11) DEFAULT NULL,
  `nid_brand_package` int(11) DEFAULT NULL,
  `ctype` int(11) DEFAULT NULL,
  `ccode` varchar(150) DEFAULT NULL,
  `cpackage` varchar(250) DEFAULT NULL,
  `cloai_tin` char(1) DEFAULT NULL,
  `ctag` varchar(500) DEFAULT NULL,
  `nview` int(11) DEFAULT NULL,
  `fprice` float(12,0) DEFAULT NULL,
  `fprice_sale` float(12,0) DEFAULT NULL,
  `cdescription` text DEFAULT NULL,
  `fb_cdescription` varchar(500) DEFAULT NULL,
  `cgioi_thieu` text DEFAULT NULL,
  `cdia_diem` varchar(200) DEFAULT NULL,
  `nid_loai_tin` int(11) DEFAULT NULL,
  `nid_loai_bds` int(11) DEFAULT NULL,
  `nid_province` int(11) DEFAULT 0,
  `nid_district` int(11) DEFAULT 0,
  `nid_huong` int(11) DEFAULT NULL,
  `cdien_tich` varchar(10) DEFAULT NULL,
  `eng_cdetail` text DEFAULT NULL,
  `cdetail` text DEFAULT NULL,
  `cimage` varchar(100) DEFAULT NULL,
  `cproduct_fb` varchar(150) DEFAULT NULL,
  `cimage_resize` varchar(100) DEFAULT NULL,
  `nspecial_package` int(11) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `eng_cnote` text DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `ncheck` int(11) DEFAULT NULL,
  `nhome` int(11) NOT NULL,
  `cindex` varchar(4) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL,
  `ctime_update` varchar(20) DEFAULT NULL,
  `cphong_an` char(1) DEFAULT '0',
  `cnha_bep` char(1) DEFAULT '0',
  `csan_thuong` char(1) DEFAULT '0',
  `ccho_de_xe` char(1) DEFAULT '0',
  `cchinh_chu` char(1) DEFAULT '0',
  `cchieu_ngang` varchar(10) DEFAULT '0',
  `cchieu_dai` varchar(10) DEFAULT NULL,
  `cso_lau` varchar(10) DEFAULT NULL,
  `cso_phong_ngu` varchar(10) DEFAULT NULL,
  `cphap_ly` varchar(100) DEFAULT NULL,
  `cduong_truoc_nha` varchar(10) DEFAULT NULL,
  `nspecial` char(1) DEFAULT NULL,
  `ccode_product` varchar(50) DEFAULT NULL,
  `ckeyword` varchar(500) DEFAULT NULL,
  `nphobien` int(11) DEFAULT 0 COMMENT '1: Gói phổ biến nổi bật, 0: Thường'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tpartner_leads`
--

CREATE TABLE `gon_khoe_tpartner_leads` (
  `nid` int(11) NOT NULL,
  `cpartner_type` varchar(50) NOT NULL,
  `cbrand_name` varchar(200) NOT NULL,
  `ccontact_name` varchar(150) NOT NULL,
  `carea` varchar(200) NOT NULL,
  `cphone` varchar(30) NOT NULL,
  `cemail` varchar(150) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `csource` varchar(100) DEFAULT 'hop_tac_page',
  `nstatus` tinyint(4) NOT NULL DEFAULT 0,
  `ddate01` datetime NOT NULL DEFAULT current_timestamp(),
  `ddate02` datetime DEFAULT NULL,
  `cip` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tproducts`
--

CREATE TABLE `gon_khoe_tproducts` (
  `nid` int(11) NOT NULL,
  `ccode` varchar(50) NOT NULL COMMENT 'Mã DV/SP (vd: DV-00723, THE-LT-31145...)',
  `ccode2` varchar(50) DEFAULT NULL COMMENT 'Mã DV/SP 2',
  `cproducts` varchar(255) NOT NULL COMMENT 'Tên sản phẩm / dịch vụ',
  `nid_cat_products` int(11) DEFAULT 0 COMMENT 'ID nhóm DV/SP (gon_khoe_tcat_product.nid)',
  `ccat_name` varchar(255) DEFAULT NULL COMMENT 'Tên nhóm DV/SP',
  `fprice` decimal(15,2) DEFAULT 0.00 COMMENT 'Đơn giá niêm yết DV/SP',
  `nso_buoi_lt` int(11) DEFAULT 0 COMMENT 'Số buổi liệu trình (nếu là thẻ liệu trình)',
  `nstatus` int(11) NOT NULL DEFAULT 1 COMMENT '1: Hoạt động, 0: Tạm ngưng',
  `ddate01` datetime DEFAULT current_timestamp() COMMENT 'Ngày tạo'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Danh mục Dịch Vụ và Sản Phẩm Gọn Khỏe' ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tproduct_images`
--

CREATE TABLE `gon_khoe_tproduct_images` (
  `nid` int(11) NOT NULL,
  `nid_product` int(11) DEFAULT NULL,
  `cimage` varchar(100) DEFAULT NULL,
  `cindex` varchar(500) DEFAULT NULL,
  `cnote` varchar(25) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` datetime DEFAULT NULL,
  `ddate02` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tregister`
--

CREATE TABLE `gon_khoe_tregister` (
  `nid` int(11) NOT NULL,
  `cname` varchar(100) DEFAULT NULL,
  `cemail` varchar(100) DEFAULT NULL,
  `ctime` varchar(100) DEFAULT NULL,
  `cnote` varchar(500) DEFAULT NULL,
  `nstatus` int(11) NOT NULL DEFAULT 1,
  `ddate01` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `ctime01` varchar(50) NOT NULL DEFAULT '1977-01-01 00:00:00'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tsection_news`
--

CREATE TABLE `gon_khoe_tsection_news` (
  `nid` int(11) NOT NULL,
  `ccode` varchar(50) DEFAULT NULL,
  `csection_news` varchar(250) DEFAULT NULL,
  `ctag` varchar(500) DEFAULT NULL,
  `cimage` varchar(100) DEFAULT NULL,
  `cicon` varchar(100) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cindex` char(4) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tsession`
--

CREATE TABLE `gon_khoe_tsession` (
  `cid_session` varchar(50) NOT NULL,
  `nid_user` int(11) DEFAULT 0,
  `dsession_date` datetime DEFAULT '0000-00-00 00:00:00',
  `cstatus` char(1) NOT NULL DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tsetting`
--

CREATE TABLE `gon_khoe_tsetting` (
  `nid` int(11) NOT NULL,
  `cname` varchar(100) DEFAULT NULL,
  `cmeta_key_global` varchar(200) DEFAULT NULL,
  `ctitle_global` varchar(200) DEFAULT NULL,
  `cmeta_desc_global` varchar(200) DEFAULT NULL,
  `cemail` varchar(100) DEFAULT NULL,
  `cphone` varchar(100) DEFAULT NULL,
  `caddress` varchar(150) DEFAULT NULL,
  `caddress_full` varchar(250) DEFAULT NULL,
  `cimage_fb` varchar(100) DEFAULT NULL,
  `cimage_logo` varchar(100) DEFAULT NULL,
  `cmau_nen` varchar(50) DEFAULT NULL,
  `cmau_menu` varchar(50) DEFAULT NULL,
  `chien_thi_gia` char(1) DEFAULT NULL,
  `curl` varchar(100) DEFAULT NULL,
  `cstatus` char(1) NOT NULL DEFAULT '1',
  `ddate01` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `ddate02` datetime NOT NULL DEFAULT '1977-01-01 00:00:00',
  `ccompany` varchar(500) DEFAULT NULL,
  `cmau_top` varchar(50) DEFAULT NULL,
  `cmau_text_menu` varchar(50) DEFAULT NULL,
  `cimage_favicon` varchar(200) DEFAULT NULL,
  `nid_user` int(11) DEFAULT NULL,
  `cbank` varchar(100) DEFAULT NULL,
  `cstk` varchar(50) DEFAULT NULL,
  `cmst` varchar(50) DEFAULT NULL,
  `shopid` varchar(50) DEFAULT NULL,
  `ctoken` varchar(500) DEFAULT NULL,
  `nid_province` int(11) DEFAULT NULL,
  `nid_district` int(11) DEFAULT NULL,
  `nid_ward` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tsponline`
--

CREATE TABLE `gon_khoe_tsponline` (
  `nid` int(11) NOT NULL,
  `cindex` char(4) DEFAULT NULL,
  `cname` varchar(100) DEFAULT NULL,
  `ccontact_nick` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cnote` varchar(250) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` datetime DEFAULT NULL,
  `ddate02` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tstatus`
--

CREATE TABLE `gon_khoe_tstatus` (
  `nid` int(11) NOT NULL,
  `vni` varchar(50) DEFAULT NULL,
  `eng` varchar(50) DEFAULT NULL,
  `cgroup` varchar(50) DEFAULT NULL,
  `cnote` varchar(250) DEFAULT NULL,
  `cdel` char(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_ttopmenu`
--

CREATE TABLE `gon_khoe_ttopmenu` (
  `nid` int(11) NOT NULL,
  `ctopmenu` varchar(250) DEFAULT NULL,
  `clink` varchar(250) DEFAULT NULL,
  `ctag` varchar(500) DEFAULT NULL,
  `cimage` varchar(100) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cindex` char(4) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tuser`
--

CREATE TABLE `gon_khoe_tuser` (
  `nid` int(11) NOT NULL,
  `ccode` varchar(30) DEFAULT NULL,
  `cuserid` varchar(30) DEFAULT NULL,
  `cpassword` varchar(100) DEFAULT NULL,
  `cemail` varchar(100) DEFAULT NULL,
  `cname` varchar(255) DEFAULT NULL,
  `chandphone` varchar(50) DEFAULT NULL,
  `cisadmin` char(1) DEFAULT '0',
  `nid_language` int(11) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `cstatus` char(1) DEFAULT '1',
  `cdel` char(1) DEFAULT '0',
  `ddate01` datetime DEFAULT '1977-01-01 00:00:00',
  `ddate02` datetime DEFAULT '1977-01-01 00:00:00',
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `cphone` varchar(100) DEFAULT NULL,
  `cbirthday` varchar(100) DEFAULT NULL,
  `cgender` varchar(10) DEFAULT NULL,
  `cinfo` text DEFAULT NULL,
  `ctype` char(1) DEFAULT NULL,
  `cngan_hang` varchar(500) DEFAULT NULL,
  `cso_tai_khoan` varchar(100) DEFAULT NULL,
  `cchi_nhanh` varchar(500) DEFAULT NULL,
  `cavatar` varchar(500) DEFAULT NULL,
  `clevel` char(1) DEFAULT '1',
  `csum` varchar(100) DEFAULT '0',
  `ctime` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tuser_function`
--

CREATE TABLE `gon_khoe_tuser_function` (
  `nid` int(11) NOT NULL,
  `nid_function` int(11) DEFAULT NULL,
  `nid_user` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=FIXED;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tuser_menu`
--

CREATE TABLE `gon_khoe_tuser_menu` (
  `nid` int(11) NOT NULL,
  `nid_menu` int(11) DEFAULT NULL,
  `nid_user` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=FIXED;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tuser_type`
--

CREATE TABLE `gon_khoe_tuser_type` (
  `nid` int(11) NOT NULL,
  `ccode` varchar(30) DEFAULT NULL,
  `cuser_type` varchar(100) DEFAULT NULL,
  `cdel` char(1) DEFAULT NULL,
  `cfull` char(1) DEFAULT NULL,
  `cnote` varchar(500) DEFAULT NULL,
  `ddate01` datetime DEFAULT NULL,
  `ddate02` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Table structure for table `gon_khoe_tvisitor_counter`
--

CREATE TABLE `gon_khoe_tvisitor_counter` (
  `nid` int(11) NOT NULL,
  `visitor` int(11) DEFAULT NULL,
  `all_visitor` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=FIXED;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gon_khoe_tarticle`
--
ALTER TABLE `gon_khoe_tarticle`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tbanner_images`
--
ALTER TABLE `gon_khoe_tbanner_images`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tbooking`
--
ALTER TABLE `gon_khoe_tbooking`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tbrand_products`
--
ALTER TABLE `gon_khoe_tbrand_products`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tcat_news`
--
ALTER TABLE `gon_khoe_tcat_news`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tcat_package`
--
ALTER TABLE `gon_khoe_tcat_package`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tcat_product`
--
ALTER TABLE `gon_khoe_tcat_product`
  ADD PRIMARY KEY (`nid`) USING BTREE,
  ADD KEY `idx_cat_name` (`ccat_products`) USING BTREE,
  ADD KEY `idx_cat_code` (`ccode`) USING BTREE;

--
-- Indexes for table `gon_khoe_tcat_products`
--
ALTER TABLE `gon_khoe_tcat_products`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tcheck_events`
--
ALTER TABLE `gon_khoe_tcheck_events`
  ADD PRIMARY KEY (`nid`) USING BTREE,
  ADD KEY `idx_intake` (`cintake_id`) USING BTREE,
  ADD KEY `idx_event` (`cevent_name`) USING BTREE;

--
-- Indexes for table `gon_khoe_tcheck_rulesets`
--
ALTER TABLE `gon_khoe_tcheck_rulesets`
  ADD PRIMARY KEY (`nid`) USING BTREE,
  ADD UNIQUE KEY `uk_ruleset_version` (`cruleset_version`) USING BTREE;

--
-- Indexes for table `gon_khoe_tcolor`
--
ALTER TABLE `gon_khoe_tcolor`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tconfig`
--
ALTER TABLE `gon_khoe_tconfig`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tcustomer`
--
ALTER TABLE `gon_khoe_tcustomer`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tfast_track`
--
ALTER TABLE `gon_khoe_tfast_track`
  ADD PRIMARY KEY (`nid`) USING BTREE,
  ADD KEY `idx_phone` (`cphone`) USING BTREE,
  ADD KEY `idx_status` (`nstatus`) USING BTREE,
  ADD KEY `idx_date` (`ddate01`) USING BTREE,
  ADD KEY `idx_intake_id` (`cintake_id`) USING BTREE,
  ADD KEY `idx_request_hash` (`crequest_hash`) USING BTREE;

--
-- Indexes for table `gon_khoe_tfunction`
--
ALTER TABLE `gon_khoe_tfunction`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tgallery_detail`
--
ALTER TABLE `gon_khoe_tgallery_detail`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tguest_online`
--
ALTER TABLE `gon_khoe_tguest_online`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tlocations`
--
ALTER TABLE `gon_khoe_tlocations`
  ADD PRIMARY KEY (`nid`) USING BTREE,
  ADD UNIQUE KEY `uniq_slug` (`cslug`) USING BTREE,
  ADD KEY `idx_type_status` (`clocation_type`,`cstatus`) USING BTREE;

--
-- Indexes for table `gon_khoe_tlocation_banner`
--
ALTER TABLE `gon_khoe_tlocation_banner`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tlocation_bookings`
--
ALTER TABLE `gon_khoe_tlocation_bookings`
  ADD PRIMARY KEY (`nid`) USING BTREE,
  ADD KEY `idx_loc_status` (`clocation_slug`,`nstatus`) USING BTREE;

--
-- Indexes for table `gon_khoe_tmaterial_products`
--
ALTER TABLE `gon_khoe_tmaterial_products`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tmember`
--
ALTER TABLE `gon_khoe_tmember`
  ADD PRIMARY KEY (`nid`) USING BTREE,
  ADD KEY `idx_ccode` (`ccode`) USING BTREE,
  ADD KEY `idx_cphone` (`cphone`) USING BTREE,
  ADD KEY `idx_cbranch` (`cbranch`) USING BTREE;

--
-- Indexes for table `gon_khoe_tmenu`
--
ALTER TABLE `gon_khoe_tmenu`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tmodule`
--
ALTER TABLE `gon_khoe_tmodule`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tnews`
--
ALTER TABLE `gon_khoe_tnews`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_torder`
--
ALTER TABLE `gon_khoe_torder`
  ADD PRIMARY KEY (`nid`) USING BTREE,
  ADD UNIQUE KEY `idx_order_code` (`ccode`) USING BTREE,
  ADD KEY `idx_order_date` (`dorder_date`) USING BTREE,
  ADD KEY `idx_order_branch` (`cbranch`) USING BTREE,
  ADD KEY `idx_order_phone` (`cphone`) USING BTREE,
  ADD KEY `idx_order_member_code` (`cmember_code`) USING BTREE;

--
-- Indexes for table `gon_khoe_torder_detail`
--
ALTER TABLE `gon_khoe_torder_detail`
  ADD PRIMARY KEY (`nid`) USING BTREE,
  ADD KEY `idx_detail_order` (`nid_order`) USING BTREE,
  ADD KEY `idx_detail_order_code` (`corder_code`) USING BTREE,
  ADD KEY `idx_detail_product` (`nid_product`) USING BTREE,
  ADD KEY `idx_detail_product_code` (`cproduct_code`) USING BTREE,
  ADD KEY `idx_detail_branch` (`cbranch`) USING BTREE;

--
-- Indexes for table `gon_khoe_torder_status`
--
ALTER TABLE `gon_khoe_torder_status`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tpackage`
--
ALTER TABLE `gon_khoe_tpackage`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tpartner_leads`
--
ALTER TABLE `gon_khoe_tpartner_leads`
  ADD PRIMARY KEY (`nid`) USING BTREE,
  ADD KEY `idx_status` (`nstatus`) USING BTREE,
  ADD KEY `idx_phone` (`cphone`) USING BTREE;

--
-- Indexes for table `gon_khoe_tproducts`
--
ALTER TABLE `gon_khoe_tproducts`
  ADD PRIMARY KEY (`nid`) USING BTREE,
  ADD KEY `idx_product_code` (`ccode`) USING BTREE,
  ADD KEY `idx_product_cat` (`nid_cat_products`) USING BTREE,
  ADD KEY `idx_product_name` (`cproducts`) USING BTREE;

--
-- Indexes for table `gon_khoe_tproduct_images`
--
ALTER TABLE `gon_khoe_tproduct_images`
  ADD PRIMARY KEY (`nid`) USING BTREE,
  ADD KEY `nid` (`nid`,`nid_product`,`cimage`,`ddate01`,`ddate02`) USING BTREE;

--
-- Indexes for table `gon_khoe_tregister`
--
ALTER TABLE `gon_khoe_tregister`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tsection_news`
--
ALTER TABLE `gon_khoe_tsection_news`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tsession`
--
ALTER TABLE `gon_khoe_tsession`
  ADD PRIMARY KEY (`cid_session`) USING BTREE;

--
-- Indexes for table `gon_khoe_tsetting`
--
ALTER TABLE `gon_khoe_tsetting`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tsponline`
--
ALTER TABLE `gon_khoe_tsponline`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tstatus`
--
ALTER TABLE `gon_khoe_tstatus`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_ttopmenu`
--
ALTER TABLE `gon_khoe_ttopmenu`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tuser`
--
ALTER TABLE `gon_khoe_tuser`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tuser_function`
--
ALTER TABLE `gon_khoe_tuser_function`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tuser_menu`
--
ALTER TABLE `gon_khoe_tuser_menu`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tuser_type`
--
ALTER TABLE `gon_khoe_tuser_type`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- Indexes for table `gon_khoe_tvisitor_counter`
--
ALTER TABLE `gon_khoe_tvisitor_counter`
  ADD PRIMARY KEY (`nid`) USING BTREE;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `gon_khoe_tarticle`
--
ALTER TABLE `gon_khoe_tarticle`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tbanner_images`
--
ALTER TABLE `gon_khoe_tbanner_images`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tbooking`
--
ALTER TABLE `gon_khoe_tbooking`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tbrand_products`
--
ALTER TABLE `gon_khoe_tbrand_products`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tcat_news`
--
ALTER TABLE `gon_khoe_tcat_news`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tcat_package`
--
ALTER TABLE `gon_khoe_tcat_package`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tcat_product`
--
ALTER TABLE `gon_khoe_tcat_product`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tcat_products`
--
ALTER TABLE `gon_khoe_tcat_products`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tcheck_events`
--
ALTER TABLE `gon_khoe_tcheck_events`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tcheck_rulesets`
--
ALTER TABLE `gon_khoe_tcheck_rulesets`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tcolor`
--
ALTER TABLE `gon_khoe_tcolor`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tconfig`
--
ALTER TABLE `gon_khoe_tconfig`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tcustomer`
--
ALTER TABLE `gon_khoe_tcustomer`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tfast_track`
--
ALTER TABLE `gon_khoe_tfast_track`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tfunction`
--
ALTER TABLE `gon_khoe_tfunction`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tgallery_detail`
--
ALTER TABLE `gon_khoe_tgallery_detail`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tguest_online`
--
ALTER TABLE `gon_khoe_tguest_online`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tlocations`
--
ALTER TABLE `gon_khoe_tlocations`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tlocation_banner`
--
ALTER TABLE `gon_khoe_tlocation_banner`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tlocation_bookings`
--
ALTER TABLE `gon_khoe_tlocation_bookings`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tmaterial_products`
--
ALTER TABLE `gon_khoe_tmaterial_products`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tmember`
--
ALTER TABLE `gon_khoe_tmember`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tmenu`
--
ALTER TABLE `gon_khoe_tmenu`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tmodule`
--
ALTER TABLE `gon_khoe_tmodule`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tnews`
--
ALTER TABLE `gon_khoe_tnews`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_torder`
--
ALTER TABLE `gon_khoe_torder`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_torder_detail`
--
ALTER TABLE `gon_khoe_torder_detail`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_torder_status`
--
ALTER TABLE `gon_khoe_torder_status`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tpackage`
--
ALTER TABLE `gon_khoe_tpackage`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tpartner_leads`
--
ALTER TABLE `gon_khoe_tpartner_leads`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tproducts`
--
ALTER TABLE `gon_khoe_tproducts`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tproduct_images`
--
ALTER TABLE `gon_khoe_tproduct_images`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tregister`
--
ALTER TABLE `gon_khoe_tregister`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tsection_news`
--
ALTER TABLE `gon_khoe_tsection_news`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tsetting`
--
ALTER TABLE `gon_khoe_tsetting`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tsponline`
--
ALTER TABLE `gon_khoe_tsponline`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tstatus`
--
ALTER TABLE `gon_khoe_tstatus`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_ttopmenu`
--
ALTER TABLE `gon_khoe_ttopmenu`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tuser`
--
ALTER TABLE `gon_khoe_tuser`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tuser_function`
--
ALTER TABLE `gon_khoe_tuser_function`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tuser_menu`
--
ALTER TABLE `gon_khoe_tuser_menu`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gon_khoe_tuser_type`
--
ALTER TABLE `gon_khoe_tuser_type`
  MODIFY `nid` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
