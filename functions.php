<?php
/**
 * Khazaf Store functions and definitions.
 *
 * Presentation only: styles, block styles and the pattern category.
 * Store features (riyal symbol, free-shipping bar, dark-mode toggle…)
 * live in the optional Khazaf Tools plugin.
 *
 * @package khazaf-store
 * @author  Sultan <https://bysltan.com/themes>
 * @license GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'khazaf_store_setup' ) ) :
	/**
	 * Sets up theme support and the editor stylesheet.
	 *
	 * @return void
	 */
	function khazaf_store_setup() {
		add_editor_style( 'style.css' );
	}
endif;
add_action( 'after_setup_theme', 'khazaf_store_setup' );

if ( ! function_exists( 'khazaf_store_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet on the front end.
	 *
	 * @return void
	 */
	function khazaf_store_enqueue_styles() {
		wp_enqueue_style(
			'khazaf-store-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			wp_get_theme( get_template() )->get( 'Version' )
		);

		/*
		 * Number fields are drawn with the theme's digits first, then with the
		 * font of the page ("Number fields" in style.css). A stylesheet cannot
		 * name "the inherited font" inside a list of fonts, so the font chosen
		 * for the site in Styles is handed to it in a custom property.
		 */
		$body_font = wp_get_global_styles( array( 'typography', 'fontFamily' ) );

		if ( is_string( $body_font ) && '' !== trim( $body_font ) && ! preg_match( '/[;{}<>\\\\]/', $body_font ) ) {
			wp_add_inline_style( 'khazaf-store-style', ':root{--khazaf-store-body-font:' . wp_strip_all_tags( $body_font ) . '}' );
		}
	}
endif;
add_action( 'wp_enqueue_scripts', 'khazaf_store_enqueue_styles' );

if ( ! function_exists( 'khazaf_store_preload_fonts' ) ) :
	/**
	 * Preloads the theme's font files for the script of the site language, so
	 * the first paint already uses Cairo and Almarai instead of swapping them
	 * in a moment later and moving the text around (layout shift).
	 *
	 * The @font-face rules from theme.json are printed at the end of the head,
	 * so without this the browser finds the files only after every stylesheet.
	 * The Latin files carry digits and Latin text, so they load in every
	 * language; the Arabic files only for languages written in Arabic script.
	 *
	 * @param array $resources Resources to preload.
	 * @return array
	 */
	function khazaf_store_preload_fonts( $resources ) {
		$subsets       = array( 'latin' );
		$arabic_script = array( 'ar', 'ary', 'arq', 'azb', 'bal', 'ckb', 'fa', 'haz', 'ps', 'sd', 'skr', 'ug', 'ur' );

		if ( in_array( strtok( determine_locale(), '_' ), $arabic_script, true ) ) {
			array_unshift( $subsets, 'arabic' );
		}

		foreach ( $subsets as $subset ) {
			foreach ( array( 'cairo/cairo-%s.woff2', 'almarai/almarai-400-%s.woff2', 'almarai/almarai-700-%s.woff2' ) as $file ) {
				$resources[] = array(
					'href'        => get_parent_theme_file_uri( 'assets/fonts/' . sprintf( $file, $subset ) ),
					'as'          => 'font',
					'type'        => 'font/woff2',
					'crossorigin' => 'anonymous',
				);
			}
		}

		return $resources;
	}
endif;
add_filter( 'wp_preload_resources', 'khazaf_store_preload_fonts' );

if ( ! function_exists( 'khazaf_store_enqueue_block_styles' ) ) :
	/**
	 * Loads each block's stylesheet only on pages where that block appears,
	 * in the editor as well as on the front end.
	 *
	 * Files live in assets/css/blocks/ and are named after the block,
	 * with the slash replaced by a dash (core/heading → core-heading.css).
	 * A block that shares another block's file maps to that block's name.
	 *
	 * @return void
	 */
	function khazaf_store_enqueue_block_styles() {
		$blocks = array(
			'core/button'                            => 'core/button',
			'core/comments'                          => 'core/comments',
			'core/comments-pagination'               => 'core/query-pagination',
			'core/comments-title'                    => 'core/heading',
			'core/details'                           => 'core/details',
			'core/group'                             => 'core/group',
			'core/heading'                           => 'core/heading',
			'core/list'                              => 'core/list',
			'core/navigation'                        => 'core/navigation',
			'core/paragraph'                         => 'core/paragraph',
			'core/post-content'                      => 'core/post-content',
			'core/post-navigation-link'              => 'core/post-navigation-link',
			'core/post-terms'                        => 'core/post-terms',
			'core/query-pagination'                  => 'core/query-pagination',
			'core/search'                            => 'core/search',
			'core/separator'                         => 'core/separator',
			'core/site-title'                        => 'core/site-title',
			'core/table'                             => 'core/table',
			'woocommerce/cart'                       => 'woocommerce/cart',
			'woocommerce/checkout'                   => 'woocommerce/cart',
			'woocommerce/customer-account'           => 'woocommerce/customer-account',
			'woocommerce/mini-cart'                  => 'woocommerce/mini-cart',
			'woocommerce/order-confirmation-billing-address' => 'woocommerce/order-confirmation',
			'woocommerce/order-confirmation-shipping-address' => 'woocommerce/order-confirmation',
			'woocommerce/order-confirmation-status'  => 'woocommerce/order-confirmation',
			'woocommerce/order-confirmation-summary' => 'woocommerce/order-confirmation',
			'woocommerce/order-confirmation-totals'  => 'woocommerce/order-confirmation',
			'woocommerce/product-filter-chips'       => 'woocommerce/product-filter-chips',
			'woocommerce/product-filters'            => 'woocommerce/product-filters',
			'woocommerce/product-gallery'            => 'woocommerce/product-gallery',
			'woocommerce/product-reviews'            => 'woocommerce/product-reviews',
			'woocommerce/product-reviews-title'      => 'core/heading',
			'woocommerce/product-specifications'     => 'core/table',
		);

		$version = wp_get_theme( get_template() )->get( 'Version' );

		foreach ( $blocks as $block_name => $file_block ) {
			$slug = str_replace( '/', '-', $file_block );
			$file = 'assets/css/blocks/' . $slug . '.css';

			if ( ! file_exists( get_parent_theme_file_path( $file ) ) ) {
				continue;
			}

			wp_enqueue_block_style(
				$block_name,
				array(
					'handle' => 'khazaf-store-' . $slug,
					'src'    => get_parent_theme_file_uri( $file ),
					'path'   => get_parent_theme_file_path( $file ),
					'ver'    => $version,
				)
			);
		}
	}
endif;
add_action( 'init', 'khazaf_store_enqueue_block_styles' );

if ( ! function_exists( 'khazaf_store_mini_cart_part_area' ) ) :
	/**
	 * Files the Mini-Cart template part under WooCommerce's own "mini-cart"
	 * area, but only while WooCommerce is active.
	 *
	 * WooCommerce registers that area. Declared in theme.json, it made
	 * WordPress report an unsupported area on every editor load of a site
	 * without WooCommerce, so the entry is added here instead.
	 *
	 * @param WP_Theme_JSON_Data $theme_json The theme's theme.json data.
	 * @return WP_Theme_JSON_Data
	 */
	function khazaf_store_mini_cart_part_area( $theme_json ) {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return $theme_json;
		}

		$data  = $theme_json->get_data();
		$parts = isset( $data['templateParts'] ) && is_array( $data['templateParts'] ) ? $data['templateParts'] : array();

		foreach ( $parts as $part ) {
			if ( isset( $part['name'] ) && 'mini-cart' === $part['name'] ) {
				return $theme_json;
			}
		}

		$parts[] = array(
			'name'  => 'mini-cart',
			'title' => _x( 'Mini-Cart', 'Template part name', 'khazaf-store' ),
			'area'  => 'mini-cart',
		);

		return $theme_json->update_with(
			array(
				'version'       => 3,
				'templateParts' => $parts,
			)
		);
	}
endif;
add_filter( 'wp_theme_json_data_theme', 'khazaf_store_mini_cart_part_area' );

if ( ! function_exists( 'khazaf_store_register_block_styles' ) ) :
	/**
	 * Registers the theme's block style variations.
	 * Their CSS lives in the matching assets/css/blocks/ file.
	 *
	 * @return void
	 */
	function khazaf_store_register_block_styles() {
		$styles = array(
			'core/heading'   => array(
				'khazaf-line' => _x( 'Line', 'block style', 'khazaf-store' ),
			),
			'core/group'     => array(
				'khazaf-panel' => _x( 'Panel', 'block style', 'khazaf-store' ),
				'khazaf-ruled' => _x( 'Ruled', 'block style', 'khazaf-store' ),
			),
			'core/list'      => array(
				'khazaf-nuqta' => _x( 'Nuqta bullets', 'block style', 'khazaf-store' ),
			),
			'core/paragraph' => array(
				'khazaf-nuqta' => _x( 'Nuqta', 'block style', 'khazaf-store' ),
			),
			'core/separator' => array(
				'khazaf-nuqta' => _x( 'Nuqta', 'block style', 'khazaf-store' ),
			),
		);

		foreach ( $styles as $block_name => $block_styles ) {
			foreach ( $block_styles as $name => $label ) {
				register_block_style(
					$block_name,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}
		}
	}
endif;
add_action( 'init', 'khazaf_store_register_block_styles' );

if ( ! function_exists( 'khazaf_store_block_attrs' ) ) :
	/**
	 * Encodes block attributes for a block comment inside a pattern file.
	 *
	 * @param array $attrs Block attributes.
	 * @return string JSON safe to place in a block delimiter.
	 */
	function khazaf_store_block_attrs( array $attrs ) {
		return wp_json_encode( $attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP );
	}
endif;

if ( ! function_exists( 'khazaf_store_section_head_markup' ) ) :
	/**
	 * Block markup for the Khazaf section head: a "Line" heading and an optional
	 * "View all" link at the end of the row. Used by the theme's patterns.
	 *
	 * @param string $title     Heading text, already translated.
	 * @param string $link_text Link text, already translated. Empty for no link.
	 * @param string $link_url  Link URL.
	 * @return string Block markup.
	 */
	function khazaf_store_section_head_markup( $title, $link_text = '', $link_url = '' ) {
		$markup  = '<!-- wp:group {"align":"wide","className":"khazaf-section-head","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->' . "\n";
		$markup .= '<div class="wp-block-group alignwide khazaf-section-head" style="margin-bottom:var(--wp--preset--spacing--50)">';
		$markup .= '<!-- wp:heading {"className":"is-style-khazaf-line","style":{"layout":{"selfStretch":"fill","flexSize":null}}} -->' . "\n";
		$markup .= '<h2 class="wp-block-heading is-style-khazaf-line">' . esc_html( $title ) . '</h2>' . "\n";
		$markup .= '<!-- /wp:heading -->';

		if ( $link_text && $link_url ) {
			$markup .= "\n\n" . '<!-- wp:paragraph {"className":"khazaf-more-link"} -->' . "\n";
			$markup .= '<p class="khazaf-more-link"><a href="' . esc_url( $link_url ) . '">' . esc_html( $link_text ) . '</a></p>' . "\n";
			$markup .= '<!-- /wp:paragraph -->';
		}

		$markup .= '</div>' . "\n" . '<!-- /wp:group -->';
		return $markup;
	}
endif;

if ( ! function_exists( 'khazaf_store_product_card_markup' ) ) :
	/**
	 * Block markup for one product card, for use inside woocommerce/product-template:
	 * image on the media ground with the discount badge, brand, name, rating,
	 * price and an add-to-cart button that is always visible.
	 *
	 * @return string Block markup.
	 */
	function khazaf_store_product_card_markup() {
		$badge = khazaf_store_block_attrs(
			array(
				'badgeContent' => 'percentage',
				/* translators: Prefix before the discount percentage, e.g. "Save 13%". Keep the trailing space. */
				'prefix'       => __( 'Save ', 'khazaf-store' ),
			)
		);

		return implode(
			"\n\n",
			array(
				'<!-- wp:woocommerce/product-image {"showSaleBadge":false,"isDescendentOfQueryLoop":true,"aspectRatio":"4/5","scale":"contain","className":"khazaf-card__media"} -->' . "\n" .
				'<!-- wp:woocommerce/product-sale-badge ' . $badge . ' /-->' . "\n" .
				'<!-- /wp:woocommerce/product-image -->',
				'<!-- wp:post-terms {"term":"product_brand","className":"khazaf-card__brand"} /-->',
				'<!-- wp:post-title {"level":3,"isLink":true,"className":"khazaf-card__title","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->',
				'<!-- wp:woocommerce/product-rating {"isDescendentOfQueryLoop":true,"className":"khazaf-card__rating"} /-->',
				'<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"className":"khazaf-card__price"} /-->',
				'<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"width":100,"className":"khazaf-card__button"} /-->',
			)
		);
	}
endif;

if ( ! function_exists( 'khazaf_store_product_collection_markup' ) ) :
	/**
	 * Block markup for a WooCommerce Product Collection of Khazaf product cards.
	 *
	 * @param string $collection Collection name: featured, new-arrivals, best-sellers or related.
	 * @param int    $query_id   Unique query ID within the page.
	 * @param int    $per_page   Number of products.
	 * @return string Block markup.
	 */
	function khazaf_store_product_collection_markup( $collection, $query_id, $per_page = 4 ) {
		$query = array(
			'perPage'                       => $per_page,
			'pages'                         => 1,
			'offset'                        => 0,
			'postType'                      => 'product',
			'order'                         => 'desc',
			'orderBy'                       => 'date',
			'search'                        => '',
			'exclude'                       => array(),
			'inherit'                       => false,
			'taxQuery'                      => array(),
			'isProductCollectionBlock'      => true,
			'featured'                      => false,
			'woocommerceOnSale'             => false,
			'woocommerceStockStatus'        => array( 'instock', 'onbackorder' ),
			'woocommerceAttributes'         => array(),
			'woocommerceHandPickedProducts' => array(),
			'filterable'                    => false,
			'relatedBy'                     => array(
				'categories' => true,
				'tags'       => true,
			),
		);
		$hide  = array( 'inherit', 'order', 'filterable' );

		if ( 'featured' === $collection ) {
			$query['featured'] = true;
			$hide              = array( 'inherit', 'featured', 'filterable' );
		} elseif ( 'best-sellers' === $collection ) {
			$query['orderBy'] = 'popularity';
			// Read by khazaf_store_sold_only_query(): no product that has not sold.
			$query['khazafStoreSoldOnly'] = true;
		} elseif ( 'related' === $collection ) {
			$query['orderBy'] = 'title';
			$hide             = array( 'inherit' );
		}

		$attrs = array(
			'queryId'              => $query_id,
			'query'                => $query,
			'tagName'              => 'div',
			'displayLayout'        => array(
				'type'          => 'flex',
				'columns'       => min( 4, $per_page ),
				'shrinkColumns' => true,
			),
			'dimensions'           => array( 'widthType' => 'fill' ),
			'collection'           => 'woocommerce/product-collection/' . $collection,
			'hideControls'         => $hide,
			'queryContextIncludes' => array( 'collection' ),
			'align'                => 'wide',
			'className'            => 'khazaf-products',
		);

		return '<!-- wp:woocommerce/product-collection ' . khazaf_store_block_attrs( $attrs ) . ' -->' . "\n"
			. '<div class="wp-block-woocommerce-product-collection alignwide khazaf-products"><!-- wp:woocommerce/product-template -->' . "\n"
			. khazaf_store_product_card_markup() . "\n"
			. '<!-- /wp:woocommerce/product-template -->' . "\n\n"
			. '<!-- wp:woocommerce/product-collection-no-results -->' . "\n"
			. '<!-- wp:paragraph {"textColor":"ink-2"} -->' . "\n"
			. '<p class="has-ink-2-color has-text-color">' . esc_html__( 'No products here right now.', 'khazaf-store' ) . '</p>' . "\n"
			. '<!-- /wp:paragraph -->' . "\n"
			. '<!-- /wp:woocommerce/product-collection-no-results --></div>' . "\n"
			. '<!-- /wp:woocommerce/product-collection -->';
	}
endif;

if ( ! function_exists( 'khazaf_store_sold_only_query' ) ) :
	/**
	 * Keeps products that have not sold out of the theme's Best sellers.
	 *
	 * WooCommerce orders that collection by sales but does not require any,
	 * so a store with few orders filled it with products nobody bought. Only
	 * a Product Collection whose query carries the theme's khazafStoreSoldOnly
	 * flag, set in khazaf_store_product_collection_markup(), is changed.
	 *
	 * @param array    $query Query vars built for the collection's product template.
	 * @param WP_Block $block The product template block.
	 * @return array
	 */
	function khazaf_store_sold_only_query( $query, $block ) {
		if ( empty( $block->context['query']['khazafStoreSoldOnly'] ) ) {
			return $query;
		}

		$sold = array(
			'key'     => 'total_sales',
			'value'   => 0,
			'compare' => '>',
			'type'    => 'NUMERIC',
		);

		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- one indexed key, four products.
		$query['meta_query'] = empty( $query['meta_query'] ) ? array( $sold ) : array( 'relation' => 'AND', $query['meta_query'], $sold );

		return $query;
	}
endif;
add_filter( 'query_loop_block_query_vars', 'khazaf_store_sold_only_query', 20, 2 );

if ( ! function_exists( 'khazaf_store_shop_url' ) ) :
	/**
	 * The shop page URL, or the home page when WooCommerce is not active.
	 *
	 * @return string URL.
	 */
	function khazaf_store_shop_url() {
		return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	}
endif;

if ( ! function_exists( 'khazaf_store_register_pattern_category' ) ) :
	/**
	 * Registers the theme's pattern category.
	 *
	 * @return void
	 */
	function khazaf_store_register_pattern_category() {
		register_block_pattern_category(
			'khazaf-store',
			array(
				'label'       => _x( 'Khazaf Store', 'pattern category', 'khazaf-store' ),
				'description' => __( 'Sections and pages designed for Khazaf Store.', 'khazaf-store' ),
			)
		);
	}
endif;
add_action( 'init', 'khazaf_store_register_pattern_category' );

if ( ! function_exists( 'khazaf_store_register_block_bindings' ) ) :
	/**
	 * Registers the copyright line as a block bindings source.
	 *
	 * A pattern's PHP runs once: when a footer is edited and saved, the year it
	 * printed becomes fixed text and is wrong from the next January on. The
	 * footer's copyright paragraph is bound to this source instead, so its
	 * year and site title are read on every page view.
	 *
	 * @return void
	 */
	function khazaf_store_register_block_bindings() {
		register_block_bindings_source(
			'khazaf-store/copyright',
			array(
				'label'              => _x( 'Copyright line', 'Label for the block binding placeholder in the editor', 'khazaf-store' ),
				'get_value_callback' => 'khazaf_store_copyright_line',
			)
		);
	}
endif;
add_action( 'init', 'khazaf_store_register_block_bindings' );

if ( ! function_exists( 'khazaf_store_copyright_line' ) ) :
	/**
	 * The copyright line: the sign, the current year in the site's time zone,
	 * and the site title.
	 *
	 * @return string
	 */
	function khazaf_store_copyright_line() {
		return '© ' . wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' );
	}
endif;

if ( ! function_exists( 'khazaf_store_breadcrumb_label' ) ) :
	/**
	 * Gives the WooCommerce breadcrumb a translatable accessible name.
	 *
	 * WooCommerce writes aria-label="Breadcrumb" in English, so screen readers
	 * announce it in English on stores in any other language.
	 *
	 * @param array $defaults Breadcrumb arguments.
	 * @return array
	 */
	function khazaf_store_breadcrumb_label( $defaults ) {
		$defaults['wrap_before'] = '<nav class="woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'khazaf-store' ) . '">';
		return $defaults;
	}
endif;
add_filter( 'woocommerce_breadcrumb_defaults', 'khazaf_store_breadcrumb_label' );

// The "About Khazaf" screen under Appearance.
if ( is_admin() ) {
	require_once get_parent_theme_file_path( 'inc/admin-about.php' );
}
