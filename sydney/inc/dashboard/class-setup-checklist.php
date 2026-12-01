<?php
/**
 * Setup Checklist: the admin page that carries a new site through setup.
 *
 * The items of the three actionable sections drive progress; the
 * promotional sections below them never count. The engine, its config and the admin
 * hooks live in setup-checklist/; Sydney_Dashboard registers and renders the
 * page (html-setup-checklist.php).
 *
 * @package Sydney
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Required from here rather than functions.php so the folder stays self-contained.
require_once __DIR__ . '/setup-checklist/class-setup-checklist-config.php';
require_once __DIR__ . '/setup-checklist/class-setup-checklist-plugins.php';
require_once __DIR__ . '/setup-checklist/class-setup-checklist-detector.php';
require_once __DIR__ . '/setup-checklist/class-setup-checklist-promotions.php';
require_once __DIR__ . '/setup-checklist/class-setup-checklist-customizer.php';
require_once __DIR__ . '/setup-checklist/class-setup-checklist-admin.php';

/**
 * Coordinates the Setup Checklist.
 */
class Sydney_Setup_Checklist {

	/**
	 * Admin page slug.
	 */
	const PAGE_SLUG = 'sydney-setup-checklist';

	/**
	 * User meta key set when an admin dismisses the checklist.
	 */
	const DISMISSED_META_KEY = 'sydney_setup_checklist_dismissed';

	/**
	 * Set once for sites that switch to Sydney from another theme.
	 */
	const ELIGIBLE_OPTION = 'sydney_setup_checklist_eligible';

	/**
	 * Set the first time an admin acts on the checklist.
	 */
	const USED_OPTION = 'sydney_setup_checklist_used';

	/**
	 * Singleton instance.
	 *
	 * @var Sydney_Setup_Checklist|null
	 */
	private static $instance = null;

	/**
	 * Completion detector.
	 *
	 * @var Sydney_Setup_Checklist_Detector
	 */
	private $detector;

	/**
	 * Promotional card resolver.
	 *
	 * @var Sydney_Setup_Checklist_Promotions
	 */
	private $promotions;

	/**
	 * Resolved actionable sections for the current request.
	 *
	 * @var array|null
	 */
	private $actionable_sections = null;

	/**
	 * Gets the singleton instance.
	 *
	 * @return Sydney_Setup_Checklist
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->detector   = new Sydney_Setup_Checklist_Detector();
		$this->promotions = new Sydney_Setup_Checklist_Promotions();
	}

	/**
	 * Actionable sections with visibility and completion applied.
	 *
	 * Items that do not apply to the site (WooCommerce-only items without
	 * WooCommerce) are dropped, so they count neither towards their section nor
	 * towards progress. A section is complete when every item left in it is.
	 *
	 * @return array
	 */
	public function get_actionable_sections() {
		if ( null !== $this->actionable_sections ) {
			return $this->actionable_sections;
		}

		$sections = Sydney_Setup_Checklist_Config::get_actionable_sections();

		foreach ( $sections as $section_key => $section ) {
			$items = isset( $section['items'] ) && is_array( $section['items'] ) ? $section['items'] : array();

			foreach ( $items as $item_key => $item ) {
				if ( ! $this->is_item_visible( $item ) ) {
					unset( $items[ $item_key ] );
					continue;
				}

				$completion  = isset( $item['completion'] ) ? sanitize_key( $item['completion'] ) : '';
				$is_complete = '' !== $completion && $this->detector->is_complete( $completion );

				$items[ $item_key ]['is_complete'] = $is_complete;

				if ( ! $is_complete ) {
					$items[ $item_key ] = $this->resolve_plugin_action( $items[ $item_key ] );
				}
			}

			if ( empty( $items ) ) {
				unset( $sections[ $section_key ] );
				continue;
			}

			$sections[ $section_key ]['items']       = $items;
			$sections[ $section_key ]['is_complete'] = $this->are_items_complete( $items );
		}

		$this->actionable_sections = $sections;

		return $this->actionable_sections;
	}

	/**
	 * Promotional sections with live plugin and edition state applied.
	 *
	 * @return array
	 */
	public function get_promotional_sections() {
		return $this->promotions->get_sections();
	}

	/**
	 * Item-level progress over every visible actionable item. The sidebar bar
	 * and the page header both read it.
	 *
	 * @return array{completed: int, total: int, percentage: int}
	 */
	public function get_progress() {
		$total     = 0;
		$completed = 0;

		foreach ( $this->get_actionable_sections() as $section ) {
			foreach ( $section['items'] as $item ) {
				$total++;

				if ( ! empty( $item['is_complete'] ) ) {
					$completed++;
				}
			}
		}

		return array(
			'completed'  => $completed,
			'total'      => $total,
			'percentage' => $total ? (int) round( ( $completed / $total ) * 100 ) : 0,
		);
	}

	/**
	 * Records a completion signal for the current admin.
	 *
	 * @param string $completion Completion signal key.
	 * @return bool
	 */
	public function record_completion( $completion ) {
		$recorded = $this->detector->record_complete( $completion );

		if ( $recorded ) {
			$this->actionable_sections = null;
		}

		return $recorded;
	}

