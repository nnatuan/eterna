# Triển khai ETERNA Intelligence 1.0 (UI-First + Schema + Rules Engine)

## Ngày 2026-12-10
- **Yêu cầu:**
  - Triển khai lên code source mới `eterna` theo hướng đã chốt trong [2026-12-10_chot-huong-eterna-intelligence-ui-first.md](file:///c:/xampp/htdocs/eterna/chat_history/2026-12-10_chot-huong-eterna-intelligence-ui-first.md) và đặc tả `ET-AI-PRD-01`.
  - Tùy biến lại CSDL từ `csdl.sql` (prefix `gon_khoe_`) sang cấu trúc `eterna_` phù hợp nghiệp vụ y khoa và seed ca kiểm thử `ET-DEMO-001`.

- **Giải pháp & Thay đổi:**
  - **CSDL (`chat_history/sql/2026-12-10_eterna-intelligence-schema.sql`):**
    - Tái sử dụng & tinh gọn 4 bảng lõi từ `csdl.sql` (`eterna_tuser`, `eterna_tuser_type`, `eterna_tconfig`, `eterna_tmember`), loại bỏ các bảng bán hàng/CMS dư thừa.
    - Tạo mới các bảng chuẩn HL7 FHIR tối thiểu: `eterna_source_documents`, `eterna_observations`, `eterna_medications`, `eterna_clinical_assessments`, `eterna_diagnostic_plans`, `eterna_intervention_protocols`, `eterna_care_plans`, `eterna_care_plan_items`, `eterna_intervention_events`, `eterna_clinical_tasks`, `eterna_evidence_records`, `eterna_audit_events`.
    - Seed đầy đủ dữ liệu giả lập `ET-DEMO-001` (chỉ số T0 / T+3 tháng, toa Semaglutide lịch sử, báo cáo biểu sinh cũ, checklist TPE thiếu biên bản, ảnh DEXA unreadable, peptide research-only).
  - **Libraries (chuẩn `ucfirst`):**
    - `application/libraries/Clinical_rules_engine.php`: Tính chênh lệch chỉ số bằng code thuần, đánh giá 12 Clinical Pathways (Đỏ/Vàng/Xanh/Xám/N/A), kiểm tra Combination Safety & chặn y lệnh nghiên cứu.
    - `application/libraries/Ai_gateway.php`: Adapter tách biệt lớp gọi AI (`mock_adapter` / `medgemma_http` / `disabled`), xuất dự thảo có nguồn dẫn.
  - **Model & Controller:**
    - `application/models/Eterna_clinical_model.php` và `application/controllers/Eterna.php`: Phục vụ 6 màn hình chính + Protocol Library + Evidence Inbox, phân quyền RBAC (chỉ `doctor` được duyệt chỉ định & khóa CarePlan), ghi `AuditEvent`.
  - **Views (`application/views/eterna/`) & Routing:**
    - Dựng 6 màn hình chính (`dashboard`, `timeline` với Chart.js, `assessment` 12 pathways, `diagnostics`, `interventions`, `worklist`) + `protocols`, `evidence`.
    - Cập nhật `application/config/routes.php` trỏ `default_controller` về `eterna`.

  - **Auth & RBAC (`Auth.php`, `login.php`):**
    - Bắt buộc đăng nhập (`password_verify` bcrypt, `session_regenerate_id`, ghi `AuditEvent` login/logout/login_failed) trước khi vào bất kỳ màn hình nào của `Eterna`.
    - Bỏ số thứ tự `01–06` trên sidebar/tiêu đề theo góp ý UI.
    - Cập nhật `eterna_tuser` trong `2026-12-10_eterna-intelligence-schema.sql` với mật khẩu hash mẫu (`password`) và cột `dlast_login`.

  - **Đa hồ sơ thực tế (Không hard-code `ET-DEMO-001`):**
    - Thêm màn hình `Danh sách thành viên` (`eterna/members`), bộ chuyển hồ sơ đồng bộ theo session trên Topbar, và form khởi tạo thành viên mới.
    - `Clinical_rules_engine.php`, `Ai_gateway.php`, và biểu đồ Chart.js trên `timeline.php` chạy 100% động từ dữ liệu thực của hồ sơ đang chọn.
    - Bổ sung đầy đủ các form nhập liệu thực tế: nhập kết quả xét nghiệm, ghi nhận thuốc, thêm đề xuất kiểm tra, khởi tạo kế hoạch & thêm hạng mục phác đồ (tự động chặn liệu pháp nghiên cứu), tạo công việc Worklist, thêm phác đồ mới.

- **Trạng thái / Lưu ý:**
  - Người dùng cần tạo database `eterna` trong phpMyAdmin và import lại file `chat_history/sql/2026-12-10_eterna-intelligence-schema.sql`, sau đó truy cập `http://localhost/eterna/` (sẽ tự chuyển về `/auth/login`).
  - Bước tiếp theo: Nối AI Gateway tới endpoint FastAPI MedGemma thực tế khi có GPU server và bổ sung module Parser/OCR file PDF/Excel thật.
