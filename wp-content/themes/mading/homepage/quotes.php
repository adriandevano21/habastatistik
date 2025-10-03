        <script>
            jQuery(document).ready(function($) {
                var owl = $('.mad_quotes');
                owl.owlCarousel({
                    loop: true,
                    nav: false,
					dots: false,
                    lazyLoad: true,
			    	autoplay: true,
                    autoplayTimeout: 5000,
                    smartSpeed: 1000,
                    autoplayHoverPause: true,
                    margin: 0,
			    	items:1  
                });
            });
        </script>
		
		<section class="home_quotes madclear">
		    <div class="mad_container">
			    <h4><span class="re_quotes"><?php mading_re_quotes(); ?></span></h4>
				<div id="loopquotes">
							
                    <?php query_posts('post_type=quotes&showposts=5'); ?>	
					
						<div class="mad_quotes owl-carousel owl-theme">
							
							<?php if (have_posts()) { ?>						    
				            	<?php while (have_posts()): the_post(); ?>		
                                    <div class="item">						    							
					            		"...<?php if (function_exists('smart_excerpt')) smart_excerpt(get_the_excerpt(), 25); ?>..." <br/><span class="quotes_acc"><strong><?php the_title(); ?></strong></span>		 			 
						            </div>	 
					            	<?php endwhile; ?>			     
				        	    <?php } else { ?>
                                     <div class="item">
								    	"...<?php echo esc_html_e('Bagian ini digunakan untuk menampilkan 5 buah post Quotes, silahkan buat post Quotes di Dasbor > Quotes / Motivasi', 'mading'); ?>..." <br/><span class="quotes_acc"><strong><?php echo esc_html_e('selfish', 'mading'); ?></strong></span>		 			 
						            </div>
							<?php } ?>
							 
						</div>
							 
					<?php wp_reset_query(); ?>
							 
                </div>	
            </div>
		</section>