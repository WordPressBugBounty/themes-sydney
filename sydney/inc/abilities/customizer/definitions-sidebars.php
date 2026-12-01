<?php
/**
 * Declarative definition map for the sidebar-layout abilities.
 *
 * Loaded by Sydney_Abilities_Sidebars to build sydney/get-sidebars and
 * sydney/update-sidebars. Sectioned, not flat: 'archive' pins the one
 * context that is NOT dynamically generated from post types (see
 * context_map()) and carries its own enabled/position fallback; 'defaults'
 * pins the shared fallback every per-post-type pair falls back to. Sites that
 * predate the redesign start with the sidebar enabled, new sites with it off.
 * The defaults are pinned to inc/customizer/options/blog.php:620-644 and the
 * design defaults list (archive) and inc/customizer/options/layouts.php:99-124
 * (per post type) by AbilitiesDefinitionsCanonTest — drift fails CI.
 * EXCLUDED_POST_TYPES stays a class const on Sydney_Abilities_Sidebars — it
 * is an ability-scope decision, not customizer canon.
 *
 * @package Sydney
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

return array(
	'archive'  => array(
		'enabled_mod'  => 'sidebar_archives',
		'position_mod' => 'sidebar_archives_position',
		'defaults'     => array(
			'enabled'  => sydney_is_legacy_design() ? 1 : 0,
			'position' => 'sidebar-right',
		),
	),
	'defaults' => array(
		'enabled'  => sydney_is_legacy_design() ? 1 : 0,
		'position' => 'sidebar-right',
	),
);
