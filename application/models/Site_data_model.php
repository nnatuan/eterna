<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Site_data_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Nạp dữ liệu dùng chung cho tất cả các trang frontend (SEO, gói dịch vụ, cấu hình liên hệ, module)
     */
    public function get_common_data($menu_top = 'home')
    {
        $title = '';
        $tags = '';
        $description = '';

        $obj_data = get_config_byid(3);
        foreach ($obj_data as $d) { $title = $d['cvalue']; }
        $obj_data = get_config_byid(2);
        foreach ($obj_data as $d) { $tags = $d['cvalue']; }
        $obj_data = get_config_byid(4);
        foreach ($obj_data as $d) { $description = $d['cvalue']; }

        // Danh sách gói dịch vụ từ bảng tpackage
        $pkgs = array();
        $pkg_list = array();
        $this->db->select('*');
        $this->db->from('tpackage');
        $this->db->where('nstatus', 1);
        $this->db->order_by('cindex', 'ASC');
        $res = $this->db->get();
        if ($res && $res->num_rows() > 0) {
            foreach ($res->result_array() as $row) {
                if (isset($row['cpackage']) && empty($row['cproducts'])) {
                    $row['cproducts'] = $row['cpackage'];
                } elseif (isset($row['cproducts']) && empty($row['cpackage'])) {
                    $row['cpackage'] = $row['cproducts'];
                }
                $code = !empty($row['ccode']) ? $row['ccode'] : ('pkg_' . $row['nid']);
                $pkgs[$code] = $row;
                $pkg_list[] = $row;
            }
        }

        $hotline_data = get_config_byid2(12);
        $address_data = get_config_byid2(20);
        $email_data   = get_config_byid2(1);

        $m_check_fee    = get_module_bycode('check_fee');      if (empty($m_check_fee))    $m_check_fee    = get_module_byid(30);
        $m_stat_clients = get_module_bycode('stat_clients');   if (empty($m_stat_clients)) $m_stat_clients = get_module_byid(31);
        $m_stat_success = get_module_bycode('stat_success');   if (empty($m_stat_success)) $m_stat_success = get_module_byid(32);
        $m_stat_doctor  = get_module_bycode('stat_doctor');    if (empty($m_stat_doctor))  $m_stat_doctor  = get_module_byid(33);
        $m_doctor_name  = get_module_bycode('doctor_name');    if (empty($m_doctor_name))  $m_doctor_name  = get_module_byid(34);
        $m_doctor_spec  = get_module_bycode('doctor_spec');    if (empty($m_doctor_spec))  $m_doctor_spec  = get_module_byid(35);
        $m_hero_title   = get_module_bycode('hero_title');     if (empty($m_hero_title))   $m_hero_title   = get_module_byid(36);
        $m_hero_sub     = get_module_bycode('hero_subtitle');  if (empty($m_hero_sub))     $m_hero_sub     = get_module_byid(37);
        $m_hero_desc    = get_module_bycode('hero_description'); if (empty($m_hero_desc))  $m_hero_desc    = get_module_byid(38);

        return array(
            'title'        => $title,
            'tags'         => $tags,
            'description'  => $description,
            'menu_sec'     => '',
            'menu_cat'     => '',
            'menu_top'     => $menu_top,
            'meta_noindex' => false,
            'g_ishome'     => ($menu_top === 'home') ? 1 : 0,
            'packages'     => $pkgs,
            'pkg_list'     => $pkg_list,
            'hotline'      => !empty($hotline_data['cvalue']) ? $hotline_data['cvalue'] : '035.353.8887',
            'address'      => !empty($address_data['cvalue']) ? $address_data['cvalue'] : 'Số 1/05 Đường 0, Garden Court 2, Phường Tân Hưng, TP.HCM',
            'email'        => !empty($email_data['cvalue']) ? $email_data['cvalue'] : 'lienhe@gonkhoe.vn',
            'check_fee'    => !empty($m_check_fee['cnote']) ? intval(trim(strip_tags($m_check_fee['cnote']))) : 500000,
            'stat_clients' => !empty($m_stat_clients['cnote']) ? trim(strip_tags($m_stat_clients['cnote'])) : '',
            'stat_success' => !empty($m_stat_success['cnote']) ? trim(strip_tags($m_stat_success['cnote'])) : '',
            'stat_doctor'  => !empty($m_stat_doctor['cnote']) ? trim(strip_tags($m_stat_doctor['cnote'])) : '1:1',
            'doctor_name'  => !empty($m_doctor_name['cnote']) ? trim(strip_tags($m_doctor_name['cnote'])) : 'ThS.BS Lê Minh Quang & Đội ngũ Chuyên gia',
            'doctor_spec'  => !empty($m_doctor_spec['cnote']) ? trim(strip_tags($m_doctor_spec['cnote'])) : 'Chuyên khoa Nội tiết • Tiểu đường • Y học chuyển hóa',
            'hero_title'   => !empty($m_hero_title['cnote']) ? $m_hero_title['cnote'] : 'GIẢM CÂN,<br><span class="text-[#0E3B54]">ĐÂU CẦN PHẢI KHỔ.</span>',
            'hero_sub'     => !empty($m_hero_sub['cnote']) ? trim(strip_tags($m_hero_sub['cnote'])) : 'Giảm cân & Sức khỏe chuyển hóa',
            'hero_desc'    => !empty($m_hero_desc['cnote']) ? trim(strip_tags($m_hero_desc['cnote'])) : 'Kế hoạch phù hợp với cuộc sống của bạn, do bác sĩ nội tiết đánh giá và theo dõi. Đăng ký nhanh, chăm sóc thuận tiện, cam kết hoàn phí nếu chưa đạt mục tiêu.',
        );
    }

    /**
     * Dữ liệu mẫu mặc định (chỉ dùng khi bảng tlocations chưa được seed dữ liệu nào)
     */
    private function get_default_seed_locations()
    {
        return array(
            array(
                'nid'                => 1,
                'clocation_type'     => 'center',
                'cslug'              => 'phu-my-hung',
                'cname'              => 'Trung tâm Phú Mỹ Hưng',
                'cpublic_label'      => 'Trung tâm Gọn Khỏe',
                'ch1_title'          => 'Trung tâm Gọn Khỏe by Qcare – Phú Mỹ Hưng',
                'cshort_desc'        => 'Cơ sở chính thực hiện khám bác sĩ 1:1, đo InBody đa tần số, đo chuyển hóa nghỉ, xét nghiệm theo chỉ định và theo dõi chương trình có cam kết.',
                'cdescription'       => 'Cơ sở chuyên môn chính của Gọn Khỏe by Qcare tại khu Phú Mỹ Hưng, Phường Tân Hưng, TP.HCM. Tiếp nhận khám trực tiếp cùng Bác sĩ Nội tiết – Chuyển hóa và phối hợp chăm sóc từ xa.',
                'cimage'             => 'images/main.webp',
                'cimage_alt'         => 'Trung tâm Gọn Khỏe by Qcare Phú Mỹ Hưng',
                'caddress'           => 'Số 1/05 Đường 0, Garden Court 2, Phường Tân Hưng, TP.HCM',
                'cmap_url'           => 'https://maps.google.com/?q=Garden+Court+2+Tan+Hung+TP+HCM',
                'cmap_embed'         => '',
                'cworking_hours'     => 'Thứ 2 – Thứ 6 (07:30 – 17:00) | Thứ 7 (07:30 – 12:00)',
                'ccontact_name'      => 'Đội điều phối Trung tâm Gọn Khỏe',
                'ccontact_phone'     => '035.353.8887',
                'cfaq_json'          => '[{"q":"Tôi có cần làm CHECK online trước khi đến Trung tâm không?","a":"Bạn có thể làm CHECK 5 phút hoặc CHECK Plus trước để tiết kiệm thời gian khai báo, hoặc đặt lịch khám bác sĩ trực tiếp tại Trung tâm."},{"q":"Buổi khám đầu tiên tại Trung tâm gồm những gì?","a":"Gồm 30–45 phút làm việc cùng Bác sĩ chuyên khoa, đo InBody đa tần số, đo chuyển hóa nghỉ và tư vấn lộ trình cá nhân hóa."}]',
                'cservices_json'     => '[{"code":"doctor_check","name":"Khám Bác sĩ & Đánh giá ban đầu (CHECK)","desc":"Thăm khám 1:1 cùng Bác sĩ chuyên khoa, đo InBody đa tần số và chuyển hóa nghỉ.","enabled":1},{"code":"lose_program","name":"Chương trình Quản lý cân nặng (LOSE)","desc":"GỌN 3, GỌN 5, GỌN 10 có theo dõi y khoa và điều khoản cam kết hoàn phí rõ ràng.","enabled":1},{"code":"keep_program","name":"Chương trình Duy trì kết quả (KEEP)","desc":"Theo dõi định kỳ giúp giữ cân và duy trì thói quen sinh hoạt bền vững.","enabled":1},{"code":"remit_program","name":"Quản lý Sức khỏe chuyển hóa (REMIT)","desc":"Đánh giá và theo dõi các chỉ số chuyển hóa theo chỉ định của Bác sĩ chuyên khoa.","enabled":1}]',
                'ccheck_src'         => 'center_pmh',
                'ccta_booking_label' => 'Đặt lịch khám bác sĩ',
                'cstatus'            => 'active',
                'nallow_booking'     => 1,
                'norder'             => 1
            ),
            array(
                'nid'                => 2,
                'clocation_type'     => 'gym',
                'cslug'              => 'fitup-gym',
                'cname'              => 'FitUp Gym',
                'cpublic_label'      => 'Gọn Khỏe tại Gym',
                'ch1_title'          => 'Trạm Sức mạnh 3 phút tại FitUp Gym',
                'cshort_desc'        => 'Thử Trạm Sức mạnh 3 phút và làm CHECK ngay tại nơi bạn tập.',
                'cdescription'       => 'Thử lực bóp tay để có một mốc ban đầu và so lại sau một thời gian tập. Nếu muốn hiểu thêm về mục tiêu cân nặng, bạn có thể làm CHECK 5 phút miễn phí của Gọn Khỏe.',
                'cimage'             => 'images/fitup-gym-demo.jpg',
                'cimage_alt'         => 'Phối cảnh minh họa Trạm Sức mạnh 3 phút Gọn Khỏe tại FitUp Gym',
                'caddress'           => 'Điểm đối tác thí điểm (Địa chỉ chi tiết công bố khi chính thức vận hành)',
                'cmap_url'           => '',
                'cmap_embed'         => '',
                'cworking_hours'     => 'Lịch tiếp nhận sẽ được công bố khi điểm chính thức hoạt động',
                'ccontact_name'      => 'Người phụ trách điểm FitUp Gym',
                'ccontact_phone'     => '035.353.8887',
                'cfaq_json'          => '[{"q":"Trạm Sức mạnh 3 phút có bao gồm đo thành phần cơ thể (BIA) không?","a":"Không. Trạm Sức mạnh 3 phút tập trung vào đo lực bóp tay để tạo mốc theo dõi sức mạnh. Đo thành phần cơ thể BIA được đặt lịch riêng nếu điểm đã mở dịch vụ này."},{"q":"Nếu tôi cần khám bác sĩ hoặc tư vấn chuyên sâu thì sao?","a":"FitUp Gym là điểm đối tác trải nghiệm và sàng lọc CHECK ban đầu. Mọi nhu cầu thăm khám bác sĩ, xét nghiệm hoặc điều trị y khoa sẽ được kết nối trực tiếp về Trung tâm Gọn Khỏe Phú Mỹ Hưng."}]',
                'cservices_json'     => '[{"code":"grip_3min","name":"Trạm Sức mạnh 3 phút (Đo lực bóp tay)","desc":"Đo nhanh lực bóp tay để lấy mốc sức mạnh ban đầu và so sánh tiến độ sau thời gian tập luyện (không bao gồm đo BIA).","enabled":1},{"code":"check_5min","name":"CHECK cân nặng 5 phút miễn phí","desc":"Sàng lọc nhanh chỉ số cơ bản trên điện thoại, xem kết quả ngay không cần để lại số điện thoại.","enabled":1},{"code":"bia_scan","name":"Đo thành phần cơ thể (BIA theo lịch)","desc":"Đặt lịch riêng khi dịch vụ được xác nhận mở tại điểm.","enabled":0},{"code":"massage_ai","name":"Massage AI thư giãn theo lịch","desc":"Lựa chọn thư giãn theo lịch — chỉ hiển thị sau khi hoàn tất nghiệm thu thiết bị.","enabled":0}]',
                'ccheck_src'         => 'fitup_gym',
                'ccta_booking_label' => 'Đặt lịch trải nghiệm',
                'cstatus'            => 'demo',
                'nallow_booking'     => 0,
                'norder'             => 2
            ),
            array(
                'nid'                => 3,
                'clocation_type'     => 'spa',
                'cslug'              => 'fitup-spa',
                'cname'              => 'FitUp Spa',
                'cpublic_label'      => 'Gọn Khỏe tại Spa',
                'ch1_title'          => 'CHECK cân nặng 5 phút tại FitUp Spa',
                'cshort_desc'        => 'Làm CHECK 5 phút ngay trên điện thoại trong lúc chờ.',
                'cdescription'       => 'Dành 5 phút trong lúc chờ để hiểu các chỉ số cơ bản liên quan đến cân nặng. Xem kết quả ngay, không cần để lại số điện thoại. Nếu muốn được hỗ trợ thêm, bạn có thể chọn để Gọn Khỏe liên hệ.',
                'cimage'             => 'images/fitup-spa-demo.jpg',
                'cimage_alt'         => 'Phối cảnh minh họa khu vực trải nghiệm CHECK 5 phút Gọn Khỏe tại FitUp Spa',
                'caddress'           => 'Điểm đối tác thí điểm (Địa chỉ chi tiết công bố khi chính thức vận hành)',
                'cmap_url'           => '',
                'cmap_embed'         => '',
                'cworking_hours'     => 'Lịch tiếp nhận sẽ được công bố khi điểm chính thức hoạt động',
                'ccontact_name'      => 'Người phụ trách điểm FitUp Spa',
                'ccontact_phone'     => '035.353.8887',
                'cfaq_json'          => '[{"q":"Xem kết quả CHECK 5 phút bản ngắn có cần để lại số điện thoại không?","a":"Không. Bạn xem ngay kết quả chỉ số cơ bản trên điện thoại mà không cần để lại số điện thoại."},{"q":"Nếu tôi cần trao đổi chuyên môn với bác sĩ thì liên hệ ở đâu?","a":"Sau khi xem kết quả CHECK, bạn có thể chủ động chọn để Gọn Khỏe liên hệ hoặc đặt lịch trực tiếp tại Trung tâm Gọn Khỏe Phú Mỹ Hưng."}]',
                'cservices_json'     => '[{"code":"check_5min","name":"CHECK cân nặng 5 phút online","desc":"Thực hiện ngay trên điện thoại trong lúc chờ tại Spa, xem kết quả ngay không cần để lại số điện thoại.","enabled":1},{"code":"bia_scan","name":"Đo thành phần cơ thể (BIA theo lịch)","desc":"Đo phân tích cơ - mỡ theo lịch hẹn khi dịch vụ được xác nhận mở tại điểm.","enabled":0},{"code":"ipros_body","name":"Chăm sóc vóc dáng chuyên biệt","desc":"Dịch vụ chăm sóc vóc dáng riêng (không mô tả là điều trị béo phì) — mặc định ẩn cho đến khi được duyệt.","enabled":0}]',
                'ccheck_src'         => 'fitup_spa',
                'ccta_booking_label' => 'Đặt lịch đo tại FitUp Spa',
                'cstatus'            => 'demo',
                'nallow_booking'     => 0,
                'norder'             => 3
            )
        );
    }

    /**
     * Lấy danh sách cơ sở & điểm đối tác công khai (không gồm trạng thái draft/nháp)
     */
    public function get_public_locations($type = null)
    {
        $total_in_db = $this->db->count_all('tlocations');
        if ($total_in_db === 0) {
            $defaults = $this->get_default_seed_locations();
            if (empty($type)) return $defaults;
            $types = is_array($type) ? $type : array($type);
            $filtered = array();
            foreach ($defaults as $item) {
                if (in_array($item['clocation_type'], $types)) {
                    $filtered[] = $item;
                }
            }
            return $filtered;
        }

        $this->db->select('*');
        $this->db->from('tlocations');
        $this->db->where_in('cstatus', array('demo', 'active'));
        if (!empty($type)) {
            if (is_array($type)) {
                $this->db->where_in('clocation_type', $type);
            } else {
                $this->db->where('clocation_type', $type);
            }
        }
        $this->db->order_by('norder', 'ASC');
        $this->db->order_by('nid', 'ASC');
        $q = $this->db->get();
        return ($q && $q->num_rows() > 0) ? $q->result_array() : array();
    }

    /**
     * Lấy các điểm đối tác đang mở đặt lịch thật (active + nallow_booking = 1)
     */
    public function get_active_bookable_partners()
    {
        $this->db->select('*');
        $this->db->from('tlocations');
        $this->db->where_in('clocation_type', array('gym', 'spa'));
        $this->db->where('cstatus', 'active');
        $this->db->where('nallow_booking', 1);
        $this->db->order_by('norder', 'ASC');
        $q = $this->db->get();
        return ($q && $q->num_rows() > 0) ? $q->result_array() : array();
    }

    /**
     * Lấy chi tiết 1 điểm theo slug (ẩn nếu draft)
     */
    public function get_public_location_by_slug($slug)
    {
        $total_in_db = $this->db->count_all('tlocations');
        if ($total_in_db === 0) {
            foreach ($this->get_default_seed_locations() as $item) {
                if ($item['cslug'] === $slug) {
                    return $item;
                }
            }
            return null;
        }

        $this->db->select('*');
        $this->db->from('tlocations');
        $this->db->where('cslug', $slug);
        $this->db->where_in('cstatus', array('demo', 'active'));
        $this->db->limit(1);
        $q = $this->db->get();
        return ($q && $q->num_rows() > 0) ? $q->row_array() : null;
    }
}
