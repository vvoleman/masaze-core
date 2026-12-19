<?php
/**
 * Údaje salonu uložené v option `annalou_site` (s výchozími hodnotami ze Schema).
 *
 * @package AnnaLou\Core
 */

declare(strict_types=1);

namespace AnnaLou\Core;

use AnnaLou\Core\Contracts\SiteInfoProvider;
use AnnaLou\Core\Domain\FieldType;
use AnnaLou\Core\Domain\OpeningHours;
use AnnaLou\Core\Domain\Schema;
use AnnaLou\Core\Domain\SiteInfo;

final readonly class OptionSiteInfoRepository implements SiteInfoProvider {

	public const OPTION = 'annalou_site';

	public function __construct( private Schema $schema ) {}

	public function current(): SiteInfo {
		$stored = get_option( self::OPTION, array() );
		return $this->hydrate( is_array( $stored ) ? $stored : array() );
	}

	/**
	 * Uložená data + výchozí hodnoty pro chybějící klíče.
	 *
	 * @param array<mixed> $stored Obsah option.
	 */
	public function hydrate( array $stored ): SiteInfo {
		$values = array();
		$hours  = OpeningHours::of( array() );

		foreach ( $this->schema->fields() as $key => $field ) {
			$exists = array_key_exists( $key, $stored );
			if ( FieldType::Hours === $field->type ) {
				$hours = $exists ? OpeningHours::from_mixed( $stored[ $key ] ) : OpeningHours::from_text( $field->default_value );
				continue;
			}
			$values[ $key ] = $exists && is_scalar( $stored[ $key ] ) ? (string) $stored[ $key ] : $field->default_value;
		}

		return new SiteInfo( $values, $hours );
	}
}
