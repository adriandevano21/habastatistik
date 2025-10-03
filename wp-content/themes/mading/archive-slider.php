<?php get_header(); ?>

    <div class="mading_bread">
	    <div class="bread_inner mad_container">
	        <?php dimox_breadcrumbs(); ?>
        </div>
    </div>
	
	<section class="mad_single no_default">
	    <div class="mad_container">
			<div class="mad_konten madclear">
				
				<div class="mading_primary">
					<div class="primary_content">
				    	<div class="mading_container">
						    <h1 class="mading_heading"><?php echo esc_html_e('Slider', 'mading'); ?></h1>
						    <?php 
								get_template_part('mading/slider');
								get_template_part('mading/pagination'); 
							?>
						</div>
					</div>
				</div>
				
				<?php get_sidebar(); ?>
				
			</div>
		</div>
	</section>
	
<?php get_footer(); ?>