<?php
/**
 * Notices public template.
 *
 * @package RestaurantManager
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$notices = \Restaurant_Manager\Data_Manager::get_active_notices();

if ( empty( $notices ) ) {
	return;
}

?>
<div class="restaurant-manager-notices">
	<?php foreach ( $notices as $notice ) : ?>
		<div class="notice-box notice-type-<?php echo esc_attr( $notice['type'] ); ?>" role="alert">
			<div class="notice-body">
				<?php if ( ! empty( $notice['title'] ) ) : ?>
					<h3 class="notice-title"><?php echo esc_html( $notice['title'] ); ?></h3>
				<?php endif; ?>

				<?php if ( ! empty( $notice['content'] ) ) : ?>
					<div class="notice-content"><?php echo wp_kses_post( $notice['content'] ); ?></div>
				<?php endif; ?>

				<?php if ( ! empty( $notice['button_text'] ) && ! empty( $notice['button_url'] ) ) : ?>
					<a href="<?php echo esc_url( $notice['button_url'] ); ?>" class="notice-button">
						<?php echo esc_html( $notice['button_text'] ); ?>
					</a>
				<?php endif; ?>
			</div>
			<button class="notice-close" aria-label="<?php esc_attr_e( 'Close', 'restaurant-manager' ); ?>" onclick="this.closest('.notice-box').remove();">&times;</button>
		</div>
	<?php endforeach; ?>
</div>
