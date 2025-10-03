<?php
/**
 * Custom WP Mading template tags
 * Fungsi pendukung tema WP Mading
 */

// Sudah
if ( ! function_exists( 'custom_logo_mading' ) ) :
    function custom_logo_mading() {
    	if ( function_exists( 'the_custom_logo' ) ) {
			    the_custom_logo();
	    }
    }
endif;
// Sudah
if ( ! function_exists( 'preload_web_font_mading' ) ) :
    function preload_web_font_mading() {
        get_template_part('header/meta-preload');
	}
endif;
// Sudah
if ( ! function_exists( 'head_meta_property_mading' ) ) :
    function head_meta_property_mading() {
        get_template_part('header/meta');
	}
endif;
// Sudah
if ( ! function_exists( 'head_meta_desc_mading' ) ) :
    function head_meta_desc_mading() {
		if (is_front_page()) {
			bloginfo('description');
		} else if (is_singular()) {
			if (function_exists('smart_excerpt')) smart_excerpt(get_the_excerpt(), 60);
		} else {
			echo '';
		}
	}
endif;
// Sudah
if ( ! function_exists( 'mading_home_slider' ) ) :
    function mading_home_slider() {
		if (is_front_page()) {  
	        get_template_part('header/slider');
		}
	}
endif;
// Sudah
if ( ! function_exists( 'slide_time_out' ) ) :
    function slide_time_out() {
		$permile = 1000;
		$perslide = get_theme_mod('slide_timer');
		$time_out_slide = $permile * $perslide;
		if ( get_theme_mod('slide_timer') != "" ) {
	    	echo esc_html( $time_out_slide ); 
		} else {
			echo 6000;
		}
	}
endif;
// Sudah
if ( ! function_exists( 'mading_get_beranda_after_slider' ) ) :
	function mading_get_beranda_after_slider() {
		get_template_part('beranda/after-slider');
	}
endif;
// Sudah
if ( ! function_exists( 'mading_get_beranda_quotes' ) ) :
	function mading_get_beranda_quotes() {
		get_template_part('beranda/quotes');
	}
endif;
// Sudah
if ( ! function_exists( 'mading_get_beranda_school_teams' ) ) :
	function mading_get_beranda_school_teams() {
		get_template_part('beranda/personel');
	}
endif;
// Sudah
if ( ! function_exists( 'mading_get_beranda_blog_guru' ) ) :
	function mading_get_beranda_blog_guru() {
		get_template_part('beranda/blog');
	}
endif;
// Sudah
if ( ! function_exists( 'mading_get_beranda_bot_blocks' ) ) :
	function mading_get_beranda_bot_blocks() {
		get_template_part('beranda/bot-block');
	}
endif;

// Sudah
function mading_customize_partial_namasekolah() {
	mading_nama_sekolah();
}
if ( ! function_exists( 'mading_nama_sekolah' ) ) :
	function mading_nama_sekolah() {
		if ( get_theme_mod('nama_sekolah') != "" ) {
	    	echo esc_html( get_theme_mod( 'nama_sekolah') ); 
		} else {
			esc_html_e('SMA Negeri 1 Comal - Pemalang', 'mading');
		}
	}
endif;
// Sudah
function mading_customize_partial_address() {
	mading_address();
}
if ( ! function_exists( 'mading_address' ) ) :
	function mading_address() {
		if ( get_theme_mod('address_data') != "" ) {
	        echo esc_html( get_theme_mod( 'address_data') ); 
		} else {
			esc_html_e('Jln. Jend A Yani No. 77 Comal, Pemalang, Jawa Tengah', 'mading');
		}
	}
endif;
// sudah
function mading_customize_partial_nspn() {
	mading_nspn();
}
if ( ! function_exists( 'mading_nspn' ) ) :
	function mading_nspn() {
		if ( get_theme_mod('nspn_data') != "" ) {
	        echo esc_html( get_theme_mod( 'nspn_data') ); 
		} else {
			esc_html_e('20404xxx', 'mading');
		}
	}
endif;


		
function mading_customize_partial_kepalasekolah() {
	mading_kepala_sekolah();
}
if ( ! function_exists( 'mading_kepala_sekolah' ) ) :
	function mading_kepala_sekolah() {
		if ( get_theme_mod('kepala_sekolah') != "" ) {
	    	echo esc_html( get_theme_mod( 'kepala_sekolah') ); 
		} else {
			esc_html_e( 'Yayun Ciuss', 'mading' ); 
		}
	}
endif;

