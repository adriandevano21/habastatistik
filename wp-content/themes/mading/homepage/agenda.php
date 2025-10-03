    <div class="overlay">
	</div>
	<div class="mad_container">
		<div class="event_block">
	        <div class="title_agenda re_agenda"><?php mading_re_agenda(); ?></div>
		    <div class="event_before madclear">
		        <?php // query
			        $today = strtotime(date('d-m-Y'));
	                query_posts( array( 
	                    'post_type' => 'agenda', 
				    	'meta_key' => '_minus',
				    	'posts_per_page' => 2,
			    		'meta_query' => array(
				             array(
					             'key' => '_minus',
				                 'value' => $today,
				                 'compare' => '>='
				             )
			             ),
			            'orderby' => 'meta_value',
			            'order' => 'ASC'
			            ) 
	            	);
					
					$agecount = 0;
					if (have_posts()) {
				        while (have_posts()): the_post(); 
						global $post;
						$minus = strtotime(get_post_meta($post->ID, '_tevent', true));
						$tevent = get_post_meta($post->ID, '_tevent', true);
						$jam = get_post_meta($post->ID, '_jam', true);
						$dday = strtotime(date_i18n('d-m-Y H:i'));
						$end = get_post_meta($post->ID, '_tevent', true).' '.get_post_meta($post->ID, '_jam', true);
						$exp = strtotime(date_i18n($end));
						$sisa = $exp-$dday;
						$agecount++;
						
						if ( $sisa > 0 ) { 
						    ?>
					        <div class="home_agenda madclear">
						    	<div class="age_title">
							    	<div class="age_date"><?php echo esc_html(date_i18n('d F Y', strtotime($tevent))); ?></div>
						    		<h3><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h3>
							    </div>
								<div id="clockdiv<?php echo esc_html( $agecount ).''. esc_html( $today ); ?>" class="age_clock">
							        <div class="un day">		    
						    			<div class="days"></div>
										<span><?php echo esc_html_e( 'HARI', 'mading' ); ?></span>
							    	</div>
							     	<div class="un hour">
                            		    <div class="hours"></div>
										<span><?php echo esc_html_e( 'JAM', 'mading' ); ?></span>
                                    </div>
						     		<div class="un minute">
                            		    <div class="minutes"></div>
										<span><?php echo esc_html_e( 'MENIT', 'mading' ); ?></span>
                                    </div>
							     	<div class="un second">
                            		    <div class="seconds"></div>
										<span><?php echo esc_html_e( 'DETIK', 'mading' ); ?></span>
                                    </div>
						    	</div>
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
									var daysSpan = clock.querySelector('.days');
									var hoursSpan = clock.querySelector('.hours');
									var minutesSpan = clock.querySelector('.minutes');
									var secondsSpan = clock.querySelector('.seconds');
									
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
								initializeClock('clockdiv<?php echo esc_html( $agecount ) .''. esc_html( $today ); ?>', deadline);
							</script>
							<?php 
							}
						endwhile;
					} else {
					?>
						<div class="home_agenda madclear">
						    <div class="age_title agenda_no">
						    	<span class="no_agenda"><?php mading_re_no_agenda(); ?></span>
							</div>
						</div>
					<?php
					}
					
			    	wp_reset_query(); 
			    ?>
		    </div>
	    </div>
    </div>