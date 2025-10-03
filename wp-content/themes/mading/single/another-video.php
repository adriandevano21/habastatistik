<?php
            $args = array(
			    'post_type' => 'video', 
			    'posts_per_page' => 3, 
				'post__not_in' => array($post->ID), 
				'orderby' => 'rand',
			);
		    query_posts($args); ?>
					
			<div class="madclear">
				<h3 class="mading_heads"><?php echo esc_html_e( 'Video Lainnya', 'mading' ); ?></h3>
			</div>
				
			<div class="madclear">
				<?php 
			    if (have_posts()):
	                while (have_posts()): the_post(); 			
					$vidembed = get_post_meta($post->ID, '_vidembed', true); 
				    ?>
				    
		    		<div class="post_related">
					    <div class="post_listing">
					        <div class="rel_featured">
						    	<iframe width="100%" height="160" src="<?php echo esc_url( 'https://www.youtube.com/embed/'. rawurlencode( $vidembed ) .'' ); ?>" frameborder="0" allowfullscreen></iframe>
							</div>
							<div class="rel_overlay">
			    	            <h4><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h4>
						    </div>
						</div>
					</div>

					<?php
					endwhile; 
				endif;
				?>
				
			</div>
			
			<?php wp_reset_query(); ?>