<?php
/**
 * Zdroj cen služeb (v praxi produkty WooCommerce).
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Contracts;

use Vvoleman\Core\Domain\Pricing\ServicePrices;

interface ServicePricesProvider {

	public function for_product( int $product_id ): ?ServicePrices;

	/**
	 * Služby v kategorii, seřazené jako v obchodě (pořadí produktů).
	 *
	 * @param string $category_slug Slug kategorie produktů.
	 * @return list<ServicePrices>
	 */
	public function in_category( string $category_slug ): array;
}
