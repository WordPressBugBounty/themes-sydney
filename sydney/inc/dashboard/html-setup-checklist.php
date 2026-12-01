<?php
/**
 * Setup Checklist page: progress, the starter hero, the three actionable
 * sections, the promotional sections and the page footer.
 *
 * Required from Sydney_Dashboard::html_setup_checklist().
 *
 * @package Dashboard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sydney_checklist     = Sydney_Setup_Checklist::instance();
$sydney_sections      = $sydney_checklist->get_actionable_sections();
$sydney_promotions    = $sydney_checklist->get_promotional_sections();
$sydney_progress      = $sydney_checklist->get_progress();
$sydney_checklist_url = $sydney_checklist->get_page_url();
$sydney_can_plugins   = current_user_can( 'install_plugins' ) && current_user_can( 'activate_plugins' );
$sydney_is_done       = $sydney_progress['total'] > 0 && $sydney_progress['completed'] === $sydney_progress['total'];
$sydney_dismiss_url   = wp_nonce_url( add_query_arg( 'action', 'sydney_dismiss_setup_checklist', admin_url( 'admin-post.php' ) ), 'sydney_dismiss_setup_checklist' );
$sydney_version       = defined( 'SYDNEY_PRO_VERSION' )
	/* translators: %s: Sydney Pro version number. */
	? sprintf( __( 'Sydney Pro %s', 'sydney' ), SYDNEY_PRO_VERSION )
	/* translators: %s: Sydney version number. */
	: sprintf( __( 'Sydney %s', 'sydney' ), wp_get_theme( get_template() )->get( 'Version' ) );
