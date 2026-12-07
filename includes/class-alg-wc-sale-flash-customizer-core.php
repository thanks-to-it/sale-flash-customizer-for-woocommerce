<?php
/**
 * Sale Flash Customizer for WooCommerce - Core Class
 *
 * @version 2.1.0
 * @since   1.0.0
 *
 * @author Algoritmika Ltd.
 *
 * @package Algoritmika\WC_Sale_Flash_Customizer
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Sale_Flash_Customizer_Core' ) ) :

	/**
	 * Alg_WC_Sale_Flash_Customizer_Core class.
	 *
	 * @version 2.1.0
	 * @since   1.0.0
	 */
	class Alg_WC_Sale_Flash_Customizer_Core {

		/**
		 * Is WC version below 3.0.0.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var bool
		 */
		public $is_wc_version_below_3_0_0;

		/**
		 * Globally enabled.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var bool
		 */
		public $globally_enabled;

		/**
		 * Per product enabled.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var bool
		 */
		public $per_product_enabled;

		/**
		 * Per category enabled.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var bool
		 */
		public $per_category_enabled;

		/**
		 * Per tag enabled.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var bool
		 */
		public $per_tag_enabled;

		/**
		 * Do hide everywhere.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var bool
		 */
		public $do_hide_everywhere;

		/**
		 * Do hide on archives.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var bool
		 */
		public $do_hide_on_archives;

		/**
		 * Do hide on single.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var bool
		 */
		public $do_hide_on_single;

		/**
		 * Default HTML.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var string
		 */
		public $default_html;

		/**
		 * Global HTML.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var string
		 */
		public $global_html;

		/**
		 * Shortcodes.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var Alg_WC_Sale_Flash_Customizer_Shortcodes
		 */
		public $shortcodes;

		/**
		 * Product terms list.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var array
		 */
		public $product_terms_list;

		/**
		 * Product terms data.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var array
		 */
		public $product_terms_data;

		/**
		 * Constructor.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 *
		 * @todo (v1.0.0) Add predefined styles.
		 * @todo (v1.0.0) Templates per view (i.e., loop, single, related, homepage) & per product type (i.e., simple, variable etc.).
		 */
		public function __construct() {
			add_action( 'init', array( $this, 'init' ) );

			add_filter( 'woocommerce_sale_flash', array( $this, 'customize_sale_flash' ), PHP_INT_MAX, 3 );
		}

		/**
		 * Init.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 */
		public function init() {
			$this->is_wc_version_below_3_0_0 = version_compare( get_option( 'woocommerce_version', null ), '3.0.0', '<' );

			$this->globally_enabled     = ( 'yes' === get_option( 'alg_wc_sale_flash_customizer_global_enabled', 'no' ) );
			$this->per_product_enabled  = ( 'yes' === get_option( 'alg_wc_sale_flash_customizer_per_product_enabled', 'no' ) );
			$this->per_category_enabled = ( 'yes' === get_option( 'alg_wc_sale_flash_customizer_per_product_cat_enabled', 'no' ) );
			$this->per_tag_enabled      = ( 'yes' === get_option( 'alg_wc_sale_flash_customizer_per_product_tag_enabled', 'no' ) );

			$this->do_hide_everywhere  = ( 'yes' === get_option( 'alg_wc_sale_flash_customizer_hide_everywhere', 'no' ) );
			$this->do_hide_on_archives = ( 'yes' === get_option( 'alg_wc_sale_flash_customizer_hide_on_archives', 'no' ) );
			$this->do_hide_on_single   = ( 'yes' === get_option( 'alg_wc_sale_flash_customizer_hide_on_single', 'no' ) );

			$this->default_html = '<span class="onsale">' . __( 'Sale!', 'sale-flash-customizer-for-woocommerce' ) . '</span>';
			$this->global_html  = get_option( 'alg_wc_sale_flash_customizer_global_html', $this->default_html );

			$this->shortcodes = require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-sale-flash-customizer-shortcodes.php';

			if ( $this->per_product_enabled ) {
				require_once plugin_dir_path( __FILE__ ) . 'settings/class-alg-wc-sale-flash-customizer-settings-per-product.php';
			}
		}

		/**
		 * Get product ID or variation parent ID.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 *
		 * @param WC_Product $product Product object.
		 *
		 * @return int Product ID or variation parent ID.
		 */
		public function get_product_id_or_variation_parent_id( $product ) {
			if ( ! $product || ! is_object( $product ) ) {
				return 0;
			}
			if ( $this->is_wc_version_below_3_0_0 ) {
				return $product->id;
			} else {
				return (
					$product->is_type( 'variation' ) ?
					$product->get_parent_id() :
					$product->get_id()
				);
			}
		}

		/**
		 * Get taxonomy sale flash.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @param int    $product_id Product ID.
		 * @param string $taxonomy   Taxonomy name.
		 *
		 * @return string|false Sale flash HTML or false if not found.
		 */
		public function get_taxonomy_sale_flash( $product_id, $taxonomy ) {
			$product_terms = get_the_terms( $product_id, $taxonomy );
			if ( ! empty( $product_terms ) ) {
				if ( ! isset( $this->product_terms_list[ $taxonomy ] ) ) {
					$this->product_terms_list[ $taxonomy ] = get_option(
						'alg_wc_sale_flash_customizer_per_' . $taxonomy . '_list',
						array()
					);
				}

				if ( ! isset( $this->product_terms_data[ $taxonomy ] ) ) {
					$this->product_terms_data[ $taxonomy ] = get_option(
						'alg_wc_sale_flash_customizer_per_' . $taxonomy . '_html',
						array()
					);
				}

				if (
					! empty( $this->product_terms_list[ $taxonomy ] ) &&
					! empty( $this->product_terms_data[ $taxonomy ] )
				) {
					foreach ( $product_terms as $product_term ) {
						if (
							in_array(
								(int) $product_term->term_id,
								array_map( 'intval', $this->product_terms_list[ $taxonomy ] ),
								true
							) &&
							isset( $this->product_terms_data[ $taxonomy ][ $product_term->term_id ] )
						) {
							return $this->product_terms_data[ $taxonomy ][ $product_term->term_id ];
						}
					}
				}
			}
			return false;
		}

		/**
		 * Customize sale flash.
		 *
		 * @version 1.2.0
		 * @since   1.0.0
		 *
		 * @param string     $sale_flash_html Original sale flash HTML.
		 * @param WP_Post    $post            Post object.
		 * @param WC_Product $product         Product object.
		 *
		 * @return string Customized sale flash HTML.
		 */
		public function customize_sale_flash( $sale_flash_html, $post, $product ) {
			$product_id = $this->get_product_id_or_variation_parent_id( $product );

			// Per product.
			if (
				$this->per_product_enabled &&
				'yes' === get_post_meta( $product_id, '_alg_wc_sale_flash_customizer_enabled', true )
			) {
				return $this->shortcodes->do_shortcode(
					get_post_meta(
						$product_id,
						'_alg_wc_sale_flash_customizer_html',
						true
					),
					$product
				);
			}

			// Per category.
			if (
				$this->per_category_enabled &&
				false !== ( $sale_flash = $this->get_taxonomy_sale_flash( $product_id, 'product_cat' ) ) // phpcs:ignore Squiz.PHP.DisallowMultipleAssignments.FoundInControlStructure, Generic.CodeAnalysis.AssignmentInCondition.Found
			) {
				return $this->shortcodes->do_shortcode( $sale_flash, $product );
			}

			// Per tag.
			if (
				$this->per_tag_enabled &&
				false !== ( $sale_flash = $this->get_taxonomy_sale_flash( $product_id, 'product_tag' ) ) // phpcs:ignore Squiz.PHP.DisallowMultipleAssignments.FoundInControlStructure, Generic.CodeAnalysis.AssignmentInCondition.Found
			) {
				return $this->shortcodes->do_shortcode( $sale_flash, $product );
			}

			// All products.
			if ( $this->globally_enabled ) {
				// Hiding.
				if (
					( $this->do_hide_everywhere ) ||
					( $this->do_hide_on_archives && is_archive() ) ||
					( $this->do_hide_on_single && is_single() && get_the_ID() === $product_id )
				) {
					return '';
				}

				// Content.
				return $this->shortcodes->do_shortcode( $this->global_html, $product );
			}

			// No changes.
			return $sale_flash_html;
		}
	}

endif;

return new Alg_WC_Sale_Flash_Customizer_Core();
