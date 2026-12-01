<?php
/**
 * Setup Checklist Customizer tracking.
 *
 * @package Sydney
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Records checklist completions from Customizer saves.
 *
 * A save completes an item when it changes a setting whose control sits in a
 * mapped section, in a section whose id starts with a mapped prefix, or in a
 * section inside a mapped panel (config/customizer.php).
 */
class Sydney_Setup_Checklist_Customizer {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'customize_save_after', array( $this, 'record_completions' ) );
	}

	/**
	 * Records the completion signals for the sections the save touched.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @return void
	 */
	public function record_completions( $wp_customize ) {
		$checklist = Sydney_Setup_Checklist::instance();

		if ( ! $checklist->is_available() ) {
			return;
		}

		$changed_values = $wp_customize->unsanitized_post_values(
			array(
				'exclude_post_data' => true,
				'exclude_changeset' => false,
			)
		);

		if ( empty( $changed_values ) ) {
			return;
		}

		$config           = Sydney_Setup_Checklist_Config::get_customizer_completions();
		$changed_settings = array_fill_keys( array_keys( $changed_values ), true );
		$completions      = array();

		foreach ( $wp_customize->controls() as $control ) {
			if ( ! $this->control_has_changed_setting( $control, $changed_settings ) ) {
				continue;
			}

			$completion = $this->get_completion_for_section( (string) $control->section, $wp_customize, $config );

			if ( '' !== $completion ) {
				$completions[ $completion ] = true;
			}
		}

		foreach ( array_keys( $completions ) as $completion ) {
			$checklist->record_completion( $completion );
		}
	}

	/**
	 * Whether a control references a changed setting.
	 *
	 * @param WP_Customize_Control $control          Customizer control.
	 * @param array                $changed_settings Changed setting ids as keys.
	 * @return bool
	 */
	private function control_has_changed_setting( $control, $changed_settings ) {
		if ( empty( $control->settings ) ) {
			return false;
		}

		foreach ( $control->settings as $setting ) {
			$setting_id = $setting instanceof WP_Customize_Setting ? $setting->id : (string) $setting;

			if ( isset( $changed_settings[ $setting_id ] ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Maps a Customizer section to a completion signal: the exact section
	 * first, then a section prefix, then the section's panel.
	 *
	 * @param string               $section_id   Customizer section id.
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param array                $config       Customizer completion config.
	 * @return string Completion signal, or '' when the section maps to none.
	 */
	private function get_completion_for_section( $section_id, $wp_customize, $config ) {
		$sections = isset( $config['sections'] ) && is_array( $config['sections'] ) ? $config['sections'] : array();
		$prefixes = isset( $config['section_prefixes'] ) && is_array( $config['section_prefixes'] ) ? $config['section_prefixes'] : array();
		$panels   = isset( $config['panels'] ) && is_array( $config['panels'] ) ? $config['panels'] : array();

		if ( isset( $sections[ $section_id ] ) ) {
			return $sections[ $section_id ];
		}

		foreach ( $prefixes as $prefix => $completion ) {
			if ( 0 === strpos( $section_id, $prefix ) ) {
				return $completion;
			}
		}

		$section = $wp_customize->get_section( $section_id );

		if ( ! $section || empty( $section->panel ) ) {
			return '';
		}

		$panel_id = (string) $section->panel;

		return isset( $panels[ $panel_id ] ) ? $panels[ $panel_id ] : '';
	}
}

new Sydney_Setup_Checklist_Customizer();
