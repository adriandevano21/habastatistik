<?php 
	$pagemad = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
	query_posts( array( 
		'post_type' => 'agenda', 
		'paged' => $pagemad, 
		'meta_key' => '_minus',
		'meta_query' => array(
			array(
				'key' => '_minus',
				'compare' => '>='
				)
			),
		'orderby' => 'meta_value',
		'order' => 'DESC'
		) 
	); 
	
	$noagenda = 0;
    if (have_posts()):
	    echo '<div class="post_loop madclear">';
	    while (have_posts()): the_post(); 
		$noagenda++;
			global $post;
			
			$tevent = get_post_meta($post->ID, '_tevent', true);
			$minus = strtotime(get_post_meta($post->ID, '_tevent', true));
			$lokasi = get_post_meta($post->ID, '_lokasi', true);
			$koordinator = get_post_meta($post->ID, '_koordinator', true);
			$telepon = get_post_meta($post->ID, '_telepon', true);
			$jam = get_post_meta($post->ID, '_jam', true);
			$dday = strtotime(date_i18n('d-m-Y H:i'));
			$end = get_post_meta($post->ID, '_tevent', true).' '.get_post_meta($post->ID, '_jam', true);
			$exp = strtotime(date_i18n($end));
			$sisa = $exp-$dday;
			$acara = date_i18n("d F Y", strtotime($tevent));
	     	?>
			
			    <div class="post_in madclear">
				    <div class="post_inthumb">
				    	<div class="img_link">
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
						</div>
						<div class="loop_bottom">
						    <div class="loop_publish">
							<?php 
						    	if ( $sisa < 0 ) { 
						            esc_html_e( 'Acara sudah lewat', 'mading' ); 
								} else {
									esc_html_e( 'Menuju acara : ', 'mading' ); ?><span id="event<?php echo esc_html( $noagenda ); ?>">
								    <span class="event_day<?php echo esc_html( $noagenda ); ?>"></span> <?php echo esc_html_e( 'Hari + ', 'mading' ); ?>
									<span class="like_link"><span class="event_hour<?php echo esc_html( $noagenda ); ?>"></span> : <span class="event_minutes<?php echo esc_html( $noagenda ); ?>"></span> : <span class="event_seconds<?php echo esc_html( $noagenda ); ?>"></span></span>
								    </span>
					        	<?php 
								} 
							?>
							</div>
				        	<h2><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h2>
			            	<div class="post_inexcerpt">
			                 	<?php echo esc_html( smart_excerpt(get_the_excerpt(), 20) ); ?>
			            	</div>
						</div>
			    	</div>
				</div>
			
			    <?php if ( $sisa > 0 ) { ?>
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
  					    	var daysSpan = clock.querySelector('.event_day<?php echo esc_html( $noagenda ); ?>');
  					    	var hoursSpan = clock.querySelector('.event_hour<?php echo esc_html( $noagenda ); ?>');
  					    	var minutesSpan = clock.querySelector('.event_minutes<?php echo esc_html( $noagenda ); ?>');
  					    	var secondsSpan = clock.querySelector('.event_seconds<?php echo esc_html( $noagenda ); ?>');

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
						initializeClock('event<?php echo esc_html( $noagenda ); ?>', deadline);

					</script>
                <?php } ?>
			
		<?php endwhile; 
		echo '</div>';
		get_template_part('mading/pagination');
    endif; 
	
	wp_reset_query(); 
?>