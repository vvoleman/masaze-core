<?php
/**
 * Časté dotazy k produktu: nejdřív vlastní, pak z jeho kategorií (a jejich nadřazených).
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Faq;

use Vvoleman\Core\Contracts\SiteInfoProvider;
use Vvoleman\Core\Domain\Faq\FaqList;

final readonly class ProductFaq {

	public const TAXONOMY = 'product_cat';

	public function __construct(
		private FaqRepository $repository,
		private SiteInfoProvider $site_info,
	) {}

	public function for_product( int $product_id ): FaqList {
		$faq = $this->repository->for_product( $product_id );
		if ( ! $this->repository->hides_category( $product_id ) ) {
			foreach ( $this->category_ids( $product_id ) as $term_id ) {
				$faq = $faq->merge( $this->repository->for_term( $term_id ) );
			}
		}
		return $faq->with_placeholders( $this->placeholders() );
	}

	/**
	 * Kategorie produktu a za nimi jejich nadřazené, bez opakování.
	 *
	 * @return list<int>
	 */
	private function category_ids( int $product_id ): array {
		$terms = get_the_terms( $product_id, self::TAXONOMY );
		if ( ! is_array( $terms ) ) {
			return array();
		}
		$ids = array();
		foreach ( $terms as $term ) {
			$ids[] = $term->term_id;
			array_push( $ids, ...array_map( 'intval', get_ancestors( $term->term_id, self::TAXONOMY, 'taxonomy' ) ) );
		}
		return array_values( array_unique( $ids ) );
	}

	/**
	 * Zástupné značky v textech: {phone} z údajů salonu, další přidají jiné pluginy filtrem.
	 *
	 * @return array<string, string>
	 */
	private function placeholders(): array {
		/** @var mixed $values */
		$values = apply_filters( 'vvoleman_core_faq_placeholders', array( 'phone' => $this->site_info->current()->get( 'phone' ) ) );
		return is_array( $values ) ? array_filter( array_map( 'strval', array_filter( $values, 'is_scalar' ) ), 'is_string', ARRAY_FILTER_USE_KEY ) : array();
	}
}
