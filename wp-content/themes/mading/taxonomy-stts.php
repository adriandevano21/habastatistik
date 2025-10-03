<?php get_header(); ?>

    <div class="mading_bread">
	    <div class="bread_inner mad_container">
	        <?php dimox_breadcrumbs(); ?>
        </div>
    </div>
	
	<section class="mad_single">
	    <div class="mad_container">
		    <?php
			    $termtaxstts = get_term_by( 'slug', get_query_var( 'term' ), get_query_var( 'taxonomy' ) );
			?>
		    <h1 class="mading_heading"><?php echo esc_html_e( 'Status : ', 'mading' ) . esc_html( $termtaxstts->name ); ?></h1>
			<div class="mad_konten madclear">
				
				<div class="mading_primary">
					<div class="primary_content">
				    	<div class="mading_container">
							<?php get_template_part('mading/guru'); ?>
							<?php get_template_part('mading/pagination'); ?>
						</div>
					</div>
				</div>
				
				<?php get_sidebar(); ?>
				
			</div>
		</div>
	</section>
	
<?php get_footer(); ?>