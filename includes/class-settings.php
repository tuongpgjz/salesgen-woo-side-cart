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
    add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue_assets'));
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

  public static function enqueue_assets($hook)
  {
    if ($hook !== 'settings_page_salesgen-woo-side-cart') {
      return;
    }

    wp_enqueue_style('wp-color-picker');
    wp_enqueue_script('wp-color-picker');

    wp_enqueue_style(
      'salesgen-woo-side-cart-admin-css',
      SG_WOO_SIDE_CART_URL . 'assets/css/admin.css',
      array(),
      SG_WOO_SIDE_CART_VERSION
    );

    wp_enqueue_script(
      'salesgen-woo-side-cart-admin-js',
      SG_WOO_SIDE_CART_URL . 'assets/js/admin.js',
      array('jquery', 'wp-color-picker'),
      SG_WOO_SIDE_CART_VERSION,
      true
    );
  }


  public static function options_page_html()
  {
    if (!current_user_can('manage_options')) {
      return;
    }
    $is_enabled = get_option('salesgen_woo_side_cart_enabled', 'yes') === 'yes';
    ?>
    <div class="wrap sg-admin-wrap">
      <h1>Side Cart Lite</h1>
      <div class="sg-admin-hero">
        <div class="sg-hero-text">
          <div class="sg-badge">SalesGen</div>
          <h2 class="sg-title">Side Cart Lite</h2>
          <p class="sg-subtitle">Modern slide-out cart, AJAX powered with Woo fragments.</p>
          <div class="sg-hero-meta">
            <span class="sg-meta-chip">Version <?php echo esc_html(SG_WOO_SIDE_CART_VERSION); ?></span>
          </div>
        </div>
        <div class="sg-hero-actions">
          <a href="https://woocommerce.com/products/" class="button button-primary" target="_blank" rel="noopener">Docs</a>
          <a href="https://wordpress.org/support/plugins/" class="button" target="_blank" rel="noopener">Support</a>
        </div>
      </div>

      <form action="options.php" method="post" class="sg-settings-form">
        <?php
        settings_fields('salesgen_woo_side_cart_options');
        do_settings_sections('salesgen_woo_side_cart_options');
        ?>

        <div class="sg-card-grid">
          <div class="sg-card">
            <div class="sg-card-header">
              <div>
                <p class="sg-eyebrow">Side Cart Settings</p>
              </div>
              
            </div>
            <div class="sg-field">
              <label for="sg-enable-side-cart">Enable</label>
              <div class="sg-toggle">
                  <input type="hidden" name="salesgen_woo_side_cart_enabled" value="no" />
                  <input type="checkbox" id="sg-enable-side-cart" name="salesgen_woo_side_cart_enabled" value="yes" <?php checked('yes', get_option('salesgen_woo_side_cart_enabled', 'yes')); ?> />
                  <label for="sg-enable-side-cart"></label>
                </div>
            </div>
            <div class="sg-field">
              <label for="sg-btn-color">Checkout & primary button color</label>
              <input type="text" id="sg-btn-color" name="salesgen_woo_side_cart_btn_color"
                value="<?php echo esc_attr(get_option('salesgen_woo_side_cart_btn_color', '#1fa48d')); ?>"
                class="sg-color" data-default-color="#1fa48d" />
            </div>

            <div class="sg-field">
              <label for="sg-open-handler">Open cart class handler</label>
              <input type="text" id="sg-open-handler" name="salesgen_woo_side_cart_open_handler_class"
                value="<?php echo esc_attr(get_option('salesgen_woo_side_cart_open_handler_class', '.header-cart-link')); ?>" />
              <p class="description">Elements matching this selector will open the side cart.</p>
            </div>

            <div class="sg-field">
              <label for="sg-checkout-label">Checkout button label</label>
              <input type="text" id="sg-checkout-label" name="salesgen_woo_side_cart_checkout_label"
                value="<?php echo esc_attr(get_option('salesgen_woo_side_cart_checkout_label', 'Checkout')); ?>" />
            </div>
          </div>

          <div class="sg-card">
            <div class="sg-card-header">
              <div>
                <p class="sg-eyebrow">Floating Cart Icon</p>
              </div>
            </div>
            <div class="sg-field">
              <label for="sg-enable-icon">Enable</label>
              <div class="sg-toggle">
                <input type="hidden" name="salesgen_woo_side_cart_icon_enabled" value="no" />
                <input type="checkbox" id="sg-enable-icon" name="salesgen_woo_side_cart_icon_enabled" value="yes" <?php checked('yes', get_option('salesgen_woo_side_cart_icon_enabled', 'no')); ?> />
                <label for="sg-enable-icon"></label>
              </div>
            </div>

            <div class="sg-field">
              <label for="sg-icon-color">Icon background color</label>
              <input type="text" id="sg-icon-color" name="salesgen_woo_side_cart_icon_color"
                value="<?php echo esc_attr(get_option('salesgen_woo_side_cart_icon_color', '#1fa48d')); ?>"
                class="sg-color" data-default-color="#1fa48d" />
              <p class="description">Icon stroke auto-contrasts based on this color.</p>
            </div>

            <div class="sg-field sg-inline">
              <div>
                <label for="sg-icon-position">Position</label>
                <select id="sg-icon-position" name="salesgen_woo_side_cart_icon_position">
                  <option value="bottom-right" <?php selected(get_option('salesgen_woo_side_cart_icon_position', 'bottom-right'), 'bottom-right'); ?>>Bottom Right</option>
                  <option value="bottom-left" <?php selected(get_option('salesgen_woo_side_cart_icon_position', 'bottom-right'), 'bottom-left'); ?>>Bottom Left</option>
                </select>
              </div>
              <div>
                <label for="sg-icon-size">Size</label>
                <select id="sg-icon-size" name="salesgen_woo_side_cart_icon_size">
                  <option value="small" <?php selected(get_option('salesgen_woo_side_cart_icon_size', 'medium'), 'small'); ?>>Small</option>
                  <option value="medium" <?php selected(get_option('salesgen_woo_side_cart_icon_size', 'medium'), 'medium'); ?>>Medium</option>
                  <option value="large" <?php selected(get_option('salesgen_woo_side_cart_icon_size', 'medium'), 'large'); ?>>Large</option>
                </select>
              </div>
            </div>
          </div>

          <div class="sg-card sg-card-tertiary">
            <div class="sg-card-header">
              <div>
                <p class="sg-eyebrow">Need more?</p>
                <h2>Other plugins</h2>
              </div>
            </div>
            <div class="sg-links">
              <a href="#" target="_blank" rel="noopener" class="sg-link-row">
                <span class="sg-link-title">SalesGen Upsell Suite</span>
                <span class="sg-link-desc">Boost AOV with bundles and upsells.</span>
              </a>
              <a href="#" target="_blank" rel="noopener" class="sg-link-row">
                <span class="sg-link-title">SalesGen Recommendations</span>
                <span class="sg-link-desc">Personalized product suggestions for Woo.</span>
              </a>
              <a href="#" target="_blank" rel="noopener" class="sg-link-row">
                <span class="sg-link-title">SalesGen Checkout Boost</span>
                <span class="sg-link-desc">One-page checkout + timers and trust badges.</span>
              </a>
            </div>
            <p class="description">Swap these links with your own plugin pages.</p>
          </div>
        </div>

        <div class="sg-actions">
          <?php submit_button('Save settings', 'primary', 'submit', false); ?>
          <span class="sg-hint">Changes take effect immediately on the next page load.</span>
        </div>
      </form>
    </div>
    <?php
  }
}
