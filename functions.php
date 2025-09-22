<?php
function mytheme_enqueue_scripts()
{
    wp_enqueue_style(
        'mytheme-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_scripts');



// Enqueue Shop Section CSS on shop & product category/tag pages
add_action('wp_enqueue_scripts', function () {
    if (function_exists('is_shop') && (is_shop() || is_product_taxonomy())) {
        $css_rel  = '/assets/css/shop-section.css';
        $css_path = get_stylesheet_directory() . $css_rel;

        wp_enqueue_style(
            'shop-section',
            get_stylesheet_directory_uri() . $css_rel,
            array(),
            file_exists($css_path) ? filemtime($css_path) : null
        );

        add_action('wp_enqueue_scripts', function () {
            // Only load on the main shop page
            if (function_exists('is_shop') && is_shop()) {
                wp_enqueue_script(
                    'mytheme-archive-product', // handle
                    get_stylesheet_directory_uri() . '/assets/js/archive-product.js', // file
                    array(), // dependencies (add 'jquery' here if needed)
                    '1.0',   // version
                    true     // load in footer
                );
            }
        });
    }
});



add_action('wp_enqueue_scripts', function () {
    // enqueue after Woodmart’s styles so yours can override
    wp_enqueue_style(
        'child-shop-cards',
        get_stylesheet_directory_uri() . '/assets/css/shop-cards.css',
        array('woodmart-style'), // depend on main theme stylesheet
        filemtime(get_stylesheet_directory() . '/assets/css/shop-cards.css')
    );
});


add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    // WooCommerce
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
});

// Enqueue your CSS/JS
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('theme', get_stylesheet_uri(), [], '1.0');
});


// Register menu
function mytheme_register_menus()
{
    register_nav_menus(array(
        'main-menu' => __('Main Menu', 'mycustomtheme'),
    ));
    // Enqueue header-topbar.css only
    wp_enqueue_style(
        'header-topbar',
        get_template_directory_uri() . '/assets/css/header-topbar.css',
        array(),
        '1.0'
    );

    add_action('wp_enqueue_scripts', function () {
        if (function_exists('is_shop') && (is_shop() || is_product_taxonomy())) {

            // Archive product CSS
            wp_enqueue_style(
                'archive-product-style',
                get_template_directory_uri() . '/assets/css/archive-product.css',
                array(),
                filemtime(get_template_directory() . '/assets/css/archive-product.css')
            );

            // Archive product JS
            wp_enqueue_script(
                'archive-product-js',
                get_template_directory_uri() . '/assets/js/archive-product.js',
                array('jquery'), // remove 'jquery' if not needed
                filemtime(get_template_directory() . '/assets/js/archive-product.js'),
                true // load in footer
            );
        }
    });


    // Force 3 products per row in WooCommerce archives
    add_filter('loop_shop_columns', function () {
        return 3;
    }, 20);


    add_filter('woocommerce_enqueue_styles', function ($styles) {
        if (is_shop() || is_product_taxonomy() || is_post_type_archive('product')) {
            // Common handles: 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-general'
            unset($styles['woocommerce-layout'], $styles['woocommerce-smallscreen'], $styles['woocommerce-general']);
        }
        return $styles;
    }, 20);

    add_action('wp_enqueue_scripts', function () {
        // Adjust path to where you save post-section.css
        wp_enqueue_style('yourtheme-post-section', get_template_directory_uri() . '/assets/css/post-section.css', [], '1.0');
    });

    // always keep parent & theme styles as you normally do...
    // wp_enqueue_style('parent-style', get_template_directory_uri().'/style.css');

    if (is_post_type_archive('product') || is_tax('product_cat') || is_tax('product_tag')) {
        wp_enqueue_style(
            'child-shop',
            get_stylesheet_directory_uri() . '/assets/css/shop.css',
            [], // deps
            filemtime(get_stylesheet_directory() . '/assets/css/shop.css')
        );
    }


    // Slider Area CSS
    wp_enqueue_style(
        'mytheme-slider-style',
        get_template_directory_uri() . '/assets/css/slider-area.css',
        array(),
        filemtime(get_template_directory() . '/assets/css/slider-area.css')
    );

    wp_enqueue_style(
        'featured-category',
        get_template_directory_uri() . '/assets/css/featured-category.css', // adjust path if different
        array(),
        filemtime(get_template_directory() . '/assets/css/featured-category.css') // cache-busting
    );

    add_action('wp_enqueue_scripts', function () {
        $rel = '/assets/css/featured-products.css';
        $path = get_template_directory() . $rel;

        wp_enqueue_style(
            'featured-products',
            get_template_directory_uri() . $rel,
            array(),
            file_exists($path) ? filemtime($path) : '1.0'
        );
    });

    // js
    $js_rel  = '/assets/js/featured-products.js';
    $js_path = get_stylesheet_directory() . $js_rel;
    wp_enqueue_script(
        'featured-products',
        get_stylesheet_directory_uri() . $js_rel,
        array(),
        file_exists($js_path) ? filemtime($js_path) : '1.0',
        true // load in footer
    );

    add_action('wp_enqueue_scripts', function () {
        $rel  = '/assets/css/image-carocel.css'; // path inside your (child) theme
        $path = get_stylesheet_directory() . $rel;

        wp_enqueue_style(
            'image-carocel',
            get_stylesheet_directory_uri() . $rel,
            array(),
            file_exists($path) ? filemtime($path) : '1.0'
        );
    });

    add_action('wp_enqueue_scripts', function () {
        // CSS
        $css_rel  = '/assets/css/email-section.css';
        $css_path = get_stylesheet_directory() . $css_rel;
        wp_enqueue_style(
            'email-section',
            get_stylesheet_directory_uri() . $css_rel,
            array(),
            file_exists($css_path) ? filemtime($css_path) : '1.0'
        );

        // JS
        $js_rel  = '/assets/js/email-section.js';
        $js_path = get_stylesheet_directory() . $js_rel;
        wp_enqueue_script(
            'email-section',
            get_stylesheet_directory_uri() . $js_rel,
            array(),
            file_exists($js_path) ? filemtime($js_path) : '1.0',
            true
        );

        // pass AJAX url
        wp_localize_script('email-section', 'emailSection', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
        ));
    });


    // Enqueue custom single product stylesheet
    add_action('wp_enqueue_scripts', function () {
        if (is_product()) {
            // adjust the path to wherever you placed single-product.css
            wp_enqueue_style(
                'spc-single-product',
                get_stylesheet_directory_uri() . '/assets/css/single-product.css',
                [], // dependencies
                wp_get_theme()->get('Version')
            );
        }
    }, 20);


    // Enqueue cart stylesheet only on the Cart page
    add_action('wp_enqueue_scripts', function () {
        if (is_cart()) {
            wp_enqueue_style(
                'spc-cart',
                get_stylesheet_directory_uri() . '/assets/css/cart.css',
                array(),
                wp_get_theme()->get('Version')
            );
        }
    });


    // Enqueue checkout stylesheet only on the Checkout page
    add_action('wp_enqueue_scripts', function () {
        if (is_checkout()) {
            wp_enqueue_style(
                'spc-checkout', // handle
                get_stylesheet_directory_uri() . '/assets/css/form-checkout.css', // file path
                array(), // dependencies
                wp_get_theme()->get('Version') // version (uses theme version for cache busting)
            );
        }
    });










    // Header menu stylesheet
    wp_enqueue_style(
        'mytheme-header-menu',
        get_template_directory_uri() . '/assets/css/header-menu.css',
        array(),
        filemtime(get_template_directory() . '/assets/css/header-menu.css') // cache busting
    );
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css');

    wp_enqueue_style(
        'mainmenu-style',
        get_template_directory_uri() . '/assets/css/mainmenu.css',
        array(),
        filemtime(get_template_directory() . '/assets/css/mainmenu.css') // cache busting
    );

    add_action('wp_enqueue_scripts', function () {
        $rel  = '/assets/css/image-section.css';
        $path = get_stylesheet_directory() . $rel;
        wp_enqueue_style(
            'image-section',
            get_stylesheet_directory_uri() . $rel,
            array(),
            file_exists($path) ? filemtime($path) : '1.0'
        );
    });




    // Font Awesome
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
        array(),
        '6.5.2'
    );
}

