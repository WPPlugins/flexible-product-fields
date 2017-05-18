<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div id="wpdesk_tracker_connect">
	<div class="message">
		<p>
			<?php _e( 'Hey', 'wpdesk-helper'); ?> <?php echo $username; ?>,<br/>
			<?php _e( 'Please help us improve our plugins! If you opt-in, some data about your usage of WP Desk plugins will be tracking. If you skip this, that\'s okay! All plugins will still work just fine.', 'wpdesk-helper'); ?>
		</p>
	</div>
	<div class="actions">
		<a href="<?php echo $allow_url; ?>" class="button button-primary"><?php _e( 'Allow & Continue' ); ?></a>
		<a href="<?php echo $skip_url; ?>" class="button button-secondary"><?php _e( 'Skip', 'wpdesk-helper' ); ?></a>
		<div class="clear"></div>
	</div>
	<div class="permissions">
		<a class="trigger" href="#" tabindex="1"><?php _e( 'What permissions are being granted?', 'wpdesk-helper' ); ?></a>
		<ul>
			<li id="permission-profile" class="ermission profile">
				<i class="dashicons dashicons-admin-users"></i>
				<div>
					<span><?php _e( 'Your Profile Overview', 'wpdesk-helper' ); ?></span>
					<p><?php _e( 'Name and email address', 'wpdesk-helper' ); ?></p>
				</div>
			</li>
			<li id="permission-site" class="permission site">
				<i class="dashicons dashicons-admin-settings"></i>
				<div>
					<span><?php _e( 'Your Site Overview', 'wpdesk-helper' ); ?></span>
					<p><?php _e( 'Site URL, WP version, PHP info, plugins &amp; themes', 'wpdesk-helper' ); ?></p>
				</div>
			</li>
			<li id="permission-notices" class="permission notices">
				<i class="dashicons dashicons-testimonial"></i>
				<div>
					<span><?php _e( 'Admin Notices', 'wpdesk-helper' ); ?></span>
					<p><?php _e( 'Updates, announcements, marketing, no spam', 'wpdesk-helper' ); ?></p>
				</div>
			</li>
			<li id="permission-events" class="permission events">
				<i class="dashicons dashicons-admin-plugins"></i>
				<div>
					<span><?php _e( 'Current Plugin Events', 'wpdesk-helper' ); ?></span>
					<p><?php _e( 'Activation, deactivation and uninstall', 'wpdesk-helper' ); ?></p>
				</div>
			</li>
		</ul>
	</div>
    <div class="terms">
        <a href="<?php echo $pricacy_policy_url; ?>" target="_blank" tabindex="1"><?php _e( 'Privacy Policy', 'wpdesk-helper' ); ?></a>
        &nbsp;&nbsp;-&nbsp;&nbsp;
        <a href="<?php echo $terms_url; ?>" target="_blank" tabindex="1"><?php _e( 'Terms of Service', 'wpdesk-helper' ); ?></a>
    </div>
</div>
<script type="text/javascript">
	jQuery('.trigger').click(function() {
	    if (jQuery(this).parent().hasClass('open')) {
            jQuery(this).parent().removeClass('open')
        }
        else {
            jQuery(this).parent().addClass('open');
        }
	});
</script>