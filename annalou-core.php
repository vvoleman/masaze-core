<?php
/**
 * Plugin Name:       Anna Lou – Údaje salonu
 * Plugin URI:        https://masazeusti.cz/
 * Description:       Kontakty, adresa a otevírací doba salonu na jednom místě (Nastavení → Údaje salonu). Bloky, Block Bindings a propojení s WooCommerce i s poukazy.
 * Version:           0.1.0
 * Requires at least: 6.8
 * Requires PHP:      8.2
 * Author:            Vojtěch Voleman
 * License:           GPL-2.0-or-later
 * Text Domain:       annalou-core
 * Domain Path:       /languages
 *
 * @package AnnaLou\Core
 */

declare(strict_types=1);

namespace AnnaLou\Core;

defined( 'ABSPATH' ) || exit;

const VERSION = '0.1.0';
const FILE    = __FILE__;

$annalou_core_autoload = __DIR__ . '/vendor/autoload.php';
if ( ! is_readable( $annalou_core_autoload ) ) {
	add_action(
		'admin_notices',
		static function (): void {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Anna Lou – údaje salonu: chybí vendor/. Spusť composer install, nebo nainstaluj release ZIP.', 'annalou-core' ) . '</p></div>';
		}
	);
	return;
}
require_once $annalou_core_autoload;

Plugin::boot( FILE, VERSION );
