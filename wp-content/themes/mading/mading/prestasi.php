<div class="post_loop madclear">
    <?php 
        if (have_posts()):
	        while (have_posts()): the_post(); 
	    	global $post;
	    	$peraih = get_post_meta($post->ID, '_peraih', true);
	    	?>
		
		        <div class="post_in madclear">
				    <div class="post_inthumb">
				    	<div class="img_link">
				        	<?php // Featured Image
							    if (has_post_thumbnail()) { 
									the_post_thumbnail('news'); 
								} else {
									if ( get_theme_mod('madingthumb_image') != "" ) {
										$normal = attachment_url_to_postid( get_theme_mod('madingthumb_image'));
										$shownormal = wp_get_attachment_image_url( $normal, 'news' );
										echo '<img src="'. esc_url( $shownormal ) .'"/>';
									} else {
			    	        		    echo '<img src="'. esc_url( get_template_directory_uri() ).'/images/mading.jpg"/>';
									}
								}
							?>
						</div>
						<div class="loop_bottom">
						    <div class="loop_publish"><?php echo esc_html_e( 'PRESTASI', 'mading' ); ?></div>
				        	<h2><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h2>
							<?php if ( $peraih !="" ) { ?>
						    	<div class="loop_publish"><?php echo esc_html_e( 'Diraih oleh : ', 'mading' ) . esc_html($peraih); ?></div>
			            	<?php } ?>
							<div class="post_inexcerpt">
			                 	<?php echo esc_html( smart_excerpt(get_the_excerpt(), 20) ); ?>
			            	</div>
						</div>
			    	</div>
				</div>
				
	    	<?php endwhile; 
        endif; 
    ?>
</div>