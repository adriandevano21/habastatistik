<?php
/**
 * Customizer WP mading
 * Setting tema dari menu Customizer
 */

function mading_customize_register( $wp_customize ) {
	
$wp_customize->add_panel('mading_profile',array(
    'title'       => 'Mading : Pengaturan',
    'description' => 'Pengaturan Tema WP Mading',
    'priority'    => 40,
));

$wp_customize->add_section('mading_editor',array(
    'title'       => 'Pilihan Editor',
    'description' => 'WordPress memiliki 2 jenis editor untuk menulis konten, editor yang terkini bernama Gutenberg (editor berbentuk block builder) yang terkadang membuat loading agak berat, editor yang kedua adalah editor versi lama atau disebut Classic Editor yang jauh lebih ringan dan familiar dari segi kemudahan. <br/><br/>Opsi ini tidak berlaku untuk <strong>Pos</strong> dan <strong>Laman</strong>, hanya untuk pos bawaan tema (Agenda, Pengumuman, dll...)',
    'priority'    => 10,
    'panel'       => 'mading_profile',
));

// Nama Usaha
$wp_customize->add_setting('opsi_editor',array(
    'default'     => 'true',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('opsi_editor',array(
    'label'        => 'Pilih Editor',
	'description'  => 'Pilihan Editor untuk menulis',
    'type'         => 'select',
	'choices'     => array(
		'true'      => __( 'Gutenberg (Editor Block)', 'mading' ),
		'false'     => __( 'Classic Editor (Mode WYSIWYG)', 'mading' ),
	),
    'section'      => 'mading_editor',
    'settings'     => 'opsi_editor',
));

$wp_customize->add_section('profile_sekolah',array(
    'title'       => 'Profile Sekolah',
    'description' => 'Lengkapi data profile sekolah',
    'priority'    => 10,
    'panel'       => 'mading_profile',
));

// Nama Usaha
$wp_customize->add_setting('sekolah_type',array(
    'default'     => 'sekolah',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('sekolah_type',array(
    'label'        => 'Kategori Sekolah',
	'description'  => 'PENTING : Setiap kali memilih kategori sekolah, selanjutnya WAJIB untuk melakukan <a target="_blank" href="'. admin_url( 'options-permalink.php', 'https' ) .'">Update Permalink</a> supaya fitur sesuai kategori sekolah berjalan dengan baik dan tidak muncul 404',
    'type'         => 'select',
	'choices'     => array(
		'sekolah'      => __( 'Umum, Madrasah, Kejuruan', 'mading' ),
		'pesantren'    => __( 'Pesantren', 'mading' ),
		'akademi'      => __( 'Sekolah Tinggi', 'mading' ),
	),
    'section'      => 'profile_sekolah',
    'settings'     => 'sekolah_type',
));
$wp_customize->add_setting('nama_sekolah',array(
    'default'     => 'SMA Negeri 1 Comal',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('nama_sekolah',array(
    'label'        => 'Nama Sekolah',
    'type'         => 'text',
    'section'      => 'profile_sekolah',
    'settings'     => 'nama_sekolah',
));
$wp_customize->add_setting('kepala_sekolah',array(
    'default'     => 'Yayun Ciuss',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('kepala_sekolah',array(
    'label'        => 'Nama Pimpinan',
    'type'         => 'text',
    'section'      => 'profile_sekolah',
    'settings'     => 'kepala_sekolah',
));
// Foto Kepala
$wp_customize->add_setting( 'foto_kepala', array(
    'default' => get_theme_file_uri('images/photo.jpg'), // Add Default Image URL 
    'sanitize_callback' => 'esc_url_raw'
));
 
$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'foto_kepala', array(
    'label'         => 'Foto Pimpinan',
	'description'   => 'Upload foto mode pas photo (300x400 pixel)',
    'section'       => 'profile_sekolah',
    'settings'      => 'foto_kepala',
    'button_labels' => array(// All These labels are optional
                    'select' => 'Pilih Foto',
                    'remove' => 'Hapus Foto',
                    'change' => 'Ganti Foto',
                    )
)));
// NSPN
$wp_customize->add_setting('nspn_data',array(
    'default'     => '20404xxx',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('nspn_data',array(
    'label'        => 'NSPN',
	'description'  => 'Nomer Pokok Sekolah Nasional',
    'type'         => 'text',
    'section'      => 'profile_sekolah',
    'settings'     => 'nspn_data',
));
// Alamat
$wp_customize->add_setting('address_data',array(
    'default'     => 'Jl Jend A Yani no. 77 Comal, Pemalang, Jawa Tengah',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('address_data',array(
    'label'        => 'Alamat',
    'type'         => 'text',
    'section'      => 'profile_sekolah',
    'settings'     => 'address_data',
));

// Nomer Telepon
$wp_customize->add_setting('telpon_data',array(
    'default'     => '',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('telpon_data',array(
    'label'        => 'Nomer Telpon',
    'type'         => 'text',
    'section'      => 'profile_sekolah',
    'settings'     => 'telpon_data',
));
// Alamat Email
$wp_customize->add_setting('email_data',array(
    'default'     => '',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'sanitize_email'
));
$wp_customize->add_control('email_data',array(
    'label'        => 'Alamat Email',
    'type'         => 'email',
    'section'      => 'profile_sekolah',
    'settings'     => 'email_data',
));
// WhatsApp
$wp_customize->add_setting('wa_data',array(
    'default'     => '+62-81532744804',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('wa_data',array(
    'label'        => 'WhatsApp',
	'description'  => 'awali dengan 62 bukan 0',
    'type'         => 'text',
    'section'      => 'profile_sekolah',
    'settings'     => 'wa_data',
));

// Facebook
$wp_customize->add_setting('facebook_data',array(
    'default'     => '',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'esc_url_raw'
));
$wp_customize->add_control('facebook_data',array(
    'label'        => 'Facebook',
    'type'         => 'url',
    'section'      => 'profile_sekolah',
    'settings'     => 'facebook_data',
	'input_attrs' => array(
        'placeholder' => __( 'https://...', 'mading' ),
    )
));
// Twitter
$wp_customize->add_setting('twitter_data',array(
    'default'     => '',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'esc_url_raw'
));
$wp_customize->add_control('twitter_data',array(
    'label'        => 'Twitter',
    'type'         => 'url',
    'section'      => 'profile_sekolah',
    'settings'     => 'twitter_data',
	'input_attrs' => array(
        'placeholder' => __( 'https://...', 'mading' ),
    )
));
// Instagram
$wp_customize->add_setting('instagram_data',array(
    'default'     => '',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'esc_url_raw'
));
$wp_customize->add_control('instagram_data',array(
    'label'       => 'Instagram',
    'type'        => 'url',
    'section'     => 'profile_sekolah',
    'settings'    => 'instagram_data',
	'input_attrs' => array(
        'placeholder' => __( 'https://...', 'mading' ),
    )
));
// Youtube
$wp_customize->add_setting('youtube_data',array(
    'default'     => '',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'esc_url_raw'
));
$wp_customize->add_control('youtube_data',array(
    'label'       => 'Youtube',
    'type'        => 'url',
    'section'     => 'profile_sekolah',
    'settings'    => 'youtube_data',
	'input_attrs' => array(
        'placeholder' => __( 'https://...', 'mading' ),
    )
));
	
	
$wp_customize->add_section('replace_text',array(
    'title'       => 'Replace Text',
    'description' => 'Gunakan untuk mengganti beberapa text default bawaan tema',
    'priority'    => 20,
    'panel'       => 'mading_profile',
));
// OK
$wp_customize->add_setting('re_hours',array(
    'default'     => 'waktu',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_hours',array(
    'label'        => 'Waktu',
	'description'  => 'Lokasi di top header',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_hours',
));
// OK
$wp_customize->add_setting('re_telp',array(
    'default'     => 'telp',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_telp',array(
    'label'        => 'Phone',
	'description'  => 'Lokasi di top header',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_telp',
));
// OK
$wp_customize->add_setting('re_imel',array(
    'default'     => 'email',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_imel',array(
    'label'        => 'Email',
	'description'  => 'Lokasi di top header',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_imel',
));
$wp_customize->add_setting('re_info',array(
    'default'     => 'Info Sekolah',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_info',array(
    'label'        => 'Info Sekolah',
	'description'  => 'Lokasi dibawah Slider di Beranda',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_info',
));
$wp_customize->add_setting('re_news',array(
    'default'     => 'Berita Terbaru',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_news',array(
    'label'        => 'Berita Terbaru',
	'description'  => 'Lokasi di daftar artikel terbaru',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_news',
));
$wp_customize->add_setting('re_editorial',array(
    'default'     => 'Editorial',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_editorial',array(
    'label'        => 'Editorial',
	'description'  => 'Lokasi pada foto kepala sekolah di Beranda',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_editorial',
));

$wp_customize->add_setting('re_kepsek',array(
    'default'     => 'Kepala Sekolah',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_kepsek',array(
    'label'        => 'Kepala Sekolah',
	'description'  => 'Lokasi pada foto kepala sekolah di Beranda',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_kepsek',
));
$wp_customize->add_setting('re_pengumuman',array(
    'default'     => 'Pengumuman',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_pengumuman',array(
    'label'        => 'Pengumuman',
	'description'  => 'Lokasi pada blok Agenda di Beranda',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_pengumuman',
));
$wp_customize->add_setting('re_blog',array(
    'default'     => 'Blog Guru',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_blog',array(
    'label'        => 'Blog Guru',
	'description'  => 'Lokasi pada foto blog guru di Beranda',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_blog',
));
$wp_customize->add_setting('re_fasilitas',array(
    'default'     => 'Fasilitas',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_fasilitas',array(
    'label'        => 'Fasilitas',
	'description'  => 'Lokasi pada Fasilitas sekolah di Beranda',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_fasilitas',
));
$wp_customize->add_setting('re_kegiatan',array(
    'default'     => 'Kegiatan',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_kegiatan',array(
    'label'        => 'Kegiatan',
	'description'  => 'Lokasi pada Kegiatan sekolah di Beranda',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_kegiatan',
));
$wp_customize->add_setting('re_more',array(
    'default'     => 'Read More',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_more',array(
    'label'        => 'Read More',
	'description'  => 'Lokasi pada Kegiatan sekolah di Beranda',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_more',
));
$wp_customize->add_setting('re_agenda',array(
    'default'     => 'Agenda Terbaru',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_agenda',array(
    'label'        => 'Agenda Terbaru',
	'description'  => 'Lokasi pada blok Agenda di Beranda',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_agenda',
));
$wp_customize->add_setting('re_noagenda',array(
    'default'     => 'Tidak ada Agenda baru dalam waktu dekat ini',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_noagenda',array(
    'label'        => 'Tidak Ada Agenda',
	'description'  => 'Lokasi pada blok Agenda di Beranda',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_noagenda',
));
$wp_customize->add_setting('re_quotes',array(
    'default'     => 'Quotes',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_quotes',array(
    'label'        => 'Quotes',
	'description'  => 'Lokasi pada blok Quotes di Beranda',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_quotes',
));
$wp_customize->add_setting('re_gurus',array(
    'default'     => 'Daftar Guru',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_gurus',array(
    'label'        => 'Daftar Guru',
	'description'  => 'Lokasi di halaman Arsip Guru / Ustdaz / Dosen',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_gurus',
));
$wp_customize->add_setting('re_video',array(
    'default'     => 'Video',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_video',array(
    'label'        => 'Video',
	'description'  => 'Lokasi pada Video sekolah di Beranda',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_video',
));
$wp_customize->add_setting('re_head',array(
    'default'     => '404, Halaman tidak ditemukan',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_head',array(
    'label'        => 'Judul 404',
	'description'  => 'Lokasi di halaman 404',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_head',
));
$wp_customize->add_setting('re_text',array(
    'default'     => 'Halaman ini tidak tersedia atau mungkin sudah kadaluarsa',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('re_text',array(
    'label'        => 'Text 404',
	'description'  => 'Lokasi di halaman 404',
    'type'         => 'text',
    'section'      => 'replace_text',
    'settings'     => 're_text',
));
$wp_customize->add_setting('copy_foot',array(
    'default'     => '',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('copy_foot',array(
    'label'        => 'Footer Copyright',
	'description'  => 'Mengganti text copyright pada footer website',
    'type'         => 'textarea',
    'section'      => 'replace_text',
    'settings'     => 'copy_foot',
));


$wp_customize->add_section('mading_runing',array(
    'title'       => 'Running Text',
    'description' => 'Tambahkan konten untuk running text, tag HTML diperbolehkan tetapi harap minimalkan agar tidak merusak tampilan, gunakan hanya<br/> &lt;strong&gt;<strong>huruf tebal</strong>&lt;/strong&gt;<br/>&lt;em&gt;<em>huruf miring</em>&lt;/em&gt;<br/>&lt;a href="https://.."&gt;<a href="#">link / tautan</a>&lt;/a&gt; <br/>Gunakan shortcode [spasi] untuk memisahkan info ',
    'priority'    => 30,
    'panel'       => 'mading_profile',
));
// Run
$wp_customize->add_setting('running_text',array(
    'default'     => 'Tema Mading dapat menampilkan informasi dalam text berjalan',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('running_text',array(
    'label'        => 'Isi running text',
    'type'         => 'textarea',
    'section'      => 'mading_runing',
    'settings'     => 'running_text',
));

// Layout Setting
$wp_customize->add_section('mading_layout',array(
    'title'       => 'Layout Setting',
    'description' => 'Pengaturan terkait dengan tampilan konten bawaan tema',
    'priority'    => 40,
    'panel'       => 'mading_profile',
));
// Foto Share
$wp_customize->add_setting( 'share_image', array(
    'default' => get_theme_file_uri('images/share.jpg'), // Add Default Image URL 
    'sanitize_callback' => 'esc_url_raw'
));
 
$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'share_image', array(
    'label' => 'Gambar Default Share',
	'description' => 'Atur sebuah gambar yang akan menjadi gambar default jika link di-share ke Facebook, Twitter, dan WhatsApp',
    'section' => 'mading_layout',
    'settings' => 'share_image',
    'button_labels' => array(// All These labels are optional
                    'select' => 'Pilih Foto',
                    'remove' => 'Hapus Foto',
                    'change' => 'Ganti Foto',
                    )
)));
// Thumbnail
$wp_customize->add_setting( 'madingthumb_image', array(
    'default' => get_theme_file_uri('images/mading.jpg'), // Add Default Image URL 
    'sanitize_callback' => 'esc_url_raw'
));
 
$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'madingthumb_image', array(
    'label' => 'Default Gambar Unggulan',
	'description' => 'Atur sebuah gambar yang akan menjadi gambar default jika tidak ada Gambar Unggulan, minimal 600x450 pixel',
    'section' => 'mading_layout',
    'settings' => 'madingthumb_image',
    'button_labels' => array(// All These labels are optional
                    'select' => 'Pilih Foto',
                    'remove' => 'Hapus Foto',
                    'change' => 'Ganti Foto',
                    )
)));
$wp_customize->add_setting('opacity_head',array(
    'default'     => 10,
	'sanitize_callback' => 'absint'
));
$wp_customize->add_control('opacity_head',array(
    'label'        => 'Menu Transparan',
    'type'         => 'number',
    'section'      => 'mading_layout',
    'settings'     => 'opacity_head',
	'input_attrs' => array(
        'min'     => 1,
		'max'     => 99,
    )
));
// Slide
$wp_customize->add_setting('slide_width',array(
    'default'     => 1200,
	'transport'   => 'postMessage',
	'sanitize_callback' => 'absint'
));
$wp_customize->add_control('slide_width',array(
    'label'        => 'Ganti Ukuran Slider',
	'description' => 'PENTING : Setelah ukuran baru tersimpan. WAJIB melakukan <a target="_blank" href="'. esc_url('https://ciuss.com/regenerate') .'">Re-generate Thumbnail</a> agar ukuran baru tersebut bekerja ke semua gambar.',
    'type'         => 'number',
    'section'      => 'mading_layout',
    'settings'     => 'slide_width',
));
$wp_customize->add_setting('slide_height',array(
    'default'     => 600,
	'transport'   => 'postMessage',
	'sanitize_callback' => 'absint'
));
$wp_customize->add_control('slide_height',array(
    'type'         => 'number',
    'section'      => 'mading_layout',
    'settings'     => 'slide_height',
));

$wp_customize->add_setting('slide_timer',array(
    'default'     => 6,
	'transport'   => 'postMessage',
	'sanitize_callback' => 'theme_slug_sanitize_select'
));
$wp_customize->add_control('slide_timer',array(
    'label'        => 'Durasi Pergantian Slide',
	'description'  => 'Efek perubahan bisa dilihat pada Slide ke halaman Beranda',
    'type'         => 'select',
	'choices'     => array(
		'3'      => __( '3 Detik', 'mading' ),
		'4'      => __( '4 Detik', 'mading' ),
		'5'      => __( '5 Detik', 'mading' ),
		'6'      => __( '6 Detik', 'mading' ),
		'7'      => __( '7 Detik', 'mading' ),
		'8'      => __( '8 Detik', 'mading' ),
		'9'      => __( '9 Detik', 'mading' ),
		'10'     => __( '10 Detik', 'mading' ),
	),
    'section'      => 'mading_layout',
    'settings'     => 'slide_timer',
));
$wp_customize->add_setting('opacity_agenda',array(
    'default'     => 75,
	'sanitize_callback' => 'absint'
));
$wp_customize->add_control('opacity_agenda',array(
    'label'        => 'Agenda Home Transparan',
    'type'         => 'number',
    'section'      => 'mading_layout',
    'settings'     => 'opacity_agenda',
	'input_attrs' => array(
        'min'     => 1,
		'max'     => 99,
    )
));
$wp_customize->add_setting( 'agenda_overlay', array(
    'default' => get_theme_file_uri('images/agenda.jpg'), // Add Default Image URL 
    'sanitize_callback' => 'esc_url_raw'
));
 
$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'agenda_overlay', array(
    'label' => 'Default Gambar Agenda',
	'description' => 'Atur sebuah gambar yang akan menjadi gambar default jika tidak ada latar Agenda, minimal 800x600 pixel',
    'section' => 'mading_layout',
    'settings' => 'agenda_overlay',
    'button_labels' => array(// All These labels are optional
                    'select' => 'Pilih Foto',
                    'remove' => 'Hapus Foto',
                    'change' => 'Ganti Foto',
                    )
)));


// WhatsApp Section
$wp_customize->add_section('wa_section',array(
    'title'       => 'Setting WhatsApp',
    'description' => 'Gunakan untuk mengganti text pesan WhatsApp bawaan tema',
    'priority'    => 80,
    'panel'       => 'mading_profile',
));

$wp_customize->add_setting('chat_sekolah',array(
    'default'     => 'Saya ingin informasi seputar sekolah...',
	'transport'   => 'postMessage',
	'sanitize_callback' => 'wp_kses_post'
));
$wp_customize->add_control('chat_sekolah',array(
    'label'        => 'Pesan Umum',
	'description'  => 'Ubah pesan default tombol WhatsApp utama',
    'type'         => 'text',
    'section'      => 'wa_section',
    'settings'     => 'chat_sekolah',
));

}
add_action( 'customize_register', 'mading_customize_register', 11 );


