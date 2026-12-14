<?php
   $this->load->view($view_folder.'/header');
   $this->load->view($view_folder.'/header_end');	
   $this->load->view($view_folder.'/modules/mod_header');
   $member = '';
   if(isset($_SESSION['nid_member']))
	   $member = get_member_by_id($_SESSION['nid_member']);
   
   $total = 0;$giam_gia = 0;
   if(isset($_SESSION['total']))
	   $total = $_SESSION['total'];
   if(isset($_SESSION['nsale']))
	   $giam_gia = $_SESSION['nsale'];
   ?>  
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>css/styles-m.min.css" media="all" />   
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>css/cart.min.css" media="all" />   
<style>
.checkout-cart-index {
	margin-top: 30px;
	margin-bottom: 30px;
    min-height: 500px;	
}
.cart-summary {
   float: right;
}
.table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
    border: 0;
}
.checkout-cart-index .page-title-wrapper h1{
    border-bottom: 0;
}
.checkout-cart-index .page-title-wrapper h1:after {
	content:none;
}
.product-item-price .label {
    padding: 0;
    vertical-align: baseline;
    border-radius: .25em;
    font-size: 10px;
    line-height: 1.6;
    font-weight: 600;
    color: #8f8d8a;
}
.product-item-price .price {
    font-size: 10px;
}
.checkout-cart-index .cart-container .cart.item .details-qty .increasing-qty, .checkout-cart-index .cart-container .cart.item .details-qty .decreasing-qty {
    font: normal normal normal 14px / 1 FontAwesome !important;
}
.checkout-cart-index .cart-container .cart.item .details-qty .increasing-qty:before {
	content: "\f067";
    font-family: FontAwesome !important;
	color: #666;
}
.checkout-cart-index .cart-container .cart.item .details-qty .decreasing-qty:before {
    content: "\f068";
	font-family: FontAwesome !important;
	color: #666;
}
</style>	
<script type="text/javascript">
function incrementValue(_id, _iscolor, price)
{
	tag = 'cquantity_'+_id+'_'+_iscolor;
    var value = parseInt(document.getElementById(tag).value, 10);
    value = isNaN(value) ? 0 : value;
    value++;
	if(value <= 10) {
		document.getElementById(tag).value = value;
		jQuery.post( "<?php echo base_url().'thao-tac/cap-nhat-san-pham'?>", { id: _id, qty: value, iscolor: _iscolor })
		  .done(function( data ) { 
			//alert(data);
			//location.reload();
			jQuery('#total_label').text(format_vnd(data));
			jQuery('#total').val(data);
			jQuery('#price_'+_id+'_'+_iscolor).text(format_vnd(price*value));
		  });
	}
}
function decrementValue(_id, _iscolor, price)
{
	tag = 'cquantity_'+_id+'_'+_iscolor;
    var value = parseInt(document.getElementById(tag).value, 10);
    value = isNaN(value) ? 0 : value;
    value--;
	if(value != 0) {
		document.getElementById(tag).value = value;
		jQuery.post( "<?php echo base_url().'thao-tac/cap-nhat-san-pham'?>", { id: _id, qty: value, iscolor: _iscolor })
		  .done(function( data ) {  		
			//location.reload();
			jQuery('#total_label').text(format_vnd(data));
			jQuery('#total').val(data);
			jQuery('#price_'+_id+'_'+_iscolor).text(format_vnd(price*value));
		  });
	}
}
	function format_vnd(value) {
		return value.toString().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,");
	}
   function update_cart(_id, _iscolor){
   	_qty = jQuery("#cquantity_"+_id).val();   
   		jQuery.post( "<?php echo base_url().'thao-tac/cap-nhat-san-pham'?>", { id: _id, qty: _qty, iscolor: _iscolor })
   	  .done(function( data ) {  		
   		//location.reload();
		jQuery('#total_label').text(format_vnd(data));
		jQuery('#total').val(data);
   	  });
   }   
   function del_cart(_id, _iscolor){
   	cfm= confirm("Bạn muốn xóa sản phẩm này khỏi giỏ hàng của mình ?");
   	if(cfm == true){
   		jQuery.post( "<?php echo base_url().'thao-tac/xoa-san-pham'?>", { id: _id, iscolor: _iscolor })
   	  .done(function( data ) {	
   		location.reload();
   	  });
   	}
   }
   function update_cart_m(_id, _iscolor){
   	_qty = jQuery("#cquantity_m_"+_id).val();   
   		jQuery.post( "<?php echo base_url().'thao-tac/cap-nhat-san-pham'?>", { id: _id, qty: _qty, iscolor: _iscolor })
   	  .done(function( data ) {  		
   		location.reload();
   	  });
   }   
   function check_code_sale(){
            _code = jQuery("#cps_coupon_input").val();
			_total = jQuery("#total").val();
			if(_code != "") {
				jQuery.post("<?php echo base_url()?>thao-tac/check-code-sale", {
					 ccode: _code,
					 total: _total
				})
				.done(function(data) {
					 if(data == "0") {
						//jQuery("#err_msg_code").text("Mã không đúng hoặc không tồn tại.");
						//jQuery("#err_msg_code").css({'display': 'block'});
						alert("Mã không đúng hoặc không tồn tại.");
					 } else if(data == "2") {
						//jQuery("#err_msg_code").text("Số tiền tối thiểu chưa đạt để áp dụng MGG này.");
						//jQuery("#err_msg_code").css({'display': 'block'});
						alert("Số tiền tối thiểu chưa đạt để áp dụng MGG này.");
					 } else {
						//$("#err_msg_code").css({'display': 'none'});
						window.location.reload();
					 }
				});
			} else {
				alert("Vui lòng nhập mã giảm giá nếu có.");
				//jQuery("#err_msg_code").text("Vui lòng nhập mã rồi nhấn Áp dụng.");
				//jQuery("#err_msg_code").css({'display': 'block'});
			}
	}
