<?php
/**
 * Opakovač častých dotazů v administraci (kategorie produktů i produkt).
 *
 * @package Vvoleman\Core
 *
 * @var array{items: list<\Vvoleman\Core\Domain\Faq\FaqItem>, label: string, field: string, hide_field: string, hide_category: bool|null, max: int} $vvoleman_core_faq
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$vvoleman_core_row = static function ( string $field, string $question, string $answer ): void {
	?>
	<li class="vc-faq-editor__row">
		<p>
			<label>
				<?php esc_html_e( 'Question', 'vvoleman-core' ); ?>
				<input type="text" class="widefat" name="<?php echo esc_attr( $field ); ?>[question][]" value="<?php echo esc_attr( $question ); ?>" maxlength="200" />
			</label>
		</p>
		<p>
			<label>
				<?php esc_html_e( 'Answer', 'vvoleman-core' ); ?>
				<textarea class="widefat" name="<?php echo esc_attr( $field ); ?>[answer][]" rows="3"><?php echo esc_textarea( $answer ); ?></textarea>
			</label>
		</p>
		<p class="vc-faq-editor__actions">
			<button type="button" class="button-link" data-faq-action="up"><?php esc_html_e( 'Move up', 'vvoleman-core' ); ?></button>
			<button type="button" class="button-link" data-faq-action="down"><?php esc_html_e( 'Move down', 'vvoleman-core' ); ?></button>
			<button type="button" class="button-link button-link-delete" data-faq-action="remove"><?php esc_html_e( 'Remove', 'vvoleman-core' ); ?></button>
		</p>
	</li>
	<?php
};
?>
<div class="vc-faq-editor" data-max="<?php echo (int) $vvoleman_core_faq['max']; ?>">
	<?php if ( '' !== $vvoleman_core_faq['label'] ) : ?>
		<label><?php echo esc_html( $vvoleman_core_faq['label'] ); ?></label>
	<?php endif; ?>
	<ol class="vc-faq-editor__list">
		<?php
		foreach ( $vvoleman_core_faq['items'] as $vvoleman_core_item ) {
			$vvoleman_core_row( $vvoleman_core_faq['field'], $vvoleman_core_item->question, $vvoleman_core_item->answer );
		}
		?>
	</ol>
	<template class="vc-faq-editor__template">
		<?php $vvoleman_core_row( $vvoleman_core_faq['field'], '', '' ); ?>
	</template>
	<p><button type="button" class="button" data-faq-action="add"><?php esc_html_e( 'Add question', 'vvoleman-core' ); ?></button></p>
	<?php if ( null !== $vvoleman_core_faq['hide_category'] ) : ?>
		<p>
			<label>
				<input type="checkbox" name="<?php echo esc_attr( $vvoleman_core_faq['hide_field'] ); ?>" value="1" <?php checked( $vvoleman_core_faq['hide_category'] ); ?> />
				<?php esc_html_e( 'Hide FAQ from the product category', 'vvoleman-core' ); ?>
			</label>
		</p>
	<?php endif; ?>
	<p class="description">
		<?php
		printf(
			/* translators: 1: značka telefonu, 2: značka platnosti poukazu. */
			esc_html__( 'The product page shows the product\'s questions first, then those of its categories. Answers may contain links and bold text. Placeholders: %1$s phone, %2$s voucher validity.', 'vvoleman-core' ),
			'<code>{phone}</code>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- pevný text.
			'<code>{validity}</code>' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- pevný text.
		);
		?>
	</p>
</div>
