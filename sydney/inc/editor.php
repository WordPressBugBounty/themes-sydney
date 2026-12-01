<?php

/**
 * Gutenberg support
 */

/**
 * Block classes that render heading-level HTML in the editor and should
 * therefore receive heading typography rather than body typography.
 *
 * The `wp:post-title`, `wp:query-title`, `wp:site-title` and
 * `wp:comments-title` blocks render as `<h*>` elements but do not carry
 * the `.wp-block-heading` class, so they must be listed explicitly.
 */
function sydney_editor_heading_block_classes() {
	return array(
		'wp-block-heading',
		'wp-block-post-title',
		'wp-block-query-title',
		'wp-block-site-title',
		'wp-block-comments-title',
	);
}

function sydney_editor_body_typography_selector() {
	$exclusions = '';
	foreach ( sydney_editor_heading_block_classes() as $class ) {
		$exclusions .= ':not(.' . $class . ')';
	}
	return '.editor-styles-wrapper > *' . $exclusions;
}

function sydney_editor_heading_typography_selector() {
	$selectors = array();
	foreach ( sydney_editor_heading_block_classes() as $class ) {
		$selectors[] = '.editor-styles-wrapper .' . $class;
	}
	// Headings inside other blocks too, such as Accordion, the Classic block and the comment form title, as the front end styles every h1-h6.
	$selectors[] = '.editor-styles-wrapper :is(h1,h2,h3,h4,h5,h6)';
	return implode( ', ', $selectors );
}

/**
 * The form fields core blocks print in the editor canvas: the Search field,
 * the Archives and Categories dropdowns and the comment form's fields.
 *
 * The front end styles every field. The editor styles only these, so its own
 * controls in the canvas keep their look.
 *
 * @param bool   $with_textarea Whether to include the comment form's textarea.
 * @param string $state         A pseudo-class or pseudo-element to append to each field, like ':focus'.
 * @return string
 */
function sydney_editor_form_field_selector( $with_textarea = true, $state = '' ) {
	$fields = array(
		'.wp-block-search__input',
		'.wp-block-archives select',
		'.wp-block-categories select',
		'.wp-block-post-comments-form input[type="text"]',
		'.wp-block-post-comments-form input[type="email"]',
		'.wp-block-post-comments-form input[type="url"]',
	);
	if ( $with_textarea ) {
		$fields[] = '.wp-block-post-comments-form textarea';
	}

	$selectors = array();
	foreach ( $fields as $field ) {
		$selectors[] = '.editor-styles-wrapper ' . $field . $state;
	}
	return implode( ', ', $selectors );
}

/**
 * The front-end layout of the edited post for each template it can pick, so
 * the editor gives the content, wide and full blocks the published widths.
 *
 * The key names the front-end markup the template prints. The sidebar state
 * only changes the default template, the other templates print fixed markup.
 *
 * @param WP_Post $post The edited post.
 * @return array Template file ('' for the default) => layout key. Empty for
 *               other post types, which keep the editor's own widths.
 */
function sydney_editor_layouts( $post ) {
	if ( 'page' === $post->post_type ) {
		return array(
			''                                           => sydney_editor_default_layout( $post ),
			'page-templates/page_fullwidth.php'          => 'no-sidebar',
			'page-templates/page_front-page.php'         => 'canvas',
			'page-templates/page_no-header.php'          => 'header-sidebar',
			'page-templates/page_single-header.php'      => 'header-sidebar',
			'page-templates/page_no-header-wide.php'     => 'header-full-padded',
			'page-templates/page_single-header-wide.php' => 'header-full',
		);
	}

	if ( 'post' === $post->post_type ) {
		return array(
			''                                  => sydney_editor_default_layout( $post ),
			'post-templates/post_nosidebar.php' => 'post-no-sidebar',
			'post-templates/post_full.php'      => 'builder',
		);
	}

	return array();
}

/**
 * The layout of the default template, from the same settings
 * sydney_page_content_classes() and sydney_body_classes() read on the front
 * end.
 *
 * @param WP_Post $post The edited post.
 * @return string Layout key.
 */
