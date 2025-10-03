<?php 

function mading_get_color_scheme_css( $colors ) {
	$colors = wp_parse_args(
		$colors,
		array(
		'background_color'            => '', 
		'mading_color1'               => '',
		'mading_color2'               => '',
		'mading_color3'               => '',
		'mading_color4'               => '',
		'mading_color5'               => '',
		'mading_color6'               => '',
		'mading_color7'               => '',
		'mading_color8'               => '',
		'mading_color9'               => '',
		'mading_color10'              => '',
		'mading_color11'              => '',
		'mading_color12'              => '',
		'mading_color13'              => '',
		'mading_color14'              => '',
		'mading_color15'              => '',
		'mading_color16'              => '',
		'mading_color17'              => '',
		'mading_color18'              => '',
		'mading_color19'              => '',
		'mading_color20'              => '',
		'mading_color21'              => '',
		'mading_color22'              => '',
		'mading_color23'              => '',
		'mading_color24'              => '',
		'mading_color25'              => '',
		'mading_color26'              => '',
		'mading_color27'              => '',
		'mading_color28'              => '',
		'mading_color29'              => '',
		'mading_color30'              => '',
		'mading_color31'              => '',
		'mading_color32'              => '',
		'mading_color33'              => '',
		'mading_color34'              => '',
		'mading_color35'              => '',
		'mading_color36'              => '',
		'mading_color37'              => '',
		'mading_color38'              => '',
		'mading_color39'              => '',
		'mading_color40'              => '',
		'mading_color41'              => '',
		'mading_color42'              => '',
		'mading_color43'              => '',
		'mading_color44'              => '',
		'mading_color45'              => '',
		'mading_color46'              => '',
		'mading_color47'              => '',
		'mading_color48'              => '',
		'mading_color49'              => '',
		'mading_color50'              => '',
		'mading_color51'              => '',
		'mading_color52'              => '',
		'mading_color53'              => '',
		'mading_color54'              => '',
		'mading_color55'              => '',
		'mading_color56'              => '',
		'mading_color57'              => '',
		'mading_color58'              => '',
		'mading_color59'              => '',
		'mading_color60'              => '',
		'mading_color61'              => '',
		'mading_color62'              => '',
		'mading_color63'              => '',
		'mading_color64'              => '',
		'mading_color65'              => '',
		'mading_color66'              => '',
		'mading_color67'              => '',
		'mading_color68'              => '',
		'mading_color69'              => '',
		'mading_color70'              => '',
		'mading_color71'              => '',
		'mading_color72'              => '',
		'mading_color73'              => '',
		'mading_color74'              => '',
		'mading_color75'              => '',
		'mading_color76'              => '',
		'mading_color77'              => '',
		'mading_color78'              => '',
		'mading_color79'              => '',
		'mading_color80'              => '',
		'mading_color81'              => '',
		'mading_color82'              => '',
		'mading_color83'              => '',
		'mading_color84'              => '',
		'mading_color85'              => '',
		'mading_color86'              => '',
		'mading_color87'              => '',
		'mading_color88'              => '',
		'mading_color89'              => '',
		'mading_color90'              => '',
		'mading_color91'              => '',
		'mading_color92'              => '',
		'mading_color93'              => '',
		'mading_color94'              => '',
		'mading_color95'              => '',
		'mading_color96'              => '',
		'mading_color97'              => '',
		'mading_color98'              => '',
		'mading_color99'              => '',
		'mading_color100'              => '',
		'mading_color101'              => '',
		'mading_color102'              => '',
		'mading_color103'              => '',
		'mading_color104'              => '',
		'mading_color105'              => '',
		'mading_color106'              => '',
		'mading_color107'              => '',
		'mading_color108'              => '',
		'mading_color109'              => '',
		'mading_color110'              => '',
		'mading_color111'              => '',
		'mading_color112'              => '',
		'mading_color113'              => '',
		'mading_color114'              => '',
		'mading_color115'              => '',
		'mading_color116'              => '',
		)
	);

	$css = <<<CSS
	
	body {
		background-color: {$colors['background_color']};
		color: {$colors['mading_color2']};
	}
	#comment {
		color: {$colors['mading_color2']};
	}
	.mading {
		background: {$colors['mading_color1']};
	}
	.comment__avatar img {
		border: 7px solid {$colors['mading_color1']};
	}
	a {
		color: {$colors['mading_color3']};
	}
	.img_link {
		background: {$colors['mading_color3']};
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
		background: {$colors['mading_color3']};
		color: {$colors['mading_color1']};
	}
	.a_time span:before {
        border-right: 8px solid {$colors['mading_color3']};
	}
	.a_time span:after {
        border-left: 8px solid {$colors['mading_color3']};
	}
	.publish_date {
		border: 8px solid {$colors['mading_color1']};
		background: {$colors['mading_color3']};
		color: {$colors['mading_color1']};
	}
	.wp-block-search.wp-block-search__button-inside .wp-block-search__inside-wrapper,
	.wp-block-search.wp-block-search__no-button .wp-block-search__inside-wrapper,
	.wp-block-search.wp-block-search__button-outside .wp-block-search__inside-wrapper .wp-block-search__input {
		border: 1px solid {$colors['mading_color3']};
	}
	.wp-block-tag-cloud a {
		color: {$colors['mading_color1']};
		background: {$colors['mading_color3']};
	}
	.share .fa {
		border: 8px solid {$colors['mading_color1']};
	}
	.mad_top {
		background: {$colors['mading_color4']};
		color: {$colors['mading_color5']};
	}
	.mad_top a {
		color: {$colors['mading_color5']};
	}
	.head_time,
    .head_phone,
    .head_mail {
	    background: {$colors['mading_color6']};
		color: {$colors['mading_color7']};
    }
	.mad_nav:after,
	#madinglider {
		background: {$colors['mading_color8']};
	}
	.nav .dd.desktop li a,
	.nav .dd.desktop li.menu-item-has-children:after {
		color: {$colors['mading_color9']};
	}
	.madsearch .fa,
    .madmenu .fa {
		background: {$colors['mading_color9']};
		color: {$colors['mading_color8']};
	}
	.nav .dd.desktop li ul,
	.nav .dd.accord {
		background: {$colors['mading_color10']};
	}
	.nav .dd.desktop li.menu-item-has-children:before {
		border-bottom: 6px solid {$colors['mading_color10']};
	}
	.nav .dd.desktop li ul a,
	.nav .dd.desktop li ul li.menu-item-has-children:after {
		color: {$colors['mading_color11']};
	}
	.nav .dd.desktop li ul a:hover {
        background: {$colors['mading_color12']};
		color: {$colors['mading_color13']};
	}
	.nav .dd.desktop li ul li.menu-item-has-children:hover:after {
		color: {$colors['mading_color13']};
	}
	.nav .dd.accord li a,
	.nav .dd.accord li.has-sub:after {
		color: {$colors['mading_color11']};
	}
	.just_search {
		background: {$colors['mading_color14']};
	}
	#searchform:before {
		border-bottom: 10px solid {$colors['mading_color14']};
	}
	.ps_select,
	.ps_input {
		background: {$colors['mading_color15']};
	}
	.ps_select select,
	.ps_input input {
		color: {$colors['mading_color16']};
	}
	.ps_button button {
		background: {$colors['mading_color17']};
		color: {$colors['mading_color18']};
	}
	.mad_sch {
		background: {$colors['mading_color19']};
		color: {$colors['mading_color20']};
	}
	.mad_sos .fa-facebook {
        background: {$colors['mading_color21']};
		color: {$colors['mading_color22']};
    }

    .mad_sos .fa-twitter {
        background: {$colors['mading_color23']};
		color: {$colors['mading_color24']};
    }

    .mad_sos .fa-instagram {
        background: {$colors['mading_color25']};
		color: {$colors['mading_color26']};
    }
	
	.mad_sos .fa-youtube {
        background: {$colors['mading_color27']};
		color: {$colors['mading_color28']};
    }

    .mad_sos .fa-envelope-o {
        background: {$colors['mading_color29']};
		color: {$colors['mading_color30']};
    }

    .mad_sos .fa-whatsapp {
        background: {$colors['mading_color31']};
		color: {$colors['mading_color32']};
    }
	.mad_ticker {
        background: {$colors['mading_color33']};
		color: {$colors['mading_color34']};
    }
	.mad_ticker a {
		color: {$colors['mading_color35']};
    }
	.sekilas,
	.mad_today {
		background: {$colors['mading_color36']};
		color: {$colors['mading_color37']};
	}
	.news_editorial {
		background: {$colors['mading_color38']};
	}
	.title_news {
		background: {$colors['mading_color39']};
		color: {$colors['mading_color40']};
	}
	.news_meta { 
	    background: linear-gradient(rgba(0, 0, 0, 0), {$colors['mading_color41']});
		color: {$colors['mading_color42']};
	}
	.get_names { 
	    background: linear-gradient(rgba(0, 0, 0, 0), {$colors['mading_color41']});
	}
	.news_meta a,
	.get_names { 
		color: {$colors['mading_color43']};
	}
	.re_kepala { 
		color: {$colors['mading_color42']};
	}
	.edit_before {
		background: {$colors['mading_color44']};
	}
	.edit_box a {
		color: {$colors['mading_color45']};
	}
	.edit_box:after {
		border-right: 10px solid {$colors['mading_color46']};
	}
	.four_block_post {
		background: {$colors['mading_color47']};
	}
	.title_four.re_peng {
		color: {$colors['mading_color48']};
	}
	.title_four.re_peng:before {
		border-top: 3px solid {$colors['mading_color49']};
	}
	.pengbox .first_layer {
		background: linear-gradient(rgba(0, 0, 0, 0), {$colors['mading_color50']});
		color: {$colors['mading_color51']};
	}
	.pengbox .first_layer a {
		color: {$colors['mading_color52']};
	}
	.pengbox {
		background: {$colors['mading_color53']};
		color: {$colors['mading_color54']};
	}
	.pengbox a {
		color: {$colors['mading_color55']};
	}
	.pengbox .four_bottom a {
		background: {$colors['mading_color56']};
		color: {$colors['mading_color57']};
	}
	.title_four.re_blog {
		color: {$colors['mading_color58']};
	}
	.title_four.re_blog:before {
		border-top: 3px solid {$colors['mading_color59']};
	}
	.blogguru .first_layer {
		background: linear-gradient(rgba(0, 0, 0, 0), {$colors['mading_color60']});
		color: {$colors['mading_color61']};
	}
	.blogguru .first_layer a {
		color: {$colors['mading_color62']};
	}
	.blogguru {
		background: {$colors['mading_color63']};
		color: {$colors['mading_color64']};
	}
	.blogguru a {
		color: {$colors['mading_color65']};
	}
	.blogguru .four_bottom a {
		background: {$colors['mading_color66']};
		color: {$colors['mading_color67']};
	}
	.title_four.re_fasilitas {
		color: {$colors['mading_color68']};
	}
	.title_four.re_fasilitas:before {
		border-top: 3px solid {$colors['mading_color69']};
	}
	.sarana .first_layer {
		background: linear-gradient(rgba(0, 0, 0, 0), {$colors['mading_color70']});
		color: {$colors['mading_color71']};
	}
	.sarana .first_layer a {
		color: {$colors['mading_color72']};
	}
	.sarana {
		background: {$colors['mading_color73']};
		color: {$colors['mading_color74']};
	}
	.sarana a {
		color: {$colors['mading_color75']};
	}
	.sarana .four_bottom a {
		background: {$colors['mading_color76']};
		color: {$colors['mading_color77']};
	}
	.title_four.re_kegiatan {
		color: {$colors['mading_color78']};
	}
	.title_four.re_kegiatan:before {
		border-top: 3px solid {$colors['mading_color79']};
	}
	.kegiatan .first_layer {
		background: linear-gradient(rgba(0, 0, 0, 0), {$colors['mading_color80']});
		color: {$colors['mading_color81']};
	}
	.kegiatan .first_layer a {
		color: {$colors['mading_color82']};
	}
	.kegiatan {
		background: {$colors['mading_color83']};
		color: {$colors['mading_color84']};
	}
	.kegiatan a {
		color: {$colors['mading_color85']};
	}
	.kegiatan .four_bottom a {
		background: {$colors['mading_color86']};
		color: {$colors['mading_color87']};
	}
	.overlay {
		background: {$colors['mading_color88']};
	}
	.event_block {
	     color: {$colors['mading_color89']};
    }
	.age_date {
	    color: {$colors['mading_color90']};
    }
	.age_title h3 a {
	    color: {$colors['mading_color91']};
    }
	.day,
	.hour,
	.minute {
        color: {$colors['mading_color90']};
        border-bottom: 1px solid {$colors['mading_color90']};
    }
	.second {
        color: {$colors['mading_color91']};
        border-bottom: 1px solid {$colors['mading_color91']};
    }
	.un span {
		color: {$colors['mading_color91']};
	}
	.mading_gallery {
	     background: {$colors['mading_color92']};
    }
	.gal_layer:after {
	     background: {$colors['mading_color93']};
    }
	.mading_gallery,
	.mading_gallery a {
	     color: {$colors['mading_color94']};
    }
	.home_quotes {
		background: {$colors['mading_color95']};
		color: {$colors['mading_color96']};
	}
	.home_quotes span {
        color: {$colors['mading_color97']};
    }
	.mading_guru  {
		background: {$colors['mading_color98']};
		color: {$colors['mading_color99']};
	}
	.mading_guru .title_guru:after {
		background: {$colors['mading_color100']};
	}
	.home_videos  {
		background: {$colors['mading_color101']};
		color: {$colors['mading_color102']};
	}
	.home_videos .title_guru:after {
		background: {$colors['mading_color103']};
	}
	.mading_heading,
	.mading_heads,
	.comment_heads  {
		color: {$colors['mading_color104']};
	}
	.rel_overlay,
	.guru_fullname,
	.guru_info {
		background: linear-gradient(rgba(0, 0, 0, 0), {$colors['mading_color105']});
		color: {$colors['mading_color106']};
	}
	.agenda_single:after {
		background: linear-gradient({$colors['mading_color105']}, rgba(0, 0, 0, 0));
	}
	.atime {
		border-left: 1px solid {$colors['mading_color106']};
	}
	.rel_overlay a,
	.agloop,
	.guru_fullname a,
	.guru_info a {
		color: {$colors['mading_color107']};
	}
	#event span {
		border-bottom: 1px solid {$colors['mading_color106']};
        color: {$colors['mading_color106']};
	}
	#event span.event_seconds {
        color: {$colors['mading_color107']};
        border-bottom: 1px solid {$colors['mading_color107']};
    }
	.rel_overlay a {
        color: {$colors['mading_color107']};
	}
	.pagination a {
		background: {$colors['mading_color108']};
		color: {$colors['mading_color109']};
	}
	.pagination a.active {
        background: {$colors['mading_color110']};
        color: {$colors['mading_color111']};
    }
	.mad_widget {
        background: {$colors['mading_color112']};
        color: {$colors['mading_color113']};
    }
	.mad_widget a {
        color: {$colors['mading_color114']};
    }
	.mad_widget .a_time span,
	.mad_widget .agenda_dt,
	.mad_widget .wp-block-tag-cloud a {
		background: {$colors['mading_color114']};
		color: {$colors['mading_color112']};
	}
	.mad_widget .a_time span:before {
        border-right: 8px solid {$colors['mading_color114']};
	}
	.mad_widget .a_time span:after {
        border-left: 8px solid {$colors['mading_color114']};
	}
	.footer {
        background: {$colors['mading_color115']};
        color: {$colors['mading_color116']};
    }
	.footer a {
        color: {$colors['mading_color116']};
    }
	.to_top  {
        background: {$colors['mading_color115']};
        color: {$colors['mading_color116']};
    }
	
CSS;

	return $css;
}