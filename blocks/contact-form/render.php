<?php defined( 'ABSPATH' ) || exit; ?>
<form class="cc-form"
	data-url="<?php echo esc_url( rest_url( 'company/v1/contact' ) ); ?>"
	data-nonce="<?php echo esc_attr( wp_create_nonce( 'wp_rest' ) ); ?>"
	data-sending="<?php esc_attr_e( 'Sending...', 'company-contact' ); ?>"
	data-sent="<?php esc_attr_e( 'Sent!', 'company-contact' ); ?>"
	data-error="<?php esc_attr_e( 'Network error', 'company-contact' ); ?>"
	data-failed="<?php esc_attr_e( 'Mail was not sent', 'company-contact' ); ?>">   

    <p>
        <label><?php esc_html_e( 'First Name', 'company-contact' ); ?><br>
        <input type="text" name="first_name" required></label>
    </p>
    <p>
        <label><?php esc_html_e( 'Last Name', 'company-contact' ); ?><br>
        <input type="text" name="last_name" required></label>
    </p>
    <p>
        <label><?php esc_html_e( 'Subject', 'company-contact' ); ?><br>
        <input type="text" name="subject" required></label>
    </p>
    <p>
        <label><?php esc_html_e( 'E-mail', 'company-contact' ); ?><br>
        <input type="email" name="email" required></label>
    </p>

    <p><?php esc_html_e( 'Message', 'company-contact' ); ?></p>
    <p><button type="button" data-cmd="bold"><b>B</b></button>
       <button type="button" data-cmd="italic"><i>I</i></button></p>
    <div class="cc-message" contenteditable="true" style="border:1px solid #999;min-height:100px;padding:8px"></div>

        <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
        <input type="hidden" name="ts" value="<?php echo esc_attr( time() ); ?>">

        <p><button type="submit"><?php esc_html_e( 'Send', 'company-contact' ); ?></button></p>

</form>