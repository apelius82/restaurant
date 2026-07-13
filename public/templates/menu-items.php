<?php
/**
 * Menu items public template.
 *
 * @package RestaurantManager
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$category = isset( $atts['category'] ) ? $atts['category'] : '';
$items    = \Restaurant_Manager\Data_Manager::get_menu_items();

// Filter by category if specified.
if ( ! empty( $category ) ) {
	$category_obj = get_term_by( 'slug', $category, 'restaurant_menu_category' );
	if ( $category_obj ) {
		$items = array_filter( $items, function( $item ) use ( $category_obj ) {
			return in_array( $category_obj->term_id, $item['categories'], true );
		} );
	}
}

if ( empty( $items ) ) {
	return;
}

?>
<div class="restaurant-manager-menu-items">
	<div class="menu-items-list">
		<?php foreach ( $items as $item ) : ?>
			<div class="menu-item" data-item-id="<?php echo absint( $item['id'] ); ?>">
				<div class="menu-item-content">
					<h3 class="menu-item-name"><?php echo esc_html( $item['name'] ); ?></h3>

					<?php if ( ! empty( $item['description'] ) ) : ?>
						<p class="menu-item-description"><?php echo wp_kses_post( $item['description'] ); ?></p>
					<?php endif; ?>

					<div class="menu-item-meta">
						<?php if ( ! empty( $item['allergens'] ) ) : ?>
							<div class="allergens">
								<span class="label"><?php esc_html_e( 'Allergens:', 'restaurant-manager' ); ?></span>
								<span class="values"><?php echo esc_html( implode( ', ', $item['allergens'] ) ); ?></span>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $item['badges'] ) ) : ?>
							<div class="badges">
								<?php foreach ( $item['badges'] as $badge ) : ?>
									<span class="badge badge-<?php echo esc_attr( $badge ); ?>"><?php echo esc_html( ucfirst( str_replace( '-', ' ', $badge ) ) ); ?></span>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<div class="menu-item-price">
					<?php echo esc_html( $item['price'] ); ?>€
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
