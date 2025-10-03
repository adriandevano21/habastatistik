<?php 

    if (have_posts()):
	    while (have_posts()): the_post(); ?>
		
		    <div class="mading_quotes madclear">
					<div class="text_quotes">
			        	<?php echo esc_html( smart_excerpt(get_the_excerpt(), 200) ); ?>
			    	</div>
					<div class="people_quotes"><?php the_title(); ?></div>
			</div>
			
		<?php endwhile; 
    endif; 
?>
