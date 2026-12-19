<?php
/**
 * Ceny služeb z produktů WooCommerce: variabilní produkt = masáž, varianta = délka.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Integrations;

use Vvoleman\Core\Contracts\ServicePricesProvider;
use Vvoleman\Core\Domain\Pricing\Price;
use Vvoleman\Core\Domain\Pricing\ServicePrices;
use WC_Product;
use WC_Product_Variable;
use WC_Product_Variation;

/**
 * Bez WooCommerce vrací prázdné výsledky, takže bloky se cen se jen nevykreslí.
 */
final class WooServicePrices implements ServicePricesProvider {

	public function for_product( int $product_id ): ?ServicePrices {
		if ( ! function_exists( 'wc_get_product' ) ) {
			return null;
		}
		$product = wc_get_product( $product_id );
		return $product instanceof WC_Product ? $this->map( $product ) : null;
	}

	public function in_category( string $category_slug ): array {
		if ( ! function_exists( 'wc_get_products' ) || '' === $category_slug ) {
			return array();
		}

		/** @var list<WC_Product> $products */
		$products = wc_get_products(
			array(
				'category'   => array( $category_slug ),
				'status'     => 'publish',
				'visibility' => 'catalog',
				'orderby'    => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
				'limit'      => -1,
			)
		);

		return array_map( $this->map( ... ), $products );
	}

	private function map( WC_Product $product ): ServicePrices {
		$prices = array();
		if ( $product instanceof WC_Product_Variable ) {
			foreach ( $product->get_visible_children() as $variation_id ) {
				$variation = wc_get_product( $variation_id );
				if ( $variation instanceof WC_Product_Variation && '' !== $variation->get_price() ) {
					$prices[] = new Price( wc_get_formatted_variation( $variation, true, false ), (float) $variation->get_price() );
				}
			}
		} elseif ( '' !== $product->get_price() ) {
			$prices[] = new Price( '', (float) $product->get_price() );
		}

		return new ServicePrices( $product->get_name(), (string) get_permalink( $product->get_id() ), $prices );
	}
}
