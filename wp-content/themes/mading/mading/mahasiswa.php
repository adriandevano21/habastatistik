<?php 
    if (have_posts()): ?>
	        <div class=" madclear">
			
			    <div class="post_siswa">
				
				    <table class="mading_table">
					    <tr class="top_tab">
						    <td><?php echo esc_html_e('Nama', 'mading'); ?></td>
							<td><?php echo esc_html_e('NIM', 'mading'); ?></td>
							<td><?php echo esc_html_e('Jurusan', 'mading'); ?></td>
						</tr>
						
	                    <?php while (have_posts()): the_post(); ?>
						    <tr>
						        <td><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></td>
								<td><?php echo esc_html( $nisn ); ?></td>
								<td>
								    <?php 
					                    $terms = get_the_terms( $post->ID , 'fakultas' );
										if ( $terms != null ){
											foreach( $terms as $termfak ) {
												$term_link = get_term_link( $termfak, 'fakultas');
												echo '<a href="' . esc_url( $term_link ). '">' . esc_html( $termfak->name ) . '</a> ';
												unset($termfak); 
											} 
										} 
									?>
								</td>
					    	</tr>
						<?php endwhile; ?>
						
					</table>
					
				</div>
				
			</div>
        <?php 
	endif; 
?>