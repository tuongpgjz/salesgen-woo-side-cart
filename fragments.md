# Side Cart Fragment Flow

- **WooCommerce fragments**: Woo stores the latest fragment payload in `sessionStorage` under `wc_cart_fragments_params.fragment_name` (default `wc_fragments`) with an expiry key `<fragment_name>_expires` and a cart hash key `wc_cart_fragments_params.cart_hash_key` (default `wc_cart_hash`). It also writes the cart hash to the `woocommerce_cart_hash` cookie.

- **When fragments refresh**: Any add/remove/qty change triggers `WC_AJAX::get_refreshed_fragments()`, which returns updated fragments and rewrites the sessionStorage entry + expiry + cart hash. On page load, Woo will auto-fetch fragments if the storage is missing/expired or hashes mismatch.

- **Side cart usage** (`assets/js/side-cart.js`):
  1) On cart open, `getStoredSideCartFragment()` reads sessionStorage, checks expiry, and compares stored cart hash to the `woocommerce_cart_hash` cookie.  
  2) If `sg_slide_cart_content` exists and hashes are aligned, it renders immediately from storage (no extra request).  
  3) If missing/stale, it falls back to our AJAX `sg_get_side_cart`, shows the spinner/dark backdrop, and then renders fresh HTML.

- **Why this matters**: Avoids multiple AJAX hits on cached pages while keeping the side cart fresh whenever Woo updates fragments. If Woo marks fragments stale (expired or hash mismatch), we automatically fetch new content.***
