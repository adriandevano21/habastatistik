<?php 
if (comments_open()): ?>

    <!-- jika komentar dibuka -->
    <?php if (post_password_required()): ?>
        <div class="nopassword"><?php echo esc_html_e('Post ini dilindungi kata sandi. Masukkan kata sandi untuk melihat.', 'mading'); ?></div>
        <?php return; ?>
	<?php endif; ?>
		
	<div id="comments">
    	<?php if (have_comments()): ?>
    		<div class="comment_list">
     			<?php wp_list_comments(array('callback' => 'commentslist')); ?>
    		</div>
    	<?php endif; ?>
 
        <!-- jika komentar dibuka, form muncul -->
    	<?php 
		    if ('open' == $post->comment_status): 
			    echo '<h4 class="comment_heads">';
			        esc_html_e('Tinggalkan Komentar', 'mading'); 
				echo '</h4>';
			    comment_form(array(
			        'must_log_in'          => '<p class="comment_message">'.sprintf('Silahkan <a href="%s">masuk</a> untuk bisa menulis komentar.', get_option('siteurl').'/wp-login.php?redirect_to='.urlencode(get_permalink())).'</p>',
		         	'logged_in_as'         => '<p class="comment_message">'.sprintf('Masuk sebagai <a href="%s">%s</a>. <a href="%s" title="Keluar dari akun ini">Keluar &raquo;</a>', get_option('siteurl').'/wp-admin/profile.php', $user_identity, wp_logout_url(get_permalink())).'</p>',
		        	'comment_notes_before' => '',
		        	'comment_notes_after'  => '',
		        	'title_reply'          => __('&nbsp;', 'mading'),
		        	'label_submit'         => __('Kirim Komentar', 'mading'),
		        	'comment_field'        => '<div class="mading__form-textarea">
			                                       <div>
									                   <textarea  placeholder="tulis komentar..." name="comment" id="comment" cols="50" rows="12" tabindex="1"></textarea>
									               </div>
								               </div>',
		         	'fields'               => apply_filters('comment_form_default_fields', 
			                                      array(
											    	  'author'  => '<div class="mading__form-author"><div class="inncom"><input placeholder="Nama (wajib diisi)" type="text" name="author" id="author" tabindex="2" /></div></div>',
		             	                              'email'   => '<div class="mading__form-email"><div class="inncom"><input placeholder="Email (wajib diisi)" type="text" name="email" id="email" tabindex="3" /></div></div>',
	            		                              'url'     => '<div class="mading__form-url"><div class="inncom"><input placeholder="Website" type="text" name="url" id="url" tabindex="4" /></div></div>'
					))
	    	));
			endif;
			?>
    </div>
	
<?php endif; ?>