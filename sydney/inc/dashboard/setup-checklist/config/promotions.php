<?php
/**
 * Setup Checklist promotional sections.
 *
 * Card state (Installed, Install, Activate, Upgrade) is resolved at render
 * time by Sydney_Setup_Checklist_Promotions from the `type` of each card.
 * These sections never count towards progress.
 *
 * @package Sydney
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sydney_checklist_images = get_template_directory_uri() . '/inc/dashboard/assets/images/setup-checklist/';

return array(
	'sydney-pro'        => array(
		'label'                  => __( 'Take Your Site to the Next Level', 'sydney' ),
		'footer_text'            => __( 'Plus dozens of other powerful features to meet all your site-building needs.', 'sydney' ),
		'footer_action_label'    => __( 'View All Features', 'sydney' ),
		'footer_action_url'      => sydney_admin_upgrade_link(
			'https://athemes.com/sydney-upgrade',
			array(
				'utm_source'   => 'setup_checklist',
				'utm_medium'   => 'link',
				'utm_campaign' => 'Sydney',
				'utm_content'  => 'view_all_features',
			),
			'setup-checklist-view-all-features-link'
		),
		'footer_action_external' => true,
		'items'                  => array(
			'templates'         => array(
				'type'        => 'theme_pro',
				'module_id'   => 'templates',
				'title'       => __( 'Template Builder', 'sydney' ),
				'description' => __( 'Custom headers, footers and page layouts with Elementor or blocks.', 'sydney' ),
			),
			'mega-menu'         => array(
				'type'        => 'theme_pro',
				'module_id'   => 'mega-menu',
				'title'       => __( 'Mega Menu', 'sydney' ),
				'description' => __( 'Multi-column menus you design with Elementor.', 'sydney' ),
			),
			'page-headers'      => array(
				'type'        => 'theme_pro',
				'module_id'   => 'page-headers',
				'title'       => __( 'Page Headers', 'sydney' ),
				'description' => __( 'Title banners with background images for posts, pages and archives.', 'sydney' ),
			),
			'custom-fonts'      => array(
				'type'        => 'theme_pro',
				'module_id'   => 'custom-fonts',
				'title'       => __( 'Custom Fonts', 'sydney' ),
				'description' => __( 'Upload your own fonts and use them across the Customizer.', 'sydney' ),
			),
			'modal'             => array(
				'type'        => 'theme_pro',
				'module_id'   => 'modal',
				'title'       => __( 'Modal', 'sydney' ),
				'description' => __( 'Pop-ups with your own content for offers, sign-ups or announcements.', 'sydney' ),
			),
			'offcanvas-content' => array(
				'type'        => 'theme_pro',
				'module_id'   => 'offcanvas-content',
				'title'       => __( 'Offcanvas Content', 'sydney' ),
				'description' => __( 'Slide-out panels with widgets, Elementor templates or custom content.', 'sydney' ),
			),
			'elementor-tools'   => array(
				'type'        => 'theme_pro',
				'module_id'   => 'elementor-tools',
				'title'       => __( 'Elementor Tools', 'sydney' ),
				'description' => __( 'Custom CSS, particles, tooltips and sticky sections for Elementor.', 'sydney' ),
			),
			'breadcrumbs'       => array(
				'type'        => 'theme_pro',
				'module_id'   => 'breadcrumbs',
				'title'       => __( 'Breadcrumbs Module', 'sydney' ),
				'description' => __( 'Breadcrumb trails that help visitors and search engines find their way.', 'sydney' ),
			),
			'live-chat'         => array(
				'type'        => 'theme_pro',
				'module_id'   => 'live-chat',
				'title'       => __( 'Live Chat (WhatsApp)', 'sydney' ),
				'description' => __( 'A WhatsApp chat button on every page.', 'sydney' ),
			),
		),
	),
	'merchant'          => array(
		'label'                => __( 'Upsell and Cross-sell for Your Store', 'sydney' ),
		'requires_woocommerce' => true,
		'footer_text'          => __( '40+ WooCommerce modules to grow your store', 'sydney' ),
		'items'                => array(
			'product-labels'             => array(
				'type'      => 'merchant_module',
				'module_id' => 'product-labels',
				'title'     => __( 'Product Labels', 'sydney' ),
				'icon'      => $sydney_checklist_images . 'merchant/product-labels.png',
				'pro'       => false,
			),
			'payment-logos'              => array(
				'type'      => 'merchant_module',
				'module_id' => 'payment-logos',
				'title'     => __( 'Payment Logos', 'sydney' ),
				'icon'      => $sydney_checklist_images . 'merchant/payment.png',
				'pro'       => false,
			),
			'waitlist'                   => array(
				'type'      => 'merchant_module',
				'module_id' => 'wait-list',
				'title'     => __( 'Waitlist', 'sydney' ),
				'icon'      => $sydney_checklist_images . 'merchant/waitlist.png',
				'pro'       => true,
			),
			'product-bundles'            => array(
				'type'      => 'merchant_module',
				'module_id' => 'product-bundles',
				'title'     => __( 'Product Bundles', 'sydney' ),
				'icon'      => $sydney_checklist_images . 'merchant/box.png',
				'pro'       => true,
			),
			'stock-scarcity'             => array(
				'type'      => 'merchant_module',
				'module_id' => 'stock-scarcity',
				'title'     => __( 'Stock Scarcity', 'sydney' ),
				'icon'      => $sydney_checklist_images . 'merchant/progress.png',
				'pro'       => true,
			),
			'bulk-discount'              => array(
				'type'      => 'merchant_module',
				'module_id' => 'volume-discounts',
				'title'     => __( 'Bulk Discount', 'sydney' ),
				'icon'      => $sydney_checklist_images . 'merchant/volume-discount.png',
				'pro'       => true,
			),
			'frequently-bought-together' => array(
				'type'      => 'merchant_module',
				'module_id' => 'frequently-bought-together',
				'title'     => __( 'Frequently Bought Together', 'sydney' ),
				'icon'      => $sydney_checklist_images . 'merchant/add-layout.png',
				'pro'       => true,
			),
			'side-cart'                  => array(
				'type'      => 'merchant_module',
				'module_id' => 'side-cart',
				'title'     => __( 'Side Cart', 'sydney' ),
				'icon'      => $sydney_checklist_images . 'merchant/side-cart.png',
				'pro'       => true,
			),
			'storewide-sale'             => array(
				'type'      => 'merchant_module',
				'module_id' => 'storewide-sale',
				'title'     => __( 'Storewide Sale', 'sydney' ),
				'icon'      => $sydney_checklist_images . 'merchant/sale.png',
				'pro'       => true,
			),
			'buy-x-get-y'                => array(
				'type'      => 'merchant_module',
				'module_id' => 'buy-x-get-y',
				'title'     => __( 'Buy X Get Y', 'sydney' ),
				'icon'      => $sydney_checklist_images . 'merchant/duplicate-add.png',
				'pro'       => true,
			),
		),
	),
	'recommended-tools' => array(
		'label'    => __( 'Set Up Recommended Tools', 'sydney' ),
		'subtitle' => __( 'Trusted plugins from our team to help your site grow.', 'sydney' ),
		'items'    => array(
			'monsterinsights'        => array(
				'type'        => 'plugin',
				'title'       => __( 'MonsterInsights', 'sydney' ),
				'description' => __( 'See exactly where your visitors come from and what they do on your site, all inside WordPress.', 'sydney' ),
				'icon'        => $sydney_checklist_images . 'tools/monsterinsights.png',
				'plugin_slug' => 'google-analytics-for-wordpress',
				'plugin_path' => 'google-analytics-for-wordpress/googleanalytics.php',
			),
			'reviews-feed'           => array(
				'type'        => 'plugin',
				'title'       => __( 'Reviews Feed', 'sydney' ),
				'description' => __( 'Display Google, Yelp, and Tripadvisor reviews on your site to build trust with new visitors.', 'sydney' ),
				'icon'        => $sydney_checklist_images . 'tools/smash-balloon.png',
				'plugin_slug' => 'reviews-feed',
				'plugin_path' => 'reviews-feed/sb-reviews.php',
			),
			'optinmonster'           => array(
				'type'        => 'plugin',
				'title'       => __( 'OptinMonster', 'sydney' ),
				'description' => __( 'Grow your email list and increase conversions with popups, slide-ins, and targeted campaigns.', 'sydney' ),
				'icon'        => $sydney_checklist_images . 'tools/optinmonster.png',
				'plugin_slug' => 'optinmonster',
				'plugin_path' => 'optinmonster/optin-monster-wp-api.php',
			),
			'universally'            => array(
				'type'        => 'plugin',
				'title'       => __( 'Universally', 'sydney' ),
				'description' => __( 'Translate your site into languages automatically using AI no manual translation needed.', 'sydney' ),
				'icon'        => $sydney_checklist_images . 'tools/universally.png',
				'plugin_slug' => 'universally-language-translation-multilingual-tool',
				'plugin_path' => 'universally-language-translation-multilingual-tool/universally.php',
			),
			'push-engage'            => array(
				'type'        => 'plugin',
				'title'       => __( 'Push Engage', 'sydney' ),
				'description' => __( 'Turns abandoned carts into automated recovery campaigns on web push and WhatsApp.', 'sydney' ),
				'icon'        => $sydney_checklist_images . 'tools/push-engage.png',
				'plugin_slug' => 'pushengage',
				'plugin_path' => 'pushengage/main.php',
			),
			'easy-digital-downloads' => array(
				'type'        => 'plugin',
				'title'       => __( 'Easy Digital Downloads', 'sydney' ),
				'description' => __( 'Easily sell digital products in WordPress, from eBooks to PDF files to software.', 'sydney' ),
				'icon'        => $sydney_checklist_images . 'tools/easy-digital-downloads.png',
				'plugin_slug' => 'easy-digital-downloads',
				'plugin_path' => 'easy-digital-downloads/easy-digital-downloads.php',
			),
		),
	),
);
