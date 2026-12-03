<?php defined( 'ABSPATH' ) || exit; ?>
<form class="cc-form"
    data-url="<?php echo esc_url( rest_url( 'company/v1/contact' ) ); ?>"
    data-nonce="<?php echo esc_attr( wp_create_nonce( 'wp_rest' ) ); ?>">    

    <p>
        <label>First Name<br>
        <input type="text" name="first_name" required></label>
    </p>
    <p>
        <label>Last Name<br>
        <input type="text" name="last_name" required></label>
    </p>
    <p>
        <label>Subject<br>
        <input type="text" name="subject" required></label>
    </p>
    <p>
        <label>E-mail<br>
        <input type="email" name="email" required></label>
    </p>

    <p>Message</p>
    <p><button type="button" data-cmd="bold"><b>B</b></button>
       <button type="button" data-cmd="italic"><i>I</i></button></p>
    <div class="cc-message" contenteditable="true" style="border:1px solid #999;min-height:100px;padding:8px"></div>

        <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
        <input type="hidden" name="ts" value="<?php echo esc_attr( time() ); ?>">

        <p><button type="submit">Send</button></p>

</form>