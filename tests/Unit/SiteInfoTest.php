<?php

declare(strict_types=1);

namespace Vvoleman\Core\Tests\Unit;

use Vvoleman\Core\Domain\OpeningHours;
use Vvoleman\Core\Domain\SiteInfo;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SiteInfoTest extends TestCase {

	/**
	 * @return iterable<string, array{string, string}>
	 */
	public static function phones(): iterable {
		yield 'národní' => array( '725 281 398', 'tel:+420725281398' );
		yield 'mezinárodní +' => array( '+420 725-281-398', 'tel:+420725281398' );
		yield 'mezinárodní 00' => array( '00421 905 123 456', 'tel:+421905123456' );
		yield 'bez čísla' => array( 'zavolejte', '' );
	}

	#[DataProvider( 'phones' )]
	public function test_phone_href( string $phone, string $expected ): void {
		self::assertSame( $expected, $this->info( array( 'phone' => $phone ) )->phone_href() );
	}

	public function test_address_variants(): void {
		$info = $this->info(
			array(
				'street'   => 'Mírové náměstí 33',
				'postcode' => '400 01',
				'city'     => 'Ústí nad Labem',
			)
		);

		self::assertSame( 'Mírové náměstí 33, Ústí nad Labem', $info->get( SiteInfo::ADDRESS ) );
		self::assertSame( "Mírové náměstí 33\n400 01 Ústí nad Labem", $info->get( SiteInfo::ADDRESS_FULL ) );
	}

	public function test_map_url_falls_back_to_search(): void {
		$info = $this->info( array( 'street' => 'Mírové náměstí 33', 'city' => 'Ústí nad Labem' ) );
		self::assertStringStartsWith( 'https://www.google.com/maps/search/?api=1&query=M%C3%ADrov%C3%A9', $info->get( 'map_url' ) );

		$custom = $this->info( array( 'map_url' => 'https://mapy.cz/s/abc' ) );
		self::assertSame( 'https://mapy.cz/s/abc', $custom->get( 'map_url' ) );
	}

	public function test_email_href_and_unknown_key(): void {
		self::assertSame( 'mailto:info@example.test', $this->info( array( 'email' => 'info@example.test' ) )->get( SiteInfo::EMAIL_HREF ) );
		self::assertSame( '', $this->info( array() )->get( SiteInfo::EMAIL_HREF ) );
		self::assertSame( '', $this->info( array() )->get( 'neexistuje' ) );
	}

	public function test_hours_text_and_only(): void {
		$info = new SiteInfo( array( 'phone' => '1' ), OpeningHours::from_text( 'Po | 9–17' ) );
		self::assertSame( 'Po 9–17', $info->get( SiteInfo::HOURS_TEXT ) );
		self::assertSame( array( 'phone' => '1', 'hours_text' => 'Po 9–17' ), $info->only( array( 'phone', SiteInfo::HOURS_TEXT ) ) );
	}

	/**
	 * @param array<string, string> $values Hodnoty polí.
	 */
	private function info( array $values ): SiteInfo {
		return new SiteInfo( $values, OpeningHours::of( array() ) );
	}
}
