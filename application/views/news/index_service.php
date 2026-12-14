<?php
   $this->load->view('header');
   $this->load->view('header_end');	
   $this->load->view('modules/mod_header');
   ?>   
<main id="main" class="">
                  <div class="page-wrapper page-right-sidebar">
                     <div class="row">
                        <div id="content" class="" role="main">
                           <div class="page-inner">
                              <header class="entry-header">
                                 <p id="breadcrumbs"><span><span><a href="<?php echo base_url(); ?>" >Trang chủ</a> » <span class="breadcrumb_last" aria-current="page"><?php echo get_cat_name($obj_news['nid_cat_news']); ?></span></span></span></span></p>
                              </header>
							  
							  <div class="row">
							   <div class="col medium-6 small-12 large-6">
								  <div class="col-inner">
									 <div class="col col-lg-8">
										<?php echo $obj_news['ccontent']; ?>
									</div>
								  </div>
							   </div>
							   <div class="col medium-6 small-12 large-6">
								  <img src="<?php echo base_url().'upload/image_article/'.$obj_news['cimage_thumb'] ?>" style="border-radius:20px;box-shadow: rgba(0, 0, 0, 0.25) 0px 25px 50px -12px;" />
							   </div>
							</div>
							
							<div class="row">
								<div class="col medium-6 small-12 large-12">
								<?php echo $obj_news['cnote']; ?>
								</div>
							</div>
							
							<?php /*
							<div class="desktop">
							  <img loading="lazy" decoding="async" width="" height="" src="<?php $m = get_module_byid(6); echo base_url().'upload/images_module/'.$m['cimage']; ?>" data-src="<?php echo base_url().'upload/images_module/'.$m['cimage']; ?>" class="lazy-load attachment-medium size-medium" alt="" srcset="" data-srcset="<?php echo base_url().'upload/images_module/'.$m['cimage']; ?>" sizes="(max-width: 300px) 100vw, 300px" style="margin-bottom:5px;border-radius:20px" />
							  <img loading="lazy" decoding="async" width="" height="" src="<?php $m = get_module_byid(7); echo base_url().'upload/images_module/'.$m['cimage']; ?>" data-src="<?php echo base_url().'upload/images_module/'.$m['cimage']; ?>" class="lazy-load attachment-medium size-medium" alt="" srcset="" data-srcset="<?php echo base_url().'upload/images_module/'.$m['cimage']; ?>" sizes="(max-width: 300px) 100vw, 300px" style="margin-bottom:5px;border-radius:20px" />
							  <img loading="lazy" decoding="async" width="" height="" src="<?php $m = get_module_byid(8); echo base_url().'upload/images_module/'.$m['cimage']; ?>" data-src="<?php echo base_url().'upload/images_module/'.$m['cimage']; ?>" class="lazy-load attachment-medium size-medium" alt="" srcset="" data-srcset="<?php echo base_url().'upload/images_module/'.$m['cimage']; ?>" sizes="(max-width: 300px) 100vw, 300px" style="margin-bottom:5px;border-radius:20px" />
							  </div>
							  
							 <div class="mobile">
							  <div class="row">
                              <div class="col medium-4 small-12 large-4"  >
                                  <img loading="lazy" decoding="async" width="" height="" src="<?php $m = get_module_byid(14); echo base_url().'upload/images_module/'.$m['cimage']; ?>" data-src="<?php echo base_url().'upload/images_module/'.$m['cimage']; ?>" class="lazy-load attachment-medium size-medium" alt="" srcset="" data-srcset="<?php echo base_url().'upload/images_module/'.$m['cimage']; ?>" sizes="(max-width: 300px) 100vw, 300px" style="margin-bottom:5px;border-radius:20px" />
                              </div>
                              <div class="col medium-4 small-12 large-4"  >
                                  <img loading="lazy" decoding="async" width="" height="" src="<?php $m = get_module_byid(15); echo base_url().'upload/images_module/'.$m['cimage']; ?>" data-src="<?php echo base_url().'upload/images_module/'.$m['cimage']; ?>" class="lazy-load attachment-medium size-medium" alt="" srcset="" data-srcset="<?php echo base_url().'upload/images_module/'.$m['cimage']; ?>" sizes="(max-width: 300px) 100vw, 300px" style="margin-bottom:5px;border-radius:20px" />
                              </div>
							  <div class="col medium-4 small-12 large-4"  >
                                  <img loading="lazy" decoding="async" width="" height="" src="<?php $m = get_module_byid(16); echo base_url().'upload/images_module/'.$m['cimage']; ?>" data-src="<?php echo base_url().'upload/images_module/'.$m['cimage']; ?>" class="lazy-load attachment-medium size-medium" alt="" srcset="" data-srcset="<?php echo base_url().'upload/images_module/'.$m['cimage']; ?>" sizes="(max-width: 300px) 100vw, 300px" style="margin-bottom:5px;border-radius:20px" />
                              </div>
							  </div>
							</div>
							*/ ?>
							
							<div id="dang-ky" style="height:50px;"></div>
							<div style="background:#eee;padding: 20px;border-radius: 20px;">
							  <div class="row">
							   <div class="col medium-6 small-12 large-6 pb0" style="padding-bottom:0;">
								  <div class="col-inner">
									 <h2 class="text-center">ĐĂNG KÝ DỊCH VỤ</h2>
									 <div role="form" class="wpcf7">
										<form action="" method="post" class="wpcf7-form init">
										   <div class="form-lien-he">
											  <p>
											  <label>Dịch vụ đăng ký</label>
											  <span class="wpcf7-form-control-wrap email-56"><input type="text" name="email-56" value="<?php echo $obj_news['ctitle']; ?>" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-email" aria-invalid="false" placeholder="Họ và tên..." required disabled readonly></span>
											  </p>
											  <p>
											  <label>Họ và tên</label>
											  <span class="wpcf7-form-control-wrap email-56"><input type="text" name="email-56" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-email" aria-invalid="false" placeholder="Họ và tên..." required></span>
											  </p>
											  <p>
											  <label>Số điện thoại</label>
											  <span class="wpcf7-form-control-wrap email-56"><input type="text" name="email-56" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-email" aria-invalid="false" placeholder="Số điện thoại..." required></span>
											  </p>
											  
											  <p>
											  <label>Lời nhắn</label>
											  <span class="wpcf7-form-control-wrap textarea-99"><textarea name="textarea-99" cols="40" rows="10" class="wpcf7-form-control wpcf7-textarea" aria-invalid="false" placeholder="Bạn để lại lời nhắn ở đây chuyên viên điều dưỡng sẽ gọi lại xác nhận nhé."></textarea></span><br>
												 <input type="submit" value="ĐĂNG KÝ" class="wpcf7-form-control has-spinner wpcf7-submit"><span class="wpcf7-spinner"></span>
											  </p>
										   </div>
										   <div class="wpcf7-response-output" aria-hidden="true"></div>
										</form>
									 </div>
								  </div>
							   </div>
							   <div class="col medium-6 small-12 large-6">
								  <img src="<?php $m = get_module_byid(20); echo base_url().'upload/images_module/'.$m['cimage']; ?>" style="border-radius:20px;box-shadow: rgba(0, 0, 0, 0.25) 0px 25px 50px -12px;" />
							   </div>
							</div>
                           </div>
						   </div>
                        </div>
                     </div>
                  </div>
               </main>
               
<?php 
   $this->load->view('modules/mod_footer');
   $this->load->view('footer');
   ?>