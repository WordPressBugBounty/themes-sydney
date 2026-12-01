<?php
/**
 * Setup Checklist promotional cards.
 *
 * @package Sydney
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolves promotional card state for the Setup Checklist: badges and actions
 * come from live plugin and edition state at render time.
 */
class Sydney_Setup_Checklist_Promotions {

	/**
	 * Merchant plugin slug.
	 */
	const MERCHANT_PLUGIN_SLUG = 'merchant';

	/**
	 * Merchant plugin basename.
	 */
	const MERCHANT_PLUGIN_PATH = 'merchant/merchant.php';

	/**
	 * Merchant Pro main plugin file name.
	 */
	const MERCHANT_PRO_PLUGIN_FILE = 'merchant-pro.php';

	/**
	 * Theme integration config, loaded on first use.
	 *
	 * @var array|null
	 */
	private $theme_config = null;

	/**
	 * Gets promotional sections with runtime state applied.
	 *
	 * @return array
	 */
	public function get_sections() {
		$sections = Sydney_Setup_Checklist_Config::get_promotional_sections();

		foreach ( $sections as $section_key => $section ) {
			if ( ! empty( $section['requires_woocommerce'] ) && ! Sydney_Setup_Checklist_Config::is_woocommerce_active() ) {
				unset( $sections[ $section_key ] );
				continue;
			}

			$items = array();
			$list  = isset( $section['items'] ) && is_array( $section['items'] ) ? $section['items'] : array();

			foreach ( $list as $item_key => $item ) {
				$resolved = $this->resolve_item( $item );

				if ( ! empty( $resolved ) ) {
					$items[ $item_key ] = $resolved;
				}
			}

			if ( empty( $items ) ) {
				unset( $sections[ $section_key ] );
				continue;
			}

			$sections[ $section_key ]['items'] = $items;

			if ( 'merchant' === $section_key ) {
				$sections[ $section_key ] = $this->resolve_merchant_section( $sections[ $section_key ] );
			}

			if ( 'sydney-pro' === $section_key && $this->is_pro_active() ) {
				unset(
					$sections[ $section_key ]['footer_action_label'],
					$sections[ $section_key ]['footer_action_url']
				);
			}
		}

		return $sections;
	}

	/**
	 * Resolves a card by type.
	 *
	 * @param array $item Card configuration.
	 * @return array Empty when the card cannot be shown.
	 */
	private function resolve_item( $item ) {
		$type = isset( $item['type'] ) ? $item['type'] : '';

		if ( 'plugin' === $type ) {
			return $this->resolve_plugin_item( $item );
		}

		if ( 'theme_pro' === $type ) {
			return $this->resolve_theme_pro_item( $item );
		}

		if ( 'merchant_module' === $type ) {
			return $this->resolve_merchant_item( $item );
		}

		return array();
	}

	/**
	 * A wordpress.org plugin card: Installed when active, Activate when only
	 * installed, otherwise Install.
	 *
	 * @param array $item Card configuration.
	 * @return array
	 */
	private function resolve_plugin_item( $item ) {
		$plugin_slug = isset( $item['plugin_slug'] ) ? (string) $item['plugin_slug'] : '';
		$plugin_path = isset( $item['plugin_path'] ) ? (string) $item['plugin_path'] : '';

		if ( '' === $plugin_slug || '' === $plugin_path ) {
			return array();
		}

		if ( Sydney_Setup_Checklist_Plugins::is_active( $plugin_path ) ) {
			$item['badge_label'] = __( 'Installed', 'sydney' );
			$item['badge_class'] = 'is-installed';

			return $item;
		}

		$item['action_type'] = 'plugin';

		if ( Sydney_Setup_Checklist_Plugins::is_installed( $plugin_path ) ) {
			$item['badge_label']   = __( 'Installed', 'sydney' );
			$item['badge_class']   = 'is-installed';
			$item['action_label']  = __( 'Activate', 'sydney' );
			$item['plugin_action'] = 'activate';

			return $item;
		}

		$item['action_label']  = __( 'Install', 'sydney' );
		$item['plugin_action'] = 'install';

		return $item;
	}

	/**
	 * A Sydney Pro feature card: on Sydney Pro, Installed when its module is on
	 * and an Activate link when it is off; otherwise an external Upgrade link.
	 *
	 * @param array $item Card configuration.
	 * @return array
	 */
	private function resolve_theme_pro_item( $item ) {
		if ( $this->is_pro_active() ) {
			if ( class_exists( 'Sydney_Modules' ) && Sydney_Modules::is_module_active( $item['module_id'] ) ) {
				$item['badge_label'] = __( 'Installed', 'sydney' );
				$item['badge_class'] = 'is-installed';

				return $item;
			}

			$item['action_type']  = 'link';
			$item['action_label'] = __( 'Activate', 'sydney' );
			$item['action_url']   = wp_nonce_url(
				add_query_arg(
					array(
						'page'                                => Sydney_Setup_Checklist::PAGE_SLUG,
						'activate_module_' . $item['module_id'] => 1,
					),
					admin_url( 'admin.php' )
				),
				'sydney_modules_nonce'
			);

			return $item;
		}

		$pro         = $this->get_pro_config();
		$upgrade_url = isset( $pro['upgrade_url'] ) ? (string) $pro['upgrade_url'] : '';

		if ( '' === $upgrade_url ) {
			return $item;
		}

		$item['action_type']     = 'link';
		$item['action_label']    = isset( $pro['upgrade_label'] ) ? $pro['upgrade_label'] : __( 'Upgrade', 'sydney' );
		$item['action_url']      = $upgrade_url;
		$item['action_external'] = true;

		return $item;
	}

