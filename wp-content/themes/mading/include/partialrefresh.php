<?php
/**
 * Customizer WP mading
 * Setting tema dari menu Customizer
 */

function mading_partial_refresh( $wp_customize ) {
	
 // Refresh Partial
    
	$wp_customize->selective_refresh->add_partial(
		'nama_sekolah',
		array(
			'selector'            => '.nama_sekolah',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_namasekolah',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		'kepala_sekolah',
		array(
			'selector'            => '.head_name',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_kepalasekolah',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		'foto_kepala',
		array(
			'selector'            => '.get_photos',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_fotokepala',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		'address_data',
		array(
			'selector'            => '.address',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_address',
		)
    );
	
	
	$wp_customize->selective_refresh->add_partial(
		'nspn_data',
		array(
			'selector'            => '.nspn',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_nspn',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		'telpon_data',
		array(
			'selector'            => '.number',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_number',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		'email_data',
		array(
			'selector'            => '.mading_sosial',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_email',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		'email_data',
		array(
			'selector'            => '.mailing',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_mailing',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		'wa_data',
		array(
			'selector'            => '.mading_sosial',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_wanumber',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		'facebook_data',
		array(
			'selector'            => '.mading_sosial',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_facebook',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		'twitter_data',
		array(
			'selector'            => '.mading_sosial',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_twitter',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		'instagram_data',
		array(
			'selector'            => '.mading_sosial',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_instagram',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		'youtube_data',
		array(
			'selector'            => '.mading_sosial',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_youtube',
		)
    );
	
	
	$wp_customize->selective_refresh->add_partial(
		're_hours',
		array(
			'selector'            => '.head_hours',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_rehours',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_telp',
		array(
			'selector'            => '.head_telp',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_retelp',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_imel',
		array(
			'selector'            => '.head_imel',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_reimel',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_info',
		array(
			'selector'            => '.re_info',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_reinfo',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_news',
		array(
			'selector'            => '.re_news',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_renews',
		)
    );
	
	$wp_customize->selective_refresh->add_partial(
		're_editorial',
		array(
			'selector'            => '.re_editor',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_editorial',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_kepsek',
		array(
			'selector'            => '.re_kepala',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_rekepala',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_pengumuman',
		array(
			'selector'            => '.re_peng',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_announ',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_blog',
		array(
			'selector'            => '.re_blog',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_reblog',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_fasilitas',
		array(
			'selector'            => '.re_fasilitas',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_refasilitas',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_kegiatan',
		array(
			'selector'            => '.re_kegiatan',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_rekegiatan',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_more',
		array(
			'selector'            => '.re_more',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_remore',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_agenda',
		array(
			'selector'            => '.re_agenda',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_reagenda',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_noagenda',
		array(
			'selector'            => '.no_agenda',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_renoagenda',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_quotes',
		array(
			'selector'            => '.re_quotes',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_requotes',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_gurus',
		array(
			'selector'            => '.re_gurus',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_regurus',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_video',
		array(
			'selector'            => '.re_video',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_re_video',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_head',
		array(
			'selector'            => '.head_not',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_headnot',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		're_text',
		array(
			'selector'            => '.text_not',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_textnot',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		'copy_foot',
		array(
			'selector'            => '.copyright',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_footcopy',
		)
    );
	$wp_customize->selective_refresh->add_partial(
		'running_text',
		array(
			'selector'            => '.newstickers',
			'container_inclusive' => false,
			'render_callback'     => 'mading_customize_partial_running',
		)
    );

}
add_action( 'customize_register', 'mading_partial_refresh', 11 );