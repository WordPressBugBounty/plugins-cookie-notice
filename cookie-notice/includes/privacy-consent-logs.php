<?php
// exit if accessed directly
if ( ! defined( 'ABSPATH' ) )
	exit;

/**
 * Cookie_Notice_Privacy_Consent_logs class.
 *
 * @class Cookie_Notice_Privacy_Consent_logs
 */
class Cookie_Notice_Privacy_Consent_logs {

	/**
	 * Form consents a Free app keeps. The platform stores no more once it holds this many
	 * (save_privacy_consent: not Pro and latest_privacy_consent count >= 100). DEC-058.
	 */
	const FORM_CAP = 100;

	/**
	 * Class constructor.
	 *
	 * @return void
	 */
	public function __construct() {
		// actions
		add_action( 'wp_ajax_cn_get_privacy_consent_logs', [ $this, 'get_privacy_consent_logs' ] );
	}

	/**
	 * Get privacy consent logs via AJAX request.
	 *
	 * @return void
	 */
	public function get_privacy_consent_logs() {
		// check data
		if ( ! isset( $_POST['action'], $_POST['nonce'] ) )
			wp_send_json_error();

		// valid nonce?
		if ( check_ajax_referer( 'cn-get-privacy-consent-logs', 'nonce' ) === false )
			wp_send_json_error();

		// check capability
		if ( ! current_user_can( apply_filters( 'cn_manage_cookie_notice_cap', 'manage_options' ) ) )
			wp_send_json_error();

		// only where the screen shows consent logs (multisite: the scope that serves the app)
		if ( ! Cookie_Notice()->settings->consent_logs_in_scope() )
			wp_send_json_error( Cookie_Notice()->settings->consent_logs_scope_message() );

		$data = Cookie_Notice()->welcome_api->get_privacy_consent_logs();

		// Unreachable is not empty. Without this the table renders as a clean,
		// successful "no records" during an outage.
		if ( is_wp_error( $data ) )
			wp_send_json_error( $data->get_error_message() );

		if ( is_array( $data ) )
			wp_send_json_success( $this->get_privacy_consent_logs_table( $data ) );
		else
			wp_send_json_error( $data );
	}

	/**
	 * Has this Free app reached its form consent cap, so new form consents are not saved?
	 *
	 * Reads the existing consent-logs request (Latest = 100). 100 rows back on a Free app
	 * means the platform holds its cap. Pro has no cap, so the plan is read live on every
	 * call and never cached; an upgrade hides the notice on the next page.
	 *
	 * Only the yes / no answer is cached (12 hours, keyed by app), never the rows. A failed
	 * read (WP_Error, a message string) means "no notice", cached for one hour, so an outage
	 * does not slow every plugin screen.
	 *
	 * @return bool
	 */
	public function form_cap_reached() {
		$cn = Cookie_Notice();

		if ( $cn->get_status() !== 'active' || $cn->get_subscription() === 'pro' || ! $cn->settings->consent_logs_in_scope() )
			return false;

		$app_id = isset( $cn->options['general']['app_id'] ) ? (string) $cn->options['general']['app_id'] : '';

		if ( $app_id === '' )
			return false;

		$key    = 'cn_form_cap_' . md5( $app_id );
		$cached = get_transient( $key );

		if ( $cached === 'yes' || $cached === 'no' )
			return $cached === 'yes';

		$rows    = $cn->welcome_api->get_privacy_consent_logs( [ 'timeout' => 10 ] );
		$reached = is_array( $rows ) && count( $rows ) >= self::FORM_CAP;

		set_transient( $key, $reached ? 'yes' : 'no', is_array( $rows ) ? 12 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );

		return $reached;
	}

	/**
	 * Get consent logs from specific date.
	 *
	 * @param array $data
	 *
	 * @return string
	 */
	public function get_privacy_consent_logs_table( $data ) {
		// include wp list table class if needed
		if ( ! class_exists( 'WP_List_Table' ) )
			include_once( ABSPATH . 'wp-admin/includes/class-wp-list-table.php' );

		// include consent logs list table
		include_once( COOKIE_NOTICE_PATH . '/includes/privacy-consent-logs-list-table.php' );

		// initialize list table
		$list_table = new Cookie_Notice_Privacy_Consent_Logs_List_Table( [
			'plural'	=> 'cn-privacy-consent-logs',
			'singular'	=> 'cn-privacy-consent-log',
			'ajax'		=> false
		] );

		// prepare data
		$list_table->cn_set_data( $data );

		// prepare items
		$list_table->prepare_items();

		ob_start();
		$list_table->display();
		$html = ob_get_clean();

		return $html;
	}
}
