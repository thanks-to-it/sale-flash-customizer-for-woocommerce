<?php
/**
 * Sale Flash Customizer for WooCommerce - Shortcodes Class
 *
 * @version 2.1.0
 * @since   1.2.0
 *
 * @author Algoritmika Ltd.
 *
 * @package Algoritmika\WC_Sale_Flash_Customizer
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Sale_Flash_Customizer_Shortcodes' ) ) :

	/**
	 * Alg_WC_Sale_Flash_Customizer_Shortcodes class.
	 *
	 * @version 2.1.0
	 * @since   1.2.0
	 */
	class Alg_WC_Sale_Flash_Customizer_Shortcodes {

		/**
		 * Current product.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var WC_Product
		 */
		public $current_product;

		/**
		 * Constructor.
		 *
		 * @version 1.2.0
		 * @since   1.2.0
		 *
		 * @todo (v1.2.0) `[discount]`, `[discount_percent]`, `[sale_price]`, `[regular_price]`: Handle grouped products.
		 */
		public function __construct() {
			add_shortcode( 'alg_wc_sfc_meta', array( $this, 'meta' ) );
			add_shortcode( 'alg_wc_sfc_regular_price', array( $this, 'regular_price' ) );
			add_shortcode( 'alg_wc_sfc_sale_price', array( $this, 'sale_price' ) );
			add_shortcode( 'alg_wc_sfc_discount', array( $this, 'discount' ) );
			add_shortcode( 'alg_wc_sfc_discount_percent', array( $this, 'discount_percent' ) );
			add_shortcode( 'alg_wc_sfc_translate', array( $this, 'language' ) );
		}

		/**
		 * Output.
		 *
		 * @version 2.1.0
		 * @since   1.2.0
		 *
		 * @param string $value Value to output.
		 * @param array  $atts  Attributes.
		 *
		 * @return string
		 */
		public function output( $value, $atts ) {
			return wp_kses_post(
				( isset( $atts['before'] ) ? $atts['before'] : '' ) .
				$value .
				( isset( $atts['after'] ) ? $atts['after'] : '' )
			);
		}

		/**
		 * Meta.
		 *
		 * @version 1.2.0
		 * @since   1.2.0
		 *
		 * @param array $atts Attributes.
		 *
		 * @return string
		 */
		public function meta( $atts ) {
			if ( ! isset( $atts['key'] ) ) {
				return '';
			}
			$product = (
				! isset( $this->current_product ) ?
				wc_get_product( get_the_ID() ) :
				$this->current_product
			);
			return (
				$product ?
				$this->output( get_post_meta( $product->get_id(), $atts['key'], true ), $atts ) :
				''
			);
		}

		/**
		 * Regular price.
		 *
		 * @version 1.2.0
		 * @since   1.2.0
		 *
		 * @param array $atts Attributes.
		 *
		 * @return string
		 */
		public function regular_price( $atts ) {
			$product = (
				! isset( $this->current_product ) ?
				wc_get_product( get_the_ID() ) :
				$this->current_product
			);
			return (
				$product && ! $product->is_type( 'grouped' ) ?
				$this->output( wc_price( $this->get_product_regular_price( $product ) ), $atts ) :
				''
			);
		}

		/**
		 * Sale price.
		 *
		 * @version 1.2.0
		 * @since   1.2.0
		 *
		 * @param array $atts Attributes.
		 *
		 * @return string
		 */
		public function sale_price( $atts ) {
			$product = (
				! isset( $this->current_product ) ?
				wc_get_product( get_the_ID() ) :
				$this->current_product
			);
			return (
				$product && ! $product->is_type( 'grouped' ) ?
				$this->output( wc_price( $this->get_product_sale_price( $product ) ), $atts ) :
				''
			);
		}

		/**
		 * Discount.
		 *
		 * @version 1.2.0
		 * @since   1.1.0
		 *
		 * @param array $atts Attributes.
		 *
		 * @return string
		 */
		public function discount( $atts ) {
			$product = (
				! isset( $this->current_product ) ?
				wc_get_product( get_the_ID() ) :
				$this->current_product
			);
			return (
				$product && ! $product->is_type( 'grouped' ) ?
				$this->output( wc_price( $this->get_product_discount( $product ) ), $atts ) :
				''
			);
		}

		/**
		 * Discount percent.
		 *
		 * @version 2.1.0
		 * @since   1.1.0
		 *
		 * @param array $atts Attributes.
		 *
		 * @return string
		 */
		public function discount_percent( $atts ) {
			$product = (
				! isset( $this->current_product ) ?
				wc_get_product( get_the_ID() ) :
				$this->current_product
			);
			return (
				(
					$product &&
					! $product->is_type( 'grouped' ) &&
					0.0 !== (float) ( $product_regular_price = $this->get_product_regular_price( $product ) ) // phpcs:ignore Squiz.PHP.DisallowMultipleAssignments.Found, WordPress.CodeAnalysis.AssignmentInTernaryCondition.FoundInTernaryCondition
				) ?
				$this->output(
					round(
						$this->get_product_discount( $product ) / $product_regular_price * 100,
						( $atts['precision'] ?? 2 )
					),
					$atts
				) :
				''
			);
		}

		/**
		 * Language.
		 *
		 * @version 2.1.0
		 * @since   1.1.0
		 *
		 * @param array  $atts    Attributes.
		 * @param string $content Content.
		 *
		 * @return string
		 */
		public function language( $atts, $content = '' ) {
			// E.g.: `[alg_wc_sfc_translate lang="DE" lang_text="Verkauf!" not_lang_text="Sale!"]`.
			if (
				isset( $atts['lang_text'] ) &&
				isset( $atts['not_lang_text'] ) &&
				! empty( $atts['lang'] )
			) {
				return wp_kses_post(
					(
						! defined( 'ICL_LANGUAGE_CODE' ) ||
						! in_array(
							strtolower( ICL_LANGUAGE_CODE ),
							array_map( 'trim', explode( ',', strtolower( $atts['lang'] ) ) ),
							true
						)
					) ?
					$atts['not_lang_text'] :
					$atts['lang_text']
				);
			}

			// E.g.: `[alg_wc_sfc_translate lang="DE"]Verkauf![/alg_wc_sfc_translate][alg_wc_sfc_translate not_lang="EN"]Sale![/alg_wc_sfc_translate]`.
			return wp_kses_post(
				(
					(
						! empty( $atts['lang'] ) &&
						(
							! defined( 'ICL_LANGUAGE_CODE' ) ||
							! in_array(
								strtolower( ICL_LANGUAGE_CODE ),
								array_map( 'trim', explode( ',', strtolower( $atts['lang'] ) ) ),
								true
							)
						)
					) ||
					(
						! empty( $atts['not_lang'] ) &&
						(
							defined( 'ICL_LANGUAGE_CODE' ) &&
							in_array(
								strtolower( ICL_LANGUAGE_CODE ),
								array_map( 'trim', explode( ',', strtolower( $atts['not_lang'] ) ) ),
								true
							)
						)
					)
				) ?
				'' :
				$content
			);
		}

		/**
		 * Get product discount.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 *
		 * @param WC_Product $product Product.
		 *
		 * @return float
		 */
		public function get_product_discount( $product ) {
			return (
				$product->is_type( 'variable' ) ?
				$product->get_variation_regular_price() - $product->get_variation_sale_price() :
				$product->get_regular_price() - $product->get_sale_price()
			);
		}

		/**
		 * Get product regular price.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 *
		 * @param WC_Product $product Product.
		 *
		 * @return float
		 */
		public function get_product_regular_price( $product ) {
			return (
				$product->is_type( 'variable' ) ?
				$product->get_variation_regular_price() :
				$product->get_regular_price()
			);
		}

		/**
		 * Get product sale price.
		 *
		 * @version 1.2.0
		 * @since   1.2.0
		 *
		 * @param WC_Product $product Product.
		 *
		 * @return float
		 */
		public function get_product_sale_price( $product ) {
			return (
				$product->is_type( 'variable' ) ?
				$product->get_variation_sale_price() :
				$product->get_sale_price()
			);
		}

		/**
		 * Do shortcode.
		 *
		 * @version 1.1.0
		 * @since   1.0.0
		 *
		 * @param string     $content Content.
		 * @param WC_Product $product Product.
		 *
		 * @return string
		 */
		public function do_shortcode( $content, $product ) {
			$this->current_product = $product;
			return do_shortcode( $content );
		}
	}

endif;

return new Alg_WC_Sale_Flash_Customizer_Shortcodes();
