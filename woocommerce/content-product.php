<?php
/**
 * Custom product card with hover gallery image, meta, and actions.
 * Place in: your-child-theme/woocommerce/content-product.php
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
    return;
}

$link = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );

// Thumbnail (main)
$thumb_html = get_the_post_thumbnail(
    $product->get_id(),
    'woocommerce_thumbnail',
    array( 'class' => 'fp-img fp-img--main' )
);

// First gallery image for hover
$hover_image_html = '';
$gallery_ids = $product->get_gallery_image_ids();
if ( ! empty( $gallery_ids ) ) {
    $hover_image_html = wp_get_attachment_image(
        $gallery_ids[0],
        'woocommerce_thumbnail',
        false,
        array( 'class' => 'fp-img fp-img--hover' )
    );
}

// Meta
$title       = get_the_title();
$cats        = wc_get_product_category_list( $product->get_id(), ', ' );
$price_html  = $product->get_price_html();
$short_desc  = $product->get_short_description();

?>
<li <?php wc_product_class( 'fp-product', $product ); ?>>

    <div class="fp-card">

        <!-- Image -->
        <a class="fp-thumb" href="<?php echo esc_url( $link ); ?>">
            <?php echo $thumb_html ?: ''; ?>
        </a>

        <!-- Meta (title/cats/price) -->
        <div class="fp-meta">
            <h3 class="fp-title">
                <a href="<?php echo esc_url( $link ); ?>">
                    <?php echo esc_html( $title ); ?>
                </a>
            </h3>

            <?php if ( $cats ) : ?>
                <div class="fp-cats"><?php echo wp_kses_post( $cats ); ?></div>
            <?php endif; ?>

            <div class="fp-price"><?php echo wp_kses_post( $price_html ); ?></div>
        </div>

        <!-- Hover overlay -->
        <div class="fp-hover">
            <?php if ( ! empty( $hover_image_html ) ) : ?>
                <div class="fp-hover-media">
                    <?php echo wp_kses_post( $hover_image_html ); ?>
                </div>
            <?php endif; ?>

            <div class="fp-meta">
                <h3 class="fp-title">
                    <a href="<?php echo esc_url( $link ); ?>">
                        <?php echo esc_html( $title ); ?>
                    </a>
                </h3>

                <?php if ( $cats ) : ?>
                    <div class="fp-cats"><?php echo wp_kses_post( $cats ); ?></div>
                <?php endif; ?>

                <div class="fp-price"><?php echo wp_kses_post( $price_html ); ?></div>
            </div>

            <?php if ( ! empty( $short_desc ) ) : ?>
                <div class="fp-desc">
                    <?php echo wp_kses_post( wp_trim_words( $short_desc, 28 ) ); ?>
                </div>
            <?php endif; ?>

            <div class="fp-actions">
                <?php woocommerce_template_loop_add_to_cart(); ?>
            </div>
        </div>

        <!-- Actions below image (normal state) -->
        <div class="fp-actions fp-actions--below">
            <?php woocommerce_template_loop_add_to_cart(); ?>
        </div>
    </div>

</li>
