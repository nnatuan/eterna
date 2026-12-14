<?php
   $this->load->view('header');
   $this->load->view('header_end');	
   $this->load->view('modules/mod_header');
   ?> 
<style>
.box-image {
	width:40%;
}
.box-image .image-cover {
	padding-top:56%;
}
.khach-hang .box-image {
	width:20%;
}
.khach-hang .box-image .image-cover {
	padding-top:60%;
}
.khach-hang .box-image img {
	object-fit: contain !important;
}
</style>   
<main id="main" class="<?php echo $menu_top; ?>">
                  <div class="blog-wrapper blog-archive page-wrapper">
                     <div class="row">
                        <div id="content" class="large-9 left col col-divided" role="main">
                           <div class="page-inner">
                              <header class="entry-header">
                                 <p id="breadcrumbs"><span><span><a href="<?php echo base_url(); ?>" >Trang chủ</a> » <span class="breadcrumb_last" aria-current="page"><?php echo $title; ?></span></span></span></span></p>
                              </header>
                              <div class="row large-columns-1 medium-columns- small-columns-1">
								<?php 
								foreach($obj_news_list as $data) {
								?>
								<div class="col post-item">
								  <div class="col-inner">
									 <a href="<?php echo base_url().$menu_top.'/'.$data['ccode']; ?>" class="plain">
										<div class="box box-vertical box-text-bottom box-blog-post has-hover">
										   <div class="box-image" style="">
											  <div class="image-cover" style="">
												 <img width="300" height="145" src="<?php echo base_url().'upload/image_article/'.$data['cimage_thumb'] ?>" data-src="<?php echo base_url().'upload/image_article/'.$data['cimage_thumb'] ?>" class="attachment-medium size-medium wp-post-image lazy-load-active" alt="" decoding="async" loading="lazy" srcset="<?php echo base_url().'upload/image_article/'.$data['cimage_thumb'] ?>" sizes="(max-width: 300px) 100vw, 300px">  							  							  						
											  </div>
										   </div>
										   <div class="box-text text-left">
											  <div class="box-text-inner blog-post-inner">
												 <h5 class="post-title is-large "><?php echo $data['ctitle']; ?></h5>
												 <div class="is-divider"></div>
												 <p class="from_the_blog_excerpt "><?php echo strip_tags($data['cshort_content']); ?></p>
											  </div>
										   </div>
										</div>
									 </a>
								  </div>
							   </div>
								<?php } ?>
								</div>
							</div>
                        </div>
                        <div class="large-3 col">
                           <?php $this->load->view('modules/mod_right_article'); ?>
						</div>
                     </div>
                  </div>
               </main>
               
<?php 
   $this->load->view('modules/mod_footer');
   $this->load->view('footer');
   ?>