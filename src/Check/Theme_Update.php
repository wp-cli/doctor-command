<?php

namespace WP_CLI\Doctor\Check;

use WP_CLI;
use WP_CLI\Doctor\Check;

/**
 * Warns when there are theme updates available.
 */
class Theme_Update extends Check {

	/**
	 * @return void
	 */
	public function run() {
		ob_start();
		WP_CLI::run_command( array( 'theme', 'list' ), array( 'format' => 'json' ) );
		$ret    = ob_get_clean();
		$themes = ! empty( $ret ) ? json_decode( $ret, true ) : array();
		if ( ! is_array( $themes ) ) {
			$themes = array();
		}
		$update_count       = 0;
		$has_blocked_update = false;
		foreach ( $themes as $theme ) {
			if ( ! is_array( $theme ) || ! isset( $theme['update'] ) ) {
				continue;
			}
			if ( 'available' === $theme['update'] ) {
				++$update_count;
			} elseif ( 'unavailable' === $theme['update'] ) {
				$has_blocked_update = true;
			}
		}

		if ( 1 === $update_count ) {
			$this->set_status( 'warning' );
			$message = '1 theme has an update available.';
		} elseif ( $update_count ) {
			$this->set_status( 'warning' );
			$message = "{$update_count} themes have updates available.";
		} else {
			$this->set_status( 'success' );
			$message = 'Themes are up to date.';
		}

		if ( $has_blocked_update ) {
			$this->set_status( 'warning' );
			$message = ( $update_count ? $message . ' ' : '' ) . 'Some theme updates cannot be installed. Run `wp theme list` to check their requirements.';
		}
		$this->set_message( $message );
	}
}
