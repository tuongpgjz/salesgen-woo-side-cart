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
    add_action('wp_ajax_salesgen_apply_coupon', array(__CLASS__, 'ajax_apply_coupon'));
    add_action('wp_ajax_nopriv_salesgen_apply_coupon', array(__CLASS__, 'ajax_apply_coupon'));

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
      'open_handler_class' => get_option('salesgen_woo_side_cart_open_handler_class', '.header-cart-link'),
      'wc_ajax_url' => WC_AJAX::get_endpoint('%%endpoint%%'),
      'apply_coupon_nonce' => wp_create_nonce('apply-coupon')
    ));

    // Inline styles for colors
    $btn_color = get_option('salesgen_woo_side_cart_btn_color', '#1fa48d');
    $icon_color = get_option('salesgen_woo_side_cart_icon_color', '#1fa48d');
    $icon_contrast = self::get_contrast_color($icon_color);

    $custom_css = "
          .sg-slide-cart-container {
              --sg-accent-color: {$btn_color};
          }
          .sg-slide-cart-container .checkout-btn, 
          .sg-slide-cart-container .sg-qty-btn:hover,
          .sg-slide-cart-container .sg-return-btn,
          .sg-sc-fbt-section .rec-add-btn {
              background-color: {$btn_color} !important;
              border-color: {$btn_color} !important;
              color: #fff !important;
          }
          .sg-slide-cart-container .checkout-btn:hover {
              filter: brightness(0.9);
          }
          .sg-slide-cart-container .sg-return-btn:hover {
              filter: brightness(0.95);
          }
          .sg-floating-cart-icon {
              background-color: {$icon_color} !important;
              --sg-floating-icon-color: {$icon_contrast};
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
        <div class="sg-slide-cart-right"></div>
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
        <svg width="24px" height="24px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <circle cx="16.5" cy="18.5" r="1.5"/>
          <circle cx="9.5" cy="18.5" r="1.5"/>
          <path d="M18 16H8a1 1 0 0 1-.958-.713L4.256 6H3a1 1 0 0 1 0-2h2a1 1 0 0 1 .958.713L6.344 6H21a1 1 0 0 1 .937 1.352l-3 8A1 1 0 0 1 18 16zm-9.256-2h8.563l2.25-6H6.944z"/>
        </svg>
          <span class="sg-cart-count"><?php echo esc_html($count); ?></span>
        </div>
      </div>
      <?php
    }
  }

  public static function render_side_cart_content()
  {
    echo self::get_full_side_cart_html();
  }

  public static function ajax_get_side_cart()
  {
    $fragments = self::get_side_cart_fragments();
    wp_send_json(array(
      'fragments' => apply_filters('woocommerce_add_to_cart_fragments', $fragments),
      'cart_hash' => WC()->cart->get_cart_hash(),
    ));
  }

  public static function refresh_fragments($fragments)
  {
    $fragments = array_merge($fragments, self::get_side_cart_fragments());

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

  public static function ajax_apply_coupon()
  {
    check_ajax_referer('apply-coupon', 'security');

    $code = isset($_POST['coupon_code']) ? wc_format_coupon_code(wp_unslash($_POST['coupon_code'])) : '';

    if ($code) {
      WC()->cart->apply_coupon($code);
    } else {
      wc_add_notice(__('Please enter a coupon code.', 'salesgen-woo-side-cart'), 'error');
    }

    $coupon_message_html = self::get_coupon_message_html();
    $fragments = apply_filters('woocommerce_add_to_cart_fragments', self::get_side_cart_fragments($coupon_message_html));
    $notices = $coupon_message_html;

    wp_send_json(array(
      'success' => !wc_notice_count('error'),
      'fragments' => $fragments,
      'cart_hash' => WC()->cart->get_cart_hash(),
      'notices' => $notices,
    ));
  }

  private static function get_side_cart_fragments($coupon_message_html = null)
  {
    if ($coupon_message_html === null) {
      $coupon_message_html = (function_exists('wc_notice_count') && wc_notice_count() > 0) ? self::get_coupon_message_html() : '';
    }
    $fragments = array(
      'sg_slide_cart_content_header' => self::get_cart_header_html(),
      'sg_slide_cart_content_items' => self::get_cart_items_html(),
      'sg_slide_cart_content_footer' => self::get_cart_footer_html($coupon_message_html),
      'sg_slide_cart_content_coupon_msg' => $coupon_message_html,
      'sg_slide_cart_content_fbt' => self::get_fbt_html(),
    );

    $fragments['sg_slide_cart_content'] = self::get_full_side_cart_html($fragments);

    return $fragments;
  }

  private static function get_full_side_cart_html($prebuilt = array())
  {
    if (!isset($prebuilt['sg_slide_cart_content_coupon_msg'])) {
      $prebuilt['sg_slide_cart_content_coupon_msg'] = (function_exists('wc_notice_count') && wc_notice_count() > 0) ? self::get_coupon_message_html() : '';
    }

    $coupon_message_html = $prebuilt['sg_slide_cart_content_coupon_msg'];

    $parts = array_merge(array(
      'sg_slide_cart_content_header' => self::get_cart_header_html(),
      'sg_slide_cart_content_items' => self::get_cart_items_html(),
      'sg_slide_cart_content_footer' => self::get_cart_footer_html($coupon_message_html),
      'sg_slide_cart_content_fbt' => self::get_fbt_html(),
      'sg_slide_cart_content_coupon_msg' => $coupon_message_html,
    ), $prebuilt);

    ob_start();
    include SG_WOO_SIDE_CART_DIR . 'templates/side-cart.php';
    return ob_get_clean();
  }

  private static function get_cart_header_html()
  {
    $cart_count = WC()->cart->get_cart_contents_count();
    ob_start();
    ?>
    <div class="cart-header">
      <h2 class="cart-title"><?php echo sprintf(__('Review Your Cart (%d)', 'salesgen-woo-side-cart'), (int) $cart_count); ?></h2>
      <button class="close-btn sg-slide-cart-close" title="<?php esc_attr_e('Close Cart', 'salesgen-woo-side-cart'); ?>">&times;</button>
    </div>
    <?php
    return ob_get_clean();
  }

  private static function get_cart_items_html()
  {
    $cart_items = WC()->cart->get_cart();
    ob_start();
    include SG_WOO_SIDE_CART_DIR . 'templates/side-cart-items.php';
    return ob_get_clean();
  }

  private static function get_cart_footer_html($coupon_message_html = '')
  {
    if (empty($coupon_message_html)) {
      $coupon_message_html = self::get_coupon_message_html();
    }
    ob_start();
    include SG_WOO_SIDE_CART_DIR . 'templates/side-cart-footer.php';
    return ob_get_clean();
  }

  private static function get_coupon_message_html()
  {
    if (function_exists('wc_print_notices')) {
      return wc_print_notices(true);
    }
    return '';
  }

  private static function get_fbt_html()
  {
    return apply_filters('salesgen_side_cart_fbt_html', '');
  }

  private static function get_contrast_color($hex_color)
  {
    $hex = ltrim($hex_color, '#');
    if (strlen($hex) === 3) {
      $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }

    if (strlen($hex) !== 6) {
      return '#ffffff';
    }

    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));

    // Perceived luminance
    $luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;

    return $luminance > 0.6 ? '#000000' : '#ffffff';
  }
}
