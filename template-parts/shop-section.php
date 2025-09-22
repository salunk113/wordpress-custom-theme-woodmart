<?php
/**
 * Template Part: Shop Section Hero
 * Location: template-parts/shop-section.php
 */

defined('ABSPATH') || exit;

// Customizer values
$bg_url = get_theme_mod('shop_section_bg', '');
$title  = get_theme_mod('shop_section_title', __('Shop', 'your-textdomain'));

// Fallback background (optional)
if (!$bg_url) {
    // You can put a default image in your theme and point to it:
    // $bg_url = get_template_directory_uri() . '/assets/img/shop-hero-fallback.jpg';
    $bg_url = '';
}

// Get top 5 product categories (non-empty)
$cats = get_terms(array(
    'taxonomy'   => 'product_cat',
    'hide_empty' => true,
    'number'     => 5,
    'orderby'    => 'count',  // most products first
    'order'      => 'DESC',
));

?>
<section class="shop-hero"<?php echo $bg_url ? ' style="background-image:url(' . esc_url($bg_url) . ');"' : ''; ?>>
    <div class="shop-hero__overlay"></div>

    <div class="shop-hero__inner container">
        <?php if ($title) : ?>
            <h1 class="shop-hero__title"><?php echo esc_html($title); ?></h1>
        <?php endif; ?>

        <?php if (!is_wp_error($cats) && !empty($cats)) : ?>
            <ul class="shop-hero__categories">
                <?php foreach ($cats as $term) :
                    $link  = get_term_link($term);
                    if (is_wp_error($link)) { continue; }
                    $count = intval($term->count);
                    ?>
                    <li class="shop-hero__cat">
                        <a class="shop-hero__cat-link" href="<?php echo esc_url($link); ?>">
                            <!-- <span class="shop-hero__cat-icon" aria-hidden="true"></span> -->
                            <span class="shop-hero__cat-name"><?php echo esc_html($term->name); ?></span>
                            <span class="shop-hero__cat-count">
                                <?php
                                /* translators: %s: number of products in category */
                                printf(_n('%s Product', '%s Products', $count, 'your-textdomain'), number_format_i18n($count));
                                ?>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</section>
