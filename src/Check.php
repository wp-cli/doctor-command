<?php

namespace WP_CLI\Doctor;

use WP_CLI;

abstract class Check {

	/**
	 * WP-CLI hook to perform the check on.
	 *
	 * @var string
	 */
	protected $_when = 'after_wp_load';

	/**
	 * Status of this check after being run.
	 *
	 * Can be one of 'success', 'warning', 'error', 'incomplete'.
	 *
	 * @var string
	 */
	protected $_status = 'incomplete';

	/**
	 * Message of this check after being run.
	 *
	 * @var string
	 */
	protected $_message = '';

	/**
	 * Initialize the check.
	 *
	 * @param array<string, mixed> $options
	 */
	public function __construct( $options = array() ) {

		foreach ( $options as $k => $v ) {
			// Don't permit direct access to private class vars
			if ( '_' === $k[0] ) {
				continue;
			}
			if ( ! property_exists( $this, $k ) ) {
				WP_CLI::error( "Cannot set invalid property '{$k}'." );
			}
			$this->$k = $v;
		}
	}

	/**
	 * Get when the check is expected to run.
	 *
	 * @return string
	 */
	public function get_when() {
		return $this->_when;
	}

	/**
	 * Set when the check is expected to run.
	 *
	 * @param string $when
	 * @return void
	 */
	public function set_when( $when ) {
		$this->_when = $when;
	}

	/**
	 * Set the status of the check.
	 *
	 * @param string $status
	 * @return void
	 */
	protected function set_status( $status ) {
		$this->_status = $status;
	}

	/**
	 * Set the message of the check.
	 *
	 * @param string $message
	 * @return void
	 */
	protected function set_message( $message ) {
		$this->_message = $message;
	}

	/**
	 * Format a byte count for check result messages.
	 *
	 * @param int|float $size Size in bytes.
	 * @param int       $precision Precision.
	 * @return string
	 */
	protected static function format_bytes( $size, $precision = 2 ) {
		if ( 0 >= $size ) {
			return '0';
		}

		$suffixes = array( '', 'kb', 'mb', 'gb', 'tb' );
		$base     = min( (int) floor( log( $size, 1024 ) ), count( $suffixes ) - 1 );

		return round( $size / pow( 1024, $base ), $precision ) . $suffixes[ $base ];
	}

	/**
	 * Run the check.
	 *
	 * Because each check checks for something different, this method must be
	 * subclassed. Method is expected to set $status_code and $status_message.
	 *
	 * @return void
	 */
	abstract public function run();

	/**
	 * Get results of the check.
	 *
	 * @return array{status: string, message: string}
	 */
	public function get_results() {
		return array(
			'status'  => $this->_status,
			'message' => $this->_message,
		);
	}
}
