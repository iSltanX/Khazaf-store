<?php
/**
 * The "About Khazaf" screen under Appearance: what the theme is, who made it
 * and where to read more. Loaded from functions.php in the admin only.
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'khazaf_store_add_about_page' ) ) :
	/**
	 * Adds "About Khazaf" to the Appearance menu.
	 *
	 * @return void
	 */
	function khazaf_store_add_about_page() {
		add_theme_page(
			__( 'About Khazaf', 'khazaf-store' ),
			__( 'About Khazaf', 'khazaf-store' ),
			'edit_theme_options',
			'khazaf-about',
			'khazaf_store_render_about_page'
		);
	}
endif;
add_action( 'admin_menu', 'khazaf_store_add_about_page' );

if ( ! function_exists( 'khazaf_store_render_about_page' ) ) :
	/**
	 * Prints the "About Khazaf" screen with the admin's own markup and styles.
	 *
	 * @return void
	 */
	function khazaf_store_render_about_page() {
		$links = array(
			'https://bysltan.com/themes/khazaf' => __( 'Khazaf Store page', 'khazaf-store' ),
			'https://bysltan.com/'             => __( "Sultan's website", 'khazaf-store' ),
			'https://github.com/iSltanX'       => __( 'Sultan on GitHub', 'khazaf-store' ),
		);
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'About Khazaf', 'khazaf-store' ); ?></h1>

			<p><?php esc_html_e( 'Khazaf Store is a block theme for WooCommerce stores, designed Arabic-first with full right-to-left support. Every number a shopper sees comes from your store.', 'khazaf-store' ); ?></p>

			<p>
				<?php
				printf(
					/* translators: %s: Theme version number. */
					esc_html__( 'Version %s', 'khazaf-store' ),
					esc_html( wp_get_theme( get_template() )->get( 'Version' ) )
				);
				?>
			</p>

			<p>
				<?php
				printf(
					/* translators: %s: Theme author name, linked to the author's website. */
					esc_html__( 'Designed and developed by %s', 'khazaf-store' ),
					'<a href="' . esc_url( 'https://bysltan.com/themes' ) . '">' . esc_html__( 'Sultan', 'khazaf-store' ) . '</a>'
				);
				?>
			</p>

			<ul>
				<?php foreach ( $links as $url => $label ) : ?>
					<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	}
endif;
