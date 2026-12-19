<?php

declare(strict_types=1);

namespace Vvoleman\Core\Tests\Unit;

use Vvoleman\Core\Domain\Pricing\Price;
use Vvoleman\Core\Domain\Pricing\PriceTable;
use Vvoleman\Core\Domain\Pricing\ServicePrices;
use PHPUnit\Framework\TestCase;

final class PriceTableTest extends TestCase {

	public function test_prices_are_sorted_by_duration(): void {
		$service = new ServicePrices( 'Thajská', '/thajska/', array( new Price( '120 min', 1900 ), new Price( '60 min', 1000 ), new Price( '90 min', 1500 ) ) );

		self::assertSame( array( '60 min', '90 min', '120 min' ), array_map( static fn ( Price $p ): string => $p->label, $service->prices ) );
		self::assertSame( 1500.0, $service->amount_for( '90 min' ) );
		self::assertNull( $service->amount_for( '30 min' ) );
	}

	public function test_columns_are_union_of_durations_in_natural_order(): void {
		$table = new PriceTable(
			array(
				new ServicePrices( 'Thajská', '/a/', array( new Price( '60 min', 1000 ), new Price( '90 min', 1500 ) ) ),
				new ServicePrices( 'Záda', '/b/', array( new Price( '30 min', 600 ), new Price( '60 min', 1000 ) ) ),
				new ServicePrices( 'Kameny', '/c/', array( new Price( '120 min', 2000 ) ) ),
			)
		);

		self::assertSame( array( '30 min', '60 min', '90 min', '120 min' ), $table->columns );
		self::assertSame( array( 'Thajská', 'Záda', 'Kameny' ), array_map( static fn ( ServicePrices $s ): string => $s->name, $table->rows ) );
	}

	public function test_services_without_prices_are_skipped(): void {
		$table = new PriceTable( array( new ServicePrices( 'Bez ceny', '/x/', array() ) ) );

		self::assertTrue( $table->is_empty() );
		self::assertSame( array(), $table->columns );
	}
}
