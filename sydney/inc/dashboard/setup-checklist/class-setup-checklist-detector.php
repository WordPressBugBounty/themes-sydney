<?php
/**
 * Setup Checklist completion detection.
 *
 * @package Sydney
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Detects Setup Checklist item completion.
 *
 * Signals with a detector below are read from the site's state on every
 * request. Every other signal (Customizer saves, the Review Pages
 * acknowledgement) is recorded per admin in user meta, so each admin keeps
 * their own progress.
 */
class Sydney_Setup_Checklist_Detector {

	/**
	 * User meta key holding the recorded completion signals.
	 */
	const COMPLETIONS_META_KEY = 'sydney_setup_checklist_completions';

	/**
	 * Completion signal => detector method.
	 *
	 * @var array<string,string>
	 */
	private $detectors = array(
		'homepage'               => 'detect_homepage',
		'navigation_menu'        => 'detect_navigation_menu',
		'contact_form'           => 'detect_contact_form',
		'woocommerce_onboarding' => 'detect_woocommerce_onboarding',
		'site_backup'            => 'detect_site_backup',
		'seo'                    => 'detect_seo',
		'privacy_compliance'     => 'detect_privacy_compliance',
	);

	/**
	 * Cached completion results for the current request.
	 *
	 * @var array<string,bool>
	 */
	private $results = array();

	/**
	 * Cached recorded completions for the current user.
	 *
	 * @var array|null
	 */
	private $recorded = null;

	/**
	 * Whether a completion signal is satisfied.
	 *
	 * @param string $completion Completion signal key.
	 * @return bool
	 */
	public function is_complete( $completion ) {
		$completion = sanitize_key( $completion );

		if ( '' === $completion ) {
			return false;
		}

		if ( array_key_exists( $completion, $this->results ) ) {
			return $this->results[ $completion ];
		}

		if ( isset( $this->detectors[ $completion ] ) ) {
			$method = $this->detectors[ $completion ];

			$this->results[ $completion ] = (bool) $this->{$method}();
		} else {
			$recorded = $this->get_recorded();

			$this->results[ $completion ] = ! empty( $recorded[ $completion ] );
		}

		return $this->results[ $completion ];
	}

	/**
	 * Records a completion signal for the current admin. Idempotent.
	 *
	 * @param string $completion Completion signal key.
	 * @return bool True when the signal is recorded, now or before.
	 */
	public function record_complete( $completion ) {
		$completion = sanitize_key( $completion );
		$user_id    = get_current_user_id();

		if ( '' === $completion || ! $user_id || ! current_user_can( 'manage_options' ) ) {
			return false;
		}

		$recorded = $this->get_recorded();

		if ( empty( $recorded[ $completion ] ) ) {
			$recorded[ $completion ] = true;

			if ( ! update_user_meta( $user_id, self::COMPLETIONS_META_KEY, $recorded ) ) {
				return false;
			}

			$this->recorded = $recorded;
		}

		$this->results[ $completion ] = true;

		return true;
	}

	/**
	 * A static homepage is set and published.
	 *
	 * @return bool
	 */
	private function detect_homepage() {
		if ( 'page' !== get_option( 'show_on_front' ) ) {
			return false;
		}

		$page_id = absint( get_option( 'page_on_front' ) );

		if ( ! $page_id ) {
			return false;
		}

		return 'publish' === get_post_status( $page_id );
	}

	/**
	 * A menu is assigned to the primary location.
	 *
	 * @return bool
	 */
	private function detect_navigation_menu() {
		return has_nav_menu( 'primary' );
	}

	/**
	 * A recognized form plugin is active.
	 *
	 * @return bool
	 */
	private function detect_contact_form() {
		if ( function_exists( 'wpforms' ) || defined( 'WPFORMS_VERSION' ) ) {
			return true;
		}

		return $this->is_any_plugin_active(
			array(
				'wpforms-lite/wpforms.php',
				'wpforms/wpforms.php',
				'contact-form-7/wp-contact-form-7.php',
				'gravityforms/gravityforms.php',
				'ninja-forms/ninja-forms.php',
				'formidable/formidable.php',
				'fluentform/fluentform.php',
				'forminator/forminator.php',
			)
		);
	}

	/**
	 * WooCommerce's own onboarding is finished or skipped. WooCommerce
	 * counts a skipped profiler as done too.
	 *
	 * @return bool
	 */
	private function detect_woocommerce_onboarding() {
		$profile = get_option( 'woocommerce_onboarding_profile', array() );

		if ( is_array( $profile ) && ( ! empty( $profile['completed'] ) || ! empty( $profile['skipped'] ) ) ) {
			return true;
		}

		return 'yes' === get_option( 'woocommerce_task_list_complete' );
	}

	/**
	 * A recognized backup plugin is active.
	 *
	 * @return bool
	 */
	private function detect_site_backup() {
		return $this->is_any_plugin_active(
			array(
				'duplicator/duplicator.php',
				'duplicator-pro/duplicator-pro.php',
				'updraftplus/updraftplus.php',
				'backwpup/backwpup.php',
				'wpvivid-backuprestore/wpvivid-backuprestore.php',
				'all-in-one-wp-migration/all-in-one-wp-migration.php',
			)
		);
	}

	/**
	 * A recognized SEO plugin is active.
	 *
	 * @return bool
	 */
	private function detect_seo() {
		return $this->is_any_plugin_active(
			array(
				'all-in-one-seo-pack/all_in_one_seo_pack.php',
				'all-in-one-seo-pack-pro/all_in_one_seo_pack.php',
				'wordpress-seo/wp-seo.php',
				'seo-by-rank-math/rank-math.php',
				'wp-seopress/seopress.php',
				'autodescription/autodescription.php',
			)
		);
	}

	/**
	 * A recognized consent plugin is active.
	 *
	 * @return bool
	 */
	private function detect_privacy_compliance() {
		return $this->is_any_plugin_active(
			array(
				'wpconsent-cookies-banner-privacy-suite/wpconsent.php',
				'complianz-gdpr/complianz-gpdr.php',
				'cookie-law-info/cookie-law-info.php',
				'cookie-notice/cookie-notice.php',
				'gdpr-cookie-compliance/moove-gdpr.php',
			)
		);
	}

	/**
	 * Whether any of the plugins is active.
	 *
	 * @param string[] $plugins Plugin basenames.
	 * @return bool
	 */
	private function is_any_plugin_active( $plugins ) {
		foreach ( $plugins as $plugin ) {
			if ( Sydney_Setup_Checklist_Plugins::is_active( $plugin ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * The current admin's recorded completions.
	 *
	 * @return array
	 */
	private function get_recorded() {
		if ( null !== $this->recorded ) {
			return $this->recorded;
		}

		$user_id  = get_current_user_id();
		$recorded = $user_id ? get_user_meta( $user_id, self::COMPLETIONS_META_KEY, true ) : array();

		$this->recorded = is_array( $recorded ) ? $recorded : array();

		return $this->recorded;
	}
}
