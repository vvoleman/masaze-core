<?php
/**
 * Opakovač častých dotazů v administraci (kategorie produktů i produkt).
 *
 * @package AnnaLou\Core
 *
 * @var array{items: list<\AnnaLou\Core\Domain\Faq\FaqItem>, label: string, field: string, hide_field: string, hide_category: bool|null, max: int} $annalou_core_faq
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$annalou_core_row = static function ( string $field, string $question, string $answer ): void {
	?>
	<li class="annalou-faq-editor__row">
		<p>
			<label>
				<?php esc_html_e( 'Otázka', 'annalou-core' ); ?>
				<input type="text" class="widefat" name="<?php echo esc_attr( $field ); ?>[question][]" value="<?php echo esc_attr( $question ); ?>" maxlength="200" />
			</label>
		</p>
		<p>
			<label>
				<?php esc_html_e( 'Odpověď', 'annalou-core' ); ?>
				<textarea class="widefat" name="<?php echo esc_attr( $field ); ?>[answer][]" rows="3"><?php echo esc_textarea( $answer ); ?></textarea>
			</label>
		</p>
		<p class="annalou-faq-editor__actions">
			<button type="button" class="button-link" data-faq-action="up"><?php esc_html_e( 'Posunout výš', 'annalou-core' ); ?></button>
			<button type="button" class="button-link" data-faq-action="down"><?php esc_html_e( 'Posunout níž', 'annalou-core' ); ?></button>
			<button type="button" class="button-link button-link-delete" data-faq-action="remove"><?php esc_html_e( 'Odebrat', 'annalou-core' ); ?></button>
		</p>
	</li>
	<?php
};
?>
<div class="annalou-faq-editor" data-max="<?php echo (int) $annalou_core_faq['max']; ?>">
	<?php if ( '' !== $annalou_core_faq['label'] ) : ?>
		<label><?php echo esc_html( $annalou_core_faq['label'] ); ?></label>
	<?php endif; ?>
	<ol class="annalou-faq-editor__list">
		<?php
		foreach ( $annalou_core_faq['items'] as $annalou_core_item ) {
			$annalou_core_row( $annalou_core_faq['field'], $annalou_core_item->question, $annalou_core_item->answer );
		}
		?>
	</ol>
	<template class="annalou-faq-editor__template">
		<?php $annalou_core_row( $annalou_core_faq['field'], '', '' ); ?>
	</template>
	<p><button type="button" class="button" data-faq-action="add"><?php esc_html_e( 'Přidat otázku', 'annalou-core' ); ?></button></p>
	<?php if ( null !== $annalou_core_faq['hide_category'] ) : ?>
		<p>
			<label>
				<input type="checkbox" name="<?php echo esc_attr( $annalou_core_faq['hide_field'] ); ?>" value="1" <?php checked( $annalou_core_faq['hide_category'] ); ?> />
				<?php esc_html_e( 'Nezobrazovat časté dotazy z kategorie produktu', 'annalou-core' ); ?>
			</label>
		</p>
	<?php endif; ?>
	<p class="description">
		<?php
		printf(
			/* translators: 1: značka telefonu, 2: značka platnosti poukazu. */
			esc_html__( 'Na detailu produktu se ukážou nejdřív dotazy produktu, pak dotazy jeho kategorií. Odpověď smí obsahovat odkazy a tučné písmo. Značky: %1$s telefon salonu, %2$s platnost poukazu.', 'annalou-core' ),
			'<code>{phone}</code>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- pevný text.
			'<code>{validity}</code>' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- pevný text.
		);
		?>
	</p>
</div>
