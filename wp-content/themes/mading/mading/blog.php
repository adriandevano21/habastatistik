<?php 
    $pagemad = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
	$curauth = (isset($_GET['author_name'])) ? get_user_by('slug', $author_name) : get_userdata(intval($author));
	query_posts( array( 
		'post_type' => 'blog', 
		'paged' => $pagemad, 
		'author' => $curauth->ID,
		) 
	);
    if (have_posts()):
	    while (have_posts()): the_post(); ?>
		
		    <div class="post_loop madclear">
			    <div class="post_in madclear">
				
				    <div class="post_inthumb">
					
				    	<a href="<?php the_permalink() ?>">
						    <?php // Featured Image
							    if (has_post_thumbnail()) { 
									the_post_thumbnail('news'); 
								} else {
									if ( get_theme_mod('madingthumb_image') != "" ) {
							            echo '<img src="'. esc_url( get_theme_mod('madingthumb_image') ).'" />';	
									} else {
										echo '<img src="'. esc_url( get_theme_file_uri('images/mading.jpg') ).'" />';
									}
								}
							?>
						</a>
						
					</div>
				
				    <div class="post_inmeta madclear">
					    <div class="post_inpublish"><i class="fa fa-clock-o"></i> <?php echo esc_html_e( 'Diterbitkan : ', 'mading') . esc_html( get_the_time('l, j M Y') ); ?></div>
						<h2><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h2>
			        	<div class="post_inpublish"><?php echo esc_html_e('Ditulis oleh ', 'mading') . esc_html( get_the_author() ); ?></div>
						<div class="post_inexcerpt">
			            	<?php echo esc_html( smart_excerpt(get_the_excerpt(), 30) ); ?>
			        	</div>
			    	</div>
					
				</div>
				
			</div>
			
		<?php endwhile; 
    endif; 
	
	wp_reset_query(); 
?>