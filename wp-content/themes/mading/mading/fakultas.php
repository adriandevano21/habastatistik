<?php 
    $termfak = get_term_by( 'slug', get_query_var( 'term' ), get_query_var( 'taxonomy' ) );
	$slu = $termfak->slug;
	$pagemad = ( get_query_var ('paged') ) ? get_query_var('paged') : 1 ;
    query_posts( array(  
	    'showposts' => 1000,
		'paged' => $pagemad,
		'order' => 'ASC',
		'orderby' => 'title',
		'tax_query' => array(
		    array(
			'taxonomy' => 'fakultas',
			'terms' => $slu,
			'field' => 'slug'
			)
		)
	));

    if (have_posts()): ?>
	        <div class=" madclear">
			
			    <div class="post_siswa">
				
				    <table class="mading_table">
					    <tr class="top_tab">
						    <td class="jum"><?php echo esc_html_e('No', 'mading'); ?></td>
						    <td><?php echo esc_html_e('Nama', 'mading'); ?></td>
							<td><?php echo esc_html_e('NIK', 'mading'); ?></td>
						</tr>
						
	                    <?php 
						    $jumlah = 0;
						    while (have_posts()): the_post(); 
						    global $post;
							$nisn = get_post_meta($post->ID, '_nisn', true);
							$jumlah++;
							?>
						    <tr>
							    <td class="jum"><?php echo esc_html( $jumlah ); ?></a></td>
						        <td><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></td>
								<td><?php echo esc_html( $nisn ); ?></td>
					    	</tr>
						<?php endwhile; ?>
						
					</table>
					
				</div>
				
			</div>
        <?php 
	endif; 
	wp_reset_query(); 
?>