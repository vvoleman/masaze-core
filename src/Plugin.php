<?php
/**
 * Composition root: sestaví služby a napojí je na WordPress.
 *
 * @package AnnaLou\Core
 */

declare(strict_types=1);

namespace AnnaLou\Core;

use AnnaLou\Core\Admin\FaqEditor;
use AnnaLou\Core\Admin\SettingsPage;
use AnnaLou\Core\Blocks\BindingsSource;
use AnnaLou\Core\Blocks\BlockTypes;
use AnnaLou\Core\Contracts\Hookable;
use AnnaLou\Core\Contracts\ServicePricesProvider;
use AnnaLou\Core\Contracts\SiteInfoProvider;
use AnnaLou\Core\Domain\Sanitizer;
use AnnaLou\Core\Domain\Schema;
use AnnaLou\Core\Faq\FaqRepository;
use AnnaLou\Core\Faq\ProductFaq;
use AnnaLou\Core\Integrations\EmailPlaceholders;
use AnnaLou\Core\Integrations\VouchersBridge;
use AnnaLou\Core\Integrations\WooServicePrices;
use AnnaLou\Core\Integrations\WooStoreAddress;
use LogicException;

final class Plugin {

	private static ?self $instance = null;

	/**
	 * @param SiteInfoProvider      $site_info Zdroj údajů salonu.
	 * @param ServicePricesProvider $prices    Ceny masáží (z produktů).
	 * @param ProductFaq            $faq       Časté dotazy k produktům.
	 * @param list<Hookable>        $services  Služby napojené na hooky.
	 */
	private function __construct(
		public readonly SiteInfoProvider $site_info,
		public readonly ServicePricesProvider $prices,
		public readonly ProductFaq $faq,
		private readonly array $services,
	) {}

	/**
	 * Sestaví a zaregistruje plugin (jednou).
	 *
	 * @param string $file    Hlavní soubor pluginu.
	 * @param string $version Verze (cache busting skriptů).
	 */
	public static function boot( string $file, string $version ): self {
		if ( null !== self::$instance ) {
			return self::$instance;
		}

		$schema    = new Schema();
		$site_info = new OptionSiteInfoRepository( $schema );
		$faq       = new FaqRepository();

		self::$instance = new self(
			$site_info,
			new WooServicePrices(),
			new ProductFaq( $faq, $site_info ),
			array(
				new SettingsPage( $schema, $site_info, new Sanitizer( $schema ), plugin_basename( $file ) ),
				new BindingsSource( $schema, $site_info, $version ),
				new BlockTypes( dirname( $file ) . '/build/blocks' ),
				new WooStoreAddress( $site_info ),
				new EmailPlaceholders( $site_info ),
				new VouchersBridge( $schema, $site_info ),
				new FaqEditor( $faq, dirname( $file ), plugin_dir_url( $file ), $version ),
			)
		);

		foreach ( self::$instance->services as $service ) {
			$service->register();
		}
		return self::$instance;
	}

	public static function instance(): self {
		return self::$instance ?? throw new LogicException( 'Plugin annalou-core ještě není spuštěný.' );
	}
}
