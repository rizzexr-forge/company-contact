<?php
/**
 * Submission log.
 *
 * @package CompanyContact
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stores and rotates the submission log.
 */
class CC_Logger {

	/**
	 * Get the log table name.
	 *
	 * @return string
	 */
	public static function table_name() {
		global $wpdb;
		return $wpdb->prefix . 'cc_logs';
	}

	/**
	 * Get the number of days logs are kept.
	 *
	 * @return int
	 */
	public static function retention_days() {
		return 30;
	}

	/**
	 * Create or update the log table.
	 */
	public static function create_table() {
		global $wpdb;

		$table   = self::table_name();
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

	/**
	 * Add a log row.
	 *
	 * @param string $email      Sender email.
	 * @param string $result     Result code.
	 * @param string $hubspot_id HubSpot contact ID.
	 * @param string $ip         Sender IP.
	 */
	public static function insert( $email, $result, $hubspot_id, $ip ) {
		global $wpdb;

		$wpdb->insert(
			self::table_name(),
			array(
				'created_at' => current_time( 'mysql', true ),
				'email'      => $email,
				'result'     => $result,
				'hubspot_id' => $hubspot_id,
				'user_ip'    => $ip,
			)
		);
	}

	/**
	 * Delete outdated rows.
	 */
	public static function rotate() {
		global $wpdb;

		$limit = gmdate( 'Y-m-d H:i:s', time() - self::retention_days() * DAY_IN_SECONDS );

		$wpdb->query(
			$wpdb->prepare( 'DELETE FROM %i WHERE created_at < %s', self::table_name(), $limit )
		);
	}

	/**
	 * Schedule the daily rotation.
	 */
	public static function schedule() {
		if ( ! wp_next_scheduled( 'cc_rotate_logs' ) ) {
			wp_schedule_event( time(), 'daily', 'cc_rotate_logs' );
		}
	}

	/**
	 * Remove the scheduled rotation.
	 */
	public static function unschedule() {
		wp_clear_scheduled_hook( 'cc_rotate_logs' );
	}
}
