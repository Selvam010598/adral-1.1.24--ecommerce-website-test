<?php

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

function techzone_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    register_nav_menus([
        'primary' => __('Primary menu', 'techzone'),
        'footer' => __('Footer menu', 'techzone'),
    ]);
}
add_action('after_setup_theme', 'techzone_setup');

function techzone_assets(): void
{
    wp_enqueue_style('techzone-style', get_stylesheet_uri(), [], '1.0.0');
}
add_action('wp_enqueue_scripts', 'techzone_assets');

function techzone_menu_fallback(): void
{
    echo '<ul>';
    wp_list_categories([
        'taxonomy' => 'product_cat',
        'title_li' => '',
        'hide_empty' => false,
        'depth' => 1,
    ]);
    echo '</ul>';
}

function techzone_wishlist_ids(int $user_id): array
{
    $ids = get_user_meta($user_id, '_techzone_wishlist', true);
    return is_array($ids) ? array_values(array_unique(array_map('absint', $ids))) : [];
}

function techzone_wishlist_button(): void
{
    if (!function_exists('wc_get_product') || !is_product()) {
        return;
    }

    $product_id = get_the_ID();
    if (!is_user_logged_in()) {
        printf('<p class="tz-wishlist"><a class="button" href="%s">%s</a></p>', esc_url(wp_login_url(get_permalink($product_id))), esc_html__('Sign in to save to wishlist', 'techzone'));
        return;
    }

    $saved = in_array($product_id, techzone_wishlist_ids(get_current_user_id()), true);
    printf(
        '<form class="tz-wishlist" method="post"><input type="hidden" name="techzone_wishlist_product" value="%d"><input type="hidden" name="techzone_wishlist_action" value="%s">%s<button class="%s" type="submit">%s</button></form>',
        esc_attr($product_id),
        esc_attr($saved ? 'remove' : 'add'),
        wp_nonce_field('techzone_wishlist', 'techzone_wishlist_nonce', true, false),
        $saved ? 'is-saved' : '',
        esc_html($saved ? __('Saved to wishlist', 'techzone') : __('Save to wishlist', 'techzone'))
    );
}
add_action('woocommerce_after_add_to_cart_form', 'techzone_wishlist_button');

function techzone_handle_wishlist(): void
{
    if (!is_user_logged_in() || empty($_POST['techzone_wishlist_product']) || empty($_POST['techzone_wishlist_nonce'])) {
        return;
    }

    if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['techzone_wishlist_nonce'])), 'techzone_wishlist')) {
        wp_die(esc_html__('Invalid wishlist request.', 'techzone'));
    }

    $product_id = absint($_POST['techzone_wishlist_product']);
    if (!$product_id || 'product' !== get_post_type($product_id)) {
        return;
    }

    $user_id = get_current_user_id();
    $ids = techzone_wishlist_ids($user_id);
    if ('remove' === sanitize_key(wp_unslash($_POST['techzone_wishlist_action'] ?? ''))) {
        $ids = array_values(array_diff($ids, [$product_id]));
    } elseif (!in_array($product_id, $ids, true)) {
        $ids[] = $product_id;
    }

    update_user_meta($user_id, '_techzone_wishlist', $ids);
    wp_safe_redirect(wp_get_referer() ?: get_permalink($product_id));
    exit;
}
add_action('template_redirect', 'techzone_handle_wishlist');

function techzone_wishlist_endpoint(): void
{
    add_rewrite_endpoint('wishlist', EP_ROOT | EP_PAGES);
}
add_action('init', 'techzone_wishlist_endpoint');

function techzone_account_menu(array $items): array
{
    $logout = $items['customer-logout'] ?? null;
    unset($items['customer-logout']);
    $items['wishlist'] = __('Wishlist', 'techzone');
    if ($logout) {
        $items['customer-logout'] = $logout;
    }
    return $items;
}
add_filter('woocommerce_account_menu_items', 'techzone_account_menu');

function techzone_wishlist_content(): void
{
    $ids = techzone_wishlist_ids(get_current_user_id());
    echo '<h2>' . esc_html__('Wishlist', 'techzone') . '</h2>';
    if (!$ids) {
        echo '<p>' . esc_html__('You have not saved any products yet.', 'techzone') . '</p>';
        return;
    }
    echo do_shortcode('[products ids="' . esc_attr(implode(',', $ids)) . '" columns="4"]');
}
add_action('woocommerce_account_wishlist_endpoint', 'techzone_wishlist_content');

function techzone_register_wishlist_query_var(array $vars): array
{
    $vars[] = 'wishlist';
    return $vars;
}
add_filter('woocommerce_get_query_vars', 'techzone_register_wishlist_query_var');

function techzone_flush_rewrites(): void
{
    techzone_wishlist_endpoint();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'techzone_flush_rewrites');
