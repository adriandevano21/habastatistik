<?php get_header();
    if (have_posts()):
		while (have_posts()): the_post(); 
		$minus = strtotime(get_post_meta($post->ID, '_tevent', true));
	    $tevent = get_post_meta($post->ID, '_tevent', true);
	    $jam = get_post_meta($post->ID, '_jam', true);
		$lokasi = get_post_meta($post->ID, '_lokasi', true);
		$roomaps = get_post_meta($post->ID, '_roomaps', true);
		$dday = strtotime(date_i18n('d-m-Y H:i'));
		$end = get_post_meta($post->ID, '_tevent', true).' '.get_post_meta($post->ID, '_jam', true);
		$exp = strtotime(date_i18n($end));
		$sisa = $exp-$dday;
		?>
		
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
						
						    <div class="primary_little">
						    	<?php get_template_part('single/share'); ?>
							</div>
							
						    <div class="primary_big">
							
						    	<div class="agenda_single mading_featured">
								    <?php // Featured Image
								    	if (has_post_thumbnail()) { 
									    	the_post_thumbnail('news'); 
										} else {
								        	if ( get_theme_mod('madingthumb_image') != "" ) {
									        	$normal = attachment_url_to_postid( get_theme_mod('madingthumb_image'));
									         	$shownormal = wp_get_attachment_image_url( $normal, 'news' );
									        	echo '<img src="'. esc_url( $shownormal ) .'"/>';
								        	} else {
			    	        		            echo '<img src="'. esc_url( get_template_directory_uri() ).'/images/mading.jpg"/>';
											}
										}
									?>
							    	<div class="agloop clear">
						            	<div class="age-info">
						                	<span class="agedate"><?php echo esc_html( date_i18n("j", strtotime($tevent) ) ); ?></span>
								        	<span class="agemon"><?php echo esc_html( date_i18n("M Y", strtotime($tevent) ) ); ?></span>
							        	</div>
							        	<div class="atime">
								            <div class="waktu"><span><?php echo esc_html_e( 'waktu : ', 'mading' ) . esc_html( $jam ) ; ?></span></div>
							            	<div class="titloc">
								     	        <h1 class="agenda_heading"><?php echo esc_html_e( 'AGENDA : ', 'mading' ) . the_title(); ?></h1>
										    	<span><em><?php echo esc_html_e( 'LOKASI : ', 'mading' ) . esc_html( $lokasi ); ?></em></span>
								        	</div>
											<?php if ( $sisa < 0 ) { ?>
								              	<div class="post_inpublish"><?php echo esc_html_e( 'Acara ini sudah lewat', 'mading' ); ?></div>
								            <?php } else { ?>
								            	<div class="post_inpublish">
									                <span id="event">
										                <span class="event_day"></span>
										            	<span class="event_hour"></span>
														<span class="event_minutes"></span>
														<span class="event_seconds"></span>
									            	</span>
								            	</div>
												
						<script>

						function getTimeRemaining(endtime){
  						    var t = Date.parse(endtime) - Date.parse(new Date());
  					    	var seconds = Math.floor( (t/1000) % 60 );
  					    	var minutes = Math.floor( (t/1000/60) % 60 );
  					    	var hours = Math.floor( (t/(1000*60*60)) % 24 );
  					    	var days = Math.floor( t/(1000*60*60*24) );
  					    	return {
  						        'total': t,
  						        'days': days,
  						        'hours': hours,
  						        'minutes': minutes,
  						        'seconds': seconds
 						    };
						}

						function initializeClock(id, endtime){
  					    	var clock = document.getElementById(id);
  					    	var daysSpan = clock.querySelector('.event_day');
  					    	var hoursSpan = clock.querySelector('.event_hour');
  					    	var minutesSpan = clock.querySelector('.event_minutes');
  					    	var secondsSpan = clock.querySelector('.event_seconds');

  						function updateClock(){
   						    var t = getTimeRemaining(endtime);

    						daysSpan.innerHTML = t.days;
    						hoursSpan.innerHTML = ('0' + t.hours).slice(-2);
    						minutesSpan.innerHTML = ('0' + t.minutes).slice(-2);
    						secondsSpan.innerHTML = ('0' + t.seconds).slice(-2);

    						if(t.total<=0){
     						    clearInterval(timeinterval);
    						}
  						}

  						updateClock();
  						var timeinterval = setInterval(updateClock,1000);
						}

						var deadline = <?php echo "'"; echo esc_html(date("F j Y", strtotime($tevent))); ?> <?php echo esc_html($jam); ?> UTC+0700';
						initializeClock('event', deadline);

						</script>
												
								            <?php } ?>
						            	</div>
						        	</div>
									
									<div class="madclear">
									</div>
									
								</div><!-- mading_featured  -->
								
						    	<div class="mading_article no_post madclear">
							        <?php the_content(); ?>
						    	</div>
								
								<div class="madrel madclear">
						        	<?php post_another_agendas(); ?>
								</div>
							</div>
							
						</div>

					</div>
					
                    <?php get_sidebar(); ?>
					
				</div>
				
			</div>
		</section>
		
		<?php 
		endwhile; 
	    endif; 
	?>
	
<?php get_footer(); ?>