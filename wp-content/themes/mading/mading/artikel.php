<div class="post_loop madclear">
    <?php 
        if (have_posts()):
	        while (have_posts()): the_post(); 
			?>
		
			    <div class="post_in madclear">
				    <div class="post_inthumb">
				    	<div class="img_link">
						    <?php // Featured Image
							    if (has_post_thumbnail()) { 
									the_post_thumbnail('news'); 
								} else {
									if ( get_theme_mod('madingthumb_image') != "" ) {
							            echo '<img src="'. esc_url( get_theme_mod('madingthumb_image') ).'" />';	
									} else {
										echo '<img src="'. esc_html( get_theme_file_uri('images/mading.jpg') ).'" />';
									}
								}
							?>
							<div class="post-category"><?php the_category(' '); ?></div>
						</div>
						<div class="loop_bottom">
						    <div class="loop_publish"><i class="fa fa-clock-o"></i> <?php echo esc_html( get_the_time('j F Y') ); ?></div>
				        	<h2><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h2>
							<div class="loop_publish"><?php echo 'Oleh : '. esc_html( get_the_author() ); ?></div>
			            	<div class="post_inexcerpt">
			                 	<?php echo esc_html( smart_excerpt(get_the_excerpt(), 20) ); ?>
			            	</div>
						</div>
			    	</div>
				</div>
				
			<?php 
			endwhile; 
        endif; 
	?>
</div>
