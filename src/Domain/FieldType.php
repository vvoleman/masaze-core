<?php
/**
 * Typ pole údajů salonu.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Domain;

enum FieldType: string {

	case Text  = 'text';
	case Tel   = 'tel';
	case Email = 'email';
	case Url   = 'url';
	case Hours = 'hours';

	/**
	 * Hodnota jako text, takže ji jde navázat na blok (Block Bindings).
	 */
	public function is_text(): bool {
		return self::Hours !== $this; // phpcs:ignore PHPCompatibility.Variables.ForbiddenThisUseContexts -- $this v metodě enumu je platné (PHP 8.1+).
	}

	/**
	 * Hodnota je odkaz (escapovat jako URL).
	 */
	public function is_url(): bool {
		return self::Url === $this; // phpcs:ignore PHPCompatibility.Variables.ForbiddenThisUseContexts -- $this v metodě enumu je platné (PHP 8.1+).
	}
}
