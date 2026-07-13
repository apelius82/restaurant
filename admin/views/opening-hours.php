<?php
/**
 * Opening Hours admin view.
 *
 * @package RestaurantManager
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Check capability.
if ( ! current_user_can( 'manage_restaurant_hours' ) ) {
	wp_die( esc_html__( 'Unauthorized', 'restaurant-manager' ) );
}

$hours      = \Restaurant_Manager\Data_Manager::get_opening_hours();
$exceptions = \Restaurant_Manager\Database_Manager::get_opening_hours_exceptions();
$success    = false !== get_transient( 'restaurant_opening_hours_updated' );

?>
<div class="restaurant-manager-page restaurant-manager-opening-hours">
	<div class="restaurant-manager-header">
		<h1><?php esc_html_e( 'Opening Hours', 'restaurant-manager' ); ?></h1>
		<p class="description"><?php esc_html_e( 'Set regular opening hours and manage special dates', 'restaurant-manager' ); ?></p>
	</div>

	<?php if ( $success ) : ?>
		<div class="restaurant-manager-notice notice-success">
			<p><?php esc_html_e( 'Opening hours updated successfully!', 'restaurant-manager' ); ?></p>
		</div>
	<?php endif; ?>

	<div class="opening-hours-tabs">
		<button class="tab-button active" data-tab="regular-hours">
			<?php esc_html_e( 'Regular Hours', 'restaurant-manager' ); ?>
		</button>
		<button class="tab-button" data-tab="exceptions">
			<?php esc_html_e( 'Exceptions', 'restaurant-manager' ); ?>
		</button>
	</div>

	<!-- Regular Hours Tab -->
	<div id="regular-hours" class="tab-content active">
		<form method="post" action="" class="restaurant-manager-form">
			<?php wp_nonce_field( 'restaurant_opening_hours', 'restaurant_opening_hours_nonce' ); ?>

			<div class="hours-grid">
				<?php
				$days = array(
					'monday'    => esc_html__( 'Monday', 'restaurant-manager' ),
					'tuesday'   => esc_html__( 'Tuesday', 'restaurant-manager' ),
					'wednesday' => esc_html__( 'Wednesday', 'restaurant-manager' ),
					'thursday'  => esc_html__( 'Thursday', 'restaurant-manager' ),
					'friday'    => esc_html__( 'Friday', 'restaurant-manager' ),
					'saturday'  => esc_html__( 'Saturday', 'restaurant-manager' ),
					'sunday'    => esc_html__( 'Sunday', 'restaurant-manager' ),
				);

				foreach ( $days as $day_key => $day_name ) :
					$day_data = $hours[ $day_key ] ?? array( 'open' => '', 'close' => '', 'closed' => false, 'note' => '' );
					?>
					<div class="hours-day-card">
						<h3><?php echo esc_html( $day_name ); ?></h3>

						<div class="form-group checkbox">
							<input
								type="checkbox"
								id="hours_<?php echo esc_attr( $day_key ); ?>_closed"
								name="hours_<?php echo esc_attr( $day_key ); ?>_closed"
								value="1"
								<?php checked( $day_data['closed'], true ); ?>
								class="day-closed-checkbox"
								aria-label="<?php esc_attr_e( 'Closed', 'restaurant-manager' ); ?>"
							/>
							<label for="hours_<?php echo esc_attr( $day_key ); ?>_closed"><?php esc_html_e( 'Closed', 'restaurant-manager' ); ?></label>
						</div>

						<div class="day-times" style="<?php echo $day_data['closed'] ? 'display: none;' : ''; ?>">
							<div class="time-group">
								<label for="hours_<?php echo esc_attr( $day_key ); ?>_open"><?php esc_html_e( 'Opens', 'restaurant-manager' ); ?></label>
								<input
									type="time"
									id="hours_<?php echo esc_attr( $day_key ); ?>_open"
									name="hours_<?php echo esc_attr( $day_key ); ?>_open"
									value="<?php echo esc_attr( $day_data['open'] ); ?>"
									aria-label="<?php esc_attr_e( 'Opening time', 'restaurant-manager' ); ?>"
								/>
							</div>

							<div class="time-group">
								<label for="hours_<?php echo esc_attr( $day_key ); ?>_close"><?php esc_html_e( 'Closes', 'restaurant-manager' ); ?></label>
								<input
									type="time"
									id="hours_<?php echo esc_attr( $day_key ); ?>_close"
									name="hours_<?php echo esc_attr( $day_key ); ?>_close"
									value="<?php echo esc_attr( $day_data['close'] ); ?>"
									aria-label="<?php esc_attr_e( 'Closing time', 'restaurant-manager' ); ?>"
								/>
							</div>

							<div class="form-group">
								<label for="hours_<?php echo esc_attr( $day_key ); ?>_note"><?php esc_html_e( 'Note', 'restaurant-manager' ); ?></label>
								<input
									type="text"
									id="hours_<?php echo esc_attr( $day_key ); ?>_note"
									name="hours_<?php echo esc_attr( $day_key ); ?>_note"
									value="<?php echo esc_attr( $day_data['note'] ); ?>"
									placeholder="<?php esc_attr_e( 'e.g., Kitchen closes early', 'restaurant-manager' ); ?>"
									aria-label="<?php esc_attr_e( 'Note', 'restaurant-manager' ); ?>"
								/>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="form-actions">
				<button type="submit" class="button button-primary button-large">
					<?php esc_html_e( 'Save Hours', 'restaurant-manager' ); ?>
				</button>
			</div>
		</form>
	</div>

	<!-- Exceptions Tab -->
	<div id="exceptions" class="tab-content" style="display: none;">
		<div class="restaurant-manager-form exceptions-section">
			<h2><?php esc_html_e( 'Add Exception', 'restaurant-manager' ); ?></h2>

			<form id="exception-form" class="exception-form">
				<?php wp_nonce_field( 'restaurant_opening_hours', 'restaurant_opening_hours_nonce' ); ?>

				<div class="form-group">
					<label for="exception-date"><?php esc_html_e( 'Date', 'restaurant-manager' ); ?></label>
					<input
						type="date"
						id="exception-date"
						name="date"
						required
						aria-label="<?php esc_attr_e( 'Date', 'restaurant-manager' ); ?>"
					/>
				</div>

				<div class="form-group checkbox">
					<input
						type="checkbox"
						id="exception-closed"
						name="is_closed"
						value="1"
						aria-label="<?php esc_attr_e( 'Closed', 'restaurant-manager' ); ?>"
					/>
					<label for="exception-closed"><?php esc_html_e( 'Closed', 'restaurant-manager' ); ?></label>
				</div>

				<div class="exception-times" style="display: none;">
					<div class="time-group">
						<label for="exception-open"><?php esc_html_e( 'Opens', 'restaurant-manager' ); ?></label>
						<input type="time" id="exception-open" name="open_time" aria-label="<?php esc_attr_e( 'Opening time', 'restaurant-manager' ); ?>">
					</div>

					<div class="time-group">
						<label for="exception-close"><?php esc_html_e( 'Closes', 'restaurant-manager' ); ?></label>
						<input type="time" id="exception-close" name="close_time" aria-label="<?php esc_attr_e( 'Closing time', 'restaurant-manager' ); ?>">
					</div>
				</div>

				<div class="form-group">
					<label for="exception-message"><?php esc_html_e( 'Message', 'restaurant-manager' ); ?></label>
					<input
						type="text"
						id="exception-message"
						name="message"
						placeholder="<?php esc_attr_e( 'e.g., Closed for holiday', 'restaurant-manager' ); ?>"
						aria-label="<?php esc_attr_e( 'Message', 'restaurant-manager' ); ?>"
					/>
				</div>

				<div class="form-actions">
					<button type="submit" class="button button-primary">
						<?php esc_html_e( 'Add Exception', 'restaurant-manager' ); ?>
					</button>
				</div>
			</form>

			<?php if ( ! empty( $exceptions ) ) : ?>
				<h2 style="margin-top: 40px;"><?php esc_html_e( 'Exceptions', 'restaurant-manager' ); ?></h2>

				<table class="exceptions-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Date', 'restaurant-manager' ); ?></th>
							<th><?php esc_html_e( 'Status', 'restaurant-manager' ); ?></th>
							<th><?php esc_html_e( 'Hours', 'restaurant-manager' ); ?></th>
							<th><?php esc_html_e( 'Message', 'restaurant-manager' ); ?></th>
							<th><?php esc_html_e( 'Action', 'restaurant-manager' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $exceptions as $exception ) : ?>
							<tr data-exception-date="<?php echo esc_attr( $exception['date'] ); ?>">
								<td><?php echo esc_html( wp_date( 'j.n.Y', strtotime( $exception['date'] ) ) ); ?></td>
								<td>
									<?php
									if ( $exception['is_closed'] ) {
										echo '<span class="status-closed">' . esc_html__( 'Closed', 'restaurant-manager' ) . '</span>';
									} else {
										echo '<span class="status-open">' . esc_html__( 'Open', 'restaurant-manager' ) . '</span>';
									}
									?>
								</td>
								<td>
									<?php
									if ( $exception['open_time'] && $exception['close_time'] ) {
										echo esc_html( $exception['open_time'] . ' - ' . $exception['close_time'] );
									} else {
										echo '—';
									}
									?>
								</td>
								<td><?php echo esc_html( $exception['message'] ); ?></td>
								<td>
									<button class="button button-small btn-delete-exception" data-date="<?php echo esc_attr( $exception['date'] ); ?>">
										<?php esc_html_e( 'Delete', 'restaurant-manager' ); ?>
									</button>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
	</div>
</div>
