<?php
/**
 * Časté dotazy k produktu: nadpis s telefonem vlevo, rozbalovací odpovědi vpravo.
 *
 * @package Vvoleman\Core
 *
 * @var WP_Block $block Instance bloku.
 */

declare(strict_types=1);

use Vvoleman\Core\Faq\FaqRepository;

use function Vvoleman\Core\product_faq;
use function Vvoleman\Core\site_info;

defined( 'ABSPATH' ) || exit;

$vvoleman_core_product_id = (int) ( $block->context['postId'] ?? get_the_ID() );
if ( $vvoleman_core_product_id <= 0 || 'product' !== get_post_type( $vvoleman_core_product_id ) ) {
	return;
}

$vvoleman_core_faq = product_faq( $vvoleman_core_product_id );
if ( $vvoleman_core_faq->is_empty() ) {
	return;
}

$vvoleman_core_info   = site_info();
$vvoleman_core_tel    = $vvoleman_core_info->get( 'phone_href' );
$vvoleman_core_answer = FaqRepository::ANSWER_HTML + array( 'p' => array() );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'vc-faq' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<div class="vc-faq__intro">
		<h2 class="wp-block-heading vc-faq__title"><?php echo wp_kses( __( 'Frequently asked <strong>questions</strong>', 'vvoleman-core' ), array( 'strong' => array() ) ); ?></h2>
		<?php if ( '' !== $vvoleman_core_tel ) : ?>
			<p class="vc-faq__lead"><?php esc_html_e( 'Didn\'t find your answer? Give us a call.', 'vvoleman-core' ); ?></p>
			<div class="wp-block-buttons">
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $vvoleman_core_tel ); ?>"><?php echo esc_html( $vvoleman_core_info->get( 'phone' ) ); ?></a></div>
			</div>
		<?php endif; ?>
	</div>
	<div class="vc-faq__list">
		<?php foreach ( $vvoleman_core_faq->items as $vvoleman_core_index => $vvoleman_core_item ) : ?>
			<details class="wp-block-details"<?php echo 0 === $vvoleman_core_index ? ' open' : ''; ?>>
				<summary><?php echo esc_html( $vvoleman_core_item->question ); ?></summary>
				<?php echo wp_kses( wpautop( $vvoleman_core_item->answer ), $vvoleman_core_answer ); ?>
			</details>
		<?php endforeach; ?>
	</div>
</section>
