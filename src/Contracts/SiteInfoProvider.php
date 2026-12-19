<?php
/**
 * Zdroj aktuálních údajů salonu.
 *
 * @package AnnaLou\Core
 */

declare(strict_types=1);

namespace AnnaLou\Core\Contracts;

use AnnaLou\Core\Domain\SiteInfo;

interface SiteInfoProvider {

	public function current(): SiteInfo;
}
