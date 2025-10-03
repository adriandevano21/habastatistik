<?php
/**
 * Tema WP Mading, tema CMS WordPress untuk website sekolah
 * Author : Ciuss Creative
 * Facebook : http://facebook.com/ciussgw
 * Whatsapp : 0815-3274-4804
 */
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
		<?php 
		    preload_web_font_mading();
			head_meta_property_mading();
			wp_head();
		?>
	
	<!-- Tema Mading 2.0 dari ciuss.com rilis September 2021 -->

	</head>
	
	<body <?php body_class(); ?>>
	    <div class="mading">
		    
			<!-- Header -->
		    <section class="header madclear">
			    
			    <div class="mad_top">
			    	<div class="mad_container">
				    	<span id="hours">
					    	<span class="head_time"><i class="fa fa-clock-o"></i><span class="head_hours"><?php mading_re_hours(); ?></span></span>
							<span id="time"></span>:<span id="minu"></span>:<span id="secs"></span>
						</span>
						<span id="telp">
					    	<span class="head_phone"><i class="fa fa-phone"></i><span class="head_telp"><?php mading_re_telp(); ?></span></span>
							<span class="number"><?php mading_school_number(); ?></span>
						</span>
						<span id="imel">
					    	<span class="head_mail"><i class="fa fa-envelope"></i><span class="head_imel"><?php mading_re_imel(); ?></span></span>
							<span class="mailing"><?php mading_school_mailing(); ?></span>
						</span>
					</div>
				</div>
				
				<div class="mad_nav">
				    <div class="mad_container">
				    	<div class="mad_flex">
					    	<div class="mading_logo">
						    	<?php custom_logo_mading(); ?>
							</div>
							<div id="site-header-menu" class="site-header-menu box_nav">
					    	<?php 
						    	if (has_nav_menu('navigation')) {
							        wp_nav_menu(array(
								    	'theme_location' => 'navigation', 
								    	'container' => 'div', 
								    	'container_class' => 'nav', 
								    	'menu_class' => 'dd desktop deskmenu', 
								    	'menu_id' => 'dd', 
								    	'fallback_cb' => false
							    		)
							    	);
					    		} else {
							    	echo '<div class="nav">
								     	    <ul id="dd" class="dd desktop deskmenu">
									    		<li id="menu-item-319" class="menu-item">
										    		<a target="_blank" href="'. esc_url( 'https://wpnubie.com/menampilkan-menu-menu-pada-header-web/' ) .'">Buat Menu</a>
									    		</li>
									    	</ul>
								    	</div>';
						    	}
					    	?>
				        	</div>
				        	<span class="madmenu"><i class="fa fa-navicon"></i></span>
				        	<span class="madsearch"><i class="fa fa-search"></i></span>
				        	<?php get_search_form(); ?>
				    	</div>
			    	</div>
		    	</div>
			</section>
			<!-- end header -->
			
			<?php mading_home_slider(); ?>
			
			<!-- Content -->
			<div class="site_content madclear">
			    <?php if (is_front_page()) { ?>
				<div class="mad_sch">
				    <div class="mad_container">
				    	<div class="mad_nama">
				        	<h1 class="nama_sekolah"><?php mading_nama_sekolah(); ?></h1>
			        	</div>
				        <div class="mad_sos madclear">
					    	<div class="mading_sosial"><?php mading_social_icon(); ?></div>
						</div>
					</div>
				</div>
				<?php } ?>
			
			    <!-- running -->
				<div class="mad_ticker">
				    <div class="mad_container">
				        <div class="sekilas">
				    	    <span class="re_info"><?php mading_re_info(); ?></span>
				    	</div>
				        <div class="mad_today">
					        <span><?php echo esc_html( date_i18n('l, d M Y') ); ?></span>
				    	</div>
				    	<div class="running">
				            <ul id="madingnews" class="newstickers">
				                <?php running_text_mading(); ?>
				        	</ul>
						</div>
					</div>
				</div>
				<!-- end running -->