<?php
/**
 * Notices admin view.
 *
 * @package RestaurantManager
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Check capability.
if ( ! current_user_can( 'manage_restaurant_notices' ) ) {
	wp_die( esc_html__( 'Unauthorized', 'restaurant-manager' ) );
}

$notices = get_posts( array(
	'post_type'      => 'restaurant_notice',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
) );

?>
<div class="restaurant-manager-page restaurant-manager-notices">
	<div class="restaurant-manager-header">
		<h1><?php esc_html_e( 'Notices', 'restaurant-manager' ); ?></h1>
		<p class="description"><?php esc_html_e( 'Create and manage restaurant notices with time-based visibility', 'restaurant-manager' ); ?></p>
	</div>

	<div class="notices-actions">
		<button class="button button-primary button-large" id="btn-add-notice">
			<?php esc_html_e( '+ Add Notice', 'restaurant-manager' ); ?>
		</button>
	</div>

	<div class="notices-container">
		<?php if ( empty( $notices ) ) : ?>
			<div class="restaurant-manager-notice notice-info">
				<p><?php esc_html_e( 'No notices yet. Click "Add Notice" to create one.', 'restaurant-manager' ); ?></p>
			</div>
		<?php else : ?>
			<div class="notices-list" id="notices-list">
				<?php foreach ( $notices as $notice ) : ?>
					<?php
					$start_date = get_post_meta( $notice->ID, '_notice_start_date', true );
					$end_date   = get_post_meta( $notice->ID, '_notice_end_date', true );
					$type       = get_post_meta( $notice->ID, '_notice_type', true );
					$button_text = get_post_meta( $notice->ID, '_button_text', true );
					?>
					<div class="notice-card notice-type-<?php echo esc_attr( $type ); ?>" data-notice-id="<?php echo absint( $notice->ID ); ?>">
						<div class="notice-header">
							<h3><?php echo esc_html( $notice->post_title ); ?></h3>
							<span class="notice-badge badge-<?php echo esc_attr( $type ); ?>"><?php echo esc_html( ucfirst( $type ) ); ?></span>
						</div>

						<?php if ( ! empty( $notice->post_content ) ) : ?>
							<p class="notice-content"><?php echo wp_kses_post( substr( $notice->post_content, 0, 200 ) ); ?></p>
						<?php endif; ?>

						<div class="notice-meta">
							<div class="meta-item">
								<span class="meta-label"><?php esc_html_e( 'Active from:', 'restaurant-manager' ); ?></span>
								<span class="meta-value"><?php echo esc_html( wp_date( 'j.n.Y H:i', strtotime( $start_date ) ) ); ?></span>
							</div>
							<div class="meta-item">
								<span class="meta-label"><?php esc_html_e( 'Active until:', 'restaurant-manager' ); ?></span>
								<span class="meta-value"><?php echo esc_html( wp_date( 'j.n.Y H:i', strtotime( $end_date ) ) ); ?></span>
							</div>
						</div>

						<div class="notice-actions">
							<button class="button button-small btn-edit-notice" data-notice-id="<?php echo absint( $notice->ID ); ?>">
								<?php esc_html_e( 'Edit', 'restaurant-manager' ); ?>
							</button>
							<button class="button button-small button-danger btn-delete-notice" data-notice-id="<?php echo absint( $notice->ID ); ?>">
								<?php esc_html_e( 'Delete', 'restaurant-manager' ); ?>
							</button>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>

<!-- Modal for adding/editing notices -->
<div id="notice-modal" class="restaurant-manager-modal" style="display: none;">
	<div class="modal-overlay"></div>
	<div class="modal-content">
		<div class="modal-header">
			<h2 id="modal-title"><?php esc_html_e( 'Add Notice', 'restaurant-manager' ); ?></h2>
			<button class="modal-close" aria-label="<?php esc_attr_e( 'Close', 'restaurant-manager' ); ?>">&times;</button>
		</div>
		<form id="notice-form" class="restaurant-manager-form">
			<?php wp_nonce_field( 'restaurant_notices', 'restaurant_notices_nonce' ); ?>
			<input type="hidden" id="notice-id" name="notice_id" value="">

			<div class="form-group">
				<label for="notice-title"><?php esc_html_e( 'Title', 'restaurant-manager' ); ?></label>
				<input type="text" id="notice-title" name="title" required aria-label="<?php esc_attr_e( 'Notice Title', 'restaurant-manager' ); ?>">
			</div>

			<div class="form-group">
				<label for="notice-content"><?php esc_html_e( 'Content', 'restaurant-manager' ); ?></label>
				<textarea id="notice-content" name="content" rows="4" aria-label="<?php esc_attr_e( 'Notice Content', 'restaurant-manager' ); ?>"></textarea>
			</div>

			<div class="form-group">
				<label for="notice-type"><?php esc_html_e( 'Type', 'restaurant-manager' ); ?></label>
				<select id="notice-type" name="type" aria-label="<?php esc_attr_e( 'Notice Type', 'restaurant-manager' ); ?>">
					<option value="info"><?php esc_html_e( 'Info', 'restaurant-manager' ); ?></option>
					<option value="warning"><?php esc_html_e( 'Warning', 'restaurant-manager' ); ?></option>
					<option value="success"><?php esc_html_e( 'Success', 'restaurant-manager' ); ?></option>
					<option value="error"><?php esc_html_e( 'Error', 'restaurant-manager' ); ?></option>
				</select>
			</div>

			<div class="form-row">
				<div class="form-group">
					<label for="notice-start-date"><?php esc_html_e( 'Start Date', 'restaurant-manager' ); ?></label>
					<input type="date" id="notice-start-date" name="start_date" required aria-label="<?php esc_attr_e( 'Start Date', 'restaurant-manager' ); ?>">
				</div>
				<div class="form-group">
					<label for="notice-start-time"><?php esc_html_e( 'Start Time', 'restaurant-manager' ); ?></label>
					<input type="time" id="notice-start-time" name="start_time" value="00:00" aria-label="<?php esc_attr_e( 'Start Time', 'restaurant-manager' ); ?>">
				</div>
			</div>

			<div class="form-row">
				<div class="form-group">
					<label for="notice-end-date"><?php esc_html_e( 'End Date', 'restaurant-manager' ); ?></label>
					<input type="date" id="notice-end-date" name="end_date" required aria-label="<?php esc_attr_e( 'End Date', 'restaurant-manager' ); ?>">
				</div>
				<div class="form-group">
					<label for="notice-end-time"><?php esc_html_e( 'End Time', 'restaurant-manager' ); ?></label>
					<input type="time" id="notice-end-time" name="end_time" value="23:59" aria-label="<?php esc_attr_e( 'End Time', 'restaurant-manager' ); ?>">
				</div>
			</div>

			<div class="form-group">
				<label for="notice-button-text"><?php esc_html_e( 'Button Text (optional)', 'restaurant-manager' ); ?></label>
				<input type="text" id="notice-button-text" name="button_text" placeholder="<?php esc_attr_e( 'e.g., Learn more', 'restaurant-manager' ); ?>" aria-label="<?php esc_attr_e( 'Button Text', 'restaurant-manager' ); ?>">
			</div>

			<div class="form-group">
				<label for="notice-button-url"><?php esc_html_e( 'Button URL (optional)', 'restaurant-manager' ); ?></label>
				<input type="url" id="notice-button-url" name="button_url" placeholder="<?php esc_attr_e( 'https://example.com', 'restaurant-manager' ); ?>" aria-label="<?php esc_attr_e( 'Button URL', 'restaurant-manager' ); ?>">
			</div>

			<div class="form-actions">
				<button type="submit" class="button button-primary">
					<?php esc_html_e( 'Save Notice', 'restaurant-manager' ); ?>
				</button>
				<button type="button" class="button" id="btn-modal-close">
					<?php esc_html_e( 'Cancel', 'restaurant-manager' ); ?>
				</button>
			</div>
		</form>
	</div>
</div>
