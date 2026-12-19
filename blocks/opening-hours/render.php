<?php
/**
 * Otevírací doba.
 *
 * @package AnnaLou\Core
 *
 * @var array<string, mixed> $attributes
 */

declare(strict_types=1);

use function AnnaLou\Core\site_info;

defined( 'ABSPATH' ) || exit;

$annalou_core_info = site_info();

$annalou_core_rows = $annalou_core_info->hours;
if ( $annalou_core_rows->is_empty() ) {
	return;
}
$annalou_core_layout = ( $attributes['layout'] ?? 'lines' ) === 'table' ? 'table' : 'lines';
$annalou_core_note   = ! empty( $attributes['showNote'] ) ? $annalou_core_info->get( 'booking_note' ) : '';
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'annalou-hours is-layout-' . $annalou_core_layout ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<?php if ( 'table' === $annalou_core_layout ) : ?>
		<table>
			<?php foreach ( $annalou_core_rows as $annalou_core_row ) : ?>
				<tr><th scope="row"><?php echo esc_html( $annalou_core_row->days ); ?></th><td><?php echo esc_html( $annalou_core_row->time ); ?></td></tr>
			<?php endforeach; ?>
		</table>
	<?php else : ?>
		<?php foreach ( $annalou_core_rows as $annalou_core_row ) : ?>
			<p><?php echo esc_html( $annalou_core_row->label() ); ?></p>
		<?php endforeach; ?>
	<?php endif; ?>
	<?php if ( '' !== $annalou_core_note ) : ?>
		<p class="annalou-hours__note"><?php echo esc_html( $annalou_core_note ); ?></p>
	<?php endif; ?>
</div>