function sydney_editor_default_layout( $post ) {
	// WooCommerce's Cart and Checkout pages print a full row with no sidebar,
	// whatever the page sidebar and container settings say.
	if ( 'page' === $post->post_type && function_exists( 'wc_get_page_id' ) && in_array( (int) $post->ID, array( wc_get_page_id( 'cart' ), wc_get_page_id( 'checkout' ) ), true ) ) {
		return 'cart-checkout';
	}

	$legacy        = sydney_is_legacy_design();
	$sidebar_empty = '' === sydney_get_active_sidebar_id();

	if ( 'page' === $post->post_type ) {
		$no_sidebar      = get_theme_mod( 'fullwidth_pages', 0 ) || ! get_theme_mod( 'sidebar_single_page', $legacy ? 1 : 0 ) || $sidebar_empty;
		$body_no_sidebar = false;
	} else {
		$body_no_sidebar = ! get_theme_mod( 'sidebar_single_post', 1 ) || $sidebar_empty;
		$no_sidebar      = $body_no_sidebar || get_post_meta( $post->ID, '_sydney_page_disable_sidebar', true );
	}

	if ( 'narrow' === get_theme_mod( $post->post_type . '_container_layout', 'normal' ) ) {
		return $no_sidebar ? 'narrow' : 'narrow-sidebar';
	}

	if ( ! $no_sidebar ) {
		return 'sidebar';
	}

	// Free on existing sites keeps the 30px gap left for a sidebar when only
	// the content area, not the body, carries no-sidebar.
	if ( $legacy && ! $body_no_sidebar && ! sydney_is_pro() ) {
		return 'no-sidebar-padded';
	}

	return 'no-sidebar';
}

/**
 * The front-end content width of each layout at desktop width.
 *
 * The container row is container_width wide, or the viewport less 50px when
 * the post type uses the stretched container. A boxed content area pads the
 * post 60px on each side. The header image templates ignore both the
 * stretched container and the sidebar settings.
 *
 * @param string $post_type The edited post's type.
 * @return array Layout key => CSS length.
 */
function sydney_editor_layout_widths( $post_type ) {
	$container = absint( get_theme_mod( 'container_width', 1170 ) );
	$narrow    = absint( get_theme_mod( 'narrow_container_width', 780 ) );
	$row       = 'stretched' === get_theme_mod( $post_type . '_container_layout', 'normal' ) ? '(100vw - 50px)' : $container . 'px';
	$box       = 'boxed' === get_theme_mod( $post_type . '_boxed_content', 'unboxed' ) ? 120 : 0;

	return array(
		'sidebar'            => 'calc(' . $row . ' * 0.75 - ' . ( 60 + $box ) . 'px)',
		'no-sidebar'         => 'calc(' . $row . ' - ' . ( 30 + $box ) . 'px)',
		'no-sidebar-padded'  => 'calc(' . $row . ' - ' . ( 60 + $box ) . 'px)',
		'narrow'             => ( $narrow - 30 - $box ) . 'px',
		'narrow-sidebar'     => ( $narrow - 30 - $box ) . 'px',
		'canvas'             => 'calc(' . $row . ')',
		'builder'            => 'calc(' . $row . ')',
		// Free caps the No sidebar template at 805px. Pro gives it the whole row.
		'post-no-sidebar'    => sydney_is_pro() ? 'calc(' . $row . ' - ' . $box . 'px)' : ( 805 - $box ) . 'px',
		'header-sidebar'     => ( $container * 0.75 - 60 - $box ) . 'px',
		'header-full-padded' => ( $container - 60 - $box ) . 'px',
		'header-full'        => ( $container - $box ) . 'px',
		'cart-checkout'      => 'calc(' . $row . ' - ' . ( 30 + $box ) . 'px)',
	);
}

/**
 * Editor CSS for the layouts the edited post can take. The script from
 * sydney_editor_layout_script() puts the class on the canvas.
 *
 * Wide and full blocks stay at the content width where the front end has a
 * sidebar beside the content, or prints a template without the wide rules.
 * Elsewhere they widen from 1024px, as the front end does: wide by half the
 * distance to the viewport edge, full to the edges.
 *
 * @param string $post_type The edited post's type.
 * @param array  $keys      Layout keys to print.
 * @return string
 */
