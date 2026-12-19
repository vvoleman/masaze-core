<?php
/**
 * Plugin Name:       Vvoleman Core
 * Plugin URI:        https://github.com/vvoleman/masaze-core
 * Description:       Business contacts, address and opening hours in one place (Settings → Site info), with blocks, Block Bindings, WooCommerce integration and product FAQ.
 * Version:           0.1.0
 * Requires at least: 6.8
 * Requires PHP:      8.2
 * Author:            Vojtěch Voleman
 * License:           GPL-2.0-or-later
 * Text Domain:       vvoleman-core
 * Domain Path:       /languages
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core;

defined( 'ABSPATH' ) || exit;

const VERSION = '0.1.0';
const FILE    = __FILE__;

$vvoleman_core_autoload = __DIR__ . '/vendor/autoload.php';
if ( ! is_readable( $vvoleman_core_autoload ) ) {
	add_action(
		'admin_notices',
		static function (): void {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Vvoleman Core: vendor/ is missing. Run composer install or install the release ZIP.', 'vvoleman-core' ) . '</p></div>';
		}
	);
	return;
}
require_once $vvoleman_core_autoload;

Plugin::boot( FILE, VERSION );