	/**
	 * A Merchant module card.
	 *
	 * @param array $item Card configuration.
	 * @return array
	 */
	private function resolve_merchant_item( $item ) {
		$module_id = isset( $item['module_id'] ) ? sanitize_key( $item['module_id'] ) : '';

		if ( '' === $module_id ) {
			return array();
		}

		$is_pro = ! empty( $item['pro'] );

		if ( $is_pro ) {
			$item['badge_label'] = __( 'PRO', 'sydney' );
			$item['badge_class'] = 'is-pro';
		}

		if ( ! $this->is_merchant_active() ) {
			return $this->set_merchant_plugin_action( $item );
		}

		if ( $is_pro && ! $this->is_merchant_pro_active() ) {
			return $this->set_merchant_pro_action( $item );
		}

		$item['action_type']  = 'link';
		$item['action_label'] = __( 'View Module', 'sydney' );
		$item['action_url']   = add_query_arg(
			array(
				'page'   => 'merchant',
				'module' => $module_id,
			),
			admin_url( 'admin.php' )
		);

		return $item;
	}

	/**
	 * The Merchant section footer action.
	 *
	 * @param array $section Merchant section configuration.
	 * @return array
	 */
	private function resolve_merchant_section( $section ) {
		if ( $this->is_merchant_active() ) {
			$section['footer_action_type']  = 'link';
			$section['footer_action_label'] = __( 'View All Modules', 'sydney' );
			$section['footer_action_url']   = add_query_arg(
				array(
					'page'    => 'merchant',
					'section' => 'modules',
				),
				admin_url( 'admin.php' )
			);

			return $section;
		}

		$installed = Sydney_Setup_Checklist_Plugins::is_installed( self::MERCHANT_PLUGIN_PATH );

		$section['footer_action_type']   = 'plugin';
		$section['footer_action_label']  = $installed ? __( 'Activate Merchant', 'sydney' ) : __( 'Install Merchant', 'sydney' );
		$section['footer_plugin_slug']   = self::MERCHANT_PLUGIN_SLUG;
		$section['footer_plugin_path']   = self::MERCHANT_PLUGIN_PATH;
		$section['footer_plugin_action'] = $installed ? 'activate' : 'install';

		return $section;
	}

	/**
	 * Adds the Merchant install or activation action to a card.
	 *
	 * @param array $item Card configuration.
	 * @return array
	 */
	private function set_merchant_plugin_action( $item ) {
		$installed = Sydney_Setup_Checklist_Plugins::is_installed( self::MERCHANT_PLUGIN_PATH );

		$item['action_type']   = 'plugin';
		$item['action_label']  = $installed ? __( 'Activate Merchant', 'sydney' ) : __( 'Install Merchant', 'sydney' );
		$item['plugin_slug']   = self::MERCHANT_PLUGIN_SLUG;
		$item['plugin_path']   = self::MERCHANT_PLUGIN_PATH;
		$item['plugin_action'] = $installed ? 'activate' : 'install';

		return $item;
	}

	/**
	 * Adds the Merchant Pro activation or purchase action to a card.
	 *
	 * @param array $item Card configuration.
	 * @return array
	 */
	private function set_merchant_pro_action( $item ) {
		$merchant_pro_path = Sydney_Setup_Checklist_Plugins::find_by_file( self::MERCHANT_PRO_PLUGIN_FILE );

		if ( '' !== $merchant_pro_path ) {
			$item['action_type']   = 'plugin';
			$item['action_label']  = __( 'Activate Merchant Pro', 'sydney' );
			$item['plugin_slug']   = dirname( $merchant_pro_path );
			$item['plugin_path']   = $merchant_pro_path;
			$item['plugin_action'] = 'activate';

			return $item;
		}

		$item['action_type']     = 'link';
		$item['action_label']    = __( 'Get Merchant Pro', 'sydney' );
		$item['action_url']      = 'https://athemes.com/merchant-upgrade/';
		$item['action_external'] = true;

		return $item;
	}

	/**
	 * Whether Merchant is active.
	 *
	 * @return bool
	 */
	private function is_merchant_active() {
		return defined( 'MERCHANT_VERSION' ) && Sydney_Setup_Checklist_Plugins::is_active( self::MERCHANT_PLUGIN_PATH );
	}

	/**
	 * Whether Merchant Pro is active.
	 *
	 * @return bool
	 */
	private function is_merchant_pro_active() {
		if ( ! defined( 'MERCHANT_PRO_VERSION' ) ) {
			return false;
		}

		$merchant_pro_path = Sydney_Setup_Checklist_Plugins::find_by_file( self::MERCHANT_PRO_PLUGIN_FILE );

		return '' !== $merchant_pro_path && Sydney_Setup_Checklist_Plugins::is_active( $merchant_pro_path );
	}

	/**
	 * Whether the theme's Pro edition is running.
	 *
	 * @return bool
	 */
	private function is_pro_active() {
		$pro      = $this->get_pro_config();
		$constant = isset( $pro['version_constant'] ) ? (string) $pro['version_constant'] : '';

		return '' !== $constant && defined( $constant );
	}

	/**
	 * The theme's Pro integration settings.
	 *
	 * @return array
	 */
	private function get_pro_config() {
		if ( null === $this->theme_config ) {
			$this->theme_config = Sydney_Setup_Checklist_Config::get_theme_config();
		}

		return isset( $this->theme_config['pro'] ) && is_array( $this->theme_config['pro'] ) ? $this->theme_config['pro'] : array();
	}
}
