<?php
/**
 * Zástupné symboly v patičce e-mailů WooCommerce.
 *
 * @package AnnaLou\Core
 */

declare(strict_types=1);

namespace AnnaLou\Core\Integrations;

use AnnaLou\Core\Contracts\Hookable;
use AnnaLou\Core\Contracts\SiteInfoProvider;

/**
 * {annalou_phone}, {annalou_email}, {annalou_address}, {annalou_hours}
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
				'{annalou_phone}'   => $info->raw( 'phone' ),
				'{annalou_email}'   => $info->raw( 'email' ),
				'{annalou_address}' => $info->address(),
				'{annalou_hours}'   => $info->hours->summary( ', ' ),
			)
		);
	}
}