function mading_customize_partial_fotokepala() {
	mading_get_photos();
}
if ( ! function_exists( 'mading_get_photos' ) ) :
	function mading_get_photos() {
		if ( get_theme_mod('foto_kepala') != "" ) {
	    	echo '<img src="'.esc_url( get_theme_mod( 'foto_kepala') ).'" />'; 
		} else {
			echo '<img src="'.esc_url( get_theme_file_uri('images/master.jpg') ).'" />'; 
		}
	}
endif;

function mading_customize_partial_number() {
	mading_school_number();
}
if ( ! function_exists( 'mading_school_number' ) ) :
	function mading_school_number() {
		if ( get_theme_mod('telpon_data') != "" ) {
			$tel = get_theme_mod('telpon_data'); 
			$new_tel = preg_replace("/[^A-Za-z0-9?!]/",'',$tel);
	    	echo '<a target="_blank" href="tel:'. esc_html( $new_tel ).'">'. esc_html( get_theme_mod( 'telpon_data' ) ).'</a>';
		} else {
			echo '<a target="_blank" href="tel:000000000">'. esc_html_e( '62 8000 xxx', 'mading' ) .'</a>';
		}
	}
endif;
function mading_customize_partial_mailing() {
	mading_school_mailing();
}
if ( ! function_exists( 'mading_school_mailing' ) ) :
	function mading_school_mailing() {
		if ( get_theme_mod('email_data') != "" ) {
	    	echo '<a target="_blank" href="mailto:'. esc_html( get_theme_mod('email_data') ).'">'. esc_html( get_theme_mod('email_data') ).'</a>';
		} else {
			echo '<a target="_blank" href="mailto:mading@mading.ciuss">mading@mading.ciuss</a>';
		}
	}
endif;	

function mading_customize_partial_email() {
	mading_social_icon();
}
function mading_customize_partial_wanumber() {
	mading_social_icon();
}
function mading_customize_partial_facebook() {
	mading_social_icon();
}
function mading_customize_partial_twitter() {
	mading_social_icon();
}
function mading_customize_partial_instagram() {
	mading_social_icon();
}
function mading_customize_partial_youtube() {
	mading_social_icon();
}
if ( ! function_exists( 'mading_social_icon' ) ) :
	function mading_social_icon() {
		if ( get_theme_mod('facebook_data') != "" ) {
	        echo '<a target="_blank" href="'. esc_url( get_theme_mod( 'facebook_data' ) ).'" target="_blank"><i class="fa fa-facebook"></i></a>';
	    }
		if ( get_theme_mod('twitter_data') != "" ) {
	        echo '<a target="_blank" href="'. esc_url( get_theme_mod( 'twitter_data' ) ).'" target="_blank"><i class="fa fa-twitter"></i></a>';
	    }
		if ( get_theme_mod('instagram_data') != "" ) {
	        echo '<a target="_blank" href="'. esc_url( get_theme_mod( 'instagram_data' ) ).'" target="_blank"><i class="fa fa-instagram"></i></a>';
	    }
		if ( get_theme_mod('youtube_data') != "" ) {
	        echo '<a target="_blank" href="'. esc_url( get_theme_mod( 'youtube_data' ) ).'" target="_blank"><i class="fa fa-youtube"></i></a>';
	    }
		if ( get_theme_mod('email_data') != "" ) {
	    	echo '<a target="_blank" href="mailto:'. esc_html( get_theme_mod('email_data') ).'"><i class="fa fa-envelope-o"></i></a>';
		}
		
		if ( get_theme_mod('chat_sekolah') != "" ) {
		     $wa_mess = get_theme_mod('chat_sekolah'); 
	    } else {
	        $wa_mess = 'Saya ingin bertanya seputar sekolah ini..'; 
	    }
		if ( get_theme_mod('wa_data') != "" ) {
			$was = get_theme_mod('wa_data'); 
			$new_was = preg_replace("/[^A-Za-z0-9?!]/",'',$was);
	    	echo '<a class="web_wa" target="_blank" href="https://web.whatsapp.com/send?phone='. esc_html( $new_was ).'&text='. esc_html( $wa_mess ).'"><i class="fa fa-whatsapp"></i></a>';
			echo '<a class="mob_wa" target="_blank" href="https://api.whatsapp.com/send?phone='. esc_html( $new_was ).'&text='. esc_html( $wa_mess ).'"><i class="fa fa-whatsapp"></i></a>';
		} else {
			echo '<a class="web_wa" target="_blank" href="https://web.whatsapp.com/send?text='. esc_html( $wa_mess ).'"><i class="fa fa-whatsapp"></i></a>';
			echo '<a class="mob_wa" target="_blank" href="https://api.whatsapp.com/send?text='. esc_html( $wa_mess ).'"><i class="fa fa-whatsapp"></i></a>';
		}
	}
