<?php get_header(); ?>
    <!-- Single -->
	<?php 
	    // Single 
	    if (have_posts()):
		while (have_posts()): the_post(); 
			global $post;
			$mas = get_post_meta($post->ID, '_mas', true);
	    	$nisn = get_post_meta($post->ID, '_nisn', true);
	        $sex = get_post_meta($post->ID, '_sex', true);
	    	$tmpt = get_post_meta($post->ID, '_tmpt', true);
	    	$tgl = get_post_meta($post->ID, '_tgl', true);
	    	$rel = get_post_meta($post->ID, '_rel', true);
	    	$add = get_post_meta($post->ID, '_add', true);
	    	$telp = get_post_meta($post->ID, '_telp', true);
	    	$mail = get_post_meta($post->ID, '_mail', true);
	    	$anak = get_post_meta($post->ID, '_anak', true);
	    	$dari = get_post_meta($post->ID, '_dari', true);
	    	$ayah = get_post_meta($post->ID, '_ayah', true);
	    	$ibu = get_post_meta($post->ID, '_ibu', true);
	    	$almt = get_post_meta($post->ID, '_almt', true);
			
			$tangmas = date_i18n("d F Y", strtotime($mas));
		?>
		
		<div class="mading_bread">
	    	<div class="bread_inner mad_container">
	            <?php dimox_breadcrumbs(); ?>
        	</div>
    	</div>
		
		<section class="mad_single">
	        <div class="mad_container">
			    
			    <div class="mad_gurusingle madclear">
					<div class="mading_first">
				    	<?php
					    	if (has_post_thumbnail()) {
								echo '<div class="mading_featured">'.get_the_post_thumbnail($post->ID, 'photo').'</div>'; 
							} else {
								echo '<div class="mading_featured"><img src="'. esc_url( get_theme_file_uri('images/photo.jpg') ) .'" /></div>'; 
							}
						?>
					</div>
					
					<div class="mading_second">
						<div class="guru_content">
						    <h1 class="mading_heading"><?php the_title(); ?></h1>
						
				    			<table class="table_inmading">
							    	<tr>
								    	<td><?php echo esc_html_e( 'Masuk', 'mading' ); ?></td>
										<td><?php if ( $mas != "" ) { echo esc_html( $tangmas ); } else { esc_html_e('-', 'mading'); } ?></td>
							    	</tr>
							    	<tr>
							    		<td><?php echo esc_html_e( 'Saat ini di ', 'mading' ); ?></td>
										<td><?php
										    $terms = get_the_terms( $post->ID , 'fakultas' );
							                if ( $terms != null ){
									        	foreach( $terms as $termfak ) {
										        	$term_link = get_term_link( $termfak, 'fakultas');
										        	echo '<a href="' . esc_url( $term_link ) . '">' . esc_html( $termfak->name ) . '</a> ';
										        	unset($termfak); 
									        	} 
								        	} 
										?></td>
							    	</tr>
							    	<tr>
							    		<td><?php echo esc_html_e( 'NIMN', 'mading' ); ?></td>
										<td><?php echo esc_html( $nisn ); ?></td>
							    	</tr>
								    <tr>
										<td><?php echo esc_html_e( 'Jenis Kelamin', 'mading' ); ?></td><td><?php echo esc_html( $sex ); ?></td>
									</tr>
									<tr>
								     	<td><?php echo esc_html_e( 'T.T.L', 'mading' ); ?></td><td><?php echo esc_html( $tmpt ); ?>, <?php if ( $tgl != "" ) { echo esc_html( $tanglah ); } else { esc_html_e('-', 'mading'); } ?></td>
							    	</tr>
								    <tr>
								    	 <td><?php echo esc_html_e( 'Agama', 'mading' ); ?></td><td><?php echo esc_html( $rel ); ?></td>
								    </tr>
									<tr>
								    	<td><?php echo esc_html_e( 'Alamat', 'mading' ); ?></td><td><?php echo esc_html( $add ); ?></td>
								    </tr>
									<tr>
							    		<td><?php echo esc_html_e( 'Anak ke ', 'mading' ); ?></td><td><?php echo esc_html( $anak ); ?> <?php if ( $dari != "" ) { esc_html_e( 'dari ', 'mading' ); ?><?php echo esc_html( $dari ); ?> <?php echo esc_html_e( 'bersaudara', 'mading' ); } ?></td>
							    	</tr>
									<tr>
								    	<td><?php echo esc_html_e( 'Ayah', 'mading' ); ?></td><td><?php echo esc_html( $ayah ); ?></td>
								    </tr>
									<tr>
								    	 <td><?php echo esc_html_e( 'Ibu', 'mading' ); ?></td><td><?php echo esc_html( $ibu ); ?></td>
								    </tr>
									<tr>
								    	<td><?php echo esc_html_e( 'Alamat', 'mading' ); ?></td><td><?php echo esc_html( $almt ); ?></td>
								    </tr>
								</table>
								
						</div>
					</div>
					
					<div class="mading_third">
					    <div class="guru_content">
						    <h2 class="mading_heading"><?php echo esc_html_e('Profil Singkat', 'mading'); ?></h2>
							
							<table class="table_inmading">
							    <tr>
								    <td colspan="2">
								    	<div class="mading_article">
									    	<?php 
									    		if ( !empty( get_the_content() ) ) {
									    			the_content();
									    		} else {
									    			esc_html_e( 'Belum ada data', 'mading' );
									    		} 
								    		?>
										</div>
									</td>
								</tr>
								<?php if ( get_post_meta($post->ID, '_telp', true) !="" ) { ?>
					    		    <tr>
					    			    <td class="mini_icon"><i class="fa fa-phone"></i></td><td><?php echo esc_html( $telp ); ?></td>
					                </tr>
					    		<?php } ?>
					    		<?php if ( get_post_meta($post->ID, '_waguru', true) !="" ) { ?>
					    			<tr>
					    			    <td><i class="fa fa-whatsapp"></i></td><td><?php echo esc_html( $waguru ); ?></td>
					                </tr>
						    	<?php } ?>
						    	<?php if ( get_post_meta($post->ID, '_mail', true) !="" ) { ?>
						    		<tr>
						    		    <td><i class="fa fa-envelope"></i></td><td><?php echo esc_html( $mail ); ?></td>
					                </tr>
					    		<?php } ?>
					    	</table>
							
					    </div>
			        </div>
				</div>
				
			</div>
		</section>
		
		<?php 
		endwhile; 
	    endif; 
	?>
	
<?php get_footer(); ?>