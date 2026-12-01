<?php
/**
 * Setup Checklist actionable sections.
 *
 * Each item's `completion` is the signal Sydney_Setup_Checklist_Detector
 * checks. Items with `plugin_slug` and `plugin_path` install or activate that
 * plugin from the row; the others link to `action_url`. `plugin_alternatives`
 * (slug => path) names paid editions that are activated instead when installed.
 *
 * @package Sydney
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'basics'      => array(
		'label' => __( 'Set Up The Basics', 'sydney' ),
		'items' => array(
			'homepage'               => array(
				'title'        => __( 'Setup a Homepage', 'sydney' ),
				'description'  => __( 'Set a dedicated homepage so visitors land exactly where you want them.', 'sydney' ),
				'completion'   => 'homepage',
				'action_label' => __( 'Set Up Homepage', 'sydney' ),
				'action_url'   => Sydney_Setup_Checklist_Config::customizer_section_url( 'static_front_page' ),
			),
			'review-pages'           => array(
				'title'        => __( 'Review Pages', 'sydney' ),
				'description'  => __( 'Check that your key pages: About, Services, Contact are in place and ready.', 'sydney' ),
				'completion'   => 'review_pages',
				'action_label' => __( 'Review Pages', 'sydney' ),
				'action_url'   => Sydney_Setup_Checklist_Config::review_pages_url(),
			),
			'contact-form'           => array(
				'title'        => __( 'Set Up a Contact Form', 'sydney' ),
				'description'  => __( 'Add a contact form so visitors can reach you directly. Set up spam protection and email notifications.', 'sydney' ),
				'completion'   => 'contact_form',
				'action_label' => __( 'Install WPForms', 'sydney' ),
				'plugin_slug'         => 'wpforms-lite',
				'plugin_path'         => 'wpforms-lite/wpforms.php',
				'plugin_alternatives' => array( 'wpforms' => 'wpforms/wpforms.php' ),
			),
			'navigation-menu'        => array(
				'title'        => __( 'Set Up Navigation Menu', 'sydney' ),
				'description'  => __( 'Guide visitors to the right places with a clear, well-organized menu.', 'sydney' ),
				'completion'   => 'navigation_menu',
				'action_label' => __( 'Set Up Menu', 'sydney' ),
				'action_url'   => admin_url( 'nav-menus.php' ),
			),
			'header'                 => array(
				'title'        => __( 'Customize Header', 'sydney' ),
				'description'  => __( 'Set the layout of your header, logo position, navigation, buttons, and more.', 'sydney' ),
				'completion'   => 'header_customized',
				'action_label' => __( 'Customize Header', 'sydney' ),
				'action_url'   => Sydney_Setup_Checklist_Config::header_url(),
			),
			'footer'                 => array(
				'title'        => __( 'Customize Footer', 'sydney' ),
				'description'  => __( 'Add social links, contact info, copyright text, or widgets to build a professional closing section.', 'sydney' ),
				'completion'   => 'footer_customized',
				'action_label' => __( 'Customize Footer', 'sydney' ),
				'action_url'   => Sydney_Setup_Checklist_Config::footer_url(),
			),
			'woocommerce-onboarding' => array(
				'title'                => __( 'Complete Your WooCommerce Onboarding', 'sydney' ),
				'description'          => __( 'Walk through WooCommerce setup to configure your store location, currency, and payment basics.', 'sydney' ),
				'completion'           => 'woocommerce_onboarding',
				'action_label'         => __( 'Complete Onboarding', 'sydney' ),
				'action_url'           => add_query_arg(
					array(
						'page' => 'wc-admin',
						'path' => '/setup-wizard',
					),
					admin_url( 'admin.php' )
				),
				'requires_woocommerce' => true,
			),
		),
	),
	'design'      => array(
		'label' => __( 'Design Your Site', 'sydney' ),
		'items' => array(
			'brand-style'  => array(
				'title'        => __( 'Update Your Brand Style Book', 'sydney' ),
				'description'  => __( 'Set your default colors, fonts, and design rules so every page looks consistent.', 'sydney' ),
				'completion'   => 'brand_style_customized',
				'action_label' => __( 'Update Style Book', 'sydney' ),
				'action_url'   => Sydney_Setup_Checklist_Config::customizer_panel_url( 'sydney_panel_global_styles' ),
			),
			'page-layout'  => array(
				'title'        => __( 'Setup Pages Layout', 'sydney' ),
				'description'  => __( 'Set the default layout for your inner pages, full width, sidebar left, or sidebar right.', 'sydney' ),
				'completion'   => 'page_layout_customized',
				'action_label' => __( 'Customize Pages', 'sydney' ),
				'action_url'   => Sydney_Setup_Checklist_Config::customizer_section_url( 'sydney_cpt_page' ),
			),
			'shop-page'    => array(
				'title'                => __( 'Customize Shop Page', 'sydney' ),
				'description'          => __( 'Control how your product grid looks, columns, spacing, card style, and what information to display.', 'sydney' ),
				'completion'           => 'shop_customized',
				'action_label'         => __( 'Customize Shop', 'sydney' ),
				'action_url'           => Sydney_Setup_Checklist_Config::customizer_section_url( 'woocommerce_product_catalog' ),
				'requires_woocommerce' => true,
			),
			'product-page' => array(
				'title'                => __( 'Customize Product Page', 'sydney' ),
				'description'          => __( 'Design your individual product page, layout, image gallery style, add-to-cart placement, and more.', 'sydney' ),
				'completion'           => 'product_customized',
				'action_label'         => __( 'Customize Product', 'sydney' ),
				'action_url'           => Sydney_Setup_Checklist_Config::customizer_section_url( 'sydney_section_single_product' ),
				'requires_woocommerce' => true,
			),
			'cart-page'    => array(
				'title'                => __( 'Customize Cart Page', 'sydney' ),
				'description'          => __( 'Style your cart page to match your store design and reduce drop-off before checkout.', 'sydney' ),
				'completion'           => 'cart_customized',
				'action_label'         => __( 'Customize Cart', 'sydney' ),
				'action_url'           => Sydney_Setup_Checklist_Config::customizer_section_url( 'sydney_section_shop_cart' ),
				'requires_woocommerce' => true,
			),
			'blog-options' => array(
				'title'        => __( 'Customize Blog Options', 'sydney' ),
				'description'  => __( 'Control how your blog posts appear: layout, style, width, and more.', 'sydney' ),
				'completion'   => 'blog_customized',
				'action_label' => __( 'Customize Blog', 'sydney' ),
				'action_url'   => Sydney_Setup_Checklist_Config::customizer_section_url( 'sydney_section_blog_archives' ),
			),
		),
	),
	'performance' => array(
		'label' => __( 'Setup Site Performance', 'sydney' ),
		'items' => array(
			'site-backup'        => array(
				'title'        => __( 'Enable Site Backup', 'sydney' ),
				'description'  => __( 'Set up automatic backups so your site is always recoverable if something goes wrong.', 'sydney' ),
				'completion'   => 'site_backup',
				'action_label' => __( 'Install Duplicator', 'sydney' ),
				'plugin_slug'         => 'duplicator',
				'plugin_path'         => 'duplicator/duplicator.php',
				'plugin_alternatives' => array( 'duplicator-pro' => 'duplicator-pro/duplicator-pro.php' ),
			),
			'seo'                => array(
				'title'        => __( 'Improve Your SEO', 'sydney' ),
				'description'  => __( 'Improve your rankings, set meta titles and descriptions, and get found on Google.', 'sydney' ),
				'completion'   => 'seo',
				'action_label' => __( 'Install AIOSEO', 'sydney' ),
				'plugin_slug'         => 'all-in-one-seo-pack',
				'plugin_path'         => 'all-in-one-seo-pack/all_in_one_seo_pack.php',
				'plugin_alternatives' => array( 'all-in-one-seo-pack-pro' => 'all-in-one-seo-pack-pro/all_in_one_seo_pack.php' ),
			),
			'privacy-compliance' => array(
				'title'        => __( 'Set Up Privacy Compliance', 'sydney' ),
				'description'  => __( 'Add a cookie consent banner and manage GDPR, CCPA, and privacy compliance for your visitors.', 'sydney' ),
				'completion'   => 'privacy_compliance',
				'action_label' => __( 'Install WPConsent', 'sydney' ),
				'plugin_slug'  => 'wpconsent-cookies-banner-privacy-suite',
				'plugin_path'  => 'wpconsent-cookies-banner-privacy-suite/wpconsent.php',
			),
		),
	),
);
