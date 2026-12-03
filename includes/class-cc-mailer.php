<?php
/**
 * Admin email notification.
 *
 * @package CompanyContact
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sends contact form emails.
 */
class CC_Mailer {

	/**
	 * Send the notification to the administrator.
	 *
	 * @param array $data Sanitized form data.
	 * @return bool
	 */
	public static function send( $data ) {
		$to = get_option( 'admin_email' );

		$subject = get_option( 'cc_mail_subject' );
		if ( ! $subject ) {
			$subject = __( 'New contact message', 'company-contact' );
		}

		$intro = get_option( 'cc_mail_intro' );
		if ( ! $intro ) {
			$intro = __( 'You have a new message:', 'company-contact' );
		}

		$from = $data['first_name'] . ' ' . $data['last_name'] . ' (' . $data['email'] . ')';
		$body = '<p>' . esc_html( $intro ) . '</p>'
				. '<p>' . esc_html( $from ) . '</p>'
				. '<p>' . esc_html( $data['subject'] ) . '</p>'
				. wp_kses_post( $data['message'] );

		return wp_mail( $to, $subject, $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
	}
}
