    	<div class="four_block">
		    <div class="four_in">
	            <div class="title_four re_kegiatan"><?php mading_re_kegiatan(); ?></div>
		    	<div class="four_con kegiatan">
		        	<?php // query
					    if ( get_theme_mod('sekolah_type') != "akademi" ) {
							$extra = 'ekskul';
						} else {
							$extra = 'ukm';
						}
			        	$args = array(
			               'post_type' => $extra, 
			               'posts_per_page' => 3, 
						   'orderby' => 'rand',
		                );
		                query_posts($args);
					
				    	$pecount = 0;
				    	if (have_posts()) {
				        	while (have_posts()): the_post(); 
					    	$pecount++;
						
					    	if ( $pecount == 1 ) { ?>
						        <div class="four_first">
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
						    		<div class="first_layer">
							    	    <div class="first_pub"><span class="post-date re_kegiatan"><?php mading_re_kegiatan(); ?></span></div>
						    		    <h3><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h3>
							    	</div>
					    		</div>
					    	<?php } else { ?>
						        <div class="four_next madclear">
				    		    	<?php if (has_post_thumbnail()) { ?>
					    	        	<a href="<?php the_permalink() ?>" class="fsmall">
				    				    	<?php the_post_thumbnail('small'); ?>
					    		    	</a>
					    	    	<?php } else { ?>
					    		    	<a href="<?php the_permalink() ?>" class="fsmall">
			    	        		        <?php if ( get_theme_mod('madingthumb_image') != "" ) {
												$mini = attachment_url_to_postid( get_theme_mod('madingthumb_image'));
												$showmini = wp_get_attachment_image_url( $mini, 'small' );
												echo '<img src="'. esc_url( $showmini ) .'"/>';
											} else {
			    	        		            echo '<img src="'. esc_url( get_template_directory_uri() ).'/images/small.jpg"/>';
											} ?>
			        	    	    	</a>
						         	<?php } ?>
						    		<div class="next_layer">
							    	    <div class="next_pub"><span class="post-date re_kegiatan"><?php mading_re_kegiatan(); ?></span></div>
							    	    <h3><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h3>
						    		</div>
						    	</div>
					    	<?php }
						
					    	endwhile;
							?>
							
							<div class="four_bottom madclear">
							    <a href="<?php echo esc_url( get_post_type_archive_link( $extra ) ); ?>"><span class="re_more"><?php mading_re_more(); ?></span></a>
						    </div>
							
						<?php	
			        	} 
					
			    		wp_reset_query(); 
			    	?>
		    	</div>
	    	</div>
    	</div>
    