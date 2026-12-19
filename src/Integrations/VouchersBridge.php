<?php
/**
 * Údaje salonu pro plugin poukazů (PDF, e-maily) přes jeho filtr.
 *
 * @package AnnaLou\Core
 */

declare(strict_types=1);

namespace AnnaLou\Core\Integrations;

use AnnaLou\Core\Contracts\Hookable;
use AnnaLou\Core\Contracts\SiteInfoProvider;
use AnnaLou\Core\Domain\Schema;

/**
 * Poukazy na tomto pluginu nezávisí: když chybí, filtr vrátí jejich vlastní výchozí údaje.
 */
final readonly class VouchersBridge implements Hookable {

	public function __construct(
		private Schema $schema,
		private SiteInfoProvider $provider,
	) {}

	public function register(): void {
		add_filter( 'vvoleman_vouchers/site_info', $this->provide( ... ) );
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
