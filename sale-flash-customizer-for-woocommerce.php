<?php
/**
 * Plugin Name: Sale Flash Customizer for WooCommerce
 * Plugin URI: https://wordpress.org/plugins/sale-flash-customizer-for-woocommerce/
 * Description: Customize the WooCommerce product sale flash.
 * Version: 2.1.0
 * Author: Algoritmika Ltd
 * Author URI: https://profiles.wordpress.org/algoritmika/
 * Requires PHP: 7.4
 * Requires at least: 4.4
 * Text Domain: sale-flash-customizer-for-woocommerce
 * Domain Path: /langs
 * WC tested up to: 11.3
 * Requires Plugins: woocommerce
 * License: GNU General Public License v3.0
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package Algoritmika\WC_Sale_Flash_Customizer
 */

defined( 'ABSPATH' ) || exit;

if ( 'sale-flash-customizer-for-woocommerce.php' === basename( __FILE__ ) ) {
	if ( ! function_exists( 'alg_wc_sale_flash_customizer_is_pro_activated' ) ) {
		/**
		 * Check if Pro plugin version is activated.
		 *
		 * @version 2.1.0
		 * @since   1.3.0
		 */
		function alg_wc_sale_flash_customizer_is_pro_activated() {
			$plugin = 'sale-flash-customizer-for-woocommerce-pro/sale-flash-customizer-for-woocommerce-pro.php';
			return (
				in_array( $plugin, (array) get_option( 'active_plugins', array() ), true ) ||
				(
					is_multisite() &&
					array_key_exists( $plugin, (array) get_site_option( 'active_sitewide_plugins', array() ) )
				)
			);
		}
	}

	if ( alg_wc_sale_flash_customizer_is_pro_activated() ) {
		defined( 'ALG_WC_SALE_FLASH_CUSTOMIZER_FILE_FREE' ) || define( 'ALG_WC_SALE_FLASH_CUSTOMIZER_FILE_FREE', __FILE__ );
		return;
	}
}

/**
 * Plugin version.
 */
defined( 'ALG_WC_SALE_FLASH_CUSTOMIZER_VERSION' ) || define( 'ALG_WC_SALE_FLASH_CUSTOMIZER_VERSION', '2.1.0' );

/**
 * Plugin file.
 */
defined( 'ALG_WC_SALE_FLASH_CUSTOMIZER_FILE' ) || define( 'ALG_WC_SALE_FLASH_CUSTOMIZER_FILE', __FILE__ );

/**
 * Include main plugin class.
 */
require_once plugin_dir_path( __FILE__ ) . 'includes/class-alg-wc-sale-flash-customizer.php';

if ( ! function_exists( 'alg_wc_sale_flash_customizer' ) ) {
	/**
	 * Returns the main instance of Alg_WC_Sale_Flash_Customizer to prevent the need to use globals.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 */
	function alg_wc_sale_flash_customizer() {
		return Alg_WC_Sale_Flash_Customizer::instance();
	}
}

/**
 * Initialize the plugin.
 */
add_action( 'plugins_loaded', 'alg_wc_sale_flash_customizer' );
