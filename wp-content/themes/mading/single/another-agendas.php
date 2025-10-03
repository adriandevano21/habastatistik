<?php
            $args = array(
			    'post_type' => 'agenda', 
			    'posts_per_page' => 3, 
				'post__not_in' => array($post->ID), 
				'meta_key' => '_minus',
		        'meta_query' => array(
		         	array(
			    	'key' => '_minus',
			     	'compare' => '>='
			    	)
		    	),
		        'orderby' => 'meta_value',
		        'order' => 'DESC'
			);
		    query_posts($args);?>
					
			<div class="madclear">
				<h3 class="mading_heads"><?php echo esc_html_e( 'Agenda Lainnya', 'mading' ); ?></h3>
			</div>
			
			<div class="madclear">
			<?php 
			    if (have_posts()):
	                while (have_posts()): the_post(); 
                        global $post;
	                    $minus = strtotime(get_post_meta($post->ID, '_tevent', true));
	                    $tevent = get_post_meta($post->ID, '_tevent', true);
	                    $jam = get_post_meta($post->ID, '_jam', true);
	             	    $lokasi = get_post_meta($post->ID, '_lokasi', true);
	               	    $roomaps = get_post_meta($post->ID, '_roomaps', true);
	               	    $dday = strtotime(date_i18n('d-m-Y H:i'));
		            	$end = get_post_meta($post->ID, '_tevent', true).' '.get_post_meta($post->ID, '_jam', true);
		            	$exp = strtotime(date_i18n($end));
		            	$sisa = $exp-$dday;				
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
							    <span><i class="fa fa-clock-o"></i> <?php if ( $sisa < 0 ) { ?>
						        <span><?php echo esc_html_e( 'Acara ini sudah lewat', 'mading' ); ?></span>
							<?php } else { ?>
							    <span><?php echo esc_html(date_i18n('D, d M Y', strtotime($tevent))).' - '.esc_html($jam); ?></span>
							<?php } ?></span>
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