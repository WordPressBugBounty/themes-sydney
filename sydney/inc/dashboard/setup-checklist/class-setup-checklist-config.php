<?php
/**
 * Setup Checklist configuration.
 *
 * @package Sydney
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Loads the Setup Checklist configuration.
 *
 * The engine keeps task definitions, Customizer mappings, promotional content
 * and the theme Pro integration in config/ so the runtime stays the same as
 * the one Botiga ships and only the data differs.
 */
class Sydney_Setup_Checklist_Config {

	/**
	 * Gets the actionable checklist sections.
	 *
	 * @return array
	 */
	public static function get_actionable_sections() {
		return self::load_config( 'actionable' );
	}

	/**
	 * Gets the promotional checklist sections.
	 *
	 * @return array
	 */
	public static function get_promotional_sections() {
		return self::load_config( 'promotions' );
	}

	/**
	 * Gets the Customizer completion mappings.
	 *
	 * @return array
	 */
	public static function get_customizer_completions() {
		return self::load_config( 'customizer' );
	}

	/**
	 * Gets the theme integration settings.
	 *
	 * @return array
	 */
	public static function get_theme_config() {
		return self::load_config( 'theme' );
	}

	/**
	 * Builds a Customizer section URL.
	 *
	 * @param string $section_id Customizer section ID.
	 * @return string
	 */
	public static function customizer_section_url( $section_id ) {
		return add_query_arg( 'autofocus[section]', $section_id, admin_url( 'customize.php' ) );
	}

	/**
	 * Builds a Customizer panel URL.
	 *
	 * @param string $panel_id Customizer panel ID.
	 * @return string
	 */
	public static function customizer_panel_url( $panel_id ) {
		return add_query_arg( 'autofocus[panel]', $panel_id, admin_url( 'customize.php' ) );
	}

	/**
	 * Header deep link: the builder's wrapper section, or the legacy header
	 * section when the header/footer builder module is off.
	 *
	 * @return string
	 */
	public static function header_url() {
		if ( self::is_hf_builder_active() ) {
			return self::customizer_section_url( 'sydney_section_hb_wrapper' );
		}

		return self::customizer_section_url( 'sydney_section_main_header' );
	}

	/**
	 * Footer deep link: the builder's wrapper section, or the legacy footer
	 * widgets section when the header/footer builder module is off.
	 *
	 * @return string
	 */
	public static function footer_url() {
		if ( self::is_hf_builder_active() ) {
			return self::customizer_section_url( 'sydney_section_fb_wrapper' );
		}

		return self::customizer_section_url( 'sydney_section_footer_widgets' );
	}

	/**
	 * Review Pages acknowledgement URL. The page list records the completion
	 * when it is opened through this link.
	 *
	 * @return string
	 */
	public static function review_pages_url() {
		$url = add_query_arg(
			array(
				'post_type'                       => 'page',
				'sydney_setup_checklist_complete' => 'review_pages',
			),
			admin_url( 'edit.php' )
		);

		return wp_nonce_url( $url, 'sydney_setup_checklist_complete_review_pages' );
	}

	/**
	 * Whether WooCommerce is loaded.
	 *
	 * @return bool
	 */
	public static function is_woocommerce_active() {
		return class_exists( 'WooCommerce' );
	}

	/**
	 * Whether the header/footer builder module is active.
	 *
	 * @return bool
	 */
	private static function is_hf_builder_active() {
		return class_exists( 'Sydney_Modules' ) && Sydney_Modules::is_module_active( 'hf-builder' );
	}

	/**
	 * Loads one config file.
	 *
	 * @param string $name Config file name without extension.
	 * @return array
	 */
	private static function load_config( $name ) {
		$path = __DIR__ . '/config/' . $name . '.php';

		if ( ! is_readable( $path ) ) {
			return array();
		}

		$config = require $path; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound

		return is_array( $config ) ? $config : array();
	}
}
