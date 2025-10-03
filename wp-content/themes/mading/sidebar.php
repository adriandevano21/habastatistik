<div class="mading_secondary">
    <div class="secondary_content">
    	<?php if ( is_active_sidebar( 'sidebar-1' ) ) { ?>
        	<?php dynamic_sidebar( 'sidebar-1' ); ?>
    	<?php } else { ?>
	    	<div id="recentposts_thumbnail-3" class="widget_recentposts_thumbnail widget">
                <label>
	            	<?php echo esc_html_e('Silahkan tambahkan Widget untuk ditampilkan di bagian ini. Login dan tambahkan Widget di Dasbor > Tampilan > Widget atau melalui menu Tampilan > Sesuaikan > Widgets', 'mading'); ?>
	         	</label>
        	</div>
		<?php } ?>
	</div>
</div>