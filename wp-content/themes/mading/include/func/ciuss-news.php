<?php

    function wpc_dashboard_widgets() {
    	global $wp_meta_boxes;
	    	unset(
		    	$wp_meta_boxes['dashboard']['side']['core']['dashboard_plugins'],
				$wp_meta_boxes['dashboard']['side']['core']['dashboard_secondary'],
				$wp_meta_boxes['dashboard']['side']['core']['dashboard_primary']
				);
				
				add_meta_box( 'id', 'Berita dari Ciuss.Com', 'dashboard_custom_feed_output', 'dashboard', 'normal', 'high' );
		}
			
	function dashboard_custom_feed_output() {
	    echo '<div class="rss-widget">
                <div class="rss-box"><a target="_blank" href="'. esc_url( 'https://ciuss.com/news' ) .'"><img class="rss-image" src="https://ciuss.com/wp-content/themes/ciuss/images/ciuss.jpg" /></a></div>';
				
				    wp_widget_rss_output(array(
			        	'url' => esc_url('https://ciuss.com/feed'),
			        	'items' => 3,
			        	'show_summary' => 0,
			        	'show_author' => 0,
			        	'show_date' => 1)
			    	);
			$current_user = wp_get_current_user();	
			
	    echo '<div class="rss-footer">';
		echo 'Support Pengguna, silahkan ';
		echo '<a class="rss-web" target="_blank" href="https://web.whatsapp.com/send?phone=6281532744804&text=Halo, Saya '. esc_html( $current_user->display_name ) .' dari '. esc_html( get_site_url() ).' ingin bertanya seputar tema Mading...">Tanya Ciuss?</a>';
		echo '<a class="rss-mob" target="_blank" href="https://api.whatsapp.com/send?phone=6281532744804&text=Halo, Saya '. esc_html( $current_user->display_name ) .' dari '. esc_html( get_site_url() ).' ingin bertanya seputar tema Mading...">Tanya Ciuss?</a>';
		echo '</div></div>';
		}
		
	add_action('wp_dashboard_setup', 'wpc_dashboard_widgets');