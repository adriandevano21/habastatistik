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
						    <h1 class="mading_heading">
						    	<?php echo esc_html_e('Cari : ', 'mading');
								the_search_query();
								$postType = get_queried_object();
								if ($postType) {
									echo ' (di '.esc_html($postType->labels->singular_name).')';
								} ?>
							</h1>
							<?php get_template_part('mading/search'); ?>
							<?php get_template_part('mading/pagination'); ?>
						</div>
					</div>
				</div>
				
				<?php get_sidebar(); ?>
				
			</div>
		</div>
	</section>
	
<?php get_footer(); ?>