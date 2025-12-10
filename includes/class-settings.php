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
    register_setting('salesgen_woo_side_cart_options', 'salesgen_woo_side_cart_enabled');
    register_setting('salesgen_woo_side_cart_options', 'salesgen_woo_side_cart_btn_color');
    register_setting('salesgen_woo_side_cart_options', 'salesgen_woo_side_cart_checkout_label');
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
            <th scope="row">Buttons Color</th>
            <td>
              <input type="text" name="salesgen_woo_side_cart_btn_color"
                value="<?php echo esc_attr(get_option('salesgen_woo_side_cart_btn_color', '#1fa48d')); ?>"
                class="my-color-field" data-default-color="#1fa48d" />
              <p class="description">Select the color for buttons in the side cart.</p>
            </td>
          </tr>
          <tr valign="top">
            <th scope="row">Checkout Button Label</th>
            <td>
              <input type="text" name="salesgen_woo_side_cart_checkout_label"
                value="<?php echo esc_attr(get_option('salesgen_woo_side_cart_checkout_label', 'Checkout')); ?>" />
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
