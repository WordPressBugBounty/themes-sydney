<?php
/**
 * Header/Footer Builder
 * Header Builder CSS Output
 * 
 * @package Sydney_Pro
 */

// @codingStandardsIgnoreStart WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

// Mobile breakpoint.
$mobile_breakpoint = absint( get_theme_mod( 'mobile_breakpoint', 1024 ) );
$min_width         = $mobile_breakpoint + 1;

// Some of the CSS below is already present in the .CSS files. However we have to duplicate it here 
// because the breakpoint in those static CSS files are not dynamic.
// The sticky header rules near the end of this block exist only here.
$css .= "
    @media (max-width: {$mobile_breakpoint}px) {
        .shfb-header.shfb-mobile,
        .sydney-offcanvas-menu {
            display: block;
        }
        .shfb-header.shfb-desktop {
            display: none;
        }
        .sydney-offcanvas-menu .sydney-dropdown .sydney-dropdown-ul .sydney-dropdown-ul {
            -webkit-transform: none;
            transform: none;
            opacity: 1;
        }

        .sydney-mega-menu-column {
            margin-left: calc(-1 * var(--sydney-space-2));
        }
        .sydney-mega-menu-column > .sydney-dropdown-link,
        .sydney-mega-menu-column > span {
            display: none !important;
        }
        .sydney-mega-menu-column > .sub-menu.sydney-dropdown-ul{
            display: block !important;
        }
        .is-mega-menu:not(.is-mega-menu-vertical) .sydney-mega-menu-column .is-mega-menu-heading {
            display: none !important;
        }
        .sydney-offcanvas-menu.toggled .menu {
           display: block !important;
        }
    }

    @media (min-width: {$min_width}px) {
        .shfb-header.shfb-mobile {
            display: none;
        }
        .shfb-header.shfb-desktop {
            display: block;
        }
        .shfb-header .sydney-dropdown > .sydney-dropdown-ul,
        .shfb-header .sydney-dropdown > div > .sydney-dropdown-ul {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
        }
    }

    /* Desktop-specific sticky header rules */
    @media (min-width: {$min_width}px) {
        /* Ensure mobile headers are never sticky on desktop */
        .shfb-mobile.has-sticky-header {
            position: relative !important;
        }

        .shfb-mobile .shfb-sticky-header.sticky-active {
            position: relative !important;
        }

        body.sydney-site-layout-padded.admin-bar .shfb.has-sticky-header.sticky-row-all.sticky-scrolltop {
            top: 0;
        }

        body.sticky-header-active.sydney-site-layout-boxed.sydney-scrolling-down .shfb.has-sticky-header.sticky-row-main-header-row.sticky-scrolltop {
            -webkit-transform: translate3d(-50%, -100%, 0);
            transform: translate3d(-50%, -100%, 0);
        }

        body.sticky-header-active.sydney-site-layout-padded.admin-bar .shfb.has-sticky-header.sticky-row-all {
            left: auto;
        }
    }

    /* Mobile-specific sticky header rules */
    @media (max-width: {$mobile_breakpoint}px) {
        /* Ensure desktop headers are never sticky on mobile */
        .shfb-desktop.has-sticky-header {
            position: relative !important;
        }

        .shfb-desktop .shfb-sticky-header.sticky-active {
            position: relative !important;
        }
    }

    /* Admin bar offsets: core's admin bar is 32px above 782px, whatever the header breakpoint */
    @media (min-width: 783px) {
        body.sydney-site-layout-padded.admin-bar .shfb.has-sticky-header.sticky-row-all {
            top: calc(var(--sydney_padded_spacing, 25px) + 32px);
        }

        body.sticky-header-active.sydney-site-layout-padded.admin-bar .shfb.has-sticky-header.sticky-row-all.sticky-scrolltop {
            top: calc(var(--sydney_padded_spacing, 25px) + 32px);
        }

        .admin-bar .shfb.has-sticky-header.sticky-row-all {
            top: 32px;
        }

        .admin-bar.sticky-header-active .shfb.has-sticky-header.sticky-row-main-header-row .sticky-active {
            top: 32px;
        }

        .admin-bar.sticky-header-active .shfb.has-sticky-header.sticky-row-below-header-row .sticky-active {
            top: 32px;
        }
    }

    /* Admin bar offsets: core's admin bar is 46px at 782px and below, whatever the header breakpoint */
    @media (max-width: 782px) {
        body.sydney-site-layout-padded.admin-bar .shfb.has-sticky-header.sticky-row-all {
            top: calc(var(--sydney_padded_spacing, 25px) + 46px);
        }

        body.sticky-header-active.sydney-site-layout-padded.admin-bar .shfb.has-sticky-header.sticky-row-all.sticky-scrolltop {
            top: calc(var(--sydney_padded_spacing, 25px) + 46px);
        }

        .admin-bar .shfb.has-sticky-header.sticky-row-all {
            top: 46px;
        }

        .admin-bar.sticky-header-active .shfb.has-sticky-header.sticky-row-main-header-row .sticky-active {
            top: 46px;
        }

        .admin-bar.sticky-header-active .shfb.has-sticky-header.sticky-row-below-header-row .sticky-active {
            top: 46px;
        }
    }
";

// Padding
$css .= Sydney_Custom_CSS::get_responsive_dimensions_css( 
    'sydney_section_hb_wrapper__header_builder_padding', 
    array(
        'desktop' => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'tablet'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
        'mobile'  => '{ "unit": "px", "linked": false, "top": "", "right": "", "bottom": "", "left": "" }',
    ), 
    '.shfb-header.shfb-desktop, .shfb-header.shfb-mobile', 
    'padding'
);

// Background Image
$hb_background_image = get_theme_mod( 'sydney_section_hb_wrapper__header_builder_background_image', '' );
if( $hb_background_image ) {
    $image_url           = wp_get_attachment_image_url( $hb_background_image, 'full' );

    $css .= '.shfb-header.shfb-desktop, .shfb-header.shfb-mobile { background-image: url(' . esc_url( $image_url ) . '); }';
    $css .= Sydney_Custom_CSS::get_css( 
        'sydney_section_hb_wrapper__header_builder_background_size', 
        'cover', 
        '.shfb-header.shfb-desktop, .shfb-header.shfb-mobile', 
        'background-size', 
        '' 
    );
    $css .= Sydney_Custom_CSS::get_css( 
        'sydney_section_hb_wrapper__header_builder_background_position', 
        'center', 
        '.shfb-header.shfb-desktop, .shfb-header.shfb-mobile', 
        'background-position', 
        '' 
    );
    $css .= Sydney_Custom_CSS::get_css( 
        'sydney_section_hb_wrapper__header_builder_background_repeat', 
        'no-repeat', 
        '.shfb-header.shfb-desktop, .shfb-header.shfb-mobile', 
        'background-repeat', 
        '' 
    );
}

// Background Color
$css .= Sydney_Custom_CSS::get_background_color_css( 'sydney_section_hb_wrapper__header_builder_background_color', '', '.shfb-header.shfb-desktop, .shfb-header.shfb-mobile' );

// @codingStandardsIgnoreEnd WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound