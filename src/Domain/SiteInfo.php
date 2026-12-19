<?php
/**
 * Aktuální údaje salonu (neměnný objekt) včetně odvozených hodnot.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Domain;

final readonly class SiteInfo {

	public const ADDRESS      = 'address';
	public const ADDRESS_FULL = 'address_full';
	public const PHONE_HREF   = 'phone_href';
	public const EMAIL_HREF   = 'email_href';
	public const HOURS_TEXT   = 'hours_text';

	/**
	 * @param array<string, string> $values Textová pole (klíč => hodnota).
	 * @param OpeningHours          $hours  Otevírací doba.
	 */
	public function __construct(
		private array $values,
		public OpeningHours $hours,
	) {}

	/**
	 * Hodnota pole nebo odvozená hodnota jako text (prázdný řetězec, když není).
	 *
	 * @param string $key Klíč.
	 */
	public function get( string $key ): string {
		return match ( $key ) {
			self::ADDRESS      => $this->address(),
			self::ADDRESS_FULL => $this->address_full(),
			self::PHONE_HREF   => $this->phone_href(),
			self::EMAIL_HREF   => '' === $this->raw( 'email' ) ? '' : 'mailto:' . $this->raw( 'email' ),
			self::HOURS_TEXT   => $this->hours->summary(),
			'map_url'          => $this->map_url(),
			default            => $this->raw( $key ),
		};
	}

	/**
	 * Uložená hodnota bez odvozování (pro formulář).
	 *
	 * @param string $key Klíč.
	 */
	public function raw( string $key ): string {
		return $this->values[ $key ] ?? '';
	}

	public function address(): string {
		return implode( ', ', array_filter( array( $this->raw( 'street' ), $this->raw( 'city' ) ) ) );
	}

	public function address_full(): string {
		return trim( $this->raw( 'street' ) . "\n" . trim( $this->raw( 'postcode' ) . ' ' . $this->raw( 'city' ) ) );
	}

	/**
	 * Odkaz `tel:` s mezinárodní předvolbou (+420, pokud chybí).
	 */
	public function phone_href(): string {
		$digits = (string) preg_replace( '/[^\d+]/', '', $this->raw( 'phone' ) );
		if ( '' === $digits ) {
			return '';
		}
		if ( ! str_starts_with( $digits, '+' ) ) {
			$digits = str_starts_with( $digits, '00' ) ? '+' . substr( $digits, 2 ) : '+420' . $digits;
		}
		return 'tel:' . $digits;
	}

	/**
	 * Uložený odkaz na mapu, jinak vyhledání adresy v Google Mapách.
	 */
	public function map_url(): string {
		if ( '' !== $this->raw( 'map_url' ) ) {
			return $this->raw( 'map_url' );
		}
		return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $this->address() );
	}

	/**
	 * Vybrané hodnoty jako pole (data pro editor, poukazy).
	 *
	 * @param list<string> $keys Klíče.
	 * @return array<string, string>
	 */
	public function only( array $keys ): array {
		$out = array();
		foreach ( $keys as $key ) {
			$out[ $key ] = $this->get( $key );
		}
		return $out;
	}
}
