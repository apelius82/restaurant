<?php
/**
 * Security utilities and helper functions.
 *
 * @package RestaurantManager
 */

namespace Restaurant_Manager;

/**
 * Security class.
 *
 * Provides nonce verification, escaping, sanitization, and security utilities.
 *
 * @class Security
 */
class Security {

	/**
	 * Verify a nonce from a request.
	 *
	 * @param string $nonce_value The nonce value to verify.
	 * @param string $action The nonce action.
	 * @return bool True if valid, false otherwise.
	 */
	public static function verify_nonce( $nonce_value, $action = 'restaurant_manager' ) {
		return wp_verify_nonce( $nonce_value, $action ) !== false;
	}

	/**
	 * Create a nonce for use in forms and AJAX.
	 *
	 * @param string $action The nonce action.
	 * @return string The nonce.
	 */
	public static function create_nonce( $action = 'restaurant_manager' ) {
		return wp_create_nonce( $action );
	}

	/**
	 * Escape HTML output.
	 *
	 * @param string $text The text to escape.
	 * @return string The escaped text.
	 */
	public static function escape_html( $text ) {
		return esc_html( $text );
	}

	/**
	 * Escape HTML attribute output.
	 *
	 * @param string $text The text to escape.
	 * @return string The escaped text.
	 */
	public static function escape_attr( $text ) {
		return esc_attr( $text );
	}

	/**
	 * Escape URL output.
	 *
	 * @param string $url The URL to escape.
	 * @return string The escaped URL.
	 */
	public static function escape_url( $url ) {
		return esc_url( $url );
	}

	/**
	 * Escape JavaScript output.
	 *
	 * @param string $text The text to escape.
	 * @return string The escaped text.
	 */
	public static function escape_js( $text ) {
		return wp_json_encode( $text );
	}

	/**
	 * Allow safe HTML in post content.
	 *
	 * @param string $html The HTML to allow.
	 * @return string The filtered HTML.
	 */
	public static function sanitize_post_content( $html ) {
		return wp_kses_post( $html );
	}

	/**
	 * Sanitize text input.
	 *
	 * @param mixed $value The value to sanitize.
	 * @return string The sanitized value.
	 */
	public static function sanitize_text( $value ) {
		if ( is_array( $value ) ) {
			return array_map( array( __CLASS__, 'sanitize_text' ), $value );
		}
		return sanitize_text_field( (string) $value );
	}

	/**
	 * Sanitize email input.
	 *
	 * @param string $value The value to sanitize.
	 * @return string The sanitized value.
	 */
	public static function sanitize_email( $value ) {
		return sanitize_email( (string) $value );
	}

	/**
	 * Sanitize URL input.
	 *
	 * @param string $value The value to sanitize.
	 * @return string The sanitized value.
	 */
	public static function sanitize_url( $value ) {
		return esc_url_raw( (string) $value );
	}

	/**
	 * Sanitize integer input.
	 *
	 * @param mixed $value The value to sanitize.
	 * @return int The sanitized value.
	 */
	public static function sanitize_int( $value ) {
		return absint( $value );
	}

	/**
	 * Sanitize float input.
	 *
	 * @param mixed $value The value to sanitize.
	 * @return float The sanitized value.
	 */
	public static function sanitize_float( $value ) {
		return (float) $value;
	}

	/**
	 * Sanitize JSON input.
	 *
	 * @param mixed $value The value to sanitize.
	 * @return string The JSON encoded value.
	 */
	public static function sanitize_json( $value ) {
		if ( is_string( $value ) ) {
			$value = json_decode( $value, true );
		}
		return wp_json_encode( $value );
	}

	/**
	 * Check if user has required capability.
	 *
	 * @param string $capability The capability to check.
	 * @param int    $user_id Optional user ID. Defaults to current user.
	 * @return bool True if user has capability, false otherwise.
	 */
	public static function user_can( $capability, $user_id = 0 ) {
		if ( 0 === $user_id ) {
			return current_user_can( $capability );
		}
		if ( ! is_user_logged_in() ) {
			return false;
		}
		$user = get_user_by( 'id', $user_id );
		return $user && user_can( $user, $capability );
	}

	/**
	 * Die with a secure error message.
	 *
	 * @param string $message The error message.
	 * @param int    $status_code The HTTP status code.
	 * @return void
	 */
	public static function die_error( $message = '', $status_code = 403 ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			wp_die( esc_html( $message ), '', array( 'response' => $status_code ) );
		} else {
			wp_die( esc_html__( 'Unauthorized', 'restaurant-manager' ), '', array( 'response' => $status_code ) );
		}
	}

	/**
	 * Log an action for security audit.
	 *
	 * @param string $action The action performed.
	 * @param array  $data Additional data to log.
	 * @return void
	 */
	public static function audit_log( $action, $data = array() ) {
		if ( ! defined( 'WP_DEBUG_LOG' ) || ! WP_DEBUG_LOG ) {
			return;
		}

		error_log(
			sprintf(
				'[RestaurantManager] %s | User: %d | IP: %s | Data: %s',
				$action,
				get_current_user_id(),
				self::get_client_ip(),
				wp_json_encode( $data )
			)
		);
	}

	/**
	 * Get client IP address.
	 *
	 * @return string The client IP address.
	 */
	public static function get_client_ip() {
		$ip = '';

		if ( ! empty( $_SERVER['HTTP_CLIENT_IP'] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CLIENT_IP'] ) );
		} elseif ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) );
		} elseif ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
		}

		return $ip;
	}

	/**
	 * Hash IP address for logging.
	 *
	 * @param string $ip The IP address.
	 * @return string The hashed IP.
	 */
	public static function hash_ip( $ip ) {
		return hash( 'sha256', $ip . defined( 'AUTH_SALT' ) ? AUTH_SALT : 'default' );
	}
}
