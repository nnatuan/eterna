<?php
   $this->load->view('header');
   $this->load->view('header_end');	
   $this->load->view('modules/mod_header');
   ?>
<div class='body'>
            <div id="ctl00_content_top_link" class="top-link" itemscope="" itemtype="http://schema.org/BreadcrumbList">
               <span itemprop='itemListElement' itemscope itemtype='https://schema.org/ListItem'>
                  <a itemprop='item' href='<?php echo base_url(); ?>'><span itemprop='name'>Trang chủ</span></a>
                  <meta itemprop='position' content='1'>
               </span>
               <span itemprop='itemListElement' itemscope itemtype='https://schema.org/ListItem'>
                  <a itemprop='item' class='title' href='#'><span itemprop='name'><?php echo $sec_pro['cmaterial_products']; ?></span></a>
                  <meta itemprop='position' content='2'>
               </span>
               <span itemprop='itemListElement' itemscope itemtype='https://schema.org/ListItem'>
                  <a itemprop='item' class='title' href='#'><span itemprop='name'><?php echo $cat_pro['ccat_products']; ?></span></a>
                  <meta itemprop='position' content='3'>
               </span>
               <span itemprop='itemListElement' itemscope itemtype='https://schema.org/ListItem'>
                  <a itemprop='item' class='title' href='/nha-dat/can-ban/nha-mat-tien/2/ho-chi-minh.html'><span itemprop='name'><?php echo $title; ?></span></a>
                  <meta itemprop='position' content='4'>
               </span>

            </div>
            <div class="top-line"></div>
            <div id="ctl00_content_pc_content" class="content plp">
               <div id="left">
                  <div class="property">
                     <div class='title'>
                        <h1><?php echo $title; ?></h1>
                        <span class='date'>Ngày đăng: Hôm nay</span>
                     </div>
                     
                     <div class='moreinfor'>
                        <span class='price'>
							<span class='label'>Giá: </span><span class='value'><?php echo $obj_detail['fprice']; ?> triệu</span>
						</span>
						<span class='square'>
							<span class='label'>Diện tích: </span> <span class='value'><?php echo $obj_detail['cdien_tich']; ?> m<sup>2</sup></span>
						</span>
                        <div class='clear'></div>
                     </div>
                     <div class='address'><span class='label'>Địa chỉ tài sản:</span><span class='value'><?php echo $obj_detail['cdia_diem'].', '.get_district_name($obj_detail['nid_district']).', '.get_province_name($obj_detail['nid_province']); ?></span></div>
                     <div class='moreinfor1'>
                        <div class='title'>Các thông tin khác</div>
                        <div class='infor'>
                           <table vspace='0' hspace='0' cellspacing='0'>
                              <tr>
                                 <td>Mã tin</td>
                                 <td><?php echo $obj_detail['ccode_product']; ?></td>
                                 <td>Hướng</td>
                                 <td><?php echo get_huong_name($obj_detail['nid_huong']); ?></td>
                                 <td>Phòng ăn</td>
                                 <td><?php if($obj_detail['cphong_an']==1) echo '<i class="fa fa-check" aria-hidden="true"></i>'; else echo '<i class="fa fa-times" aria-hidden="true"></i>'; ?></td>
                              </tr>
                              <tr>
                                 <td>Loại tin</td>
                                 <td><?php echo get_loai_tin_name($obj_detail['nid_loai_tin']); ?></td>
                                 <td>Đường trước nhà</td>
                                 <td><?php echo $obj_detail['cduong_truoc_nha']; ?>m</td>
                                 <td>Nhà bếp</td>
                                 <td><?php if($obj_detail['cnha_bep']==1) echo '<i class="fa fa-check" aria-hidden="true"></i>'; else echo '<i class="fa fa-times" aria-hidden="true"></i>'; ?></td>
                              </tr>
                              <tr>
                                 <td>Loại BDS</td>
                                 <td><?php echo get_loai_bds_name($obj_detail['nid_loai_bds']); ?></td>
                                 <td>Pháp lý</td>
                                 <td><?php echo $obj_detail['cphap_ly']; ?></td>
                                 <td>Sân thượng</td>
                                 <td><?php if($obj_detail['csan_thuong']==1) echo '<i class="fa fa-check" aria-hidden="true"></i>'; else echo '<i class="fa fa-times" aria-hidden="true"></i>'; ?></td>
                              </tr>
                              <tr>
                                 <td>Chiều ngang</td>
                                 <td><?php echo $obj_detail['cchieu_ngang']; ?>m</td>
                                 <td>Số lầu</td>
                                 <td><?php echo $obj_detail['cso_lau']; ?></td>
                                 <td>Chổ để xe hơi</td>
                                 <td><?php if($obj_detail['ccho_de_xe']==1) echo '<i class="fa fa-check" aria-hidden="true"></i>'; else echo '<i class="fa fa-times" aria-hidden="true"></i>'; ?></td>
                              </tr>
                              <tr>
                                 <td>Chiều dài</td>
                                 <td><?php echo $obj_detail['cchieu_dai']; ?>m</td>
                                 <td>Số phòng ngủ</td>
                                 <td><?php echo $obj_detail['cso_phong_ngu']; ?></td>
                                 <td>Chính chủ</td>
                                 <td><?php if($obj_detail['cchinh_chu']==1) echo '<i class="fa fa-check" aria-hidden="true"></i>'; else echo '<i class="fa fa-times" aria-hidden="true"></i>'; ?></td>
                              </tr>
                           </table>
                        </div>
                     </div><?php //echo $obj_detail['cdetail']; ?>
					 <div class='detail text-content'>Chủ Cần Bán Nhà Chính Chủ Sổ Hồng Riêng, Mặt Tiền Đường Đoàn Nguyễn Tuấn, Xã Hưng Long , Huyện Bình Chánh. Gần Ngay Chợ Bình Chánh.
                        Giá: 700 Tr – Đang cho Thuê 7.5tr/th – Hợp đồng còn 6 Tháng
                        Diện tích: 5 x 20m
                        Kết Cấu: 1 Trệt 3 Lầu ( 4 Phòng Ngủ, 4 nhà vệ sinh, 1 Phòng khách ,1 Ban công  )
                        Khu dân cư hiện hữu, an ninh, dân trí cao, nhà cao tầng đồng bộ.Tặng Full nội thất như hình
                        Đường Trước nhà 8m, oto chạy, 500m ra tới chợ.
                        Pháp Lý: Sổ Hồng Riêng. Hoàn công đầy đủ. Hỗ trợ vay bank
                        Khách đi xem thiện chí liên hệ em Lý để mua giá tốt hơn
                     </div>
                     <div class='image-tab'><span class='view-image selected'>Hình ảnh</span></div>
                     <div class='images'>
                        <div class='imageview'><img id='limage' alt='' src='<?php echo base_url()?>upload/images_product/full_images/<?php echo $obj_detail['cimage']?>' onclick='showImage(this.src)'/></div>
                        <div class='image-list'>
							<?php $list = get_img_by_product($obj_detail['nid']);
								foreach ($list as $img) { ?>
							<span>
								<img class='limage' alt='' src='<?php echo base_url().'upload/images_product/sub_images/'.$img['cimage']; ?>' onclick='showImage(this.src)'/>
							</span>
							<?php } ?>
						</div>
                     </div>
                     
                     <div class="notices">
                        <h3>Lưu ý:</h3>
                        <p>Các bạn đang xem tin đăng trong mục "<b>Mua bán nhà mặt phố, bán nhà mặt tiền  Huyện Bình Chánh, Hồ Chí Minh</b>". Các thông tin rao vặt là do người đăng tin đăng tải toàn bộ thông tin. Chúng tôi hoàn toàn không chịu trách nhiệm về bất cứ thông tin nào liên qua đến các thông tin này. Chúng tôi luôn cố gắng để đưa các tin tức nhanh và chính xác nhất cho các bạn.</p>
                     </div>
                  </div>
                  <!--property-->		

                  <div class="relative-property">
                     <div>
                        <div id="ctl00_content_relative_property_title" class="content-header">
                           <h2>Các bài đăng liên quan</h2>
                        </div>
                     </div>
                     <div id="ctl00_content_relative_property_content" class="content-items">
                        
                        <?php $list_product = get_product_relate($obj_detail['nid'],$obj_detail['nid_cat_products']);
						foreach ($list_product as $product) {
						?>
						<div class='content-item'>
                           <div>
                              <div class='ct_title'><a href='<?php echo base_url().$product['ccode_sec'].'/'.$product['ccode_cat'].'/'.$product['ccode']; ?>'><?php echo $product['cproducts']; ?></a></div>
                              <div class='ct_date'>Hôm nay</div>
                              <div class='clear'></div>
                           </div>
                           <div class='thumbnail'><a href='<?php echo base_url().$product['ccode_sec'].'/'.$product['ccode_cat'].'/'.$product['ccode']; ?>'/><img src='<?php echo base_url().'upload/images_product/resize_images/'.$product['cimage_resize']?>' alt=''/></a></div>
                           <div class='text'>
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
                           <div class='clear'></div>
                        </div>
                        <?php } ?>
                        <div class='viewmore'><a href='#'>Xem thêm các tin khác</a></div>
                     </div>
                     <!----end sale content----->		
                  </div>
               </div>
               <!--left-->		
               <div id="right">
                  <div class='contact hide'>
                     <div class='contact-info'>
                        <div class='title'>Thông tin liên hệ</div>
                        <div class='content'>
                           <div class='name'>Huỳnh Ngọc Thiên Lý</div>
                           <div class='fone'>
                              <a href='tel:0899411842'>0899.411.842</a>
                              <div class='dvviewphone'><img class='captchagenerator' src='/CaptchaGenerator.ashx?a=8084' align='left' width='90' height='30'><input name='captcha' type='text' id='captcha_viewphone' class='captcha' style='height:26px; margin-left:5px; width:75px' maxlength='5'><span class='viewphone'>(Bấm xem số điện thoại)</span></div>
                           </div>
                           <div class='introduce'></div>
                           <div class='review-box'>
                              <span class='review-score'>Được đánh giá:</span>
                              <span class='review-star'>
                              <span class='rate' style='width:60%;'></span>
                              </span>
                           </div>
                           <div class='view-more'><a href='/nha-moi-gioi/thi-881878.html'>Xem thêm 2 tin khác của thành viên này</a></div>
                        </div>
                     </div>
                  </div>
                  <div class='head-search'>Tìm kiếm nhà đất</div>
                  <div class="search-box">
                     <?php $this->load->view('modules/mod_search'); ?>
                  </div>
                  <div class="banner-center"></div>
                  <div class="right-navigation-box">
                     <div class="item groupbydistrict">
                        <div class="title">
                           <h2 id="ctl00_content_groupByPropertyDistrictTitle">Bán nhà mặt tiền tại <?php echo get_province_name($obj_detail['nid_province']); ?></h2>
                        </div>
                        <div id="ctl00_content_groupByPropertyDistrict" class="content">
                           <ul>
                              <li><a title='Ban nha mat tien Quan 1' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/132/quan-1.html'>Bán nhà <b>Quận 1</b></a></li>
                              <li><a title='Ban nha mat tien Quan 2' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/133/quan-2.html'>Bán nhà <b>Quận 2</b></a></li>
                              <li><a title='Ban nha mat tien Quan 3' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/134/quan-3.html'>Bán nhà <b>Quận 3</b></a></li>
                              <li><a title='Ban nha mat tien Quan 4' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/135/quan-4.html'>Bán nhà <b>Quận 4</b></a></li>
                              <li><a title='Ban nha mat tien Quan 5' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/136/quan-5.html'>Bán nhà <b>Quận 5</b></a></li>
                              <li><a title='Ban nha mat tien Quan 6' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/137/quan-6.html'>Bán nhà <b>Quận 6</b></a></li>
                              <li><a title='Ban nha mat tien Quan 7' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/138/quan-7.html'>Bán nhà <b>Quận 7</b></a></li>
                              <li><a title='Ban nha mat tien Quan 8' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/139/quan-8.html'>Bán nhà <b>Quận 8</b></a></li>
                              <li><a title='Ban nha mat tien Quan 9' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/140/quan-9.html'>Bán nhà <b>Quận 9</b></a></li>
                              <li><a title='Ban nha mat tien Quan 10' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/141/quan-10.html'>Bán nhà <b>Quận 10</b></a></li>
                              <li><a title='Ban nha mat tien Quan 11' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/142/quan-11.html'>Bán nhà <b>Quận 11</b></a></li>
                              <li><a title='Ban nha mat tien Quan 12' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/143/quan-12.html'>Bán nhà <b>Quận 12</b></a></li>
                              <li><a title='Ban nha mat tien Quan Binh Tan' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/144/quan-binh-tan.html'>Bán nhà <b>Quận Bình Tân</b></a></li>
                              <li><a title='Ban nha mat tien Quan Binh Thanh' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/145/quan-binh-thanh.html'>Bán nhà <b>Quận Bình Thạnh</b></a></li>
                              <li><a title='Ban nha mat tien Quan Go Vap' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/146/quan-go-vap.html'>Bán nhà <b>Quận Gò Vấp</b></a></li>
                              <li><a title='Ban nha mat tien Quan Phu Nhuan' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/147/quan-phu-nhuan.html'>Bán nhà <b>Quận Phú Nhuận</b></a></li>
                              <li><a title='Ban nha mat tien Quan Tan Binh' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/148/quan-tan-binh.html'>Bán nhà <b>Quận Tân Bình</b></a></li>
                              <li><a title='Ban nha mat tien Quan Tan Phu' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/149/quan-tan-phu.html'>Bán nhà <b>Quận Tân Phú</b></a></li>
                              <li><a title='Ban nha mat tien Thanh pho Thu Duc' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/150/thanh-pho-thu-duc.html'>Bán nhà <b>Thành phố Thủ Đức</b></a></li>
                              <li><a title='Ban nha mat tien Huyen Binh Chanh' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/151/huyen-binh-chanh.html'>Bán nhà <b>Huyện Bình Chánh</b></a></li>
                              <li><a title='Ban nha mat tien Huyen Can Gio' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/152/huyen-can-gio.html'>Bán nhà <b>Huyện Cần Giờ</b></a></li>
                              <li><a title='Ban nha mat tien Huyen Cu Chi' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/153/huyen-cu-chi.html'>Bán nhà <b>Huyện Củ Chi</b></a></li>
                              <li><a title='Ban nha mat tien Huyen Hoc Mon' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/154/huyen-hoc-mon.html'>Bán nhà <b>Huyện Hóc Môn</b></a></li>
                              <li><a title='Ban nha mat tien Huyen Nha Be' href='/nha-dat/can-ban/nha-mat-tien/ho-chi-minh/155/huyen-nha-be.html'>Bán nhà <b>Huyện Nhà Bè</b></a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
               <!--right-->		
               <div class="clear"></div>
            </div>
         </div>
<?php 
	$this->load->view('modules/mod_footer');
	$this->load->view('footer');
?>
