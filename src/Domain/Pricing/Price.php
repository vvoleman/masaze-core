<?php
/**
 * Cena jedné varianty služby, např. „60 min“ za 1 000 Kč.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Domain\Pricing;

final readonly class Price {

	/**
	 * @param string $label  Popisek varianty (délka); prázdný u služby bez variant.
	 * @param float  $amount Cena v měně obchodu.
	 */
	public function __construct(
		public string $label,
		public float $amount,
	) {}
}
