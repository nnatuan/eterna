<?php
class ajax_actions extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        // Hỗ trợ CORS để trang qcare_track có thể gọi API đẩy hồ sơ sang CSDL gon_khoe
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            exit(0);
        }
        $this->load->database();
        $this->load->helper('ap_db');
        $this->load->helper('ap_object');
        $this->load->helper('ap_function');
        $this->load->helper('ap_view');
        $this->load->helper('ap_module');
        $this->load->helper('ap_cart');
        $this->load->helper('ap_mail');
        date_default_timezone_set('Asia/Saigon');
    }

    function create_slug($string)
    {
        $search = array(
            '#(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)#',
            '#(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)#',
            '#(ì|í|ị|ỉ|ĩ)#',
            '#(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)#',
            '#(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)#',
            '#(ỳ|ý|ỵ|ỷ|ỹ)#',
            '#(đ)#',
            '#(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)#',
            '#(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)#',
            '#(Ì|Í|Ị|Ỉ|Ĩ)#',
            '#(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)#',
            '#(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)#',
            '#(Ỳ|Ý|Ỵ|Ỷ|Ỹ)#',
            '#(Đ)#',
            "/[^a-zA-Z0-9\-\_]/",
        );
        $replace = array(
            'a', 'e', 'i', 'o', 'u', 'y', 'd',
            'A', 'E', 'I', 'O', 'U', 'Y', 'D',
            '-',
        );
        $string = preg_replace($search, $replace, $string);
        $string = preg_replace('/(-)+/', '-', $string);
        $string = strtolower($string);
        return $string;
    }

    /**
     * Nạp cấu hình nghiệp vụ Ruleset phân loại 4 màu & mapping gói từ bảng riêng `tcheck_rulesets`
     */
    private function get_check_plus_ruleset()
    {
        $default = array(
            'ruleset_version' => 'ruleset_v1.0_20261031',
            'form_version'    => 'check_plus_v1.1',
            'consent_version' => 'consent_v1.0_20261031',
            'bmi_thresholds'  => array(
                'underweight' => 18.5,
                'overweight'  => 23.0,
                'obese_1'     => 25.0,
                'obese_2'     => 30.0
            ),
            'waist_thresholds' => array(
                'female' => 80.0,
                'male'   => 90.0
            ),
            'packages' => array(
                'gon-3-5' => array(
                    'code'  => 'gon-3-5',
                    'title' => 'GỌN 3 / GỌN 5 – chương trình để tìm hiểu',
                    'msg'   => 'Chương trình có thể phù hợp để tìm hiểu'
                ),
                'gon-10' => array(
                    'code'  => 'gon-10',
                    'title' => 'GỌN 10 – chương trình để tìm hiểu',
                    'msg'   => 'Bác sĩ sẽ xác nhận mục tiêu và liệu trình'
                ),
                'remit' => array(
                    'code'  => 'remit',
                    'title' => 'REMIT – đánh giá chuyển hóa',
                    'msg'   => 'Cần xét nghiệm và đánh giá chuyên môn'
                ),
                'medical' => array(
                    'code'  => 'medical',
                    'title' => 'GỌN KHỎE MEDICAL – đánh giá phù hợp',
                    'msg'   => 'Ưu tiên tư vấn bác sĩ trước khi chọn gói'
                ),
                'keep' => array(
                    'code'  => 'keep',
                    'title' => 'GỌN KHỎE KEEP – duy trì kết quả',
                    'msg'   => 'Chương trình duy trì kết quả để tìm hiểu'
                )
            )
        );

        $this->db->select('cruleset_version, cform_version, cconsent_version, cconfig_json');
        $this->db->from('tcheck_rulesets');
        $this->db->where('nis_active', 1);
        $this->db->order_by('nid', 'DESC');
        $this->db->limit(1);
        $q = $this->db->get();
        if ($q && $q->num_rows() > 0) {
            $row = $q->row_array();
            if (!empty($row['cconfig_json'])) {
                $decoded = @json_decode($row['cconfig_json'], true);
                if (is_array($decoded)) {
                    $default = array_replace_recursive($default, $decoded);
                }
            }
            if (!empty($row['cruleset_version'])) $default['ruleset_version'] = $row['cruleset_version'];
            if (!empty($row['cform_version']))    $default['form_version']    = $row['cform_version'];
            if (!empty($row['cconsent_version'])) $default['consent_version'] = $row['cconsent_version'];
        }
        return $default;
    }

    /**
     * Đánh giá phân loại 4 màu (RED > ORANGE > YELLOW > GREEN / INCOMPLETE) & Gợi ý tối đa 2 gói
     */
    private function evaluate_check_plus($input, $ruleset)
    {
        $height      = isset($input['height']) && $input['height'] !== '' ? floatval($input['height']) : 0;
        $weight      = isset($input['weight']) && $input['weight'] !== '' ? floatval($input['weight']) : 0;
        $waist       = isset($input['waist']) && $input['waist'] !== '' ? floatval($input['waist']) : 0;
        $target_kg   = isset($input['target_kg']) && $input['target_kg'] !== '' ? floatval($input['target_kg']) : 0;
        $birth_year  = isset($input['birth_year']) && $input['birth_year'] !== '' ? intval($input['birth_year']) : 0;
        $gender      = isset($input['gender']) ? trim($input['gender']) : 'Nữ';
        $health_goal = isset($input['health_goal']) ? trim($input['health_goal']) : '';
        $conditions  = isset($input['conditions_list']) && is_array($input['conditions_list']) ? $input['conditions_list'] : array();
        $red_flags   = isset($input['red_flags_list']) && is_array($input['red_flags_list']) ? $input['red_flags_list'] : array();

        $bmi = 0;
        $bmi_cat = 'Chưa đủ dữ liệu';
        if ($height >= 100 && $height <= 230 && $weight >= 25 && $weight <= 250) {
            $h_m = $height / 100.0;
            $bmi = round($weight / ($h_m * $h_m), 1);
            if ($bmi < 18.5) {
                $bmi_cat = 'Thiếu cân (BMI < 18.5)';
            } elseif ($bmi < 23.0) {
                $bmi_cat = 'Bình thường (BMI 18.5 – 22.9)';
            } elseif ($bmi < 25.0) {
                $bmi_cat = 'Tiền thừa cân (BMI 23.0 – 24.9)';
            } elseif ($bmi < 30.0) {
                $bmi_cat = 'Thừa cân độ 1 (BMI 25.0 – 29.9)';
            } else {
                $bmi_cat = 'BMI từ 30 trở lên';
            }
        }

        $emergency_codes = array(
            'chest_pain'             => 'Đau ngực mới xuất hiện hoặc dữ dội',
            'stroke_signs'           => 'Yếu liệt đột ngột, méo miệng hoặc khó nói',
            'severe_dyspnea'         => 'Khó thở nghiêm trọng',
            'syncope_altered_mental' => 'Ngất hoặc rối loạn ý thức',
            'acute_severe_condition' => 'Nôn nhiều, mất nước hoặc rối loạn đường huyết nghiêm trọng'
        );

        $reasons = array();
        $has_red = false;
        foreach ($red_flags as $rf) {
            if (isset($emergency_codes[$rf])) {
                $has_red = true;
                $reasons[] = 'Cảnh báo cấp cứu: ' . $emergency_codes[$rf];
            }
        }

        // 1. ƯU TIÊN CAO NHẤT: ĐỎ (RED)
        if ($has_red) {
            return array(
                'triage_color'         => 'RED',
                'triage_label'         => 'ĐỎ – Cảnh báo cấp cứu y tế',
                'bmi'                  => $bmi > 0 ? $bmi : null,
                'bmi_category'         => $bmi_cat,
                'reasons'              => $reasons,
                'recommended_packages' => array(),
                'ruleset_version'      => $ruleset['ruleset_version']
            );
        }

        // 2. KIỂM TRA ĐỦ DỮ LIỆU QUAN TRỌNG (Thiếu dữ liệu != Xanh)
        if ($bmi <= 0 || empty($conditions) || empty($red_flags)) {
            $missing_reasons = array();
            if ($bmi <= 0) $missing_reasons[] = 'Chưa có chiều cao/cân nặng hợp lệ để tính BMI';
            if (empty($conditions)) $missing_reasons[] = 'Chưa chọn mục Tiền sử bệnh lý nền (Bước 2)';
            if (empty($red_flags)) $missing_reasons[] = 'Chưa xác nhận Sàng lọc dấu hiệu cảnh báo (Bước 3)';
            return array(
                'triage_color'         => 'INCOMPLETE',
                'triage_label'         => 'CHƯA ĐỦ DỮ LIỆU – Cần bổ sung thông tin',
                'bmi'                  => $bmi > 0 ? $bmi : null,
                'bmi_category'         => $bmi_cat,
                'reasons'              => $missing_reasons,
                'recommended_packages' => array(),
                'ruleset_version'      => $ruleset['ruleset_version']
            );
        }

        // 3. MÀU CAM (ORANGE): Tiền sử/hoàn cảnh cần bác sĩ đánh giá trước khi chọn gói
        $orange_codes = array(
            'pregnancy_lactation' => 'Đang mang thai hoặc cho con bú',
            'cardiovascular'      => 'Bệnh tim mạch / Tiền sử đột quỵ',
            'kidney_disease'      => 'Bệnh thận cần đánh giá chuyên khoa',
            'active_cancer'       => 'Bệnh ung thư đang điều trị',
            'eating_disorder'     => 'Rối loạn ăn uống cần bác sĩ đánh giá'
        );
        $has_orange = false;
        foreach ($conditions as $c) {
            if (isset($orange_codes[$c])) {
                $has_orange = true;
                $reasons[] = $orange_codes[$c];
            }
        }
        if (in_array('other_symptom_consult', $red_flags)) {
            $has_orange = true;
            $reasons[] = 'Có triệu chứng lâm sàng khác cần bác sĩ tư vấn trực tiếp';
        }
        $current_year = intval(date('Y'));
        if ($birth_year > 1900 && ($current_year - $birth_year) < 18) {
            $has_orange = true;
            $reasons[] = 'Người dưới 18 tuổi cần bác sĩ chuyên khoa đánh giá riêng';
        }
        if ($bmi < 18.5 && $health_goal !== 'Duy trì cân nặng / Giữ kết quả') {
            $has_orange = true;
            $reasons[] = 'BMI dưới 18.5 (Thiếu cân) cần bác sĩ đánh giá trước khi can thiệp cân nặng';
        }

        if ($has_orange) {
            $pkg_med = $ruleset['packages']['medical'];
            $pkg_med['reason'] = 'Hoàn cảnh/bệnh sử cần bác sĩ chuyên khoa thăm khám và cân nhắc trực tiếp trước khi chọn gói.';
            return array(
                'triage_color'         => 'ORANGE',
                'triage_label'         => 'CAM – Cần đánh giá bác sĩ trước lựa chọn gói',
                'bmi'                  => $bmi,
                'bmi_category'         => $bmi_cat,
                'reasons'              => $reasons,
                'recommended_packages' => array($pkg_med),
                'ruleset_version'      => $ruleset['ruleset_version']
            );
        }

        // 4. MÀU VÀNG (YELLOW): Có yếu tố nguy cơ chuyển hóa hoặc BMI tăng
        $yellow_codes = array(
            'prediabetes_dm' => 'Tiểu đường / Tiền tiểu đường',
            'hypertension'   => 'Tăng huyết áp',
            'dyslipidemia'   => 'Rối loạn mỡ máu',
            'fatty_liver'    => 'Gan nhiễm mỡ / Bệnh gan',
            'thyroid'        => 'Bệnh tuyến giáp',
            'pcos'           => 'Buồng trứng đa nang (PCOS)',
            'gerd'           => 'Bệnh dạ dày / Trào ngược (GERD)',
            'gout_joint'     => 'Gout / Thoái hóa khớp',
            'osa'            => 'Ngưng thở khi ngủ (OSA)',
            'unknown'        => 'Tiền sử bệnh nền chưa rõ / cần tầm soát'
        );
        $has_yellow = false;
        $metabolic_cond_count = 0;
        $has_glycemic_or_lipid = false;

        foreach ($conditions as $c) {
            if (isset($yellow_codes[$c])) {
                $has_yellow = true;
                $metabolic_cond_count++;
                $reasons[] = 'Yếu tố bệnh sử: ' . $yellow_codes[$c];
                if (in_array($c, array('prediabetes_dm', 'dyslipidemia', 'fatty_liver', 'pcos'))) {
                    $has_glycemic_or_lipid = true;
                }
            }
        }

        if ($bmi >= 23.0) {
            $has_yellow = true;
            $reasons[] = 'Chỉ số BMI tăng (' . $bmi . ' – ' . $bmi_cat . ')';
        }

        $waist_limit = ($gender === 'Nam') ? $ruleset['waist_thresholds']['male'] : $ruleset['waist_thresholds']['female'];
        if ($waist >= $waist_limit) {
            $has_yellow = true;
            $reasons[] = 'Vòng eo tăng (' . $waist . ' cm, ngưỡng tham chiếu ' . $waist_limit . ' cm)';
        }

        if ($has_yellow) {
            $recs = array();
            // Chọn tối đa 2 gói ưu tiên theo mục tiêu và bệnh sử
            if ($health_goal === 'Cải thiện đường huyết, mỡ máu, sức khỏe chuyển hóa' || $has_glycemic_or_lipid) {
                $p = $ruleset['packages']['remit'];
                $p['reason'] = 'Có yếu tố đường huyết/chuyển hóa cần xét nghiệm và đánh giá chuyên môn.';
                $recs['remit'] = $p;
            }
            if ($bmi >= 27.5 || $target_kg >= 7) {
                $p = $ruleset['packages']['gon-10'];
                $p['reason'] = 'Mục tiêu giảm cân nhiều hơn hoặc BMI cao; bác sĩ sẽ xác nhận mục tiêu và liệu trình.';
                $recs['gon-10'] = $p;
            } else {
                $p = $ruleset['packages']['gon-3-5'];
                $p['reason'] = 'Phù hợp tìm hiểu lộ trình giảm cân chuẩn có bác sĩ theo dõi.';
                $recs['gon-3-5'] = $p;
            }
            if ($bmi >= 30.0 || $metabolic_cond_count >= 2 || $health_goal === 'Cần bác sĩ đánh giá và tư vấn') {
                $p = $ruleset['packages']['medical'];
                $p['reason'] = 'Có phối hợp yếu tố nguy cơ hoặc BMI ≥ 30; ưu tiên tư vấn bác sĩ trước khi chọn gói.';
                $recs['medical'] = $p;
            }

            // Giữ tối đa 2 gói ưu tiên nhất
            $final_recs = array_slice(array_values($recs), 0, 2);
            return array(
                'triage_color'         => 'YELLOW',
                'triage_label'         => 'VÀNG – Cần đánh giá chuyển hóa',
                'bmi'                  => $bmi,
                'bmi_category'         => $bmi_cat,
                'reasons'              => $reasons,
                'recommended_packages' => $final_recs,
                'ruleset_version'      => $ruleset['ruleset_version']
            );
        }

        // 5. MÀU XANH (GREEN): Không phát hiện cảnh báo từ thông tin đã khai
        $reasons[] = 'Không phát hiện dấu hiệu cảnh báo hoặc bệnh nền nguy cơ từ thông tin đã khai (không đồng nghĩa "không bệnh").';
        $recs = array();
        if ($health_goal === 'Duy trì cân nặng / Giữ kết quả') {
            $p1 = $ruleset['packages']['keep'];
            $p1['reason'] = 'Phù hợp mục tiêu duy trì kết quả và quản lý thói quen bền vững.';
            $recs[] = $p1;
            $p2 = $ruleset['packages']['gon-3-5'];
            $p2['reason'] = 'Chương trình có thể phù hợp để tìm hiểu sau khi bác sĩ đánh giá.';
            $recs[] = $p2;
        } else {
            $p1 = $ruleset['packages']['gon-3-5'];
            $p1['reason'] = 'Nhóm nguy cơ thấp từ thông tin tự khai; cần bác sĩ đánh giá trước đăng ký.';
            $recs[] = $p1;
            $p2 = $ruleset['packages']['keep'];
            $p2['reason'] = 'Chương trình duy trì vóc dáng và thói quen sức khỏe chuyển hóa.';
            $recs[] = $p2;
        }

        return array(
            'triage_color'         => 'GREEN',
            'triage_label'         => 'XANH – Chưa phát hiện cảnh báo từ thông tin đã khai',
            'bmi'                  => $bmi,
            'bmi_category'         => $bmi_cat,
            'reasons'              => $reasons,
            'recommended_packages' => array_slice($recs, 0, 2),
            'ruleset_version'      => $ruleset['ruleset_version']
        );
    }

    function booking()
    {
        $name      = isset($_POST['name']) ? trim($_POST['name']) : '';
        $phone     = isset($_POST['phone']) ? trim($_POST['phone']) : '';
        $package   = isset($_POST['package']) ? trim($_POST['package']) : '';
        $height    = isset($_POST['height']) ? trim($_POST['height']) : '';
        $weight    = isset($_POST['weight']) ? trim($_POST['weight']) : '';
        $bmi       = isset($_POST['bmi']) ? trim($_POST['bmi']) : '';
        $bmr       = isset($_POST['bmr']) ? trim($_POST['bmr']) : '';
        $tdee      = isset($_POST['tdee']) ? trim($_POST['tdee']) : '';
        $intake_id = isset($_POST['intake_id']) ? trim($_POST['intake_id']) : '';

        // 1. Kiểm tra Họ và tên (ít nhất 3 ký tự)
        if (empty($name) || mb_strlen($name, 'UTF-8') < 3) {
            echo json_encode(array(
                'status'  => 'error',
                'field'   => 'name',
                'message' => 'Vui lòng nhập họ và tên đầy đủ của bạn.'
            ));
            exit();
        }

        // 2. Kiểm tra Số điện thoại (chỉ chứa chữ số, độ dài 9 - 12 số)
        if (empty($phone)) {
            echo json_encode(array(
                'status'  => 'error',
                'field'   => 'phone',
                'message' => 'Vui lòng nhập số điện thoại liên hệ.'
            ));
            exit();
        }

        if (preg_match('/[a-zA-Z]/', $phone)) {
            echo json_encode(array(
                'status'  => 'error',
                'field'   => 'phone',
                'message' => 'Số điện thoại không được chứa chữ cái. Vui lòng chỉ nhập chữ số (ví dụ: 035.353.8887).'
            ));
            exit();
        }

        $clean_phone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($clean_phone) < 9 || strlen($clean_phone) > 12) {
            echo json_encode(array(
                'status'  => 'error',
                'field'   => 'phone',
                'message' => "Số điện thoại '{$phone}' không hợp lệ (cần từ 9 đến 11 chữ số). Vui lòng kiểm tra lại."
            ));
            exit();
        }

        $clean_bmr  = !empty($bmr) ? intval(str_replace(array('.', ',', ' '), '', $bmr)) : NULL;
        $clean_tdee = !empty($tdee) ? intval(str_replace(array('.', ',', ' '), '', $tdee)) : NULL;

        $note = "Gói quan tâm: {$package} | Chiều cao: {$height}cm | Cân nặng: {$weight}kg | BMI: {$bmi} | BMR: {$bmr} | TDEE: {$tdee}" . (!empty($intake_id) ? " | IntakeID: {$intake_id}" : "");

        $data_insert = array(
            'cfullname' => $name,
            'cphone'    => $clean_phone,
            'cpackage'  => $package,
            'nheight'   => !empty($height) ? intval($height) : NULL,
            'fweight'   => !empty($weight) ? floatval($weight) : NULL,
            'fbmi'      => !empty($bmi) ? floatval($bmi) : NULL,
            'fbmr'      => $clean_bmr,
            'ftdee'     => $clean_tdee,
            'cnote'     => $note,
            'nstatus'   => 0,
            'ddate01'   => date('Y-m-d H:i:s'),
            'cip'       => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''
        );

        $this->db->insert('tbooking', $data_insert);
        $insert_id = $this->db->insert_id();

        $booking_code = !empty($intake_id) ? $intake_id : ('BK-' . date('Ymd') . '-' . str_pad($insert_id, 4, '0', STR_PAD_LEFT));

        echo json_encode(array(
            'status'       => 'success',
            'booking_code' => $booking_code,
            'submitted_at' => date('d/m/Y H:i:s'),
            'message'      => "Cảm ơn bạn {$name}! Gọn Khoẻ đã ghi nhận yêu cầu đặt lịch khám CHECK Bác sĩ với SĐT {$clean_phone}. Bác sĩ và Care Advisor sẽ liên hệ với bạn trong vòng 15 phút!"
        ));
        exit();
    }

    /**
     * Alias cho check_plus()
     */
    function check_plus()
    {
        $this->fast_track();
    }

    /**
     * Endpoint tiếp nhận hồ sơ GỌN KHỎE CHECK Plus (Hợp nhất Sàng lọc & Hồ sơ sức khỏe)
     */
    function fast_track()
    {
        $ruleset = $this->get_check_plus_ruleset();

        $intake_id        = isset($_POST['intake_id']) ? trim($_POST['intake_id']) : '';
        $name             = isset($_POST['name']) ? trim($_POST['name']) : '';
        $phone            = isset($_POST['phone']) ? trim($_POST['phone']) : '';
        $gender           = isset($_POST['gender']) ? trim($_POST['gender']) : 'Nữ';
        $birth_year       = isset($_POST['birth_year']) ? trim($_POST['birth_year']) : '';
        $height           = isset($_POST['height']) ? trim($_POST['height']) : '';
        $weight           = isset($_POST['weight']) ? trim($_POST['weight']) : '';
        $waist            = isset($_POST['waist']) ? trim($_POST['waist']) : '';
        $target_kg        = isset($_POST['target_kg']) ? trim($_POST['target_kg']) : '';
        $health_goal      = isset($_POST['goals']) ? trim($_POST['goals']) : '';
        $conditions       = isset($_POST['conditions']) ? trim($_POST['conditions']) : '';
        $conditions_codes = isset($_POST['conditions_codes']) ? trim($_POST['conditions_codes']) : '';
        $conditions_other = isset($_POST['conditions_other']) ? trim($_POST['conditions_other']) : '';
        $red_flags        = isset($_POST['red_flags']) ? trim($_POST['red_flags']) : '';
        $red_flags_codes  = isset($_POST['red_flags_codes']) ? trim($_POST['red_flags_codes']) : '';
        $medications      = isset($_POST['medications']) ? trim($_POST['medications']) : '';
        $allergies        = isset($_POST['allergies']) ? trim($_POST['allergies']) : '';
        $past_treatment   = isset($_POST['past_treatment']) ? trim($_POST['past_treatment']) : '';
        $family_history   = isset($_POST['family_history']) ? trim($_POST['family_history']) : '';
        $activity_level   = isset($_POST['activity_level']) ? trim($_POST['activity_level']) : '';
        $sleep_duration   = isset($_POST['sleep_duration']) ? trim($_POST['sleep_duration']) : '';
        $smoking          = isset($_POST['smoking']) ? trim($_POST['smoking']) : '';
        $alcohol          = isset($_POST['alcohol']) ? trim($_POST['alcohol']) : '';
        $lab_results      = isset($_POST['lab_results']) ? trim($_POST['lab_results']) : '';
        $lab_date         = isset($_POST['lab_date']) ? trim($_POST['lab_date']) : '';
        $obstacle         = isset($_POST['obstacle']) ? trim($_POST['obstacle']) : '';
        $note_extra       = isset($_POST['note']) ? trim($_POST['note']) : '';
        $consent_agreed   = isset($_POST['consent_agreed']) ? intval($_POST['consent_agreed']) : 0;
        $utm_source       = isset($_POST['utm_source']) ? trim($_POST['utm_source']) : '';

        // 1. Kiểm tra Consent bắt buộc (Mục 5 PDF)
        if ($consent_agreed !== 1) {
            echo json_encode(array(
                'status'  => 'error',
                'field'   => 'cp-consent',
                'message' => 'Vui lòng tích chọn đồng ý thu thập, xử lý và chuyển dữ liệu sức khỏe cho bác sĩ Qcare trước khi gửi hồ sơ.'
            ));
            exit();
        }

        // 2. Kiểm tra Họ và tên (ít nhất 2 ký tự)
        if (empty($name) || mb_strlen($name, 'UTF-8') < 2) {
            echo json_encode(array(
                'status'  => 'error',
                'field'   => 'ft-name',
                'message' => 'Vui lòng nhập đầy đủ họ và tên bệnh nhân.'
            ));
            exit();
        }

        // 3. Kiểm tra Số điện thoại
        if (empty($phone)) {
            echo json_encode(array(
                'status'  => 'error',
                'field'   => 'ft-phone',
                'message' => 'Vui lòng nhập số điện thoại để bác sĩ liên hệ phản hồi hồ sơ.'
            ));
            exit();
        }

        if (preg_match('/[a-zA-Z]/', $phone)) {
            echo json_encode(array(
                'status'  => 'error',
                'field'   => 'ft-phone',
                'message' => 'Số điện thoại không được chứa chữ cái. Vui lòng chỉ nhập chữ số.'
            ));
            exit();
        }

        $clean_phone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($clean_phone) < 9 || strlen($clean_phone) > 12) {
            echo json_encode(array(
                'status'  => 'error',
                'field'   => 'ft-phone',
                'message' => "Số điện thoại '{$phone}' không hợp lệ. Vui lòng nhập từ 9 đến 11 chữ số."
            ));
            exit();
        }

        // 4. Đánh giá phân loại 4 màu & gợi ý gói trên Server
        $cond_code_arr = !empty($conditions_codes) ? array_filter(array_map('trim', explode(',', $conditions_codes))) : array();
        $rf_code_arr   = !empty($red_flags_codes) ? array_filter(array_map('trim', explode(',', $red_flags_codes))) : array();

        $eval = $this->evaluate_check_plus(array(
            'height'          => $height,
            'weight'          => $weight,
            'waist'           => $waist,
            'target_kg'       => $target_kg,
            'birth_year'      => $birth_year,
            'gender'          => $gender,
            'health_goal'     => $health_goal,
            'conditions_list' => $cond_code_arr,
            'red_flags_list'  => $rf_code_arr
        ), $ruleset);

        $bmi = $eval['bmi'] ? $eval['bmi'] : 0;
        $triage_color = $eval['triage_color'];
        $triage_label = $eval['triage_label'];
        $triage_reasons_str = implode('; ', $eval['reasons']);

        $rec_titles = array();
        foreach ($eval['recommended_packages'] as $pkg) {
            $rec_titles[] = $pkg['title'];
        }
        $rec_pkgs_str = implode(' | ', $rec_titles);

        // 5. Tạo mã hồ sơ hợp nhất (patient_intake_id)
        if (empty($intake_id) || strpos($intake_id, 'GK-') !== 0) {
            $intake_id = 'GK-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid($clean_phone, true)), 0, 6));
        }

        // 6. Chống gửi trùng (Idempotency / Duplicate submission check trong 60 giây)
        $request_hash = hash('sha256', $clean_phone . '|' . $name . '|' . $height . '|' . $weight . '|' . $conditions_codes . '|' . $red_flags_codes);
        $recent_cutoff = date('Y-m-d H:i:s', time() - 60);
        $this->db->select('nid, cintake_id, ddate01');
        $this->db->from('tfast_track');
        $this->db->where('crequest_hash', $request_hash);
        $this->db->where('ddate01 >=', $recent_cutoff);
        $this->db->limit(1);
        $dup_q = $this->db->get();
        if ($dup_q && $dup_q->num_rows() > 0) {
            $dup_row = $dup_q->row_array();
            $existing_intake = !empty($dup_row['cintake_id']) ? $dup_row['cintake_id'] : $intake_id;
            echo json_encode(array(
                'status'               => 'success',
                'duplicate_prevented'  => true,
                'intake_id'            => $existing_intake,
                'submitted_at'         => date('d/m/Y H:i:s', strtotime($dup_row['ddate01'])),
                'triage_color'         => $triage_color,
                'triage_label'         => $triage_label,
                'triage_reasons'       => $eval['reasons'],
                'recommended_packages' => $eval['recommended_packages'],
                'ruleset_version'      => $ruleset['ruleset_version'],
                'expected_sla'         => 'Bác sĩ chuyên khoa và Care Advisor Qcare sẽ rà soát hồ sơ và liên hệ trong 15–30 phút (giờ làm việc).',
                'message'              => "Hồ sơ CHECK Plus (Mã: {$existing_intake}) của bạn đã được hệ thống ghi nhận. Bác sĩ chuyên khoa Gọn Khoẻ sẽ liên hệ qua số {$clean_phone}."
            ));
            exit();
        }

        // 7. Tách bạch 3 nhóm dữ liệu: patient_entered, calculated, clinician_verified (Mục 6 PDF)
        $patient_entered = array(
            'basic' => array(
                'fullname'    => $name,
                'phone'       => $clean_phone,
                'birth_year'  => !empty($birth_year) ? intval($birth_year) : 'unanswered',
                'gender'      => !empty($gender) ? $gender : 'unanswered',
                'height_cm'   => !empty($height) ? floatval($height) : 'unanswered',
                'weight_kg'   => !empty($weight) ? floatval($weight) : 'unanswered',
                'waist_cm'    => !empty($waist) ? floatval($waist) : 'unanswered',
                'target_kg'   => !empty($target_kg) ? floatval($target_kg) : 'unanswered',
                'health_goal' => !empty($health_goal) ? $health_goal : 'unanswered'
            ),
            'medical_history' => array(
                'selected_codes'  => $cond_code_arr,
                'selected_labels' => $conditions,
                'other_notes'     => !empty($conditions_other) ? $conditions_other : 'none'
            ),
            'red_flags' => array(
                'selected_codes'  => $rf_code_arr,
                'selected_labels' => $red_flags
            ),
            'medications_allergies' => array(
                'medications'    => !empty($medications) ? $medications : 'unanswered',
                'allergies'      => !empty($allergies) ? $allergies : 'unanswered',
                'past_treatment' => !empty($past_treatment) ? $past_treatment : 'unanswered',
                'family_history' => !empty($family_history) ? $family_history : 'unanswered'
            ),
            'lifestyle_labs' => array(
                'activity_level' => !empty($activity_level) ? $activity_level : 'unanswered',
                'sleep_duration' => !empty($sleep_duration) ? $sleep_duration : 'unanswered',
                'smoking'        => !empty($smoking) ? $smoking : 'unanswered',
                'alcohol'        => !empty($alcohol) ? $alcohol : 'unanswered',
                'lab_results'    => !empty($lab_results) ? $lab_results : 'unanswered',
                'lab_date'       => !empty($lab_date) ? $lab_date : 'unanswered',
                'extra_notes'    => !empty($note_extra) ? $note_extra : 'unanswered'
            )
        );

        $calculated = array(
            'bmi'                  => $bmi > 0 ? $bmi : null,
            'bmi_category'         => $eval['bmi_category'],
            'triage_color'         => $triage_color,
            'triage_label'         => $triage_label,
            'triage_reasons'       => $eval['reasons'],
            'recommended_packages' => $eval['recommended_packages'],
            'ruleset_version'      => $ruleset['ruleset_version'],
            'form_version'         => $ruleset['form_version'],
            'consent_version'      => $ruleset['consent_version'],
            'calculated_at'        => date('c')
        );

        $clinician_verified = array(
            'verification_status' => 'pending_clinician_review',
            'verified_by'         => null,
            'verified_at'         => null,
            'approved_package'    => null,
            'clinical_notes'      => null
        );

        $lifestyle_summary = array(
            'activity_level' => $activity_level,
            'sleep_duration' => $sleep_duration,
            'smoking'        => $smoking,
            'alcohol'        => $alcohol
        );

        // 8. Định dạng bản tóm tắt hồ sơ cho Bác sĩ
        $note_lines = array();
        $note_lines[] = "=== HỒ SƠ GỌN KHỎE CHECK PLUS ({$intake_id}) ===";
        $note_lines[] = "• Phân loại sàng lọc: [{$triage_color}] {$triage_label}";
        $note_lines[] = "• Lý do phân loại: " . $triage_reasons_str;
        if (!empty($rec_pkgs_str)) {
            $note_lines[] = "• Gói gợi ý tìm hiểu: " . $rec_pkgs_str;
        }
        $note_lines[] = "• Bệnh nhân: {$name} | SĐT: {$clean_phone} | Giới tính: {$gender}" . (!empty($birth_year) ? " | Năm sinh: {$birth_year}" : "");
        if ($height !== '' || $weight !== '') {
            $note_lines[] = "• Thể trạng: Cao {$height}cm | Nặng {$weight}kg => BMI: {$bmi}" . (!empty($waist) ? " | Vòng eo: {$waist}cm" : "") . (!empty($target_kg) ? " | Mục tiêu giảm: {$target_kg}kg" : "");
        }
        if (!empty($health_goal)) {
            $note_lines[] = "• Mục tiêu sức khỏe: {$health_goal}";
        }
        if (!empty($conditions)) {
            $note_lines[] = "• Tiền sử bệnh nền: {$conditions}" . (!empty($conditions_other) ? " (Khác: {$conditions_other})" : "");
        }
        if (!empty($red_flags)) {
            $note_lines[] = "• Dấu hiệu cảnh báo: {$red_flags}";
        }
        if (!empty($medications)) {
            $note_lines[] = "• Thuốc/TPBS đang dùng: {$medications}";
        }
        if (!empty($allergies)) {
            $note_lines[] = "• Dị ứng thuốc/thực phẩm: {$allergies}";
        }
        if (!empty($past_treatment)) {
            $note_lines[] = "• Điều trị giảm cân trước đây: {$past_treatment}";
        }
        if (!empty($family_history)) {
            $note_lines[] = "• Tiền sử gia đình: {$family_history}";
        }
        $note_lines[] = "• Lối sống: Vận động: {$activity_level} | Ngủ: {$sleep_duration} | Hút thuốc: {$smoking} | Rượu bia: {$alcohol}";
        if (!empty($lab_results)) {
            $note_lines[] = "• Xét nghiệm gần đây: {$lab_results}" . (!empty($lab_date) ? " (Ngày XN: {$lab_date})" : "");
        }
        if (!empty($note_extra)) {
            $note_lines[] = "• Thông tin khác báo Bác sĩ: {$note_extra}";
        }

        $full_note = implode("\n", $note_lines);
        $now_str = date('Y-m-d H:i:s');

        $data_fast_track = array(
            'cintake_id'               => $intake_id,
            'cfullname'                => $name,
            'cphone'                   => $clean_phone,
            'cgender'                  => $gender,
            'nbirth_year'              => !empty($birth_year) ? intval($birth_year) : NULL,
            'nheight'                  => !empty($height) ? floatval($height) : NULL,
            'fweight'                  => !empty($weight) ? floatval($weight) : NULL,
            'fbmi'                     => !empty($bmi) ? floatval($bmi) : NULL,
            'fwaist'                   => !empty($waist) ? floatval($waist) : NULL,
            'ctarget_kg'               => $target_kg,
            'cconditions'              => $conditions,
            'cconditions_other'        => $conditions_other,
            'cred_flags'               => $red_flags,
            'cmedications'             => $medications,
            'callergies'               => $allergies,
            'cpast_treatment'          => $past_treatment,
            'cfamily_history'          => $family_history,
            'clifestyle_json'          => json_encode($lifestyle_summary, JSON_UNESCAPED_UNICODE),
            'clab_results'             => $lab_results,
            'dlab_date'                => $lab_date,
            'cgoals'                   => $health_goal,
            'cobstacle'                => $obstacle,
            'cnote'                    => $full_note,
            'ctriage_color'            => $triage_color,
            'ctriage_reasons'          => $triage_reasons_str,
            'crecommended_pkgs'        => $rec_pkgs_str,
            'cform_version'            => $ruleset['form_version'],
            'cruleset_version'         => $ruleset['ruleset_version'],
            'cconsent_version'         => $ruleset['consent_version'],
            'nconsent'                 => 1,
            'cpatient_entered_json'    => json_encode($patient_entered, JSON_UNESCAPED_UNICODE),
            'ccalculated_json'         => json_encode($calculated, JSON_UNESCAPED_UNICODE),
            'cclinician_verified_json' => json_encode($clinician_verified, JSON_UNESCAPED_UNICODE),
            'cutm_source'              => $utm_source,
            'crequest_hash'            => $request_hash,
            'nstatus'                  => 0,
            'ddate01'                  => $now_str,
            'cip'                      => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''
        );

        $this->db->insert('tfast_track', $data_fast_track);
        $insert_id = $this->db->insert_id();

        // Ghi log sự kiện ẩn danh submit_success vào bảng tcheck_events
        $this->db->insert('tcheck_events', array(
            'cintake_id'    => $intake_id,
            'cevent_name'   => 'submit_success',
            'cstep'         => '06_submit',
            'ctriage_color' => $triage_color,
            'cutm_source'   => $utm_source,
            'cmeta_json'    => json_encode(array('record_id' => $insert_id, 'ruleset_version' => $ruleset['ruleset_version'])),
            'ddate01'       => $now_str,
            'cip_hash'      => hash('sha256', isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'local')
        ));

        $sla_text = ($triage_color === 'RED')
            ? 'LƯU Ý KHẨN CẤP: Bạn đang có dấu hiệu cảnh báo cấp cứu. Việc gửi hồ sơ này KHÔNG thay thế cấp cứu y tế. Vui lòng gọi 115 hoặc đến cơ sở y tế gần nhất ngay lập tức!'
            : 'Bác sĩ chuyên khoa và Care Advisor Qcare sẽ rà soát hồ sơ và liên hệ trong 15–30 phút (trong khung giờ làm việc 8:00 – 20:00).';

        echo json_encode(array(
            'status'               => 'success',
            'intake_id'            => $intake_id,
            'record_id'            => $insert_id,
            'submitted_at'         => date('d/m/Y H:i:s', strtotime($now_str)),
            'triage_color'         => $triage_color,
            'triage_label'         => $triage_label,
            'triage_reasons'       => $eval['reasons'],
            'recommended_packages' => $eval['recommended_packages'],
            'ruleset_version'      => $ruleset['ruleset_version'],
            'expected_sla'         => $sla_text,
            'message'              => "Hồ sơ GỌN KHỎE CHECK Plus của bạn đã được chuyển đến Bác sĩ phụ trách. Mã hồ sơ: {$intake_id}."
        ));
        exit();
    }

    /**
     * Endpoint ghi nhận sự kiện ẩn danh (open, start, section_complete, result_viewed, submit_attempt, submit_success, submit_failure)
     * Tuyệt đối không thu thập thông tin định danh y tế (PII) trên kênh analytics (Mục 6 PDF)
     */
    function check_plus_event()
    {
        $intake_id    = isset($_POST['intake_id']) ? trim($_POST['intake_id']) : '';
        $event_name   = isset($_POST['event_name']) ? trim($_POST['event_name']) : '';
        $step         = isset($_POST['step']) ? trim($_POST['step']) : '';
        $triage_color = isset($_POST['triage_color']) ? trim($_POST['triage_color']) : '';
        $utm_source   = isset($_POST['utm_source']) ? trim($_POST['utm_source']) : '';

        $allowed_events = array('open', 'start', 'section_complete', 'result_viewed', 'submit_attempt', 'submit_success', 'submit_failure');
        if (!in_array($event_name, $allowed_events)) {
            echo json_encode(array('status' => 'ignored'));
            exit();
        }

        $this->db->insert('tcheck_events', array(
            'cintake_id'    => $intake_id,
            'cevent_name'   => $event_name,
            'cstep'         => $step,
            'ctriage_color' => $triage_color,
            'cutm_source'   => $utm_source,
            'cmeta_json'    => json_encode(array('ts' => time())),
            'ddate01'       => date('Y-m-d H:i:s'),
            'cip_hash'      => hash('sha256', isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'local')
        ));

        echo json_encode(array('status' => 'ok'));
        exit();
    }

    /**
     * Đích nhận form 2: Đặt lịch trải nghiệm tại Điểm đối tác (Người phụ trách điểm)
     * Chỉ lưu thông tin hành chính cần thiết (KHÔNG lưu dữ liệu sức khỏe)
     * CHẶN TUYỆT ĐỐI ở backend nếu điểm chưa mở (draft/demo), tắt nhận hẹn, hoặc dịch vụ chưa nghiệm thu
     */
    function location_booking()
    {
        $slug    = isset($_POST['location_slug']) ? preg_replace('/[^a-zA-Z0-9\-_]/', '', strtolower(trim($_POST['location_slug']))) : '';
        $service = isset($_POST['service_code']) ? preg_replace('/[^a-zA-Z0-9\-_]/', '', trim($_POST['service_code'])) : '';
        $name    = isset($_POST['name']) ? trim($_POST['name']) : '';
        $phone   = isset($_POST['phone']) ? trim($_POST['phone']) : '';
        $date    = isset($_POST['preferred_date']) ? trim($_POST['preferred_date']) : '';
        $slot    = isset($_POST['preferred_slot']) ? trim($_POST['preferred_slot']) : '';
        $note    = isset($_POST['note']) ? trim($_POST['note']) : '';

        if (empty($slug)) {
            echo json_encode(array('status' => 'error', 'message' => 'Điểm trải nghiệm không hợp lệ.'));
            exit();
        }

        // Kiểm tra trạng thái điểm trực tiếp trong CSDL (chặn đặt lịch tắt từ URL trực tiếp)
        $this->db->select('*');
        $this->db->from('tlocations');
        $this->db->where('cslug', $slug);
        $this->db->limit(1);
        $q = $this->db->get();
        if (!$q || $q->num_rows() === 0) {
            echo json_encode(array('status' => 'error', 'message' => 'Không tìm thấy điểm đối tác này.'));
            exit();
        }
        $loc = $q->row_array();
        if ($loc['cstatus'] !== 'active' || intval($loc['nallow_booking']) !== 1) {
            echo json_encode(array(
                'status'  => 'error',
                'message' => 'Điểm này hiện đang ở trạng thái minh họa hoặc chưa mở tiếp nhận lịch hẹn trực tuyến.'
            ));
            exit();
        }

        // Kiểm tra dịch vụ đã được duyệt/bật tại điểm chưa (chặn lịch thiết bị chưa nghiệm thu)
        $services = !empty($loc['cservices_json']) ? json_decode($loc['cservices_json'], true) : array();
        $service_valid = false;
        if (is_array($services)) {
            foreach ($services as $sv) {
                if (isset($sv['code']) && $sv['code'] === $service && !empty($sv['enabled'])) {
                    $service_valid = true;
                    break;
                }
            }
        }
        if (!$service_valid) {
            echo json_encode(array(
                'status'  => 'error',
                'message' => 'Dịch vụ trải nghiệm này hiện chưa được mở đặt lịch tại điểm.'
            ));
            exit();
        }

        if (empty($name) || mb_strlen($name, 'UTF-8') < 2) {
            echo json_encode(array('status' => 'error', 'message' => 'Vui lòng nhập họ và tên liên hệ.'));
            exit();
        }
        $clean_phone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($clean_phone) < 9 || strlen($clean_phone) > 12) {
            echo json_encode(array('status' => 'error', 'message' => 'Số điện thoại không hợp lệ (cần 9–11 chữ số).'));
            exit();
        }

        $this->db->insert('tlocation_bookings', array(
            'clocation_slug'  => $slug,
            'cservice_code'   => $service,
            'cfullname'       => $name,
            'cphone'          => $clean_phone,
            'cpreferred_date' => $date,
            'cpreferred_slot' => $slot,
            'cnote'           => $note,
            'nstatus'         => 0,
            'ddate01'         => date('Y-m-d H:i:s'),
            'cip'             => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''
        ));

        echo json_encode(array(
            'status'  => 'success',
            'message' => 'Đã ghi nhận yêu cầu đặt lịch trải nghiệm tại ' . $loc['cname'] . '. Người phụ trách điểm sẽ liên hệ xác nhận khung giờ với bạn!'
        ));
        exit();
    }

    /**
     * Đích nhận form 3: Đăng ký Hợp tác B2B (Đội phát triển đối tác - KHÔNG hỏi dữ liệu sức khỏe)
     */
    function partner_inquiry()
    {
        $partner_type = isset($_POST['partner_type']) ? trim($_POST['partner_type']) : 'gym';
        $brand_name   = isset($_POST['brand_name']) ? trim($_POST['brand_name']) : '';
        $contact_name = isset($_POST['contact_name']) ? trim($_POST['contact_name']) : '';
        $area         = isset($_POST['area']) ? trim($_POST['area']) : '';
        $phone        = isset($_POST['phone']) ? trim($_POST['phone']) : '';
        $email        = isset($_POST['email']) ? trim($_POST['email']) : '';
        $note         = isset($_POST['note']) ? trim($_POST['note']) : '';

        if (empty($brand_name) || empty($contact_name) || empty($area)) {
            echo json_encode(array(
                'status'  => 'error',
                'message' => 'Vui lòng điền đầy đủ tên cơ sở, người liên hệ và khu vực.'
            ));
            exit();
        }

        $clean_phone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($clean_phone) < 9 || strlen($clean_phone) > 12) {
            echo json_encode(array(
                'status'  => 'error',
                'message' => 'Số điện thoại liên hệ không hợp lệ (cần 9–11 chữ số).'
            ));
            exit();
        }

        $allowed_types = array('gym', 'spa', 'studio', 'other');
        if (!in_array($partner_type, $allowed_types)) {
            $partner_type = 'other';
        }

        $this->db->insert('tpartner_leads', array(
            'cpartner_type' => $partner_type,
            'cbrand_name'   => $brand_name,
            'ccontact_name' => $contact_name,
            'carea'         => $area,
            'cphone'        => $clean_phone,
            'cemail'        => $email,
            'cnote'         => $note,
            'csource'       => 'hop_tac_page',
            'nstatus'       => 0,
            'ddate01'       => date('Y-m-d H:i:s'),
            'cip'           => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : ''
        ));

        echo json_encode(array(
            'status'  => 'success',
            'message' => "Cảm ơn {$contact_name}! Đội phát triển đối tác Gọn Khỏe đã tiếp nhận yêu cầu hợp tác từ {$brand_name} và sẽ liên hệ trao đổi trong 1 ngày làm việc."
        ));
        exit();
    }
}
