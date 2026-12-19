<?php
/**
 * Zástupné symboly v patičce e-mailů WooCommerce.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Integrations;

use Vvoleman\Core\Contracts\Hookable;
use Vvoleman\Core\Contracts\SiteInfoProvider;

/**
 * {vvoleman_core_phone}, {vvoleman_core_email}, {vvoleman_core_address}, {vvoleman_core_hours}
 * (WooCommerce → Nastavení → E-maily → Text v patičce).
 */
final readonly class EmailPlaceholders implements Hookable {

	public function __construct( private SiteInfoProvider $provider ) {}

	public function register(): void {
		add_filter( 'woocommerce_email_footer_text', $this->replace( ... ), 20 );
	}

	/**
	 * @param mixed $text Text patičky.
	 */
	public function replace( mixed $text ): string {
		$info = $this->provider->current();
		return strtr(
			is_string( $text ) ? $text : '',
			array(
				'{vvoleman_core_phone}'   => $info->raw( 'phone' ),
				'{vvoleman_core_email}'   => $info->raw( 'email' ),
				'{vvoleman_core_address}' => $info->address(),
				'{vvoleman_core_hours}'   => $info->hours->summary( ', ' ),
			)
		);
	}
}
