<?php get_header();
    if (have_posts()):
		while (have_posts()): the_post(); 
		?>
		
		<div class="mading_bread">
	    	<div class="bread_inner mad_container">
	            <?php dimox_breadcrumbs(); ?>
        	</div>
    	</div>
		
		<section class="mad_single">
	        <div class="mad_container">
			    
			    <div class="mad_konten madclear">
				
				    <div class="mading_primary">
					    <div class="primary_content">
						    
							<div class="primary_little">
							    <?php get_template_part('single/share'); ?>
							</div>
							
							<div class="primary_big">
						    	<h1 class="mading_heading"><?php the_title(); ?></h1>
				                <div class="after_title">
								    <?php echo esc_html(get_the_time('l, j F Y') ); ?>
									<span><?php echo esc_html_e('Oleh : ', 'mading'); the_author(); ?></span>
						        </div>
							
					    		<div class="mading_featured">
								<?php // Featured Image
							    if (has_post_thumbnail()) { 
									the_post_thumbnail('full'); 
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
							
						    	<div class="mading_article no_post madclear">
							        <?php the_content(); ?>
						    	</div>
								
								<div class="madrel madclear">
						        	<?php post_another_editorials(); ?>
								</div>
								
						    	<?php
						        	if (comments_open()): 
							    	?>
									<div class="mading__post madclear">
										<div class="have_comment">
										    <h4 class="comment_heads">
										        <?php echo esc_html( comments_number() ); ?>
									        </h4>
										</div>
									</div>
									<div class="mading__post">
									    <?php echo esc_html( comments_template() ); ?>
							    	</div>
							    	<?php
							    	endif;
						    	?>
							</div>
							
						</div>
					</div>
					
                    <?php get_sidebar(); ?>
					
				</div>
				
			</div>
		</section>
		
		<?php 
		endwhile; 
	    endif; 
	?>
	
<?php get_footer(); ?>