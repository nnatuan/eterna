<?php
  $this->load->view('header');
  $this->load->view('header_end');
  $this->load->view('modules/mod_header');

  $variant    = isset($check_variant) ? $check_variant : 'quick';
  $src        = isset($check_src) ? $check_src : '';
  $placement  = isset($check_placement) ? $check_placement : '';
  $bookables  = isset($active_bookable_partners) ? $active_bookable_partners : array();
  $check_fee_disp = number_format(isset($check_fee) ? $check_fee : 500000, 0, ',', '.') . 'đ';
?>

<main class="max-w-[1120px] mx-auto px-3.5 sm:px-6 pt-5 sm:pt-8 pb-14">

  <!-- Tiêu đề & Luồng 4 bước -->
  <div class="text-center max-w-[780px] mx-auto">
    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F2F9DE] text-[#4A6B0A] border border-[#A2CF27]/40 text-[11px] font-bold uppercase tracking-wider">
      <i class="fa-solid fa-stethoscope"></i> Một nhóm CHECK • Hai cách làm
    </div>
    <h1 class="mt-2.5 text-[26px] sm:text-[36px] font-extrabold text-slate-900 leading-tight">
      CHECK Sàng lọc Sức khỏe &amp; Cân nặng
    </h1>
    <p class="mt-2 text-[13.5px] sm:text-[14.5px] text-slate-600">
      CHECK online là công cụ <strong>sàng lọc ban đầu</strong>, không phải chẩn đoán hay buổi khám y khoa. Chọn bản phù hợp với thời gian của bạn.
    </p>
  </div>

  <!-- Thanh 4 bước quy trình (Trang 3 PDF) -->
  <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-2.5 sm:gap-3">
    <div class="bg-[#EDF5EF] border border-[#D8E7DC] rounded-2xl p-3 sm:p-4">
      <div class="text-[11px] font-extrabold text-[#0F5132]">01 • Vào CHECK</div>
      <div class="text-[12px] text-slate-600 mt-0.5">Web hoặc QR tại điểm</div>
    </div>
    <div class="bg-[#EDF5EF] border border-[#D8E7DC] rounded-2xl p-3 sm:p-4">
      <div class="text-[11px] font-extrabold text-[#0F5132]">02 • Chọn bản</div>
      <div class="text-[12px] text-slate-600 mt-0.5">5 phút hoặc Plus độc lập</div>
    </div>
    <div class="bg-[#EDF5EF] border border-[#D8E7DC] rounded-2xl p-3 sm:p-4">
      <div class="text-[11px] font-extrabold text-[#0F5132]">03 • Xem kết quả</div>
      <div class="text-[12px] text-slate-600 mt-0.5">Không cần SĐT ở bản ngắn</div>
    </div>
    <div class="bg-[#EDF5EF] border border-[#D8E7DC] rounded-2xl p-3 sm:p-4">
      <div class="text-[11px] font-extrabold text-[#0F5132]">04 • Bước tiếp</div>
      <div class="text-[12px] text-slate-600 mt-0.5">Tự chọn hỗ trợ khi cần</div>
    </div>
  </div>

  <!-- Bộ chọn 2 phiên bản độc lập -->
  <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
    <button type="button" id="tab-btn-quick" onclick="switchCheckVariant('quick')" class="text-left p-4 sm:p-5 rounded-2xl border-2 transition cursor-pointer flex items-start justify-between gap-3">
      <div>
        <div class="flex items-center gap-2">
          <span class="px-2.5 py-0.5 rounded-full bg-[#A2CF27] text-[#0E3B54] text-[10.5px] font-extrabold uppercase">Bản ngắn • Miễn phí</span>
        </div>
        <div class="mt-1.5 text-[17px] sm:text-[18px] font-extrabold text-slate-900">CHECK 5 phút</div>
        <p class="mt-1 text-[12.5px] text-slate-600 leading-relaxed">
          Đánh giá nhanh chỉ số BMI, BMR, TDEE và định hướng bước tiếp theo. <strong>Xem kết quả ngay, không cần nhập số điện thoại.</strong>
        </p>
      </div>
      <span class="w-8 h-8 rounded-full bg-[#F2F9DE] text-[#4A6B0A] grid place-items-center shrink-0 mt-1"><i class="fa-solid fa-bolt"></i></span>
    </button>

    <button type="button" id="tab-btn-plus" onclick="switchCheckVariant('plus')" class="text-left p-4 sm:p-5 rounded-2xl border-2 transition cursor-pointer flex items-start justify-between gap-3">
      <div>
        <div class="flex items-center gap-2">
          <span class="px-2.5 py-0.5 rounded-full bg-[#0E3B54] text-white text-[10.5px] font-extrabold uppercase">Bản chi tiết • Sàng lọc chuyên sâu</span>
        </div>
        <div class="mt-1.5 text-[17px] sm:text-[18px] font-extrabold text-slate-900">CHECK Plus</div>
        <p class="mt-1 text-[12.5px] text-slate-600 leading-relaxed">
          Hỏi thêm bệnh sử, dấu hiệu cảnh báo, thuốc/dị ứng và lối sống để gửi bác sĩ đánh giá. <strong>Vào thẳng được, không cần làm bản ngắn trước.</strong>
        </p>
      </div>
      <span class="w-8 h-8 rounded-full bg-[#EBF3F7] text-[#0E3B54] grid place-items-center shrink-0 mt-1"><i class="fa-solid fa-kit-medical"></i></span>
    </button>
  </div>

  <!-- ========================================================= -->
  <!-- PANEL 1: CHECK 5 PHÚT (BẢN NGẮN - KHÔNG CẦN SĐT)          -->
  <!-- ========================================================= -->
  <section id="panel-check-quick" class="mt-6 bg-white rounded-2xl sm:rounded-3xl border border-[#F5EFE6] soft-shadow p-4 sm:p-7 md:p-9">
    <div class="grid md:grid-cols-12 gap-6 md:gap-8">
      <!-- Cột nhập dữ liệu -->
      <div class="md:col-span-6">
        <div class="flex items-center justify-between gap-2 mb-1">
          <h2 class="text-[20px] sm:text-[24px] font-extrabold text-slate-900">CHECK 5 phút</h2>
          <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full">Không cần SĐT</span>
        </div>
        <p class="text-[13px] text-slate-600">Điều chỉnh các thông số bên dưới — kết quả chỉ số cơ thể cập nhật tức thì.</p>

        <div class="mt-5">
          <label class="block text-[12px] font-bold text-slate-700 uppercase tracking-wide mb-2">1. Mục tiêu ưu tiên của bạn:</label>
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
            <button type="button" data-goal="3" class="goal-chip py-2 px-2 text-center rounded-xl border border-slate-200 text-[12px] font-bold hover:border-[#A2CF27] transition cursor-pointer">Giảm nhẹ (~3kg)</button>
            <button type="button" data-goal="5" class="goal-chip py-2 px-2 text-center rounded-xl border border-[#A2CF27] bg-[#A2CF27] text-[#0E3B54] text-[12px] font-bold hover:border-[#8FB922] transition cursor-pointer">Giảm vừa (~5kg)</button>
            <button type="button" data-goal="10" class="goal-chip py-2 px-2 text-center rounded-xl border border-slate-200 text-[12px] font-bold hover:border-[#A2CF27] transition cursor-pointer">Giảm nhiều (≥10kg)</button>
            <button type="button" data-goal="0" class="goal-chip py-2 px-2 text-center rounded-xl border border-slate-200 text-[12px] font-bold hover:border-[#A2CF27] transition cursor-pointer">Chưa rõ / Duy trì</button>
          </div>
        </div>

        <div class="mt-5 grid gap-4">
          <div>
            <div class="flex justify-between text-[13px] font-semibold text-slate-700"><span>Chiều cao</span><span><span id="height-display">165</span> cm</span></div>
            <input id="height" type="range" min="140" max="195" value="165" class="w-full mt-1.5">
          </div>
          <div>
            <div class="flex justify-between text-[13px] font-semibold text-slate-700"><span>Cân nặng</span><span><span id="weight-display">68</span> kg</span></div>
            <input id="weight" type="range" min="40" max="130" value="68" class="w-full mt-1.5">
          </div>
          <div>
            <div class="flex justify-between text-[13px] font-semibold text-slate-700"><span>Độ tuổi</span><span><span id="age-display">32</span> tuổi</span></div>
            <input id="age" type="range" min="18" max="70" value="32" class="w-full mt-1.5">
          </div>
          <div class="flex gap-5 pt-1">
            <label class="flex items-center gap-2 text-[13px] cursor-pointer text-slate-700"><input type="radio" name="gender" value="female" checked> Nữ</label>
            <label class="flex items-center gap-2 text-[13px] cursor-pointer text-slate-700"><input type="radio" name="gender" value="male"> Nam</label>
          </div>
        </div>

        <!-- Nút xem kết quả / xác nhận hoàn tất bản ngắn (không bắt nhập SĐT) -->
        <div class="mt-6">
          <button type="button" onclick="confirmQuickResultView()" class="w-full h-11 rounded-full bg-[#0E3B54] hover:bg-[#144d6d] text-white font-bold text-[13.5px] flex items-center justify-center gap-2 transition shadow-sm cursor-pointer">
            <i class="fa-solid fa-chart-simple"></i> Xem tổng hợp kết quả &amp; bước tiếp theo
          </button>
        </div>
      </div>

      <!-- Cột kết quả tức thì (Không cần SĐT) -->
      <div id="quick-result-column" class="md:col-span-6 bg-[#FFFBF5] rounded-2xl border border-[#F5EFE6] p-4 sm:p-6 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-2 mb-3">
            <span class="text-[12px] font-bold text-slate-500 uppercase tracking-wider">Kết quả sàng lọc sơ bộ</span>
            <span id="quick-nextstep-pill" class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">Chỉ dẫn bước tiếp theo</span>
          </div>

          <div class="grid grid-cols-3 gap-2 sm:gap-3">
            <div class="bg-white rounded-xl p-3 border border-[#F5EFE6] text-center sm:text-left">
              <div class="text-[10px] sm:text-[11px] opacity-60">BMI</div>
              <div id="bmi-val" class="text-[20px] sm:text-[24px] font-extrabold text-slate-800">25.0</div>
              <div id="bmi-status" class="text-[10px] sm:text-[11px] font-bold text-amber-600">Mức cần chú ý</div>
              <div class="mt-2 h-1.5 bg-[#F5EFE6] rounded-full overflow-hidden"><div id="bmi-bar" class="h-full w-[60%] bg-[#F59E0B]"></div></div>
            </div>
            <div class="bg-white rounded-xl p-3 border border-[#F5EFE6] text-center sm:text-left">
              <div class="text-[10px] sm:text-[11px] opacity-60">BMR</div>
              <div class="flex items-baseline justify-center sm:justify-start gap-0.5"><span id="bmr-val" class="text-[17px] sm:text-[20px] font-extrabold text-slate-800">1,420</span><span class="text-[10px]">kcal</span></div>
              <div class="text-[9px] sm:text-[10px] opacity-60 mt-1 leading-tight">Chuyển hóa nghỉ</div>
            </div>
            <div class="bg-white rounded-xl p-3 border border-[#F5EFE6] text-center sm:text-left">
              <div class="text-[10px] sm:text-[11px] opacity-60">TDEE</div>
              <div class="flex items-baseline justify-center sm:justify-start gap-0.5"><span id="tdee-val" class="text-[17px] sm:text-[20px] font-extrabold text-slate-800">1,952</span><span class="text-[10px]">kcal</span></div>
              <div class="text-[9px] sm:text-[10px] opacity-60 mt-1 leading-tight">Năng lượng/ngày</div>
            </div>
          </div>

          <!-- Chỉ dẫn bước tiếp theo (không gắn màu với chẩn đoán hoặc tự đề nghị số kg/gói mua) -->
          <div class="mt-4 bg-[#1E293B] text-white rounded-xl p-4 sm:p-5">
            <div class="flex items-center justify-between gap-2">
              <span class="text-[13px] font-bold text-[#A3D129] flex items-center gap-1.5"><i class="fa-solid fa-compass"></i> Chỉ dẫn bước tiếp theo</span>
              <span class="text-[10px] bg-white/10 px-2 py-0.5 rounded text-slate-300">Sàng lọc ban đầu</span>
            </div>
            <div id="quick-guidance-text" class="text-[12.5px] sm:text-[13px] text-slate-200 mt-2.5 leading-[1.6]">
              Chỉ số BMI, BMR và TDEE ước tính từ dữ liệu bạn nhập giúp bạn hình dung mức năng lượng nền hiện tại. Nếu bạn muốn đánh giá thêm bệnh sử, thuốc hoặc thói quen sinh hoạt, bạn có thể bổ sung sang <strong>CHECK Plus</strong> hoặc chủ động chọn một hình thức hỗ trợ bên dưới.
            </div>
            <p class="text-[10.5px] text-slate-400 mt-2.5 italic leading-relaxed">
              * Lưu ý: Kết quả mang tính sàng lọc tham khảo ban đầu, không phải chẩn đoán y khoa và không thay thế đánh giá trực tiếp của bác sĩ.
            </p>
          </div>
        </div>

        <!-- Bổ sung sang CHECK Plus sau bản ngắn (Có checkbox đồng ý mang theo trường chung) -->
        <div class="mt-4 pt-4 border-t border-[#E8DDD0]">
          <div class="bg-[#F2F9DE]/70 border border-[#A2CF27]/50 rounded-xl p-3.5">
            <div class="text-[12.5px] font-extrabold text-[#0E3B54] flex items-center gap-1.5">
              <i class="fa-solid fa-kit-medical text-[#75A015]"></i> Muốn đánh giá chi tiết hơn (bệnh sử, thuốc, lối sống)?
            </div>
            <label class="mt-1.5 flex items-start gap-2 text-[11.5px] text-slate-600 cursor-pointer select-none">
              <input type="checkbox" id="check5-prefill-consent" checked class="mt-0.5 accent-[#75A015] rounded">
              <span>Đồng ý chuyển tự động chiều cao, cân nặng, độ tuổi, giới tính &amp; mục tiêu đã chọn sang CHECK Plus.</span>
            </label>
            <button type="button" onclick="upgradeQuickToPlus()" class="mt-2.5 w-full sm:w-auto h-9 px-4 rounded-full bg-[#0E3B54] text-white text-[12px] font-bold inline-flex items-center justify-center gap-1.5 hover:bg-[#144d6d] transition cursor-pointer">
              <span>Bổ sung sang CHECK Plus</span> <i class="fa-solid fa-arrow-right text-[10px] text-[#A2CF27]"></i>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ========================================================= -->
    <!-- BƯỚC 04: TỰ CHỌN BƯỚC TIẾP THEO SAU KHI XEM KẾT QUẢ       -->
    <!-- ========================================================= -->
    <div id="quick-next-actions" class="mt-7 pt-6 border-t border-slate-100">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
        <div>
          <h3 class="text-[16px] sm:text-[18px] font-extrabold text-slate-900">Bước tiếp theo (Hoàn toàn tự chọn)</h3>
          <p class="text-[12.5px] text-slate-500">Bạn chỉ cần để lại thông tin liên hệ nếu chủ động muốn Gọn Khỏe hỗ trợ. Không yêu cầu liên hệ sẽ không tạo cuộc gọi lại.</p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
        <!-- Lựa chọn 1: Đồng hành 7 ngày (lựa chọn riêng, không phải gói CHECK thứ 3) -->
        <div class="rounded-2xl border border-[#DCEAE0] bg-[#F7FBF8] p-4 flex flex-col justify-between">
          <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#DFEFE4] text-[#0F5132] text-[10.5px] font-bold">Lựa chọn làm quen</span>
            <h4 class="mt-2 font-extrabold text-[15px] text-slate-900">Đồng hành 7 ngày</h4>
            <p class="mt-1 text-[12px] text-slate-600 leading-relaxed">Nhận hướng dẫn thói quen ăn uống và theo dõi cân nặng cơ bản trong 7 ngày cùng đội điều phối Gọn Khỏe.</p>
          </div>
          <button type="button" onclick="openVoluntaryContactBox('dong_hanh_7_ngay', 'Đăng ký Đồng hành 7 ngày')" class="mt-4 w-full h-10 rounded-full bg-white border border-[#0F5132] text-[#0F5132] hover:bg-[#0F5132] hover:text-white font-bold text-[12.5px] transition cursor-pointer">
            Chọn Đồng hành 7 ngày
          </button>
        </div>

        <!-- Lựa chọn 2: Trao đổi với Gọn Khỏe -->
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 flex flex-col justify-between">
          <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#EBF3F7] text-[#0E3B54] text-[10.5px] font-bold">Đội điều phối Trung tâm</span>
            <h4 class="mt-2 font-extrabold text-[15px] text-slate-900">Trao đổi với Gọn Khỏe</h4>
            <p class="mt-1 text-[12px] text-slate-600 leading-relaxed">Giải đáp thắc mắc về kết quả CHECK, quy trình khám bác sĩ (<?php echo $check_fee_disp; ?>) hoặc các chương trình tại Trung tâm Phú Mỹ Hưng.</p>
          </div>
          <button type="button" onclick="openVoluntaryContactBox('trao_doi_gon_khoe', 'Trao đổi với Gọn Khỏe')" class="mt-4 w-full h-10 rounded-full bg-[#A2CF27] hover:bg-[#8FB922] text-[#0E3B54] font-bold text-[12.5px] transition cursor-pointer">
            Trao đổi với Gọn Khỏe
          </button>
        </div>

        <!-- Lựa chọn 3: Đặt trải nghiệm ở điểm đang mở (chỉ mở nếu có điểm active + booking=1) -->
        <?php if (!empty($bookables)): ?>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4 flex flex-col justify-between">
          <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10.5px] font-bold">Điểm đối tác đang mở</span>
            <h4 class="mt-2 font-extrabold text-[15px] text-slate-900">Đặt trải nghiệm tại điểm</h4>
            <p class="mt-1 text-[12px] text-slate-600 leading-relaxed">Chọn điểm đối tác gần bạn đang mở tiếp nhận để trải nghiệm thực tế.</p>
          </div>
          <div class="mt-4 flex flex-col gap-1.5">
            <?php foreach ($bookables as $bp): ?>
            <a href="<?php echo base_url() . 'dia-diem/' . htmlspecialchars($bp['cslug']); ?>#dat-trai-nghiem" class="w-full h-9 px-3 rounded-full bg-[#0E3B54] hover:bg-[#144d6d] text-white font-bold text-[12px] flex items-center justify-center gap-1 transition">
              <?php echo htmlspecialchars($bp['cname']); ?> <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
            <?php endforeach; ?>
          </div>
        </div>
        <?php else: ?>
        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 flex flex-col justify-between">
          <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-slate-200 text-slate-700 text-[10.5px] font-bold">Danh mục Trung tâm</span>
            <h4 class="mt-2 font-extrabold text-[15px] text-slate-900">Tìm hiểu Chương trình &amp; Giá</h4>
            <p class="mt-1 text-[12px] text-slate-600 leading-relaxed">Xem đầy đủ danh mục CHECK → LOSE → KEEP → REMIT tại Trung tâm Phú Mỹ Hưng trước khi quyết định.</p>
          </div>
          <a href="<?php echo base_url(); ?>chuong-trinh" class="mt-4 w-full h-10 rounded-full bg-white border border-slate-300 hover:border-[#0E3B54] text-slate-800 font-bold text-[12.5px] flex items-center justify-center gap-1.5 transition">
            Xem Chương trình &amp; Giá <i class="fa-solid fa-arrow-right text-[10px]"></i>
          </a>
        </div>
        <?php endif; ?>
      </div>

      <!-- Form liên hệ tự nguyện (Mặc định ẨN, chỉ mở khi khách chủ động bấm chọn) -->
      <div id="voluntary-contact-box" class="hidden mt-5 rounded-2xl border-2 border-[#A2CF27] bg-[#F7FBEA] p-4 sm:p-6">
        <div class="flex items-start justify-between gap-2">
          <div>
            <h4 id="vc-title" class="text-[16px] font-extrabold text-[#0E3B54]">Trao đổi với Gọn Khỏe</h4>
            <p class="text-[12px] text-slate-600 mt-0.5">Yêu cầu được chuyển tới Đội điều phối Trung tâm Gọn Khỏe. Bạn có thể đóng khung này bất kỳ lúc nào nếu chưa muốn liên hệ.</p>
          </div>
          <button type="button" onclick="closeVoluntaryContactBox()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-500 hover:text-slate-800 grid place-items-center cursor-pointer" title="Không cần liên hệ"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <form id="vc-form" onsubmit="submitVoluntaryContact(event)" class="mt-4 grid sm:grid-cols-3 gap-3">
          <input type="hidden" id="vc-intent" value="trao_doi_gon_khoe">
          <input type="text" id="vc-name" placeholder="Họ và tên của bạn *" required class="h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#75A015]">
          <input type="tel" id="vc-phone" placeholder="Số điện thoại liên hệ *" required class="h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#75A015]">
          <button type="submit" id="vc-submit-btn" class="h-11 px-5 rounded-xl bg-[#0E3B54] hover:bg-[#144d6d] text-white font-bold text-[13px] transition cursor-pointer">
            Gửi yêu cầu hỗ trợ
          </button>
        </form>
        <div id="vc-feedback" class="hidden mt-3 text-[12.5px] font-semibold"></div>
      </div>
    </div>
  </section>

  <!-- ========================================================= -->
  <!-- PANEL 2: CHECK PLUS (BẢN CHI TIẾT - VÀO THẲNG ĐƯỢC)       -->
  <!-- ========================================================= -->
  <section id="panel-check-plus" class="hidden mt-6 bg-white rounded-2xl sm:rounded-3xl border border-[#DCEAC7] soft-shadow p-5 sm:p-8">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 pb-5 border-b border-slate-100">
      <div>
        <span class="inline-block px-3 py-1 rounded-full bg-[#EFF6E4] text-[#4A6B0A] text-[11px] font-bold uppercase tracking-wider">Sàng lọc &amp; Hồ sơ sức khỏe 6 bước</span>
        <h2 class="mt-2 text-[22px] sm:text-[28px] font-extrabold text-slate-900">CHECK Plus – Đánh giá chi tiết gửi Bác sĩ</h2>
        <p class="mt-1.5 text-[13.5px] text-slate-600 max-w-[640px]">
          Bạn có thể thực hiện CHECK Plus trực tiếp mà không cần làm bản ngắn trước. Hệ thống tổng hợp bệnh sử, dấu hiệu cảnh báo, thuốc/dị ứng và lối sống để chuyển cho Bác sĩ Qcare.
        </p>
      </div>
      <div class="flex flex-wrap gap-2 shrink-0">
        <button type="button" onclick="openCheckPlusModal({source: 'check_page_plus', prefillFromCheck5: false})" class="h-11 px-6 rounded-full bg-[#0E3B54] hover:bg-[#144d6d] text-white font-bold text-[13.5px] flex items-center gap-2 transition shadow-md cursor-pointer">
          <i class="fa-solid fa-kit-medical text-[#A2CF27]"></i> Mở biểu mẫu CHECK Plus
        </button>
        <button type="button" onclick="switchCheckVariant('quick')" class="h-11 px-5 rounded-full border border-slate-300 hover:border-[#A2CF27] text-slate-700 font-bold text-[13px] transition cursor-pointer">
          Chuyển sang CHECK 5 phút
        </button>
      </div>
    </div>

    <div class="mt-5 grid sm:grid-cols-3 gap-4 text-[12.5px] text-slate-600">
      <div class="p-4 rounded-2xl bg-[#F8FAF4] border border-[#E8EFE0]">
        <div class="font-bold text-[#0E3B54] mb-1"><i class="fa-solid fa-notes-medical text-[#75A015] mr-1"></i> Tiền sử &amp; Cảnh báo</div>
        Ghi nhận bệnh lý nền, dấu hiệu cảnh báo cần ưu tiên y khoa. Các ca cảnh báo đi thẳng nhánh chuyên môn, không gợi ý mua gói.
      </div>
      <div class="p-4 rounded-2xl bg-[#F8FAF4] border border-[#E8EFE0]">
        <div class="font-bold text-[#0E3B54] mb-1"><i class="fa-solid fa-pills text-[#75A015] mr-1"></i> Thuốc, Dị ứng &amp; Lối sống</div>
        Hỗ trợ Bác sĩ nắm trước thuốc đang dùng, tiền sử dị ứng và thói quen vận động – giấc ngủ trước buổi khám.
      </div>
      <div class="p-4 rounded-2xl bg-[#F8FAF4] border border-[#E8EFE0]">
        <div class="font-bold text-[#0E3B54] mb-1"><i class="fa-solid fa-user-doctor text-[#75A015] mr-1"></i> Gửi trực tiếp đến Bác sĩ</div>
        Có mã hồ sơ riêng, tùy chọn sao chép tóm tắt hoặc xóa dữ liệu tạm trên thiết bị sau khi hoàn tất.
      </div>
    </div>
  </section>
