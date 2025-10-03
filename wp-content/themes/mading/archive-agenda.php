<?php get_header(); ?>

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
				    	<div class="mading_container">
						    <h1 class="mading_heading re_agenda"><?php mading_re_agenda(); ?></h1>
							<?php get_template_part('mading/agenda'); ?>
						</div>
					</div>
				</div>
				
				<?php get_sidebar(); ?>
				
			</div>
		</div>
	</section>
	
<?php get_footer(); ?>