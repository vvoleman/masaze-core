<?php
/**
 * Nastavení → Údaje salonu (Settings API).
 *
 * @package AnnaLou\Core
 */

declare(strict_types=1);

namespace AnnaLou\Core\Admin;

use AnnaLou\Core\Contracts\Hookable;
use AnnaLou\Core\Contracts\SiteInfoProvider;
use AnnaLou\Core\Domain\Field;
use AnnaLou\Core\Domain\FieldType;
use AnnaLou\Core\Domain\Sanitizer;
use AnnaLou\Core\Domain\Schema;
use AnnaLou\Core\OptionSiteInfoRepository;

/**
 * Registrace option, stránka v administraci a pole formuláře.
 * Nonce a kontrolu oprávnění při ukládání řeší options.php (settings_fields).
 */
final readonly class SettingsPage implements Hookable {

	public const SLUG       = 'annalou-site';
	public const CAPABILITY = 'manage_options';
	private const GROUP     = 'annalou_site';
	private const SECTION   = 'annalou_site_main';

	public function __construct(
		private Schema $schema,
		private SiteInfoProvider $provider,
		private Sanitizer $sanitizer,
		private string $plugin_basename,
	) {}

	public static function url(): string {
		return admin_url( 'options-general.php?page=' . self::SLUG );
	}

	public function register(): void {
		add_action( 'init', $this->register_option( ... ) );
		add_action( 'admin_menu', $this->add_page( ... ) );
		add_action( 'admin_init', $this->add_fields( ... ) );
		add_filter( 'plugin_action_links_' . $this->plugin_basename, $this->action_links( ... ) );
	}

	private function register_option(): void {
		register_setting(
			self::GROUP,
			OptionSiteInfoRepository::OPTION,
			array(
				'type'              => 'object',
				'label'             => __( 'Údaje salonu', 'annalou-core' ),
				'sanitize_callback' => $this->sanitizer,
				'default'           => array(),
				'show_in_rest'      => array( 'schema' => $this->schema->rest_schema() ),
			)
		);
	}

	private function add_page(): void {
		add_options_page(
			__( 'Údaje salonu', 'annalou-core' ),
			__( 'Údaje salonu', 'annalou-core' ),
			self::CAPABILITY,
			self::SLUG,
			$this->render_page( ... )
		);
	}

	private function add_fields(): void {
		add_settings_section( self::SECTION, '', '__return_false', self::SLUG );
		foreach ( $this->schema->fields() as $field ) {
			add_settings_field(
				'annalou_site_' . $field->key,
				esc_html( $field->label ),
				fn() => $this->render_field( $field ),
				self::SLUG,
				self::SECTION,
				array( 'label_for' => 'annalou_site_' . $field->key )
			);
		}
	}

	/**
	 * Odkaz „Nastavení“ v seznamu pluginů.
	 *
	 * @param array<int|string, string> $links Odkazy.
	 * @return array<int|string, string>
	 */
	private function action_links( array $links ): array {
		array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( self::url() ), esc_html__( 'Nastavení', 'annalou-core' ) ) );
		return $links;
	}

	private function render_page(): void {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Údaje salonu', 'annalou-core' ); ?></h1>
			<p><?php esc_html_e( 'Kontakty a otevírací doba se odsud propíšou do hlavičky, patičky, stránky Kontakt a do WooCommerce (adresa obchodu, patička e-mailů).', 'annalou-core' ); ?></p>
			<form action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>" method="post">
				<?php
				settings_fields( self::GROUP );
				do_settings_sections( self::SLUG );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	private function render_field( Field $field ): void {
		$id   = 'annalou_site_' . $field->key;
		$name = OptionSiteInfoRepository::OPTION . '[' . $field->key . ']';
		$info = $this->provider->current();

		if ( FieldType::Hours === $field->type ) {
			printf(
				'<textarea id="%1$s" name="%2$s" rows="4" class="large-text code">%3$s</textarea>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_textarea( $info->hours->to_text() )
			);
		} else {
			printf(
				'<input id="%1$s" name="%2$s" type="%3$s" value="%4$s" class="regular-text">',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $field->type->value ),
				esc_attr( $info->raw( $field->key ) )
			);
		}

		if ( '' !== $field->help ) {
			printf( '<p class="description">%s</p>', esc_html( $field->help ) );
		}
	}
}
