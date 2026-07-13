<?php
/**
 * Lunch prices public template.
 *
 * @package RestaurantManager
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$prices = \Restaurant_Manager\Data_Manager::get_lunch_prices();

// Don't show if not visible.
if ( ! $prices['visible'] ) {
	return;
}

?>
<div class="restaurant-manager-lunch-prices">
	<?php if ( $prices['sold_out'] ) : ?>
		<div class="lunch-sold-out">
			<p class="sold-out-message"><?php echo Security::escape_html( $prices['sold_out_text'] ?: esc_html__( 'Today\'s lunch is sold out', 'restaurant-manager' ) ); ?></p>
		</div>
	<?php else : ?>
		<div class="lunch-prices">
			<?php if ( ! empty( $prices['time'] ) ) : ?>
				<p class="lunch-time"><?php echo esc_html( $prices['time'] ); ?></p>
			<?php endif; ?>

			<div class="prices-grid">
				<div class="price-item">
					<span class="price-label"><?php esc_html_e( 'Main Lunch', 'restaurant-manager' ); ?></span>
					<span class="price-value"><?php echo esc_html( $prices['price'] ); ?>€</span>
				</div>

				<?php if ( ! empty( $prices['soup_price'] ) ) : ?>
					<div class="price-item">
						<span class="price-label"><?php esc_html_e( 'Soup', 'restaurant-manager' ); ?></span>
						<span class="price-value"><?php echo esc_html( $prices['soup_price'] ); ?>€</span>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $prices['kids_price'] ) ) : ?>
					<div class="price-item">
						<span class="price-label"><?php esc_html_e( 'Kids', 'restaurant-manager' ); ?></span>
						<span class="price-value"><?php echo esc_html( $prices['kids_price'] ); ?><?php echo ! empty( $prices['kids_text'] ) ? ' ' . esc_html( $prices['kids_text'] ) : '€'; ?></span>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $prices['description'] ) ) : ?>
				<div class="lunch-description">
					<?php echo wp_kses_post( $prices['description'] ); ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
