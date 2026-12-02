# TechZone WordPress Commerce

A production-oriented WordPress and WooCommerce storefront deployment. Products, customers, stock, orders, reviews, coupons, payment states, and delivery details are persisted by WordPress and WooCommerce in MySQL.

## Requirements

- PHP 8.1–8.3 with `mysqli`, `curl`, `zip`, `gd` or `imagick`, and `mbstring`
- MySQL 8.0+ or MariaDB 10.6+
- Apache with `mod_rewrite`, or Nginx + PHP-FPM
- WordPress 6.5+ and WooCommerce 8.8+

## Install without Docker

1. Create a MySQL database and a restricted database user.
2. Download WordPress into the repository root:
   ```sh
   curl -LO https://wordpress.org/latest.tar.gz
   tar -xzf latest.tar.gz --strip-components=1
   rm latest.tar.gz
   ```
3. Copy `wp-config-sample.php` to `wp-config.php` and set the database values from your environment. Do not commit `wp-config.php`.
4. Install WordPress at `/wp-admin/install.php`.
5. In WordPress Admin, install and activate WooCommerce. The setup wizard creates the required pages and WooCommerce database tables.
6. Activate the **TechZone** theme in Appearance → Themes.
7. In WooCommerce → Settings, configure test payment methods, shipping zones, tax, email, and currency. Enable Cash on Delivery only for the appropriate shipping methods.
8. Set the Site Health permalink setting to **Post name**.

## Database model

WordPress owns users, roles, authentication, nonces, password hashing and content. WooCommerce uses its native schema and CRUD layer for products, variations, inventory, orders, addresses, coupons, payment and refund records. No application data is stored in browser storage.

- Users and customer profile metadata: `wp_users`, `wp_usermeta`
- Products, variations, categories and reviews: `wp_posts`, `wp_postmeta`, `wp_terms`, `wp_term_taxonomy`, `wp_term_relationships`, `wp_comments`, `wp_commentmeta`
- WooCommerce order, order addresses, order items, inventory and operational lookup records: WooCommerce custom order tables when HPOS is enabled, otherwise native WordPress order posts and metadata

Enable **High-Performance Order Storage** in WooCommerce → Settings → Advanced → Features after confirming extension compatibility.

## Theme capabilities

- Responsive catalogue, category browsing, price/rating/stock filters, sorting and pagination
- Product image galleries, discount pricing, reviews, availability, variations and related products
- Native WooCommerce cart, checkout, account, saved addresses, order history and tracking
- Authenticated wishlist persisted as user metadata; signed-out visitors are directed to login
- WooCommerce administration for inventory, products, coupons, orders, refunds, payments, customers and reports

## CI

GitHub Actions runs PHP syntax checks and validates WordPress theme headers on pushes and pull requests. Configure deployment secrets in GitHub Actions before adding a production deployment workflow.
