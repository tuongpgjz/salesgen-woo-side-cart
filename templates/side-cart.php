<?php
/**
 * Layout: Side Cart UI (Single Column)
 */

if (!defined('ABSPATH')) {
  exit;
}

$parts = isset($parts) && is_array($parts) ? $parts : array();
?>

<?php echo isset($parts['sg_slide_cart_content_header']) ? $parts['sg_slide_cart_content_header'] : ''; ?>

<div class="cart-scroll-content" data-sg-fragment="items">
  <?php echo isset($parts['sg_slide_cart_content_items']) ? $parts['sg_slide_cart_content_items'] : ''; ?>
</div>

<div class="sg-sc-fbt-section" data-sg-fragment="fbt">
  <?php echo isset($parts['sg_slide_cart_content_fbt']) ? $parts['sg_slide_cart_content_fbt'] : ''; ?>
</div>

<div class="cart-footer" data-sg-fragment="footer">
  <?php echo isset($parts['sg_slide_cart_content_footer']) ? $parts['sg_slide_cart_content_footer'] : ''; ?>
</div>
