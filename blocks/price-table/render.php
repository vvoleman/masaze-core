<?php
/**
 * Ceník z produktů: masáže v řádcích, délky ve sloupcích.
 *
 * @package AnnaLou\Core
 *
 * @var array<string, mixed> $attributes
 */

declare(strict_types=1);

use AnnaLou\Core\Domain\Pricing\PriceTable;

use function AnnaLou\Core\service_prices;

defined( 'ABSPATH' ) || exit;

$annalou_core_table = new PriceTable( service_prices()->in_category( (string) ( $attributes['category'] ?? '' ) ) );
if ( $annalou_core_table->is_empty() ) {
	return;
}

$annalou_core_link   = (bool) ( $attributes['linkToProduct'] ?? true );
$annalou_core_amount = static fn ( float $amount ): string => number_format( $amount, wc_get_price_decimals(), wc_get_price_decimal_separator(), wc_get_price_thousand_separator() );
?>
<figure <?php echo get_block_wrapper_attributes( array( 'class' => 'wp-block-table is-style-pricelist' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<table>
		<thead>
			<tr>
				<th scope="col"><?php esc_html_e( 'Masáž', 'annalou-core' ); ?></th>
				<?php foreach ( $annalou_core_table->columns as $annalou_core_column ) : ?>
					<th scope="col"><?php echo esc_html( '' === $annalou_core_column ? __( 'Cena', 'annalou-core' ) : $annalou_core_column ); ?></th>
				<?php endforeach; ?>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $annalou_core_table->rows as $annalou_core_row ) : ?>
				<tr>
					<th scope="row">
						<?php if ( $annalou_core_link ) : ?>
							<a href="<?php echo esc_url( $annalou_core_row->url ); ?>"><?php echo esc_html( $annalou_core_row->name ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $annalou_core_row->name ); ?>
						<?php endif; ?>
					</th>
					<?php foreach ( $annalou_core_table->columns as $annalou_core_column ) : ?>
						<?php $annalou_core_value = $annalou_core_row->amount_for( $annalou_core_column ); ?>
						<td><?php echo esc_html( null === $annalou_core_value ? '—' : $annalou_core_amount( $annalou_core_value ) ); ?></td>
					<?php endforeach; ?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<figcaption class="wp-element-caption">
		<?php
		/* translators: %s: měna obchodu, např. Kč. */
		echo esc_html( sprintf( __( 'Ceny v %s za jednu masáž.', 'annalou-core' ), html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES ) ) );
		?>
	</figcaption>
</figure>