endif;

/* Replace Text
------------------------------- */

function mading_customize_partial_rehours() {
	mading_re_hours();
}
if ( ! function_exists( 'mading_re_hours' ) ) :
	function mading_re_hours() {
		if ( get_theme_mod('re_hours') != "" ) { 
		    echo esc_html( get_theme_mod('re_hours') );
		} else {
			esc_html_e( '&nbsp;', 'mading' );
		}
	}
endif;
function mading_customize_partial_retelp() {
	mading_re_telp();
}
if ( ! function_exists( 'mading_re_telp' ) ) :
	function mading_re_telp() {
		if ( get_theme_mod('re_telp') != "" ) { 
		    echo esc_html( get_theme_mod('re_telp') );
		} else {
			esc_html_e( '&nbsp;', 'mading' );
		}
	}
endif;
function mading_customize_partial_reimel() {
	mading_re_imel();
}
if ( ! function_exists( 'mading_re_imel' ) ) :
	function mading_re_imel() {
		if ( get_theme_mod('re_imel') != "" ) { 
		    echo esc_html( get_theme_mod('re_imel') );
		} else {
			esc_html_e( '&nbsp;', 'mading' );
		}
	}
endif;
function mading_customize_partial_reinfo() {
	mading_re_info();
}
if ( ! function_exists( 'mading_re_info' ) ) :
	function mading_re_info() {
		if ( get_theme_mod('re_info') != "" ) { 
		    echo esc_html( get_theme_mod('re_info') );
		} else {
			esc_html_e( 'Info Sekolah', 'mading' );
		}
	}
endif;
function mading_customize_partial_renews() {
	mading_re_news();
}
if ( ! function_exists( 'mading_re_news' ) ) :
	function mading_re_news() {
		if ( get_theme_mod('re_news') != "" ) { 
		    echo esc_html( get_theme_mod('re_news') );
		} else {
			esc_html_e( 'Berita Terbaru', 'mading' );
		}
	}
endif;
function mading_customize_partial_editorial() {
	mading_re_editorial();
}
if ( ! function_exists( 'mading_re_editorial' ) ) :
	function mading_re_editorial() {
		if ( get_theme_mod('re_editorial') != "" ) { 
		    echo esc_html( get_theme_mod('re_editorial') );
		} else {
			esc_html_e( 'Editorial', 'mading' );
		}
	}
endif;
function mading_customize_partial_rekepala() {
	mading_re_kepsek();
}
if ( ! function_exists( 'mading_re_kepsek' ) ) :
	function mading_re_kepsek() {
		if ( get_theme_mod('re_kepsek') != "" ) { 
		    echo esc_html( get_theme_mod('re_kepsek') );
		} else {
			esc_html_e( 'Kepala Sekolah', 'mading' );
		}
	}
endif;
function mading_customize_partial_announ() {
	mading_re_peng();
}
if ( ! function_exists( 'mading_re_peng' ) ) :
	function mading_re_peng() {
		if ( get_theme_mod('re_pengumuman') != "" ) { 
		    echo esc_html( get_theme_mod('re_pengumuman') );
		} else {
			esc_html_e( 'Pengumuman', 'mading' );
		}
	}
endif;
function mading_customize_partial_reblog() {
	mading_re_blog();
}
if ( ! function_exists( 'mading_re_blog' ) ) :
	function mading_re_blog() {
		if ( get_theme_mod('re_blog') != "" ) { 
		    echo esc_html( get_theme_mod('re_blog') );
		} else {
			esc_html_e( 'Blog Guru', 'mading' );
		}
	}
endif;
function mading_customize_partial_refasilitas() {
	mading_re_fasilitas();
}
if ( ! function_exists( 'mading_re_fasilitas' ) ) :
	function mading_re_fasilitas() {
		if ( get_theme_mod('re_fasilitas') != "" ) { 
		    echo esc_html( get_theme_mod('re_fasilitas') );
		} else {
			esc_html_e( 'Fasilitas', 'mading' );
		}
	}
endif;	
function mading_customize_partial_rekegiatan() {
	mading_re_kegiatan();
}
if ( ! function_exists( 'mading_re_kegiatan' ) ) :
	function mading_re_kegiatan() {
		if ( get_theme_mod('re_kegiatan') != "" ) { 
		    echo esc_html( get_theme_mod('re_kegiatan') );
		} else {
			esc_html_e( 'Kegiatan', 'mading' );
		}
	}
