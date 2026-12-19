<?php
/**
 * Tenké veřejné API pro šablony a jiné pluginy.
 *
 * @package AnnaLou\Core
 */

declare(strict_types=1);

namespace AnnaLou\Core;

use AnnaLou\Core\Domain\SiteInfo;

/**
 * Aktuální údaje salonu. Mimo tento plugin volej přes function_exists( 'AnnaLou\Core\site_info' ).
 */
function site_info(): SiteInfo {
	return Plugin::instance()->site_info->current();
}
