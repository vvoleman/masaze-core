<?php
/**
 * Otevírací doba: neměnný seznam řádků.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Domain;

use ArrayIterator;
use Countable;
use IteratorAggregate;
use Traversable;

/**
 * @implements IteratorAggregate<int, OpeningHoursRow>
 */
final readonly class OpeningHours implements IteratorAggregate, Countable {

	public const MAX_ROWS = 14;

	/**
	 * @param list<OpeningHoursRow> $rows Neprázdné řádky, nejvýš MAX_ROWS.
	 */
	private function __construct( private array $rows ) {}

	/**
	 * @param iterable<OpeningHoursRow> $rows Řádky (prázdné se vynechají).
	 */
	public static function of( iterable $rows ): self {
		$kept = array();
		foreach ( $rows as $row ) {
			if ( ! $row->is_empty() ) {
				$kept[] = $row;
			}
		}
		return new self( array_slice( $kept, 0, self::MAX_ROWS ) );
	}

	/**
	 * Z textu po řádcích ve tvaru „Dny | čas“ (formulář v administraci).
	 */
	public static function from_text( string $text ): self {
		$lines = preg_split( '/\R/u', $text );
		$rows  = array();
		foreach ( false === $lines ? array() : $lines as $line ) {
			$parts  = array_map( 'trim', explode( '|', $line, 2 ) );
			$rows[] = new OpeningHoursRow( $parts[0], $parts[1] ?? '' );
		}
		return self::of( $rows );
	}

	/**
	 * Z uložené podoby (pole řádků z option nebo REST), případně z textu.
	 *
	 * @param mixed $raw Vstup.
	 */
	public static function from_mixed( mixed $raw ): self {
		if ( is_string( $raw ) ) {
			return self::from_text( $raw );
		}
		$rows = array();
		foreach ( is_array( $raw ) ? $raw : array() as $row ) {
			if ( is_array( $row ) ) {
				$rows[] = new OpeningHoursRow( self::scalar( $row['days'] ?? null ), self::scalar( $row['time'] ?? null ) );
			}
		}
		return self::of( $rows );
	}

	/**
	 * Nová otevírací doba s upravenými řádky (např. sanitizace).
	 *
	 * @param callable(string): string $clean Úprava textu.
	 */
	public function map( callable $clean ): self {
		return self::of(
			array_map(
				static fn( OpeningHoursRow $row ): OpeningHoursRow => new OpeningHoursRow( $clean( $row->days ), $clean( $row->time ) ),
				$this->rows
			)
		);
	}

	public function is_empty(): bool {
		return array() === $this->rows;
	}

	public function count(): int {
		return count( $this->rows );
	}

	/**
	 * @return ArrayIterator<int, OpeningHoursRow>
	 */
	public function getIterator(): Traversable {
		return new ArrayIterator( $this->rows );
	}

	/**
	 * Text pro formulář („Dny | čas“ po řádcích).
	 */
	public function to_text(): string {
		return implode( "\n", array_map( static fn( OpeningHoursRow $row ): string => $row->days . ' | ' . $row->time, $this->rows ) );
	}

	/**
	 * Řádky jako věty spojené oddělovačem.
	 *
	 * @param string $separator Oddělovač řádků.
	 */
	public function summary( string $separator = "\n" ): string {
		return implode( $separator, array_map( static fn( OpeningHoursRow $row ): string => $row->label(), $this->rows ) );
	}

	/**
	 * @return list<array{days: string, time: string}>
	 */
	public function to_array(): array {
		return array_map( static fn( OpeningHoursRow $row ): array => $row->to_array(), $this->rows );
	}

	/**
	 * @param mixed $value Hodnota z pole.
	 */
	private static function scalar( mixed $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
