<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Check extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        $this->load->database();
        $this->load->helper('ap_db');
        $this->load->helper('ap_object');
        $this->load->helper('ap_function');
        $this->load->helper('ap_view');
        $this->load->helper('ap_module');
        $this->load->model('Site_data_model');
    }

    public function index()
    {
        $data = $this->Site_data_model->get_common_data('check');
        $data['title'] = 'CHECK Sàng lọc cân nặng & Sức khỏe chuyển hóa – Gọn Khoẻ by Qcare';

        // Đọc tham số đường dẫn chuẩn (chỉ nhận giá trị hành chính an toàn, không PII)
        $variant   = isset($_GET['variant']) ? strtolower(trim($_GET['variant'])) : 'quick';
        $src       = isset($_GET['src']) ? preg_replace('/[^a-zA-Z0-9_\-]/', '', trim($_GET['src'])) : '';
        $placement = isset($_GET['placement']) ? preg_replace('/[^a-zA-Z0-9_\-]/', '', trim($_GET['placement'])) : '';

        if (!in_array($variant, array('quick', 'plus'))) {
            $variant = 'quick';
        }

        $data['check_variant']           = $variant;
        $data['check_src']               = $src;
        $data['check_placement']         = $placement;
        $data['active_bookable_partners'] = $this->Site_data_model->get_active_bookable_partners();

        $this->load->view('check_page', $data);
    }
}
