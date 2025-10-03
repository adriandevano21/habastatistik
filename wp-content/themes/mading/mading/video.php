<div class="post_loop madclear">
    <?php 
        if (have_posts()):
	        while (have_posts()): the_post(); 
			$vidembed = get_post_meta($post->ID, '_vidembed', true); 
			?>
		
			    <div class="post_in post_in_slider madclear">
				    <div class="post_inthumb">
				    	<div class="youtube_frame">
						    <iframe src="<?php echo esc_url( 'https://www.youtube.com/embed/'. rawurlencode( $vidembed ) .'' ); ?>" frameborder="0" allowfullscreen></iframe>
						</div>
						<div class="vid_bottom">
				        	<h2><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h2>
			            </div>
			    	</div>
				</div>
				
			<?php 
			endwhile; 
        endif; 
	?>
</div>
