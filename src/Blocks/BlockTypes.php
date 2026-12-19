<?php
/**
 * Registrace bloků pluginu z build/blocks (topbar, opening-hours, contact-card).
 *
 * @package AnnaLou\Core
 */

declare(strict_types=1);

namespace AnnaLou\Core\Blocks;

use AnnaLou\Core\Contracts\Hookable;

final readonly class BlockTypes implements Hookable {

	/**
	 * @param string $build_dir Složka se sestavenými bloky.
	 */
	public function __construct( private string $build_dir ) {}

	public function register(): void {
		add_action( 'init', $this->register_types( ... ) );
	}

	private function register_types(): void {
		$manifest = $this->build_dir . '/blocks-manifest.php';
		if ( is_readable( $manifest ) ) {
			wp_register_block_types_from_metadata_collection( $this->build_dir, $manifest );
		}
	}
}
