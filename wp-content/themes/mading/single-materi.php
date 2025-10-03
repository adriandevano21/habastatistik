<?php 
get_header();

if (have_posts()):
	while (have_posts()): the_post(); 
	    global $post;
		$materi_soal = get_post_meta($post->ID, 'materi_soal', true);
		$matdate = get_post_meta($post->ID, 'matdate', true);
	    $mattime = get_post_meta($post->ID, 'mattime', true);
		$showdate = get_post_meta($post->ID, 'showdate', true);
	    $showtime = get_post_meta($post->ID, 'showtime', true);
		$datetime = strtotime($matdate.' '.$mattime);
		$opentime = strtotime($showdate.' '.$showtime);
		$dateday = strtotime(date_i18n('d-m-Y H:i:s'));
		$onlydate = $datetime-$dateday;
		$opendate = $opentime-$dateday;
	?>
		
	
	<div class="mading_bread">
		<div class="bread_inner mad_container">
	        <?php dimox_breadcrumbs(); ?>
    	</div>
	</div>
		
	<section class="mad_single down_only">
	    <div class="mad_container">
			<div class="madclear">
		        <h1 class="mading_heading"><?php echo esc_html_e('Materi + Tugas', 'mading'); ?></h1>
		        <div class="materi_outer madclear">
			    
			    	<div class="mading_login madclear">
				        <div class="login_in">
				            <?php if (is_user_logged_in()) { ?>
					            <div class="log_open">
							        <?php echo esc_html_e('Saat ini kamu sedang dalam posisi Login dan dapat melihat konten materi', 'mading'); ?>
						    	</div>
					            <div class="log_close">
					            	<a class="login_button" href="<?php echo esc_url( admin_url() ).'profile.php'; ?>"><?php echo esc_html_e('Profile', 'mading'); ?></a>
						         	<a class="logout_button" href="<?php echo esc_url( wp_logout_url( get_permalink() ) ); ?>"><?php echo esc_html_e('Keluar', 'mading'); ?></a>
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
				<?php 
			    	if ( $onlydate < 0 ) { ?>
					    <div class="materi_box">
						<?php if ( $opendate < 0 ) { ?>
						    <?php if (is_user_logged_in()) { ?> 
							    <div class="soal_tab">
							        <h2><?php the_title(); ?></h2>
								</div>
						        <div class="mading_article">
						    	    <?php the_content(); ?>
					    		</div>
							
						    	<div class="soal_tab">
							        <h3><?php echo esc_html_e( 'Soal Pertanyaan', 'mading' ); ?></h3>
							    	<div class="materi_tab">
								    <?php 
									    if (is_array($materi_soal)) {
											$soalcount = 0;
											foreach ( $materi_soal as $madingsoal ) { 
											    $soalcount++;
											?>
							                    <div class="ask madclear">
								                    <?php echo esc_html( $soalcount ).'. '; ?><?php echo esc_html( $madingsoal['question'] ); ?>
												</div>
												<div class="madclear">
								                    <div class="answer">A. <?php echo esc_html( $madingsoal['answer1'] ); ?></div>
													<div class="answer">B. <?php echo esc_html( $madingsoal['answer2'] ); ?></div>
													<div class="answer">C. <?php echo esc_html( $madingsoal['answer3'] ); ?></div>
													<div class="answer">D. <?php echo esc_html( $madingsoal['answer4'] ); ?></div>
							                    </div>
											<?php 
											} 
										} else { 
										    ?>
											    <div class="ask"><?php echo esc_html_e( 'Belum ada soal ditambahkan', 'mading' ); ?></div>
											<?php 
										} 
									?>
						        	</div>
						    	</div>
					    	<?php } else { ?>
						        <div class="close_materi">
							        <?php echo esc_html_e('silahkan login untuk dapat mengakses konten materi', 'mading'); ?>
							        <h3><?php the_title(); ?></h3>
						    	</div>
					    	<?php } ?>

						<?php } else { ?>
					       	<script>
						    var countDownDate = new Date("<?php echo esc_html( $showdate ); ?> <?php echo esc_html( $showtime ); ?>").getTime();
							var x = setInterval(function() {
								var now = new Date().getTime();
								var distance = countDownDate - now;
								
								var days = Math.floor(distance / (1000 * 60 * 60 * 24));
								var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
								var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
								var seconds = Math.floor((distance % (1000 * 60)) / 1000);
								
								document.getElementById("clock").innerHTML = "Materi Akan Dibuka Dalam<div><span>" + days + "<small>hari</small></span><span>" + hours + "<small>jam</small></span><span>" + minutes + "<small>menit</small></span><span>" + seconds + "<small>detik</small></span></div>";
								
								if (distance < 0) {
									clearInterval(x);
									document.getElementById("clock").innerHTML = "MATERI DIBUKA";
									location.reload(); 
								}
							}, 1000);
					    	</script>
					    	<div id="clock"></div>
				        	<div class="close_materi">
						    	<?php echo esc_html_e('Mohon maaf, waktu untuk melihat materi sudah habis', 'mading'); ?>
						    	<h3><?php the_title(); ?></h3>
						    	<?php echo esc_html_e('Konten ini akan bisa dilihat lagi pada tanggal : ', 'mading'); echo '<span>'. esc_html( date_i18n('j M Y', strtotime( $showdate  ) ) ).' - '. esc_html( $showtime ).'</span>'; ?>
						    </div>
						<?php } ?>
						</div>
						
			    	<?php } else { ?>
					    <div class="materi_box">
						    <script>
						    var countDownDate = new Date("<?php echo esc_html( $matdate ); ?> <?php echo esc_html( $mattime ); ?>").getTime();
							var x = setInterval(function() {
								var now = new Date().getTime();
								var distance = countDownDate - now;
								
								var days = Math.floor(distance / (1000 * 60 * 60 * 24));
								var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
								var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
								var seconds = Math.floor((distance % (1000 * 60)) / 1000);
								
								document.getElementById("clock").innerHTML = "Materi Akan Menghilang Dalam<div><span>" + days + "<small>hari</small></span><span>" + hours + "<small>jam</small></span><span>" + minutes + "<small>menit</small></span><span>" + seconds + "<small>detik</small></span></div>";
								
								if (distance < 0) {
									clearInterval(x);
									document.getElementById("clock").innerHTML = "WAKTU TAYANG MATERI TELAH HABIS";
									location.reload(); 
								}
							}, 1000);
					    	</script>
					    	<div id="clock"></div>
						<?php if (is_user_logged_in()) { ?> 
						    <div class="mading_article">
							    <?php the_content(); ?>
							</div>
							
							<div class="soal_tab">
							    <h3><?php echo esc_html_e( 'Soal Pertanyaan', 'mading' ); ?></h3>
								<div class="materi_tab">
								    <?php 
									    if (is_array($materi_soal)) {
											$soalcount = 0;
											foreach ( $materi_soal as $madingsoal ) { 
											    $soalcount++;
											?>
							                    <div class="ask madclear">
								                    <?php echo esc_html( $soalcount ).'. '; ?><?php echo esc_html( $madingsoal['question'] ); ?>
												</div>
												<div class="madclear">
								                    <div class="answer">A. <?php echo esc_html( $madingsoal['answer1'] ); ?></div>
													<div class="answer">B. <?php echo esc_html( $madingsoal['answer2'] ); ?></div>
													<div class="answer">C. <?php echo esc_html( $madingsoal['answer3'] ); ?></div>
													<div class="answer">D. <?php echo esc_html( $madingsoal['answer4'] ); ?></div>
							                    </div>
											<?php 
											} 
										} else { 
										    ?>
											    <div class="ask"><?php echo esc_html_e( 'Belum ada soal ditambahkan', 'mading' ); ?></div>
											<?php 
										} 
									?>
						        	</div>
							</div>
						<?php } else { ?>
						    <div class="close_materi">
							    <?php echo esc_html_e('silahkan login untuk dapat mengakses konten materi', 'mading'); ?>
							    <h3><?php the_title(); ?></h3>
							</div>
						<?php } ?>
					    </div>
					<?php 
					}
				?>
				</div>
		
			</div>
		</section>
		
	<?php 
	endwhile; 
endif; 

get_footer(); 
?>