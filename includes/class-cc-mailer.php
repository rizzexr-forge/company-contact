<?php
defined( 'ABSPATH' ) || exit;

class CC_Mailer {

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

        return wp_mail( $to, $subject, $body, array( 'Content-type: text/html; charset=UTF-8' ) );
    }

}