<?php
if (!defined('ABSPATH')) {
  exit;
}

class SalesGen_Woo_Side_Cart
{

  public static function init()
  {
    add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueue_scripts'));
    add_action('wp_footer', array(__CLASS__, 'render_side_cart_wrapper'));

    // AJAX
    add_action('wp_ajax_sg_get_side_cart', array(__CLASS__, 'ajax_get_side_cart'));
    add_action('wp_ajax_nopriv_sg_get_side_cart', array(__CLASS__, 'ajax_get_side_cart'));
    add_action('wp_ajax_sg_woo_ajax_add_to_cart', array(__CLASS__, 'ajax_add_to_cart'));
    add_action('wp_ajax_nopriv_sg_woo_ajax_add_to_cart', array(__CLASS__, 'ajax_add_to_cart'));

    add_action('wp_ajax_salesgen_update_cart_qty', array(__CLASS__, 'ajax_update_cart_qty'));
    add_action('wp_ajax_nopriv_salesgen_update_cart_qty', array(__CLASS__, 'ajax_update_cart_qty'));

    // Fragments
    add_filter('woocommerce_add_to_cart_fragments', array(__CLASS__, 'refresh_fragments'));
  }

  public static function enqueue_scripts()
  {
    if (get_option('salesgen_woo_side_cart_enabled', 'yes') !== 'yes') {
      return;
    }

    wp_enqueue_style('salesgen-woo-side-cart-css', SG_WOO_SIDE_CART_URL . 'assets/css/styles.css', array(), SG_WOO_SIDE_CART_VERSION);

    $script_url = SG_WOO_SIDE_CART_URL . 'assets/js/side-cart.js';
    if (defined('SCRIPT_DEBUG') && SCRIPT_DEBUG) {
      $script_url = SG_WOO_SIDE_CART_URL . 'assets/js/side-cart.js';
    }

    wp_enqueue_script('salesgen-woo-side-cart-js', $script_url, array('jquery'), SG_WOO_SIDE_CART_VERSION, true);

    wp_localize_script('salesgen-woo-side-cart-js', 'salesgen_side_cart_params', array(
      'ajax_url' => admin_url('admin-ajax.php'),
      'cart_url' => wc_get_cart_url(),
      'enable_side_cart' => get_option('salesgen_woo_side_cart_enabled', 'yes'),
      'open_handler_class' => get_option('salesgen_woo_side_cart_open_handler_class', '.header-cart-link')
    ));

    // Inline styles for colors
    $btn_color = get_option('salesgen_woo_side_cart_btn_color', '#1fa48d');
    $icon_color = get_option('salesgen_woo_side_cart_icon_color', '#1fa48d');

    $custom_css = "
          .sg-slide-cart-container .checkout-btn, 
          .sg-slide-cart-container .sg-qty-btn:hover,
          .sg-sc-fbt-section .rec-add-btn {
              background-color: {$btn_color} !important;
              border-color: {$btn_color} !important;
              color: #fff !important;
          }
          .sg-slide-cart-container .checkout-btn:hover {
              filter: brightness(0.9);
          }
          .sg-floating-cart-icon {
              background-color: {$icon_color} !important;
          }
      ";

    wp_add_inline_style('salesgen-woo-side-cart-css', $custom_css);
  }

  public static function render_side_cart_wrapper()
  {
    if (get_option('salesgen_woo_side_cart_enabled', 'yes') !== 'yes') {
      return;
    }
    ?>
    <div class="sg-slide-cart-wrapper">
      <div class="sg-slide-cart-overlay"></div>
      <div class="sg-slide-cart-container">
        <div class="sg-slide-cart-right">
          <?php self::render_side_cart_content(); ?>
        </div>
      </div>
    </div>
    <?php
    // Floating Cart Icon
    if (get_option('salesgen_woo_side_cart_icon_enabled', 'no') === 'yes') {
      $position = get_option('salesgen_woo_side_cart_icon_position', 'bottom-right');
      $size = get_option('salesgen_woo_side_cart_icon_size', 'medium');
      $count = WC()->cart->get_cart_contents_count();
      ?>
      <div
        class="sg-floating-cart-icon sg-open-side-cart position-<?php echo esc_attr($position); ?> size-<?php echo esc_attr($size); ?>">
        <div class="sg-icon-content">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
              d="M9 20C9 21.1046 8.10457 22 7 22C5.89543 22 5 21.1046 5 20C5 18.8954 5.89543 18 7 18C8.10457 18 9 18.8954 9 20Z"
              fill="#ffffff" />
            <path
              d="M20 20C20 21.1046 19.1046 22 18 22C16.8954 22 16 21.1046 16 20C16 18.8954 16.8954 18 18 18C19.1046 18 20 18.8954 20 20Z"
              fill="#ffffff" />
            <path
              d="M1 1H4L6.68 14.39C6.96 15.83 8.22 16.89 9.69 16.89H19.72C21.16 16.89 22.41 15.87 22.73 14.46L24.47 6.83C24.87 5.09 23.54 3.44 21.76 3.44H6"
              stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          <span class="sg-cart-count"><?php echo esc_html($count); ?></span>
        </div>
      </div>
      <?php
    }
  }

