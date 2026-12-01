<?php
/**
 * Defaults that depend on the design a site started on, kept in one list.
 *
 * Code reads a setting with the default it always had, for example
 * get_theme_mod( 'h6_font_size_desktop', 16 ). When the site's design version
 * lists its own default for that setting and nothing is saved for it, the read
 * returns the listed value, and the Customizer shows it as the setting's
 * default. A saved value always wins. Design 1 lists nothing, so sites that
 * predate the redesign read exactly what they read before. A later redesign
 * adds its own version to the list.
 *
 * A read that passes null or '__sydney_default__' as its default asks whether
 * the setting is saved, so it gets that default back unchanged.
 *
 * Color links stay out of the list. The Customizer clears a link's default
 * when the owner saved their own color, see
 * Sydney_Custom_CSS::drop_overridden_color_links(), and a listed default would
 * bring the link back on every read. A link that depends on the design is set
 * in Sydney_Custom_CSS::get_default_color_links() and in the registration of
 * its link setting.
 *
 * @package Sydney
 */

/**
 * Design version => setting => default.
 *
 * @return array
 */
function sydney_design_defaults() {
	return array(
		2 => array(
			'enable_preloader'              => 0,
			'blog_layout'                   => 'layout3',
			'perf_google_fonts_local'       => 1,
			'sydney_enable_page_min_height' => true,
			'site_title_font_size_desktop'  => 24,
			// Most sizes equal the registered default. They are listed so a read
			// that passes no default, like the Style Book's, gets the size, and
			// so Pro's Heading 2 matches free's.
			'h1_font_size_desktop'          => 48,
			'h2_font_size_desktop'          => 38,
			'h3_font_size_desktop'          => 32,
			'h4_font_size_desktop'          => 24,
			'h5_font_size_desktop'          => 20,
			'h6_font_size_desktop'          => 18,
			// Larger than the registered tablet and mobile sizes, except Heading 2 on
			// tablet, listed so the set is complete.
			'h2_font_size_tablet'           => 32,
			'h2_font_size_mobile'           => 26,
			'h3_font_size_tablet'           => 26,
			'h3_font_size_mobile'           => 22,
			'h4_font_size_tablet'           => 22,
			'h4_font_size_mobile'           => 20,
			'h5_font_size_tablet'           => 18,
			'h5_font_size_mobile'           => 18,
			'h6_font_size_tablet'           => 17,
			'h6_font_size_mobile'           => 17,
			'body_font_size_desktop'        => 16,
			// A plain white, not linked to Global Color 9 on new sites, see
			// Sydney_Custom_CSS::get_default_color_links(). Dark mode flips it,
			// see Sydney_Pro_Color_Scheme::literal_defaults().
			'sydney_header_row__main_header_row_sticky_background_color' => '#ffffff',
			// The JSON the Typography control saves. 'regular' is how the
			// control names weight 400, so it shows the weight selected.
			'sydney_headings_font'          => '{"font":"Inter","regularweight":"600","category":"sans-serif"}',
			'sydney_body_font'              => '{"font":"Inter","regularweight":"regular","extraweights":["500"],"category":"sans-serif"}',
			// Dark mode flips it, see Sydney_Pro_Color_Scheme::literal_defaults().
			'sydney_header_row__main_header_row_background_color' => '#ffffff',
			// The transparent header prints an unsaved row color as an empty
			// value, which would let the white row show through.
			'sydney_header_row__main_header_row_transparent_background_color' => 'rgba(255,255,255,0)',
			// The boxed cards paint --sydney-surface-background, which Dark mode darkens.
			'blog_archive_boxed_content'    => 'boxed',
			// The palette. Global Colors 1 and 2 keep their values.
			// sydney_get_global_color_defaults() returns these too.
			'global_color_3'                => '#3A4250',
			'global_color_4'                => '#10141C',
			'global_color_5'                => '#626B7A',
			'global_color_6'                => '#10141C',
			'global_color_7'                => '#F1F2F3',
			'global_color_8'                => '#DADDE1',
			'global_color_9'                => '#F9FAFB',
			// Copies of a palette color read with their old literal. The linked
			// two print the global's variable: their literal is what the
			// Customizer's clear button restores.
			'loop_post_text_color'          => '#3A4250',
			'loop_post_title_color'         => '#10141C',
			'shop_archive_header_title_color' => '#10141C',
			// Pro footer surfaces, Global Color 6: the overlay over a footer
			// background image and the separator band.
			'footer_background_overlay'     => 'rgba(16, 20, 28, 90%)',
			'footer_separator_shape_color'  => '#10141C',
			// Corner radius. Unsaved, these round with --sydney-radius through
			// the stylesheet. Listed so the Customizer's sliders show the radius.
			'buttons_radius'                => sydney_design_radius(),
			'scrolltop_radius'              => sydney_design_radius(),
			// WooCommerce: product card, card image and category tile corners.
			// Unsaved, these round with --sydney-radius through the WooCommerce
			// stylesheet. Listed so the Customizer's sliders show the radius.
			'shop_product_card_radius'      => sydney_design_radius(),
			'shop_product_card_thumb_radius' => sydney_design_radius(),
			'shop_categories_radius'        => sydney_design_radius(),
			// Type treatments. -0.03em of each heading's own size.
			'headings_letter_spacing'       => -0.03,
			'headings_letter_spacing_unit'  => 'em',
			'body_line_height'              => 1.6,
			// Spacing on the 5px scale. Existing sites keep the old values.
			'footer_widgets_padding_desktop' => 100,
			'single_post_image_spacing'     => 40,
			'single_post_meta_spacing'      => 25,
			'shop_product_element_spacing'  => 10,
			'header_custom_item_btn_tb_padding' => 10,
			'header_custom_item_btn_lr_padding' => 10,
			'table_cell_padding'            => 10,
			// Page wrapper padding.
			'wrapper_top_padding'           => 60,
			'wrapper_bottom_padding'        => 60,
			// Single posts use the narrow container. Pages stay normal.
			'post_container_layout'         => 'narrow',
			// No sidebar anywhere. Pages and the other post types read
			// sidebar_single_<type> with a default that follows the design.
			'sidebar_archives'              => 0,
			'sidebar_single_post'           => 0,
			// LearnDash's, despite the name.
			'sydney_lifter_single_course_sidebar' => 'no-sidebar',
			'sydney_lifter_single_lesson_sidebar' => 'no-sidebar',
			'sydney_learnpress_single_course_sidebar' => 'no-sidebar',
			'sydney_learnpress_course_loop_sidebar' => 'no-sidebar',
			// Header builder: no border under the main row, Big Right columns
			// on desktop, and a menu hover color. The hover's literal is
			// Global Color 1, which it is linked to, see
			// Sydney_Custom_CSS::get_default_color_links().
			'sydney_header_row__main_header_row_border_bottom_desktop' => 0,
			'sydney_header_row__main_header_row_columns_layout_desktop' => '2col-bigright',
			'shfb_main_header_color_hover'  => '#d65050',
			// Buttons: 12px text and 15px top and bottom padding, which with
			// the stylesheet's line height 1 and 2px border makes them 46px
			// high, the height of a form field.
			'button_font_size_desktop'      => 12,
			'button_font_size_tablet'       => 12,
			'button_font_size_mobile'       => 12,
			'button_top_bottom_padding_desktop' => 15,
			'button_top_bottom_padding_tablet'  => 15,
			'button_top_bottom_padding_mobile'  => 15,
			// Form fields: the text color's literal is Global Color 3, which it
			// is linked to, see Sydney_Custom_CSS::get_default_color_links().
			'color_forms_text'              => '#3A4250',
			// Buttons: a Global Color 1 background, printed for every button
			// type so element buttons, like WooCommerce's block buttons, lose
			// core's grey. Its literal is Global Color 1, which it is linked to,
			// see Sydney_Custom_CSS::get_default_color_links().
			'button_background_color'       => '#d65050',
			// Pro's shop buttons: 12px text like every other button, over the
			// 13px of their own font size setting.
			'swc_loop_button_font_size'     => 12,
			// Buttons: a solid Global Color 2 hover with white text. The
			// background's and border's literal is Global Color 2, which they
			// are linked to, see Sydney_Custom_CSS::get_default_color_links().
			'button_background_color_hover' => '#b73d3d',
			'button_border_color_hover'     => '#b73d3d',
			'button_color_hover'            => '#ffffff',
			// Builder buttons: Global Color 1, and Global Color 2 on hover, with
			// white text. The background and border literals are Global Colors 1
			// and 2, which they are linked to, see
			// Sydney_Custom_CSS::get_default_color_links().
			'shfb_button_background_color'  => '#d65050',
			'shfb_button_border_color'      => '#d65050',
			'shfb_button_background_color_hover' => '#b73d3d',
			'shfb_button_border_color_hover' => '#b73d3d',
			'shfb_button_sticky_background_color' => '#d65050',
			'shfb_button_sticky_border_color' => '#d65050',
			'shfb_button_sticky_background_color_hover' => '#b73d3d',
			'shfb_button_sticky_border_color_hover' => '#b73d3d',
			'shfb_footer_button_background_color' => '#d65050',
			'shfb_footer_button_border_color' => '#d65050',
			'shfb_footer_button_background_color_hover' => '#b73d3d',
			'shfb_footer_button_border_color_hover' => '#b73d3d',
			'shfb_footer_button_color'      => '#FFF',
			'shfb_footer_button_color_hover' => '#FFF',
			// Pro's second builder buttons: the same colors as the first ones.
			// The background and border literals are Global Colors 1 and 2,
			// which they are linked to, see
			// Sydney_Custom_CSS::get_default_color_links().
			'shfb_button2_background_color' => '#d65050',
			'shfb_button2_border_color'     => '#d65050',
			'shfb_button2_color'            => '#FFF',
			'shfb_button2_background_color_hover' => '#b73d3d',
			'shfb_button2_border_color_hover' => '#b73d3d',
			'shfb_button2_color_hover'      => '#FFF',
			'shfb_button2_sticky_background_color' => '#d65050',
			'shfb_button2_sticky_border_color' => '#d65050',
			'shfb_button2_sticky_color'     => '#FFF',
			'shfb_button2_sticky_background_color_hover' => '#b73d3d',
			'shfb_button2_sticky_border_color_hover' => '#b73d3d',
			'shfb_button2_sticky_color_hover' => '#FFF',
			'shfb_footer_button2_background_color' => '#d65050',
			'shfb_footer_button2_border_color' => '#d65050',
			'shfb_footer_button2_color'     => '#FFF',
			'shfb_footer_button2_background_color_hover' => '#b73d3d',
			'shfb_footer_button2_border_color_hover' => '#b73d3d',
			'shfb_footer_button2_color_hover' => '#FFF',
			// Footer builder: the bottom row's background and the credits
			// links' color and hover. Their literals are Global Colors 7, 3
			// and 1, which they are linked to, see
			// Sydney_Custom_CSS::get_default_color_links().
			'sydney_footer_row__below_footer_row_background_color' => '#F1F2F3',
			'sydney_section_fb_component__copyright_links_color'  => '#3A4250',
			'sydney_section_fb_component__copyright_links_color_hover' => '#d65050',
			// Content links and their hover. Their literals are Global Colors 4
			// and 1, which they are linked to, see
			// Sydney_Custom_CSS::get_default_color_links().
			'color_link_default'            => '#10141C',
			'color_link_hover'              => '#d65050',
			// Archive post titles and post meta sizes, on archives and single posts.
			'loop_post_title_size_desktop'  => 20,
			'loop_post_title_size_tablet'   => 20,
			'loop_post_title_size_mobile'   => 20,
			'loop_post_meta_size_desktop'   => 14,
			'loop_post_meta_size_tablet'    => 14,
			'loop_post_meta_size_mobile'    => 14,
			'single_post_meta_size_desktop' => 14,
			'single_post_meta_size_tablet'  => 14,
			'single_post_meta_size_mobile'  => 14,
			// Post meta: the author's avatar before the name, on archives and
			// single posts.
			'show_avatar'                   => 1,
		),
	);
}

