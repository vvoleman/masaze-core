<?php
/**
 * Kontaktní údaje.
 *
 * @package AnnaLou\Core
 *
 * @var array<string, mixed> $attributes
 */

declare(strict_types=1);

use function AnnaLou\Core\site_info;

defined( 'ABSPATH' ) || exit;

$annalou_core_info = site_info();

$annalou_core_detailed = ( $attributes['layout'] ?? 'compact' ) === 'detailed';
$annalou_core_tel      = $annalou_core_info->get( 'phone_href' );
$annalou_core_mail     = $annalou_core_info->get( 'email' );
$annalou_core_note     = $annalou_core_info->get( 'address_note' );
$annalou_core_wrapper  = get_block_wrapper_attributes( array( 'class' => 'annalou-contact is-layout-' . ( $annalou_core_detailed ? 'detailed' : 'compact' ) ) );
?>
<?php if ( ! $annalou_core_detailed ) : ?>
<div <?php echo $annalou_core_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<p class="annalou-contact__address">
		<?php echo esc_html( $annalou_core_info->get( 'address' ) ); ?>
		<?php if ( '' !== $annalou_core_note ) : ?>
			<br><?php echo esc_html( $annalou_core_note ); ?>
		<?php endif; ?>
	</p>
	<?php if ( '' !== $annalou_core_tel ) : ?>
		<p class="annalou-contact__phone"><a href="<?php echo esc_url( $annalou_core_tel ); ?>"><?php echo esc_html( $annalou_core_info->get( 'phone' ) ); ?></a></p>
	<?php endif; ?>
	<?php if ( '' !== $annalou_core_mail ) : ?>
		<p class="annalou-contact__email"><a href="<?php echo esc_url( 'mailto:' . $annalou_core_mail ); ?>"><?php echo esc_html( $annalou_core_mail ); ?></a></p>
	<?php endif; ?>
</div>
<?php else : ?>
<div <?php echo $annalou_core_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<div class="annalou-contact__item">
		<span class="annalou-tag"><?php esc_html_e( 'Adresa', 'annalou-core' ); ?></span>
		<p class="annalou-contact__lead"><?php echo nl2br( esc_html( $annalou_core_info->get( 'address_full' ) ) ); ?></p>
		<?php if ( '' !== $annalou_core_note ) : ?>
			<p class="annalou-contact__muted"><?php echo esc_html( $annalou_core_note ); ?></p>
		<?php endif; ?>
	</div>
	<div class="annalou-contact__item">
		<span class="annalou-tag"><?php esc_html_e( 'Telefon a e-mail', 'annalou-core' ); ?></span>
		<p>
			<?php if ( '' !== $annalou_core_tel ) : ?>
				<a class="annalou-contact__phone-big" href="<?php echo esc_url( $annalou_core_tel ); ?>"><?php echo esc_html( $annalou_core_info->get( 'phone' ) ); ?></a><br>
			<?php endif; ?>
			<?php if ( '' !== $annalou_core_mail ) : ?>
				<a href="<?php echo esc_url( 'mailto:' . $annalou_core_mail ); ?>"><?php echo esc_html( $annalou_core_mail ); ?></a>
			<?php endif; ?>
		</p>
		<?php if ( '' !== $annalou_core_info->get( 'phone_note' ) ) : ?>
			<p class="annalou-contact__muted has-small-font-size"><?php echo esc_html( $annalou_core_info->get( 'phone_note' ) ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( ! $annalou_core_info->hours->is_empty() ) : ?>
		<div class="annalou-contact__item">
			<span class="annalou-tag"><?php esc_html_e( 'Otevírací doba', 'annalou-core' ); ?></span>
			<table class="annalou-contact__hours">
				<?php foreach ( $annalou_core_info->hours as $annalou_core_row ) : ?>
					<tr><th scope="row"><?php echo esc_html( $annalou_core_row->days ); ?></th><td><?php echo esc_html( $annalou_core_row->time ); ?></td></tr>
				<?php endforeach; ?>
			</table>
		</div>
	<?php endif; ?>
	<div class="annalou-contact__actions">
		<?php if ( '' !== $annalou_core_info->get( 'booking_url' ) ) : ?>
			<a class="annalou-btn" href="<?php echo esc_url( $annalou_core_info->get( 'booking_url' ) ); ?>"><?php esc_html_e( 'Rezervovat online', 'annalou-core' ); ?></a>
		<?php endif; ?>
		<a class="annalou-btn is-outline" href="<?php echo esc_url( $annalou_core_info->get( 'map_url' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Navigovat', 'annalou-core' ); ?></a>
	</div>
	<?php
	$annalou_core_operator = implode( ', ', array_filter( array( $annalou_core_info->get( 'operator' ), '' !== $annalou_core_info->get( 'ico' ) ? 'IČO ' . $annalou_core_info->get( 'ico' ) : '' ) ) );
	if ( '' !== $annalou_core_operator ) :
		?>
		<p class="annalou-contact__operator"><?php echo esc_html( sprintf( /* translators: %s: jméno a IČO */ __( 'Provozovatel: %s', 'annalou-core' ), $annalou_core_operator ) ); ?></p>
	<?php endif; ?>
</div>
<?php endif; ?>
