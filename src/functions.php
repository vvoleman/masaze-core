<?php
/**
 * Tenké veřejné API pro šablony a jiné pluginy.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core;

use Vvoleman\Core\Contracts\ServicePricesProvider;
use Vvoleman\Core\Domain\Faq\FaqList;
use Vvoleman\Core\Domain\SiteInfo;

/**
 * Aktuální údaje salonu. Mimo tento plugin volej přes function_exists( 'Vvoleman\Core\site_info' ).
 */
function site_info(): SiteInfo {
	return Plugin::instance()->site_info->current();
}

/**
 * Ceny masáží (z produktů WooCommerce).
 */
function service_prices(): ServicePricesProvider {
	return Plugin::instance()->prices;
}

/**
 * Časté dotazy k produktu: vlastní a z jeho kategorií, se zástupnými značkami nahrazenými.
 *
 * @param int $product_id ID produktu.
 */
function product_faq( int $product_id ): FaqList {
	return Plugin::instance()->faq->for_product( $product_id );
}