add_action('init', 'mytheme_register_menus');


// Add Customizer options
function mytheme_customize_register($wp_customize)
{

    // Customizer setting for Free-Shipping threshold
    add_action('customize_register', function ($wp_customize) {
        $wp_customize->add_section('spc_cart_section', array(
            'title'       => __('Cart: Free Shipping Bar', 'your-textdomain'),
            'priority'    => 35,
            'description' => __('Controls the free shipping progress bar on the cart page.', 'your-textdomain'),
        ));

        // Enable/disable toggle
        $wp_customize->add_setting('spc_free_shipping_enabled', array(
            'default'           => true,
            'sanitize_callback' => 'rest_sanitize_boolean',
        ));
        $wp_customize->add_control('spc_free_shipping_enabled', array(
            'section' => 'spc_cart_section',
            'label'   => __('Enable Free Shipping Bar', 'your-textdomain'),
            'type'    => 'checkbox',
        ));

        // Threshold amount
        $wp_customize->add_setting('spc_free_shipping_threshold', array(
            'default'           => 1500, // change default if you like
            'sanitize_callback' => function ($val) {
                return floatval($val);
            },
        ));
        $wp_customize->add_control('spc_free_shipping_threshold', array(
            'section' => 'spc_cart_section',
            'label'   => __('Free Shipping Threshold (amount)', 'your-textdomain'),
            'type'    => 'number',
            'input_attrs' => array('min' => 0, 'step' => '0.01'),
        ));
    });

    // Make sure section this is 

    if (! $wp_customize->get_section('post_section')) {
        $wp_customize->add_section('post_section', [
            'title'       => __('Post Section', 'yourtextdomain'),
            'description' => __('Select exactly four posts to show in the slider.', 'yourtextdomain'),
            'priority'    => 35,
        ]);
    }

    // Section
    $wp_customize->add_section('shop_section_settings', array(
        'title'       => __('Shop Section', 'your-textdomain'),
        'priority'    => 30,
        'description' => __('Controls the shop hero background and title.', 'your-textdomain'),
    ));

    // Title
    $wp_customize->add_setting('shop_section_title', array(
        'default'           => __('Shop', 'your-textdomain'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('shop_section_title', array(
        'label'    => __('Title', 'your-textdomain'),
        'section'  => 'shop_section_settings',
        'type'     => 'text',
    ));

    // Background Image
    $wp_customize->add_setting('shop_section_bg', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control(
        $wp_customize,
        'shop_section_bg',
        array(
            'label'    => __('Background Image', 'your-textdomain'),
            'section'  => 'shop_section_settings',
            'settings' => 'shop_section_bg',
        )
    ));

    // Make sure section exists (if not, create it)
    if (! $wp_customize->get_section('email_section')) {
        $wp_customize->add_section('email_section', [
            'title'    => __('Email Section', 'yourtextdomain'),
            'priority' => 30,
        ]);
    }

    // Image control
    $wp_customize->add_setting('email_section_image', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);

    $wp_customize->add_control(new WP_Customize_Image_Control(
        $wp_customize,
        'email_section_image_control',
        [
            'label'    => __('Left Side Image', 'yourtextdomain'),
            'section'  => 'email_section',
            'settings' => 'email_section_image',
            'priority' => 5,
        ]
    ));


    // image-section
    // Section
    $wp_customize->add_section('image_section', array(
        'title'       => __('Image Section', 'your-textdomain'),
        'priority'    => 40,
        'description' => __('Controls the Image + Text section on homepage.', 'your-textdomain'),
    ));

    // Image control
    $wp_customize->add_setting('image_section_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control(
        $wp_customize,
        'image_section_image',
        array(
            'label'    => __('Right Side Image', 'your-textdomain'),
            'section'  => 'image_section',
            'settings' => 'image_section_image',
        )
    ));

    // Heading
    $wp_customize->add_setting('image_section_heading', array(
        'default'           => __('WoodMart - WooCommerce Theme', 'your-textdomain'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('image_section_heading', array(
        'label'    => __('Heading', 'your-textdomain'),
        'type'     => 'text',
        'section'  => 'image_section',
    ));

    // Subheading
    $wp_customize->add_setting('image_section_subheading', array(
        'default'           => __('ALL-IN-ONE ECOMMERCE SOLUTION', 'your-textdomain'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('image_section_subheading', array(
        'label'    => __('Subheading', 'your-textdomain'),
        'type'     => 'text',
        'section'  => 'image_section',
    ));

    // Description
    $wp_customize->add_setting('image_section_desc', array(
        'default'           => __('WoodMart WooCommerce theme for WordPress is the only thing you need to create your perfect online store.', 'your-textdomain'),
        'sanitize_callback' => 'wp_kses_post',
    ));
    $wp_customize->add_control('image_section_desc', array(
        'label'    => __('Description', 'your-textdomain'),
        'type'     => 'textarea',
        'section'  => 'image_section',
    ));

    // Button 1
    $wp_customize->add_setting('image_section_btn1_text', array(
        'default'           => __('READ MORE', 'your-textdomain'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('image_section_btn1_text', array(
        'label'    => __('Button 1 Text', 'your-textdomain'),
        'type'     => 'text',
        'section'  => 'image_section',
    ));
    $wp_customize->add_setting('image_section_btn1_url', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('image_section_btn1_url', array(
        'label'    => __('Button 1 URL', 'your-textdomain'),
        'type'     => 'url',
        'section'  => 'image_section',
    ));

    // Button 2
    $wp_customize->add_setting('image_section_btn2_text', array(
        'default'           => __('CONTACT US', 'your-textdomain'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('image_section_btn2_text', array(
        'label'    => __('Button 2 Text', 'your-textdomain'),
        'type'     => 'text',
        'section'  => 'image_section',
    ));
    $wp_customize->add_setting('image_section_btn2_url', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('image_section_btn2_url', array(
        'label'    => __('Button 2 URL', 'your-textdomain'),
        'type'     => 'url',
        'section'  => 'image_section',
    ));


    // image-carocel
    $wp_customize->add_section('ic_section', array(
        'title'       => __('Image Carousel (Hero)', 'your-textdomain'),
        'priority'    => 35,
        'description' => __('Pick 3 WooCommerce products to feature in the hero carousel.', 'your-textdomain'),
    ));

    for ($i = 1; $i <= 3; $i++) {
        $setting = "ic_product_{$i}";
        $wp_customize->add_setting($setting, array(
            'default'           => 0,
            'sanitize_callback' => 'absint',
        ));

        $wp_customize->add_control($setting, array(
            'label'       => sprintf(__('Product #%d (ID)', 'your-textdomain'), $i),
            'description' => __('Enter a product ID. (Products → hover the row to see ID in the link.)', 'your-textdomain'),
            'section'     => 'ic_section',
            'type'        => 'number',
            'input_attrs' => array('min' => 1, 'step' => 1),
        ));
    }


    // Slider Section
    $wp_customize->add_section('mytheme_slider_section', array(
        'title'    => __('Homepage Slider', 'mytheme'),
        'priority' => 30,
    ));

    for ($i = 1; $i <= 3; $i++) {
        $wp_customize->add_setting("mytheme_slider_product_$i", array(
            'default' => '',
            'sanitize_callback' => 'absint',
        ));

        $wp_customize->add_control("mytheme_slider_product_$i", array(
            'label'    => __("Select Product $i", 'mytheme'),
            'section'  => 'mytheme_slider_section',
            'type'     => 'select',
            'choices'  => mytheme_get_product_choices(),
        ));
    }

    // Main Menu Links Section
    $wp_customize->add_section('main_menu_links', array(
        'title'    => __('Main Menu Links', 'mytheme'),
        'priority' => 30,
    ));

    $wp_customize->add_setting('special_offer_link', array('default' => '#'));
    $wp_customize->add_control('special_offer_link', array(
        'label'   => __('Special Offer Link', 'mytheme'),
        'section' => 'main_menu_links',
        'type'    => 'url',
    ));

    $wp_customize->add_setting('purchase_theme_link', array('default' => '#'));
    $wp_customize->add_control('purchase_theme_link', array(
        'label'   => __('Purchase Theme Link', 'mytheme'),
        'section' => 'main_menu_links',
        'type'    => 'url',
    ));


    // Logo
    $wp_customize->add_setting('mytheme_header_logo');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'mytheme_header_logo', array(
        'label'    => __('Header Logo', 'mytheme'),
        'section'  => 'title_tagline',
        'settings' => 'mytheme_header_logo',
    )));

    // Login Link
    $wp_customize->add_setting('mytheme_login_link', array('default' => '#'));
    $wp_customize->add_control('mytheme_login_link', array(
        'label'   => __('Login/Register URL', 'mytheme'),
        'section' => 'title_tagline',
        'type'    => 'url',
    ));

    // Wishlist Link
    $wp_customize->add_setting('mytheme_wishlist_link', array('default' => '#'));
    $wp_customize->add_control('mytheme_wishlist_link', array(
        'label'   => __('Wishlist URL', 'mytheme'),
        'section' => 'title_tagline',
        'type'    => 'url',
    ));

    // Compare Link
    $wp_customize->add_setting('mytheme_compare_link', array('default' => '#'));
    $wp_customize->add_control('mytheme_compare_link', array(
        'label'   => __('Compare URL', 'mytheme'),
        'section' => 'title_tagline',
        'type'    => 'url',
    ));

    // Cart Link
    $wp_customize->add_setting('mytheme_cart_link', array('default' => wc_get_cart_url()));
    $wp_customize->add_control('mytheme_cart_link', array(
        'label'   => __('Cart URL', 'mytheme'),
        'section' => 'title_tagline',
        'type'    => 'url',
    ));

    // Section
    $wp_customize->add_section('mytheme_topbar_section', array(
        'title'    => __('Top Bar Settings', 'mycustomtheme'),
        'priority' => 30,
    ));

    // Left side text (English / Country)
    $wp_customize->add_setting('mytheme_left_text', array(
        'default' => 'English | Country',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('mytheme_left_text', array(
        'label'   => __('Left Text', 'mycustomtheme'),
        'section' => 'mytheme_topbar_section',
        'type'    => 'text',
    ));

    // Shipping text
    $wp_customize->add_setting('mytheme_shipping_text', array(
        'default' => 'FREE SHIPPING FOR ALL ORDERS OF $150',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('mytheme_shipping_text', array(
        'label'   => __('Shipping Text', 'mycustomtheme'),
        'section' => 'mytheme_topbar_section',
        'type'    => 'text',
    ));

    // Social links
    $socials = ['facebook', 'x', 'instagram', 'youtube'];
    foreach ($socials as $social) {
        $wp_customize->add_setting("mytheme_{$social}_link", array(
            'default' => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("mytheme_{$social}_link", array(
            'label'   => ucfirst($social) . ' URL',
            'section' => 'mytheme_topbar_section',
            'type'    => 'url',
        ));
    }

    // Right side links (Newsletter, Contact, FAQ)
    $links = [
        'newsletter' => 'Newsletter',
        'contact'    => 'Contact Us',
        'faqs'       => 'FAQs',
    ];
    foreach ($links as $key => $label) {
        $wp_customize->add_setting("mytheme_{$key}_link", array(
            'default' => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control("mytheme_{$key}_link", array(
            'label'   => $label . ' URL',
            'section' => 'mytheme_topbar_section',
            'type'    => 'url',
        ));
    }
}
add_action('customize_register', 'mytheme_customize_register');

function mytheme_get_product_choices()
{
    $choices = array('' => __('— Select —', 'mytheme'));
    $products = wc_get_products(array(
        'limit' => -1,
        'status' => 'publish',
    ));
    foreach ($products as $product) {
        $choices[$product->get_id()] = $product->get_name();
    }
    return $choices;
}
/**
 * Enqueue Slider Scripts & Styles
 */
function mytheme_enqueue_slider_assets()
{
    // Swiper CSS
    wp_enqueue_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        array(),
        '11.0.0'
    );

    // Slider Custom CSS
    wp_enqueue_style(
        'mytheme-slider-style',
        get_template_directory_uri() . '/assets/css/slider-area.css',
        array('swiper-css'),
        filemtime(get_template_directory() . '/assets/css/slider-area.css')
    );

    // Swiper JS
    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        array(),
        '11.0.0',
        true
    );

    // Init Script
    wp_enqueue_script(
        'mytheme-slider-init',
        get_template_directory_uri() . '/assets/js/slider-init.js',
        array('swiper-js'),
        filemtime(get_template_directory() . '/assets/js/slider-init.js'),
        true
    );
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_slider_assets');

// Featured Categories Customizer Settings
function mytheme_customize_register_featured_categories($wp_customize)
{
    $wp_customize->add_section('mytheme_featured_categories', array(
        'title'    => __('Featured Categories', 'mytheme'),
        'priority' => 35,
    ));

    for ($i = 1; $i <= 5; $i++) {
        $wp_customize->add_setting("mytheme_featured_cat_$i", array(
            'default'   => '',
            'sanitize_callback' => 'absint',
        ));

        $wp_customize->add_control(new WP_Customize_Control($wp_customize, "mytheme_featured_cat_{$i}_control", array(
            'label'    => __("Select Category $i", 'mytheme'),
            'section'  => 'mytheme_featured_categories',
            'settings' => "mytheme_featured_cat_$i",
            'type'     => 'select',
            'choices'  => mytheme_get_product_categories(),
        )));
    }
}
add_action('customize_register', 'mytheme_customize_register_featured_categories');

// Helper: Get product categories
function mytheme_get_product_categories()
{
    $choices = array();
    $terms = get_terms(array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => false,
    ));
    if (!empty($terms) && !is_wp_error($terms)) {
        foreach ($terms as $term) {
            $choices[$term->term_id] = $term->name;
        }
    }
    return $choices;
}

// image-section 


/**
 * AJAX: store email and reply with success message.
 * - Saves emails into a single option `email_section_list` (array).
 * - Sends a notification to admin email (optional).
 */
add_action('wp_ajax_email_section_subscribe', 'email_section_subscribe');
add_action('wp_ajax_nopriv_email_section_subscribe', 'email_section_subscribe');

function email_section_subscribe()
{
    check_ajax_referer('email_section_subscribe');

    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    if (empty($email) || ! is_email($email)) {
        wp_send_json_error(__('Please enter a valid email address.', 'your-textdomain'));
    }

    $list = get_option('email_section_list', array());
    if (! is_array($list)) {
        $list = array();
    }

    if (in_array($email, $list, true)) {
        wp_send_json_error(__('This email is already subscribed.', 'your-textdomain'));
    }

    $list[] = $email;
    update_option('email_section_list', $list, false);

    // Optional: notify admin (comment out if not needed)
    // wp_mail( get_option('admin_email'), 'New newsletter signup', "Email: $email" );

    wp_send_json_success(array('message' => 'Thanks!'));
}

// email-section show in dashboard
// Add menu item in Dashboard
add_action('admin_menu', function () {
    add_menu_page(
        __('Newsletter Signups', 'your-textdomain'),
        __('Newsletter Signups', 'your-textdomain'),
        'manage_options',
        'email-section-signups',
        'email_section_admin_page',
        'dashicons-email-alt2',
        26
    );
});

// Render the admin page
function email_section_admin_page()
{
    if (! current_user_can('manage_options')) {
        return;
    }

    $list = get_option('email_section_list', []);
    if (! is_array($list)) {
        $list = [];
    }

    echo '<div class="wrap"><h1>' . esc_html__('Newsletter Signups', 'your-textdomain') . '</h1>';

    if (empty($list)) {
        echo '<p>No signups yet.</p></div>';
        return;
    }

    echo '<table class="widefat fixed striped">';
    echo '<thead><tr><th>Email Address</th></tr></thead><tbody>';

    foreach ($list as $email) {
        echo '<tr><td>' . esc_html($email) . '</td></tr>';
    }

    echo '</tbody></table></div>';
}
// === Post Section (pick up to 4 specific posts) ===
add_action('customize_register', function ($wp_customize) {

    // Create the section if it doesn't exist
    if (! $wp_customize->get_section('post_section')) {
        $wp_customize->add_section('post_section', [
            'title'       => __('Post Section', 'yourtextdomain'),
            'description' => __('Select exactly four posts to show in the slider.', 'yourtextdomain'),
            'priority'    => 35,
        ]);
    }

    // Custom control: dropdown of posts (guard against redeclare)
    if (! class_exists('YourTheme_Dropdown_Posts_Control')) {
        class YourTheme_Dropdown_Posts_Control extends WP_Customize_Control
        {
            public $type = 'dropdown-posts';
            public function render_content()
            {
                $posts = get_posts([
                    'numberposts' => 200,
                    'post_type'   => 'post',
                    'post_status' => 'publish',
                    'orderby'     => 'date',
                    'order'       => 'DESC',
                ]);
                if (empty($posts)) {
                    echo '<p>' . esc_html__('No posts found.', 'yourtextdomain') . '</p>';
                    return;
                } ?>
                <label>
                    <span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
                    <select <?php $this->link(); ?>>
                        <option value=""><?php esc_html_e('— Select a post —', 'yourtextdomain'); ?></option>
                        <?php foreach ($posts as $p) : ?>
                            <option value="<?php echo esc_attr($p->ID); ?>" <?php selected($this->value(), $p->ID); ?>>
                                <?php echo esc_html(wp_trim_words(get_the_title($p), 10, '…')); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (! empty($this->description)) : ?>
                        <p class="description"><?php echo esc_html($this->description); ?></p>
                    <?php endif; ?>
                </label>
<?php
            }
        }
    }

    // 4 selectors
    for ($i = 1; $i <= 4; $i++) {
        $setting_id = "post_section_post_$i";
        $wp_customize->add_setting($setting_id, [
            'default'           => '',
            'sanitize_callback' => function ($val) {
                return $val ? absint($val) : '';
            },
            'transport'         => 'refresh',
        ]);
        $wp_customize->add_control(new YourTheme_Dropdown_Posts_Control(
            $wp_customize,
            $setting_id . '_control',
            [
                'label'       => sprintf(__('Post %d', 'yourtextdomain'), $i),
                'section'     => 'post_section',
                'settings'    => $setting_id,
                'description' => ($i === 1) ? __('Leave any of these empty to fall back to latest posts.', 'yourtextdomain') : '',
            ]
        ));
    }

    // Heading + subheading
    $wp_customize->add_setting('post_section_heading', [
        'default'           => __('OUR LATEST NEWS', 'yourtextdomain'),
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('post_section_heading', [
        'type'     => 'text',
        'label'    => __('Heading', 'yourtextdomain'),
        'section'  => 'post_section',
        'priority' => 1,
    ]);

    $wp_customize->add_setting('post_section_subheading', [
        'default'           => __('Latest trends and inspiration in interior design.', 'yourtextdomain'),
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('post_section_subheading', [
        'type'     => 'text',
        'label'    => __('Subheading', 'yourtextdomain'),
        'section'  => 'post_section',
        'priority' => 2,
    ]);
});


/**
 * ========== Logo Strip (Customizer + Assets) ==========
 * Adds 6 image pickers to the Customizer and enqueues CSS/JS on the front page.
 */

/* --- Customizer fields --- */
function mytheme_customize_register_logo_section($wp_customize)
{

    // Section
    $wp_customize->add_section('logo_section', array(
        'title'       => __('Homepage – Logo Strip', 'mytheme'),
        'priority'    => 35,
        'description' => __('Upload up to six brand logos for the homepage slider.', 'mytheme'),
    ));

    // Six image settings/controls (store URL)
    for ($i = 1; $i <= 6; $i++) {
        $setting_id = "logo_img_$i";

        $wp_customize->add_setting($setting_id, array(
            'type'              => 'theme_mod',
            'sanitize_callback' => 'esc_url_raw', // stores URL
            'default'           => '',
        ));

        // Use Image control (stores URL directly)
        $wp_customize->add_control(new WP_Customize_Image_Control(
            $wp_customize,
            $setting_id,
            array(
                'section'     => 'logo_section',
                'label'       => sprintf(__('Logo %d', 'mytheme'), $i),
                'description' => __('Recommended: transparent PNG/SVG ~220×100.', 'mytheme'),
            )
        ));
    }
}
add_action('customize_register', 'mytheme_customize_register_logo_section');

/* --- Enqueue assets for the logo section --- */
function mytheme_enqueue_logo_section_assets()
{
    if (is_front_page()) {
        // Adjust paths if your theme keeps assets elsewhere
        wp_enqueue_style(
            'mytheme-logo-section',
            get_stylesheet_directory_uri() . '/assets/css/logo-section.css',
            array(),
            '1.0'
        );

        wp_enqueue_script(
            'mytheme-logo-section',
            get_stylesheet_directory_uri() . '/assets/js/logo-section.js',
            array(), // no jQuery needed
            '1.0',
            true
        );
    }
}


add_action('wp_enqueue_scripts', 'mytheme_enqueue_logo_section_assets');
/**
 * ================= Footer Section (Customizer + Assets) =================
 * Adds: Logo/About, Contact, Useful Links, Recent Posts,
 *       Our Store (5 texts), Footer Menu (5 links)
 */

/* Helpers */
function mytheme_sanitize_checkbox($checked)
{
    return (isset($checked) && (bool) $checked) ? 1 : 0;
}

/* Register Customizer fields for the footer */
function mytheme_customize_register_footer_section($wp_customize)
{

    // Section
    $wp_customize->add_section('footer_section', array(
        'title'       => __('Footer – Custom Section', 'mytheme'),
        'priority'    => 160,
        'description' => __('Configure footer logo, contact, links, recent posts, and extra blocks.', 'mytheme'),
    ));

    /* ---- Column 1: Logo + About ---- */
    $wp_customize->add_setting('footer_logo', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'esc_url_raw',
        'default'           => '',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control(
        $wp_customize,
        'footer_logo',
        array(
            'section'     => 'footer_section',
            'label'       => __('Footer Logo', 'mytheme'),
            'description' => __('Upload logo (SVG/PNG).', 'mytheme'),
        )
    ));

    $wp_customize->add_setting('footer_about_heading', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => __('About', 'mytheme'),
    ));
    $wp_customize->add_control('footer_about_heading', array(
        'section' => 'footer_section',
        'label'   => __('About Heading', 'mytheme'),
        'type'    => 'text',
    ));

    $wp_customize->add_setting('footer_about_text', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'wp_kses_post',
        'default'           => '',
    ));
    $wp_customize->add_control('footer_about_text', array(
        'section' => 'footer_section',
        'label'   => __('About / Description', 'mytheme'),
        'type'    => 'textarea',
    ));

    /* ---- Column 2: Contact ---- */
    $wp_customize->add_setting('footer_contact_heading', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => __('Contact', 'mytheme'),
    ));
    $wp_customize->add_control('footer_contact_heading', array(
        'section' => 'footer_section',
        'label'   => __('Contact Heading', 'mytheme'),
        'type'    => 'text',
    ));

    $wp_customize->add_setting('footer_address', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'wp_kses_post',
        'default'           => '',
    ));
    $wp_customize->add_control('footer_address', array(
        'section' => 'footer_section',
        'label'   => __('Address / Location', 'mytheme'),
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('footer_phone', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '',
    ));
    $wp_customize->add_control('footer_phone', array(
        'section' => 'footer_section',
        'label'   => __('Phone', 'mytheme'),
        'type'    => 'text',
    ));

    $wp_customize->add_setting('footer_fax', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '',
    ));
    $wp_customize->add_control('footer_fax', array(
        'section' => 'footer_section',
        'label'   => __('Fax', 'mytheme'),
        'type'    => 'text',
    ));

    $wp_customize->add_setting('footer_email', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_email',
        'default'           => '',
    ));
    $wp_customize->add_control('footer_email', array(
        'section' => 'footer_section',
        'label'   => __('Email', 'mytheme'),
        'type'    => 'text',
    ));

    /* ---- Column 3: Useful Links (6 items) ---- */
    $wp_customize->add_setting('footer_links_heading', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => __('Useful Links', 'mytheme'),
    ));
    $wp_customize->add_control('footer_links_heading', array(
        'section' => 'footer_section',
        'label'   => __('Links Heading', 'mytheme'),
        'type'    => 'text',
    ));

    for ($i = 1; $i <= 6; $i++) {
        $label_id = "footer_link_{$i}_label";
        $url_id   = "footer_link_{$i}_url";

        $wp_customize->add_setting($label_id, array(
            'type'              => 'theme_mod',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => '',
        ));
        $wp_customize->add_control($label_id, array(
            'section' => 'footer_section',
            'label'   => sprintf(__('Useful Link %d Label', 'mytheme'), $i),
            'type'    => 'text',
        ));

        $wp_customize->add_setting($url_id, array(
            'type'              => 'theme_mod',
            'sanitize_callback' => 'esc_url_raw',
            'default'           => '',
        ));
        $wp_customize->add_control($url_id, array(
            'section' => 'footer_section',
            'label'   => sprintf(__('Useful Link %d URL', 'mytheme'), $i),
            'type'    => 'url',
        ));
    }

    /* ---- Column 4: Recent Posts ---- */
    $wp_customize->add_setting('footer_recent_enable', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'mytheme_sanitize_checkbox',
        'default'           => 1,
    ));
    $wp_customize->add_control('footer_recent_enable', array(
        'section' => 'footer_section',
        'label'   => __('Show Recent Posts', 'mytheme'),
        'type'    => 'checkbox',
    ));

    $wp_customize->add_setting('footer_recent_heading', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => __('Recent Posts', 'mytheme'),
    ));
    $wp_customize->add_control('footer_recent_heading', array(
        'section' => 'footer_section',
        'label'   => __('Recent Posts Heading', 'mytheme'),
        'type'    => 'text',
    ));

    $wp_customize->add_setting('footer_recent_count', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'absint',
        'default'           => 3,
    ));
    $wp_customize->add_control('footer_recent_count', array(
        'section'     => 'footer_section',
        'label'       => __('Recent Posts Count (1–5)', 'mytheme'),
        'type'        => 'number',
        'input_attrs' => array('min' => 1, 'max' => 5, 'step' => 1),
    ));

    /* ---- Bottom Row Left: Our Store (5 plain texts) ---- */
    $wp_customize->add_setting('footer_store_heading', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => __('Our Store', 'mytheme'),
    ));
    $wp_customize->add_control('footer_store_heading', array(
        'section' => 'footer_section',
        'label'   => __('Our Store Heading', 'mytheme'),
        'type'    => 'text',
    ));

    for ($i = 1; $i <= 5; $i++) {
        $sid = "footer_store_text_$i";
        $wp_customize->add_setting($sid, array(
            'type'              => 'theme_mod',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => '',
        ));
        $wp_customize->add_control($sid, array(
            'section' => 'footer_section',
            'label'   => sprintf(__('Our Store Line %d', 'mytheme'), $i),
            'type'    => 'text',
        ));
    }

    /* ---- Bottom Row Right: Footer Menu (5 links) ---- */
    $wp_customize->add_setting('footer_menu_heading', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => __('Footer Menu', 'mytheme'),
    ));
    $wp_customize->add_control('footer_menu_heading', array(
        'section' => 'footer_section',
        'label'   => __('Footer Menu Heading', 'mytheme'),
        'type'    => 'text',
    ));

    for ($i = 1; $i <= 5; $i++) {
        $mlabel = "footer_menu_link_{$i}_label";
        $murl   = "footer_menu_link_{$i}_url";

        $wp_customize->add_setting($mlabel, array(
            'type'              => 'theme_mod',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => '',
        ));
        $wp_customize->add_control($mlabel, array(
            'section' => 'footer_section',
            'label'   => sprintf(__('Footer Menu %d Label', 'mytheme'), $i),
            'type'    => 'text',
        ));

        $wp_customize->add_setting($murl, array(
            'type'              => 'theme_mod',
            'sanitize_callback' => 'esc_url_raw',
            'default'           => '',
        ));
        $wp_customize->add_control($murl, array(
            'section' => 'footer_section',
            'label'   => sprintf(__('Footer Menu %d URL', 'mytheme'), $i),
            'type'    => 'url',
        ));
    }

    /* ---- Optional: Copyright ---- */
    $wp_customize->add_setting('footer_copyright', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'wp_kses_post',
        'default'           => sprintf('&copy; %s %s', date('Y'), get_bloginfo('name')),
    ));
    $wp_customize->add_control('footer_copyright', array(
        'section' => 'footer_section',
        'label'   => __('Copyright Text', 'mytheme'),
        'type'    => 'textarea',
    ));
}
add_action('customize_register', 'mytheme_customize_register_footer_section');

/* Enqueue footer styles */
function mytheme_enqueue_footer_section_assets()
{
    wp_enqueue_style(
        'mytheme-footer-section',
        get_stylesheet_directory_uri() . '/assets/css/footer-section.css',
        array(),
        '1.1'
    );
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_footer_section_assets');


// Add minus before the qty input
add_action('woocommerce_before_quantity_input_field', function () {
    echo '<button type="button" class="qty-btn minus" aria-label="Decrease quantity">−</button>';
});

// Add plus after the qty input
add_action('woocommerce_after_quantity_input_field', function () {
    echo '<button type="button" class="qty-btn plus" aria-label="Increase quantity">+</button>';
});


// Add custom Share icons under product summary
add_action('woocommerce_single_product_summary', 'spc_share_icons_block', 45);
function spc_share_icons_block()
{
    echo '<div class="spc-share">';
    echo '<strong>' . esc_html__('Share:', 'woocommerce') . ' </strong>';

    // Use WooCommerce's share hook (if plugins add providers)
    do_action('woocommerce_share');

    // OR hardcoded icons (Font Awesome example):
    echo '<a href="https://www.facebook.com/sharer/sharer.php?u=' . urlencode(get_permalink()) . '" target="_blank" rel="noopener" class="share-facebook"><i class="fab fa-facebook-f"></i></a>';
    echo '<a href="https://twitter.com/intent/tweet?url=' . urlencode(get_permalink()) . '" target="_blank" rel="noopener" class="share-twitter"><i class="fab fa-x-twitter"></i></a>';
    echo '<a href="https://pinterest.com/pin/create/button/?url=' . urlencode(get_permalink()) . '&media=' . urlencode(wp_get_attachment_url(get_post_thumbnail_id())) . '" target="_blank" rel="noopener" class="share-pinterest"><i class="fab fa-pinterest-p"></i></a>';
    echo '<a href="https://www.linkedin.com/shareArticle?mini=true&url=' . urlencode(get_permalink()) . '" target="_blank" rel="noopener" class="share-linkedin"><i class="fab fa-linkedin-in"></i></a>';
    echo '<a href="https://t.me/share/url?url=' . urlencode(get_permalink()) . '" target="_blank" rel="noopener" class="share-telegram"><i class="fab fa-telegram-plane"></i></a>';

    echo '</div>';
}



// Display the free-shipping banner + progress bar above the cart table
add_action('woocommerce_before_cart', function () {
    if (! get_theme_mod('spc_free_shipping_enabled', true) || ! WC()->cart) {
        return;
    }

    $threshold = floatval(get_theme_mod('spc_free_shipping_threshold', 1500));

    // Subtotal displayed the same way Woo shows it (excl. shipping; respects taxes/discounts display)
    if (method_exists(WC()->cart, 'get_displayed_subtotal')) {
        $subtotal = (float) WC()->cart->get_displayed_subtotal();
    } else {
        $subtotal = (float) WC()->cart->get_subtotal();
    }

    if ($threshold <= 0) {
        return;
    }

    $remaining = max(0, $threshold - $subtotal);
    $percent   = max(0, min(100, ($subtotal / $threshold) * 100));

    echo '<div class="spc-free-ship-box" role="status" aria-live="polite">';

    if ($remaining > 0) {
        /* translators: %s: remaining amount formatted as price */
        $msg = sprintf(__('Add %s to cart and get free shipping!', 'your-textdomain'), wc_price($remaining));
        echo '<p class="spc-free-ship-msg">' . $msg . '</p>';
    } else {
        echo '<p class="spc-free-ship-msg success">' . esc_html__('Congratulations! You\'ve got free shipping.', 'your-textdomain') . '</p>';
        $percent = 100;
    }

    echo '<div class="spc-free-ship-progress" aria-hidden="true">
            <span class="spc-free-ship-bar" style="width:' . esc_attr($percent) . '%"></span>
          </div>';
    echo '</div>';
});


// Add minus / plus buttons around every Woo quantity input (including cart)
add_action('woocommerce_before_quantity_input_field', function () {
    echo '<button type="button" class="qty-btn minus" aria-label="' . esc_attr__('Decrease quantity', 'your-textdomain') . '">−</button>';
});
add_action('woocommerce_after_quantity_input_field', function () {
    echo '<button type="button" class="qty-btn plus" aria-label="' . esc_attr__('Increase quantity', 'your-textdomain') . '">+</button>';
});


// Register a widget area for shop filters
add_action('widgets_init', function () {
    register_sidebar([
        'name'          => __('Shop Filters', 'yourtheme'),
        'id'            => 'shop-filters',
        'description'   => __('Widgets here appear on the left side of the Shop page.', 'yourtheme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
});
