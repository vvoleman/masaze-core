<?php
/**
 * Časté dotazy v metadatech: u kategorie produktů (term meta) a u produktu (post meta).
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Faq;

use Vvoleman\Core\Domain\Faq\FaqList;

/**
 * Ukládá se JSON (žádná PHP serializace), při čtení i zápisu prochází sanitizací.
 */
final readonly class FaqRepository {

	public const TERM_META          = 'vvoleman_core_faq';
	public const PRODUCT_META       = '_vvoleman_core_faq';
	public const HIDE_CATEGORY_META = '_vvoleman_core_faq_hide_category';

	/** Povolené HTML v odpovědi. */
	public const ANSWER_HTML = array(
		'a'      => array(
			'href'   => true,
			'target' => true,
			'rel'    => true,
		),
		'strong' => array(),
		'em'     => array(),
		'br'     => array(),
	);

	public function for_term( int $term_id ): FaqList {
		return $this->decode( get_term_meta( $term_id, self::TERM_META, true ) );
	}

	public function save_term( int $term_id, FaqList $faq ): void {
		if ( $term_id < 1 ) {
			return;
		}
		$faq->is_empty()
			? delete_term_meta( $term_id, self::TERM_META )
			: update_term_meta( $term_id, self::TERM_META, $this->encode( $faq ) );
	}

	public function for_product( int $product_id ): FaqList {
		return $this->decode( get_post_meta( $product_id, self::PRODUCT_META, true ) );
	}

	public function save_product( int $product_id, FaqList $faq, bool $hide_category ): void {
		if ( $product_id < 1 ) {
			return;
		}
		$faq->is_empty()
			? delete_post_meta( $product_id, self::PRODUCT_META )
			: update_post_meta( $product_id, self::PRODUCT_META, $this->encode( $faq ) );
		$hide_category
			? update_post_meta( $product_id, self::HIDE_CATEGORY_META, 'yes' )
			: delete_post_meta( $product_id, self::HIDE_CATEGORY_META );
	}

	public function hides_category( int $product_id ): bool {
		return 'yes' === get_post_meta( $product_id, self::HIDE_CATEGORY_META, true );
	}

	/**
	 * Otázka jako prostý text, odpověď s odkazy a tučným písmem.
	 */
	public static function sanitize( FaqList $faq ): FaqList {
		return $faq->map(
			sanitize_text_field( ... ),
			static fn( string $answer ): string => trim( wp_kses( $answer, self::ANSWER_HTML ) )
		);
	}

	private function decode( mixed $stored ): FaqList {
		return self::sanitize( FaqList::from_mixed( is_string( $stored ) ? json_decode( $stored, true ) : null ) );
	}

	private function encode( FaqList $faq ): string {
		// Meta API data odslashuje, JSON proto musí projít wp_slash, jinak by přišel o zpětná lomítka.
		return wp_slash( (string) wp_json_encode( self::sanitize( $faq )->to_array(), JSON_UNESCAPED_UNICODE ) );
	}
}
