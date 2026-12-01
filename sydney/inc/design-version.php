<?php
/**
 * Saves the design version each site started on.
 *
 * A site with Sydney history stays on design 1, the design it was built with.
 * A site without any, or one WordPress still marks as fresh, starts on
 * SYDNEY_DESIGN_VERSION. The version is decided once, on the first request
 * that runs this code, and saved in the `sydney_design_version` option.
 * Nothing changes or deletes it afterwards, so switching themes away and back
 * keeps it. A later redesign only bumps the constant: sites that already have
 * a saved version keep it.
 *
 * @package Sydney
 */

define( 'SYDNEY_DESIGN_VERSION', 2 );

/**
 * Whether Sydney has saved something on this site before.
 *
 * Checks the theme mods of the active theme, its parent and both Sydney
 * editions for any setting WordPress does not write by itself. When those hold
 * none, one query looks for a Sydney migration flag in any theme's mods, which
 * finds history left under an inactive child theme or a renamed theme folder.
 * A query that fails counts as history: an error must never move an existing
 * site to a newer design. It runs only while the version is unsaved, so once
 * per site.
 *
 * @return bool
 */
function sydney_has_design_history() {
	// Keys WordPress writes into a theme's mods without Sydney: 0 comes from
	// core saving (array) false on activation.
	$core_keys = array( '0', 'nav_menu_locations', 'sidebars_widgets', 'custom_css_post_id' );
	$themes    = array_unique( array( get_stylesheet(), get_template(), 'sydney', 'sydney-pro-ii' ) );

	foreach ( $themes as $theme ) {
		$mods = get_option( 'theme_mods_' . $theme );

		if ( is_array( $mods ) && array() !== array_diff( array_map( 'strval', array_keys( $mods ) ), $core_keys ) ) {
			return true;
		}
	}

	global $wpdb;

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- runs once per site, the answer is saved.
	$found = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT option_id FROM {$wpdb->options} WHERE option_name LIKE %s AND option_value LIKE %s LIMIT 1",
			$wpdb->esc_like( 'theme_mods_' ) . '%',
			'%' . $wpdb->esc_like( 'sydney_migrate_' ) . '%'
		)
	);

	return null !== $found || '' !== $wpdb->last_error;
}

/**
 * The design version the site started on.
 *
 * Reads the saved version. When there is none yet, decides it and saves it: a
 * site WordPress marks as fresh starts on SYDNEY_DESIGN_VERSION without looking
 * at its history, any other site is decided from its history. WordPress sets
 * `fresh_site` on install and turns it off for good once anyone publishes a
 * post or page, saves a widget or saves the Customizer, so an existing site
 * never has it. The wordpress.org theme preview forces it on, while its
 * database may hold years of Sydney history.
 *
 * A saved value that is not a whole number of at least 1 counts as design 1:
 * an unknown value must never switch a site to a newer design.
 *
 * @return int
 */
function sydney_get_design_version() {
	$version = get_option( 'sydney_design_version' );

	if ( false === $version ) {
		$is_old  = ! get_option( 'fresh_site' ) && sydney_has_design_history();
		$version = (string) ( $is_old ? 1 : SYDNEY_DESIGN_VERSION );

		add_option( 'sydney_design_version', $version, '', true );
	}

	if ( ! is_scalar( $version ) || ! preg_match( '/^[0-9]+$/D', (string) $version ) ) {
		return 1;
	}

	return max( 1, (int) $version );
}

/**
 * Whether the site keeps the design it had before the redesign.
 *
 * @return bool
 */
function sydney_is_legacy_design() {
	return sydney_get_design_version() < 2;
}

/**
 * Decide and save the version on a fresh site's first request before Sydney
 * writes anything of its own: the review notice saves its install time on
 * after_setup_theme at priority 10, and the migrations save their flags and
 * settings into the theme mods on init, which would read as history.
 *
 * @return void
 */
function sydney_decide_design_version() {
	sydney_get_design_version();
}
add_action( 'after_setup_theme', 'sydney_decide_design_version', 0 );

/**
 * Add the body class that scopes a design's static CSS to the sites on it.
 * Design 1 adds none.
 *
 * @param array $classes Body classes.
 * @return array
 */
function sydney_design_body_class( $classes ) {
	$version = sydney_get_design_version();

	if ( $version >= 2 ) {
		$classes[] = 'sydney-design-v' . $version;
	}

	return $classes;
}
add_filter( 'body_class', 'sydney_design_body_class' );
