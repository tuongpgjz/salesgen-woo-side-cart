<?php
/**
 * Side cart footer (coupon + totals)
 */
if (!defined('ABSPATH')) {
  exit;
}

$total_discount = WC()->cart->get_total_discount();
$checkout_label = get_option('salesgen_woo_side_cart_checkout_label', 'Checkout');
?>

<div class="coupon-toggle">
  <span><?php esc_html_e('Got a discount code?', 'salesgen-woo-side-cart'); ?></span>
  <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M1 1L6 6L11 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
  </svg>
</div>

<div class="sg-coupon-section" style="display:none;">
  <div class="sg-coupon-form">
    <input type="text" name="coupon_code" class="sg-coupon-input" placeholder="<?php esc_attr_e('Coupon Code', 'salesgen-woo-side-cart'); ?>"
      value="">
    <button type="button" class="sg-apply-coupon-btn button"><?php esc_html_e('Apply', 'salesgen-woo-side-cart'); ?></button>
  </div>
  <div class="sg-coupon-message"><?php echo isset($coupon_message_html) ? $coupon_message_html : ''; ?></div>
</div>

<div class="cart-totals">
  <span class="total-label"><?php esc_html_e('Subtotal', 'salesgen-woo-side-cart'); ?></span>
  <span class="total-value"><?php echo WC()->cart->get_cart_subtotal(); ?></span>
</div>

<?php if (WC()->cart->get_coupons()): ?>
  <div class="coupon-code-applied">
    <div class="total-label"><?php esc_html_e('Coupon', 'salesgen-woo-side-cart'); ?></div>
    <div class="discount-label">
      <?php foreach (WC()->cart->get_coupons() as $code => $coupon): ?>
        <span class="coupon-tag">
          <?php wc_cart_totals_coupon_label($coupon); ?>
          <a href="<?php echo esc_url(add_query_arg('remove_coupon', urlencode($code), wc_get_cart_url())); ?>"
            class="coupon-remove" title="<?php esc_attr_e('Remove coupon', 'salesgen-woo-side-cart'); ?>">&times;</a>
        </span>
      <?php endforeach; ?>
    </div>
    <span class="total-value discount-value">-<?php echo $total_discount; ?></span>
  </div>
<?php endif; ?>
<small class="shipping-note"><?php esc_html_e('Shipping & taxes may be re-calculated at checkout', 'salesgen-woo-side-cart'); ?></small>

<a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="checkout-btn button checkout wc-forward">
  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-cart">
    <circle cx="9" cy="21" r="1"></circle>
    <circle cx="20" cy="21" r="1"></circle>
    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
  </svg> <?php echo esc_html($checkout_label); ?>
</a>
