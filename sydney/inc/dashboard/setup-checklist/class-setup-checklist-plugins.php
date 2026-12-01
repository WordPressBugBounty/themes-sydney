<?php
/**
 * Setup Checklist plugin state helpers.
 *
 * @package Sydney
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin installation and activation state for the Setup Checklist.
 *
 * Sydney_Dashboard::get_plugin_status() is not reused: it returns nothing
 * without install_plugins, which DISALLOW_FILE_MODS takes from every admin, and
 * detection has to work for every manage_options admin. Active state is read
 * from the options, so wp-admin/includes/plugin.php is only loaded by
 * find_by_file().
 */
class Sydney_Setup_Checklist_Plugins {

	/**
	 * Cached active states for the current request.
	 *
	 * @var array<string,bool>
	 */
	private static $active = array();

	/**
	 * Cached installation states for the current request.
	 *
	 * @var array<string,bool>
	 */
	private static $installed = array();

	/**
	 * Whether a plugin is active on this site or network-active on multisite.
	 *
	 * `active_sitewide_plugins` is keyed by plugin path with the activation
	 * timestamp as the value, so the key is checked, not the value.
	 *
	 * @param string $plugin_path Plugin basename, e.g. 'wpforms-lite/wpforms.php'.
	 * @return bool
	 */
	public static function is_active( $plugin_path ) {
		if ( '' === $plugin_path ) {
			return false;
		}

		if ( array_key_exists( $plugin_path, self::$active ) ) {
			return self::$active[ $plugin_path ];
		}

		$active    = get_option( 'active_plugins', array() );
		$is_active = is_array( $active ) && in_array( $plugin_path, $active, true );

		if ( ! $is_active && is_multisite() ) {
			$sitewide  = get_site_option( 'active_sitewide_plugins', array() );
			$is_active = is_array( $sitewide ) && isset( $sitewide[ $plugin_path ] );
		}

		self::$active[ $plugin_path ] = $is_active;

		return $is_active;
	}

	/**
	 * Whether a plugin's main file is on disk.
	 *
	 * @param string $plugin_path Plugin basename.
	 * @return bool
	 */
	public static function is_installed( $plugin_path ) {
		if ( '' === $plugin_path ) {
			return false;
		}

		if ( ! array_key_exists( $plugin_path, self::$installed ) ) {
			self::$installed[ $plugin_path ] = file_exists( WP_PLUGIN_DIR . '/' . $plugin_path );
		}

		return self::$installed[ $plugin_path ];
	}

	/**
	 * Current plugin state.
	 *
	 * @param string $plugin_path Plugin basename.
	 * @return string One of 'active', 'inactive', 'not_installed'.
	 */
	public static function get_status( $plugin_path ) {
		if ( self::is_active( $plugin_path ) ) {
			return 'active';
		}

		if ( self::is_installed( $plugin_path ) ) {
			return 'inactive';
		}

		return 'not_installed';
	}

	/**
	 * Finds an installed plugin by its main file name, whatever its folder.
	 *
	 * @param string $plugin_file Plugin main file name, e.g. 'merchant-pro.php'.
	 * @return string Plugin basename, or '' when none is installed.
	 */
	public static function find_by_file( $plugin_file ) {
		if ( '' === $plugin_file ) {
			return '';
		}

		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound
		}

		foreach ( array_keys( get_plugins() ) as $plugin_path ) {
			if ( 0 === strcasecmp( basename( $plugin_path ), $plugin_file ) ) {
				return $plugin_path;
			}
		}

		return '';
	}
}