endif;
function mading_customize_partial_remore() {
	mading_re_more();
}
if ( ! function_exists( 'mading_re_more' ) ) :
	function mading_re_more() {
		if ( get_theme_mod('re_more') != "" ) { 
		    echo esc_html( get_theme_mod('re_more') );
		} else {
			esc_html_e( 'Read More', 'mading' );
		}
	}
endif;
function mading_customize_partial_reagenda() {
	mading_re_agenda();
}
if ( ! function_exists( 'mading_re_agenda' ) ) :
	function mading_re_agenda() {
		if ( get_theme_mod('re_agenda') != "" ) { 
		    echo esc_html( get_theme_mod('re_agenda') );
		} else {
			esc_html_e( 'Agenda Terbaru', 'mading' );
		}
	}
endif;
function mading_customize_partial_renoagenda() {
	mading_re_no_agenda();
}
if ( ! function_exists( 'mading_re_no_agenda' ) ) :
	function mading_re_no_agenda() {
		if ( get_theme_mod('re_noagenda') != "" ) { 
		    echo esc_html( get_theme_mod('re_noagenda') );
		} else {
			esc_html_e( 'Tidak ada Agenda baru dalam waktu dekat ini', 'mading' );
		}
	}
endif;
function mading_customize_partial_requotes() {
	mading_re_quotes();
}
if ( ! function_exists( 'mading_re_quotes' ) ) :
	function mading_re_quotes() {
		if ( get_theme_mod('re_quotes') != "" ) { 
		    echo esc_html( get_theme_mod('re_quotes') );
		} else {
			esc_html_e( 'Quotes', 'mading' );
		}
	}
endif;
function mading_customize_partial_regurus() {
	mading_re_gurus();
}
if ( ! function_exists( 'mading_re_gurus' ) ) :
	function mading_re_gurus() {
		if ( get_theme_mod('re_gurus') != "" ) { 
		    echo esc_html( get_theme_mod('re_gurus') );
		} else {
			esc_html_e( 'Daftar Guru', 'mading' );
		}
	}
endif;
function mading_customize_partial_re_video() {
	mading_re_video();
}
if ( ! function_exists( 'mading_re_video' ) ) :
	function mading_re_video() {
		if ( get_theme_mod('re_video') != "" ) { 
		    echo esc_html( get_theme_mod('re_video') );
		} else {
			esc_html_e( 'Video', 'mading' );
		}
	}
endif;
function mading_customize_partial_headnot() {
	mading_head_not_found();
}
if ( ! function_exists( 'mading_head_not_found' ) ) :
	function mading_head_not_found() {
		if ( get_theme_mod('re_head') != "" ) { 
		    echo esc_html( get_theme_mod('re_head') );
		} else {
			esc_html_e( '404, Halaman tidak ditemukan', 'mading' );
		}
	}
endif;
function mading_customize_partial_textnot() {
	mading_text_not_found();
}
if ( ! function_exists( 'mading_text_not_found' ) ) :
	function mading_text_not_found() {
		if ( get_theme_mod('re_text') != "" ) { 
		    echo esc_html( get_theme_mod('re_text') );
		} else {
			esc_html_e( 'Halaman ini tidak tersedia atau mungkin sudah kadaluarsa', 'mading' );
		}
	}
endif;
function mading_customize_partial_footcopy() {
	mading_text_footer();
}
if ( ! function_exists( 'mading_text_footer' ) ) :
	function mading_text_footer() {
		if ( get_theme_mod('copy_foot') != "" ) {
			echo get_theme_mod('copy_foot'); 
		} else {
	    	get_template_part('footer/copyright');
		}
	}
endif;

function mading_customize_partial_running() {
	running_text_mading();
}
if ( ! function_exists( 'running_text_mading' ) ) :
	function running_text_mading() {
	    if ( get_theme_mod('running_text') != "" ) {
	        echo '<li>'. do_shortcode( get_theme_mod( 'running_text' ) ) .'</li>'; 
	    } else {
		    echo '<li>';
			esc_html_e( 'Tema Mading dapat menampilkan informasi dalam text berjalan', 'mading' );
			echo '</li>'; 
	    }
	}
