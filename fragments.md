# Side Cart Fragment Flow

- **WooCommerce fragments**: Core writes fragments to `sessionStorage` under `wc_cart_fragments_params.fragment_name` (default `wc_fragments`) plus `<fragment_name>_expires` and the hash key `wc_cart_fragments_params.cart_hash_key` (default `wc_cart_hash`). Hash also lives in the `woocommerce_cart_hash` cookie.

- **Read path** (implemented in `assets/js/side-cart.js`): On side-cart open we read the Woo fragment store, respect its expiry, and confirm the stored hash matches the cookie. If the side-cart fragments (`sg_slide_cart_content*`) are fresh, we render immediately without an extra request. If missing/expired/hash-mismatch, we fall back to `sg_get_side_cart` AJAX and show a spinner.

- **Write path**: Whenever we get fragments back (Woo fragment refresh, add-to-cart/qty change, or our coupon AJAX), we merge the side-cart fragments into the Woo fragment store, bump the hash, and set `<fragment_name>_expires` to 1 hour. After storing we fire `wc_fragments_refreshed` so other plugins that listen on that event stay in sync.

- **Fragments we set**:  
  - `sg_slide_cart_content_header`  
  - `sg_slide_cart_content_items`  
  - `sg_slide_cart_content_footer`  
  - `sg_slide_cart_content_coupon_msg`  
  - `sg_slide_cart_content_fbt` (placeholder)  
  - `sg_slide_cart_content` (full HTML, compatibility)  
  - `span.sg-cart-count` (floating icon badge)

- **Why this matters**: We piggyback on Woo’s fragment cache so cached pages don’t spam AJAX, while still honoring Woo’s staleness rules (hash + expiry). The side cart renders instantly when cached, and refreshes itself automatically when Woo says the cart changed.
