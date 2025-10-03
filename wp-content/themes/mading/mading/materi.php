<?php 
    if (have_posts()): 
	    ?>	
	
		<div class="madclear soal_kumpulan">
		    <?php 
				while (have_posts()): the_post(); 
				    global $post;
					$materi_soal = get_post_meta($post->ID, 'materi_soal', true);
					?>
					
					<div class="madclear soal_box">
					    <div class="per_materi">
							<div class="per_count">
								<?php
								    if (is_array($materi_soal)) { 
										$total_soal = count($materi_soal);
									    echo esc_html( $total_soal );
									}
								?>
							</div>
							<div class="per_span"><?php echo esc_html_e('SOAL', 'mading'); ?></div>
						</div>
						<div class="det_materi">
							<h4>
							    <a href="<?php the_permalink() ?>"><?php the_title(); ?></a>
							</h4>
							<div class="mading_artikel mading_mat">
							    <?php echo esc_html( smart_excerpt(get_the_excerpt(), 60) ); ?>
							</div>
							<div class="madclear kelas_mapel">
							    <?php
							        $terms = get_the_terms( $post->ID , 'mapel' );
							        if ( $terms != null ){
										foreach( $terms as $termmapel ) {
											$term_link = get_term_link( $termmapel, 'mapel');
											echo '<a class="det_mapel" href="' . esc_url( $term_link ) . '">' . esc_html( $termmapel->name ) . '</a> ';
											unset($termmapel); 
										} 
									} 
								?>
								<?php 
								    $terms = get_the_terms( $post->ID , 'tugas' );
									if ( $terms != null ){
										foreach( $terms as $termtugas ) {
											$term_link = get_term_link( $termtugas, 'tugas');
											echo '<a class="det_kelas" href="' . esc_url( $term_link ) . '">'. esc_html( $termtugas->name ).'</a>';
											unset($termtugas); 
										} 
									} 
								?> 
							    </div>
								<div class="mat_author madclear">
								    <div class="mat_by">
									    <?php echo esc_html_e('Dibuat : ', 'mading') . esc_html( get_the_time('j F Y H:i') ); ?><br/>
								    	<?php echo esc_html_e('oleh ', 'mading') . esc_html( get_the_author() ); ?>
									</div>
									<div class="mat_avatar">
								    	<?php if (get_the_author_meta( 'user_meta_image' )) { ?>
								    	    <img src="<?php echo esc_url( get_the_author_meta( 'user_meta_image' ) ); ?>"/>
								    	<?php } else { ?>
								    	    <?php echo esc_html( get_avatar( get_the_author_meta( 'ID' ) , 40 ) ); ?>
								    	<?php } ?>
									</div>
								</div>
						    </div>
						</div>
						<?php 
					endwhile; 
				?>
				
		</div>
			
		<?php  
    endif; 
	wp_reset_query(); 
	
?>