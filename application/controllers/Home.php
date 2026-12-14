<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Home extends CI_Controller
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
        reset_page();
    }

    public function index()
    {
        $data = $this->Site_data_model->get_common_data('home');
        $data['partner_locations'] = $this->Site_data_model->get_public_locations(array('gym', 'spa'));

        // Kiểm tra xem đã có điểm đối tác nào mở hoạt động thật (active) chưa
        $has_active_partner = false;
        foreach ($data['partner_locations'] as $loc) {
            if (isset($loc['cstatus']) && $loc['cstatus'] === 'active') {
                $has_active_partner = true;
                break;
            }
        }
        $data['has_active_partner'] = $has_active_partner;

        $this->load->view('home', $data);
    }
}
