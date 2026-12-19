<?php
/**
 * Jedna otázka s odpovědí.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Domain\Faq;

final readonly class FaqItem {

	public function __construct(
		public string $question,
		public string $answer,
	) {}

	/**
	 * Klíč pro odstranění duplicit: otázka bez ohledu na velikost písmen a mezery okolo.
	 */
	public function key(): string {
		return mb_strtolower( trim( $this->question ) );
	}

	/**
	 * @return array{question: string, answer: string}
	 */
	public function to_array(): array {
		return array(
			'question' => $this->question,
			'answer'   => $this->answer,
		);
	}
}
