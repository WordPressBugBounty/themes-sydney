<?php
/**
 * Setup Checklist admin integration.
 *
 * The page itself is registered and rendered by Sydney_Dashboard, inside the
 * dashboard shell. This class handles what happens around it: the Review
 * Pages acknowledgement, dismissal, the sidebar progress bar and the Starter
 * Sites wizard's return link.
 *
 * @package Sydney
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin hooks for the Setup Checklist.
 */
class Sydney_Setup_Checklist_Admin {

	/**
	 * Starter Sites onboarding wizard script handle.
	 */
	const ONBOARDING_SCRIPT_HANDLE = 'atss-onboarding-wizard';

	/**
	 * Constructor.
	 */
	public function __construct() {
		if ( ! is_admin() ) {
			return;
		}

		add_action( 'admin_menu', array( $this, 'maybe_record_completion' ), 1 );
		add_action( 'admin_post_sydney_dismiss_setup_checklist', array( $this, 'handle_dismissal' ) );
		add_action( 'admin_head', array( $this, 'print_menu_progress_style' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'set_onboarding_dashboard_url' ), 100 );
	}

	/**
	 * Records the Review Pages acknowledgement when the page list is opened
	 * from its checklist link.
	 *
	 * Runs on admin_menu at priority 1, before the dashboard builds the
	 * submenu label, so the sidebar progress bar includes this completion.
	 *
	 * @return void
	 */
	public function maybe_record_completion() {
		if ( empty( $_GET['sydney_setup_checklist_complete'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		$completion = sanitize_key( wp_unslash( $_GET['sydney_setup_checklist_complete'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( 'review_pages' !== $completion ) {
			return;
		}

		$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

		if ( ! wp_verify_nonce( $nonce, 'sydney_setup_checklist_complete_' . $completion ) ) {
			return;
		}

		$checklist = Sydney_Setup_Checklist::instance();

		if ( ! $checklist->is_available() ) {
			return;
		}

		$checklist->record_completion( $completion );
	}

	/**
	 * Dismisses the checklist for the current admin and returns to the
	 * Theme Dashboard.
	 *
	 * @return void
	 */
	public function handle_dismissal() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to dismiss this checklist.', 'sydney' ) );
		}

		check_admin_referer( 'sydney_dismiss_setup_checklist' );

		Sydney_Setup_Checklist::instance()->dismiss();

		wp_safe_redirect( admin_url( 'admin.php?page=sydney-dashboard' ) );
		exit;
	}

	/**
	 * Styles the progress bar under the Setup Checklist menu label.
	 *
	 * Printed on every admin screen, because the menu is global and the
	 * dashboard stylesheet only loads on Sydney's own screens. The colors are
	 * literals for the same reason: the dashboard tokens are not there.
	 *
	 * @return void
	 */
	public function print_menu_progress_style() {
		if ( ! Sydney_Setup_Checklist::instance()->is_available() ) {
			return;
		}
		?>
		<style id="sydney-setup-checklist-menu">
			#adminmenu .sydney-setup-checklist-menu-label {
				display: block;
			}
			#adminmenu .sydney-setup-checklist-menu-progress {
				display: block;
				height: 4px;
				margin: 8px 0;
				border-radius: 2px;
				background: #1d2327;
			}
			#adminmenu .sydney-setup-checklist-menu-progress span {
				display: block;
				height: 100%;
				min-width: 4px;
				border-radius: 2px;
				background: #00ba37;
			}
			/* The separator sits on the item, below its link, so the link's hover bar stops at it. */
			#adminmenu .wp-submenu li:has(> a .sydney-setup-checklist-menu-progress) {
				margin-bottom: 6px;
				border-bottom: 1px solid #2c3338;
			}
		</style>
		<?php
	}

	/**
	 * Sends the Starter Sites wizard back to the checklist when it is closed
	 * or completed. The wizard reads atssOnboarding.dashboardUrl for both.
	 *
	 * @param string $hook Current admin page hook suffix.
	 * @return void
	 */
	public function set_onboarding_dashboard_url( $hook ) {
		if ( false === strpos( (string) $hook, 'atss-onboarding-wizard' ) ) {
			return;
		}

		$checklist = Sydney_Setup_Checklist::instance();

		if ( ! $checklist->is_available() || ! wp_script_is( self::ONBOARDING_SCRIPT_HANDLE, 'enqueued' ) ) {
			return;
		}

		wp_add_inline_script(
			self::ONBOARDING_SCRIPT_HANDLE,
			'if ( window.atssOnboarding ) { window.atssOnboarding.dashboardUrl = ' . wp_json_encode( esc_url_raw( $checklist->get_page_url() ) ) . '; }',
			'before'
		);
	}
}

new Sydney_Setup_Checklist_Admin();
