<?php
/**
 * Otevírací doba.
 *
 * @package Vvoleman\Core
 *
 * @var array<string, mixed> $attributes
 */

declare(strict_types=1);

use function Vvoleman\Core\site_info;

defined( 'ABSPATH' ) || exit;

$vvoleman_core_info = site_info();

$vvoleman_core_rows = $vvoleman_core_info->hours;
if ( $vvoleman_core_rows->is_empty() ) {
	return;
}
$vvoleman_core_layout = ( $attributes['layout'] ?? 'lines' ) === 'table' ? 'table' : 'lines';
$vvoleman_core_note   = ! empty( $attributes['showNote'] ) ? $vvoleman_core_info->get( 'booking_note' ) : '';
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'vc-hours is-layout-' . $vvoleman_core_layout ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<?php if ( 'table' === $vvoleman_core_layout ) : ?>
		<table>
			<?php foreach ( $vvoleman_core_rows as $vvoleman_core_row ) : ?>
				<tr><th scope="row"><?php echo esc_html( $vvoleman_core_row->days ); ?></th><td><?php echo esc_html( $vvoleman_core_row->time ); ?></td></tr>
			<?php endforeach; ?>
		</table>
	<?php else : ?>
		<?php foreach ( $vvoleman_core_rows as $vvoleman_core_row ) : ?>
			<p><?php echo esc_html( $vvoleman_core_row->label() ); ?></p>
		<?php endforeach; ?>
	<?php endif; ?>
	<?php if ( '' !== $vvoleman_core_note ) : ?>
		<p class="vc-hours__note"><?php echo esc_html( $vvoleman_core_note ); ?></p>
	<?php endif; ?>
</div>
