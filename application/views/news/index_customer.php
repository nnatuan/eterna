<?php
   $this->load->view('header');
   $this->load->view('header_end');	
   $this->load->view('modules/mod_header');
   ?>   

<style>
.circular-bar {
    text-align: center;
    margin-bottom: 25px;
}
.circular-bar .circular-bar-chart {
    position: relative;
}
.circular-bar strong {
    display: block;
    font-weight: 600;
    font-size: 18px;
    line-height: 30px;
    position: absolute;
    top: 35%;
    width: 80%;
    left: 10%;
    text-align: center;
}
.circular-bar label {
    display: block;
    font-weight: 100;
    font-size: 17px;
    line-height: 20px;
    position: absolute;
    top: 50%;
    width: 80%;
    left: 10%;
    text-align: center;
}
.process-bar .col-md-3 {
    flex: 0 0 auto;
    width: 25%;
}
</style>
<main id="main" class="khach-hang-detail">
                  <div class="page-wrapper page-right-sidebar">
                     <div class="row">
                        <div id="content" class="" role="main">
                           <div class="page-inner">
                              <header class="entry-header">
                                 <p id="breadcrumbs"><span><span><a href="<?php echo base_url(); ?>" >Trang chủ</a> » <span class="breadcrumb_last" aria-current="page"><?php echo get_cat_name($obj_news['nid_cat_news']); ?></span></span></span></span></p>
                              </header>
							  
							  <div class="row">
								  <div class="col large-4">
									<div class="col-inner">
									  <img src="<?php echo base_url().'upload/image_article/'.$obj_news['cimage_thumb'] ?>" style="border-radius:20px;box-shadow: rgba(0, 0, 0, 0.25) 0px 25px 50px -12px;" />
								   </div>
								   </div>
								   <div class="col large-8">
									  <div class="col-inner">
										 <div class="col col-lg-8">
											 <?php echo $obj_news['ccontent']; ?>
										</div>
									  </div>
								   </div>
								</div>
								
								<div class="row mt-xlg process-bar">
								  <div class="col-md-3">
									<div class="circular-bar">
									  <div style="text-align: center;" class="circular-bar-chart" data-percent="100" data-plugin-options='{"barColor": "#E36159", "delay": 300}' id="testimonial_h">
										<strong>Happiness</strong>
										<label>100%</p>
									  </div>
									</div>
								  </div>
								  <div class="col-md-3">
									<div class="circular-bar">
									  <div class="circular-bar-chart" data-percent="100" data-plugin-options='{"barColor": "#2cafa4", "delay": 300}' id="testimonial_e">
										<strong>Energy</strong>
										<label>100%</p>
									  </div>
									</div>
								  </div>
								  <div class="col-md-3">
									<div class="circular-bar">
									  <div class="circular-bar-chart" data-percent="100" data-plugin-options='{"barColor": "#2BAAB1", "delay": 600}' id="testimonial_c">
										<strong>Confidence</strong>
										<label>100%</label>
									  </div>
									</div>
								  </div>
								  <div class="col-md-3">
									<div class="circular-bar">
									  <div class="circular-bar-chart" data-percent="100" data-plugin-options='{"barColor": "#2BAAB1", "delay": 600}' id="testimonial_m">
										<strong>Motivation</strong>
										<label>100%</label>
									  </div>
									</div>
								  </div>
								</div>
						   </div>
                        </div>
                     </div>
                  </div>
               </main>
<script src="<?php echo base_url(); ?>js/process.js"></script>
<script src="<?php echo base_url(); ?>js/bundled.min.js"></script>               
<?php 
   $this->load->view('modules/mod_footer');
   $this->load->view('footer');
   ?>