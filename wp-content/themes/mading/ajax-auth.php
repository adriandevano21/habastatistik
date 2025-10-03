    <form id="login" class="ajax-auth" action="login" method="post">
        <div class="formim">
            <?php if ( get_option( 'users_can_register' ) ) { ?>
                <h3><?php echo esc_html_e('Belum Punya Akun?', 'mading'); ?> <a id="pop_signup" href=""><?php echo esc_html_e('Buat Disini', 'mading'); ?></a></h3>
	        <?php } else { ?>
	            <h3><?php echo esc_html_e('Form Login Siswa', 'mading'); ?></h3>
	        <?php } ?>
	
	        <div class="madclear inform">
                <h3><?php echo esc_html_e('Form Login', 'mading'); ?></h3>
                <p class="status"></p>  
                <?php wp_nonce_field('ajax-login-nonce', 'security'); ?> 
	
            	<div class="madclear inlog">
                    <div class="logajax">	
                        <input id="username" placeholder="username..." type="text" class="required" name="username" />
	            	</div>
	            	<div class="logajax">
                        <input id="password" placeholder="password..." type="password" class="required" name="password" />
	            	</div>
	            </div>
                <div class="madclear btlog">
	                <input class="submit_button" type="submit" value="<?php echo esc_attr_e('LOGIN', 'mading'); ?>">
	        		<div class="forg">
	        		    <?php echo esc_html_e('Lupa password?', 'mading'); ?> <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php echo esc_html_e('Reset Disini', 'mading'); ?></a>
	        		</div>
	            </div>
	        </div>
        </div>
    </form>
	
<?php if ( get_option( 'users_can_register' ) ) { ?>
    <form id="register" class="ajax-auth" action="register" method="post">
        <div class="formim">
        	<h3><?php echo esc_html_e('Sudah Punya Akun?', 'mading'); ?> <a id="pop_login"  href=""><?php echo esc_html_e('Login Disini', 'mading'); ?></a></h3>
	
        	<div class="madclear inform">
                <h3><?php echo esc_html_e('Form Daftar', 'mading'); ?></h3>
                <?php wp_nonce_field('ajax-register-nonce', 'signonsecurity'); ?>    
    	
	            <div class="madclear inlog">
                    <div class="logajax">
	        			<input id="signonname" placeholder="username..." type="text" name="signonname" class="required" />
	        		</div>
	        		<div class="logajax">
	        			<input id="email" type="text" placeholder="email..." class="required email" name="email" />
	        		</div>
	        		<div class="logajax">
	        			<input id="signonpassword" placeholder="password..." type="password" class="required" name="signonpassword" />
	        		</div>
	        		<div class="logajax">
	        			<input type="password" id="password2" placeholder="ulangi password..." class="required" name="password2" />
	        		</div>
	        	</div>
				<p class="status"></p>
	        	<div class="madclear btlog">
	        	    <input class="submit_button" type="submit" value="<?php echo esc_attr_e('Daftar', 'mading'); ?>">
	        	</div>
	        </div>
        </div>
    </form>
<?php } ?>