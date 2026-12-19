<?php
/**
 * Composition root: sestaví služby a napojí je na WordPress.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core;

use Vvoleman\Core\Admin\FaqEditor;
use Vvoleman\Core\Admin\SettingsPage;
use Vvoleman\Core\Blocks\BindingsSource;
use Vvoleman\Core\Blocks\BlockTypes;
use Vvoleman\Core\Contracts\Hookable;
use Vvoleman\Core\Contracts\ServicePricesProvider;
use Vvoleman\Core\Contracts\SiteInfoProvider;
use Vvoleman\Core\Domain\Sanitizer;
use Vvoleman\Core\Domain\Schema;
use Vvoleman\Core\Faq\FaqRepository;
use Vvoleman\Core\Faq\ProductFaq;
use Vvoleman\Core\I18n\Translations;
use Vvoleman\Core\Integrations\EmailPlaceholders;
use Vvoleman\Core\Integrations\VouchersBridge;
use Vvoleman\Core\Integrations\WooServicePrices;
use Vvoleman\Core\Integrations\WooStoreAddress;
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
				new Translations( dirname( $file ) . '/languages', dirname( plugin_basename( $file ) ) . '/languages' ),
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
		return self::$instance ?? throw new LogicException( 'Plugin vvoleman-core ještě není spuštěný.' );
	}
}
