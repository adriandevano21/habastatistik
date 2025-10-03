<?php get_header(); ?>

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
				        <div class="mading_container">
						    <div class="result_list">
					            <div class="down_table">
								    <?php
								    	if (have_posts()):
										?>
										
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
													    	<div><h1 class="mading_heading"><?php the_title(); ?></h1></div>
															<p>
														    	<?php 
															    	$terms = get_the_terms( $post->ID , 'type-file' );
																	if ( $terms != null ){
																		esc_html_e('Type : ', 'mading');
																		foreach( $terms as $termtype ) {
																			$term_link = get_term_link( $termtype, 'type-file');
																			echo '<span>' . esc_html( $termtype->name ) . '</span>';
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
													    	<a download="<?php echo esc_attr( $strFile ); ?>" href="<?php echo esc_attr( $strFile ); ?>"><?php echo esc_html_e('Download', 'mading'); ?></a><br/>
															<?php if ( $sizeFile != null ){ ?>
														    	<span class="size"><?php echo esc_html_e('Size : ', 'mading'); ?><?php echo esc_attr( $sizeFile ); ?></span>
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
									?>
								</div>
					    	</div>
			            </div>
					</div>
				</div>
				
				<div class="mading_secondary">
			    	<div class="secondary_content">
				    	<div class="before_table madclear">
						    	<div class="search_something">
							    	
									<div class="some_input madclear">
								    	<input type="text" name="keyword" placeholder="<?php echo esc_attr_e( 'Cari file...', 'mading'); ?>" id="keyword" onkeyup="fetch()"></input>
									</div>
									
									<div class="some_result" id="datafetch"><span class="se_down"><?php echo esc_html_e( 'Hasil pencarian akan ditampilkan disini', 'mading'); ?></span></div>
									
									<div class="some_cat madclear">
								    	<div class="head_cat"><?php echo esc_html_e('Kategori Download', 'mading'); ?></div>
										<?php 
									    	$taxcat = 'cat-download';
											$args =  array(
										    	'hide_empty' => true,
												'orderby'    => 'name',
												'order'      => 'ASC'
											);
											$terms = get_terms( $taxcat , $args );
											foreach( $terms as $termcat ) {
												echo '<div class="cat_term madclear"><a href="' . esc_url( $term_link ) . '">'. esc_html( $termcat->name ) . ' <span>' . esc_html( $termcat->count ) . ' File</span></a></div>';
											}
										?>
									</div>
								</div>
								
							</div>
			    	</div>
				</div>
			
				
		    </div>
		
		</div>
	</section>
	
<?php get_footer(); ?>