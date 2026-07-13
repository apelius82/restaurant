<?php
/**
 * Opening hours public template.
 *
 * @package RestaurantManager
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hours   = \Restaurant_Manager\Data_Manager::get_opening_hours();
$is_open = \Restaurant_Manager\Data_Manager::is_open_now();

?>
<div class="restaurant-manager-opening-hours">
	<!-- Status Banner -->
	<div class="status-banner status-<?php echo esc_attr( $is_open['status'] ); ?>">
		<p class="status-message"><?php echo esc_html( $is_open['message'] ); ?></p>
	</div>

	<!-- Regular Hours -->
	<div class="hours-table-wrapper">
		<table class="hours-table">
			<tbody>
				<?php
				$day_names = array(
					'monday'    => esc_html__( 'Monday', 'restaurant-manager' ),
					'tuesday'   => esc_html__( 'Tuesday', 'restaurant-manager' ),
					'wednesday' => esc_html__( 'Wednesday', 'restaurant-manager' ),
					'thursday'  => esc_html__( 'Thursday', 'restaurant-manager' ),
					'friday'    => esc_html__( 'Friday', 'restaurant-manager' ),
					'saturday'  => esc_html__( 'Saturday', 'restaurant-manager' ),
					'sunday'    => esc_html__( 'Sunday', 'restaurant-manager' ),
				);

			foreach ( $day_names as $day_key => $day_name ) :
				$day_hours = $hours[ $day_key ] ?? array( 'open' => '', 'close' => '', 'closed' => false, 'note' => '' );
				?>
				<tr class="hours-row <?php echo $day_hours['closed'] ? 'closed' : ''; ?>">
					<td class="day-name"><?php echo esc_html( $day_name ); ?></td>
					<td class="day-hours">
						<?php
						if ( $day_hours['closed'] ) {
							echo '<span class="closed-text">' . esc_html__( 'Closed', 'restaurant-manager' ) . '</span>';
						} else {
							echo esc_html( $day_hours['open'] . ' - ' . $day_hours['close'] );
						}
						?>
						<?php if ( ! empty( $day_hours['note'] ) ) : ?>
							<span class="day-note"><?php echo esc_html( $day_hours['note'] ); ?></span>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
</div>