  public static function render_side_cart_content()
  {
    include SG_WOO_SIDE_CART_DIR . 'templates/side-cart.php';
  }

  public static function ajax_get_side_cart()
  {
    ob_start();
    self::render_side_cart_content();
    $html = ob_get_clean();
    echo $html;
    wp_die();
  }

  public static function refresh_fragments($fragments)
  {
    ob_start();
    self::render_side_cart_content();
    $fragments['sg_slide_cart_content'] = ob_get_clean();

    // Update count in floating icon
    $count = WC()->cart->get_cart_contents_count();
    $fragments['span.sg-cart-count'] = '<span class="sg-cart-count">' . esc_html($count) . '</span>';

    return $fragments;
  }

  public static function ajax_add_to_cart()
  {
    $product_id = apply_filters('sg_woo_add_to_cart_product_id', isset($_POST['product_id']) ? absint($_POST['product_id']) : 0);
    $quantity = empty($_POST['quantity']) ? 1 : wc_stock_amount($_POST['quantity']);
    $variation_id = isset($_POST['variation_id']) ? absint($_POST['variation_id']) : 0;
    $variation_data = array();

    $passed_validation = apply_filters('woocommerce_add_to_cart_validation', true, $product_id, $quantity, $variation_id, $variation_data);
    $product_status = get_post_status($product_id);
    $cart_status = false;

    if ($passed_validation && 'publish' === $product_status) {

      // Handle variations and custom attributes
      if ($variation_id > 0) {
        $_obj_product = wc_get_product($variation_id);

        // Collect generic attributes/options from POST
        foreach ($_POST as $key => $value) {
          // Try to match attributes or other custom fields
          // Standard woo attributes often start with 'attribute_'
          if (strpos($key, 'attribute') !== false) {
            $variation_data[$key] = $value; // store with key as is (e.g. attribute_pa_color)
            // Note: WC add_to_cart expects exact match for variation attributes
          }
          // For other custom options (like Product Addons), they are usually just in $_POST,
          // and plugins hooked into 'woocommerce_add_cart_item_data' will pick them up from $_POST global.
          // Since we are in an AJAX request, $_POST global is already set, so we don't need to manually pass them 
          // to add_to_cart() unless they are variation attributes.
        }

        $cart_status = WC()->cart->add_to_cart($product_id, $quantity, $variation_id, $variation_data);
      } else {
        // Simple product
        $cart_status = WC()->cart->add_to_cart($product_id, $quantity);
      }

      if ($cart_status) {
        do_action('woocommerce_ajax_added_to_cart', $product_id);

        // Return fragments
        WC_AJAX::get_refreshed_fragments();
      } else {
        // Failed to add
        $data = array(
          'error' => true,
          'product_url' => apply_filters('woocommerce_cart_redirect_after_error', get_permalink($product_id), $product_id)
        );
        wp_send_json($data);
      }
    } else {
      $data = array(
        'error' => true,
        'product_url' => apply_filters('woocommerce_cart_redirect_after_error', get_permalink($product_id), $product_id)
      );
      wp_send_json($data);
    }
    wp_die();
  }

  public static function ajax_update_cart_qty()
  {
    $cart_item_key = sanitize_text_field($_POST['cart_item_key']);
    $qty = floatval($_POST['qty']);

    if ($cart_item_key && isset(WC()->cart->cart_contents[$cart_item_key])) {
      if ($qty > 0) {
        WC()->cart->set_quantity($cart_item_key, $qty);
      } else {
        WC()->cart->remove_cart_item($cart_item_key);
      }
    }
    WC_AJAX::get_refreshed_fragments();
    wp_die();
  }
}