?>
<div class="sydney-setup-checklist">

	<div class="sydney-dashboard-card sydney-setup-checklist-header">
		<div class="sydney-dashboard-card-header">
			<h2><?php esc_html_e( 'Sydney Setup Checklist', 'sydney' ); ?></h2>
			<div class="sydney-setup-checklist-progress<?php echo $sydney_is_done ? ' is-complete' : ''; ?>">
				<div class="sydney-setup-checklist-progress-meta">
					<span><?php esc_html_e( 'Setup Progress', 'sydney' ); ?></span>
					<span class="sydney-setup-checklist-progress-count">
						<?php
						/* translators: 1: completed steps, 2: total steps. */
						echo esc_html( sprintf( __( '%1$d / %2$d', 'sydney' ), $sydney_progress['completed'], $sydney_progress['total'] ) );
						?>
					</span>
				</div>
				<div class="sydney-setup-checklist-progress-bar" role="progressbar" aria-label="<?php esc_attr_e( 'Setup Progress', 'sydney' ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo absint( $sydney_progress['percentage'] ); ?>">
					<span style="width:<?php echo absint( $sydney_progress['percentage'] ); ?>%"></span>
				</div>
			</div>
		</div>
	</div>

	<?php require get_template_directory() . '/inc/dashboard/html-hero.php'; // phpcs:ignore WPThemeReview.CoreFunctionality.FileInclude.FileIncludeFound ?>

	<div class="sydney-setup-checklist-sections">
		<?php foreach ( $sydney_sections as $sydney_section_key => $sydney_section ) : ?>
			<?php
			$sydney_section_done  = ! empty( $sydney_section['is_complete'] );
			$sydney_section_class = 'sydney-setup-checklist-category' . ( $sydney_section_done ? ' is-complete is-collapsed' : '' );
			$sydney_items_id      = 'sydney-setup-items-' . $sydney_section_key;
			?>
			<section class="<?php echo esc_attr( $sydney_section_class ); ?>" data-category="<?php echo esc_attr( $sydney_section_key ); ?>">
				<div class="sydney-setup-checklist-category-box">
					<header class="sydney-setup-checklist-category-header">
						<h3 class="sydney-setup-checklist-category-label"><?php echo esc_html( $sydney_section['label'] ); ?></h3>
						<span class="sydney-setup-checklist-badge <?php echo $sydney_section_done ? 'is-complete' : 'is-incomplete'; ?>">
							<?php echo $sydney_section_done ? esc_html__( 'Complete', 'sydney' ) : esc_html__( 'Incomplete', 'sydney' ); ?>
						</span>
						<button type="button"
							class="sydney-setup-checklist-category-toggle"
							aria-expanded="<?php echo $sydney_section_done ? 'false' : 'true'; ?>"
							aria-controls="<?php echo esc_attr( $sydney_items_id ); ?>"
							aria-label="<?php
								/* translators: %s: name of the setup checklist section, e.g. "Set Up The Basics" */
								echo esc_attr( sprintf( __( 'Toggle %s items', 'sydney' ), $sydney_section['label'] ) );
							?>">
							<?php echo sydney_dashboard_icon( 'chevron-down', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
					</header>

					<ul id="<?php echo esc_attr( $sydney_items_id ); ?>" class="sydney-setup-checklist-items">
						<?php foreach ( $sydney_section['items'] as $sydney_item_key => $sydney_item ) : ?>
							<?php
							$sydney_item_done  = ! empty( $sydney_item['is_complete'] );
							$sydney_is_plugin  = ! empty( $sydney_item['plugin_slug'] ) && ! empty( $sydney_item['plugin_path'] );
							$sydney_has_action = ! $sydney_item_done && ( $sydney_is_plugin ? $sydney_can_plugins : ! empty( $sydney_item['action_url'] ) );
							?>
							<li class="sydney-setup-checklist-item<?php echo $sydney_item_done ? ' is-done' : ''; ?>" data-item-slug="<?php echo esc_attr( $sydney_item_key ); ?>">
								<span class="sydney-setup-checklist-item-status">
									<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
										<circle cx="9" cy="9" r="8" stroke="currentColor" stroke-width="1.5" fill="none" class="ring" />
										<path d="M5 9.5l2.5 2.5L13 7" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round" class="check" />
									</svg>
									<span class="screen-reader-text"><?php echo $sydney_item_done ? esc_html__( 'Complete', 'sydney' ) : esc_html__( 'Not complete', 'sydney' ); ?></span>
								</span>

								<div class="sydney-setup-checklist-item-text">
									<span class="sydney-setup-checklist-item-title bt-font-weight-500"><?php echo esc_html( $sydney_item['title'] ); ?></span>
									<?php if ( ! empty( $sydney_item['description'] ) ) : ?>
										<span class="sydney-setup-checklist-item-desc bt-text-color-grey"><?php echo esc_html( $sydney_item['description'] ); ?></span>
									<?php endif; ?>
								</div>

								<?php if ( $sydney_has_action ) : ?>
									<div class="sydney-setup-checklist-item-actions">
										<?php if ( $sydney_is_plugin ) : ?>
											<a href="<?php echo esc_url( $sydney_checklist_url ); ?>"
												class="button-secondary sydney-dashboard-plugin-ajax-button sydney-ajax-success-redirect"
												data-type="<?php echo esc_attr( isset( $sydney_item['plugin_action'] ) ? $sydney_item['plugin_action'] : 'install' ); ?>"
												data-slug="<?php echo esc_attr( $sydney_item['plugin_slug'] ); ?>"
												data-path="<?php echo esc_attr( $sydney_item['plugin_path'] ); ?>">
												<?php echo esc_html( $sydney_item['action_label'] ); ?>
											</a>
										<?php else : ?>
											<a href="<?php echo esc_url( $sydney_item['action_url'] ); ?>" class="button-secondary">
												<?php echo esc_html( $sydney_item['action_label'] ); ?>
											</a>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endforeach; ?>
	</div>

	<?php foreach ( $sydney_promotions as $sydney_promo_key => $sydney_promo ) : ?>
		<?php
		$sydney_footer_type = isset( $sydney_promo['footer_action_type'] ) ? $sydney_promo['footer_action_type'] : 'link';
		$sydney_has_footer  = ! empty( $sydney_promo['footer_action_label'] ) && ( 'plugin' === $sydney_footer_type ? $sydney_can_plugins && ! empty( $sydney_promo['footer_plugin_slug'] ) : ! empty( $sydney_promo['footer_action_url'] ) );
		?>
		<div class="sydney-dashboard-card sydney-setup-checklist-promo" data-promotion="<?php echo esc_attr( $sydney_promo_key ); ?>">
			<div class="sydney-dashboard-card-header">
				<h2><?php echo esc_html( $sydney_promo['label'] ); ?></h2>
				<?php if ( ! empty( $sydney_promo['subtitle'] ) ) : ?>
					<p class="bt-text-color-grey bt-m-0"><?php echo esc_html( $sydney_promo['subtitle'] ); ?></p>
				<?php endif; ?>
			</div>
			<div class="sydney-dashboard-card-body">
				<div class="sydney-dashboard-row">
					<?php foreach ( $sydney_promo['items'] as $sydney_card ) : ?>
						<?php
						$sydney_card_type   = isset( $sydney_card['action_type'] ) ? $sydney_card['action_type'] : '';
						$sydney_card_plugin = 'plugin' === $sydney_card_type && $sydney_can_plugins && ! empty( $sydney_card['plugin_slug'] ) && ! empty( $sydney_card['plugin_path'] );
						$sydney_card_link   = 'link' === $sydney_card_type && ! empty( $sydney_card['action_url'] );
						?>
						<div class="sydney-dashboard-column sydney-dashboard-column-4">
							<div class="sydney-dashboard-feature-card<?php echo ! empty( $sydney_card['icon'] ) ? ' sydney-dashboard-feature-card-plugin' : ''; ?>">
								<?php if ( ! empty( $sydney_card['icon'] ) ) : ?>
									<img src="<?php echo esc_url( $sydney_card['icon'] ); ?>" width="40" height="40" alt="" />
								<?php endif; ?>
								<div class="sydney-dashboard-feature-card-title">
									<h3><?php echo esc_html( $sydney_card['title'] ); ?></h3>
									<?php if ( ! empty( $sydney_card['badge_label'] ) ) : ?>
										<span class="sydney-setup-checklist-badge <?php echo esc_attr( $sydney_card['badge_class'] ); ?>"><?php echo esc_html( $sydney_card['badge_label'] ); ?></span>
									<?php endif; ?>
								</div>
								<?php if ( ! empty( $sydney_card['description'] ) ) : ?>
									<p class="sydney-setup-checklist-promo-desc bt-text-color-grey"><?php echo esc_html( $sydney_card['description'] ); ?></p>
								<?php endif; ?>
								<?php if ( $sydney_card_plugin || $sydney_card_link ) : ?>
									<div class="sydney-dashboard-feature-card-actions">
										<?php if ( $sydney_card_plugin ) : ?>
											<a href="<?php echo esc_url( $sydney_checklist_url ); ?>"
												class="sydney-dashboard-link sydney-dashboard-link-success sydney-dashboard-plugin-ajax-button sydney-ajax-success-redirect"
												data-type="<?php echo esc_attr( isset( $sydney_card['plugin_action'] ) ? $sydney_card['plugin_action'] : 'install' ); ?>"
												data-slug="<?php echo esc_attr( $sydney_card['plugin_slug'] ); ?>"
												data-path="<?php echo esc_attr( $sydney_card['plugin_path'] ); ?>">
												<?php echo esc_html( $sydney_card['action_label'] ); ?>
											</a>
										<?php else : ?>
											<a href="<?php echo esc_url( $sydney_card['action_url'] ); ?>" class="sydney-dashboard-link"<?php echo ! empty( $sydney_card['action_external'] ) ? ' target="_blank" rel="noopener"' : ''; ?>>
												<?php echo esc_html( $sydney_card['action_label'] ); ?>
											</a>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<?php if ( ! empty( $sydney_promo['footer_text'] ) ) : ?>
					<div class="sydney-setup-checklist-promo-footer">
						<p class="bt-text-color-grey"><?php echo esc_html( $sydney_promo['footer_text'] ); ?></p>
						<?php if ( $sydney_has_footer && 'plugin' === $sydney_footer_type ) : ?>
							<a href="<?php echo esc_url( $sydney_checklist_url ); ?>"
								class="button button-primary sydney-dashboard-plugin-ajax-button sydney-ajax-success-redirect"
								data-type="<?php echo esc_attr( isset( $sydney_promo['footer_plugin_action'] ) ? $sydney_promo['footer_plugin_action'] : 'install' ); ?>"
								data-slug="<?php echo esc_attr( $sydney_promo['footer_plugin_slug'] ); ?>"
								data-path="<?php echo esc_attr( $sydney_promo['footer_plugin_path'] ); ?>">
								<?php echo esc_html( $sydney_promo['footer_action_label'] ); ?>
							</a>
						<?php elseif ( $sydney_has_footer ) : ?>
							<a href="<?php echo esc_url( $sydney_promo['footer_action_url'] ); ?>" class="button button-primary"<?php echo ! empty( $sydney_promo['footer_action_external'] ) ? ' target="_blank" rel="noopener"' : ''; ?>>
								<?php echo esc_html( $sydney_promo['footer_action_label'] ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	<?php endforeach; ?>

	<footer class="sydney-setup-checklist-footer">
		<a class="sydney-setup-checklist-dismiss" href="<?php echo esc_url( $sydney_dismiss_url ); ?>"><?php esc_html_e( 'Complete Setup Checklist', 'sydney' ); ?></a>

		<nav class="sydney-setup-checklist-footer-links" aria-label="<?php esc_attr_e( 'aThemes resources', 'sydney' ); ?>">
			<a href="<?php echo esc_url( $this->settings['support_link'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Support', 'sydney' ); ?></a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( $this->settings['documentation_link'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Docs', 'sydney' ); ?></a>
			<span aria-hidden="true">/</span>
			<a href="<?php echo esc_url( $this->settings['community_link'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Community', 'sydney' ); ?></a>
			<span aria-hidden="true">/</span>
			<a href="https://athemes.com/wordpress-plugins/" target="_blank" rel="noopener"><?php esc_html_e( 'Free Plugins', 'sydney' ); ?></a>
		</nav>

		<p class="sydney-setup-checklist-footer-meta bt-text-color-grey">
			<?php
			printf(
				/* translators: 1: five-star link to the review form, 2: WordPress.org link to the review form. */
				esc_html__( 'Enjoying Sydney? Please rate us %1$s on %2$s', 'sydney' ),
				'<a href="' . esc_url( $this->settings['review_link'] ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr__( 'Rate Sydney five stars on WordPress.org', 'sydney' ) . '">&#9733;&#9733;&#9733;&#9733;&#9733;</a>',
				'<a href="' . esc_url( $this->settings['review_link'] ) . '" target="_blank" rel="noopener">WordPress.org</a>'
			);
			?>
			<span class="sydney-setup-checklist-footer-version"><?php echo esc_html( $sydney_version ); ?></span>
		</p>
	</footer>
</div>
