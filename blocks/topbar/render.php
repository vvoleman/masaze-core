<?php
/**
 * Horní lišta s kontakty.
 *
 * @package AnnaLou\Core
 */

declare(strict_types=1);

use function AnnaLou\Core\site_info;

defined( 'ABSPATH' ) || exit;

$annalou_core_info = site_info();

$annalou_core_left = implode( ' · ', array_filter( array( $annalou_core_info->get( 'address' ), $annalou_core_info->get( 'hours_short' ) ) ) );
$annalou_core_tel  = $annalou_core_info->get( 'phone_href' );
$annalou_core_note = $annalou_core_info->get( 'booking_note' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'annalou-topbar alignfull' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<div class="annalou-topbar__inner">
		<span><?php echo esc_html( $annalou_core_left ); ?></span>
		<span>
			<?php if ( '' !== $annalou_core_tel ) : ?>
				<a href="<?php echo esc_url( $annalou_core_tel ); ?>"><?php echo esc_html( $annalou_core_info->get( 'phone' ) ); ?></a>
			<?php endif; ?>
			<?php if ( '' !== $annalou_core_note ) : ?>
				<span aria-hidden="true">·</span> <span class="annalou-topbar__note"><?php echo esc_html( $annalou_core_note ); ?></span>
			<?php endif; ?>
		</span>
	</div>
</div>