	/**
	 * Whether the current admin dismissed the checklist.
	 *
	 * @return bool
	 */
	public function is_dismissed() {
		$user_id = get_current_user_id();

		if ( ! $user_id ) {
			return false;
		}

		return (bool) get_user_meta( $user_id, self::DISMISSED_META_KEY, true );
	}

	/**
	 * Dismisses the checklist for the current admin.
	 *
	 * @return bool
	 */
	public function dismiss() {
		$user_id = get_current_user_id();

		if ( ! $user_id ) {
			return false;
		}

		return (bool) update_user_meta( $user_id, self::DISMISSED_META_KEY, 1 );
	}

	/**
	 * Whether the site gets the checklist.
	 *
	 * Gated by the `sydney_setup_checklist_eligible` option, which is set once
	 * via `after_switch_theme` for sites newly activating Sydney from a
	 * non-Sydney theme. Existing sites that update into this feature never
	 * become eligible. The `sydney_dashboard_show_setup_tab` filter, named
	 * after the dashboard tab this page replaced, overrides that resolved value
	 * either way: pass true to force-show the page, false to hide it.
	 *
	 * @return bool
	 */
	public function is_enabled() {
		return (bool) apply_filters( 'sydney_dashboard_show_setup_tab', (bool) get_option( self::ELIGIBLE_OPTION ) );
	}

	/**
	 * Whether the current user gets the checklist page.
	 *
	 * @return bool
	 */
	public function is_available() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return false;
		}

		if ( sydney_is_white_labelled() ) {
			return false;
		}

		return $this->is_enabled() && ! $this->is_dismissed();
	}

	/**
	 * The checklist page URL.
	 *
	 * @return string
	 */
	public function get_page_url() {
		return admin_url( 'admin.php?page=' . self::PAGE_SLUG );
	}

	/**
	 * The submenu label with the progress bar under it.
	 *
	 * @return string
	 */
	public function get_menu_title() {
		$progress = $this->get_progress();

		return sprintf(
			'<span class="sydney-setup-checklist-menu-label">%1$s<span class="sydney-setup-checklist-menu-progress" aria-hidden="true"><span style="width:%2$d%%"></span></span></span>',
			esc_html__( 'Setup Checklist', 'sydney' ),
			absint( $progress['percentage'] )
		);
	}

	/**
	 * Applies the install or activate action to an incomplete plugin item.
	 *
	 * @param array $item Checklist item.
	 * @return array
	 */
	private function resolve_plugin_action( $item ) {
		$plugin_path = isset( $item['plugin_path'] ) ? (string) $item['plugin_path'] : '';

		if ( '' === $plugin_path ) {
			return $item;
		}

		// An installed paid edition is activated rather than installing the free one beside it.
		$alternatives = isset( $item['plugin_alternatives'] ) ? (array) $item['plugin_alternatives'] : array();

		foreach ( $alternatives as $alternative_slug => $alternative_path ) {
			if ( Sydney_Setup_Checklist_Plugins::is_installed( $alternative_path ) ) {
				$item['plugin_slug'] = $alternative_slug;
				$item['plugin_path'] = $alternative_path;
				$plugin_path         = $alternative_path;
				break;
			}
		}

		$is_inactive = 'inactive' === Sydney_Setup_Checklist_Plugins::get_status( $plugin_path );

		$item['plugin_action'] = $is_inactive ? 'activate' : 'install';

		if ( $is_inactive ) {
			$item['action_label'] = __( 'Activate', 'sydney' );
		}

		return $item;
	}

	/**
	 * Whether an item applies to the current site.
	 *
	 * @param array $item Checklist item.
	 * @return bool
	 */
	private function is_item_visible( $item ) {
		if ( empty( $item['requires_woocommerce'] ) ) {
			return true;
		}

		return Sydney_Setup_Checklist_Config::is_woocommerce_active();
	}

	/**
	 * Whether every item in a section is complete.
	 *
	 * @param array $items Visible checklist items.
	 * @return bool
	 */
	private function are_items_complete( $items ) {
		foreach ( $items as $item ) {
			if ( empty( $item['is_complete'] ) ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Flip the "the user actually interacted with the checklist" flag.
	 * Idempotent: only writes the first time.
	 */
	public static function mark_used() {
		if ( ! get_option( self::USED_OPTION ) ) {
			update_option( self::USED_OPTION, 1, false );
		}
	}

	/**
	 * Add checklist engagement signals to the weekly usage snapshot.
	 *
	 * @param array $data Existing snapshot payload.
	 * @return array
	 */
	public static function add_usage_tracking_data( $data ) {
		$data['athemes_sydney_checklist_eligible'] = (int) (bool) get_option( 'sydney_setup_checklist_eligible' );
		$data['athemes_sydney_checklist_used']     = (int) (bool) get_option( self::USED_OPTION );
		return $data;
	}
}

add_filter( 'sydney_usage_tracking_data', array( 'Sydney_Setup_Checklist', 'add_usage_tracking_data' ) );
