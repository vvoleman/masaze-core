<?php

declare(strict_types=1);

namespace Vvoleman\Core\Tests\Unit;

use Vvoleman\Core\Domain\Faq\FaqItem;
use Vvoleman\Core\Domain\Faq\FaqList;
use Vvoleman\Core\Faq\FaqRepository;
use PHPUnit\Framework\TestCase;

final class FaqListTest extends TestCase {

	public function test_from_mixed_keeps_valid_rows_only(): void {
		$list = FaqList::from_mixed(
			array(
				array( 'question' => ' Otázka? ', 'answer' => ' Odpověď. ' ),
				array( 'question' => 'Bez odpovědi', 'answer' => '' ),
				array( 'question' => 5, 'answer' => 'Číslo' ),
				'nesmysl',
			)
		);

		self::assertSame( array( array( 'question' => 'Otázka?', 'answer' => 'Odpověď.' ) ), $list->to_array() );
		self::assertTrue( FaqList::from_mixed( 'nesmysl' )->is_empty() );
	}

	public function test_from_columns_pairs_by_position(): void {
		$list = FaqList::from_columns( array( 'A?', '', 'C?' ), array( 'a', 'b', 'c' ) );

		self::assertSame( array( 'A?', 'C?' ), array_map( static fn ( FaqItem $item ): string => $item->question, $list->items ) );
		self::assertTrue( FaqList::from_columns( 'A?', array( 'a' ) )->is_empty() );
	}

	public function test_is_capped_at_max_items(): void {
		$rows = array_map( static fn ( int $i ): FaqItem => new FaqItem( "Q{$i}?", "A{$i}" ), range( 1, FaqList::MAX_ITEMS + 5 ) );

		self::assertCount( FaqList::MAX_ITEMS, ( new FaqList( $rows ) )->items );
	}

	public function test_merge_keeps_first_answer_for_same_question(): void {
		$product  = new FaqList( array( new FaqItem( 'Jak dlouho poukaz platí?', 'U tohoto produktu 6 měsíců.' ) ) );
		$category = new FaqList(
			array(
				new FaqItem( '  JAK DLOUHO poukaz platí? ', '12 měsíců.' ),
				new FaqItem( 'Musí se poukaz tisknout?', 'Ano.' ),
			)
		);

		self::assertSame(
			array(
				array( 'question' => 'Jak dlouho poukaz platí?', 'answer' => 'U tohoto produktu 6 měsíců.' ),
				array( 'question' => 'Musí se poukaz tisknout?', 'answer' => 'Ano.' ),
			),
			$product->merge( $category )->to_array()
		);
	}

	public function test_placeholders_are_replaced_and_unknown_kept(): void {
		$list = new FaqList( array( new FaqItem( 'Platnost {validity}?', '{validity} od zaplacení, volejte {phone}, {neznamy}.' ) ) );

		self::assertSame(
			array( array( 'question' => 'Platnost 12 měsíců?', 'answer' => '12 měsíců od zaplacení, volejte 725 281 398, {neznamy}.' ) ),
			$list->with_placeholders( array( 'validity' => '12 měsíců', 'phone' => '725 281 398' ) )->to_array()
		);
	}

	public function test_sanitize_strips_markup_from_question_and_disallowed_tags_from_answer(): void {
		$list = FaqRepository::sanitize(
			new FaqList( array( new FaqItem( '<b>Otázka</b>?', 'Text <strong>tučně</strong><script>alert(1)</script> <a href="/x">odkaz</a>' ) ) )
		);

		self::assertSame(
			array( array( 'question' => 'Otázka?', 'answer' => 'Text <strong>tučně</strong>alert(1) <a href="/x">odkaz</a>' ) ),
			$list->to_array()
		);
	}

	public function test_sanitize_drops_items_left_empty(): void {
		self::assertTrue( FaqRepository::sanitize( new FaqList( array( new FaqItem( '<br>', 'x' ) ) ) )->is_empty() );
	}
}
