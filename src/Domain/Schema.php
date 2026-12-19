<?php
/**
 * Seznam polí údajů salonu a odvozených hodnot.
 *
 * @package AnnaLou\Core
 */

declare(strict_types=1);

namespace AnnaLou\Core\Domain;

/**
 * Nové pole = nový řádek v fields(). Formulář, REST, sanitizace i Block Bindings ho převezmou.
 */
final class Schema {

	/**
	 * @var array<string, Field>|null
	 */
	private ?array $fields = null;

	/**
	 * @return array<string, Field>
	 */
	public function fields(): array {
		if ( null !== $this->fields ) {
			return $this->fields;
		}

		$list = array(
			new Field( 'name', __( 'Název salonu', 'annalou-core' ), default_value: 'Anna Lou – thajské relaxační masáže' ),
			new Field( 'operator', __( 'Provozovatel', 'annalou-core' ), help: __( 'Jméno nebo firma, zobrazí se na stránce Kontakt.', 'annalou-core' ) ),
			new Field( 'ico', __( 'IČO', 'annalou-core' ) ),
			new Field( 'phone', __( 'Telefon', 'annalou-core' ), FieldType::Tel, '725 281 398', __( 'Tak, jak se má zobrazit, např. 725 281 398.', 'annalou-core' ) ),
			new Field( 'phone_note', __( 'Poznámka k telefonu', 'annalou-core' ), default_value: 'Objednávky telefonem ideálně ráno 8–9 h.' ),
			new Field( 'email', __( 'E-mail', 'annalou-core' ), FieldType::Email, 'info@masazeusti.cz' ),
			new Field( 'street', __( 'Ulice a číslo', 'annalou-core' ), default_value: 'Mírové náměstí 33' ),
			new Field( 'postcode', __( 'PSČ', 'annalou-core' ), default_value: '400 01' ),
			new Field( 'city', __( 'Město', 'annalou-core' ), default_value: 'Ústí nad Labem' ),
			new Field( 'address_note', __( 'Jak nás najdete', 'annalou-core' ), default_value: '1. patro nad McDonald\'s, zvonek „Anna Lou“', help: __( 'Patro, zvonek, orientační bod.', 'annalou-core' ) ),
			new Field( 'hours', __( 'Otevírací doba', 'annalou-core' ), FieldType::Hours, "Pondělí–pátek | 9:00–19:00\nSobota–neděle | víkendová masáž po domluvě", __( 'Jeden řádek = jeden řádek tabulky ve tvaru „Dny | čas“, např. „Pondělí–pátek | 9:00–19:00“.', 'annalou-core' ) ),
			new Field( 'hours_short', __( 'Otevírací doba zkráceně', 'annalou-core' ), default_value: 'po–pá 9–19', help: __( 'Pro horní lištu, např. po–pá 9–19.', 'annalou-core' ) ),
			new Field( 'booking_note', __( 'Poznámka k objednání', 'annalou-core' ), default_value: 'Objednávejte se ideálně týden předem' ),
			new Field( 'booking_url', __( 'Odkaz na rezervace', 'annalou-core' ), FieldType::Url, 'https://rezervace.masazeusti.cz/' ),
			new Field( 'map_url', __( 'Odkaz na mapu', 'annalou-core' ), FieldType::Url, help: __( 'Prázdné = vyhledání adresy v Google Mapách.', 'annalou-core' ) ),
			new Field( 'facebook_url', __( 'Facebook', 'annalou-core' ), FieldType::Url ),
			new Field( 'instagram_url', __( 'Instagram', 'annalou-core' ), FieldType::Url ),
		);

		$this->fields = array();
		foreach ( $list as $field ) {
			$this->fields[ $field->key ] = $field;
		}
		return $this->fields;
	}

	/**
	 * Klíče použitelné v Block Bindings a v datech pro poukazy: textová pole + odvozené hodnoty.
	 *
	 * @return array<string, string> Klíč => popisek.
	 */
	public function bindable(): array {
		$labels = array();
		foreach ( $this->fields() as $field ) {
			if ( $field->type->is_text() ) {
				$labels[ $field->key ] = $field->label;
			}
		}
		return $labels + array(
			SiteInfo::ADDRESS      => __( 'Adresa (ulice, město)', 'annalou-core' ),
			SiteInfo::ADDRESS_FULL => __( 'Adresa (s PSČ)', 'annalou-core' ),
			SiteInfo::PHONE_HREF   => __( 'Odkaz „Zavolat“ (tel:)', 'annalou-core' ),
			SiteInfo::EMAIL_HREF   => __( 'Odkaz „Napsat“ (mailto:)', 'annalou-core' ),
			SiteInfo::HOURS_TEXT   => __( 'Otevírací doba (text)', 'annalou-core' ),
		);
	}

	/**
	 * Je hodnota pod klíčem odkaz (escapovat jako URL)?
	 *
	 * @param string $key Klíč pole nebo odvozené hodnoty.
	 */
	public function is_url( string $key ): bool {
		$field = $this->fields()[ $key ] ?? null;
		return $field?->type->is_url() || in_array( $key, array( SiteInfo::PHONE_HREF, SiteInfo::EMAIL_HREF ), true );
	}

	/**
	 * Schéma option pro REST (show_in_rest).
	 *
	 * @return array<string, mixed>
	 */
	public function rest_schema(): array {
		$properties = array();
		foreach ( $this->fields() as $field ) {
			$properties[ $field->key ] = FieldType::Hours === $field->type
				? array(
					'type'  => 'array',
					'items' => array(
						'type'       => 'object',
						'properties' => array(
							'days' => array( 'type' => 'string' ),
							'time' => array( 'type' => 'string' ),
						),
					),
				)
				: array( 'type' => 'string' );
		}
		return array(
			'type'                 => 'object',
			'properties'           => $properties,
			'additionalProperties' => false,
		);
	}
}