endif;	
function head_opacity_value() {
	echo '<style type="text/css">'; 
	?>
	
	.home .mad_nav:after {
		opacity: 0.<?php if ( get_theme_mod('opacity_head') != "" ) {
	    	echo esc_html( get_theme_mod( 'opacity_head') ); 
		} else {
			echo 10;
		} ?>
	}
	.home .mading {
		<?php if ( get_theme_mod('opacity_head') > 95 ) { ?>
			padding: 130px 0 0;
		<?php } else { ?>
	    	padding: 40px 0 0;
		<?php } ?>
	}
	.home.fade .mad_nav:after {
		opacity: 1;
	}
	.overlay {
		opacity: 0.<?php if ( get_theme_mod('opacity_agenda') != "" ) {
	    	echo esc_html( get_theme_mod( 'opacity_agenda') ); 
		} else {
			echo 75;
		} ?>
	}
	.parallax {
        background-image: url(<?php if ( get_theme_mod('agenda_overlay') != "" ) {
	    	echo esc_html( get_theme_mod( 'agenda_overlay') ); 
		} else {
			echo esc_html( get_theme_file_uri('images/agenda.jpg')  );
		} ?>);
	}
	<?php
	echo '</style>';
}
add_action( 'wp_head', 'head_opacity_value' );


// Single Related Post Type
if ( ! function_exists( 'post_related_by_category' ) ) :
	function post_related_by_category() {
		get_template_part('single/related-post');
	}
endif;
if ( ! function_exists( 'post_another_agendas' ) ) :
	function post_another_agendas() {
		get_template_part('single/another-agendas');
	}
endif;
if ( ! function_exists( 'post_another_blogs' ) ) :
	function post_another_blogs() {
		get_template_part('single/another-blogs');
	}
endif;
if ( ! function_exists( 'post_another_editorials' ) ) :
	function post_another_editorials() {
		get_template_part('single/another-editorials');
	}
endif;
if ( ! function_exists( 'post_another_ekskul' ) ) :
	function post_another_ekskul() {
		get_template_part('single/another-ekskul');
	}
endif;
if ( ! function_exists( 'post_another_fasilitas' ) ) :
	function post_another_fasilitas() {
		get_template_part('single/another-fasilitas');
	}
endif;
if ( ! function_exists( 'post_another_galeri' ) ) :
	function post_another_galeri() {
		get_template_part('single/another-galeri');
	}
endif;
if ( ! function_exists( 'post_another_pengumuman' ) ) :
	function post_another_pengumuman() {
		get_template_part('single/another-pengumuman');
	}
endif;
if ( ! function_exists( 'post_another_prestasi' ) ) :
	function post_another_prestasi() {
		get_template_part('single/another-prestasi');
	}
endif;
if ( ! function_exists( 'post_another_slider' ) ) :
	function post_another_slider() {
		get_template_part('single/another-slider');
	}
endif;
if ( ! function_exists( 'post_another_ukm' ) ) :
	function post_another_ukm() {
		get_template_part('single/another-ukm');
	}
endif;
if ( ! function_exists( 'post_another_video' ) ) :
	function post_another_video() {
		get_template_part('single/another-video');
	}
endif;

// Mading Template Tags
if ( ! function_exists( 'top_news_editorial' ) ) :
	function top_news_editorial() {
		get_template_part('homepage/news-editorial');
	}
endif;
if ( ! function_exists( 'four_block_mad_content' ) ) :
	function four_block_mad_content() {
		get_template_part('homepage/four-block-post');
	}
endif;
if ( ! function_exists( 'call_pengumuman_post' ) ) :
	function call_pengumuman_post() {
		get_template_part('homepage/pengumuman');
	}
endif;
if ( ! function_exists( 'call_blog_post' ) ) :
	function call_blog_post() {
		get_template_part('homepage/blogguru');
	}
endif;
if ( ! function_exists( 'call_fasilitas_post' ) ) :
	function call_fasilitas_post() {
		get_template_part('homepage/fasilitas');
	}
endif;
if ( ! function_exists( 'call_ekskul_post' ) ) :
	function call_ekskul_post() {
		get_template_part('homepage/ekskul');
	}
endif;
if ( ! function_exists( 'agenda_on_parallax' ) ) :
	function agenda_on_parallax() {
		get_template_part('homepage/agenda');
	}
endif;
if ( ! function_exists( 'mading_thumb_gallery' ) ) :
	function mading_thumb_gallery() {
		get_template_part('homepage/galeri');
	}
endif;
if ( ! function_exists( 'mading_slide_quotes' ) ) :
	function mading_slide_quotes() {
		get_template_part('homepage/quotes');
	}
endif;
if ( ! function_exists( 'mading_slide_guru' ) ) :
	function mading_slide_guru() {
		get_template_part('homepage/slideguru');
	}
endif;
if ( ! function_exists( 'mading_home_video' ) ) :
	function mading_home_video() {
		get_template_part('homepage/videos');
	}
endif;

?>