/**
 * The corner radius of new sites, in px.
 *
 * The one place the number lives. New sites print it as --sydney-radius,
 * which rounds every element the owner has not given a radius of its own,
 * and the list above gives it to the radius settings of buttons, the back to
 * top button and WooCommerce's cards, card images and category tiles, so
 * their Customizer sliders show it.
 *
 * @return int
 */
function sydney_design_radius() {
	return 4;
}

/**
 * The listed defaults for the design this site started on.
 *
 * @return array Setting => default.
 */
function sydney_get_site_design_defaults() {
	$defaults = sydney_design_defaults();
	$version  = sydney_get_design_version();

	return isset( $defaults[ $version ] ) ? $defaults[ $version ] : array();
}

/**
 * What a read of a setting returns on this site.
 *
 * @param mixed  $value What the read returns without the list: the saved value, or the default the caller passed.
 * @param string $name  Setting name.
 * @return mixed
 */
function sydney_design_default( $value, $name ) {
	if ( null === $value || '__sydney_default__' === $value ) {
		return $value;
	}

	$defaults = sydney_get_site_design_defaults();

	if ( ! array_key_exists( $name, $defaults ) ) {
		return $value;
	}

	// The same test get_theme_mod() makes: a mod saved as null counts as unsaved.
	$mods = get_theme_mods();

	return isset( $mods[ $name ] ) ? $value : $defaults[ $name ];
}

