<?php
/**
 * PHPUnit bootstrap: autoload a náhrady několika WP funkcí, aby doménové třídy šly testovat bez WordPressu.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

function __( string $text, string $domain = 'default' ): string {
	return $text;
}

function sanitize_text_field( string $str ): string {
	return trim( (string) preg_replace( '/[\r\n\t ]+/', ' ', strip_tags( $str ) ) );
}

function sanitize_email( string $email ): string {
	return false === filter_var( $email, FILTER_VALIDATE_EMAIL ) ? '' : $email;
}

/**
 * @param list<string> $protocols Povolená schémata.
 */
function esc_url_raw( string $url, array $protocols ): string {
	$scheme = (string) parse_url( $url, PHP_URL_SCHEME );
	return in_array( $scheme, $protocols, true ) ? $url : '';
}

/**
 * Zjednodušené wp_kses: ponechá jen povolené značky (atributy neřeší).
 *
 * @param array<string, array<string, bool>> $allowed Povolené značky.
 */
function wp_kses( string $content, array $allowed ): string {
	return strip_tags( $content, array_keys( $allowed ) );
}
