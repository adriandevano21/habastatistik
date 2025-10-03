<?php 
/**
 * Template Name: Laman Fullwidth
 */ 
 
get_header();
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
				
				    <div class="mading_primary full_primary">
					    <div class="primary_content">
						    
							<div class="primary_little">
							    <?php get_template_part('single/share'); ?>
							</div>
							
							<div class="primary_big">
						    	<h1 class="mading_heading"><?php the_title(); ?></h1>
							
					    		<?php 
							        if (has_post_thumbnail()) {
								    	echo '<div class="mading_featured">'.get_the_post_thumbnail($post->ID, 'full').'</div>'; 
							    	}
						    	?>
							
						    	<div class="mading_article madclear">
							        <?php the_content(); ?>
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
					
				</div>
				
			</div>
		</section>
		
		<?php 
		endwhile; 
	    endif; 
	?>
	
<?php get_footer(); ?>