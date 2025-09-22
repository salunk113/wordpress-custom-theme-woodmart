<?php
/**
 * Template Part: Featured Categories
 */
?>

<div class="featured-category-area">
    <div class="featured-header">
        <h2>WOODMART COLLECTIONS</h2>
        <h1>FEATURED CATEGORIES</h1>
        <p>WoodMart is a powerful eCommerce theme for WordPress.</p>
    </div>

    <div class="featured-categories">
    <?php
    $categories = [];

    // Collect all categories from Customizer
    for ($i = 1; $i <= 5; $i++) :
        $cat_id = get_theme_mod("mytheme_featured_cat_$i");
        if ($cat_id) :
            $term = get_term($cat_id, 'product_cat');
            if ($term && !is_wp_error($term)) :
                $thumbnail_id = get_term_meta($term->term_id, 'thumbnail_id', true);
                $image_url = wp_get_attachment_url($thumbnail_id);
                $count      = $term->count;

                $categories[] = [
                    'term'      => $term,
                    'image_url' => $image_url,
                    'count'     => $count,
                ];
            endif;
        endif;
    endfor;

    if (!empty($categories)) :
        // First category = big left
        $first = array_shift($categories);
    ?>
        <div class="featured-grid">
            <!-- Left big category -->
            <div class="featured-left">
                <a href="<?php echo esc_url(get_term_link($first['term'])); ?>">
                    <div class="category-image">
                        <?php if ($first['image_url']) : ?>
                            <img src="<?php echo esc_url($first['image_url']); ?>" alt="<?php echo esc_attr($first['term']->name); ?>">
                        <?php endif; ?>
                    </div>
                    <h3 class="category-name"><?php echo esc_html($first['term']->name); ?></h3>
                    <span class="product-count"><?php echo esc_html($first['count']); ?> Products</span>
                </a>
            </div>

            <!-- Right 4 categories in grid -->
            <div class="featured-right">
                <?php foreach ($categories as $cat) : ?>
                    <div class="featured-category">
                        <a href="<?php echo esc_url(get_term_link($cat['term'])); ?>">
                            <div class="category-image-div">
                                <?php if ($cat['image_url']) : ?>
                                    <img src="<?php echo esc_url($cat['image_url']); ?>" alt="<?php echo esc_attr($cat['term']->name); ?>">
                                <?php endif; ?>
                            </div>
                            <h3 class="category-name"><?php echo esc_html($cat['term']->name); ?></h3>
                            <span class="product-count"><?php echo esc_html($cat['count']); ?> Products</span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

</div>
