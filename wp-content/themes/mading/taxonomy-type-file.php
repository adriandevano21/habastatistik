<?php get_header(); ?>

    <div class="mading_bread">
		<div class="bread_inner mad_container">
	        <?php dimox_breadcrumbs(); ?>
    	</div>
	</div>
	
	<section class="mad_single down_only">
	    <div class="mad_container">
		    <?php
			    $termtaxtype = get_term_by( 'slug', get_query_var( 'term' ), get_query_var( 'taxonomy' ) );
			?>
		    <h1 class="mading_heading"><?php echo esc_html_e( 'Download : ', 'mading' ) . esc_html( $termtaxtype->name ); ?></h1>
			<div class="mad_konten madclear">
			    
		    	<div class="mading_primary">
					<div class="primary_content">
				    	<div class="mading_container">
							<div class="result_list">
					        	<div class="down_table">
						        	<?php get_template_part('mading/type-file'); ?>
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
									    	$taxonomy = 'cat-download';
											$args =  array(
										    	'hide_empty' => true,
												'orderby'    => 'name',
												'order'      => 'ASC'
											);
											$terms = get_terms( $taxonomy , $args );
											foreach( $terms as $term ) {
												echo '<div class="cat_term madclear"><a href="' . $term_link . '">'. $term->name . ' <span>' . $term->count . ' File</span></a></div>';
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
