<?php
/**
 * Úprava častých dotazů v administraci: u kategorie produktů a v záložce produktu.
 *
 * @package Vvoleman\Core
 */

declare(strict_types=1);

namespace Vvoleman\Core\Admin;

use Vvoleman\Core\Contracts\Hookable;
use Vvoleman\Core\Domain\Faq\FaqList;
use Vvoleman\Core\Faq\FaqRepository;
use Vvoleman\Core\Faq\ProductFaq;
use WC_Product;
use WP_Term;

/**
 * Opakovač otázka/odpověď (views/faq-editor.php + assets/admin/faq-editor.js).
 * Ukládá se jen s platným vlastním nonce a s oprávněním k úpravě kategorie nebo produktu.
 */
final readonly class FaqEditor implements Hookable {

	private const FIELD        = 'vvoleman_core_faq';
	private const HIDE_FIELD   = 'vvoleman_core_faq_hide_category';
	private const NONCE_FIELD  = 'vvoleman_core_faq_nonce';
	private const NONCE_ACTION = 'vvoleman_core_faq_save';

	/**
	 * @param FaqRepository $repository Úložiště.
	 * @param string        $plugin_dir Složka pluginu (view).
	 * @param string        $plugin_url URL pluginu (skript a styl).
	 * @param string        $version    Verze pro cache busting.
	 */
	public function __construct(
		private FaqRepository $repository,
		private string $plugin_dir,
		private string $plugin_url,
		private string $version,
	) {}

	public function register(): void {
		$taxonomy = ProductFaq::TAXONOMY;
		add_action( "{$taxonomy}_add_form_fields", $this->render_add_term( ... ) );
		add_action( "{$taxonomy}_edit_form_fields", $this->render_edit_term( ... ) );
		add_action( "created_{$taxonomy}", $this->save_term( ... ) );
		add_action( "edited_{$taxonomy}", $this->save_term( ... ) );
		add_filter( 'woocommerce_product_data_tabs', $this->add_product_tab( ... ) );
		add_action( 'woocommerce_product_data_panels', $this->render_product_panel( ... ) );
		add_action( 'woocommerce_admin_process_product_object', $this->save_product( ... ) );
		add_action( 'admin_enqueue_scripts', $this->enqueue( ... ) );
	}

	private function render_add_term(): void {
		echo '<div class="form-field">';
		$this->render_editor( new FaqList(), __( 'FAQ', 'vvoleman-core' ) );
		echo '</div>';
	}

	private function render_edit_term( WP_Term $term ): void {
		echo '<tr class="form-field"><th scope="row">' . esc_html__( 'FAQ', 'vvoleman-core' ) . '</th><td>';
		$this->render_editor( $this->repository->for_term( $term->term_id ), '' );
		echo '</td></tr>';
	}

	private function save_term( int $term_id ): void {
		if ( ! $this->verified() || ! current_user_can( 'edit_term', $term_id ) ) {
			return;
		}
		$this->repository->save_term( $term_id, $this->submitted() );
	}

	/**
	 * @param array<string, array<string, mixed>> $tabs Záložky „Data produktu“.
	 * @return array<string, array<string, mixed>>
	 */
	private function add_product_tab( array $tabs ): array {
		$tabs['vvoleman_core_faq'] = array(
			'label'    => __( 'FAQ', 'vvoleman-core' ),
			'target'   => 'vvoleman_core_faq_panel',
			'class'    => array(),
			'priority' => 80,
		);
		return $tabs;
	}

	private function render_product_panel(): void {
		$product_id = (int) get_the_ID();
		echo '<div id="vvoleman_core_faq_panel" class="panel woocommerce_options_panel hidden"><div class="options_group vc-faq-panel">';
		$this->render_editor( $this->repository->for_product( $product_id ), '', $this->repository->hides_category( $product_id ) );
		echo '</div></div>';
	}

	private function save_product( WC_Product $product ): void {
		if ( ! $this->verified() || ! current_user_can( 'edit_post', $product->get_id() ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- ověřeno ve verified().
		$hide = isset( $_POST[ self::HIDE_FIELD ] );
		$this->repository->save_product( $product->get_id(), $this->submitted(), $hide );
	}

	/**
	 * @param string $hook Stránka administrace.
	 */
	private function enqueue( string $hook ): void {
		$screen      = get_current_screen();
		$is_category = null !== $screen && in_array( $hook, array( 'edit-tags.php', 'term.php' ), true ) && ProductFaq::TAXONOMY === $screen->taxonomy;
		$is_product  = null !== $screen && in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && 'product' === $screen->post_type;
		if ( ! $is_category && ! $is_product ) {
			return;
		}
		wp_enqueue_script( 'vvoleman-core-faq-editor', $this->plugin_url . 'assets/admin/faq-editor.js', array(), $this->version, array( 'in_footer' => true ) );
		wp_enqueue_style( 'vvoleman-core-faq-editor', $this->plugin_url . 'assets/admin/faq-editor.css', array(), $this->version );
	}

	/**
	 * @param FaqList   $faq           Uložené dotazy.
	 * @param string    $label         Nadpis nad editorem (prázdný = bez nadpisu).
	 * @param bool|null $hide_category Přepínač „Nezobrazovat dotazy z kategorie“ (null = jen u produktu).
	 */
	private function render_editor( FaqList $faq, string $label, ?bool $hide_category = null ): void {
		$vvoleman_core_faq = array(
			'items'         => $faq->items,
			'label'         => $label,
			'field'         => self::FIELD,
			'hide_field'    => self::HIDE_FIELD,
			'hide_category' => $hide_category,
			'max'           => FaqList::MAX_ITEMS,
		);
		wp_nonce_field( self::NONCE_ACTION, self::NONCE_FIELD );
		require $this->plugin_dir . '/views/faq-editor.php';
	}

	private function verified(): bool {
		$nonce = isset( $_POST[ self::NONCE_FIELD ] ) ? sanitize_text_field( wp_unslash( $_POST[ self::NONCE_FIELD ] ) ) : '';
		return false !== wp_verify_nonce( $nonce, self::NONCE_ACTION );
	}

	private function submitted(): FaqList {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nonce ověřen ve verified(), sanitizuje FaqRepository::sanitize().
		$raw = isset( $_POST[ self::FIELD ] ) && is_array( $_POST[ self::FIELD ] ) ? wp_unslash( $_POST[ self::FIELD ] ) : array();
		return FaqRepository::sanitize( FaqList::from_columns( $raw['question'] ?? null, $raw['answer'] ?? null ) );
	}
}
