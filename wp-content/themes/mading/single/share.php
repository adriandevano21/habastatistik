    <!-- SHARING -->
	<div class="share">
		<i class="fa fa-share-alt"></i>
		<a href="https://facebook.com/share.php?u=<?php the_permalink() ?>&amp;t=<?php the_title() ?>" target="_blank" title="<?php echo esc_html_e('Share ke Facebook', 'mading'); ?>">
		    <i class="fa fa-facebook"></i>
		</a>
		<a href="https://twitter.com/home?status=<?php the_title() ?> <?php the_permalink() ?>" target="_blank" title="<?php echo esc_html_e('Share ke Twitter', 'mading'); ?>">
			<i class="fa fa-twitter"></i>
		</a>
		<a class="web_wa" target="_blank" href="https://web.whatsapp.com/send?text=<?php the_title() ?> <?php the_permalink() ?>" title="<?php echo esc_html_e('Share ke WhatsApp', 'mading'); ?>">
			<i class="fa fa-whatsapp"></i>
		</a>
		<a class="mob_wa" target="_blank" href="https://api.whatsapp.com/send?text=<?php the_title() ?> <?php the_permalink() ?>" title="<?php echo esc_html_e('Share ke WhatsApp', 'mading'); ?>">
			<i class="fa fa-whatsapp"></i>
		</a>
		<a href="https://t.me/share/url?url=<?php the_permalink() ?>&text=<?php the_title() ?>" target="_blank" title="<?php echo esc_html_e('Share ke Telegram', 'mading'); ?>">
			<i class="fa fa-paper-plane-o"></i>
		</a>
	</div>