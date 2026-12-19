<?php
/**
 * Časté dotazy k produktu: nadpis s telefonem vlevo, rozbalovací odpovědi vpravo.
 *
 * @package AnnaLou\Core
 *
 * @var WP_Block $block Instance bloku.
 */

declare(strict_types=1);

use AnnaLou\Core\Faq\FaqRepository;

use function AnnaLou\Core\product_faq;
use function AnnaLou\Core\site_info;

defined( 'ABSPATH' ) || exit;

$annalou_core_product_id = (int) ( $block->context['postId'] ?? get_the_ID() );
if ( $annalou_core_product_id <= 0 || 'product' !== get_post_type( $annalou_core_product_id ) ) {
	return;
}

$annalou_core_faq = product_faq( $annalou_core_product_id );
if ( $annalou_core_faq->is_empty() ) {
	return;
}

$annalou_core_info   = site_info();
$annalou_core_tel    = $annalou_core_info->get( 'phone_href' );
$annalou_core_answer = FaqRepository::ANSWER_HTML + array( 'p' => array() );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'annalou-faq' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<div class="annalou-faq__intro">
		<h2 class="wp-block-heading annalou-section-title"><?php echo wp_kses( __( 'Časté <strong>dotazy</strong>', 'annalou-core' ), array( 'strong' => array() ) ); ?></h2>
		<?php if ( '' !== $annalou_core_tel ) : ?>
			<p class="annalou-faq__lead"><?php esc_html_e( 'Nenašli jste odpověď? Zavolejte nám.', 'annalou-core' ); ?></p>
			<div class="wp-block-buttons">
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $annalou_core_tel ); ?>"><?php echo esc_html( $annalou_core_info->get( 'phone' ) ); ?></a></div>
			</div>
		<?php endif; ?>
	</div>
	<div class="annalou-faq__list">
		<?php foreach ( $annalou_core_faq->items as $annalou_core_index => $annalou_core_item ) : ?>
			<details class="wp-block-details"<?php echo 0 === $annalou_core_index ? ' open' : ''; ?>>
				<summary><?php echo esc_html( $annalou_core_item->question ); ?></summary>
				<?php echo wp_kses( wpautop( $annalou_core_item->answer ), $annalou_core_answer ); ?>
			</details>
		<?php endforeach; ?>
	</div>
</section>
