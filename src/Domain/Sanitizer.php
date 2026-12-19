<?php
/**
 * Sanitizace option údajů salonu (z formuláře i z REST).
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Domain;

final readonly class Sanitizer {

	public function __construct( private Schema $schema ) {}

	/**
	 * Callback pro register_setting: vrátí jen známá pole, každé vyčištěné podle typu.
	 *
	 * @param mixed $input Vstup.
	 * @return array<string, string|list<array{days: string, time: string}>>
	 */
	public function __invoke( mixed $input ): array {
		$input = is_array( $input ) ? $input : array();
		$clean = array();
		foreach ( $this->schema->fields() as $key => $field ) {
			$clean[ $key ] = $this->field( $field->type, $input[ $key ] ?? '' );
		}
		return $clean;
	}

	/**
	 * @param FieldType $type Typ pole.
	 * @param mixed     $raw  Hodnota.
	 * @return string|list<array{days: string, time: string}>
	 */
	private function field( FieldType $type, mixed $raw ): string|array {
		if ( FieldType::Hours === $type ) {
			return OpeningHours::from_mixed( $raw )->map( 'sanitize_text_field' )->to_array();
		}

		$text = is_scalar( $raw ) ? (string) $raw : '';
		return match ( $type ) {
			FieldType::Email => sanitize_email( $text ),
			FieldType::Url   => esc_url_raw( $text, array( 'http', 'https' ) ),
			default          => sanitize_text_field( $text ),
		};
	}
}
