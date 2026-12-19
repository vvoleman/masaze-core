<?php

declare(strict_types=1);

namespace AnnaLou\Core\Tests\Unit;

use AnnaLou\Core\Domain\Schema;
use AnnaLou\Core\OptionSiteInfoRepository;
use PHPUnit\Framework\TestCase;

final class OptionSiteInfoRepositoryTest extends TestCase {

	public function test_defaults_fill_missing_keys_but_not_saved_empty_values(): void {
		$info = ( new OptionSiteInfoRepository( new Schema() ) )->hydrate(
			array(
				'phone'    => '111 222 333',
				'map_url'  => '',
				'hours'    => array(),
			)
		);

		self::assertSame( '111 222 333', $info->raw( 'phone' ) );
		self::assertSame( 'info@masazeusti.cz', $info->raw( 'email' ), 'Neuložené pole má výchozí hodnotu.' );
		self::assertSame( '', $info->raw( 'map_url' ), 'Uložená prázdná hodnota zůstane prázdná.' );
		self::assertTrue( $info->hours->is_empty() );
	}

	public function test_default_hours_when_never_saved(): void {
		$info = ( new OptionSiteInfoRepository( new Schema() ) )->hydrate( array() );
		self::assertCount( 2, $info->hours );
		self::assertSame( "Pondělí–pátek 9:00–19:00\nSobota–neděle víkendová masáž po domluvě", $info->hours->summary() );
	}
}
