<?php
/**
 * Menu Items admin view.
 *
 * @package RestaurantManager
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Check capability.
if ( ! current_user_can( 'manage_restaurant_menu' ) ) {
	wp_die( esc_html__( 'Unauthorized', 'restaurant-manager' ) );
}

$items = \Restaurant_Manager\Data_Manager::get_menu_items();
$categories = get_terms( array(
	'taxonomy'   => 'restaurant_menu_category',
	'hide_empty' => false,
) );

?>
<div class="restaurant-manager-page restaurant-manager-menu-items">
	<div class="restaurant-manager-header">
		<h1><?php esc_html_e( 'Menu Items', 'restaurant-manager' ); ?></h1>
		<p class="description"><?php esc_html_e( 'Manage your restaurant menu items, prices, and descriptions', 'restaurant-manager' ); ?></p>
	</div>

	<div class="menu-items-actions">
		<button class="button button-primary button-large" id="btn-add-item">
			<?php esc_html_e( '+ Add Menu Item', 'restaurant-manager' ); ?>
		</button>
	</div>

	<div class="menu-items-container">
		<?php if ( empty( $items ) ) : ?>
			<div class="restaurant-manager-notice notice-info">
				<p><?php esc_html_e( 'No menu items yet. Click "Add Menu Item" to create one.', 'restaurant-manager' ); ?></p>
			</div>
		<?php else : ?>
			<div class="menu-items-list" id="menu-items-list">
				<?php foreach ( $items as $item ) : ?>
					<div class="menu-item-card" data-item-id="<?php echo absint( $item['id'] ); ?>">
						<div class="menu-item-header">
							<h3 class="menu-item-name"><?php echo esc_html( $item['name'] ); ?></h3>
							<span class="menu-item-price"><?php echo esc_html( $item['price'] ); ?>€</span>
						</div>

						<?php if ( ! empty( $item['description'] ) ) : ?>
							<p class="menu-item-description"><?php echo wp_kses_post( substr( $item['description'], 0, 150 ) ); ?></p>
						<?php endif; ?>

						<div class="menu-item-meta">
							<?php if ( ! empty( $item['categories'] ) ) : ?>
								<span class="menu-item-category">
									<?php
									echo esc_html( implode( ', ', array_map( function( $term_id ) {
										$term = get_term( $term_id );
										return $term ? $term->name : '';
									}, $item['categories'] ) ) );
									?>
								</span>
							<?php endif; ?>

							<span class="menu-item-visibility <?php echo $item['visible'] ? 'visible' : 'hidden'; ?>">
								<?php echo $item['visible'] ? esc_html__( 'Visible', 'restaurant-manager' ) : esc_html__( 'Hidden', 'restaurant-manager' ); ?>
							</span>
						</div>

						<div class="menu-item-actions">
							<button class="button button-small btn-edit-item" data-item-id="<?php echo absint( $item['id'] ); ?>">
								<?php esc_html_e( 'Edit', 'restaurant-manager' ); ?>
							</button>
							<button class="button button-small btn-toggle-visibility" data-item-id="<?php echo absint( $item['id'] ); ?>">
								<?php echo $item['visible'] ? esc_html__( 'Hide', 'restaurant-manager' ) : esc_html__( 'Show', 'restaurant-manager' ); ?>
							</button>
							<button class="button button-small button-danger btn-delete-item" data-item-id="<?php echo absint( $item['id'] ); ?>">
								<?php esc_html_e( 'Delete', 'restaurant-manager' ); ?>
							</button>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>

<!-- Modal for adding/editing menu items -->
<div id="menu-item-modal" class="restaurant-manager-modal" style="display: none;">
	<div class="modal-overlay"></div>
	<div class="modal-content">
		<div class="modal-header">
			<h2 id="modal-title"><?php esc_html_e( 'Add Menu Item', 'restaurant-manager' ); ?></h2>
			<button class="modal-close" aria-label="<?php esc_attr_e( 'Close', 'restaurant-manager' ); ?>">&times;</button>
		</div>
		<form id="menu-item-form" class="restaurant-manager-form">
			<?php wp_nonce_field( 'restaurant_menu_items', 'restaurant_menu_items_nonce' ); ?>
			<input type="hidden" id="item-id" name="item_id" value="">

			<div class="form-group">
				<label for="item-name"><?php esc_html_e( 'Item Name', 'restaurant-manager' ); ?></label>
				<input type="text" id="item-name" name="name" required aria-label="<?php esc_attr_e( 'Item Name', 'restaurant-manager' ); ?>">
			</div>

			<div class="form-group">
				<label for="item-price"><?php esc_html_e( 'Price', 'restaurant-manager' ); ?></label>
				<div class="input-wrapper">
					<input type="number" id="item-price" name="price" step="0.01" min="0" required aria-label="<?php esc_attr_e( 'Price', 'restaurant-manager' ); ?>">
					<span class="currency">€</span>
				</div>
			</div>

			<div class="form-group">
				<label for="item-description"><?php esc_html_e( 'Description', 'restaurant-manager' ); ?></label>
				<textarea id="item-description" name="description" rows="4" aria-label="<?php esc_attr_e( 'Description', 'restaurant-manager' ); ?>"></textarea>
			</div>

			<div class="form-group">
				<label><?php esc_html_e( 'Categories', 'restaurant-manager' ); ?></label>
				<div id="item-categories" class="checkbox-group">
					<?php foreach ( $categories as $category ) : ?>
						<div class="checkbox">
							<input type="checkbox" id="cat-<?php echo absint( $category->term_id ); ?>" name="categories" value="<?php echo absint( $category->term_id ); ?>">
							<label for="cat-<?php echo absint( $category->term_id ); ?>"><?php echo esc_html( $category->name ); ?></label>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="form-group">
				<label><?php esc_html_e( 'Badges', 'restaurant-manager' ); ?></label>
				<div class="checkbox-group">
					<div class="checkbox">
						<input type="checkbox" id="badge-vegan" name="badges" value="vegan">
						<label for="badge-vegan"><?php esc_html_e( 'Vegan', 'restaurant-manager' ); ?></label>
					</div>
					<div class="checkbox">
						<input type="checkbox" id="badge-gluten-free" name="badges" value="gluten-free">
						<label for="badge-gluten-free"><?php esc_html_e( 'Gluten-free', 'restaurant-manager' ); ?></label>
					</div>
					<div class="checkbox">
						<input type="checkbox" id="badge-spicy" name="badges" value="spicy">
						<label for="badge-spicy"><?php esc_html_e( 'Spicy', 'restaurant-manager' ); ?></label>
					</div>
				</div>
			</div>

			<div class="form-group">
				<label for="item-allergens"><?php esc_html_e( 'Allergens (comma-separated)', 'restaurant-manager' ); ?></label>
				<input type="text" id="item-allergens" name="allergens" aria-label="<?php esc_attr_e( 'Allergens', 'restaurant-manager' ); ?>">
			</div>

			<div class="form-actions">
				<button type="submit" class="button button-primary">
					<?php esc_html_e( 'Save Item', 'restaurant-manager' ); ?>
				</button>
				<button type="button" class="button" id="btn-modal-close">
					<?php esc_html_e( 'Cancel', 'restaurant-manager' ); ?>
				</button>
			</div>
		</form>
	</div>
</div>
