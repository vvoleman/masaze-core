<?php
/**
 * Údaje salonu pro plugin poukazů (PDF, e-maily) přes jeho filtr.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Integrations;

use Vvoleman\Core\Contracts\Hookable;
use Vvoleman\Core\Contracts\SiteInfoProvider;
use Vvoleman\Core\Domain\Schema;

/**
 * Poukazy na tomto pluginu nezávisí: když chybí, filtr vrátí jejich vlastní výchozí údaje.
 * Naopak bez pluginu poukazů zůstane značka {validity} v častých dotazech nenahrazená.
 */
final readonly class VouchersBridge implements Hookable {

	public function __construct(
		private Schema $schema,
		private SiteInfoProvider $provider,
	) {}

	public function register(): void {
		add_filter( 'vvoleman_vouchers/site_info', $this->provide( ... ) );
		add_filter( 'vvoleman_core_faq_placeholders', $this->faq_placeholders( ... ) );
	}

	/**
	 * Značka {validity} v častých dotazech = platnost poukazu z nastavení pluginu poukazů.
	 *
	 * @param mixed $values Dosavadní značky.
	 * @return array<mixed>
	 */
	public function faq_placeholders( mixed $values ): array {
		$values = is_array( $values ) ? $values : array();
		/** @var string $function Plugin poukazů nemusí být aktivní, PHPStan jeho funkce nezná. */
		$function = 'Vvoleman\\Vouchers\\validity_label';
		$validity = is_callable( $function ) ? $function() : null;
		if ( is_string( $validity ) ) {
			$values['validity'] = $validity;
		}
		return $values;
	}

	/**
	 * @param mixed $info Údaje z pluginu poukazů.
	 * @return array<mixed>
	 */
	public function provide( mixed $info ): array {
		$ours = $this->provider->current()->only( array_keys( $this->schema->bindable() ) );
		return array_merge( is_array( $info ) ? $info : array(), $ours );
	}
}
