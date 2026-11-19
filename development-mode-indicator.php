<?php
/**
 * Plugin Name: Development Mode Indicator - A Developer Tool
 * Description: Visually identify WordPress sites that are in development, staging, testing, QA, maintenance, or another custom mode.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: Roshan Nagaju
 * Author URI: https://github.com/rosannagaju/development-mode-indicator
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: development-mode-indicator
 */

namespace DevelopmentModeIndicatorDeveloperTool;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DMIDT_VERSION', '1.0.0' );
define( 'DMIDT_FILE', __FILE__ );
define( 'DMIDT_DIR', plugin_dir_path( __FILE__ ) );
define( 'DMIDT_URL', plugin_dir_url( __FILE__ ) );

require_once DMIDT_DIR . 'includes/class-dmidt-settings.php';
require_once DMIDT_DIR . 'includes/class-dmidt-display-manager.php';
require_once DMIDT_DIR . 'includes/class-dmidt-admin.php';
require_once DMIDT_DIR . 'includes/class-dmidt-plugin.php';

register_activation_hook( __FILE__, array( DMIDT_Settings::class, 'activate' ) );
register_deactivation_hook( __FILE__, array( DMIDT_Settings::class, 'deactivate' ) );

function dmidt_run() {
	$plugin = new DMIDT_Plugin();
	$plugin->run();
}

dmidt_run();
