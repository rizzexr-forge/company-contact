<?php
/**
 * Settings page.
 *
 * @package CompanyContact
 */

defined( 'ABSPATH' ) || exit;

/**
 * Email settings in the admin area.
 */
class CC_Settings {

	/**
	 * Add the page to the Settings menu.
	 */
	public static function add_page() {
		add_options_page( 'Company Contact', 'Company Contact', 'manage_options', 'company-contact', array( 'CC_Settings', 'render' ) );
	}

	/**
	 * Register the options.
	 */
	public static function register() {
		register_setting( 'cc_settings', 'cc_mail_subject', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'cc_settings', 'cc_mail_intro', array( 'sanitize_callback' => 'sanitize_textarea_field' ) );
	}

	/**
	 * Print the settings page.
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1>Company Contact</h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'cc_settings' ); ?>

				<p>Subject<br>
				<input type="text" class="regular-text" name="cc_mail_subject" value="<?php echo esc_attr( get_option( 'cc_mail_subject' ) ); ?>"></p>

				<p>Intro<br>
				<textarea class="large-text" name="cc_mail_intro"><?php echo esc_textarea( get_option( 'cc_mail_intro' ) ); ?></textarea></p>

				<?php submit_button(); ?>

			</form>
		</div>
		<?php
	}
}
