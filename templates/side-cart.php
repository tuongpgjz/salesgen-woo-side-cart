<?php
/**
 * Layout: Side Cart UI (Single Column)
 */

if (!defined('ABSPATH')) {
  exit;
}
global $woocommerce;
$total_discount = WC()->cart->get_total_discount();

$cart_items = WC()->cart->get_cart();
$cart_count = WC()->cart->get_cart_contents_count();
$cart_subtotal = WC()->cart->get_cart_subtotal();
$checkout_label = get_option('salesgen_woo_side_cart_checkout_label', 'Checkout');
?>

<div class="cart-header">
  <h2 class="cart-title">Review Your Cart (<?php echo esc_html($cart_count); ?>)</h2>
  <button class="close-btn sg-slide-cart-close" title="Close Cart">&times;</button>
</div>

<div class="cart-scroll-content">

  <div class="cart-items-list">
    <?php
    if (empty($cart_items)) {
      ?>
      <div class="cart-empty">
        <div class="cart-empty-icon" aria-hidden="true">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7 7L6 19a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2L17 7H7z" stroke="currentColor" stroke-width="1.6"
              stroke-linecap="round" stroke-linejoin="round" />
            <path d="M9 7a3 3 0 0 1 6 0" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
              stroke-linejoin="round" />
            <path d="M9.5 12.5h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
              stroke-linejoin="round" />
          </svg>
        </div>
        <h3><?php esc_html_e('Your cart is feeling light.', 'salesgen-woo-side-cart'); ?></h3>
        <p class="cart-empty-copy"><?php esc_html_e('Add some goodies to make it happy!', 'salesgen-woo-side-cart'); ?></p>
        <a class="button sg-return-btn wc-backward"
          href="<?php echo esc_url(apply_filters('woocommerce_return_to_shop_redirect', wc_get_page_permalink('shop'))); ?>">
          <?php esc_html_e('Return to shop', 'salesgen-woo-side-cart'); ?>
        </a>
      </div>
      <?php
    } else {
      foreach ($cart_items as $cart_item_key => $cart_item) {
        $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
        $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

        if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
          $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
          ?>
          <div
            class="cart-item woocommerce-mini-cart-item <?php echo esc_attr(apply_filters('woocommerce_mini_cart_item_class', 'mini_cart_item', $cart_item, $cart_item_key)); ?>">

            <div class="item-image">
              <?php if (!empty($product_permalink)): ?>
                <a href="<?php echo esc_url($product_permalink); ?>">
                  <?php echo $_product->get_image(); ?>
                </a>
              <?php else: ?>
                <?php echo $_product->get_image(); ?>
              <?php endif; ?>
            </div>

            <div class="item-details-main">
              <div class="item-header">
                <span class="item-name">
                  <?php if (!empty($product_permalink)): ?>
                    <a href="<?php echo esc_url($product_permalink); ?>">
                      <?php echo $_product->get_name(); ?>
                    </a>
                  <?php else: ?>
                    <?php echo $_product->get_name(); ?>
                  <?php endif; ?>
                </span>

                <?php
                echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                  'woocommerce_cart_item_remove_link',
                  sprintf(
                    '<a href="%s" class="remove remove_from_cart_button item-remove-btn sg-remove-item" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s"><svg width="14" height="16" viewBox="0 0 14 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4H13M2.5 4L3.22066 13.3686C3.26771 13.9802 3.77881 14.4444 4.39207 14.4444H9.60793C10.2212 14.4444 10.7323 13.9802 10.7793 13.3686L11.5 4M5 4V2.66667C5 2.05315 5.44772 1.55556 6 1.55556H8C8.55228 1.55556 9 2.05315 9 2.66667V4M5.66667 7.55556V11.1111M8.33333 7.55556V11.1111" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>',
                    esc_url(wc_get_cart_remove_url($cart_item_key)),
                    esc_attr__('Remove this item', 'salesgen-woo-side-cart'),
                    esc_attr($product_id),
                    esc_attr($cart_item_key),
                    esc_attr($_product->get_sku())
                  ),
                  $cart_item_key
                );
                ?>
              </div>

              <div class="item-options">
                <?php echo wc_get_formatted_cart_item_data($cart_item); ?>
              </div>

              <div class="item-management">
                <div class="qty-selector">
                  <button type="button" class="sg-qty-btn minus" aria-label="Decrease quantity">–</button>

                  <?php
                  $min_value = apply_filters('woocommerce_quantity_input_min', 0, $_product);
                  $max_value = apply_filters('woocommerce_quantity_input_max', $_product->get_max_purchase_quantity(), $_product);
                  $step = apply_filters('woocommerce_quantity_input_step', 1, $_product);
                  $input_value = $cart_item['quantity'];
                  ?>
                  <input type="number" class="qty-input sg-qty-input"
                    name="cart[<?php echo esc_attr($cart_item_key); ?>][qty]" value="<?php echo esc_attr($input_value); ?>"
                    min="<?php echo esc_attr($min_value); ?>" max="<?php echo esc_attr($max_value > 0 ? $max_value : ''); ?>"
                    step="<?php echo esc_attr($step); ?>" data-cart_item_key="<?php echo esc_attr($cart_item_key); ?>">

                  <button type="button" class="sg-qty-btn plus" aria-label="Increase quantity">+</button>
                </div>

                <div class="price-info">
                  <div class="item-total-price">
                    <?php echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key); ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <?php
        }
      }
    }
    ?>
  </div>
</div>

<div class="cart-footer">

  <div class="coupon-toggle">
    <span>Got a discount code?</span>
    <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M1 1L6 6L11 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
  </div>

  <div class="sg-coupon-section" style="display:none;">
    <div class="sg-coupon-form">
      <input type="text" name="coupon_code" class="sg-coupon-input" placeholder="Coupon Code" value="">
      <button type="button" class="sg-apply-coupon-btn button">Apply</button>
    </div>
    <div class="sg-coupon-message"></div>
  </div>


  <div class="cart-totals">
    <span class="total-label">Subtotal</span>
    <span class="total-value"><?php echo WC()->cart->get_cart_subtotal(); ?></span>
  </div>

  <?php if (WC()->cart->get_coupons()): ?>
    <div class="coupon-code-applied">
      <div class="total-label">Coupon</div>
      <div class="discount-label">
        <?php foreach (WC()->cart->get_coupons() as $code => $coupon): ?>
          <span class="coupon-tag">
            <?php wc_cart_totals_coupon_label($coupon); ?>
            <a href="<?php echo esc_url(add_query_arg('remove_coupon', urlencode($code), wc_get_cart_url())); ?>"
              class="coupon-remove" title="Remove coupon">&times;</a>
          </span>
        <?php endforeach; ?>
      </div>
      <span class="total-value discount-value">-<?php echo $total_discount; ?></span>
    </div>
  <?php endif; ?>
  <small class="shipping-note">Shipping & taxes may be re-calculated at checkout</small>

  <a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="checkout-btn button checkout wc-forward">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
      stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-cart">
      <circle cx="9" cy="21" r="1"></circle>
      <circle cx="20" cy="21" r="1"></circle>
      <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
    </svg> <?php echo esc_html($checkout_label); ?>
  </a>
</div>
