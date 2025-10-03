<?php get_header(); ?>

	<section class="mad_single">
	    <div class="mad_container">
			<div class="mad_konten no_index madclear">
				
				<div class="mading_primary">
					<div class="primary_content">
				    	<div class="mading_container">
						    <h1 class="mading_heading re_news"><?php mading_re_news(); ?></h1>
							<?php get_template_part('mading/post'); ?>
							<?php get_template_part('mading/pagination'); ?>
						</div>
					</div>
				</div>
				
				<?php get_sidebar(); ?>
				
			</div>
		</div>
	</section>
	
<?php get_footer(); ?>