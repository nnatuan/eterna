# Bàn giao & Chốt hướng triển khai ETERNA / Qcare Intelligence 1.0

## Ngày 2026-12-10
- **Yêu cầu:**
  - Tổng hợp phân tích từ `QI-IT-01` (04/12/2026) và tài liệu hợp nhất [ETERNA_Intelligence_1.0_Huong_dan_IT.pdf](file:///c:/xampp/htdocs/gon_khoe/chat_history/document/ETERNA_Intelligence_1.0_Huong_dan_IT.pdf) (`ET-AI-PRD-01`, 05/12/2026).
  - Làm rõ bản chất MedGemma, tính khả thi cho 1 coder (chưa nắm thông tin Server/VPS), và chốt hướng bắt đầu dựng source mới từ 6 màn hình Web Portal.

- **Giải pháp & Thay đổi:**
  - **Phạm vi POC/MVP (theo `ET-AI-PRD-01`):** Tập trung 1 hành trình end-to-end cho **Clinical Copilot (`ET-AI-01`) + Member Management (`ET-AI-02`)**. Chưa làm song song GỌN KHỎE (`gon_khoe`), Cardiff, app mobile hay fine-tuning.
  - **Tách source trắng hoàn toàn:** Tạo thư mục dự án mới hoàn toàn (ví dụ `eterna_intelligence`), **không** copy nguyên thư mục `admin` của `gon_khoe` (CodeIgniter 3) sang để tránh mang theo code/DB bán hàng dư thừa và lỗi ngầm. Giao diện y khoa (6 màn hình) dựng mới sạch sẽ (Bootstrap 5 + Chart.js), tách biệt để dễ nối API AI sau này (`gon_khoe` chỉ gọi API ở giai đoạn sau).
  - **Hiểu đúng về MedGemma & Hạ tầng:**
    - MedGemma là bộ trọng số mô hình AI mở (HAI-DEF), không phải phần mềm có sẵn giao diện hay DB tự cập nhật; cần GPU (~18–24GB VRAM bản chuẩn, hoặc ~4–5GB RAM bản nén) và API bọc ngoài.
    - Tách phần gọi AI thành **AI Gateway (Adapter)** riêng để dev/chạy giao diện không bị kẹt khi chưa có Server GPU; phần tính toán, so sánh chỉ số, gắn cờ Đỏ/Vàng/Xanh chạy bằng **Clinical Rules Engine** (code thuần), không giao cho LLM.
  - **Thứ tự ưu tiên cho Coder (UI-first + Dữ liệu mẫu `ET-DEMO-001`):**
    1. Dựng khung **6 màn hình chính** (trang 13 PDF): `01 Member Dashboard`, `02 Health Timeline`, `03 Clinical Assessment` (12 pathways), `04 Diagnostic Planner`, `05 Intervention Planner` (nút Bác sĩ phê duyệt khóa phiên bản), `06 Clinical Worklist`.
    2. Dùng bộ số liệu giả lập **`ET-DEMO-001`** (trang 14 PDF) để chạy thông luồng UI, sau đó gắn dần Database (tương thích HL7 FHIR tối thiểu), Parser file (PDF/Excel/Word), Rules Engine và AI Gateway.
    3. Trong 2 ngày đầu, gửi báo cáo IT đề xuất cấp thông tin Server/VPS hoặc GPU Cloud sandbox + bộ hồ sơ mẫu khử định danh & bảng ngưỡng từ Bác sĩ.

- **Trạng thái / Lưu ý:**
  - Đã chốt hướng tách source mới và bắt đầu từ giao diện 6 màn hình chính.
  - Bước tiếp theo: Người dùng tạo thư mục source mới, mở workspace mới và gửi lại file này để bắt đầu lên code giao diện & xử lý.
