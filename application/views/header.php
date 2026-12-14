<!DOCTYPE html>
<html xmlns="https://www.w3.org/1999/xhtml">
   <head>
   	<meta http-equiv="pragma" content="no-cache" />
      <?php	header("Content-Type: text/html; charset=UTF-8"); ?>
      <?php
         $title_global		= '';
         $tags_global		= '';
         $description_global	= '';
		 
		 $desc = get_config_byid2(4);
		$img = get_config_byid2(7);
		
		if($menu_top=="product_detail") {
			$fb_cimage_url  = base_url().'upload/images_product/fb/'.$cproduct_fb;
			$fb_cdescription  = $fb_cdescription;
		} elseif($menu_top=="news") {
			$fb_cimage_url  = base_url().'upload/image_article/'.$obj_news['cimage_thumb'];
			$fb_cdescription  = $obj_news['cnote'];
		} elseif($menu_top=="thuoc_dieu_tri") {
			$fb_cimage_url  = base_url().'upload/image_article/'.$obj_content['cimage_thumb'];
			$fb_cdescription  = $obj_content['cnote'];
		} else {
			$fb_cimage_url  = base_url().'upload/fb/'.$img['cimage'];
			$fb_cdescription  = $desc['cvalue'];
		}
         ?>

	  <meta property="og:title"              content="<?php echo $title; ?>" />
	  <meta property="og:description"        content="<?php echo $fb_cdescription; //$subsite['cmeta_desc_global']; ?>" />
      <meta property="og:image"              content="<?php echo $fb_cimage_url; //base_url().'upload/fb/'.$subsite['cimage_fb']; ?>" />

      <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0"/>

	  <meta name="mobile-web-app-capable" content="yes">
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

      <meta http-equiv="content-language" content ="vn" />
      <title><?php 
         if($title != '') 
         	echo $title; 
         else 
         { 
         	$obj_data = get_config_byid(3);
         	 foreach($obj_data as $data):
         		$title_global	= $data['cvalue'];
         	 endforeach;
         	echo $title_global;
         }
         ?>
      </title>
      <?php if($description != ''): ?>
      <?php 
         else: 
          $obj_data = get_config_byid(4);
          foreach($obj_data as $data):
         	$description_global		= $data['cvalue'];
          endforeach;	
         ?>
      <meta name="description" content="<?php echo $fb_cdescription; //$subsite['cmeta_desc_global']; //$description_global ?>">
      <?php endif; ?>
      <?php if (!empty($meta_noindex)): ?>
      <meta name="robots" content="noindex, nofollow"/>
      <?php else: ?>
      <meta name="robots" content="INDEX, FOLLOW"/>
      <meta name="robots" content="NOODP, NOYDIR"/>
      <?php endif; ?>
      <link href="<?php echo base_url().'favicon.ico'; ?>" rel="shortcut icon" type="image/x-icon">

	  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
		<script src="https://cdn.tailwindcss.com"></script>	
	  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>css/style.css?v=1.0.4" media="all" />
<?php
if (!function_exists('gx_render_image')) {
    /**
     * Render thẻ <img> chuẩn kèm kiểm tra file tồn tại; nếu chưa có ảnh hoặc file không tồn tại
     * sẽ hiển thị khung placeholder với icon Font Awesome picture (fa-regular fa-image).
     */
    function gx_render_image($rel_path, $alt = '', $img_class = 'w-full h-full object-cover', $extra_attrs = '') {
        $rel_path = trim((string)$rel_path);
        $alt_safe = htmlspecialchars((string)$alt, ENT_QUOTES, 'UTF-8');
        $placeholder = '<div class="gx-img-placeholder w-full h-full flex flex-col items-center justify-center gap-2 text-[#0F5132]/35 select-none p-4" aria-label="' . $alt_safe . '">'
                     . '<i class="fa-regular fa-image text-[40px] sm:text-[48px]"></i>'
                     . '<span class="text-[11px] font-semibold text-slate-400">Chưa có hình ảnh</span>'
                     . '</div>';

        if ($rel_path === '') {
            return $placeholder;
        }

        $is_external = (bool)preg_match('/^(https?:)?\/\//i', $rel_path);
        if (!$is_external) {
            $clean_rel = ltrim($rel_path, '/');
            $disk_path = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $clean_rel);
            if (!is_file($disk_path)) {
                return $placeholder;
            }
            $src_url = base_url() . $clean_rel;
        } else {
            $src_url = $rel_path;
        }

        return '<img src="' . htmlspecialchars($src_url, ENT_QUOTES, 'UTF-8') . '" alt="' . $alt_safe . '" class="' . htmlspecialchars($img_class, ENT_QUOTES, 'UTF-8') . '" ' . $extra_attrs . ' onerror="window.gxHandleImgError && window.gxHandleImgError(this)">';
    }
}
?>