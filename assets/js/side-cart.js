jQuery(document).ready(function ($) {
  'use strict';

  var SalesGenSideCart = {
    isFetchingCart: false,

    init: function () {
      this.bindEvents();
      this.initCoupon();
      this.initAddToCart();
    },

    bindEvents: function () {
      // Open/Close Side Cart
      $(document).on('click', '.sg-slide-cart-close, .sg-slide-cart-overlay', this.closeCart);

      // Quantity Change
      $(document).on('click', '.sg-qty-btn', this.changeQuantity);
      $(document).on('change', '.sg-qty-input', this.updateQuantity);

      // Remove Item
      $(document).on('click', '.sg-remove-item', this.removeItem);

      // Manual Open Trigger
      $(document).on('click', '.sg-open-side-cart', this.openCart);

      // Custom Open Handler from Settings
      if (salesgen_side_cart_params.open_handler_class) {
        $(document).on('click', salesgen_side_cart_params.open_handler_class, this.openCart);
      }

      // Listen for WC fragments refresh to open cart if valid
      $(document.body).on('wc_fragments_refreshed', function () {
        // Optional: auto open if we just added? 
        // The ajax handler usually opens it.
      });
    },

    openCart: function (e) {
      var options = arguments.length > 1 ? arguments[1] : undefined;
      if (e && e.preventDefault) e.preventDefault();
      $('.sg-slide-cart-wrapper').addClass('active');
      $('body').addClass('sg-slide-cart-open');

      var skipRefresh = options && options.skipRefresh;
      if (!skipRefresh) {
        var cached = SalesGenSideCart.getStoredSideCartFragment();
        if (cached) {
          $('.sg-slide-cart-right').removeClass('sg-loading').html(cached);
        } else {
          SalesGenSideCart.fetchSideCartContent();
        }
      }
    },

    closeCart: function (e) {
      if (e) e.preventDefault();
      $('.sg-slide-cart-wrapper').removeClass('active');
      $('body').removeClass('sg-slide-cart-open');
    },

    changeQuantity: function (e) {
      e.preventDefault();
      var $btn = $(this);
      var $input = $btn.siblings('.sg-qty-input');
      var currentVal = parseFloat($input.val());
      var step = parseFloat($input.attr('step')) || 1;
      var min = parseFloat($input.attr('min')) || 0;
      var max = parseFloat($input.attr('max'));

      var newVal = currentVal;

      if ($btn.hasClass('plus')) {
        newVal = currentVal + step;
        if (max && newVal > max) newVal = max;
      } else {
        newVal = currentVal - step;
        if (newVal < min) newVal = min;
      }

      $input.val(newVal).trigger('change');
    },

    updateQuantity: function (e) {
      var $input = $(this);
      var newVal = $input.val();
      var cart_item_key = $input.data('cart_item_key');

      if (!cart_item_key) return;

      SalesGenSideCart.ajaxUpdateCart(cart_item_key, newVal);
    },

    ajaxUpdateCart: function (cart_item_key, qty) {
      $('.cart-scroll-content').addClass('loading');

      $.ajax({
        type: 'POST',
        url: salesgen_side_cart_params.ajax_url,
        data: {
          action: 'salesgen_update_cart_qty',
          cart_item_key: cart_item_key,
          qty: qty
        },
        success: function (response) {
          if (response && response.fragments) {
            $(document.body).trigger('wc_fragment_refresh');
            $('.sg-slide-cart-right').html(response.fragments['sg_slide_cart_content']);
          }
          $('.cart-scroll-content').removeClass('loading');
        },
        error: function () {
          $('.cart-scroll-content').removeClass('loading');
        }
      });
    },

    removeItem: function (e) {
      e.preventDefault();
      var $btn = $(this);
      var cart_item_key = $btn.data('cart_item_key');

      SalesGenSideCart.ajaxUpdateCart(cart_item_key, 0);
    },

    fetchSideCartContent: function () {
      var $container = $('.sg-slide-cart-right');
      if (!$container.length || SalesGenSideCart.isFetchingCart) {
        return;
      }

      SalesGenSideCart.isFetchingCart = true;
      $container.addClass('sg-loading').html('<div class="sg-side-cart-loading" aria-live="polite"><div class="sg-spinner" aria-hidden="true"></div></div>');

      $.ajax({
        type: 'POST',
        url: salesgen_side_cart_params.ajax_url,
        data: { action: 'sg_get_side_cart' },
        dataType: 'html',
        success: function (response) {
          if (response) {
            $container.html(response);
          }
        },
        error: function () {
          $container.html('<div class="sg-side-cart-loading">Unable to load cart.</div>');
        },
        complete: function () {
          SalesGenSideCart.isFetchingCart = false;
          $container.removeClass('sg-loading');
        }
      });
    },

    getStoredSideCartFragment: function () {
      if (typeof wc_cart_fragments_params === 'undefined' || !window.sessionStorage) {
        return null;
      }

      var fragmentName = wc_cart_fragments_params.fragment_name || 'wc_fragments';
      var expiresName = fragmentName + '_expires';
      var hashKey = wc_cart_fragments_params.cart_hash_key || 'wc_cart_hash';

      try {
        var expires = sessionStorage.getItem(expiresName);
        if (expires && Date.now() > parseInt(expires, 10)) {
          return null;
        }

        var fragments = sessionStorage.getItem(fragmentName);
        if (!fragments) {
          return null;
        }

        var cartHash = sessionStorage.getItem(hashKey);
        var cookieHash = (typeof Cookies !== 'undefined' && Cookies.get) ? Cookies.get('woocommerce_cart_hash') : null;

        // If hashes exist and don't match, consider stale.
        if (cartHash && cookieHash && cartHash !== cookieHash) {
          return null;
        }

        var parsed = JSON.parse(fragments);
        if (parsed && parsed['sg_slide_cart_content']) {
          return parsed['sg_slide_cart_content'];
        }
      } catch (err) {
        return null;
      }

      return null;
    },

    initCoupon: function () {
      $(document).on('click', '.coupon-toggle', function () {
        $('.sg-coupon-section').slideToggle();
      });

      $(document).on('click', '.sg-apply-coupon-btn', function (e) {
        e.preventDefault();
        var code = $('input[name="coupon_code"]').val();
        if (!code) return;

        var $container = $('.cart-scroll-content');
        $container.addClass('loading');

        $.ajax({
          type: 'POST',
          url: salesgen_side_cart_params.ajax_url,
          data: {
            action: 'woocommerce_apply_coupon',
            coupon_code: code,
            security: salesgen_side_cart_params.wc_ajax_url ? '' : (typeof wc_cart_params !== 'undefined' ? wc_cart_params.apply_coupon_nonce : '')
          },
          success: function (resp) {
            $(document.body).trigger('wc_fragment_refresh');
            $container.removeClass('loading');
          }
        });
      });
    },

    /* AJAX Add To Cart Logic */
    initAddToCart: function () {
      // Target single product forms
      var $forms = $('form.cart');

      if ($forms.length > 0) {
        $forms.each(function () {
          new SalesGenAddToCartForm($(this));
        });
      }
    }
  };

  /**
   * Class to handle Single Product Add To Cart via AJAX
   */
  var SalesGenAddToCartForm = function ($form) {
    this.$form = $form;
    this.$btn = $form.find('.single_add_to_cart_button'); // The real submit button

    // Exclude some buttons if needed (like buy now if handled separately)
    if (this.$btn.length === 0) return;

    this.bindEvents();
  };

  SalesGenAddToCartForm.prototype.bindEvents = function () {
    var self = this;
    this.$form.on('submit', function (e) {
      self.onSubmit(e);
    });
  };

  SalesGenAddToCartForm.prototype.onSubmit = function (e) {
    e.preventDefault();

    // Check if button is disabled
    if (this.$btn.is('.disabled')) {
      return;
    }

    var self = this;
    var formData = new FormData(this.$form[0]);

    // Add action
    formData.append('action', 'sg_woo_ajax_add_to_cart'); // Using the same action name as requested/planned

    // Ensure product_id is present if not in form
    if (!formData.has('product_id')) {
      formData.append('product_id', this.$btn.val());
    }

    // Add loading state
    this.$btn.addClass('loading');

    $.ajax({
      url: salesgen_side_cart_params.ajax_url,
      data: formData,
      type: 'POST',
      contentType: false,
      processData: false,
      success: function (response) {
        self.$btn.removeClass('loading');

        if (response.error && response.product_url) {
          window.location = response.product_url;
          return;
        }

        // Trigger fragments update
        if (response.fragments) {
          var cart_hash = response.cart_hash || '';
          $(document.body).trigger('added_to_cart', [response.fragments, cart_hash, self.$btn]);

          var hasSideCartFragment = !!response.fragments['sg_slide_cart_content'];

          // Manually update if needed, though 'added_to_cart' trigger usually handles it via common wc logic.
          // But we want to ensure OUR side cart opens and updates.
          if (hasSideCartFragment) {
            $('.sg-slide-cart-right').html(response.fragments['sg_slide_cart_content']);
          }

          SalesGenSideCart.openCart(null, { skipRefresh: hasSideCartFragment });
        }
      },
      error: function () {
        self.$btn.removeClass('loading');
      }
    });
  };

  SalesGenSideCart.init();
  window.SalesGenSideCart = SalesGenSideCart;

});
