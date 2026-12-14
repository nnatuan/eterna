<?php
   $this->load->view('header');
   $this->load->view('header_end');	
   $this->load->view('modules/mod_header');
   ?>
<div class='body'>
            <div class="top-link" itemscope itemtype="http://schema.org/BreadcrumbList">
               <span itemprop='itemListElement' itemscope itemtype='https://schema.org/ListItem'>
                  <a itemprop='item' href='<?php echo base_url(); ?>'><span itemprop='name'>Trang chủ</span></a>
                  <meta itemprop='position' content='1'>
               </span>
               <span itemprop='itemListElement' itemscope itemtype='https://schema.org/ListItem'>
                  <a itemprop='item' class='title' href='#'><span itemprop='name'>Tìm kiếm</span></a>
                  <meta itemprop='position' content='2'>
               </span>
            </div>
            <div class="top-line"></div>
            <div id="ctl00_content_pc_content" class="plp">
               <h1 class="h1title">Kết quả tìm kiếm</h1>
               <div class="line"></div>
               <div id="content-body">
                  <div id="left">
                     <div class="list-property-box">
                        <?php if(count($list)>0) {
						foreach ($list as $product) { ?>
						<div class='content-item item'>
                           <div class='ct_title_box title'>
                              <div class='ct_title'><a href='<?php echo base_url().$product['ccode_sec'].'/'.$product['ccode_cat'].'/'.$product['ccode']; ?>' class='vip'><?php echo $product['cproducts']; ?></a></div>
                              <div class='ct_date'><?php echo $product['ddate01']; ?></div>
                              <div class='clear'></div>
							  <div class="warning">Lưu ý: Thành viên thường xuyên bị khách hàng phản ánh đăng tin không có thật. Quý khách cân nhắc khi liên hệ.</div>
                           </div>
                           <div class='vipstar vip-0'></div>
                           <div class='thumbnail'><a href='<?php echo base_url().$product['ccode_sec'].'/'.$product['ccode_cat'].'/'.$product['ccode']; ?>'/><img src='<?php echo base_url().'upload/images_product/resize_images/'.$product['cimage_resize']?>' alt=''/></a></div>
                           <div class='text'>
                              <div class='ct_brief'><?php echo $product['cdescription']; ?>
							  <a href='<?php echo base_url().$product['ccode_sec'].'/'.$product['ccode_cat'].'/'.$product['ccode']; ?>'><< xem chi tiết >></a>
                              </div>
                              <div class='characteristics'>
								  <span class='road-width' title=''><?php echo $product['cduong_truoc_nha']; ?>m</span>
								  <span class='floors' title=''><?php echo $product['cso_lau']; ?> lầu</span>
								  <span class='bedroom' title=''><?php echo $product['cso_phong_ngu']; ?> phòng ngủ</span>
								  <?php if($product['ccho_de_xe']==1) { ?>
								  <span class='parking' title=''>chỗ để xe</span>
								  <?php } ?>
							  </div>
                              <div class='square-direct'>
                                 <div class='ct_dt'><label>Diện tích:</label> <?php echo $product['cdien_tich']; ?> m<sup>2</sup></div>
                                 <div class='ct_kt'><label>Kích thước:</label> <?php echo $product['cchieu_ngang']; ?>x<?php echo $product['cchieu_dai']; ?>m</div>
                                 <div class='ct_direct'><label>Hướng:</label> <?php echo get_huong_name($product['nid_huong']); ?></div>
                                 <div class='clear'></div>
                              </div>
                              <div class='price-dis'>
                                 <div class='ct_price'><label>Giá:</label> <?php echo $product['fprice']; ?> triệu </div>
                                 <div class='ct_dis'><?php echo $product['cdia_diem'].', '.get_district_name($product['nid_district']).', '.get_province_name($product['nid_province']); ?></div>
                                 <div class='clear'></div>
                              </div>
                           </div>
                           <input class='memberid' type='hidden' value='312963'/>
                           <div class='clear'></div>
                        </div>
                        <?php } } else { ?>
						<p class="text-center">Không tìm thấy kết quả phù hợp.</p>
						<?php } ?>
                     </div>
                     <div class="page hide">
                        <a class='active' href='#'>1</a><a href='/nha-dat/can-ban/trang--2.html'>2</a><a href='/nha-dat/can-ban/trang--3.html'>3</a><a href='/nha-dat/can-ban/trang--4.html'>4</a><a href='/nha-dat/can-ban/trang--5.html'>5</a><a href='/nha-dat/can-ban/trang--6.html'>6</a><a href='/nha-dat/can-ban/trang--7.html'>7</a><a href='/nha-dat/can-ban/trang--8.html'>8</a><a rel='nofollow' href='/nha-dat/can-ban/trang--9.html'>>></a>
                     </div>
                     <div class="recommend-properties">
                     </div>
                     <div class='tag-box'>
                     </div>
                     <div class='property-type-article'>
                     </div>
                  </div>
                  <div id="right">
                     <div class="search-box">
                        <?php $this->load->view('modules/mod_search'); ?>
                     </div>
                     <div class="banner-center"></div>
                     <div class='hot-links'>
                        <div class="item">
                           <h4 class="title uppercase">Nhà đất bán theo tỉnh</h4>
                           <ul>
                              <?php $list = get_province_all(); 
								foreach($list as $data) { ?>
                              <li><a href="<?php echo base_url().'san-pham/nha-dat-ban/province/'.$data['ccode']; ?>" title=''><?php echo $data['cname']; ?></a></li>
                              <?php } ?>
                              <li class='li-last'></li>
                           </ul>
                        </div>
                     </div>
                     <div class='hot-links'>
                        <div class="item">
                           <h4 class="title uppercase">Nhà đất cho thuê theo tỉnh</h4>
                           <ul>
                              <?php $list = get_province_all(); 
								foreach($list as $data) { ?>
                              <li><a href="<?php echo base_url().'san-pham/nha-dat-cho-thue/province/'.$data['ccode']; ?>" title=''><?php echo $data['cname']; ?></a></li>
                              <?php } ?>
                              <li class='li-last'></li>
                           </ul>
                        </div>
                     </div>			        	
                  </div>
                  <!-----end right--------->
                  <div class="clear"></div>
			   </div>
            </div>
         </div>
<script>
window.onload = function() {
	load_district('<?php echo $nid_province; ?>');
	jQuery('#nid_district').find('option[value=<?php echo $nid_district; ?>]').attr('selected','selected');
};
</script>         
<?php 
   $this->load->view('modules/mod_footer');
   $this->load->view('footer');
   ?>