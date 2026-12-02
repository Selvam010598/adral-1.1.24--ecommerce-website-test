</main>
<footer class="site-footer">
    <div class="tz-container tz-footer-grid">
        <div><h2>Tech<span>Zone</span></h2><p><?php esc_html_e('Purposeful technology, clear advice, and a checkout you can trust.', 'techzone'); ?></p></div>
        <div><h3><?php esc_html_e('Shop', 'techzone'); ?></h3><ul><li><a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"><?php esc_html_e('All products', 'techzone'); ?></a></li><li><a href="<?php echo esc_url(wc_get_cart_url()); ?>"><?php esc_html_e('Cart', 'techzone'); ?></a></li><li><a href="<?php echo esc_url(wc_get_checkout_url()); ?>"><?php esc_html_e('Checkout', 'techzone'); ?></a></li></ul></div>
        <div><h3><?php esc_html_e('Help', 'techzone'); ?></h3><ul><li><a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>"><?php esc_html_e('My account', 'techzone'); ?></a></li><li><a href="<?php echo esc_url(home_url('/contact')); ?>"><?php esc_html_e('Contact', 'techzone'); ?></a></li></ul></div>
    </div>
    <div class="tz-container"><p class="tz-copyright">© <?php echo esc_html(wp_date('Y')); ?> TechZone. <?php esc_html_e('Built on WordPress and WooCommerce.', 'techzone'); ?></p></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
