<?php
/**
 * Setup Checklist Customizer completions.
 *
 * Maps the section a changed control sits in to the completion signal a
 * Customizer save records. Exact section ids are checked first, then section
 * id prefixes, then the panel the section belongs to.
 *
 * @package Sydney
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'sections'         => array(
		'sydney_section_main_header'     => 'header_customized',
		'sydney_section_mobile_header'   => 'header_customized',
		'sydney_section_top_bar'         => 'header_customized',
		'sydney_footer_contact'          => 'footer_customized',
		'colors'                         => 'brand_style_customized',
		'sydney_cpt_page'                => 'page_layout_customized',
		'woocommerce_product_catalog'    => 'shop_customized',
		'sydney_section_catalog_general' => 'shop_customized',
		'sydney_section_single_product'  => 'product_customized',
		'sydney_section_shop_cart'       => 'cart_customized',
		'sydney_section_blog_archives'   => 'blog_customized',
		'sydney_section_blog_singles'    => 'blog_customized',
	),
	'section_prefixes' => array(
		'sydney_section_hb_'         => 'header_customized',
		'sydney_section_fb_'         => 'footer_customized',
		'sydney_section_footer_'     => 'footer_customized',
		'sydney_section_typography_' => 'brand_style_customized',
	),
	'panels'           => array(
		'sydney_panel_global_styles' => 'brand_style_customized',
		'sydney_panel_header'        => 'header_customized',
		'sydney_panel_footer'        => 'footer_customized',
		'sydney_panel_blog'          => 'blog_customized',
	),
);