</main>

<script>
(function() {
  var initialVariant   = '<?php echo addslashes($variant); ?>';
  var initialSrc       = '<?php echo addslashes($src); ?>';
  var initialPlacement = '<?php echo addslashes($placement); ?>';

  // Lưu nguồn web/QR vào sessionStorage để giữ nguyên khi đổi bản (không lưu PII)
  try {
    if (initialSrc) sessionStorage.setItem('gx_check_src', initialSrc);
    if (initialPlacement) sessionStorage.setItem('gx_check_placement', initialPlacement);
  } catch (e) {}

  function getSavedSourceMeta() {
    try {
      return {
        src: sessionStorage.getItem('gx_check_src') || initialSrc || '',
        placement: sessionStorage.getItem('gx_check_placement') || initialPlacement || ''
      };
    } catch (e) {
      return { src: initialSrc, placement: initialPlacement };
    }
  }

  // Ghi nhận 1 lần open/start theo phiên (không đếm trùng khi đổi bản)
  function trackCheckFlowEvent(eventName, stepName) {
    try {
      var dedupKey = 'gx_ev_sent_' + eventName;
      if ((eventName === 'open' || eventName === 'start') && sessionStorage.getItem(dedupKey) === '1') {
        return;
      }
      if (eventName === 'open' || eventName === 'start') {
        sessionStorage.setItem(dedupKey, '1');
      }
      if (typeof trackCheckPlusEvent === 'function') {
        trackCheckPlusEvent(eventName, stepName || 'check_flow', '');
      }
    } catch (e) {}
  }

  window.switchCheckVariant = function(variant) {
    var quickPanel = document.getElementById('panel-check-quick');
    var plusPanel  = document.getElementById('panel-check-plus');
    var btnQuick   = document.getElementById('tab-btn-quick');
    var btnPlus    = document.getElementById('tab-btn-plus');

    if (variant === 'plus') {
      if (quickPanel) quickPanel.classList.add('hidden');
      if (plusPanel)  plusPanel.classList.remove('hidden');
      if (btnQuick)   btnQuick.className = 'text-left p-4 sm:p-5 rounded-2xl border-2 border-slate-200 bg-white hover:border-[#A2CF27] transition cursor-pointer flex items-start justify-between gap-3';
      if (btnPlus)    btnPlus.className  = 'text-left p-4 sm:p-5 rounded-2xl border-2 border-[#0E3B54] bg-[#F2F7FA] shadow-sm transition cursor-pointer flex items-start justify-between gap-3';
    } else {
      if (quickPanel) quickPanel.classList.remove('hidden');
      if (plusPanel)  plusPanel.classList.add('hidden');
      if (btnQuick)   btnQuick.className = 'text-left p-4 sm:p-5 rounded-2xl border-2 border-[#A2CF27] bg-[#F7FBEA] shadow-sm transition cursor-pointer flex items-start justify-between gap-3';
      if (btnPlus)    btnPlus.className  = 'text-left p-4 sm:p-5 rounded-2xl border-2 border-slate-200 bg-white hover:border-[#0E3B54] transition cursor-pointer flex items-start justify-between gap-3';
    }

    // Cập nhật URL sạch giữ nguyên src & placement (tuyệt đối không đưa PII vào URL)
    try {
      var meta = getSavedSourceMeta();
      var params = new URLSearchParams();
      params.set('variant', variant);
      if (meta.src) params.set('src', meta.src);
      if (meta.placement) params.set('placement', meta.placement);
      var newUrl = window.location.pathname + '?' + params.toString();
      window.history.replaceState({}, '', newUrl);
    } catch (e) {}
  };

  window.upgradeQuickToPlus = function() {
    var consentEl = document.getElementById('check5-prefill-consent');
    var allowPrefill = consentEl ? consentEl.checked : false;
    window.switchCheckVariant('plus');
    if (typeof openCheckPlusModal === 'function') {
      openCheckPlusModal({ source: 'check5_upgrade', prefillFromCheck5: allowPrefill });
    }
  };

  // Cập nhật hướng dẫn trung tính cho bản ngắn CHECK 5 phút (không chẩn đoán / không ép gói kg)
  function updateQuickNeutralGuidance() {
    var bmiEl = document.getElementById('bmi-val');
    var pillEl = document.getElementById('quick-nextstep-pill');
    var textEl = document.getElementById('quick-guidance-text');
    if (!bmiEl || !textEl) return;

    var bmi = parseFloat(bmiEl.textContent);
    if (isNaN(bmi)) return;

    if (bmi < 18.5) {
      if (pillEl) {
        pillEl.textContent = 'Ưu tiên tham vấn chuyên môn';
        pillEl.className = 'px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-100 text-blue-800';
      }
      textEl.innerHTML = 'Chỉ số BMI hiện tại dưới 18.5. Bạn không nên tự áp dụng chế độ giảm cân mà nên trao đổi với Bác sĩ hoặc chuyên gia dinh dưỡng nếu muốn đánh giá thể trạng và thành phần cơ – mỡ.';
    } else if (bmi < 23.0) {
      if (pillEl) {
        pillEl.textContent = 'Gợi ý: Duy trì & Theo dõi';
        pillEl.className = 'px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800';
      }
      textEl.innerHTML = 'Chỉ số BMI đang ở mức cân đối. Bước tiếp theo phù hợp là duy trì lối sống lành mạnh, theo dõi thành phần cơ – mỡ định kỳ hoặc làm thêm <strong>CHECK Plus</strong> nếu bạn có quan tâm về sức khỏe chuyển hóa.';
    } else if (bmi < 25.0) {
      if (pillEl) {
        pillEl.textContent = 'Gợi ý: Sàng lọc thêm hoặc Đồng hành';
        pillEl.className = 'px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800';
      }
      textEl.innerHTML = 'Chỉ số BMI đang ở ngưỡng cần lưu ý. Bạn có thể bổ sung sang <strong>CHECK Plus</strong> để sàng lọc yếu tố lối sống/bệnh sử, hoặc chọn <strong>Đồng hành 7 ngày</strong> / <strong>Trao đổi với Gọn Khỏe</strong> để được định hướng phù hợp.';
    } else {
      if (pillEl) {
        pillEl.textContent = 'Gợi ý: Đánh giá chuyên sâu cùng Bác sĩ';
        pillEl.className = 'px-2.5 py-1 rounded-full text-[11px] font-bold bg-orange-100 text-orange-800';
      }
      textEl.innerHTML = 'Chỉ số BMI hiện ở mức cao hơn ngưỡng tham chiếu. Bước tiếp theo nên ưu tiên làm <strong>CHECK Plus</strong> (khai báo tiền sử, thuốc, xét nghiệm) hoặc chủ động <strong>Trao đổi với Gọn Khỏe</strong> để Bác sĩ đánh giá an toàn trước khi chọn bất kỳ kế hoạch nào.';
    }
  }

  window.confirmQuickResultView = function() {
    updateQuickNeutralGuidance();
    trackCheckFlowEvent('result_viewed', 'check_quick_result');
    var box = document.getElementById('quick-result-column');
    if (box) box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  };

  window.openVoluntaryContactBox = function(intentCode, titleText) {
    var box = document.getElementById('voluntary-contact-box');
    var titleEl = document.getElementById('vc-title');
    var intentEl = document.getElementById('vc-intent');
    var fb = document.getElementById('vc-feedback');
    if (titleEl) titleEl.textContent = titleText;
    if (intentEl) intentEl.value = intentCode;
    if (fb) { fb.classList.add('hidden'); fb.textContent = ''; }
    if (box) {
      box.classList.remove('hidden');
      box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
  };

  window.closeVoluntaryContactBox = function() {
    var box = document.getElementById('voluntary-contact-box');
    if (box) box.classList.add('hidden');
  };

  window.submitVoluntaryContact = function(e) {
    e.preventDefault();
    var name   = (document.getElementById('vc-name') || {}).value || '';
    var phone  = (document.getElementById('vc-phone') || {}).value || '';
    var intent = (document.getElementById('vc-intent') || {}).value || 'trao_doi_gon_khoe';
    var btn    = document.getElementById('vc-submit-btn');
    var fb     = document.getElementById('vc-feedback');
    var meta   = getSavedSourceMeta();

    var h = (document.getElementById('height') || {}).value || '';
    var w = (document.getElementById('weight') || {}).value || '';
    var bmi = (document.getElementById('bmi-val') || {}).textContent || '';
    var bmr = (document.getElementById('bmr-val') || {}).textContent || '';
    var tdee = (document.getElementById('tdee-val') || {}).textContent || '';

    var fd = new URLSearchParams();
    fd.append('name', name.trim());
    fd.append('phone', phone.trim());
    fd.append('package', intent + (meta.src ? (' | src:' + meta.src) : '') + (meta.placement ? (' | pl:' + meta.placement) : ''));
    fd.append('height', h);
    fd.append('weight', w);
    fd.append('bmi', bmi);
    fd.append('bmr', bmr);
    fd.append('tdee', tdee);

    if (btn) { btn.disabled = true; btn.textContent = 'Đang gửi...'; }
    fetch('<?php echo base_url(); ?>ajax_actions/booking', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: fd.toString()
    })
    .then(function(r) { return r.json(); })
    .then(function(res) {
      if (btn) { btn.disabled = false; btn.textContent = 'Gửi yêu cầu hỗ trợ'; }
      if (fb) {
        fb.classList.remove('hidden');
        if (res.status === 'success') {
          fb.className = 'mt-3 p-3 rounded-xl bg-emerald-100 text-emerald-900 text-[12.5px] font-semibold';
          fb.textContent = res.message || 'Đã ghi nhận yêu cầu hỗ trợ của bạn!';
          document.getElementById('vc-form').reset();
          trackCheckFlowEvent('submit_success', 'check_quick_' + intent);
        } else {
          fb.className = 'mt-3 p-3 rounded-xl bg-rose-100 text-rose-800 text-[12.5px] font-semibold';
          fb.textContent = res.message || 'Vui lòng kiểm tra lại họ tên và số điện thoại.';
        }
      }
    })
    .catch(function() {
      if (btn) { btn.disabled = false; btn.textContent = 'Gửi yêu cầu hỗ trợ'; }
      if (fb) {
        fb.classList.remove('hidden');
        fb.className = 'mt-3 p-3 rounded-xl bg-rose-100 text-rose-800 text-[12.5px] font-semibold';
        fb.textContent = 'Kết nối bị gián đoạn, vui lòng thử lại sau.';
      }
    });
  };

  document.addEventListener('DOMContentLoaded', function() {
    window.switchCheckVariant(initialVariant);
    trackCheckFlowEvent('open', 'check_' + initialVariant);

    // Lắng nghe thay đổi thanh trượt để cập nhật chỉ dẫn trung tính
    ['height', 'weight', 'age'].forEach(function(id) {
      var el = document.getElementById(id);
      if (el) el.addEventListener('input', function() {
        trackCheckFlowEvent('start', 'check_quick');
        setTimeout(updateQuickNeutralGuidance, 30);
      });
    });
    document.querySelectorAll('input[name="gender"]').forEach(function(r) {
      r.addEventListener('change', function() { setTimeout(updateQuickNeutralGuidance, 30); });
    });
    setTimeout(updateQuickNeutralGuidance, 120);

    // Nếu vào trực tiếp /check?variant=plus thì tự mở biểu mẫu CHECK Plus ngay
    if (initialVariant === 'plus' && typeof openCheckPlusModal === 'function') {
      setTimeout(function() {
        openCheckPlusModal({ source: 'direct_plus_url', prefillFromCheck5: false });
      }, 220);
    }
  });
})();
</script>

<?php
  $this->load->view('modules/mod_footer');
  $this->load->view('footer');
?>
