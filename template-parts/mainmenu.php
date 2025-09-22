<?php

/**
 * Template Part: Main Menu
 */

// Get WooCommerce categories
$categories = get_terms(array(
    'taxonomy'   => 'product_cat',
    'hide_empty' => true,
));
?>

<nav class="main-menu-wrapper" style="padding: 0 11%;">
    <ul class="main-menu">

        <div class="menu-items-display-flex">
            <!-- Browse Categories -->
        <li class="menu-item browse-categories">
            <a href="#" class="browse-toggle">
                <span class="menu-icon">&#9776;</span>
                BROWSE CATEGORIES
                <span class="dropdown-icon">&#9662;</span>
            </a>

            <!-- Categories Dropdown -->
            <ul class="categories-dropdown">
                <?php foreach ($categories as $cat): ?>
                    <li class="category-item">
                        <a href="<?php echo get_term_link($cat); ?>">
                            <?php echo esc_html($cat->name); ?>
                        </a>

                        <!-- Products under category -->
                        <ul class="category-products">
                            <?php
                            $products = wc_get_products(array(
                                'limit' => 5,
                                'status' => 'publish',
                                'category' => array($cat->slug),
                            ));
                            foreach ($products as $product):
                            ?>
                                <li>
                                    <a href="<?php echo get_permalink($product->get_id()); ?>">
                                        <?php echo $product->get_name(); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endforeach; ?>
            </ul>
        </li>

        <!-- WP Main Menu -->
        <li class="menu-item mainmenu-row">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'main-menu',
            'container'      => false,
            'menu_class'     => 'mainmenu-row', // custom flex class
            'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
        ));
        ?>
        </li>
        </div>


        <div class="menu-items-display-flex">
            <!-- Special Offer -->
        <li class="menu-item special-offer">
            <a href="<?php echo esc_url(get_theme_mod('special_offer_link', '#')); ?>">
                Special Offer
            </a>
        </li>

        <!-- Purchase Theme -->
        <li class="menu-item purchase-theme">
            <a href="<?php echo esc_url(get_theme_mod('purchase_theme_link', '#')); ?>">
                Purchase Theme
            </a>
        </li>
        </div>
    </ul>
</nav>