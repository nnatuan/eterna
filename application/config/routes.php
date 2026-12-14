<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

$route['default_controller']   = "eterna";

// ETERNA Intelligence 1.0 - Auth & Clinical Portal
$route['auth']                 = "auth/login";
$route['auth/(:any)']          = "auth/$1";
$route['eterna']               = "eterna/index";
$route['eterna/(:any)']        = "eterna/$1";

// Luồng CHECK hợp nhất (?variant=quick | ?variant=plus & src/placement)
$route['check']                = "check/index";
$route['check/(:any)']         = "check/index";

// Danh mục Chương trình & Giá Trung tâm (CHECK -> LOSE -> KEEP -> REMIT)
$route['chuong-trinh']         = "chuong_trinh/index";
$route['chuong-trinh/(:any)']  = "chuong_trinh/index";

// Cơ sở & Điểm đối tác (Trung tâm Phú Mỹ Hưng + FitUp Gym / FitUp Spa)
$route['dia-diem']             = "dia_diem/index";
$route['dia-diem/(:any)']      = "dia_diem/detail/$1";

// Trang Hợp tác B2B (Gọn Khỏe Partnership - không gọi là Nhượng quyền)
$route['hop-tac']              = "hop_tac/index";
$route['hop-tac/(:any)']       = "hop_tac/index";
