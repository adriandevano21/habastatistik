<?php get_header(); ?>

    <div class="mading_bread">
		<div class="bread_inner mad_container">
	        <?php dimox_breadcrumbs(); ?>
    	</div>
	</div>
	
	<section class="mad_single down_only">
	    <div class="mad_container">
		    <h1 class="mading_heading"><?php echo esc_html_e('Daftar Santri', 'mading'); ?></h1>
			<div class="mad_konten madclear">
			    
		    	<div class="mading_primary">
					<div class="primary_content">
				    	<div class="mading_container">
							<div class="result_list">
					        	<div class="down_table">
						        	<?php get_template_part('mading/siswa'); ?>
									<?php get_template_part('mading/pagination'); ?>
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
				                    <input type="text" name="student" placeholder="<?php echo esc_attr_e( 'ketikkan nama...', 'mading'); ?>" id="student" onkeyup="sisfetch()"></input>
								</div>
								<div class="some_result" id="siswafetch"><span class="se_down"><?php echo esc_html_e( 'Hasil pencarian akan ditampilkan disini', 'mading'); ?></span></div>
								<div class="some_cat madclear">
				                	<div class="head_cat"><?php echo esc_html_e('Kelas / Jurusan', 'mading'); ?></div>
									
									<?php 
								    	$taxkelas = 'kelas';
						      	     	$args =  array(
						       	 	        'hide_empty' => true,
							    	    	'orderby'    => 'name',
							    	    	'order'      => 'ASC'
					    	    		);
						         	 	$terms = get_terms( $taxkelas , $args );
						        	 	foreach( $terms as $termkelas ) {
							        		$term_link = get_term_link( $termkelas, 'kelas');
							        		echo '<div class="cat_term madclear"><a href="' . esc_url( $term_link ) . '">'. esc_html( $termkelas->name ) . ' <span>' . esc_html( $termkelas->count ) . ' Siswa</span></a></div>';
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