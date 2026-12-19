<?php
/**
 * Kontaktní údaje.
 *
 * @package Vvoleman\Core
 *
 * @var array<string, mixed> $attributes
 */

declare(strict_types=1);

use function Vvoleman\Core\site_info;

defined( 'ABSPATH' ) || exit;

$vvoleman_core_info = site_info();

$vvoleman_core_detailed = ( $attributes['layout'] ?? 'compact' ) === 'detailed';
$vvoleman_core_tel      = $vvoleman_core_info->get( 'phone_href' );
$vvoleman_core_mail     = $vvoleman_core_info->get( 'email' );
$vvoleman_core_note     = $vvoleman_core_info->get( 'address_note' );
$vvoleman_core_wrapper  = get_block_wrapper_attributes( array( 'class' => 'vc-contact is-layout-' . ( $vvoleman_core_detailed ? 'detailed' : 'compact' ) ) );
?>
<?php if ( ! $vvoleman_core_detailed ) : ?>
<div <?php echo $vvoleman_core_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<p class="vc-contact__address">
		<?php echo esc_html( $vvoleman_core_info->get( 'address' ) ); ?>
		<?php if ( '' !== $vvoleman_core_note ) : ?>
			<br><?php echo esc_html( $vvoleman_core_note ); ?>
		<?php endif; ?>
	</p>
	<?php if ( '' !== $vvoleman_core_tel ) : ?>
		<p class="vc-contact__phone"><a href="<?php echo esc_url( $vvoleman_core_tel ); ?>"><?php echo esc_html( $vvoleman_core_info->get( 'phone' ) ); ?></a></p>
	<?php endif; ?>
	<?php if ( '' !== $vvoleman_core_mail ) : ?>
		<p class="vc-contact__email"><a href="<?php echo esc_url( 'mailto:' . $vvoleman_core_mail ); ?>"><?php echo esc_html( $vvoleman_core_mail ); ?></a></p>
	<?php endif; ?>
</div>
<?php else : ?>
<div <?php echo $vvoleman_core_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<div class="vc-contact__item">
		<span class="vc-contact__label"><?php esc_html_e( 'Address', 'vvoleman-core' ); ?></span>
		<p class="vc-contact__lead"><?php echo nl2br( esc_html( $vvoleman_core_info->get( 'address_full' ) ) ); ?></p>
		<?php if ( '' !== $vvoleman_core_note ) : ?>
			<p class="vc-contact__muted"><?php echo esc_html( $vvoleman_core_note ); ?></p>
		<?php endif; ?>
	</div>
	<div class="vc-contact__item">
		<span class="vc-contact__label"><?php esc_html_e( 'Phone and email', 'vvoleman-core' ); ?></span>
		<p>
			<?php if ( '' !== $vvoleman_core_tel ) : ?>
				<a class="vc-contact__phone-big" href="<?php echo esc_url( $vvoleman_core_tel ); ?>"><?php echo esc_html( $vvoleman_core_info->get( 'phone' ) ); ?></a><br>
			<?php endif; ?>
			<?php if ( '' !== $vvoleman_core_mail ) : ?>
				<a href="<?php echo esc_url( 'mailto:' . $vvoleman_core_mail ); ?>"><?php echo esc_html( $vvoleman_core_mail ); ?></a>
			<?php endif; ?>
		</p>
		<?php if ( '' !== $vvoleman_core_info->get( 'phone_note' ) ) : ?>
			<p class="vc-contact__muted has-small-font-size"><?php echo esc_html( $vvoleman_core_info->get( 'phone_note' ) ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( ! $vvoleman_core_info->hours->is_empty() ) : ?>
		<div class="vc-contact__item">
			<span class="vc-contact__label"><?php esc_html_e( 'Opening hours', 'vvoleman-core' ); ?></span>
			<table class="vc-contact__hours">
				<?php foreach ( $vvoleman_core_info->hours as $vvoleman_core_row ) : ?>
					<tr><th scope="row"><?php echo esc_html( $vvoleman_core_row->days ); ?></th><td><?php echo esc_html( $vvoleman_core_row->time ); ?></td></tr>
				<?php endforeach; ?>
			</table>
		</div>
	<?php endif; ?>
	<div class="vc-contact__actions">
		<?php if ( '' !== $vvoleman_core_info->get( 'booking_url' ) ) : ?>
			<a class="vc-contact__button" href="<?php echo esc_url( $vvoleman_core_info->get( 'booking_url' ) ); ?>"><?php esc_html_e( 'Book online', 'vvoleman-core' ); ?></a>
		<?php endif; ?>
		<a class="vc-contact__button is-outline" href="<?php echo esc_url( $vvoleman_core_info->get( 'map_url' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Directions', 'vvoleman-core' ); ?></a>
	</div>
	<?php
	$vvoleman_core_operator = implode( ', ', array_filter( array( $vvoleman_core_info->get( 'operator' ), '' !== $vvoleman_core_info->get( 'ico' ) ? 'IČO ' . $vvoleman_core_info->get( 'ico' ) : '' ) ) );
	if ( '' !== $vvoleman_core_operator ) :
		?>
		<p class="vc-contact__operator"><?php echo esc_html( sprintf( /* translators: %s: jméno a IČO */ __( 'Operator: %s', 'vvoleman-core' ), $vvoleman_core_operator ) ); ?></p>
	<?php endif; ?>
</div>
<?php endif; ?>
