<?php
/**
 * Délky a ceny jedné masáže z variant produktu v kontextu (šablona produktu, detail produktu).
 *
 * @package Vvoleman\Core
 *
 * @var WP_Block $block
 */

declare(strict_types=1);

use function Vvoleman\Core\service_prices;

defined( 'ABSPATH' ) || exit;

$vvoleman_core_service = service_prices()->for_product( (int) ( $block->context['postId'] ?? get_the_ID() ) );
if ( null === $vvoleman_core_service || $vvoleman_core_service->is_empty() ) {
	return;
}
?>
<ul <?php echo get_block_wrapper_attributes( array( 'class' => 'vc-prices' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<?php foreach ( $vvoleman_core_service->prices as $vvoleman_core_price ) : ?>
		<li>
			<?php if ( '' !== $vvoleman_core_price->label ) : ?>
				<span class="vc-prices__label"><?php echo esc_html( $vvoleman_core_price->label ); ?></span>
			<?php endif; ?>
			<span class="vc-prices__amount"><?php echo wp_kses_post( wc_price( $vvoleman_core_price->amount ) ); ?></span>
		</li>
	<?php endforeach; ?>
</ul>
