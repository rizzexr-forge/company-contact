<?php
defined( 'ABSPATH' ) || exit;

class CC_Hubspot {

    public static function create_contact( $data ) {
        if ( ! defined( 'CC_HUBSPOT_TOKEN' ) ) {
            return new WP_Error( 'cc_no_token', 'HubSpot token is missing' );
        }

        $response = wp_remote_post(
            'https://api.hubapi.com/crm/v3/objects/contacts',
            array(
                'headers' => array(
                    'Authorization' => 'Bearer' . CC_HUBSPOT_TOKEN,
                    'Content-Type'  => 'application/json',
                ),
                'body'              => wp_json_encode(
                    array(
                        'properties'    => array(
                            'email'     => $data['email'],
                            'firstname' => $data['first_name'],
                            'lastname'  => $data['last_name'],
                        ),
                    )
                ),
            )
        );

        if ( is_wp_error( $response ) ) {
            return $response;
        }

        if ( 201 !== wp_remote_retrieve_response_code( $response ) ) {
            return new WP_Error( 'cc_hubspot', 'HubSpot request failed' );
        }

        $body = json_decode( wp_remote_retrieve_body( $response ), true );
        return $body['id'];
    }

}