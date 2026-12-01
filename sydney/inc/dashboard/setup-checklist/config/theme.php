<?php
/**
 * Setup Checklist theme integration.
 *
 * `version_constant` is defined only on Sydney Pro, which turns the Pro
 * feature cards into Installed badges.
 *
 * @package Sydney
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'pro' => array(
		'version_constant' => 'SYDNEY_PRO_VERSION',
		'upgrade_label'    => __( 'Upgrade', 'sydney' ),
		'upgrade_url'      => sydney_admin_upgrade_link(
			'https://athemes.com/sydney-upgrade',
			array(
				'utm_source'   => 'setup_checklist',
				'utm_medium'   => 'link',
				'utm_campaign' => 'Sydney',
				'utm_content'  => 'pro_feature',
			),
			'setup-checklist-pro-feature-link'
		),
	),
);
