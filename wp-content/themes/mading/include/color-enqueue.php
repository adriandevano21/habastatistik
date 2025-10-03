<?php

function mading_color_scheme_css() {
	$color_scheme_option = get_theme_mod( 'color_scheme', 'default' );

	

	$color_scheme = mading_get_color_scheme();

	// Convert main and sidebar text hex color to rgba.
	$colors                      = array(
		'background_color'            => $color_scheme[0], // mading body background
		'mading_color1'               => $color_scheme[1], // mading wrapper background
		'mading_color2'               => $color_scheme[2], // mading text global color
		'mading_color3'               => $color_scheme[3], // mading link global color 
		'mading_color4'               => $color_scheme[4], // mading kontak head bg
		'mading_color5'               => $color_scheme[5], // mading kontak head color
		'mading_color6'               => $color_scheme[6], // mading kontak head ikon bg
		'mading_color7'               => $color_scheme[7], // mading kontak head ikon color
		'mading_color8'               => $color_scheme[8], // mading head menu bg color
		'mading_color9'               => $color_scheme[9], // mading head menu link color
		'mading_color10'              => $color_scheme[10], // mading head sub menu bg color
		'mading_color11'              => $color_scheme[11], // mading head sub menu link color
		'mading_color12'              => $color_scheme[12], // mading head sub menu hover bg color
		'mading_color13'              => $color_scheme[13], // mading head sub menu hover link color
		'mading_color14'              => $color_scheme[14], // mading head search box bg
		'mading_color15'              => $color_scheme[15], // mading head search box input  bg
		'mading_color16'              => $color_scheme[16], // mading head search box input color
		'mading_color17'              => $color_scheme[17], // mading head search box button bg
		'mading_color18'              => $color_scheme[18], // mading head search box button color
		'mading_color19'              => $color_scheme[19], // mading info sekolah background
		'mading_color20'              => $color_scheme[20], // mading info sekolah text color
		'mading_color21'              => $color_scheme[21], // mading info sekolah fb bg
		'mading_color22'              => $color_scheme[22], // mading info sekolah fb color
		'mading_color23'              => $color_scheme[23], // mading info sekolah tw bg
		'mading_color24'              => $color_scheme[24], // mading info sekolah tw color
		'mading_color25'              => $color_scheme[25], // mading info sekolah ig bg
		'mading_color26'              => $color_scheme[26], // mading info sekolah ig color
		'mading_color27'              => $color_scheme[27], // mading info sekolah yt bg
		'mading_color28'              => $color_scheme[28], // mading info sekolah yt color
		'mading_color29'              => $color_scheme[29], // mading info sekolah em bg
		'mading_color30'              => $color_scheme[30], // mading info sekolah em color
		'mading_color31'              => $color_scheme[31], // mading info sekolah wa bg
		'mading_color32'              => $color_scheme[32], // mading info sekolah wa color
		'mading_color33'              => $color_scheme[33], // mading running text bg color
		'mading_color34'              => $color_scheme[34], // mading running text text color
		'mading_color35'              => $color_scheme[35], // mading running text link color
		'mading_color36'              => $color_scheme[36], // mading running text date bg color
		'mading_color37'              => $color_scheme[37], // mading running text date text color
		'mading_color38'              => $color_scheme[38], // mading news and editorial bg
		'mading_color39'              => $color_scheme[39], // mading news span bg color
		'mading_color40'              => $color_scheme[40], // mading news span text color
		'mading_color41'              => $color_scheme[41], // mading news overlay bg color
		'mading_color42'              => $color_scheme[42], // mading news overlay text color
		'mading_color43'              => $color_scheme[43], // mading news overlay link color
		'mading_color44'              => $color_scheme[44], // mading editorial box bg
		'mading_color45'              => $color_scheme[45], // mading editorial box link color
		'mading_color46'              => $color_scheme[46], // mading editorial box aksen color
		'mading_color47'              => $color_scheme[47], // mading four box bg color
		'mading_color48'              => $color_scheme[48], // mading four peng head color
		'mading_color49'              => $color_scheme[49], // mading four peng head aksen color
		'mading_color50'              => $color_scheme[50], // mading four peng box overlay bg color
		'mading_color51'              => $color_scheme[51], // mading four peng box overlay text color
		'mading_color52'              => $color_scheme[52], // mading four peng box overlay link color
		'mading_color53'              => $color_scheme[53], // mading four peng box bg color
		'mading_color54'              => $color_scheme[54], // mading four peng box text color
		'mading_color55'              => $color_scheme[55], // mading four peng box link color
		'mading_color56'              => $color_scheme[56], // mading four peng box button bg
		'mading_color57'              => $color_scheme[57], // mading four peng box button color
		'mading_color58'              => $color_scheme[58], // mading four blog head color
		'mading_color59'              => $color_scheme[59], // mading four blog head aksen color
		'mading_color60'              => $color_scheme[60], // mading four blog box overlay bg color
		'mading_color61'              => $color_scheme[61], // mading four blog box overlay text color
		'mading_color62'              => $color_scheme[62], // mading four blog box overlay link color
		'mading_color63'              => $color_scheme[63], // mading four blog box bg color
		'mading_color64'              => $color_scheme[64], // mading four blog box text color
		'mading_color65'              => $color_scheme[65], // mading four blog box link color
		'mading_color66'              => $color_scheme[66], // mading four blog box button bg
		'mading_color67'              => $color_scheme[67], // mading four blog box button color
		'mading_color68'              => $color_scheme[68], // mading four fasilitas head color
		'mading_color69'              => $color_scheme[69], // mading four fasilitas head aksen color
		'mading_color70'              => $color_scheme[70], // mading four fasilitas head overlay bg color
		'mading_color71'              => $color_scheme[71], // mading four fasilitas head overlay text color
		'mading_color72'              => $color_scheme[72], // mading four fasilitas head overlay link color
		'mading_color73'              => $color_scheme[73], // mading four fasilitas box bg color
		'mading_color74'              => $color_scheme[74], // mading four fasilitas box text color
		'mading_color75'              => $color_scheme[75], // mading four fasilitas box link color
        'mading_color76'              => $color_scheme[76], // mading four fasilitas box button bg
		'mading_color77'              => $color_scheme[77], // mading four fasilitas box button color
		'mading_color78'              => $color_scheme[78], // mading four ekstra head color
		'mading_color79'              => $color_scheme[79], // mading four ekstra head aksen color
		'mading_color80'              => $color_scheme[80], // mading four ekstra box overlay bg colorr
		'mading_color81'              => $color_scheme[81], // mading four ekstra box overlay text color
		'mading_color82'              => $color_scheme[82], // mading four ekstra box overlay link color
		'mading_color83'              => $color_scheme[83], // mading four ekstra box bg color
		'mading_color84'              => $color_scheme[84], // mading four ekstra box text color
		'mading_color85'              => $color_scheme[85], // mading four ekstra box link color
		'mading_color86'              => $color_scheme[86], // mading four ekstra box button bg
		'mading_color87'              => $color_scheme[87], // mading four ekstra box button color
		'mading_color88'              => $color_scheme[88], // mading home agenda bg color
		'mading_color89'              => $color_scheme[89], // mading home agenda head color
		'mading_color90'              => $color_scheme[90], // mading home agenda date color
		'mading_color91'              => $color_scheme[91], // mading home agenda title color
		'mading_color92'              => $color_scheme[92], // mading galeri home bg color
		'mading_color93'              => $color_scheme[93], // mading galeri home box bg color
		'mading_color94'              => $color_scheme[94], // mading galeri home box text color
		'mading_color95'              => $color_scheme[95], // mading quotes home bg color
		'mading_color96'              => $color_scheme[96], // mading quotes home text color
		'mading_color97'              => $color_scheme[97], // mading quotes home head color
		'mading_color98'              => $color_scheme[98], // mading home slider guru bg color
		'mading_color99'              => $color_scheme[99], // mading home slider guru head color
		'mading_color100'             => $color_scheme[100], // mading home slider guru aksen color
		'mading_color101'             => $color_scheme[101], // mading home video bg color
		'mading_color102'             => $color_scheme[102], // mading home video head color
		'mading_color103'             => $color_scheme[103], // mading home video aksen color
		'mading_color104'             => $color_scheme[104], // mading single pos heading color
		'mading_color105'             => $color_scheme[105], // mading related pos bg color
		'mading_color106'             => $color_scheme[106], // mading related pos text color
		'mading_color107'             => $color_scheme[107], // mading related pos link color
		'mading_color108'             => $color_scheme[108], // mading pagination bg color
		'mading_color109'             => $color_scheme[109], // mading pagination text color
		'mading_color110'             => $color_scheme[110], // mading pagination altif bg color
		'mading_color111'             => $color_scheme[111], // mading pagination aktif text color
		'mading_color112'             => $color_scheme[112], // mading footer bg color
		'mading_color113'             => $color_scheme[113], // mading footer text color
		'mading_color114'             => $color_scheme[114], // mading footer link color
		'mading_color115'             => $color_scheme[115], // mading footer to top bg color
		'mading_color116'             => $color_scheme[116], // mading footer to top text color
	);

	$color_scheme_css = mading_get_color_scheme_css( $colors );

	wp_add_inline_style( 'mading-style', $color_scheme_css );
}
add_action( 'wp_enqueue_scripts', 'mading_color_scheme_css' );

function mading_customize_control_js() {
	wp_enqueue_script( 'color-scheme-control', get_template_directory_uri() . '/javascript/color-scheme-control.js', array( 'customize-controls', 'iris', 'underscore', 'wp-util' ), '20141216', true );
	wp_localize_script( 'color-scheme-control', 'colorScheme', mading_get_color_schemes() );
}
add_action( 'customize_controls_enqueue_scripts', 'mading_customize_control_js' );

function mading_customize_preview_js() {
	wp_enqueue_script( 'mading-customize-preview', get_template_directory_uri() . '/javascript/customize-preview.js', array( 'customize-preview' ), '20141216', true );
}
add_action( 'customize_preview_init', 'mading_customize_preview_js' );