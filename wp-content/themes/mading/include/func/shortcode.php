<?php 
/**
 * Tema WP mading, tema CMS Wordmading untuk website Dealer
 * Author : Ciuss Creative
 * Facebook : http://facebook.com/ciussgw
 * Whatsapp : 0815-3274-4804
 */
 
// tambah shortcode untuk tex di Customizer
add_filter( 'widget_text', 'do_shortcode' );
// tambahkan do_shortcode pada customizer , example do_shortcode(get_theme_mod());

function mading_br_shortcode() { 
    $message = '<span class="spasi"></span>'; 
	return $message;
} 
add_shortcode('spasi', 'mading_br_shortcode'); 