function sydney_editor_layout_css( $post_type, $keys ) {
	$widths = sydney_editor_layout_widths( $post_type );
	$capped = array( 'sidebar', 'narrow-sidebar', 'header-sidebar', 'header-full-padded', 'header-full', 'cart-checkout' );
	$css    = '';

	foreach ( array_unique( $keys ) as $key ) {
		$width  = $widths[ $key ];
		$prefix = '.editor-styles-wrapper.sydney-layout-' . $key;
		$root   = $prefix . ' .block-editor-block-list__layout.is-root-container';

		$css .= $prefix . ' .edit-post-visual-editor__post-title-wrapper > *, ' . $root . ' > * { max-width:' . $width . ';}' . "\n";
		$css .= $root . ' > .alignwide, ' . $root . ' > .alignfull { max-width:' . $width . ';margin-left:auto;margin-right:auto;}' . "\n";

		if ( ! in_array( $key, $capped, true ) ) {
			$css .= '@media (min-width: 1024px) { ' . $root . ' > .alignwide { max-width:calc(' . $width . ' / 2 + 50vw);} ' . $root . ' > .alignfull { max-width:none;} }' . "\n";
		}
	}

	return $css;
}

/**
 * Append the layout CSS of the edited post to the editor's generated CSS.
 *
 * @param string $css The accumulated editor CSS.
 * @return string
 */
function sydney_editor_layout_styles( $css ) {
	$post    = get_post();
	$layouts = $post ? sydney_editor_layouts( $post ) : array();

	if ( empty( $layouts ) ) {
		return $css;
	}

	return $css . sydney_editor_layout_css( $post->post_type, array_values( $layouts ) );
}
add_filter( 'sydney_editor_styles_css', 'sydney_editor_layout_styles' );

/**
 * Put the layout class of the template picked in the editor on the canvas,
 * and swap it when the template changes. A template with no layout, or a post
 * type without layouts, gets no class and keeps the editor's own widths.
 *
 * @return void
 */
function sydney_editor_layout_script() {
	$post    = get_post();
	$layouts = $post ? sydney_editor_layouts( $post ) : array();

	if ( empty( $layouts ) ) {
		return;
	}

	$script = '( function () {
	var layouts = ' . wp_json_encode( $layouts ) . ', target = null, applied = null;
	wp.data.subscribe( function () {
		var template = wp.data.select( "core/editor" ).getEditedPostAttribute( "template" ) || "";
		var frame = document.querySelector( "iframe[name=\'editor-canvas\']" );
		var wrapper = frame ? frame.contentDocument && frame.contentDocument.body : document.querySelector( ".editor-styles-wrapper" );
		var name = Object.prototype.hasOwnProperty.call( layouts, template ) ? "sydney-layout-" + layouts[ template ] : null;
		if ( ! wrapper || ( wrapper === target && name === applied && ( ! name || wrapper.classList.contains( name ) ) ) ) {
			return;
		}
		if ( target && applied ) {
			target.classList.remove( applied );
		}
		if ( name ) {
			wrapper.classList.add( name );
		}
		target = wrapper;
		applied = name;
	} );
} )();';

	wp_register_script( 'sydney-editor-layout', false, array( 'wp-data', 'wp-editor' ), '20261123', true );
	wp_enqueue_script( 'sydney-editor-layout' );
	wp_add_inline_script( 'sydney-editor-layout', $script );
}
add_action( 'enqueue_block_editor_assets', 'sydney_editor_layout_script' );

