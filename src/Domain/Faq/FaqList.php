<?php
/**
 * Seznam častých dotazů (u kategorie produktů nebo u produktu).
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Domain\Faq;

/**
 * Neměnný seznam: položky bez otázky nebo bez odpovědi se zahodí, nejvýš MAX_ITEMS.
 */
final readonly class FaqList {

	public const MAX_ITEMS = 20;

	/** @var list<FaqItem> */
	public array $items;

	/**
	 * @param list<FaqItem> $items Položky v pořadí zobrazení.
	 */
	public function __construct( array $items = array() ) {
		$this->items = array_slice(
			array_values( array_filter( $items, static fn( FaqItem $item ): bool => '' !== trim( $item->question ) && '' !== trim( $item->answer ) ) ),
			0,
			self::MAX_ITEMS
		);
	}

	/**
	 * Z uložených dat nebo z formuláře: [{question, answer}, …]. Cokoli jiného se ignoruje.
	 *
	 * @param mixed $raw Neověřená data.
	 */
	public static function from_mixed( mixed $raw ): self {
		if ( ! is_array( $raw ) ) {
			return new self();
		}
		$items = array();
		foreach ( $raw as $row ) {
			if ( is_array( $row ) && is_string( $row['question'] ?? null ) && is_string( $row['answer'] ?? null ) ) {
				$items[] = new FaqItem( trim( $row['question'] ), trim( $row['answer'] ) );
			}
		}
		return new self( $items );
	}

	/**
	 * Z formuláře se dvěma souběžnými poli: question[] a answer[].
	 *
	 * @param mixed $questions Otázky.
	 * @param mixed $answers   Odpovědi se stejnými indexy.
	 */
	public static function from_columns( mixed $questions, mixed $answers ): self {
		if ( ! is_array( $questions ) || ! is_array( $answers ) ) {
			return new self();
		}
		$rows = array();
		foreach ( array_values( $questions ) as $index => $question ) {
			$rows[] = array(
				'question' => $question,
				'answer'   => array_values( $answers )[ $index ] ?? null,
			);
		}
		return self::from_mixed( $rows );
	}

	/**
	 * Sanitizace textů (např. sanitize_text_field a wp_kses), doména sama WordPress nevolá.
	 *
	 * @param callable(string): string $question Úprava otázky.
	 * @param callable(string): string $answer   Úprava odpovědi.
	 */
	public function map( callable $question, callable $answer ): self {
		return new self( array_map( static fn( FaqItem $item ): FaqItem => new FaqItem( $question( $item->question ), $answer( $item->answer ) ), $this->items ) );
	}

	/**
	 * Připojí další seznamy; otázka, která už zazněla, se nepřidá znovu.
	 */
	public function merge( self ...$others ): self {
		$items = array();
		foreach ( array( $this, ...$others ) as $list ) {
			foreach ( $list->items as $item ) {
				$items[ $item->key() ] ??= $item;
			}
		}
		return new self( array_values( $items ) );
	}

	/**
	 * Nahradí zástupné značky {klic} v otázkách i odpovědích. Neznámé značky zůstanou.
	 *
	 * @param array<string, string> $values Hodnoty podle klíče bez složených závorek.
	 */
	public function with_placeholders( array $values ): self {
		if ( array() === $values ) {
			return $this;
		}
		$pairs = array();
		foreach ( $values as $key => $value ) {
			$pairs[ '{' . $key . '}' ] = $value;
		}
		return $this->map( static fn( string $text ): string => strtr( $text, $pairs ), static fn( string $text ): string => strtr( $text, $pairs ) );
	}

	public function is_empty(): bool {
		return array() === $this->items;
	}

	/**
	 * @return list<array{question: string, answer: string}>
	 */
	public function to_array(): array {
		return array_map( static fn( FaqItem $item ): array => $item->to_array(), $this->items );
	}
}
