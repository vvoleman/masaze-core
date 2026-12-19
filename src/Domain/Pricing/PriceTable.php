<?php
/**
 * Ceník: služby v řádcích, délky ve sloupcích.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Domain\Pricing;

final readonly class PriceTable {

	/** @var list<ServicePrices> */
	public array $rows;

	/** @var list<string> */
	public array $columns;

	/**
	 * @param list<ServicePrices> $services Služby v pořadí, v jakém se mají vypsat; bez cen se vynechají.
	 */
	public function __construct( array $services ) {
		$this->rows = array_values( array_filter( $services, static fn ( ServicePrices $s ): bool => ! $s->is_empty() ) );

		$labels = array();
		foreach ( $this->rows as $row ) {
			foreach ( $row->prices as $price ) {
				$labels[ $price->label ] = true;
			}
		}
		$columns = array_map( 'strval', array_keys( $labels ) );
		usort( $columns, 'strnatcmp' );
		$this->columns = $columns;
	}

	public function is_empty(): bool {
		return array() === $this->rows;
	}
}
