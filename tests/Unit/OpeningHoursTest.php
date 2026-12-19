<?php

declare(strict_types=1);

namespace Vvoleman\Core\Tests\Unit;

use Vvoleman\Core\Domain\OpeningHours;
use Vvoleman\Core\Domain\OpeningHoursRow;
use PHPUnit\Framework\TestCase;

final class OpeningHoursTest extends TestCase {

	public function test_from_text_splits_days_and_time_and_skips_empty_lines(): void {
		$hours = OpeningHours::from_text( "Pondělí–pátek | 9:00–19:00\r\n\n  Sobota  \n" );

		self::assertSame(
			array(
				array( 'days' => 'Pondělí–pátek', 'time' => '9:00–19:00' ),
				array( 'days' => 'Sobota', 'time' => '' ),
			),
			$hours->to_array()
		);
	}

	public function test_text_round_trip(): void {
		$text = "Pondělí–pátek | 9:00–19:00\nSobota–neděle | po domluvě";
		self::assertSame( $text, OpeningHours::from_text( $text )->to_text() );
	}

	public function test_from_mixed_accepts_rest_rows_and_ignores_garbage(): void {
		$hours = OpeningHours::from_mixed(
			array(
				array( 'days' => 'Po', 'time' => array( 'x' ) ),
				'nesmysl',
				array( 'days' => 7, 'time' => '8–12' ),
			)
		);

		self::assertSame(
			array(
				array( 'days' => 'Po', 'time' => '' ),
				array( 'days' => '7', 'time' => '8–12' ),
			),
			$hours->to_array()
		);
	}

	public function test_rows_are_limited(): void {
		$hours = OpeningHours::of( array_fill( 0, 20, new OpeningHoursRow( 'Po', '9–17' ) ) );
		self::assertCount( OpeningHours::MAX_ROWS, $hours );
	}

	public function test_map_drops_rows_that_become_empty(): void {
		$hours = OpeningHours::from_text( "Po | 9–17\n<b></b> | <i></i>" )->map( 'sanitize_text_field' );
		self::assertCount( 1, $hours );
	}

	public function test_summary(): void {
		$hours = OpeningHours::from_text( "Po–pá | 9–19\nSo | zavřeno" );
		self::assertSame( 'Po–pá 9–19, So zavřeno', $hours->summary( ', ' ) );
		self::assertFalse( $hours->is_empty() );
		self::assertTrue( OpeningHours::from_text( '' )->is_empty() );
	}
}
