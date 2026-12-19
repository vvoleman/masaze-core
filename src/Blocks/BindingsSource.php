<?php
/**
 * Block Bindings zdroj annalou/site-info (PHP část) a data pro jeho JS část v editoru.
 *
 * @package AnnaLou\Core
 */

declare(strict_types=1);

namespace AnnaLou\Core\Blocks;

use AnnaLou\Core\Admin\SettingsPage;
use AnnaLou\Core\Contracts\Hookable;
use AnnaLou\Core\Contracts\SiteInfoProvider;
use AnnaLou\Core\Domain\Schema;

/**
 * V bloku: metadata.bindings.<atribut> = { source: "annalou/site-info", args: { key: "phone" } }.
 */
final readonly class BindingsSource implements Hookable {

	public const NAME = 'annalou/site-info';

	public function __construct(
		private Schema $schema,
		private SiteInfoProvider $provider,
		private string $version,
	) {}

	public function register(): void {
		add_action( 'init', $this->register_source( ... ) );
		add_action( 'enqueue_block_editor_assets', $this->enqueue_editor_data( ... ) );
	}

	/**
	 * Hodnota pro blok, escapovaná podle typu (null = neznámý klíč, blok si nechá svůj obsah).
	 *
	 * @param array<string, mixed> $source_args Argumenty vazby.
	 */
	public function value( array $source_args ): ?string {
		$key = $source_args['key'] ?? null;
		if ( ! is_string( $key ) || ! array_key_exists( $key, $this->schema->bindable() ) ) {
			return null;
		}
		$value = $this->provider->current()->get( $key );
		return $this->schema->is_url( $key ) ? esc_url( $value ) : esc_html( $value );
	}

	private function register_source(): void {
		register_block_bindings_source(
			self::NAME,
			array(
				'label'              => __( 'Údaje salonu', 'annalou-core' ),
				'get_value_callback' => $this->value( ... ),
			)
		);
	}

	/**
	 * Hodnoty a popisky pro náhled v editoru a výběr pole (window.annalouSiteInfo).
	 */
	private function enqueue_editor_data(): void {
		$labels = $this->schema->bindable();
		$data   = array(
			'labels'   => $labels,
			'values'   => $this->provider->current()->only( array_keys( $labels ) ),
			'settings' => SettingsPage::url(),
		);

		wp_register_script( 'annalou-site-info-data', false, array(), $this->version, false );
		wp_enqueue_script( 'annalou-site-info-data' );
		wp_add_inline_script(
			'annalou-site-info-data',
			'window.annalouSiteInfo = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ) . ';'
		);
	}
}
