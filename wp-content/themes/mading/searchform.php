<div class="just_search">
	<form method="get" id="searchform" action="<?php bloginfo('url'); ?>">
		<div class="ps_input">
		    <input name="s" type="text" placeholder="<?php echo esc_attr_e( 'Cari sesuatu...', 'mading' ); ?>" value="" />
		</div>
		<div class="ps_select">
			<select name="post_type">
	    		<option value="post"><?php echo esc_html_e( 'Pos', 'mading' ); ?></option>
				<option value="editorial"><?php echo esc_html_e( 'Editorial', 'mading' ); ?></option>
				<option value="blog"><?php echo esc_html_e( 'Blog', 'mading' ); ?></option>
				<option value="pengumuman"><?php echo esc_html_e( 'Pengumuman', 'mading' ); ?></option>
				<option value="agenda"><?php echo esc_html_e( 'Agenda', 'mading' ); ?></option>
				<option value="fasilitas"><?php echo esc_html_e( 'Fasilitas', 'mading' ); ?></option>
				<?php if ( get_theme_mod('sekolah_type') != "akademi" ) { ?>
				    <option value="ekskul"><?php echo esc_html_e( 'Ekskul', 'mading' ); ?></option>
				<?php } else { ?>
				    <option value="ukm"><?php echo esc_html_e( 'Unit Kegiatan', 'mading' ); ?></option>
				<?php } ?>
				<option value="prestasi"><?php echo esc_html_e( 'Prestasi', 'mading' ); ?></option>
				
			</select>
		</div>
		<div class="ps_button">
			<button type="submit"><i class="fa fa-search"></i><span class="searching"></span></button>
		</div>
	</form>
</div>
