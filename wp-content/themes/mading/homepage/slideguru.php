<div class="mad_container">
	<div class="home_guru">
	    <div class="title_guru re_gurus"><?php mading_re_gurus(); ?></div>
		<script>
            jQuery(document).ready(function($) {
                var owl = $('.person');
                owl.owlCarousel({
                    loop: true,
                    nav: false,
					dots: false,
                    lazyLoad: true,
			    	autoplay: true,
                    autoplayTimeout: 3000,
                    smartSpeed: 1500,
                    autoplayHoverPause: true,
                    margin: 10,
			    	responsive:{
                        0:{ 
				    	    items:2
                        },
                        640:{
                            items:3
                        },
                        1025:{
                            items:6
                        }
                    }   
                });
            });
        </script>
		<?php if ( get_theme_mod('sekolah_type') == "akademi" ) {
			$gurus = 'dosen';
		} else if ( get_theme_mod('sekolah_type') == "pesantren" ) {
			$gurus = 'ustadz';
		} else {
			$gurus = 'gtk';
		} ?>
		
		<?php 
	    	$args = array(
			    'post_type' => $gurus, 
			    'posts_per_page' => 15, 
			);
		    query_posts($args);
	    	?>	
			
			<div class="person owl-carousel owl-theme">
			    
				<?php if (have_posts()) {
					while (have_posts()): the_post(); 
					?>	
                    <div class="item madclear">
				    	<div style="position: relative;">
					    	<?php // Featured Image
						        if (has_post_thumbnail()) { 
					    	        the_post_thumbnail('photo'); 					
					    	    } else {
						    	    echo '<img src="'. esc_url( get_theme_file_uri('images/guru.jpg') ).'" />';	
					    	    }
				    	    ?>	
					
				    		<div class="guru_info">
						    	<div class="guru_nama"><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></div>
						    	<div class="guru_status">
							    <?php
							        $terms = get_the_terms( $post->ID , 'jab' );
							        if ( $terms != null ){
										foreach( $terms as $termjab ) {
											$term_link = get_term_link( $termjab, 'jab');
											echo esc_html( $termjab->name );
											unset($termjab); 
										} 
									} 
						    	?>
						    	</div>
					    	</div>
				    	</div>
					</div>
					<?php endwhile;
					} 
				?>
			</div>
			
		<?php wp_reset_query(); ?>
	</div>
</div>