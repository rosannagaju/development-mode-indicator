<?php

namespace DevelopmentModeIndicatorDeveloperTool;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DMIDT_Plugin {
	public function run() {
		$admin = new DMIDT_Admin();
		$admin->register();

		$display_manager = new DMIDT_Display_Manager();
		$display_manager->register();
	}
}
