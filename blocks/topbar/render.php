<?php
/**
 * Horní lišta s kontakty.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

use function Vvoleman\Core\site_info;

defined( 'ABSPATH' ) || exit;

$vvoleman_core_info = site_info();

$vvoleman_core_left = array_filter( array( $vvoleman_core_info->get( 'address' ), $vvoleman_core_info->get( 'hours_short' ) ) );
$vvoleman_core_tel  = $vvoleman_core_info->get( 'phone_href' );
$vvoleman_core_note = $vvoleman_core_info->get( 'booking_note' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'vc-topbar alignfull' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<div class="vc-topbar__inner">
		<div class="vc-topbar__group">
			<?php foreach ( $vvoleman_core_left as $vvoleman_core_item ) : ?>
				<span><?php echo esc_html( $vvoleman_core_item ); ?></span>
			<?php endforeach; ?>
		</div>
		<div class="vc-topbar__group">
			<?php if ( '' !== $vvoleman_core_tel ) : ?>
				<a href="<?php echo esc_url( $vvoleman_core_tel ); ?>"><?php echo esc_html( $vvoleman_core_info->get( 'phone' ) ); ?></a>
			<?php endif; ?>
			<?php if ( '' !== $vvoleman_core_note ) : ?>
				<span class="vc-topbar__note"><?php echo esc_html( $vvoleman_core_note ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</div>
