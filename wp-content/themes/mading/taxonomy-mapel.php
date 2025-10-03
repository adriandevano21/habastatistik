<?php get_header(); ?>

    <div class="mading_bread">
		<div class="bread_inner mad_container">
	        <?php dimox_breadcrumbs(); ?>
    	</div>
	</div>
		
	<section class="mad_single down_only">
	    <div class="mad_container">
			<div class="madclear">
		        <?php
			        $termtaxmapel = get_term_by( 'slug', get_query_var( 'term' ), get_query_var( 'taxonomy' ) );
		    	?>
		        <h1 class="mading_heading"><?php echo esc_html_e( 'Materi : ', 'mading' ) . esc_html( $termtaxmapel->name ); ?></h1>
		        <div class="materi_outer madclear">
			    
			    	<div class="mading_login madclear">
				        <div class="login_in">
				            <?php if (is_user_logged_in()) { ?>
					            <div class="log_open">
							        <?php echo esc_html_e('Saat ini kamu sedang dalam posisi Login dan dapat melihat konten materi', 'mading'); ?>
						    	</div>
					            <div class="log_close">
								    <?php
									    $materipage = get_queried_object_id();
										$current_url = get_term_link( $materipage );
									?>
					            	<a class="login_button" href="<?php echo esc_url( admin_url() ).'profile.php'; ?>"><?php echo esc_html_e('Profile', 'mading'); ?></a>
						         	<a class="logout_button" href="<?php echo esc_url( wp_logout_url( $current_url ) ); ?>"><?php echo esc_html_e('Keluar', 'mading'); ?></a>
					    		</div>
						    	<?php
							        $user = wp_get_current_user();
							    	if ( in_array( 'siswa', (array) $user->roles ) ) { 
							    	?>
								        <div class="log_user">
								    	    <div class="log_photo">
								    		    <img src="<?php echo esc_url( $user->user_meta_image );?>" />
									    	</div>
									    	<div class="log_name"><?php echo esc_html( $user->display_name ); ?></div>
									    	<div class="log_name"><i class="fa fa-envelope-o"></i><br/><?php echo esc_html( $user->user_email ); ?></div>
								    	</div>
							    	<?php
							    	}
					    	} else { ?>
						        <div class="log_open">
						    	    <?php echo esc_html_e('Untuk bisa mengakses konten materi dan tugas, silahkan login terlebih dahulu.', 'mading'); ?>
						    	</div>
				                <?php get_template_part('ajax-auth'); 
					    	} ?>
				    	</div>
			    	</div>			
			
		            <div class="mading_kelas madclear">
		                <div class="kelas_cat madclear">
				        	<div class="kelas_head">
						        <span class="to_materi"><?php echo esc_html_e('Materi Kelas', 'mading'); ?></span>
					    	</div>
						
			    	    	<?php 
					    	$taxtugas = 'tugas';
							$args =  array(
							    'hide_empty' => true,
								'orderby'    => 'name',
								'order'      => 'ASC'
							);
							$terms = get_terms( $taxtugas , $args );
							foreach( $terms as $termtugas ) {
								$term_link = get_term_link( $termtugas, 'tugas');
								echo '<div class="tugas_term"><a href="' . esc_url( $term_link ) . '">'. esc_html( $termtugas->name ) . ' <span class="mat_count">' . esc_html( $termtugas->count ) . '</span></a></div>';
							}
					    	?>
				    	</div>
			    	</div>
				
			    	<div class="mading_materi madclear">
				        <div class="materi_box">
					
					        <h3><?php echo esc_html_e('Materi Dan Tugas Untuk Siswa', 'mading'); ?></h3>
					    	<div class="mading_artikel">
						        <?php echo esc_html_e('Halaman ini berisi semua materi dan tugas yang diberikan oleh guru kepada para siswa. Materi terbagi berdasarkan pada kategori Kelas / Jurusan dan difilter lagi berdasarkan pada jenis mata pelajaran yang ada disekolah.', 'mading'); ?>
				    		</div>
					    	<div class="materi_stat">
						        <span><?php echo esc_html_e('Statistik : ', 'mading'); ?></span> <?php
					    		$count_materi = wp_count_posts('materi');
						     	if ( $count_materi ) {
							    	$published_materi = $count_materi->publish;
									echo '<span class="stat_col">';
									echo esc_html( $published_materi );
									esc_html_e(' Materi', 'mading');
									echo '</span>';
								}
								esc_html_e(' berisi ', 'mading'); 
								query_posts('post_type=materi&showposts=1000'); 
						 	    if (have_posts()) { 
									$jumlah = 0;
								    while (have_posts()): the_post();
									    global $post;
										$materi_soal = get_post_meta($post->ID, 'materi_soal', true);
										$jumlah += count($materi_soal);
									endwhile;
									echo '<span class="stat_col">';
									echo esc_html( $jumlah );
									esc_html_e(' Soal', 'mading');
									echo '</span>';
									esc_html_e(' Pertanyaan', 'mading');
								}
								wp_reset_query();
								?>
							</div>
						
							<?php get_template_part('mading/materi'); ?>
						
							<div class="madclear">
							    <?php get_template_part('mading/pagination'); ?>
							</div>
						
						</div>
					</div>
				
				</div>
			</div>
		</div>
	</section>
	
<?php get_footer(); ?>