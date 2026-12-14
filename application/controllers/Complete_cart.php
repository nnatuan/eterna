<?php 
class complete_cart extends CI_Controller {

var $event 				= '';
var	$obj_complete_cart		='';
var $m_language			='eng';

var $nid_material		= '';
var $nid_cat			= '';

var	$title					= '';
var	$tags					= '';
var	$description			= ''; 
var $view_folder = '';
var $vnp_TmnCode = '';
var $vnp_Amount = '';
var $vnp_BankCode = '';
var $vnp_BankTranNo = '';
var $vnp_CardType = '';
var $vnp_PayDate = '';
var $vnp_OrderInfo = '';
var $vnp_TransactionNo = '';
var $vnp_ResponseCode = '';
var $vnp_TransactionStatus = '';
var $vnp_TxnRef = '';
var $vnp_SecureHashType = '';
var $vnp_SecureHash = '';
function __construct()
	{ 
		parent::__construct();
		session_start();
		
		$this->load->database();	
		$this->load->helper('ap_function');
		$this->load->helper('ap_object');
		$this->load->helper('ap_html');
		$this->load->helper('ap_view_helper');
		$this->load->helper('ap_db');
		$this->load->helper('ap_module');
		$this->load->helper('ap_cart');
	}

// Dinh nghia ham rut gon khi set cookie cho cac bien.
//
private function f_set_cookie($cookie_name,$cookie_value)
 { 
	return dbset_cookie('cookie_guide_'.$cookie_name,$cookie_value);
 }
 
// Dinh nghia ham rut gon khi get cookie cho cac bien.
//
private function f_get_cookie($cookie_name)
 { 
	return dbget_cookie('cookie_complete_cart_'.$cookie_name);
 }
	
// Dinh nghia ham rut gon khi set language cho cac label.
// 
private function m_language_key($str_key)
{
	return $this->lang->line('lbl.complete_cart.'.$str_key);
}


function index()
{
	$this->do_process();
}
	
function do_process() 
{
	$this->get_data(); 		
	$this->caculate_data(); 		
	$this->do_business(); 		
	$this->destroy_data();
}
	
private function get_data()
{  

	/*
	parse_str(substr(strrchr($_SERVER['REQUEST_URI'], "?"), 1), $_GET);
	
	if (isset($_GET["vnp_TmnCode"])) {
        $this->vnp_TmnCode = $_GET["vnp_TmnCode"];
    }
	if (isset($_GET["vnp_Amount"])) {
        $this->vnp_Amount = $_GET["vnp_Amount"];
    }
	if (isset($_GET["vnp_BankCode"])) {
        $this->vnp_BankCode = $_GET["vnp_BankCode"];
    }
	if (isset($_GET["vnp_BankTranNo"])) {
        $this->vnp_BankTranNo = $_GET["vnp_BankTranNo"];
    }
	if (isset($_GET["vnp_CardType"])) {
        $this->vnp_CardType = $_GET["vnp_CardType"];
    }
	if (isset($_GET["vnp_PayDate"])) {
        $this->vnp_PayDate = $_GET["vnp_PayDate"];
    }
	if (isset($_GET["vnp_OrderInfo"])) {
        $this->vnp_OrderInfo = $_GET["vnp_OrderInfo"];
    }
	if (isset($_GET["vnp_TransactionNo"])) {
        $this->vnp_TransactionNo = $_GET["vnp_TransactionNo"];
    }
	if (isset($_GET["vnp_ResponseCode"])) {
        $this->vnp_ResponseCode = $_GET["vnp_ResponseCode"];
    }
	if (isset($_GET["vnp_TransactionStatus"])) {
        $this->vnp_TransactionStatus = $_GET["vnp_TransactionStatus"];
    }
	if (isset($_GET["vnp_TxnRef"])) {
        $this->vnp_TxnRef = $_GET["vnp_TxnRef"];
    }
	if (isset($_GET["vnp_SecureHashType"])) {
        $this->vnp_SecureHashType = $_GET["vnp_SecureHashType"];
    }
	if (isset($_GET["vnp_SecureHash"])) {
        $this->vnp_SecureHash = $_GET["vnp_SecureHash"];
    }
    */
}
	
private function caculate_data()
{
	/*$data = [
            "vnp_TmnCode" => $this->vnp_TmnCode,
            "vnp_Amount" => $this->vnp_Amount,
            "vnp_BankCode" => $this->vnp_BankCode,
            "vnp_BankTranNo" => $this->vnp_BankTranNo,
            "vnp_CardType" => $this->vnp_CardType,
            "vnp_PayDate" => $this->vnp_PayDate,
            "vnp_OrderInfo" => $this->vnp_OrderInfo,
            "vnp_TransactionNo" => $this->vnp_TransactionNo,
            "vnp_ResponseCode" => $this->vnp_ResponseCode,
            "vnp_TransactionStatus" => $this->vnp_TransactionStatus,
            "vnp_TxnRef" => $this->vnp_TxnRef,
            "vnp_SecureHashType" => $this->vnp_SecureHashType,
            "vnp_SecureHash" => $this->vnp_SecureHash
        ];
		$this->db->where("nid", $_SESSION["nid_order"]);
        $this->db->update("torder", $data);
	*/
	$this -> load -> library('Mobile_Detect');
    	$detect = new Mobile_Detect();
    	if ($detect->isMobile() || $detect->isTablet() || $detect->isAndroidOS()) {
        	$this->view_folder ='mobile';
    	}else
    		$this->view_folder ='desktop';
}
	
private function do_business()
{	
empty_cart();
	$data['title']			= $this->title;
	$data['tags']			= $this->tags;
	$data['description']	= $this->description;
	
	$data['menu_sec']		= '';
	$data['menu_cat']		= '';
	
	$data['menu_top']			= 'contact';
		
	$data['obj_complete_cart']	= $this->obj_complete_cart;
	$data['g_ishome']		= 0;
	$data['view_folder']    = $this->view_folder;
	$this->load->view($this->view_folder.'/complete_cart',$data);	
}
	
private function destroy_data()
{
			
}
private function get_where_guide_string()
{
		$str		= 'where nstatus = "1"';	
		//$str	   .= 'AND ccode_cat_news = "'.$this->m_nid_cat_news.'" ';
//Dieu kien get record nstatus
//0:Khong active
//1:Active

		return $str ;
}

}