<div class="post_loop madclear">
    <?php 
        if (have_posts()):
	        while (have_posts()): the_post(); 
		        global $post;
		    	?>
		
		        <div class="loop_guru">
				    <div class="post_inguru">
						<?php // Featured Image
							if (has_post_thumbnail()) { 
								the_post_thumbnail('photo'); 
							} else {
								echo '<img src="'. esc_url( get_theme_file_uri('images/photo.jpg') ).'" />';
							}
						?>
						<div class="guru_fullname">
						    <a href="<?php the_permalink() ?>"><?php the_title(); ?></a>
			                <?php
							        $terms = get_the_terms( $post->ID , 'jab' );
							        if ( $terms != null ){
										foreach( $terms as $termjab ) {
											$term_link = get_term_link( $termjab, 'jab');
											echo '<div class="jab">' . esc_html( $termjab->name ) . '</div> ';
											unset($termjab); 
										} 
									} 
							?>
						</div>
					</div>
				</div>
			
	    	<?php 
			endwhile; 
		endif; 
	?>
</div>