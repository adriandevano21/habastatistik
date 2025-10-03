<?php
/**
 * Jika pengguna mengganti WordPress ke versi lebih rendah.
 * Kembalikan tema ke default theme.
 */
function mading_switch_theme() {
	switch_theme( WP_DEFAULT_THEME, WP_DEFAULT_THEME );
	unset( $_GET['activated'] );
	add_action( 'admin_notices', 'mading_upgrade_notice' );
}
add_action( 'after_switch_theme', 'mading_switch_theme' );

function mading_upgrade_notice() {
	$message = sprintf( 
	    /* translators: %s: WordPress version. */
	    __( 'WP mading butuh setidaknya WordPress version 5.5. WordPress yang kamu pakai adalah versi %s. Upgrade lebih dulu baru coba pasang tema WP mading.', 'mading' ), $GLOBALS['wp_version'] 
	);
	printf( '<div class="error"><p>%s</p></div>', esc_html( $message ) );
}

function mading_customize() {
	wp_die( sprintf( 
	    /* translators: %s: WordPress version. */
	    esc_html( 'WP mading butuh setidaknya WordPress version 5.5. WordPress yang kamu pakai adalah versi %s. Upgrade lebih dulu baru coba pasang tema WP mading.', 'mading' ), esc_html( $GLOBALS['wp_version'] ) 
		), '', array(
		'back_link' => true,
	) );
}
add_action( 'load-customize.php', 'mading_customize' );

function mading_preview() {
	if ( isset( $_GET['preview'] ) ) {
		wp_die( sprintf( 
		    /* translators: %s: WordPress version. */
	    	esc_html( 'WP mading butuh setidaknya WordPress version 5.5. WordPress yang kamu pakai adalah versi %s. Upgrade lebih dulu baru coba pasang tema WP mading.', 'mading' ), esc_html( $GLOBALS['wp_version'] ) ) 
		);
	}
}
add_action( 'template_redirect', 'mading_preview' );

function mading_need_plugin(){
        $user = wp_get_current_user();
		if ( in_array( 'administrator', (array) $user->roles ) ) {
			if ( ! is_plugin_active( 'mading-plus/mading-addons.php' ) ) {
				echo '<div class="notice notice-error"><p>';
				echo sprintf('%s <a href="https://comprowp.com/dashboard/" target="__blank">%s</a><br/> %s', __('Tema ini membutuhkan plugin Mading Extention. Silahkan download di ', 'mading'), __('Member Area', 'mading'), __('Instal lalu aktifkan Lisensi untuk mengaktifkan fitur khusus', 'mading'));
				echo '</p></div>';
			}
		}
}
add_action('admin_notices', 'mading_need_plugin');