<?php
/**
 * Template Name: Tema Beranda
 */

    get_header(); ?>
	
	<div class="news_editorial madclear">
	    <?php top_news_editorial(); ?>
	</div>
	<div class="four_block_post madclear">
	    <?php four_block_mad_content(); ?>
	</div>
	<div class="parallax">
	    <?php agenda_on_parallax(); ?>
	</div>
	<div class="mading_gallery madclear">
	    <?php mading_thumb_gallery(); ?>
	</div>
	<div class="mading_quotes madclear">
	    <?php mading_slide_quotes(); ?>
	</div>
	<div class="mading_guru madclear">
	    <?php mading_slide_guru(); ?>
	</div>
	<div class="home_videos madclear">
	    <?php mading_home_video(); ?>
	</div>
	
	<?php
	get_footer(); 
?>