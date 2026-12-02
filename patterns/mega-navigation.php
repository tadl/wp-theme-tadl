<?php
/**
 * Title: Mega navigation
 * Slug: tadl/mega-navigation
 * Categories: header
 * Inserter: no
 *
 * @package TADL
 */

defined( 'ABSPATH' ) || exit;
?>

<!-- wp:group {"tagName":"nav","className":"tadl-mega-nav","layout":{"type":"default"}} -->
<nav class="wp-block-group tadl-mega-nav">
	<!-- wp:details {"showContent":true,"className":"tadl-mega-disclosure"} -->
	<details class="wp-block-details tadl-mega-disclosure" open>
		<summary><?php esc_html_e( 'Menu', 'tadl' ); ?></summary>
		<!-- wp:group {"className":"tadl-mega-items","layout":{"type":"default"}} -->
		<div class="wp-block-group tadl-mega-items">
			<?php foreach ( tadl_mega_navigation_defaults() as $key => $item ) : ?>
				<!-- wp:details {"className":"tadl-mega-item"} -->
				<details class="wp-block-details tadl-mega-item">
					<summary><?php echo esc_html( $item['label'] ); ?></summary>

					<!-- wp:group {"className":"tadl-mega-panel","layout":{"type":"default"}} -->
					<div class="wp-block-group tadl-mega-panel">
						<!-- wp:group {"className":"tadl-shell tadl-mega-grid","layout":{"type":"default"}} -->
						<div class="wp-block-group tadl-shell tadl-mega-grid">
							<?php $feature_class = 'tadl-mega-feature tadl-mega-feature-' . $key; ?>
							<!-- wp:buttons <?php echo serialize_block_attributes( array( 'className' => $feature_class ) ); ?> -->
							<div class="wp-block-buttons <?php echo esc_attr( $feature_class ); ?>">
								<!-- wp:button -->
								<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $item['feature']['url'] ); ?>"><?php echo esc_html( $item['feature']['label'] ); ?></a></div>
								<!-- /wp:button -->
							</div>
							<!-- /wp:buttons -->

							<?php foreach ( $item['groups'] as $group ) : ?>
								<!-- wp:group {"className":"tadl-mega-column","layout":{"type":"default"}} -->
								<div class="wp-block-group tadl-mega-column">
									<!-- wp:heading -->
									<h2 class="wp-block-heading"><?php echo esc_html( $group['title'] ); ?></h2>
									<!-- /wp:heading -->

									<!-- wp:list {"className":"tadl-mega-links"} -->
									<ul class="wp-block-list tadl-mega-links">
										<?php foreach ( $group['links'] as $link ) : ?>
											<!-- wp:list-item -->
											<li><a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a></li>
											<!-- /wp:list-item -->
										<?php endforeach; ?>
									</ul>
									<!-- /wp:list -->
								</div>
								<!-- /wp:group -->
							<?php endforeach; ?>
						</div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:group -->
				</details>
				<!-- /wp:details -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->
	</details>
	<!-- /wp:details -->
</nav>
<!-- /wp:group -->
