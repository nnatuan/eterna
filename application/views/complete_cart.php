<?php
   $this->load->view($view_folder.'/header');
   $this->load->view($view_folder.'/header_end');	
   $this->load->view($view_folder.'/modules/mod_header');
   ?>   
<div class="main container">
	<div class="title_box text-center"><h4 class="title">Hoàn tất đặt hàng</h4></div>
   <div class="content text-center">
      <p>Cám ơn quý khách đã mua sản phẩm tại <strong>Seedee</strong>. <br>Chúng tôi sẽ nhanh chóng giao hàng đến quý khách trong thời gian sớm nhất!</p>
	  <p><a href="<?php echo base_url(); ?>">Quay về trang chủ</a></p>
   </div>
</div>
<?php 
   $this->load->view($view_folder.'/modules/mod_footer');
   $this->load->view($view_folder.'/footer');
   ?>