<?php
            $args = array(
			    'post_type' => 'prestasi', 
			    'posts_per_page' => 3, 
				'post__not_in' => array($post->ID), 
				'orderby' => 'rand',
			);
		    query_posts($args);
			?>
					
			<div class="madclear">
				<h3 class="mading_heads"><?php echo esc_html_e('Prestasi Lain', 'mading'); ?></h3>
			</div>
			
			<div class="madclear">
				<?php 
			    if (have_posts()):
	                while (have_posts()): the_post();
                    $peraih = get_post_meta($post->ID, '_peraih', true);						
				    ?>
				    
		    		<div class="post_related">
					    <div class="post_listing">
					        <div class="rel_featured">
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
							<div class="rel_overlay">
							    <span>
							    	<?php 
									    if ( $peraih != "" ) {
											esc_html_e( 'Diraih oleh : ', 'mading' ); 
											echo esc_html( $peraih ); 
										}
									?>
								</span>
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