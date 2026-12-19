<?php

declare(strict_types=1);

namespace Vvoleman\Core\Tests\Unit;

use Vvoleman\Core\Domain\Sanitizer;
use Vvoleman\Core\Domain\Schema;
use PHPUnit\Framework\TestCase;

final class SanitizerTest extends TestCase {

	public function test_cleans_by_field_type_and_drops_unknown_keys(): void {
		$clean = ( new Sanitizer( new Schema() ) )(
			array(
				'phone'       => '725 281 398<script>',
				'email'       => 'neni-email',
				'booking_url' => 'javascript:alert(1)',
				'map_url'     => 'https://mapy.cz/s/abc',
				'hours'       => "Po–pá | 9–19\n<b>So</b> | zavřeno",
				'neznamy'     => 'x',
			)
		);

		self::assertSame( '725 281 398', $clean['phone'] );
		self::assertSame( '', $clean['email'] );
		self::assertSame( '', $clean['booking_url'] );
		self::assertSame( 'https://mapy.cz/s/abc', $clean['map_url'] );
		self::assertSame(
			array(
				array( 'days' => 'Po–pá', 'time' => '9–19' ),
				array( 'days' => 'So', 'time' => 'zavřeno' ),
			),
			$clean['hours']
		);
		self::assertArrayNotHasKey( 'neznamy', $clean );
		self::assertSame( '', $clean['street'], 'Chybějící pole je prázdné, ne výchozí – výchozí hodnoty doplňuje až repozitář.' );
	}

	public function test_non_array_input(): void {
		$clean = ( new Sanitizer( new Schema() ) )( 'nesmysl' );
		self::assertSame( array(), $clean['hours'] );
		self::assertSame( '', $clean['name'] );
	}
}