/**
 * Send every read of a listed setting through the list.
 *
 * Runs right after the design version is decided. Priority 1 runs the list
 * before the Customizer's preview filter at 10, so a value being previewed
 * still wins.
 *
 * @return void
 */
function sydney_apply_design_defaults() {
	foreach ( array_keys( sydney_get_site_design_defaults() ) as $name ) {
		add_filter( "theme_mod_{$name}", 'sydney_filter_design_default', 1 );
	}
}
add_action( 'after_setup_theme', 'sydney_apply_design_defaults', 1 );

/**
 * The theme_mod_{$name} filter of a listed setting.
 *
 * @param mixed $value What the read returns without the list.
 * @return mixed
 */
function sydney_filter_design_default( $value ) {
	return sydney_design_default( $value, substr( current_filter(), strlen( 'theme_mod_' ) ) );
}

/**
 * Register the listed defaults as the Customizer's defaults.
 *
 * Priority 2000 runs after the header builder registers its settings, at 1000
 * and 1010.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function sydney_customizer_design_defaults( $wp_customize ) {
	foreach ( sydney_get_site_design_defaults() as $name => $default ) {
		$setting = $wp_customize->get_setting( $name );

		if ( $setting ) {
			$setting->default = $default;
		}
	}
}
add_action( 'customize_register', 'sydney_customizer_design_defaults', 2000 );
