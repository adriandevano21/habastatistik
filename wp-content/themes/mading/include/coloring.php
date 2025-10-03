<?php
function mading_wp_customize_register( $wp_customize ) {
	$color_scheme = mading_get_color_scheme();
    
	// Add color scheme setting and control.
	$wp_customize->add_setting(
		'color_scheme',
		array(
			'default'           => 'default',
			'sanitize_callback' => 'mading_sanitize_color_scheme',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		'color_scheme',
		array(
			'label'    => __( 'Pilihan Warna Tema', 'mading' ),
			'section'  => 'colors',
			'type'     => 'select',
			'choices'  => mading_get_color_scheme_choices(),
			'priority' => 1,
		)
	);

	// Add page background color setting and control.
	$wp_customize->add_setting(
		'mading_color1',
		array(
			'default'           => $color_scheme[1],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color1',
			array(
				'label'   => __( 'BG Wrapper', 'mading' ),
				'section' => 'colors',
			)
		)
	);

	// Remove the core header mading_color3 control, as it shares the main text color.
	$wp_customize->remove_control( 'header_textcolor' );

	// Add link color setting and control.
	$wp_customize->add_setting(
		'mading_color2',
		array(
			'default'           => $color_scheme[2],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color2',
			array(
				'label'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);

	// Add main text color setting and control.
	$wp_customize->add_setting(
		'mading_color3',
		array(
			'default'           => $color_scheme[3],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
    
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color3',
			array(
				'label'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);

	// Running Text.
	$wp_customize->add_setting(
		'mading_color4',
		array(
			'default'           => $color_scheme[4],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color4',
			array(
			    'label'             => __( 'Kontak Header', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color5',
		array(
			'default'           => $color_scheme[5],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color5',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color6',
		array(
			'default'           => $color_scheme[6],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color6',
			array(
				'description'   => __( 'BG Icon', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color7',
		array(
			'default'           => $color_scheme[7],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color7',
			array(
				'description'   => __( 'Icon Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color8',
		array(
			'default'           => $color_scheme[8],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color8',
			array(
			    'label'   => __( 'Header Menu', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color9',
		array(
			'default'           => $color_scheme[9],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color9',
			array(
				'description'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color10',
		array(
			'default'           => $color_scheme[10],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color10',
			array(
				'description'   => __( 'Sub Menu BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color11',
		array(
			'default'           => $color_scheme[11],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color11',
			array(
				'description'   => __( 'Sub Menu Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Phone Header
	$wp_customize->add_setting(
		'mading_color12',
		array(
			'default'           => $color_scheme[12],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color12',
			array(
				'description'   => __( 'Sub Menu Hover BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color13',
		array(
			'default'           => $color_scheme[13],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color13',
			array(
				'description'   => __( 'Sub Menu Hover Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color14',
		array(
			'default'           => $color_scheme[14],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color14',
			array(
				'label'   => __( 'Form Pencarian', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Agenda Home
	$wp_customize->add_setting(
		'mading_color15',
		array(
			'default'           => $color_scheme[15],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color15',
			array(
				'description'   => __( 'Input BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color16',
		array(
			'default'           => $color_scheme[16],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color16',
			array(
				'description'   => __( 'Input Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color17',
		array(
			'default'           => $color_scheme[17],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color17',
			array(
				'description'   => __( 'Button BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Listing Home
	$wp_customize->add_setting(
		'mading_color18',
		array(
			'default'           => $color_scheme[18],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color18',
			array(
				'description'   => __( 'Button Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color19',
		array(
			'default'           => $color_scheme[19],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color19',
			array(
				'label'   => __( 'Info Sekolah', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color20',
		array(
			'default'           => $color_scheme[20],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color20',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Produk
	$wp_customize->add_setting(
		'mading_color21',
		array(
			'default'           => $color_scheme[21],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color21',
			array(
				'description'   => __( 'Facebook BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color22',
		array(
			'default'           => $color_scheme[22],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color22',
			array(
				'description'   => __( 'Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color23',
		array(
			'default'           => $color_scheme[23],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color23',
			array(
				'description'   => __( 'Twitter BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color24',
		array(
			'default'           => $color_scheme[24],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color24',
			array(
				'description'   => __( 'Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Agen
	$wp_customize->add_setting(
		'mading_color25',
		array(
			'default'           => $color_scheme[25],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color25',
			array(
				'description'   => __( 'Instagram BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color26',
		array(
			'default'           => $color_scheme[26],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color26',
			array(
				'description'   => __( 'Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color27',
		array(
			'default'           => $color_scheme[27],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color27',
			array(
				'description'   => __( 'Youtube BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color28',
		array(
			'default'           => $color_scheme[28],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color28',
			array(
				'description'   => __( 'Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color29',
		array(
			'default'           => $color_scheme[29],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color29',
			array(
				'description'   => __( 'Email BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color30',
		array(
			'default'           => $color_scheme[30],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color30',
			array(
				'description'   => __( 'Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Label Kendaraan
	$wp_customize->add_setting(
		'mading_color31',
		array(
			'default'           => $color_scheme[31],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color31',
			array(
				'description'   => __( 'WhatsApp BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color32',
		array(
			'default'           => $color_scheme[32],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color32',
			array(
				'description'   => __( 'Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color33',
		array(
			'default'           => $color_scheme[33],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color33',
			array(
				'label'   => __( 'Running Text', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color34',
		array(
			'default'           => $color_scheme[34],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color34',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color35',
		array(
			'default'           => $color_scheme[35],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color35',
			array(
				'description'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Parallax
	$wp_customize->add_setting(
		'mading_color36',
		array(
			'default'           => $color_scheme[36],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color36',
			array(
				'description'   => __( 'Tanggal BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color37',
		array(
			'default'           => $color_scheme[37],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color37',
			array(
				'description'   => __( 'Tanggal Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color38',
		array(
			'default'           => $color_scheme[38],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color38',
			array(
				'label'   => __( 'News + Editorial', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color39',
		array(
			'default'           => $color_scheme[39],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color39',
			array(
				'description'   => __( 'Span BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color40',
		array(
			'default'           => $color_scheme[40],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color40',
			array(
				'description'   => __( 'Span Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color41',
		array(
			'default'           => $color_scheme[41],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color41',
			array(
				'description'   => __( 'Overlay BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Additional
	$wp_customize->add_setting(
		'mading_color42',
		array(
			'default'           => $color_scheme[42],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color42',
			array(
				'description'   => __( 'Date Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color43',
		array(
			'default'           => $color_scheme[43],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color43',
			array(
				'description'   => __( 'Title Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color44',
		array(
			'default'           => $color_scheme[44],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color44',
			array(
				'description'   => __( 'Editorial BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Galeri
	$wp_customize->add_setting(
		'mading_color45',
		array(
			'default'           => $color_scheme[45],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color45',
			array(
				'description'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color46',
		array(
			'default'           => $color_scheme[46],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color46',
			array(
				'description'   => __( 'Aksen Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color47',
		array(
			'default'           => $color_scheme[47],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color47',
			array(
			    'label'   => __( 'Four Block', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Galeri Box
	$wp_customize->add_setting(
		'mading_color48',
		array(
			'default'           => $color_scheme[48],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color48',
			array(
			    'label'   => __( 'Pengumuman', 'mading' ),
				'description'   => __( 'Head Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color49',
		array(
			'default'           => $color_scheme[49],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color49',
			array(
				'description'   => __( 'Head Aksen', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Office Box
	$wp_customize->add_setting(
		'mading_color50',
		array(
			'default'           => $color_scheme[50],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color50',
			array(
				'description'   => __( 'Overlay BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color51',
		array(
			'default'           => $color_scheme[51],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color51',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color52',
		array(
			'default'           => $color_scheme[52],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color52',
			array(
				'description'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	    // Aksen
	$wp_customize->add_setting(
		'mading_color53',
		array(
			'default'           => $color_scheme[53],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color53',
			array(
				'description'   => __( 'Box BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Halaman Baca
	$wp_customize->add_setting(
		'mading_color54',
		array(
			'default'           => $color_scheme[54],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color54',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color55',
		array(
			'default'           => $color_scheme[55],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color55',
			array(
				'description'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color56',
		array(
			'default'           => $color_scheme[56],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color56',
			array(
				'description'   => __( 'Button BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Form Komentar
	$wp_customize->add_setting(
		'mading_color57',
		array(
			'default'           => $color_scheme[57],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color57',
			array(
				'description'   => __( 'Button Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color58',
		array(
			'default'           => $color_scheme[58],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color58',
			array(
				'label'   => __( 'Blog Guru', 'mading' ),
				'description'   => __( 'Head Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Submit
	$wp_customize->add_setting(
		'mading_color59',
		array(
			'default'           => $color_scheme[59],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color59',
			array(
				'description'   => __( 'Aksen Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color60',
		array(
			'default'           => $color_scheme[60],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color60',
			array(
				'description'   => __( 'Overlay BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Sidebar
	$wp_customize->add_setting(
		'mading_color61',
		array(
			'default'           => $color_scheme[61],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color61',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color62',
		array(
			'default'           => $color_scheme[62],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color62',
			array(
				'description'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color63',
		array(
			'default'           => $color_scheme[63],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color63',
			array(
				'description'   => __( 'Box BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color64',
		array(
			'default'           => $color_scheme[64],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color64',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Sidebar Tag
	$wp_customize->add_setting(
		'mading_color65',
		array(
			'default'           => $color_scheme[65],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color65',
			array(
				'description'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color66',
		array(
			'default'           => $color_scheme[66],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color66',
			array(
				'description'   => __( 'Button BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Footer
	$wp_customize->add_setting(
		'mading_color67',
		array(
			'default'           => $color_scheme[67],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color67',
			array(
				'description'   => __( 'Button Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color68',
		array(
			'default'           => $color_scheme[68],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color68',
			array(
				'label'   => __( 'Fasilitas', 'mading' ),
				'description'   => __( 'Head Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color69',
		array(
			'default'           => $color_scheme[69],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color69',
			array(
				'description'   => __( 'Aksen Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color70',
		array(
			'default'           => $color_scheme[70],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color70',
			array(
				'description'   => __( 'Overlay BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Sidebar Tag
	$wp_customize->add_setting(
		'mading_color71',
		array(
			'default'           => $color_scheme[71],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color71',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color72',
		array(
			'default'           => $color_scheme[72],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color72',
			array(
				'description'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	// Copyright
	$wp_customize->add_setting(
		'mading_color73',
		array(
			'default'           => $color_scheme[73],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color73',
			array(
				'description'   => __( 'Box BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color74',
		array(
			'default'           => $color_scheme[74],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color74',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color75',
		array(
			'default'           => $color_scheme[75],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color75',
			array(
				'description'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
    // Mobile Menu
	$wp_customize->add_setting(
		'mading_color76',
		array(
			'default'           => $color_scheme[76],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color76',
			array(
				'description'   => __( 'Button BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color77',
		array(
			'default'           => $color_scheme[77],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color77',
			array(
				'description'   => __( 'Button Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color78',
		array(
			'default'           => $color_scheme[78],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color78',
			array(
				'label'   => __( 'Kegiatan', 'mading' ),
				'description'   => __( 'Head Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
    $wp_customize->add_setting(
		'mading_color79',
		array(
			'default'           => $color_scheme[79],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color79',
			array(
				'description'   => __( 'Aksen Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color80',
		array(
			'default'           => $color_scheme[80],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color80',
			array(
				'description'   => __( 'Overlay BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
    $wp_customize->add_setting(
		'mading_color81',
		array(
			'default'           => $color_scheme[81],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color81',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color82',
		array(
			'default'           => $color_scheme[82],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color82',
			array(
				'description'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color83',
		array(
			'default'           => $color_scheme[83],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color83',
			array(
				'description'   => __( 'Box BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color84',
		array(
			'default'           => $color_scheme[84],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color84',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color85',
		array(
			'default'           => $color_scheme[85],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color85',
			array(
				'description'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color86',
		array(
			'default'           => $color_scheme[86],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color86',
			array(
				'description'   => __( 'Button BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color87',
		array(
			'default'           => $color_scheme[87],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color87',
			array(
				'description'   => __( 'Button Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color88',
		array(
			'default'           => $color_scheme[88],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color88',
			array(
				'label'   => __( 'Home Agenda', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color89',
		array(
			'default'           => $color_scheme[89],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color89',
			array(
				'description'   => __( 'Head Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color90',
		array(
			'default'           => $color_scheme[90],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color90',
			array(
				'description'   => __( 'Date Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color91',
		array(
			'default'           => $color_scheme[91],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color91',
			array(
				'description'   => __( 'Title Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color92',
		array(
			'default'           => $color_scheme[92],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color92',
			array(
				'label'   => __( 'Galeri Home', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color93',
		array(
			'default'           => $color_scheme[93],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color93',
			array(
				'description'   => __( 'Box BG', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color94',
		array(
			'default'           => $color_scheme[94],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color94',
			array(
				'description'   => __( 'Title Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color95',
		array(
			'default'           => $color_scheme[95],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color95',
			array(
				'label'   => __( 'Quotes Home', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color96',
		array(
			'default'           => $color_scheme[96],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color96',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color97',
		array(
			'default'           => $color_scheme[97],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color97',
			array(
				'description'   => __( 'Head Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color98',
		array(
			'default'           => $color_scheme[98],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color98',
			array(
				'label'   => __( 'Daftar Guru', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color99',
		array(
			'default'           => $color_scheme[99],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color99',
			array(
				'description'   => __( 'Head Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color100',
		array(
			'default'           => $color_scheme[100],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color100',
			array(
				'description'   => __( 'Aksen Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color101',
		array(
			'default'           => $color_scheme[101],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color101',
			array(
				'label'   => __( 'Home Video', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color102',
		array(
			'default'           => $color_scheme[102],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color102',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color103',
		array(
			'default'           => $color_scheme[103],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color103',
			array(
				'description'   => __( 'Aksen Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color104',
		array(
			'default'           => $color_scheme[104],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color104',
			array(
				'label'   => __( 'Halaman Artikel', 'mading' ),
				'description'   => __( 'Head Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color105',
		array(
			'default'           => $color_scheme[105],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color105',
			array(
				'label'   => __( 'Related Post', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color106',
		array(
			'default'           => $color_scheme[106],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color106',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color107',
		array(
			'default'           => $color_scheme[107],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color107',
			array(
				'description'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color108',
		array(
			'default'           => $color_scheme[108],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color108',
			array(
				'label'   => __( 'Pagination', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color109',
		array(
			'default'           => $color_scheme[109],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color109',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color110',
		array(
			'default'           => $color_scheme[110],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color110',
			array(
				'description'   => __( 'Aktif BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color111',
		array(
			'default'           => $color_scheme[111],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color111',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color112',
		array(
			'default'           => $color_scheme[112],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color112',
			array(
				'label'   => __( 'Footer', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color113',
		array(
			'default'           => $color_scheme[113],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color113',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color114',
		array(
			'default'           => $color_scheme[114],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color114',
			array(
				'description'   => __( 'Link Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color115',
		array(
			'default'           => $color_scheme[115],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color115',
			array(
				'label'   => __( 'Footer', 'mading' ),
				'description'   => __( 'BG Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);
	$wp_customize->add_setting(
		'mading_color116',
		array(
			'default'           => $color_scheme[116],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'mading_color116',
			array(
				'description'   => __( 'Text Color', 'mading' ),
				'section' => 'colors',
			)
		)
	);

}
add_action( 'customize_register', 'mading_wp_customize_register', 11 );


if ( ! function_exists( 'mading_get_color_scheme' ) ) :
	
	function mading_get_color_scheme() {
		$color_scheme_option = get_theme_mod( 'color_scheme', 'default' );
		$color_schemes       = mading_get_color_schemes();

		if ( array_key_exists( $color_scheme_option, $color_schemes ) ) {
			return $color_schemes[ $color_scheme_option ]['colors'];
		}

		return $color_schemes['default']['colors'];
	}
endif; 

if ( ! function_exists( 'mading_get_color_scheme_choices' ) ) :
	
	function mading_get_color_scheme_choices() {
		$color_schemes                = mading_get_color_schemes();
		$color_scheme_control_options = array();

		foreach ( $color_schemes as $color_scheme => $value ) {
			$color_scheme_control_options[ $color_scheme ] = $value['label'];
		}

		return $color_scheme_control_options;
	}
endif; 

if ( ! function_exists( 'mading_sanitize_color_scheme' ) ) :
	
	function mading_sanitize_color_scheme( $value ) {
		$color_schemes = mading_get_color_scheme_choices();

		if ( ! array_key_exists( $value, $color_schemes ) ) {
			$value = 'default';
		}

		return $value;
	}
endif; 




