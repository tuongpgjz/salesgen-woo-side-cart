<?php
/**
 * Plugin Name: SalesGen WooCommerce Side Cart Lite
 * Description: A lite version of the Side Cart feature from SalesGen.
 * Version: 1.0.0
 * Author: SalesGen
 * Author URI: https://salesgen.io
 * Text Domain: salesgen-woo-side-cart
 * License: GPLv2 or later
 * License URI: http://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) {
  exit;
}

define('SG_WOO_SIDE_CART_VERSION', '1.0.0');
define('SG_WOO_SIDE_CART_DIR', plugin_dir_path(__FILE__));
define('SG_WOO_SIDE_CART_URL', plugin_dir_url(__FILE__));
define('SCRIPT_DEBUG', true);

require_once SG_WOO_SIDE_CART_DIR . 'includes/class-settings.php';
require_once SG_WOO_SIDE_CART_DIR . 'includes/class-side-cart.php';

function sg_woo_side_cart_init()
{
  SalesGen_Woo_Side_Cart_Settings::init();
  SalesGen_Woo_Side_Cart::init();
}
add_action('plugins_loaded', 'sg_woo_side_cart_init');
