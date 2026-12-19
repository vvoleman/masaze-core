<?php
/**
 * Propsání adresy salonu do nastavení WooCommerce.
 *
 * @package AnnaLou\Core
 */

declare(strict_types=1);

namespace AnnaLou\Core\Integrations;

use AnnaLou\Core\Contracts\Hookable;
use AnnaLou\Core\Contracts\SiteInfoProvider;
use AnnaLou\Core\OptionSiteInfoRepository;

/**
 * Woo adresu obchodu používá v e-mailech, fakturách a v administraci.
 */
final readonly class WooStoreAddress implements Hookable {

	public function __construct( private SiteInfoProvider $provider ) {}

	public function register(): void {
		add_action( 'add_option_' . OptionSiteInfoRepository::OPTION, $this->sync( ... ) );
		add_action( 'update_option_' . OptionSiteInfoRepository::OPTION, $this->sync( ... ) );
	}

	private function sync(): void {
		if ( ! class_exists( \WooCommerce::class ) ) {
			return;
		}
		$info = $this->provider->current();
		update_option( 'woocommerce_store_address', $info->raw( 'street' ) );
		update_option( 'woocommerce_store_city', $info->raw( 'city' ) );
		update_option( 'woocommerce_store_postcode', $info->raw( 'postcode' ) );
		update_option( 'woocommerce_default_country', 'CZ' );
	}
}
