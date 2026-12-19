<?php
/**
 * Služba (masáž) a její ceny podle délky.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Domain\Pricing;

final readonly class ServicePrices {

	/** @var list<Price> */
	public array $prices;

	/**
	 * @param string      $name   Název služby.
	 * @param string      $url    Odkaz na detail (produkt).
	 * @param list<Price> $prices Ceny; seřadí se podle popisku (30 min < 60 min < 120 min).
	 */
	public function __construct(
		public string $name,
		public string $url,
		array $prices,
	) {
		usort( $prices, static fn ( Price $a, Price $b ): int => strnatcmp( $a->label, $b->label ) );
		$this->prices = $prices;
	}

	public function is_empty(): bool {
		return array() === $this->prices;
	}

	public function amount_for( string $label ): ?float {
		foreach ( $this->prices as $price ) {
			if ( $price->label === $label ) {
				return $price->amount;
			}
		}
		return null;
	}
}
