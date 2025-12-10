<?php
if (!defined('ABSPATH')) {
  exit;
}

class SalesGen_Woo_Side_Cart_Settings
{

  public static function init()
  {
    add_action('admin_menu', array(__CLASS__, 'add_admin_menu'));
    add_action('admin_init', array(__CLASS__, 'register_settings'));
  }

  public static function add_admin_menu()
  {
    add_options_page(
      'SalesGen Side Cart',
      'Side Cart Lite',
      'manage_options',
      'salesgen-woo-side-cart',
      array(__CLASS__, 'options_page_html')
    );
  }

  public static function register_settings()
  {
    register_setting('salesgen_woo_side_cart_options', 'salesgen_woo_side_cart_enabled', array(
      'sanitize_callback' => 'sanitize_text_field',
      'default' => 'yes'
    ));
    register_setting('salesgen_woo_side_cart_options', 'salesgen_woo_side_cart_btn_color', array(
      'sanitize_callback' => 'sanitize_hex_color',
      'default' => '#1fa48d'
    ));
    register_setting('salesgen_woo_side_cart_options', 'salesgen_woo_side_cart_icon_color', array(
      'sanitize_callback' => 'sanitize_hex_color',
      'default' => '#1fa48d'
    ));
    register_setting('salesgen_woo_side_cart_options', 'salesgen_woo_side_cart_checkout_label', array(
      'sanitize_callback' => 'sanitize_text_field',
      'default' => 'Checkout'
    ));
    register_setting('salesgen_woo_side_cart_options', 'salesgen_woo_side_cart_open_handler_class', array(
      'sanitize_callback' => 'sanitize_text_field',
      'default' => '.header-cart-link'
    ));
    register_setting('salesgen_woo_side_cart_options', 'salesgen_woo_side_cart_icon_enabled', array(
      'sanitize_callback' => 'sanitize_text_field',
      'default' => 'no'
    ));
    register_setting('salesgen_woo_side_cart_options', 'salesgen_woo_side_cart_icon_position', array(
      'sanitize_callback' => 'sanitize_text_field',
      'default' => 'bottom-right'
    ));
    register_setting('salesgen_woo_side_cart_options', 'salesgen_woo_side_cart_icon_size', array(
      'sanitize_callback' => 'sanitize_text_field',
      'default' => 'medium'
    ));
  }

  public static function options_page_html()
  {
    if (!current_user_can('manage_options')) {
      return;
    }
    ?>
    <div class="wrap">
      <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
      <form action="options.php" method="post">
        <?php
        settings_fields('salesgen_woo_side_cart_options');
        do_settings_sections('salesgen_woo_side_cart_options');
        ?>
        <table class="form-table">
          <tr valign="top">
            <th scope="row">Enable Side Cart</th>
            <td>
              <input type="checkbox" name="salesgen_woo_side_cart_enabled" value="yes" <?php checked('yes', get_option('salesgen_woo_side_cart_enabled', 'yes')); ?> />
            </td>
          </tr>
          <tr valign="top">
            <th scope="row">Checkout & Primary Button Color</th>
            <td>
              <input type="text" name="salesgen_woo_side_cart_btn_color"
                value="<?php echo esc_attr(get_option('salesgen_woo_side_cart_btn_color', '#1fa48d')); ?>"
                class="my-color-field" data-default-color="#1fa48d" />
              <p class="description">Select the color for checkout and quantity buttons.</p>
            </td>
          </tr>
          <tr valign="top">
            <th scope="row">Cart Icon Color</th>
            <td>
              <input type="text" name="salesgen_woo_side_cart_icon_color"
                value="<?php echo esc_attr(get_option('salesgen_woo_side_cart_icon_color', '#1fa48d')); ?>"
                class="my-color-field" data-default-color="#1fa48d" />
              <p class="description">Select the color for the floating cart icon.</p>
            </td>
          </tr>
          <tr valign="top">
            <th scope="row">Checkout Button Label</th>
            <td>
              <input type="text" name="salesgen_woo_side_cart_checkout_label"
                value="<?php echo esc_attr(get_option('salesgen_woo_side_cart_checkout_label', 'Checkout')); ?>" />
            </td>
          </tr>
          <tr valign="top">
            <th scope="row">Open Cart Class Handler</th>
            <td>
              <input type="text" name="salesgen_woo_side_cart_open_handler_class"
                value="<?php echo esc_attr(get_option('salesgen_woo_side_cart_open_handler_class', '.header-cart-link')); ?>" />
              <p class="description">Clicking elements with this class will open the side cart. Default:
                <code>.header-cart-link</code>
              </p>
            </td>
          </tr>
          <tr valign="top">
            <th scope="row">Enable Floating Cart Icon</th>
            <td>
              <input type="checkbox" name="salesgen_woo_side_cart_icon_enabled" value="yes" <?php checked('yes', get_option('salesgen_woo_side_cart_icon_enabled', 'no')); ?> />
            </td>
          </tr>
          <tr valign="top">
            <th scope="row">Cart Icon Position</th>
            <td>
              <select name="salesgen_woo_side_cart_icon_position">
                <option value="bottom-right" <?php selected(get_option('salesgen_woo_side_cart_icon_position', 'bottom-right'), 'bottom-right'); ?>>Bottom Right</option>
                <option value="bottom-left" <?php selected(get_option('salesgen_woo_side_cart_icon_position', 'bottom-right'), 'bottom-left'); ?>>Bottom Left</option>
              </select>
            </td>
          </tr>
          <tr valign="top">
            <th scope="row">Cart Icon Size</th>
            <td>
              <select name="salesgen_woo_side_cart_icon_size">
                <option value="small" <?php selected(get_option('salesgen_woo_side_cart_icon_size', 'medium'), 'small'); ?>>
                  Small</option>
                <option value="medium" <?php selected(get_option('salesgen_woo_side_cart_icon_size', 'medium'), 'medium'); ?>>Medium</option>
                <option value="large" <?php selected(get_option('salesgen_woo_side_cart_icon_size', 'medium'), 'large'); ?>>
                  Large</option>
              </select>
            </td>
          </tr>
        </table>
        <?php submit_button(); ?>
      </form>
    </div>
    <script>
      jQuery(document).ready(function ($) {
        $('.my-color-field').each(function () {
          $(this).wpColorPicker();
        });
      });
    </script>
    <?php
  }
}
