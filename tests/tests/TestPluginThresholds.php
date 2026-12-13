<?php

use WP_CLI\Doctor\Check\Plugin_Active_Count;
use WP_CLI\Doctor\Check\Plugin_Deactivated;

class TestPluginThresholds extends PHPUnit\Framework\TestCase {

	public function test_exact_thresholds_are_successful_and_reported_as_equal(): void {
		$cache = new class() extends Plugin_Active_Count {
			public function swap_plugins( $plugins ) {
				$previous      = self::$plugins;
				self::$plugins = $plugins;
				return $previous;
			}
		};

		$previous = $cache->swap_plugins(
			[
				[ 'status' => 'active-network' ],
				[ 'status' => 'inactive' ],
				[ 'status' => 'must-use' ],
			]
		);
		try {
			$count = new Plugin_Active_Count( [ 'threshold_count' => 1 ] );
			$count->run();
			$this->assertSame( 'success', $count->get_results()['status'] );
			$this->assertSame( 'Number of active plugins (1) equals threshold (1).', $count->get_results()['message'] );

			$ratio = new Plugin_Deactivated( [ 'threshold_percentage' => 50 ] );
			$ratio->run();
			$this->assertSame( 'success', $ratio->get_results()['status'] );
			$this->assertSame( 'Exactly 50 percent of plugins are deactivated.', $ratio->get_results()['message'] );
		} finally {
			$cache->swap_plugins( $previous );
		}
	}
}
