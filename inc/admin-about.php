<?php
/**
 * The "About Mizan" screen under Appearance: what the theme is, who made it
 * and where to read more. Loaded from functions.php in the admin only.
 *
 * @package mizan-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mizan_store_add_about_page' ) ) :
	/**
	 * Adds "About Mizan" to the Appearance menu.
	 *
	 * @return void
	 */
	function mizan_store_add_about_page() {
		add_theme_page(
			__( 'About Mizan', 'mizan-store' ),
			__( 'About Mizan', 'mizan-store' ),
			'edit_theme_options',
			'mizan-about',
			'mizan_store_render_about_page'
		);
	}
endif;
add_action( 'admin_menu', 'mizan_store_add_about_page' );

if ( ! function_exists( 'mizan_store_render_about_page' ) ) :
	/**
	 * Prints the "About Mizan" screen with the admin's own markup and styles.
	 *
	 * @return void
	 */
	function mizan_store_render_about_page() {
		$links = array(
			'https://bysltan.com/themes/mizan' => __( 'Mizan Store page', 'mizan-store' ),
			'https://bysltan.com/'             => __( "Sultan's website", 'mizan-store' ),
			'https://github.com/iSltanX'       => __( 'Sultan on GitHub', 'mizan-store' ),
		);
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'About Mizan', 'mizan-store' ); ?></h1>

			<p><?php esc_html_e( 'Mizan Store is a calm, honest block theme for WooCommerce stores, designed Arabic-first with full right-to-left support.', 'mizan-store' ); ?></p>

			<p>
				<?php
				printf(
					/* translators: %s: Theme version number. */
					esc_html__( 'Version %s', 'mizan-store' ),
					esc_html( wp_get_theme( get_template() )->get( 'Version' ) )
				);
				?>
			</p>

			<p>
				<?php
				printf(
					/* translators: %s: Theme author name, linked to the author's website. */
					esc_html__( 'Designed and developed by %s', 'mizan-store' ),
					'<a href="' . esc_url( 'https://bysltan.com/themes' ) . '">' . esc_html__( 'Sultan', 'mizan-store' ) . '</a>'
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
