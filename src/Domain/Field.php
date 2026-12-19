<?php
/**
 * Definice jednoho pole údajů salonu.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Domain;

final readonly class Field {

	/**
	 * @param string    $key     Klíč v option.
	 * @param string    $label   Popisek ve formuláři a v editoru.
	 * @param FieldType $type    Typ (určuje sanitizaci a vstup).
	 * @param string    $default_value Výchozí hodnota; u otevírací doby řádky „Dny | čas“.
	 * @param string    $help    Nápověda pod polem.
	 */
	public function __construct(
		public string $key,
		public string $label,
		public FieldType $type = FieldType::Text,
		public string $default_value = '',
		public string $help = '',
	) {}
}
