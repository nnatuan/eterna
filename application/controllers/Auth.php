<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Auth Controller - Xác thực người dùng & Phân quyền RBAC cho ETERNA Intelligence 1.0
 */
class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        $this->load->model('Eterna_clinical_model', 'clinical');
    }

    public function index()
    {
        $this->login();
    }

    public function login()
    {
        if (!empty($_SESSION['eterna_user'])) {
            redirect('eterna');
            return;
        }
        $data = array(
            'error_msg' => isset($_SESSION['eterna_login_error']) ? $_SESSION['eterna_login_error'] : null,
            'info_msg' => isset($_SESSION['eterna_login_info']) ? $_SESSION['eterna_login_info'] : null,
        );
        unset($_SESSION['eterna_login_error'], $_SESSION['eterna_login_info']);
        $this->load->view('eterna/login', $data);
    }

    public function do_login()
    {
        $userid = trim((string)$this->input->post('cuserid'));
        $password = (string)$this->input->post('cpassword');

        if ($userid === '' || $password === '') {
            $_SESSION['eterna_login_error'] = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
            redirect('auth/login');
            return;
        }

        $user = $this->clinical->get_user_by_userid($userid);
        $valid = false;
        if ($user) {
            if (password_verify($password, $user['cpassword'])) {
                $valid = true;
            } elseif (strlen($user['cpassword']) === 64 && hash_equals(strtolower($user['cpassword']), hash('sha256', $password))) {
                // Tự động nâng cấp hash SHA-256 (từ SQL reset) lên bcrypt ở lần đăng nhập đầu tiên
                $valid = true;
                $this->clinical->update_user_password($user['nid'], password_hash($password, PASSWORD_BCRYPT));
            }
        }

        if (!$user || !$valid) {
            $this->clinical->log_audit(
                $userid,
                'anonymous',
                'login_failed',
                'User',
                $userid,
                null,
                null,
                'Đăng nhập thất bại (sai tài khoản hoặc mật khẩu)'
            );
            $_SESSION['eterna_login_error'] = 'Tên đăng nhập hoặc mật khẩu không đúng.';
            redirect('auth/login');
            return;
        }

        @session_regenerate_id(true);
        $_SESSION['eterna_user'] = array(
            'nid' => (int)$user['nid'],
            'ccode' => $user['ccode'],
            'cuserid' => $user['cuserid'],
            'cname' => $user['cname'],
            'cemail' => $user['cemail'],
            'crole' => $user['crole'],
            'cisadmin' => (int)$user['cisadmin'],
        );

        $this->clinical->update_user_last_login($user['nid']);
        $this->clinical->log_audit(
            $user['nid'],
            $user['crole'],
            'login_success',
            'User',
            $user['cuserid'],
            null,
            null,
            'Đăng nhập hệ thống ETERNA Intelligence 1.0'
        );

        redirect('eterna');
    }

    public function logout()
    {
        if (!empty($_SESSION['eterna_user'])) {
            $u = $_SESSION['eterna_user'];
            $this->clinical->log_audit(
                $u['nid'],
                $u['crole'],
                'logout',
                'User',
                $u['cuserid'],
                null,
                null,
                'Đăng xuất hệ thống'
            );
        }
        unset($_SESSION['eterna_user'], $_SESSION['eterna_flash']);
        $_SESSION['eterna_login_info'] = 'Bạn đã đăng xuất khỏi hệ thống.';
        redirect('auth/login');
    }
}
