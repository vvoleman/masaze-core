<?php
/**
 * Seznam polí údajů salonu a odvozených hodnot.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Domain;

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
			new Field( 'name', __( 'Business name', 'vvoleman-core' ) ),
			new Field( 'operator', __( 'Operator', 'vvoleman-core' ), help: __( 'Person or company, shown on the contact page.', 'vvoleman-core' ) ),
			new Field( 'ico', __( 'Company ID', 'vvoleman-core' ) ),
			new Field( 'phone', __( 'Phone', 'vvoleman-core' ), FieldType::Tel, help: __( 'As it should be displayed, e.g. 123 456 789.', 'vvoleman-core' ) ),
			new Field( 'phone_note', __( 'Phone note', 'vvoleman-core' ) ),
			new Field( 'email', __( 'Email', 'vvoleman-core' ), FieldType::Email ),
			new Field( 'street', __( 'Street and number', 'vvoleman-core' ) ),
			new Field( 'postcode', __( 'Postcode', 'vvoleman-core' ) ),
			new Field( 'city', __( 'City', 'vvoleman-core' ) ),
			new Field( 'address_note', __( 'How to find us', 'vvoleman-core' ), help: __( 'Floor, doorbell, landmark.', 'vvoleman-core' ) ),
			new Field( 'hours', __( 'Opening hours', 'vvoleman-core' ), FieldType::Hours, help: __( 'One line = one table row in the form “Days | time”, e.g. “Monday–Friday | 9:00–19:00”.', 'vvoleman-core' ) ),
			new Field( 'hours_short', __( 'Short opening hours', 'vvoleman-core' ), help: __( 'For the top bar, e.g. Mon–Fri 9–19.', 'vvoleman-core' ) ),
			new Field( 'booking_note', __( 'Booking note', 'vvoleman-core' ) ),
			new Field( 'booking_url', __( 'Booking link', 'vvoleman-core' ), FieldType::Url ),
			new Field( 'map_url', __( 'Map link', 'vvoleman-core' ), FieldType::Url, help: __( 'Empty = search the address in Google Maps.', 'vvoleman-core' ) ),
			new Field( 'facebook_url', __( 'Facebook', 'vvoleman-core' ), FieldType::Url ),
			new Field( 'instagram_url', __( 'Instagram', 'vvoleman-core' ), FieldType::Url ),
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
			SiteInfo::ADDRESS      => __( 'Address (street, city)', 'vvoleman-core' ),
			SiteInfo::ADDRESS_FULL => __( 'Address (with postcode)', 'vvoleman-core' ),
			SiteInfo::PHONE_HREF   => __( '“Call” link (tel:)', 'vvoleman-core' ),
			SiteInfo::EMAIL_HREF   => __( '“Write” link (mailto:)', 'vvoleman-core' ),
			SiteInfo::HOURS_TEXT   => __( 'Opening hours (text)', 'vvoleman-core' ),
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