function sydney_editor_styles() {
	// Inert under enqueue_block_editor_assets, which only fires in wp-admin.
	// Pro swaps this callback onto enqueue_block_assets, which also fires on the
	// front end, and the guard is what keeps the editor CSS out of the page
	// there. See inc/pro/editor.php.
	if ( ! is_admin() ) {
		return;
	}

	wp_enqueue_style( 'sydney-block-editor-styles', get_theme_file_uri( '/sydney-gutenberg-editor-styles.css' ), '', '20261124', 'all' );

	// Google Fonts are loaded into the editor iframe via add_editor_style() in sydney_setup().

	//Dynamic styles
	$custom = '';

	//Global colors
	$global_color_defaults = sydney_get_global_color_defaults();            
	$global_colors = array();
	
	$custom .= ":root {" . "\n";
	for ($i = 1; $i <= 9; $i++) {
		$color = get_theme_mod("global_color_" . $i, $global_color_defaults["global_color_" . $i]);
		$custom .= "  --sydney-global-color-" . $i . ":" . esc_attr( $color ) . ";" . "\n";
	}
	foreach ( sydney_get_extra_global_colors() as $n => $value ) {
		$custom .= "  --sydney-extra-global-color-" . $n . ":" . esc_attr( $value ) . ";" . "\n";
	}
	$custom .= "}" . "\n";

	//Fonts
	$typography_defaults = wp_json_encode(
		array(
			'font'          => 'System default',
			'regularweight' => '400',
			'category'      => 'sans-serif',
		)
	);

	$body_font      = get_theme_mod( 'sydney_body_font', $typography_defaults );
	$headings_font  = get_theme_mod( 'sydney_headings_font', $typography_defaults );

	$body_font      = json_decode( $body_font, true );
	$headings_font  = json_decode( $headings_font, true );

	// A stored value that is not the font object decodes to null or a string, and every read below indexes it. Fall back to the defaults, which read as System default and skip the rule.
	$body_font      = is_array( $body_font )     ? $body_font     : json_decode( $typography_defaults, true );
	$headings_font  = is_array( $headings_font ) ? $headings_font : json_decode( $typography_defaults, true );

	// System default is not a font name. The front end prints no rule for it and keeps the stylesheet's system stack, so the editor prints that stack.
	$system_font_stack = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif';
	$body_font_weight  = Sydney_Custom_CSS::get_font_weight( $body_font['regularweight'] );
	$body_font_css     = 'System default' === $body_font['font'] ? 'font-family:' . $system_font_stack . ';' . ( '' !== $body_font_weight ? ' font-weight: ' . $body_font_weight . ';' : '' ) : Sydney_Custom_CSS::get_font_css( $body_font );
	// The front end prints no heading weight for System default and keeps the stylesheet's 600, which the editor stylesheet repeats.
	$headings_font_css = 'System default' === $headings_font['font'] ? 'font-family:' . $system_font_stack . ';' : Sydney_Custom_CSS::get_font_css( $headings_font );

	$custom .= ".editor-styles-wrapper, .editor-styles-wrapper .editor-block-list__block { " . $body_font_css . '}' . "\n";
	$custom .= ".editor-post-title__block .editor-post-title__input, .editor-styles-wrapper .editor-post-title__input, .editor-styles-wrapper h1, .editor-styles-wrapper h2, .editor-styles-wrapper h3, .editor-styles-wrapper h4, .editor-styles-wrapper h5, .editor-styles-wrapper h6 { " . $headings_font_css . '}' . "\n";
	
	$custom .= Sydney_Custom_CSS::get_font_sizes_css( 'h1_font_size', $defaults = array( 'desktop' => 48, 'tablet' => 42, 'mobile' => 32 ), '.editor-styles-wrapper h1' );
	$custom .= Sydney_Custom_CSS::get_font_sizes_css( 'h2_font_size', $defaults = array( 'desktop' => 38, 'tablet' => 32, 'mobile' => 24 ), '.editor-styles-wrapper h2' );
	$custom .= Sydney_Custom_CSS::get_font_sizes_css( 'h3_font_size', $defaults = array( 'desktop' => 32, 'tablet' => 24, 'mobile' => 20 ), '.editor-styles-wrapper h3' );
	$custom .= Sydney_Custom_CSS::get_font_sizes_css( 'h4_font_size', $defaults = array( 'desktop' => 24, 'tablet' => 18, 'mobile' => 16 ), '.editor-styles-wrapper h4' );
	$custom .= Sydney_Custom_CSS::get_font_sizes_css( 'h5_font_size', $defaults = array( 'desktop' => 20, 'tablet' => 16, 'mobile' => 16 ), '.editor-styles-wrapper h5' );
	$custom .= Sydney_Custom_CSS::get_font_sizes_css( 'h6_font_size', $defaults = array( 'desktop' => 16, 'tablet' => 16, 'mobile' => 16 ), '.editor-styles-wrapper h6' );


	// The front end colors headings with a bare h1 to h6 selector, which a block's own heading color, like Cover's white text, outranks. :where() keeps the editor rule just as weak.
	$custom .= Sydney_Custom_CSS::get_color_css( 'color_heading_1', 'var(--sydney-global-color-4)', ':where(.editor-styles-wrapper) h1' );
	$custom .= Sydney_Custom_CSS::get_color_css( 'color_heading_2', 'var(--sydney-global-color-4)', ':where(.editor-styles-wrapper) h2' );
	$custom .= Sydney_Custom_CSS::get_color_css( 'color_heading_3', 'var(--sydney-global-color-4)', ':where(.editor-styles-wrapper) h3' );
	$custom .= Sydney_Custom_CSS::get_color_css( 'color_heading_4', 'var(--sydney-global-color-4)', ':where(.editor-styles-wrapper) h4' );
	$custom .= Sydney_Custom_CSS::get_color_css( 'color_heading_5', 'var(--sydney-global-color-4)', ':where(.editor-styles-wrapper) h5' );
	$custom .= Sydney_Custom_CSS::get_color_css( 'color_heading_6', 'var(--sydney-global-color-4)', ':where(.editor-styles-wrapper) h6' );
	// The front end colors the title of a single post only, and with no saved color it prints none, so the title takes the h1 color. Page titles always take it.
	if ( 'page' !== get_post_type() ) {
		$custom .= Sydney_Custom_CSS::get_color_css( 'single_post_title_color', '', '.editor-post-title__block .editor-post-title__input, .editor-styles-wrapper .editor-post-title__input' );
	}

	$custom .= Sydney_Custom_CSS::get_font_sizes_css( 'body_font_size', $defaults = array( 'desktop' => 16, 'tablet' => 16, 'mobile' => 16 ), '.editor-styles-wrapper, .editor-styles-wrapper p' );            
	
	$body_font_style        = get_theme_mod( 'body_font_style' );
	$body_line_height       = get_theme_mod( 'body_line_height', 1.68 );
	$body_letter_spacing    = get_theme_mod( 'body_letter_spacing' );
	$body_text_transform    = get_theme_mod( 'body_text_transform' );
	$body_text_decoration   = get_theme_mod( 'body_text_decoration' );

	$custom .= sydney_editor_body_typography_selector() . " { text-transform:" . esc_attr( $body_text_transform ) . ";font-style:" . esc_attr( $body_font_style ) . ";line-height:" . esc_attr( $body_line_height ) . ";letter-spacing:" . esc_attr( $body_letter_spacing ) . "px;}" . "\n";

	//Single post title
	$custom .= Sydney_Custom_CSS::get_font_sizes_css( 'single_post_title_size', $defaults = array( 'desktop' => 48, 'tablet' => 32, 'mobile' => 32 ), '.editor-post-title__block .editor-post-title__input, .editor-styles-wrapper .editor-post-title__input' );

	//Headings
	$headings_font_style        = get_theme_mod( 'headings_font_style', 'normal' );
	$headings_line_height       = get_theme_mod( 'headings_line_height', 1.2 );
	$headings_letter_spacing    = get_theme_mod( 'headings_letter_spacing' );
	$headings_letter_spacing_unit = 'em' === get_theme_mod( 'headings_letter_spacing_unit', 'px' ) ? 'em' : 'px';
	$headings_text_transform    = get_theme_mod( 'headings_text_transform' );
	$headings_text_decoration   = get_theme_mod( 'headings_text_decoration' );

	$custom .= sydney_editor_heading_typography_selector() . " { font-style:" . esc_attr( $headings_font_style ) . ";line-height:" . esc_attr( $headings_line_height ) . ";letter-spacing:" . esc_attr( $headings_letter_spacing ) . $headings_letter_spacing_unit . ";text-transform:" . esc_attr( $headings_text_transform ) . ";text-decoration:" . esc_attr( $headings_text_decoration ) . ";}" . "\n";
	
	//__COLORS

	//Body
	// Same color as the front end: a saved color, or its global link, wins.
	// Unsaved, the stylesheet colors the body with the text color variable.
	$body_text = Sydney_Custom_CSS::resolve_global_color_mod( 'body_text_color', get_theme_mod( 'body_text_color' ) );
	if ( empty( $body_text ) ) {
		$body_text = 'var(--sydney-text-color)';
	}
	$custom .= ".editor-styles-wrapper, .editor-styles-wrapper .editor-block-list__block { color:" . esc_attr($body_text) . "}"."\n";

	// Same background as the front end: core prints a saved color on
	// body.custom-background and nothing for the default color functions.php
	// registers, ffffff, which leaves the stylesheet's Global Color 9.
	$body_background = get_theme_mod( 'background_color', 'ffffff' );
	if ( empty( $body_background ) || 'ffffff' === $body_background ) {
		$body_background = 'var(--sydney-global-color-9)';
	} elseif ( preg_match( '/^([A-Fa-f0-9]{3}){1,2}$/', $body_background ) ) {
		// Core saves a hex color without its hash.
		$body_background = '#' . $body_background;
	}
	$custom .= ".editor-styles-wrapper { background-color:" . esc_attr($body_background) . "}"."\n";

	// Form fields in blocks, as on the front end: the field rules of styles.css,
	// the form normalize of the Bootstrap stylesheet and the form colors from
	// the Customizer.
	$custom .= sydney_editor_form_field_selector() . " { font-family:inherit;font-size:100%;line-height:1.15;color:var(--sydney-grey-color);border:1px solid var(--sydney-border-color);height:50px;padding:var(--sydney-space-1) var(--sydney-space-4);border-radius:0;transition:all 0.3s ease-in-out;text-shadow:none;box-shadow:none;}" . "\n";
	$custom .= ".editor-styles-wrapper .wp-block-post-comments-form textarea { width:100%;height:120px;padding:var(--sydney-space-3) var(--sydney-space-4);}" . "\n";
	$custom .= sydney_editor_form_field_selector( true, '::placeholder' ) . " { color:var(--sydney-grey-color);}" . "\n";
	$custom .= Sydney_Custom_CSS::get_color_css( 'color_forms_text', '', sydney_editor_form_field_selector() );
	$custom .= Sydney_Custom_CSS::get_background_color_css( 'color_forms_background', '', sydney_editor_form_field_selector() );
	$custom .= sydney_editor_form_field_selector() . ", .editor-styles-wrapper .wp-block-search__button-inside .wp-block-search__inside-wrapper { border-color:" . esc_attr( Sydney_Custom_CSS::resolve_global_color_mod( 'color_forms_borders', get_theme_mod( 'color_forms_borders' ) ) ) . ";}" . "\n";
	$custom .= sydney_editor_form_field_selector( true, ':focus' ) . " { border:1px solid var(--sydney-global-color-1);box-shadow:none;}" . "\n";
	$custom .= sydney_editor_form_field_selector( false, '::placeholder' ) . " { color:" . esc_attr( Sydney_Custom_CSS::resolve_global_color_mod( 'color_forms_placeholder', get_theme_mod( 'color_forms_placeholder' ) ) ) . ";opacity:1;}" . "\n";

	// Form fields on new sites: 46px high, the height of a default button, and
	// rounded like the comment form panel. The Search block's button takes the
	// button settings' size, text transform and corners, over Global Color 1
	// like on the front end.
	$search_button = '.editor-styles-wrapper .wp-block-search__button';
	if ( ! sydney_is_legacy_design() ) {
		$custom .= sydney_editor_form_field_selector( false ) . " { height:46px;}" . "\n";
		$custom .= sydney_editor_form_field_selector() . ", .editor-styles-wrapper .comment-respond, .editor-styles-wrapper .wp-block-search__button-inside .wp-block-search__inside-wrapper { border-radius:var(--sydney-radius);}" . "\n";

		$custom .= Sydney_Custom_CSS::get_font_sizes_css( 'button_font_size', array( 'desktop' => 14, 'tablet' => 14, 'mobile' => 14 ), $search_button );
		$custom .= $search_button . " { text-transform:" . esc_attr( get_theme_mod( 'button_text_transform', 'uppercase' ) ) . ";font-weight:500;letter-spacing:0;line-height:1;border-radius:" . intval( get_theme_mod( 'buttons_radius' ) ) . "px;background-color:var(--sydney-global-color-1);}" . "\n";
	} else {
		// The comment form's submit button is a plain submit input on the front
		// end, not a block button: regular weight, a 24px line and a 1px border.
		$custom .= ".editor-styles-wrapper .wp-block-post-comments-form input[type=\"submit\"] { font-weight:400;line-height:24px;border-width:1px;}" . "\n";
	}

	// The Search block's button takes saved button colors on every site, as the
	// front end's element buttons do. Unsaved, existing sites print empty values
	// and keep core's colors.
	$custom .= Sydney_Custom_CSS::get_background_color_css( 'button_background_color', '', $search_button );
	$custom .= Sydney_Custom_CSS::get_background_color_css( 'button_background_color_hover', '', $search_button . ':hover' );
	$custom .= Sydney_Custom_CSS::get_color_css( 'button_color', '', $search_button );
	$custom .= Sydney_Custom_CSS::get_color_css( 'button_color_hover', '', $search_button . ':hover' );

	//Links
	// Same rule as the front end's content links, inc/styles.php. Unsaved on
	// an existing site it prints no valid color and the editor stylesheet's
	// Global Color 1 applies, as the front end's stylesheet does.
	$link_exclusions = sydney_is_legacy_design() ? '' : ',.elementor-widget:not(.elementor-widget-text-editor) a,.roll-button,.checkout-button,.wp-element-button,.wc-block-components-button,.woocommerce-info a,.woocommerce-message a,.woocommerce-error a';
	$custom .= Sydney_Custom_CSS::get_color_css( 'color_link_default', '', '.editor-styles-wrapper a:not(.button):not(.elementor-button-link):not(.wp-block-button__link):not(:where(.has-link-color a,.wp-block-post-title a,.wp-block-latest-posts__post-title' . $link_exclusions . '))' );
	$custom .= Sydney_Custom_CSS::get_color_css( 'color_link_hover', '', '.editor-styles-wrapper a:not(.button):not(.elementor-button-link):not(.wp-block-button__link):not(:where(.has-link-color a,.wp-block-post-title a,.wp-block-latest-posts__post-title' . $link_exclusions . ')):hover' );

	// New sites: the front end's type treatments on body.sydney-design-v2, and
	// its content links at weight 500, underlined, with the same links left
	// out (css/free/styles.css).
	if ( ! sydney_is_legacy_design() ) {
		$custom .= ".editor-styles-wrapper { font-optical-sizing:auto;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;}" . "\n";
		$custom .= ".editor-styles-wrapper a:not(.button):not(.elementor-button-link):not(.wp-block-button__link):not(:where(.has-link-color a, .wp-block-post-title a, .wp-block-latest-posts__post-title)):not(:where(.wp-element-button, .wp-block-file__button, .elementor-button, .wp-block-navigation a, .elementor-nav-menu a, .page-links a, h1 a, h2 a, h3 a, h4 a, h5 a, h6 a, strong a, b a, .elementor-widget:not(.elementor-widget-text-editor) a, .woocommerce a, .roll-button, .checkout-button, .wc-block-components-button, .woocommerce-info a, .woocommerce-message a, .woocommerce-error a)) { font-weight:500;text-decoration:underline !important;text-underline-offset:2px;}" . "\n";
	}
	
	//Buttons
	// Bare buttons skip the Tabs block's tabs, the Playlist block's buttons and
	// the Accordion block's toggles, which keep core's look, as on the front end.
	$bare_button = 'button:not(:where(.wp-block-tab-list button,.wp-block-playlist button,.wp-block-accordion-heading__toggle))';
	$custom .= Sydney_Custom_CSS::get_top_bottom_padding_css( 'button_top_bottom_padding', $defaults = array( 'desktop' => 12, 'tablet' => 12, 'mobile' => 12 ), '.editor-styles-wrapper .wp-block-button__link,' . $bare_button . ',a.button,.wp-block-button__link,input[type="button"],input[type="reset"],input[type="submit"]' );
	$custom .= Sydney_Custom_CSS::get_left_right_padding_css( 'button_left_right_padding', $defaults = array( 'desktop' => 35, 'tablet' => 35, 'mobile' => 35 ), '.editor-styles-wrapper .wp-block-button__link,' . $bare_button . ',a.button,.wp-block-button__link,input[type="button"],input[type="reset"],input[type="submit"]' );

	// New sites: the editor never loads the theme stylesheet, so it gets the corner radius here.
	if ( ! sydney_is_legacy_design() ) {
		$custom .= Sydney_Custom_CSS::get_radius_css( '.editor-styles-wrapper' );
	}
	$custom .= ".editor-styles-wrapper .wp-block-button__link { border-radius:" . Sydney_Custom_CSS::get_buttons_radius() . ";}" . "\n";

	$custom .= ".editor-styles-wrapper .wp-block-button__link { box-sizing: border-box; border: 2px solid transparent; }\n";
	$custom .= ".editor-styles-wrapper .wp-block-button:not(.is-style-outline) .wp-block-button__link, .editor-styles-wrapper .wp-block-button:not(.is-style-outline) .wp-block-button__link:hover { border-color: transparent; }\n";

	$custom .= Sydney_Custom_CSS::get_font_sizes_css( 'button_font_size', $defaults = array( 'desktop' => 14, 'tablet' => 14, 'mobile' => 14 ), '.editor-styles-wrapper .wp-block-button__link,' . $bare_button . ',a.button,.wp-block-button__link,input[type="button"],input[type="reset"],input[type="submit"]' );
	$button_text_transform = get_theme_mod( 'button_text_transform', 'uppercase' );
	$custom .= ".editor-styles-wrapper .wp-block-button__link { text-transform:" . esc_attr( $button_text_transform ) . ";}" . "\n";

	$custom .= Sydney_Custom_CSS::get_background_color_css( 'button_background_color', '', '.editor-styles-wrapper .wp-block-button:not(.is-style-outline) .wp-block-button__link' );           
	
	$custom .= Sydney_Custom_CSS::get_background_color_css( 'button_background_color_hover', '', '.editor-styles-wrapper .wp-block-button:not(.is-style-outline) .wp-block-button__link:hover' );           

	$custom .= Sydney_Custom_CSS::get_color_css( 'button_color', '#ffffff', '.editor-styles-wrapper .wp-block-button__link' );          
	$custom .= Sydney_Custom_CSS::get_color_css( 'button_color_hover', '#ffffff', '.editor-styles-wrapper .wp-block-button__link:hover' );          

	$button_border_color = get_theme_mod( 'button_border_color', '' );
	$button_border_color_hover = get_theme_mod( 'button_border_color_hover', '' );
	$custom .= ".editor-styles-wrapper .is-style-outline .wp-block-button__link,.editor-styles-wrapper .wp-block-button__link.is-style-outline,.editor-styles-wrapper .wp-block-button__link { border-color:" . esc_attr( $button_border_color ) . ";}" . "\n";
	$custom .= ".editor-styles-wrapper .wp-block-button__link:hover { border-color:" . esc_attr( $button_border_color_hover ) . ";}" . "\n";

	// Buttons on new sites: weight 500, no letter spacing, line height 1, and
	// a solid Global Color 2 hover for Fill and Outline alike.
	if ( ! sydney_is_legacy_design() ) {
		$custom .= ".editor-styles-wrapper .wp-block-button__link { font-weight:500;letter-spacing:0;line-height:1;}" . "\n";
		$custom .= ".editor-styles-wrapper .wp-block-button:not(.is-style-outline) .wp-block-button__link:hover{opacity:1;}" . "\n";
		$custom .= ".editor-styles-wrapper .wp-block-button.is-style-outline .wp-block-button__link:not(.has-text-color):hover{background-color:var(--sydney-global-color-2);border-color:var(--sydney-global-color-2);}" . "\n";

		// Quotes round their corners with the radius the front end sets on the sydney-design-v2 body class, which the editor does not have.
		$custom .= ".editor-styles-wrapper { --sydney-radius:4px;}" . "\n";
		$custom .= ".editor-styles-wrapper blockquote { border-radius:var(--sydney-radius);}" . "\n";
	}

	
	/**
	 * The editor's generated CSS, before it is attached to the stylesheet.
	 *
	 * Pro appends its Adobe and custom font-library rules here, and the
	 * text-decoration declaration free has never emitted, rather than keeping a
	 * second copy of this file. Appended rules land after everything above,
	 * which is where Pro's own copy already had them relative to the base
	 * font-family rules they override.
	 *
	 * @since 2.71
	 *
	 * @param string $custom The accumulated CSS.
	 */
	$custom = apply_filters( 'sydney_editor_styles_css', $custom );

	//Output all the styles
	wp_add_inline_style( 'sydney-block-editor-styles', $custom );   
}
add_action( 'enqueue_block_editor_assets', 'sydney_editor_styles' );