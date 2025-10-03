<div class="mad_container">
    <div class="gal_vidblock">
		<div class="gal_invid madclear">
		    <div class="title_guru re_video"><?php mading_re_video(); ?></div>
		    <?php // query
			    $args = array(
		    		'post_type' => 'video', 
			        'posts_per_page' => 4, 
		        );
		        query_posts($args);
					
				if (have_posts()) {
				    while (have_posts()): the_post(); 
					$vidembed = get_post_meta($post->ID, '_vidembed', true);
					?>
					<div class="video_box">
				    	<div class="video_boxin">
						    <iframe class="single_novid" width="100%" height="200" src="<?php echo esc_url( 'https://www.youtube.com/embed/'. rawurlencode( $vidembed ) .'' ); ?>" frameborder="0" allowfullscreen></iframe>
						</div>
					 </div>
					 <?php
					 endwhile;	
			    }
				wp_reset_query();
			?>
		</div>
	</div>
</div>