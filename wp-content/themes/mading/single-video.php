<?php get_header();
    if (have_posts()):
		while (have_posts()): the_post(); 
		$vidembed = get_post_meta($post->ID, '_vidembed', true);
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
							
					    		<iframe class="single_novid" width="100%" height="400" src="<?php echo esc_url( 'https://www.youtube.com/embed/'. rawurlencode( $vidembed ) .'' ); ?>" frameborder="0" allowfullscreen></iframe>
							
						    	<div class="mading_article no_post madclear">
							        <?php the_content(); ?>
						    	</div>
								
								<div class="madrel madclear">
						        	<?php post_another_video(); ?>
								</div>
								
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