<?php 
    if (have_posts()): ?>
	        <div class=" madclear">
				
				    <table class="mading_table">
					    <tr class="top_tab">
						    <td><?php echo esc_html_e( 'Nama', 'mading'); ?></td>
							<td><?php echo esc_html_e( 'NIK', 'mading'); ?></td>
							<td><?php echo esc_html_e( 'Kelas', 'mading'); ?></td>
						</tr>
						
	                    <?php while (have_posts()): the_post(); 
						    global $post;
							$nisn = get_post_meta($post->ID, '_nisn', true);
							?>
						    <tr>
						        <td><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></td>
								<td><?php echo esc_html( $nisn ); ?></td>
								<td>
								    <?php 
					                    $terms = get_the_terms( $post->ID , 'kelas' );
										if ( $terms != null ){
											foreach( $terms as $termkelas ) {
												$term_link = get_term_link( $termkelas, 'kelas');
												echo '<a href="' . esc_url( $term_link ) . '">' . esc_html( $termkelas->name ) . '</a> ';
												unset($termkelas); 
											} 
										} 
									?>
								</td>
					    	</tr>
						<?php endwhile; ?>
						
					</table>
					
				
			</div>
        <?php 
	endif; 
?>