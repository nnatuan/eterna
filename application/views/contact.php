<?php 
   $this->load->view('header');
   $this->load->view('header_end');	
   $this->load->view('modules/mod_header');		
?>
<main id="main" class="">
   <div id="content" role="main" class="content-area content-contact">
      
      <section class="section">
         <div class="bg section-bg fill bg-fill bg-loaded">
         </div>
         <div class="section-content relative">
            <div class="row" id="row-267507650">
               <div class=" medium-6 small-12 large-6">
                  <div class="col-inner">
                     <h3>Thông tin liên hệ</h3>
                     <?php $m = get_module_byid(10); echo $m['cnote']; ?>
                  </div>
               </div>
               <div class=" medium-6 small-12 large-6">
                  <div class="col-inner">
                     <h3>Liên hệ với Thera</h3>
                     <p>Vui lòng điền đầy đủ thông tin vào biểu mẫu và gửi cho chúng tôi. Chúng tôi sẽ liên hệ bạn sớm nhất có thể…</p>
                     <div role="form" class="wpcf7" id="wpcf7-f544-p41-o1" lang="vi" dir="ltr">
                        <form action="<?php echo base_url(); ?>lien-he" method="post" class="wpcf7-form init">
										   <div class="form-lien-he">
											  <p>
											  <label>Họ và tên</label>
											  <span class="wpcf7-form-control-wrap email-56"><input type="text" name="cname" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-email" aria-invalid="false" placeholder="Họ và tên..." required></span>
											  </p>
											  <p>
											  <label>Số điện thoại</label>
											  <span class="wpcf7-form-control-wrap email-56"><input type="text" name="cphone" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-email" aria-invalid="false" placeholder="Số điện thoại..." required></span>
											  </p>
											  <p>
											  <label>Bạn mong muốn giảm bao nhiêu cân?</label>
											  <span class="wpcf7-form-control-wrap email-56">
											  <select name="ccan_giam" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-email">
												<option value="Giảm < 5kg">Giảm < 5kg</option>
												<option value="Giảm 5 - 10kg">Giảm 5 - 10kg</option>
												<option value="Giảm > 10kg">Giảm > 10kg</option>
											  </select>
											  </span>
											  </p>
											  <p>
											  <label>Lời nhắn</label>
											  <span class="wpcf7-form-control-wrap textarea-99"><textarea name="cnote" cols="40" rows="10" class="wpcf7-form-control wpcf7-textarea" aria-invalid="false" placeholder="Bạn để lại lời nhắn ở đây chuyên viên điều dưỡng sẽ gọi lại xác nhận nhé."></textarea></span><br>
												 <input type="submit" name="btn_submit" value="ĐỒNG Ý" value="ĐĂNG KÝ NGAY" class="wpcf7-form-control has-spinner wpcf7-submit"><span class="wpcf7-spinner"></span>
											  </p>
										   </div>
										</form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <style>
            #section_952598279 {
            padding-top: 56px;
            padding-bottom: 56px;
            }
            #section_952598279 .ux-shape-divider--top svg {
            height: 150px;
            --divider-top-width: 100%;
            }
            #section_952598279 .ux-shape-divider--bottom svg {
            height: 150px;
            --divider-width: 100%;
            }
         </style>
      </section>
	  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7864732.067061474!2d100.61592982619938!3d15.740491815555092!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31157a4d736a1e5f%3A0xb03bb0c9e2fe62be!2zVmnhu4d0IE5hbQ!5e0!3m2!1svi!2s!4v1728548758823!5m2!1svi!2s" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
   </div>
</main>
<?php 
	$this->load->view('modules/mod_footer');
   $this->load->view('footer');
?>