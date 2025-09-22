<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>


<div class="header-menu">

    <!-- Mobile Menu Toggle -->
    <div class="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
    </div>

    <!-- Logo -->
    <div class="header-logo">
        <a href="<?php echo esc_url(home_url('/')); ?>">
            <?php 
            // Show custom site icon (Customizer)
            $site_icon = get_theme_mod('mytheme_header_logo');
            if ($site_icon) {
                echo '<img src="' . esc_url($site_icon) . '" alt="' . esc_attr(get_bloginfo('name')) . '">';
            } else {
                bloginfo('name'); // fallback text
            }
            ?>
        </a>
    </div>

    <!-- Search -->
    <div class="header-search">
        <form role="search" method="get" class="woocommerce-product-search" action="<?php echo esc_url(home_url('/')); ?>">
            <input type="search" class="search-field"
                placeholder="<?php esc_attr_e('Search for products', 'woocommerce'); ?>"
                value="<?php echo get_search_query(); ?>" name="s" />
            
            <!-- Category Dropdown -->
            <select name="product_cat" class="search-category">
                <option value=""><?php _e('SELECT CATEGORY', 'mytheme'); ?></option>
                <?php
                $terms = get_terms(array(
                    'taxonomy'   => 'product_cat',
                    'hide_empty' => true,
                ));
                if (!empty($terms) && !is_wp_error($terms)) {
                    foreach ($terms as $term) {
                        echo '<option value="' . esc_attr($term->slug) . '">' . esc_html($term->name) . '</option>';
                    }
                }
                ?>
            </select>

            <button type="submit" class="search-submit">
                <i class="fas fa-search"></i>
            </button>
        </form>

        
    </div>

    <!-- Right Icons -->
    <div class="header-icons">

        <!-- Login/Register -->
        <?php 
        $login_link = get_theme_mod('mytheme_login_link', '#'); 
        ?>
        <a href="<?php echo esc_url($login_link); ?>"><?php _e('LOGIN / REGISTER', 'mytheme'); ?></a>

        <!-- Wishlist -->
        <?php 
        $wishlist_link = get_theme_mod('mytheme_wishlist_link', '#'); 
        ?>
        <a href="<?php echo esc_url($wishlist_link); ?>" class="wishlist-icon">
            <i class="far fa-heart"></i>
        </a>

        <!-- Compare -->
        <?php 
        $compare_link = get_theme_mod('mytheme_compare_link', '#'); 
        ?>
        <a href="<?php echo esc_url($compare_link); ?>" class="compare-icon">
            <i class="fas fa-random"></i>
        </a>

        <!-- Cart -->
        <?php 
        $cart_link = get_theme_mod('mytheme_cart_link', wc_get_cart_url()); 
        $cart_count = WC()->cart->get_cart_contents_count();
        $cart_total = WC()->cart->get_cart_total();
        ?>
        <a href="<?php echo esc_url($cart_link); ?>" class="cart-icon">
            <i class="fas fa-shopping-bag"></i>
            <?php if ($cart_count > 0): ?>
                <span class="cart-count"><?php echo esc_html($cart_count); ?></span>
            <?php endif; ?>
            <span class="cart-total"><?php echo wp_kses_post($cart_total); ?></span>
        </a>

    </div>
</div>