</script>
<script type="text/javascript">
   function setShipping(_value){
	   if(_value=='1') {
		   jQuery('#at_home').addClass('active');
		   jQuery('#at_shop').removeClass('active');
		   jQuery('#box-addresss').removeClass('hide');
		   jQuery('#box-shop').addClass('hide');
	   } else {
		   jQuery('#at_shop').addClass('active');
		   jQuery('#at_home').removeClass('active');
		   jQuery('#box-addresss').addClass('hide');
		   jQuery('#box-shop').removeClass('hide');
	   }
	   
   		jQuery.post( "<?php echo base_url().'ajax_actions/ajax_set_shipping'?>", { value: _value })
   	  .done(function( data ) {  		
   		//location.reload();
   	  });
   } 
   function update_district(_nid){
   		jQuery.post( "<?php echo base_url().'data_load_district'?>", { nid: _nid })
   	  .done(function( data ) {  		
   		jQuery('#nid_district').html(data);
   	  });
   } 
</script>
<input type="hidden" id="total" value="<?php echo $total; ?>" />
<div class="container checkout-cart-index">
	<?php 
							$obj_cart = '';
							if(isset($_SESSION["cart"]))
							$obj_cart = $_SESSION["cart"];				
							if($obj_cart !=''){ ?>
	<div class="cart-container">
	   <div class="cart-summary">
		  <strong class="summary title">Thông tin đơn hàng</strong>   

		  <div id="cart-totals" class="cart-totals" data-bind="scope:'block-totals'">
			 <strong class="cart-totals-title">Thông tin đơn hàng</strong> <!-- ko template: getTemplate() -->
			 <div class="table-wrapper" data-bind="blockLoader: isLoading">
				<table class="data table totals">
				   <tbody>
					  <tr class="totals sub">
						 <th scope="row">Tạm tính</th>
						 <td class="amount">
							<span class="price"data-th="Tạm tính"><?php echo number_format($total); ?></span>
						 </td>
					  </tr>

					  <tr class="totals-mpmultiplecoupons-summary">
						 <th scope="row" colspan="1">
							<span class="detailed" data-bind="text: getTitle()">Mã giảm giá</span>
						 </th>
						 <td data-bind="attr: {'data-th': getTitle()}" class="amount" data-th="Mã giảm giá">
							<span class="price" data-bind="text: getValue()"><?php echo number_format($giam_gia); ?></span>
						 </td>
					  </tr>
					  <!-- ko foreach: { data: getCoupons(), as: 'coupon' } --><!-- /ko -->
					  <!-- /ko -->
					  <tr class="totals-mpmultiplecoupons-spacing">
						 <th></th>
						 <td></td>
					  </tr>
					  <tr class="grand totals">
						 <th scope="row">
							<strong data-bind="i18n: title">Tổng thanh toán</strong>
						 </th>
						 <td data-bind="attr: {'data-th': title}" class="amount" data-th="Tổng thanh toán">
							<strong><span class="price" data-bind="text: getValue()" id="total_label"><?php echo number_format($total); ?></span></strong>
						 </td>
					  </tr>
					  <tr class="cart-totals-bottom">
						 <th class="totals-include-vat">
							<span data-bind="i18n: '*VAT included'">*Đã bao gồm VAT</span>
						 </th>
						 <td class="totals-membership">
							<!-- ko if: isCustomerLoggedIn() && isRewardAvailable() --><!-- /ko -->
						 </td>
					  </tr>
				   </tbody>
				</table>
			 </div>
			 <!-- /ko -->
		  </div>

		  <div class="block discount" id="block-mpmultiplecoupons-discount">
			 <div class="title">
				<strong id="block-mpmultiplecoupons-discount-heading" role="heading" aria-level="2" data-bind="attr: {'data-checkout-title': $t('Apply Discount Code')}" data-checkout-title="Áp dụng giảm giá">
				<span data-bind="i18n: 'Discount'">Mã giảm giá</span>
				</strong>
			 </div>
			 <div class="content" aria-labelledby="block-mpmultiplecoupons-discount-heading" data-bind="blockLoader: isLoading">
				<!-- ko foreach: getRegion('messages') -->
				<!-- ko template: getTemplate() -->
				<div data-role="mpmultiplecoupons-messages" class="messages mpmultiplecoupons-messages" data-bind="visible: isVisible()">
				   <!-- ko foreach: messageContainer.getErrorMessages() --><!--/ko-->
				   <!-- ko foreach: messageContainer.getSuccessMessages() --><!--/ko-->
				</div>
				<!-- /ko -->
				<!--/ko-->
				<form id="discount-mpmultiplecoupons-form" method="post" novalidate="novalidate">
				   <div class="fieldset coupon">
					  <div class="field">
						 <div class="control">
							<input type="text" class="input-text" name="mpmultiplecoupons_code" id="cps_coupon_input" placeholder="Nhập mã giảm giá của bạn">
							<input type="hidden" class="input-text" data-bind="value: couponCode">
						 </div>
					  </div>
					  <div class="actions-toolbar">
						 <div class="primary">
							<button type="button" class="action primary" type="submit" onclick="check_code_sale();">
							<span data-bind="i18n: 'Apply Discount'">Áp dụng</span>
							</button>
						 </div>
					  </div>
				   </div>
				   <div class="mpmultiplecoupons-applied" data-bind="visible: isApplied()" style="display: none;">
					  <!-- ko foreach: {data: arrayCode, as: 'code'} --><!-- /ko -->
				   </div>
				</form>
			 </div>
			 <!-- ko foreach: getRegion('mobio') --><!--/ko-->
		  </div>
		  <!-- /ko --><!-- /ko -->
		  <style type="text/css"> #block-discount { display: none; }</style>
		  <div class="block discount" id="block-discount" data-collapsible="true" role="tablist">
			 <div class="title" data-role="title" role="tab" aria-selected="false" aria-expanded="false" tabindex="0"><strong id="block-discount-heading" role="heading" aria-level="2">Áp dụng giảm giá</strong></div>
			 <div class="content" data-role="content" aria-labelledby="block-discount-heading" role="tabpanel" aria-hidden="true" style="display: none;">
				<form id="discount-coupon-form" action="" method="post">
				   <div class="fieldset coupon">
					  <input type="hidden" name="remove" id="remove-coupon" value="0">
					  <div class="field">
						 <label for="coupon_code" class="label"><span>Nhập mã giảm giá của bạn</span></label> 
						 <div class="control"><input type="text" class="input-text" id="coupon_code" name="coupon_code" value="" placeholder="Nhập mã giảm giá của bạn"></div>
					  </div>
					  <div class="actions-toolbar">
						 <div class="primary"><button class="action apply primary" type="button" value="Áp dụng"><span>Áp dụng</span></button></div>
					  </div>
				   </div>
				</form>
			 </div>
		  </div>
		  <ul class="checkout methods items checkout-methods-items">
			 <li class="item">  
			 <button type="button" id="button-proceed-to-checkout" data-role="proceed-to-checkout" title="Đặt hàng" class="action primary checkout" onclick="location.href='<?php echo base_url(); ?>checkout'"><span>Đặt hàng</span></button> 
			 </li>
		  </ul>
	   </div>
	   <div class="cart-items-wrapper">
		  <div class="cart-heading-wrapper">
			 <div class="page-title-wrapper">
				<h1 class="page-title">Giỏ hàng</h1>
				<span class="cart-qty hide"><?php //echo get_qty_by_order($order['nid']); ?> sản phẩm</span>
			 </div>
		  </div>
		  <div class="ampromo-items-add" data-ampopup-js="message" style="display: none;"><span class="ampromo-title">Quà tặng đang chờ bạn.</span> <a href="#" data-role="ampromo-popup-show">Chọn quà</a></div>
		  <form action="" data-count-item="2" method="post" id="form-validate-is_selected" class="form form-cart">
			 <input name="form_key" type="hidden" value="8EzLgU6vLxRMiToa"> 
			 <div class="wk-mpsplit-wrapper">
				<div class="cart table-wrapper">
				   <div id="shopping-cart-table-is_selected" class="cart items data table">
					  <?php $total = 0;$str=''; 
								foreach($obj_cart as $cart){
									//$str.=$cart['id'].$cart['iscolor'];
									if($cart['iscolor']==1) {
									   $color = get_color_detail($cart['id']);
									   $product = get_product_detail($color['nid_product']);
									   //$name = $product['cproducts'].' <span style="color:#04AA6D;font-size: 14px;"><i class="fa fa-check" aria-hidden="true"></i> '.$color['cname'];
										$name = $product['cproducts'];
										
									   $fprice = $color['fprice'];
									   $fprice_sale = $color['fprice_sale'];
								   } else {
									   $product = get_product_detail($cart['id']);
									   $name = $product['cproducts'];
									   
									   $fprice = $product['fprice'];
									   $fprice_sale = $product['fprice_sale'];
								   }
								   
								   if($fprice_sale < $fprice && ($product['ncheck'] == 1 || $product['cflash'] == 1)) {
									   $thanh_tien = $fprice_sale*$cart['qty'];
										$total += $thanh_tien;
								   } else {
										$thanh_tien = $fprice*$cart['qty'];
										$total += $thanh_tien;
									}
									
									$total_sale = $total; $_SESSION['nsale'] = 0;
									if(isset($_SESSION['price_sale'])) {
										$total_sale = $total_sale - $_SESSION['price_sale']; 
										$_SESSION['nsale'] = $_SESSION['price_sale'];
									} 
							?>
					  <div class="cart item" data-item-id="655069" data-item-position="0" data-need-update-qty="" data-has-error="">
						 <div class="item-info">
							<a href="#" title="" tabindex="-1" class="product-item-photo">
							   <span class="product-image-container product-image-container-35405" style="width: 110px;"><span class="product-image-wrapper" style="padding-bottom: 100%;"><img loading="lazy" lazy="" class="product-image-photo" src="<?php echo base_url().'upload/images_product/resize_images/'.$product['cimage_resize']?>"></span></span>   
							</a>
							<div class="product-item-name-wrapper">
							   <strong class="product-item-name"><a href="#"><?php echo $name;?></a></strong> 
							</div>
							<div class="product-item-details">
							   <div class="product-item-total">
								  <p class="product-item-price">
								  <span class="label">Đơn giá:</span>   
									  <?php if($fprice_sale < $fprice && ($product['ncheck'] == 1 || $product['cflash'] == 1)) { $price = $fprice_sale; ?>
									  <span class="cart-price"><span class="price"><?php echo number_format($fprice_sale); ?></span></span></span>    
									  <span class="old-price"><span class="price"><?php echo number_format($fprice); ?></span></span>
									  <?php } else { $price = $fprice; ?>
									  <span class="cart-price"><span class="price"><?php echo number_format($fprice); ?></span></span></span>
									  <?php } ?>
								  </p>
								  
								  <?php if($cart['iscolor']==1) { ?>
								  <div class="product-item-options">
									 <dl class="item-options">
										<dt>Phân loại</dt>
										<dd><?php echo $color['cname']; ?></dd>
									 </dl>
								  </div>
								  <?php } ?>
							   </div>
							   <div class="table-item-actions mobile-hide">
								<a href="javascript:del_cart('<?php echo $cart['id'] ?>','<?php echo $cart['iscolor'] ?>');" title="Xóa" class="action action-delete"><span> Xóa</span></a>
								</div>
							</div>
							<div class="table-item-qty">
							   <div class="field qty">
								  <div class="control qty details-qty ">
								  <button type="button" class="decreasing-qty" onclick="decrementValue('<?php echo $cart['id']?>','<?php echo $cart['iscolor'] ?>',<?php echo $price ?>);"></button>
								  <label> 
									<input value="<?php echo $cart['qty']?>" type="number" id="cquantity_<?php echo $cart['id']?>_<?php echo $cart['iscolor']?>" size="4" title="SL" class="input-text qty">
								  </label> 
								  <button type="button" class="increasing-qty" onclick="incrementValue('<?php echo $cart['id']?>','<?php echo $cart['iscolor'] ?>',<?php echo $price ?>);"></button>
								  </div>
							   </div>
							   <div class="table-item subtotal" data-calculation-price="104545.45" id="subtotal-item-655069" data-th="Tạm tính">
								  <p class="subtotal-title">Thành tiền</p>
								  <span class="price-including-tax" data-label="Đã bao gồm thuế"> 
								  <span class="cart-price"> <span class="price" id="price_<?php echo $cart['id'] ?>_<?php echo $cart['iscolor'] ?>"><?php echo number_format($thanh_tien); ?></span></span> 
								  </span>   
							   </div>
							</div>
						 </div>
					  </div>
					<?php } //exit($str); ?>
				   </div>
				</div>
			 </div>
		  </form>
	   </div>
	</div>
	<?php }else{?>
					 <p style="text-align:center;padding-top:20px;">Giỏ hàng của bạn chưa có sản phẩm.</p>
					 <?php }?> 	
</div>
<?php 
	$this->load->view($view_folder.'/modules/mod_footer');
	$this->load->view($view_folder.'/footer');
?>