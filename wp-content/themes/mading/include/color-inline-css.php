<?php

function mading_theme_color1_css() {
	$color_scheme          = mading_get_color_scheme();
	$default_color         = $color_scheme[1];
	$mading_color1 = get_theme_mod( 'mading_color1', $default_color );

	if ( $mading_color1 === $default_color ) {
		return;
	}

	$css = '
	.mading {
		background: %1$s;
	}
	.comment__avatar img {
		border: 7px solid %1$s;
	}
	.post-category a,
	.madtags a,
	.agenda_dt,
	.a_time span,
	.waktu span,
	.comment-form #submit,
	.down_down,
	.kelas_head,
	.mat_count,
	.log_close a,
	.submit_button,
	.per_materi,
	.det_mapel,
    .det_kelas,
	.wp-block-search.wp-block-search__button-inside .wp-block-search__inside-wrapper .wp-block-search__button,
	.wp-block-search.wp-block-search__button-outside .wp-block-search__inside-wrapper .wp-block-search__button {
		color: %1$s;
	}
	.publish_date {
		color: %1$s;
		border: 8px solid %1$s;
	}
	.share .fa {
		border: 8px solid %1$s;
	}
	.wp-block-tag-cloud a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color1 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color1_css', 11 );

function mading_theme_color2_css() {
	$color_scheme  = mading_get_color_scheme();
	$default_color = $color_scheme[2];
	$mading_color2  = get_theme_mod( 'mading_color2', $default_color );

	if ( $mading_color2 === $default_color ) {
		return;
	}

	$css = '
	body,
	#comment,
	.inncom input {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color2 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color2_css', 11 );

function mading_theme_color3_css() {
	$color_scheme    = mading_get_color_scheme();
	$default_color   = $color_scheme[3];
	$mading_color3 = get_theme_mod( 'mading_color3', $default_color );

	if ( $mading_color3 === $default_color ) {
		return;
	}

	$css = '
	a {
		color: %1$s;
	}
	.img_link {
		background: %1$s;
	}
	.post-category a,
	.madtags a,
	.publish_date,
	.agenda_dt,
	.a_time span,
	.waktu span,
	.comment-form #submit,
	.down_down,
	.kelas_head,
	.mat_count,
	.log_close a,
	.submit_button,
	.per_materi,
	.det_mapel,
    .det_kelas,
	.wp-block-search.wp-block-search__button-inside .wp-block-search__inside-wrapper .wp-block-search__button,
	.wp-block-search.wp-block-search__button-outside .wp-block-search__inside-wrapper .wp-block-search__button {
		background: %1$s;
	}
	.wp-block-search.wp-block-search__button-inside .wp-block-search__inside-wrapper,
	.wp-block-search.wp-block-search__no-button .wp-block-search__inside-wrapper,
	.wp-block-search.wp-block-search__button-outside .wp-block-search__inside-wrapper .wp-block-search__input {
		border: 1px solid %1$s;
	}
	.a_time span:before {
        border-right: 8px solid %1$s;
	}
	.a_time span:after {
        border-left: 8px solid %1$s;
	}
	.wp-block-tag-cloud a {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color3) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color3_css', 11 );

function mading_theme_color4_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[4];
	$mading_color4 = get_theme_mod( 'mading_color4', $default_color );

	if ( $mading_color4 === $default_color ) {
		return;
	}

	$css = '
	.mad_top {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color4 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color4_css', 11 );

function mading_theme_color5_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[5];
	$mading_color5 = get_theme_mod( 'mading_color5', $default_color );

	if ( $mading_color5 === $default_color ) {
		return;
	}

	$css = '
	.mad_top,
	.mad_top a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color5 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color5_css', 11 );

function mading_theme_color6_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[6];
	$mading_color6 = get_theme_mod( 'mading_color6', $default_color );

	if ( $mading_color6 === $default_color ) {
		return;
	}

	$css = '
	.head_time,
    .head_phone,
    .head_mail {
	    background: %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color6 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color6_css', 11 );

function mading_theme_color7_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[7];
	$mading_color7 = get_theme_mod( 'mading_color7', $default_color );

	if ( $mading_color7 === $default_color ) {
		return;
	}

	$css = '
	.head_time,
    .head_phone,
    .head_mail {
	    color: %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color7 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color7_css', 11 );

function mading_theme_color8_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[8];
	$mading_color8 = get_theme_mod( 'mading_color8', $default_color );

	if ( $mading_color8 === $default_color ) {
		return;
	}

	$css = '
	.mad_nav:after,
	#madinglider {
		background: %1$s;
	}
	.madsearch .fa,
    .madmenu .fa {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color8 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color8_css', 11 );

function mading_theme_color9_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[9];
	$mading_color9 = get_theme_mod( 'mading_color9', $default_color );

	if ( $mading_color9 === $default_color ) {
		return;
	}

	$css = '
	.nav .dd.desktop li a,
	.nav .dd.desktop li.menu-item-has-children:after {
		color: %1$s;
	}
	.madsearch .fa,
    .madmenu .fa {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color9 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color9_css', 11 );

function mading_theme_color10_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[10];
	$mading_color10 = get_theme_mod( 'mading_color10', $default_color );

	if ( $mading_color10 === $default_color ) {
		return;
	}

	$css = '
	.nav .dd.desktop li ul,
	.nav .dd.accord {
		background: %1$s;
	}
	.nav .dd.desktop li.menu-item-has-children:before {
		border-bottom: 6px solid %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color10 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color10_css', 11 );


function mading_theme_color11_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[11];
	$mading_color11 = get_theme_mod( 'mading_color11', $default_color );

	if ( $mading_color11 === $default_color ) {
		return;
	}

	$css = '
	.nav .dd.desktop li ul a,
	.nav .dd.desktop li ul li.menu-item-has-children:after,
	.nav .dd.accord li a,
	.nav .dd.accord li.has-sub:after {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color11 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color11_css', 11 );

function mading_theme_color12_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[12];
	$mading_color12 = get_theme_mod( 'mading_color12', $default_color );

	if ( $mading_color12 === $default_color ) {
		return;
	}

	$css = '
	.nav .dd.desktop li ul a:hover {
        background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color12 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color12_css', 11 );

function mading_theme_color13_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[13];
	$mading_color13 = get_theme_mod( 'mading_color13', $default_color );

	if ( $mading_color13 === $default_color ) {
		return;
	}

	$css = '
	.nav .dd.desktop li ul a:hover,
	.nav .dd.desktop li ul li.menu-item-has-children:hover:after {
		color: %1$s;
	}	
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color13 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color13_css', 11 );

function mading_theme_color14_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[14];
	$mading_color14 = get_theme_mod( 'mading_color14', $default_color );

	if ( $mading_color14 === $default_color ) {
		return;
	}

	$css = '
	.just_search {
		background: %1$s;
	}
	#searchform:before {
		border-bottom: 10px solid %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color14 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color14_css', 11 );

function mading_theme_color15_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[15];
	$mading_color15 = get_theme_mod( 'mading_color15', $default_color );

	if ( $mading_color15 === $default_color ) {
		return;
	}

	$css = '
	.ps_select,
	.ps_input {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color15 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color15_css', 11 );

function mading_theme_color16_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[16];
	$mading_color16 = get_theme_mod( 'mading_color16', $default_color );

	if ( $mading_color16 === $default_color ) {
		return;
	}

	$css = '
	.ps_select select,
	.ps_input input {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color16 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color16_css', 11 );

function mading_theme_color17_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[17];
	$mading_color17 = get_theme_mod( 'mading_color17', $default_color );

	if ( $mading_color17 === $default_color ) {
		return;
	}

	$css = '
	.ps_button button {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color17 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color17_css', 11 );

function mading_theme_color18_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[18];
	$mading_color18 = get_theme_mod( 'mading_color18', $default_color );

	if ( $mading_color18 === $default_color ) {
		return;
	}

	$css = '
	.ps_button button {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color18 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color18_css', 11 );

function mading_theme_color19_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[19];
	$mading_color19 = get_theme_mod( 'mading_color19', $default_color );

	if ( $mading_color19 === $default_color ) {
		return;
	}

	$css = '
	.mad_sch {
			background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color19 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color19_css', 11 );

function mading_theme_color20_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[20];
	$mading_color20 = get_theme_mod( 'mading_color20', $default_color );

	if ( $mading_color20 === $default_color ) {
		return;
	}

	$css = '
    .mad_sch {
		color : %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color20 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color20_css', 11 );

function mading_theme_color21_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[21];
	$mading_color21 = get_theme_mod( 'mading_color21', $default_color );

	if ( $mading_color21 === $default_color ) {
		return;
	}

	$css = '
	.mad_sos .fa-facebook {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color21 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color21_css', 11 );

function mading_theme_color22_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[22];
	$mading_color22 = get_theme_mod( 'mading_color22', $default_color );

	if ( $mading_color22 === $default_color ) {
		return;
	}

	$css = '
	.mad_sos .fa-facebook {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color22 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color22_css', 11 );

function mading_theme_color23_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[23];
	$mading_color23 = get_theme_mod( 'mading_color23', $default_color );

	if ( $mading_color23 === $default_color ) {
		return;
	}

	$css = '
	.mad_sos .fa-twitter {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color23 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color23_css', 11 );

function mading_theme_color24_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[24];
	$mading_color24 = get_theme_mod( 'mading_color24', $default_color );

	if ( $mading_color24 === $default_color ) {
		return;
	}

	$css = '
	.mad_sos .fa-twitter {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color24 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color24_css', 11 );

function mading_theme_color25_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[25];
	$mading_color25 = get_theme_mod( 'mading_color25', $default_color );

	if ( $mading_color25 === $default_color ) {
		return;
	}

	$css = '
	.mad_sos .fa-instagram {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color25 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color25_css', 11 );

function mading_theme_color26_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[26];
	$mading_color26 = get_theme_mod( 'mading_color26', $default_color );

	if ( $mading_color26 === $default_color ) {
		return;
	}

	$css = '
	.mad_sos .fa-instagram {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color26 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color26_css', 11 );

function mading_theme_color27_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[27];
	$mading_color27 = get_theme_mod( 'mading_color27', $default_color );

	if ( $mading_color27 === $default_color ) {
		return;
	}

	$css = '
	.mad_sos .fa-youtube {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color27 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color27_css', 11 );

function mading_theme_color28_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[28];
	$mading_color28 = get_theme_mod( 'mading_color28', $default_color );

	if ( $mading_color28 === $default_color ) {
		return;
	}

	$css = '
	.mad_sos .fa-youtube {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color28 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color28_css', 11 );

function mading_theme_color29_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[29];
	$mading_color29 = get_theme_mod( 'mading_color29', $default_color );

	if ( $mading_color29 === $default_color ) {
		return;
	}

	$css = '
	.mad_sos .fa-envelope-o {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color29 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color29_css', 11 );

function mading_theme_color30_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[30];
	$mading_color30 = get_theme_mod( 'mading_color30', $default_color );

	if ( $mading_color30 === $default_color ) {
		return;
	}

	$css = '
	.mad_sos .fa-envelope-o {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color30 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color30_css', 11 );

function mading_theme_color31_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[31];
	$mading_color31 = get_theme_mod( 'mading_color31', $default_color );

	if ( $mading_color31 === $default_color ) {
		return;
	}

	$css = '
	.mad_sos .fa-whatsapp {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color31 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color31_css', 11 );

function mading_theme_color32_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[32];
	$mading_color32 = get_theme_mod( 'mading_color32', $default_color );

	if ( $mading_color32 === $default_color ) {
		return;
	}

	$css = '
	.mad_sos .fa-whatsapp {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color32 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color32_css', 11 );

function mading_theme_color33_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[33];
	$mading_color33 = get_theme_mod( 'mading_color33', $default_color );

	if ( $mading_color33 === $default_color ) {
		return;
	}

	$css = '
	.mad_ticker {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color33 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color33_css', 11 );

function mading_theme_color34_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[34];
	$mading_color34 = get_theme_mod( 'mading_color34', $default_color );

	if ( $mading_color34 === $default_color ) {
		return;
	}

	$css = '
	.mad_ticker {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color34 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color34_css', 11 );

function mading_theme_color35_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[35];
	$mading_color35 = get_theme_mod( 'mading_color35', $default_color );

	if ( $mading_color35 === $default_color ) {
		return;
	}

	$css = '
	.mad_ticker a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color35 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color35_css', 11 );

function mading_theme_color36_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[36];
	$mading_color36 = get_theme_mod( 'mading_color36', $default_color );

	if ( $mading_color36 === $default_color ) {
		return;
	}

	$css = '
	.sekilas,
	.mad_today {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color36 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color36_css', 11 );

function mading_theme_color37_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[37];
	$mading_color37 = get_theme_mod( 'mading_color37', $default_color );

	if ( $mading_color37 === $default_color ) {
		return;
	}

	$css = '
	.sekilas,
	.mad_today {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color37 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color37_css', 11 );

function mading_theme_color38_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[38];
	$mading_color38 = get_theme_mod( 'mading_color38', $default_color );

	if ( $mading_color38 === $default_color ) {
		return;
	}

	$css = '
	.news_editorial {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color38 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color38_css', 11 );

function mading_theme_color39_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[39];
	$mading_color39 = get_theme_mod( 'mading_color39', $default_color );

	if ( $mading_color39 === $default_color ) {
		return;
	}

	$css = '
	.title_news {
	    background: %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color39 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color39_css', 11 );

function mading_theme_color40_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[40];
	$mading_color40 = get_theme_mod( 'mading_color40', $default_color );

	if ( $mading_color40 === $default_color ) {
		return;
	}

	$css = '
	.title_news {
	    color: %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color40 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color40_css', 11 );

function mading_theme_color41_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[41];
	$mading_color41 = get_theme_mod( 'mading_color41', $default_color );

	if ( $mading_color41 === $default_color ) {
		return;
	}

	$css = '
    .news_meta,
	.get_names {
        background: linear-gradient(rgba(0, 0, 0, 0), %1$s);
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color41 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color41_css', 11 );

function mading_theme_color42_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[42];
	$mading_color42 = get_theme_mod( 'mading_color42', $default_color );

	if ( $mading_color42 === $default_color ) {
		return;
	}

	$css = '
	.news_meta {
        color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color42 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color42_css', 11 );

function mading_theme_color43_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[43];
	$mading_color43 = get_theme_mod( 'mading_color43', $default_color );

	if ( $mading_color43 === $default_color ) {
		return;
	}

	$css = '
	.news_meta a,
	.get_names {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color43 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color43_css', 11 );

function mading_theme_color44_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[44];
	$mading_color44 = get_theme_mod( 'mading_color44', $default_color );

	if ( $mading_color44 === $default_color ) {
		return;
	}

	$css = '
	.edit_before {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color44 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color44_css', 11 );

function mading_theme_color45_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[45];
	$mading_color45 = get_theme_mod( 'mading_color45', $default_color );

	if ( $mading_color45 === $default_color ) {
		return;
	}

	$css = '
    .edit_box a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color45 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color45_css', 11 );

function mading_theme_color46_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[46];
	$mading_color46 = get_theme_mod( 'mading_color46', $default_color );

	if ( $mading_color46 === $default_color ) {
		return;
	}

	$css = '
    .edit_box:after {
		border-right: 10px solid %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color46 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color46_css', 11 );

function mading_theme_color47_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[47];
	$mading_color47 = get_theme_mod( 'mading_color47', $default_color );

	if ( $mading_color47 === $default_color ) {
		return;
	}

	$css = '
    .four_block_post {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color47 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color47_css', 11 );

function mading_theme_color48_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[48];
	$mading_color48 = get_theme_mod( 'mading_color48', $default_color );

	if ( $mading_color48 === $default_color ) {
		return;
	}

	$css = '
    .title_four.re_peng {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color48 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color48_css', 11 );

function mading_theme_color49_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[49];
	$mading_color49 = get_theme_mod( 'mading_color49', $default_color );

	if ( $mading_color49 === $default_color ) {
		return;
	}

	$css = '
    .title_four.re_peng:before {
		border-top: 3px solid %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color49 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color49_css', 11 );

function mading_theme_color50_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[50];
	$mading_color50 = get_theme_mod( 'mading_color50', $default_color );

	if ( $mading_color50 === $default_color ) {
		return;
	}

	$css = '
    .pengbox .first_layer {
		background: linear-gradient(rgba(0, 0, 0, 0), %1$s);
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color50 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color50_css', 11 );

function mading_theme_color51_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[51];
	$mading_color51 = get_theme_mod( 'mading_color51', $default_color );

	if ( $mading_color51 === $default_color ) {
		return;
	}

	$css = '
	.pengbox .first_layer {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color51 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color51_css', 11 );

function mading_theme_color52_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[52];
	$mading_color52 = get_theme_mod( 'mading_color52', $default_color );

	if ( $mading_color52 === $default_color ) {
		return;
	}

	$css = '
	.pengbox .first_layer a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color52 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color52_css', 11 );

function mading_theme_color53_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[53];
	$mading_color53 = get_theme_mod( 'mading_color53', $default_color );

	if ( $mading_color53 === $default_color ) {
		return;
	}

	$css = '
	.pengbox {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color53 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color53_css', 11 );

function mading_theme_color54_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[54];
	$mading_color54 = get_theme_mod( 'mading_color54', $default_color );

	if ( $mading_color54 === $default_color ) {
		return;
	}

	$css = '
	.pengbox {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color54 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color54_css', 11 );

function mading_theme_color55_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[55];
	$mading_color55 = get_theme_mod( 'mading_color55', $default_color );

	if ( $mading_color55 === $default_color ) {
		return;
	}

	$css = '
	.pengbox a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color55 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color55_css', 11 );

function mading_theme_color56_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[56];
	$mading_color56 = get_theme_mod( 'mading_color56', $default_color );

	if ( $mading_color56 === $default_color ) {
		return;
	}

	$css = '
	.pengbox .four_bottom a {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color56 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color56_css', 11 );

function mading_theme_color57_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[57];
	$mading_color57 = get_theme_mod( 'mading_color57', $default_color );

	if ( $mading_color57 === $default_color ) {
		return;
	}

	$css = '
    .pengbox .four_bottom a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color57 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color57_css', 11 );

function mading_theme_color58_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[58];
	$mading_color58 = get_theme_mod( 'mading_color58', $default_color );

	if ( $mading_color58 === $default_color ) {
		return;
	}

	$css = '
	.title_four.re_blog {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color58 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color58_css', 11 );

function mading_theme_color59_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[59];
	$mading_color59 = get_theme_mod( 'mading_color59', $default_color );

	if ( $mading_color59 === $default_color ) {
		return;
	}

	$css = '
	.title_four.re_blog:before {
		border-top: 3px solid %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color59 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color59_css', 11 );

function mading_theme_color60_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[60];
	$mading_color60 = get_theme_mod( 'mading_color60', $default_color );

	if ( $mading_color60 === $default_color ) {
		return;
	}

	$css = '
	.blogguru .first_layer {
		background: linear-gradient(rgba(0, 0, 0, 0), %1$s);
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color60 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color60_css', 11 );

function mading_theme_color61_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[61];
	$mading_color61 = get_theme_mod( 'mading_color61', $default_color );

	if ( $mading_color61 === $default_color ) {
		return;
	}

	$css = '
	.blogguru .first_layer {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color61 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color61_css', 11 );

function mading_theme_color62_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[62];
	$mading_color62 = get_theme_mod( 'mading_color62', $default_color );

	if ( $mading_color62 === $default_color ) {
		return;
	}

	$css = '
	.blogguru .first_layer a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color62 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color62_css', 11 );

function mading_theme_color63_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[63];
	$mading_color63 = get_theme_mod( 'mading_color63', $default_color );

	if ( $mading_color63 === $default_color ) {
		return;
	}

	$css = '
	.blogguru {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color63 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color63_css', 11 );

function mading_theme_color64_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[64];
	$mading_color64 = get_theme_mod( 'mading_color64', $default_color );

	if ( $mading_color64 === $default_color ) {
		return;
	}

	$css = '
	.blogguru {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color64 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color64_css', 11 );

function mading_theme_color65_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[65];
	$mading_color65 = get_theme_mod( 'mading_color65', $default_color );

	if ( $mading_color65 === $default_color ) {
		return;
	}

	$css = '
	.blogguru a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color65 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color65_css', 11 );

function mading_theme_color66_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[66];
	$mading_color66 = get_theme_mod( 'mading_color66', $default_color );

	if ( $mading_color66 === $default_color ) {
		return;
	}

	$css = '
	.blogguru .four_bottom a {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color66 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color66_css', 11 );

function mading_theme_color67_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[67];
	$mading_color67 = get_theme_mod( 'mading_color67', $default_color );

	if ( $mading_color67 === $default_color ) {
		return;
	}

	$css = '
	.blogguru .four_bottom a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color67 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color67_css', 11 );

function mading_theme_color68_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[68];
	$mading_color68 = get_theme_mod( 'mading_color68', $default_color );

	if ( $mading_color68 === $default_color ) {
		return;
	}

	$css = '
	.title_four.re_fasilitas {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color68 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color68_css', 11 );

function mading_theme_color69_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[69];
	$mading_color69 = get_theme_mod( 'mading_color69', $default_color );

	if ( $mading_color69 === $default_color ) {
		return;
	}

	$css = '
	.title_four.re_fasilitas:before {
		border-top: 3px solid %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color69 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color69_css', 11 );

function mading_theme_color70_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[70];
	$mading_color70 = get_theme_mod( 'mading_color70', $default_color );

	if ( $mading_color70 === $default_color ) {
		return;
	}

	$css = '
    .sarana .first_layer {
		background: linear-gradient(rgba(0, 0, 0, 0), %1$s);
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color70 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color70_css', 11 );

function mading_theme_color71_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[71];
	$mading_color71 = get_theme_mod( 'mading_color71', $default_color );

	if ( $mading_color71 === $default_color ) {
		return;
	}

	$css = '
	.sarana .first_layer {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color71 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color71_css', 11 );

function mading_theme_color72_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[72];
	$mading_color72 = get_theme_mod( 'mading_color72', $default_color );

	if ( $mading_color72 === $default_color ) {
		return;
	}

	$css = '
	.sarana .first_layer a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color72 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color72_css', 11 );

function mading_theme_color73_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[73];
	$mading_color73 = get_theme_mod( 'mading_color73', $default_color );

	if ( $mading_color73 === $default_color ) {
		return;
	}

	$css = '
	.sarana {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color73 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color73_css', 11 );

function mading_theme_color74_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[74];
	$mading_color74 = get_theme_mod( 'mading_color74', $default_color );

	if ( $mading_color74 === $default_color ) {
		return;
	}

	$css = '
	.sarana {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color74 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color74_css', 11 );

function mading_theme_color75_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[75];
	$mading_color75 = get_theme_mod( 'mading_color75', $default_color );

	if ( $mading_color75 === $default_color ) {
		return;
	}

	$css = '
	.sarana a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color75 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color75_css', 11 );

function mading_theme_color76_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[76];
	$mading_color76 = get_theme_mod( 'mading_color76', $default_color );

	if ( $mading_color76 === $default_color ) {
		return;
	}

	$css = '
	.sarana .four_bottom a {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color76 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color76_css', 11 );

function mading_theme_color77_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[77];
	$mading_color77 = get_theme_mod( 'mading_color77', $default_color );

	if ( $mading_color77 === $default_color ) {
		return;
	}

	$css = '
	.sarana .four_bottom a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color77 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color77_css', 11 );

function mading_theme_color78_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[78];
	$mading_color78 = get_theme_mod( 'mading_color78', $default_color );

	if ( $mading_color78 === $default_color ) {
		return;
	}

	$css = '
	.title_four.re_kegiatan {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color78 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color78_css', 11 );

function mading_theme_color79_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[79];
	$mading_color79 = get_theme_mod( 'mading_color79', $default_color );

	if ( $mading_color79 === $default_color ) {
		return;
	}

	$css = '
	.title_four.re_kegiatan:before {
		border-top: 3px solid %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color79 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color79_css', 11 );

function mading_theme_color80_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[80];
	$mading_color80 = get_theme_mod( 'mading_color80', $default_color );

	if ( $mading_color80 === $default_color ) {
		return;
	}

	$css = '
	.kegiatan .first_layer {
		background: linear-gradient(rgba(0, 0, 0, 0), %1$s);
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color80 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color80_css', 11 );

function mading_theme_color81_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[81];
	$mading_color81 = get_theme_mod( 'mading_color81', $default_color );

	if ( $mading_color81 === $default_color ) {
		return;
	}

	$css = '
	.kegiatan .first_layer {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color81 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color81_css', 11 );

function mading_theme_color82_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[82];
	$mading_color82 = get_theme_mod( 'mading_color82', $default_color );

	if ( $mading_color82 === $default_color ) {
		return;
	}

	$css = '
	.kegiatan .first_layer a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color82 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color82_css', 11 );

function mading_theme_color83_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[83];
	$mading_color83 = get_theme_mod( 'mading_color83', $default_color );

	if ( $mading_color83 === $default_color ) {
		return;
	}

	$css = '
	.kegiatan {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color83 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color83_css', 11 );

function mading_theme_color84_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[84];
	$mading_color84 = get_theme_mod( 'mading_color84', $default_color );

	if ( $mading_color84 === $default_color ) {
		return;
	}

	$css = '
	.kegiatan {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color84 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color84_css', 11 );

function mading_theme_color85_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[85];
	$mading_color85 = get_theme_mod( 'mading_color85', $default_color );

	if ( $mading_color85 === $default_color ) {
		return;
	}

	$css = '
	.kegiatan a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color85 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color85_css', 11 );

function mading_theme_color86_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[86];
	$mading_color86 = get_theme_mod( 'mading_color86', $default_color );

	if ( $mading_color86 === $default_color ) {
		return;
	}

	$css = '
	.kegiatan .four_bottom a {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color86 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color86_css', 11 );

function mading_theme_color87_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[87];
	$mading_color87 = get_theme_mod( 'mading_color87', $default_color );

	if ( $mading_color87 === $default_color ) {
		return;
	}

	$css = '
	.kegiatan .four_bottom a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color87 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color87_css', 11 );

function mading_theme_color88_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[88];
	$mading_color88 = get_theme_mod( 'mading_color88', $default_color );

	if ( $mading_color88 === $default_color ) {
		return;
	}

	$css = '
    .overlay {
	    background: %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color88 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color88_css', 11 );

function mading_theme_color89_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[89];
	$mading_color89 = get_theme_mod( 'mading_color89', $default_color );

	if ( $mading_color89 === $default_color ) {
		return;
	}

	$css = '
	.event_block {
	     color: %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color89 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color89_css', 11 );

function mading_theme_color90_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[90];
	$mading_color90 = get_theme_mod( 'mading_color90', $default_color );

	if ( $mading_color90 === $default_color ) {
		return;
	}

	$css = '
	.age_date {
	    color: %1$s;
    }
	.day,
	.hour,
	.minute {
        color: %1$s;
        border-bottom: 1px solid %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color90 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color90_css', 11 );

function mading_theme_color91_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[91];
	$mading_color91 = get_theme_mod( 'mading_color91', $default_color );

	if ( $mading_color91 === $default_color ) {
		return;
	}

	$css = '
	.age_title h3 a {
	    color: %1$s;
    }
	.second {
        color: %1$s;
        border-bottom: 1px solid %1$s;
    }
	.un span {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color91 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color91_css', 11 );

function mading_theme_color92_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[92];
	$mading_color92 = get_theme_mod( 'mading_color92', $default_color );

	if ( $mading_color92 === $default_color ) {
		return;
	}

	$css = '
	.mading_gallery {
	     background: %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color92 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color92_css', 11 );

function mading_theme_color93_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[93];
	$mading_color93 = get_theme_mod( 'mading_color93', $default_color );

	if ( $mading_color93 === $default_color ) {
		return;
	}

	$css = '
	.gal_layer:after {
	     background: %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color93 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color93_css', 11 );

function mading_theme_color94_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[94];
	$mading_color94 = get_theme_mod( 'mading_color94', $default_color );

	if ( $mading_color94 === $default_color ) {
		return;
	}

	$css = '
	.mading_gallery,
	.mading_gallery a {
	     color: %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color94 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color94_css', 11 );

function mading_theme_color95_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[95];
	$mading_color95 = get_theme_mod( 'mading_color95', $default_color );

	if ( $mading_color95 === $default_color ) {
		return;
	}

	$css = '
    .home_quotes {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color95 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color95_css', 11 );

function mading_theme_color96_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[96];
	$mading_color96 = get_theme_mod( 'mading_color96', $default_color );

	if ( $mading_color96 === $default_color ) {
		return;
	}

	$css = '
	.home_quotes {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color96 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color96_css', 11 );

function mading_theme_color97_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[97];
	$mading_color97 = get_theme_mod( 'mading_color97', $default_color );

	if ( $mading_color97 === $default_color ) {
		return;
	}

	$css = '
	.home_quotes span {
        color: %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color97 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color97_css', 11 );

function mading_theme_color98_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[98];
	$mading_color98 = get_theme_mod( 'mading_color98', $default_color );

	if ( $mading_color98 === $default_color ) {
		return;
	}

	$css = '
	.mading_guru  {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color98 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color98_css', 11 );

function mading_theme_color99_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[99];
	$mading_color99 = get_theme_mod( 'mading_color99', $default_color );

	if ( $mading_color99 === $default_color ) {
		return;
	}

	$css = '
	.mading_guru  {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color99 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color99_css', 11 );

function mading_theme_color100_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[100];
	$mading_color100 = get_theme_mod( 'mading_color100', $default_color );

	if ( $mading_color100 === $default_color ) {
		return;
	}

	$css = '
	.mading_guru .title_guru:after {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color100 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color100_css', 11 );

function mading_theme_color101_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[101];
	$mading_color101 = get_theme_mod( 'mading_color101', $default_color );

	if ( $mading_color101 === $default_color ) {
		return;
	}

	$css = '
    .home_videos  {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color101 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color101_css', 11 );

function mading_theme_color102_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[102];
	$mading_color102 = get_theme_mod( 'mading_color102', $default_color );

	if ( $mading_color102 === $default_color ) {
		return;
	}

	$css = '
	.home_videos  {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color102 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color102_css', 11 );

function mading_theme_color103_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[103];
	$mading_color103 = get_theme_mod( 'mading_color103', $default_color );

	if ( $mading_color103 === $default_color ) {
		return;
	}

	$css = '
	.home_videos .title_guru:after {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color103 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color103_css', 11 );

function mading_theme_color104_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[104];
	$mading_color104 = get_theme_mod( 'mading_color104', $default_color );

	if ( $mading_color104 === $default_color ) {
		return;
	}

	$css = '
	.mading_heading,
	.mading_heads,
	.comment_heads {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color104 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color104_css', 11 );

function mading_theme_color105_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[105];
	$mading_color105 = get_theme_mod( 'mading_color105', $default_color );

	if ( $mading_color105 === $default_color ) {
		return;
	}

	$css = '
	.rel_overlay,
	.guru_fullname,
	.guru_info {
		background: linear-gradient(rgba(0, 0, 0, 0), %1$s);
	}
	.agenda_single:after {
		background: linear-gradient(%1$s, rgba(0, 0, 0, 0));
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color105 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color105_css', 11 );

function mading_theme_color106_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[106];
	$mading_color106 = get_theme_mod( 'mading_color106', $default_color );

	if ( $mading_color106 === $default_color ) {
		return;
	}

	$css = '
	.rel_overlay,
	.guru_fullname,
	.guru_info {
		color: %1$s;
	}
	.atime {
		border-left: 1px solid %1$s;
	}
	#event span {
		border-bottom: 1px solid %1$s;
        color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color106 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color106_css', 11 );

function mading_theme_color107_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[107];
	$mading_color107 = get_theme_mod( 'mading_color107', $default_color );

	if ( $mading_color107 === $default_color ) {
		return;
	}

	$css = '
	.rel_overlay a,
	.agloop,
	.guru_fullname a,
	.guru_info a {
		color: %1$s;
	}
	#event span.event_seconds {
        color: %1$s;
        border-bottom: 1px solid %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color107 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color107_css', 11 );

function mading_theme_color108_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[108];
	$mading_color108 = get_theme_mod( 'mading_color108', $default_color );

	if ( $mading_color108 === $default_color ) {
		return;
	}

	$css = '
	.pagination a {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color108 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color108_css', 11 );

function mading_theme_color109_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[109];
	$mading_color109 = get_theme_mod( 'mading_color109', $default_color );

	if ( $mading_color109 === $default_color ) {
		return;
	}

	$css = '
	.pagination a {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color109 ) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color109_css', 11 );

function mading_theme_color110_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[110];
	$mading_color110 = get_theme_mod( 'mading_color110', $default_color );

	if ( $mading_color110 === $default_color ) {
		return;
	}

	$css = '
	.pagination a.active {
		background: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color110) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color110_css', 11 );

function mading_theme_color111_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[111];
	$mading_color111 = get_theme_mod( 'mading_color111', $default_color );

	if ( $mading_color111 === $default_color ) {
		return;
	}

	$css = '
	.pagination a.active {
		color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color111) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color111_css', 11 );

function mading_theme_color112_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[112];
	$mading_color112 = get_theme_mod( 'mading_color112', $default_color );

	if ( $mading_color112 === $default_color ) {
		return;
	}

	$css = '
	.mad_widget {
        background: %1$s;
    }
	.mad_widget .a_time span,
	.mad_widget .agenda_dt,
	.mad_widget .wp-block-tag-cloud a {
        color: %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color112) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color112_css', 11 );

function mading_theme_color113_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[113];
	$mading_color113 = get_theme_mod( 'mading_color113', $default_color );

	if ( $mading_color113 === $default_color ) {
		return;
	}

	$css = '
	.mad_widget {
        color: %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color113) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color113_css', 11 );

function mading_theme_color114_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[114];
	$mading_color114 = get_theme_mod( 'mading_color114', $default_color );

	if ( $mading_color114 === $default_color ) {
		return;
	}

	$css = '
	.mad_widget a {
        color: %1$s;
	}
	.mad_widget .a_time span,
	.mad_widget .agenda_dt,
	.mad_widget .wp-block-tag-cloud a {
        background: %1$s;
    }
	.mad_widget .a_time span:before {
        border-right: 8px solid %1$s;
	}
	.mad_widget .a_time span:after {
        border-left: 8px solid %1$s;
	}
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color114) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color114_css', 11 );

function mading_theme_color115_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[115];
	$mading_color115 = get_theme_mod( 'mading_color115', $default_color );

	if ( $mading_color115 === $default_color ) {
		return;
	}

	$css = '
	.to_top,
	.footer {
        background: %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color115) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color115_css', 11 );

function mading_theme_color116_css() {
	$color_scheme         = mading_get_color_scheme();
	$default_color        = $color_scheme[116];
	$mading_color116 = get_theme_mod( 'mading_color116', $default_color );

	if ( $mading_color116 === $default_color ) {
		return;
	}

	$css = '
	.to_top,
	.footer,
	.footer a {
        color: %1$s;
    }
	';

	wp_add_inline_style( 'mading-style', sprintf( $css, $mading_color116) );
}
add_action( 'wp_enqueue_scripts', 'mading_theme_color116_css', 11 );
