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
						    <?php 
						    	$curauth = (isset($_GET['author_name'])) ? get_user_by('slug', $author_name) : get_userdata(intval($author));
								echo '<h1 class="mading_heading">Tulisan oleh : '. esc_html( $curauth->nickname ) .'</h1>';
								get_template_part('mading/artikel');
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