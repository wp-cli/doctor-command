<?php

namespace WP_CLI\Doctor\Check;

/**
 * Warns when there are plugin updates available.
 */
class Plugin_Update extends Plugin {

	/**
	 * @return void
	 */
	public function run() {
		$plugins            = self::get_plugins();
		$update_count       = 0;
		$has_blocked_update = false;
		foreach ( $plugins as $plugin ) {
			if ( ! isset( $plugin['update'] ) ) {
				continue;
			}
			if ( 'available' === $plugin['update'] ) {
				++$update_count;
			} elseif ( 'unavailable' === $plugin['update'] ) {
				$has_blocked_update = true;
			}
		}

		if ( 1 === $update_count ) {
			$this->set_status( 'warning' );
			$message = '1 plugin has an update available.';
		} elseif ( $update_count ) {
			$this->set_status( 'warning' );
			$message = "{$update_count} plugins have updates available.";
		} else {
			$this->set_status( 'success' );
			$message = 'Plugins are up to date.';
		}

		if ( $has_blocked_update ) {
			$this->set_status( 'warning' );
			$message = ( $update_count ? $message . ' ' : '' ) . 'Some plugin updates cannot be installed. Run `wp plugin list` to check their requirements.';
		}
		$this->set_message( $message );
	}
}
