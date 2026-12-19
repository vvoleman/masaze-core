<?php
/**
 * Zdroj aktuálních údajů salonu.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Contracts;

use Vvoleman\Core\Domain\SiteInfo;

interface SiteInfoProvider {

	public function current(): SiteInfo;
}
