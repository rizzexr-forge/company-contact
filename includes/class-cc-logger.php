<?php
defined( 'ABSPATH' ) || exit;

class CC_Logger {

    public static function table_name() {
        global $wpdb;
        return $wpdb->prefix . 'cc_logs';
    }

    public static function retention_days() {
        return 30;
    }

    public static function create_table() {
        global $wpdb;

        $table = self::table_name();
        $charset = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            created_at datetime NOT NULL,
            email varchar(190) NOT NULL,
            result varchar(32) NOT NULL DEFAULT '',
            hubspot_id varchar(64) NOT NULL DEFAULT '',
            user_ip varchar(45) NOT NULL DEFAULT '',
            PRIMARY KEY  (id),
            KEY created_at (created_at)
        ) $charset";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );

    }

}