<?php
/**
 * Ceník z produktů: masáže v řádcích, délky ve sloupcích.
 *
 * @package Vvoleman\Core
 *
 * @var array<string, mixed> $attributes
 */

declare(strict_types=1);

use Vvoleman\Core\Domain\Pricing\PriceTable;

use function Vvoleman\Core\service_prices;

defined( 'ABSPATH' ) || exit;

$vvoleman_core_table = new PriceTable( service_prices()->in_category( (string) ( $attributes['category'] ?? '' ) ) );
if ( $vvoleman_core_table->is_empty() ) {
	return;
}

$vvoleman_core_link   = (bool) ( $attributes['linkToProduct'] ?? true );
$vvoleman_core_amount = static fn ( float $amount ): string => number_format( $amount, wc_get_price_decimals(), wc_get_price_decimal_separator(), wc_get_price_thousand_separator() );
?>
<figure <?php echo get_block_wrapper_attributes( array( 'class' => 'wp-block-table is-style-pricelist' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<table>
		<thead>
			<tr>
				<th scope="col"><?php esc_html_e( 'Service', 'vvoleman-core' ); ?></th>
				<?php foreach ( $vvoleman_core_table->columns as $vvoleman_core_column ) : ?>
					<th scope="col"><?php echo esc_html( '' === $vvoleman_core_column ? __( 'Price', 'vvoleman-core' ) : $vvoleman_core_column ); ?></th>
				<?php endforeach; ?>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $vvoleman_core_table->rows as $vvoleman_core_row ) : ?>
				<tr>
					<th scope="row">
						<?php if ( $vvoleman_core_link ) : ?>
							<a href="<?php echo esc_url( $vvoleman_core_row->url ); ?>"><?php echo esc_html( $vvoleman_core_row->name ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $vvoleman_core_row->name ); ?>
						<?php endif; ?>
					</th>
					<?php foreach ( $vvoleman_core_table->columns as $vvoleman_core_column ) : ?>
						<?php $vvoleman_core_value = $vvoleman_core_row->amount_for( $vvoleman_core_column ); ?>
						<td><?php echo esc_html( null === $vvoleman_core_value ? '—' : $vvoleman_core_amount( $vvoleman_core_value ) ); ?></td>
					<?php endforeach; ?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<figcaption class="wp-element-caption">
		<?php
		/* translators: %s: měna obchodu, např. Kč. */
		echo esc_html( sprintf( __( 'Prices in %s per session.', 'vvoleman-core' ), html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES ) ) );
		?>
	</figcaption>
</figure>
