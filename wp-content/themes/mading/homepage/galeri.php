    <div class="gal_block">
		<div class="gal_in madclear">
		    <?php // query
			    $args = array(
		    		'post_type' => 'galeri', 
			        'posts_per_page' => 8, 
		        );
		        query_posts($args);
					
				if (have_posts()) {
				    while (have_posts()): the_post(); 
					?>
					<div class="gal_box">
				    	<?php if (has_post_thumbnail()) { ?>
					    	<a href="<?php the_permalink() ?>">
						    	<?php the_post_thumbnail('news'); ?>
				    		</a>
				    	<?php } else { ?>
					     	<a href="<?php the_permalink() ?>">
			    	        	<?php if ( get_theme_mod('madingthumb_image') != "" ) {
									$normal = attachment_url_to_postid( get_theme_mod('madingthumb_image'));
									$shownormal = wp_get_attachment_image_url( $normal, 'news' );
									echo '<img src="'. esc_url( $shownormal ) .'"/>';
								} else {
			    	        		echo '<img src="'. esc_url( get_template_directory_uri() ).'/images/mading.jpg"/>';
								} ?>
			            	</a>
					    <?php } ?>
						<div class="gal_meta">
						    <div class="gal_layer">
						        <div class="gal_time"><span class="post-date"><?php echo esc_html_e( 'Terbit :', 'mading'); ?></span> <?php echo esc_html( get_the_time('j F Y') ); ?></div>
						        <h4><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h4>
							</div>
						</div>
					 </div>
					 <?php
					 endwhile;	
			    }
				wp_reset_query();
			?>
		</div>
	</div>
    