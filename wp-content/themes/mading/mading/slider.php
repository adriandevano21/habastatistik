<div class="post_loop madclear">
    <?php 
        if (have_posts()):
	        while (have_posts()): the_post(); 
			?>
		
			    <div class="post_in post_in_slider madclear">
				    <div class="post_inthumb">
				    	<div class="img_slider">
						    <?php // Featured Image
							    if (has_post_thumbnail()) { 
									the_post_thumbnail('slider'); 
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
				        	<h2><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h2>
			            </div>
			    	</div>
				</div>
				
			<?php 
			endwhile; 
        endif; 
	?>
</div>
