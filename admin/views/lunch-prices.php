<?php
/**
 * Lunch Prices admin view.
 *
 * @package RestaurantManager
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Check capability.
if ( ! current_user_can( 'manage_restaurant_prices' ) ) {
	wp_die( esc_html__( 'Unauthorized', 'restaurant-manager' ) );
}

$prices = \Restaurant_Manager\Data_Manager::get_lunch_prices();
$success = false !== get_transient( 'restaurant_lunch_prices_updated' );

?>
<div class="restaurant-manager-page restaurant-manager-lunch-prices">
	<div class="restaurant-manager-header">
		<h1><?php esc_html_e( 'Lunch Prices', 'restaurant-manager' ); ?></h1>
		<p class="description"><?php esc_html_e( 'Update the daily lunch prices and information', 'restaurant-manager' ); ?></p>
	</div>

	<?php if ( $success ) : ?>
		<div class="restaurant-manager-notice notice-success">
			<p><?php esc_html_e( 'Lunch prices updated successfully!', 'restaurant-manager' ); ?></p>
		</div>
	<?php endif; ?>

	<form method="post" action="" class="restaurant-manager-form">
		<?php wp_nonce_field( 'restaurant_lunch_prices', 'restaurant_lunch_prices_nonce' ); ?>

		<div class="form-section">
			<h2><?php esc_html_e( 'Prices', 'restaurant-manager' ); ?></h2>

			<div class="form-group">
				<label for="lunch_price"><?php esc_html_e( 'Main Lunch Price', 'restaurant-manager' ); ?></label>
				<div class="input-wrapper">
					<input
						type="number"
						id="lunch_price"
						name="lunch_price"
						value="<?php echo esc_attr( $prices['price'] ); ?>"
						step="0.01"
						min="0"
						required
						aria-label="<?php esc_attr_e( 'Main Lunch Price', 'restaurant-manager' ); ?>"
					/>
					<span class="currency">€</span>
				</div>
			</div>

			<div class="form-group">
				<label for="lunch_soup_price"><?php esc_html_e( 'Soup Price', 'restaurant-manager' ); ?></label>
				<div class="input-wrapper">
					<input
						type="number"
						id="lunch_soup_price"
						name="lunch_soup_price"
						value="<?php echo esc_attr( $prices['soup_price'] ); ?>"
						step="0.01"
						min="0"
						aria-label="<?php esc_attr_e( 'Soup Price', 'restaurant-manager' ); ?>"
					/>
					<span class="currency">€</span>
				</div>
			</div>

			<div class="form-group">
				<label for="lunch_kids_price"><?php esc_html_e( 'Kids Lunch Price', 'restaurant-manager' ); ?></label>
				<div class="input-wrapper">
					<input
						type="number"
						id="lunch_kids_price"
						name="lunch_kids_price"
						value="<?php echo esc_attr( $prices['kids_price'] ); ?>"
						step="0.01"
						min="0"
						aria-label="<?php esc_attr_e( 'Kids Lunch Price', 'restaurant-manager' ); ?>"
					/>
					<span class="currency">€</span>
				</div>
			</div>

			<div class="form-group">
				<label for="lunch_kids_text"><?php esc_html_e( 'Kids Price Text', 'restaurant-manager' ); ?></label>
				<input
					type="text"
					id="lunch_kids_text"
					name="lunch_kids_text"
					value="<?php echo esc_attr( $prices['kids_text'] ); ?>"
					placeholder="<?php esc_attr_e( 'e.g., €/age year', 'restaurant-manager' ); ?>"
					aria-label="<?php esc_attr_e( 'Kids Price Text', 'restaurant-manager' ); ?>"
				/>
				<small><?php esc_html_e( 'Additional text for kids price', 'restaurant-manager' ); ?></small>
			</div>
		</div>

		<div class="form-section">
			<h2><?php esc_html_e( 'Information', 'restaurant-manager' ); ?></h2>

			<div class="form-group">
				<label for="lunch_time"><?php esc_html_e( 'Lunch Time', 'restaurant-manager' ); ?></label>
				<input
					type="text"
					id="lunch_time"
					name="lunch_time"
					value="<?php echo esc_attr( $prices['time'] ); ?>"
					placeholder="<?php esc_attr_e( 'e.g., 11:00 - 14:00', 'restaurant-manager' ); ?>"
					aria-label="<?php esc_attr_e( 'Lunch Time', 'restaurant-manager' ); ?>"
				/>
			</div>

			<div class="form-group">
				<label for="lunch_description"><?php esc_html_e( 'Description', 'restaurant-manager' ); ?></label>
				<textarea
					id="lunch_description"
					name="lunch_description"
					rows="4"
					aria-label="<?php esc_attr_e( 'Description', 'restaurant-manager' ); ?>"
				><?php echo esc_textarea( $prices['description'] ); ?></textarea>
				<small><?php esc_html_e( 'Optional description for the lunch offer', 'restaurant-manager' ); ?></small>
			</div>
		</div>

		<div class="form-section">
			<h2><?php esc_html_e( 'Status', 'restaurant-manager' ); ?></h2>

			<div class="form-group checkbox">
				<input
					type="checkbox"
					id="lunch_visible"
					name="lunch_visible"
					value="1"
					<?php checked( $prices['visible'], true ); ?>
					aria-label="<?php esc_attr_e( 'Show lunch on website', 'restaurant-manager' ); ?>"
				/>
				<label for="lunch_visible"><?php esc_html_e( 'Show lunch on website', 'restaurant-manager' ); ?></label>
			</div>

			<div class="form-group checkbox">
				<input
					type="checkbox"
					id="lunch_sold_out"
					name="lunch_sold_out"
					value="1"
					<?php checked( $prices['sold_out'], true ); ?>
					aria-label="<?php esc_attr_e( 'Lunch sold out', 'restaurant-manager' ); ?>"
				/>
				<label for="lunch_sold_out"><?php esc_html_e( 'Lunch sold out', 'restaurant-manager' ); ?></label>
			</div>

			<div class="form-group" id="sold-out-text-group" style="<?php echo $prices['sold_out'] ? '' : 'display: none;'; ?>">
				<label for="lunch_sold_out_text"><?php esc_html_e( 'Sold Out Message', 'restaurant-manager' ); ?></label>
				<input
					type="text"
					id="lunch_sold_out_text"
					name="lunch_sold_out_text"
					value="<?php echo esc_attr( $prices['sold_out_text'] ); ?>"
					placeholder="<?php esc_attr_e( 'e.g., Today\'s lunch is sold out', 'restaurant-manager' ); ?>"
					aria-label="<?php esc_attr_e( 'Sold Out Message', 'restaurant-manager' ); ?>"
				/>
			</div>
		</div>

		<div class="form-actions">
			<button type="submit" class="button button-primary button-large">
				<?php esc_html_e( 'Save Changes', 'restaurant-manager' ); ?>
			</button>
		</div>
	</form>
</div>
