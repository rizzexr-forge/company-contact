<?php
add_filter(
    'pre_wp_mail', 
    function ( $result, $mail ) {
        print_r( $mail );
        return true;
    },
    10,
    2
);


CC_Mailer::send(
    array(
        'first_name' => 'Ivan',
        'last_name'  => 'Ivanovich',
        'email'      => 'ivan@gmail.com',
        'subject'    => 'Hi',
        'message'    => '<b>Hello</b>'
    )
);