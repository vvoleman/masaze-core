<?php
/**
 * Délky a ceny jedné masáže z variant produktu v kontextu (šablona produktu, detail produktu).
 *
 * @package AnnaLou\Core
 *
 * @var WP_Block $block
 */

declare(strict_types=1);

use function AnnaLou\Core\service_prices;

defined( 'ABSPATH' ) || exit;

$annalou_core_service = service_prices()->for_product( (int) ( $block->context['postId'] ?? get_the_ID() ) );
if ( null === $annalou_core_service || $annalou_core_service->is_empty() ) {
	return;
}
?>
<ul <?php echo get_block_wrapper_attributes( array( 'class' => 'annalou-prices' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<?php foreach ( $annalou_core_service->prices as $annalou_core_price ) : ?>
		<li>
			<?php if ( '' !== $annalou_core_price->label ) : ?>
				<span class="annalou-prices__label"><?php echo esc_html( $annalou_core_price->label ); ?></span>
			<?php endif; ?>
			<span class="annalou-prices__amount"><?php echo wp_kses_post( wc_price( $annalou_core_price->amount ) ); ?></span>
		</li>
	<?php endforeach; ?>
</ul>
