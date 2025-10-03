<?php 
    $termtype = get_term_by( 'slug', get_query_var( 'term' ), get_query_var( 'taxonomy' ) );
	$slu = $termtype->slug;
	$pagemad = ( get_query_var ('paged') ) ? get_query_var('paged') : 1 ;
    query_posts( array(  
		'paged' => $pagemad,
		'order' => 'ASC',
		'tax_query' => array(
		    array(
			'taxonomy' => 'type-file',
			'terms' => $slu,
			'field' => 'slug'
			)
		)
	));
    if (have_posts()): ?>	
	
		<div class=" madclear">
		
			<table class="mading_table">
			    <tr class="top_tab">
				    <td><h3><?php echo esc_html_e('Keterangan File', 'mading'); ?></h3></td>
					<td width="80" class="tdcol"><?php echo esc_html_e('Download', 'mading'); ?></td>
				</tr>
				
				<?php 
				    while (have_posts()): the_post(); 
					    global $post;
						$strFile = get_post_meta($post -> ID, $key = 'podcast_file', true);
						$sizeFile = get_post_meta($post -> ID, $key = 'size_file', true);
						?>
						
						<tr>
						    <td class="tdrow">
							    <div><strong><?php the_title(); ?></strong></div>
								<p>
								<?php 
								    $terms = get_the_terms( $post->ID , 'type-file' );
									if ( $terms != null ){
										esc_html_e('Type : ', 'mading');
										foreach( $terms as $termtype ) {
											$term_link = get_term_link( $termtype, 'type-file');
											echo '<span>'. esc_html( $termtype->name ) .'</span>';
											unset($termtype); 
										} 
									} 
									$terms = get_the_terms( $post->ID , 'cat-download' );
							        if ( $terms != null ){
										esc_html_e(' - Kategori : ', 'mading');
										foreach( $terms as $termcat ) {
											$term_link = get_term_link( $termcat, 'cat-download');
											echo '<a href="' . esc_url( $term_link ) . '">' . esc_html( $termcat->name ) . '</a> ';
											unset($termcat); 
										} 
									} 
								?>
								</p>
								<p><?php the_content(); ?></p>
							</td>
							<td class="tdcol"> 
							    <a download="<?php echo esc_attr( $strFile ); ?>" href="<?php echo esc_url( $strFile ); ?>"><?php echo esc_html_e('Download', 'mading'); ?></a><br/>
			                    <?php if ( $sizeFile != null ){ ?>
							    	<span class="size"><?php echo esc_html_e('Size : ', 'mading'); ?><?php echo esc_html( $sizeFile ); ?></span>
							    <?php } ?>
							</td>
						</tr>
						
						<?php 
					endwhile; 
				?>
				
			</table>
				
		</div>
			
		<?php  
    endif; 
	get_template_part('mading/pagination'); 
	wp_reset_query(); 
	
?>