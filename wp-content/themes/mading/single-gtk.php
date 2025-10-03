<?php get_header(); ?>
    <!-- Single -->
	<?php 
	    // Single 
	    if (have_posts()):
		while (have_posts()): the_post(); 
			global $authordata, $post;
			$edu_guru = get_post_meta($post->ID, 'edu_guru', true);
			$his_guru = get_post_meta($post->ID, 'his_guru', true);
			$nik = get_post_meta($post->ID, '_nik', true);
	    	$nip = get_post_meta($post->ID, '_nip', true);
	    	$nuptk = get_post_meta($post->ID, '_nuptk', true);
			$mas = get_post_meta($post->ID, '_mas', true);
	        $sex = get_post_meta($post->ID, '_sex', true);
	    	$tmpt = get_post_meta($post->ID, '_tmpt', true);
	    	$tgl = get_post_meta($post->ID, '_tgl', true);
	    	$rel = get_post_meta($post->ID, '_rel', true);
		
	    	$add = get_post_meta($post->ID, '_add', true);
	    	$telp = get_post_meta($post->ID, '_telp', true);
	    	$waguru = get_post_meta($post->ID, '_waguru', true);
	    	$mail = get_post_meta($post->ID, '_mail', true);
	    	$madingfb = get_post_meta($post->ID, '_madingfb', true);
	    	$madingtw = get_post_meta($post->ID, '_madingtw', true);
	    	$madingig = get_post_meta($post->ID, '_madingig', true);
			
			$tangmas = date_i18n("d F Y", strtotime($mas));
			$tangtgl = date_i18n("d M Y", strtotime($tgl));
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
								    	<td><?php echo esc_html_e( 'NIK', 'mading' ); ?></td>
										<td><?php echo esc_html( $nik ); ?></td>
							    	</tr>
							    	<tr>
							    		<td><?php echo esc_html_e( 'NIP', 'mading' ); ?></td>
										<td><?php echo esc_html( $nip ); ?></td>
							    	</tr>
							    	<tr>
							    		<td><?php echo esc_html_e( 'NUPTK', 'mading' ); ?></td>
										<td><?php echo esc_html( $nuptk ); ?></td>
							    	</tr>
								    <tr>
									    <td><?php echo esc_html_e( 'Aktif mulai', 'mading' ); ?></td>
										<td><?php if ( $mas != "" ) { echo esc_html( $tangmas ); } else { esc_html_e('-', 'mading'); } ?></td>
									</tr>
									<tr>
									    <td><?php echo esc_html_e( 'Jabatan', 'mading' ); ?></td>
									    <td>
										<?php
										    $terms = get_the_terms( $post->ID , 'jab' );
							                if ( $terms != null ){
									        	foreach( $terms as $termjab ) {
										        	$term_link = get_term_link( $termjab, 'jab');
										        	echo '<a href="' . esc_url( $term_link ) . '">' . esc_html( $termjab->name ) . '</a> ';
										        	unset($termjab); 
									        	} 
								        	} 
										?>
										</td>
									</tr>
									<tr>
									    <td><?php echo esc_html_e( 'Status', 'mading' ); ?></td>
									    <td>
										<?php
										    $terms = get_the_terms( $post->ID , 'stts' );
							                if ( $terms != null ){
									        	foreach( $terms as $termstts ) {
										        	$term_link = get_term_link( $termstts, 'stts');
										        	echo '<a href="' . esc_url( $term_link ) . '">' . esc_html( $termstts->name ) . '</a> ';
										        	unset($termstts); 
									        	} 
								        	} 
										?>
										</td>
									</tr>
									<tr>
								    	<td><?php echo esc_html_e( 'Jenis Kelamin', 'mading' ); ?></td>
										<td><?php echo esc_html( $sex ); ?></td>
									</tr>
									<tr>
								    	<td><?php echo esc_html_e( 'T.T.L', 'mading' ); ?></td>
										<td><?php if ( $tmpt != "" ) { echo esc_html( $tmpt ); } else { esc_html_e('-', 'mading'); } ?>, <?php if ( $tgl != "" ) { echo esc_html( $tangtgl ); } else { esc_html_e('-', 'mading'); } ?> </td>
							    	</tr>
								    <tr>
								    	<td><?php echo esc_html_e( 'Agama', 'mading' ); ?></td>
										<td><?php echo esc_html( $rel ); ?></td>
								    </tr>
									<tr>
								    	<td><?php echo esc_html_e( 'Alamat', 'mading' ); ?></td>
										<td><?php echo esc_html( $add ); ?></td>
									</tr>
									<?php if ( get_post_meta($post->ID, '_telp', true) !="" ) { ?>
						    	        <tr>
					    		    	    <td class="mini_icon"><i class="fa fa-phone"></i></td><td><strong><?php echo esc_html( $telp ); ?></strong></td>
					                    </tr>
						        	<?php } ?>
	    					    	<?php if ( get_post_meta($post->ID, '_waguru', true) !="" ) { ?>
		    				    		<tr>
			    					        <td><i class="fa fa-whatsapp"></i></td><td><strong><?php echo esc_html( $waguru ); ?></strong></td>
				       	                </tr>
						        	<?php } ?>
					    	    	<?php if ( get_post_meta($post->ID, '_mail', true) !="" ) { ?>
						    	    	<tr>
						    		        <td><i class="fa fa-envelope"></i></td><td><?php echo esc_html( $mail ); ?></td>
    		    			            </tr>
	    		    				<?php } ?>
		    		    			<?php if ( get_post_meta($post->ID, '_madingfb', true) !="" ) { ?>
			    		       			<tr>
				    			    	    <td><i class="fa fa-facebook"></i></td><td><a target="_blank" href="<?php echo esc_html( $madingfb ); ?>">Facebook</a></td>
					                    </tr>
	    				    		<?php } ?>
		    				    	<?php if ( get_post_meta($post->ID, '_madingtw', true) !="" ) { ?>
			    				    	<tr>
				    				    <td><i class="fa fa-twitter"></i></td><td><a target="_blank" href="<?php echo esc_html( $madingtw ); ?>">Twitter</a></td>
					                    </tr>
						        	<?php } ?>
							        <?php if ( get_post_meta($post->ID, '_madingig', true) !="" ) { ?>
					    	    		<tr>
					    	    		    <td><i class="fa fa-instagram"></i></td><td><a target="_blank" href="<?php echo esc_html( $madingig ); ?>">Instagram</a></td>
					                    </tr>
					    	    	<?php } ?>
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
								<tr>
							    	<td colspan="2" class="profile_head"><strong><?php echo esc_html_e( 'Pendidikan', 'mading' ); ?></strong></td>
								</tr>
								    <?php 
									    if (is_array($edu_guru)) {
											foreach ( $edu_guru as $edu ) { 
											?>
							                    <tr>
								                    <td class="front_td"><?php echo esc_html( $edu['eduname'] ); ?></td>
								                    <td class="front_bk"><strong><?php echo esc_html( $edu['eduyear'] ); ?></strong></td>
							                    </tr>
											<?php 
											} 
										} else { 
										    ?>
											    <tr><td colspan="2"><?php echo esc_html_e( 'Belum ada data', 'mading' ); ?></td></tr>
											<?php 
										} 
									?>
								
								<tr><td colspan="2" class="profile_head"><strong><?php echo esc_html_e( 'Pekerjaan', 'mading' ); ?></strong></td></tr>
								    <?php 
									    if (is_array($his_guru)) {
											foreach ( $his_guru as $his ) { 
											?>
							                    <tr>
								                    <td class="front_td"><?php echo esc_html( $his['hisname'] ); ?></td>
								                    <td class="front_bk"><strong><?php echo esc_html( $his['hisyear'] ); ?></strong></td>
							                    </tr>
											<?php 
											} 
										} else { 
										    ?>
											    <tr><td colspan="2"><?php echo esc_html_e( 'Belum ada data', 'mading' ); ?></td></tr>
											<?php 
										} 
									?>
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