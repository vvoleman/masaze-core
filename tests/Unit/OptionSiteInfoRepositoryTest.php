<?php

declare(strict_types=1);

namespace Vvoleman\Core\Tests\Unit;

use Vvoleman\Core\Domain\Schema;
use Vvoleman\Core\OptionSiteInfoRepository;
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
		self::assertSame( '', $info->raw( 'email' ), 'Neuložené pole má výchozí hodnotu, u údajů salonu prázdnou.' );
		self::assertSame( '', $info->raw( 'map_url' ), 'Uložená prázdná hodnota zůstane prázdná.' );
		self::assertTrue( $info->hours->is_empty() );
	}

	public function test_saved_hours_are_used(): void {
		$info = ( new OptionSiteInfoRepository( new Schema() ) )->hydrate( array( 'hours' => array( array( 'days' => 'Po–Pá', 'time' => '9–17' ) ) ) );
		self::assertCount( 1, $info->hours );
		self::assertSame( 'Po–Pá 9–17', $info->hours->summary() );
	}

	public function test_nothing_is_preset_when_never_saved(): void {
		$info = ( new OptionSiteInfoRepository( new Schema() ) )->hydrate( array() );
		self::assertTrue( $info->hours->is_empty() );
		self::assertSame( '', $info->raw( 'name' ) );
	}
}
