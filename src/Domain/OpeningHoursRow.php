<?php
/**
 * Jeden řádek otevírací doby.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Domain;

final readonly class OpeningHoursRow {

	public function __construct(
		public string $days,
		public string $time,
	) {}

	public function is_empty(): bool {
		return '' === $this->days && '' === $this->time;
	}

	/**
	 * Řádek jako jedna věta („Pondělí–pátek 9:00–19:00“).
	 */
	public function label(): string {
		return trim( $this->days . ' ' . $this->time );
	}

	/**
	 * @return array{days: string, time: string}
	 */
	public function to_array(): array {
		return array(
			'days' => $this->days,
			'time' => $this->time,
		);
	}
}
