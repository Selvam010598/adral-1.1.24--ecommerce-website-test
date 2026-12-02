<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="TechZone is your destination for thoughtfully selected electronics, expert support, and secure online shopping.">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <div class="tz-topbar"><div class="tz-container"><span><?php esc_html_e('Secure checkout · Support when you need it', 'techzone'); ?></span><a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>"><?php esc_html_e('Track your order', 'techzone'); ?></a></div></div>
    <div class="tz-container tz-header-main">
        <div class="site-branding"><a class="site-title" href="<?php echo esc_url(home_url('/')); ?>">Tech<span>Zone</span></a></div>
        <div class="tz-search"><?php get_product_search_form(); ?></div>
        <div class="tz-actions">
            <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>"><?php esc_html_e('Account', 'techzone'); ?></a>
            <a href="<?php echo esc_url(wc_get_cart_url()); ?>"><?php printf(esc_html__('Cart (%d)', 'techzone'), WC()->cart ? WC()->cart->get_cart_contents_count() : 0); ?></a>
        </div>
    </div>
    <nav class="main-navigation" aria-label="<?php esc_attr_e('Primary menu', 'techzone'); ?>"><div class="tz-container"><?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'techzone_menu_fallback']); ?></div></nav>
</header>
<main class="site-main">
