<?php

/**
 * Single Product Page Template
 * Override for WooCommerce single product layout.
 */

defined('ABSPATH') || exit;

get_header('shop'); ?>
<?php get_template_part('template-parts/header', 'topbar'); ?>

<?php get_template_part('template-parts/header', 'menu'); ?>

<?php get_template_part('template-parts/mainmenu'); ?>

<?php if (is_product()) : ?>
    <style>
        .browse-categories .categories-dropdown {
            display: block !important;
            visibility: hidden !important;
            opacity: 1 !important;
            /* position: static !important; keep it below button */
        }

        /* show on hover */
        .browse-categories:hover .categories-dropdown {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            position: absolute;
            or relative depending on your layout
        }
    </style>
<?php endif; ?>
<?php
/**
 * Template: Single Product (custom layout)
 * Path: your-theme/woocommerce/single-product.php
 */

defined('ABSPATH') || exit;

get_header('shop');

while (have_posts()) :
    the_post();

    global $product;

    $image_id      = $product->get_image_id();
    $gallery_ids   = $product->get_gallery_image_ids();
    $all_image_ids = array_filter(array_merge([$image_id], $gallery_ids)); // main first, then gallery
?>

    <?php do_action('woocommerce_before_single_product'); ?>
    <div id="product-<?php the_ID(); ?>" <?php wc_product_class('spc-wrap', $product); ?>>

        <div class="spc-container">

            <!-- LEFT: media (vertical thumbs + main image) -->
            <div class="spc-media">
                <?php if (! empty($all_image_ids)) : ?>
                    <div class="spc-thumbs" aria-label="<?php esc_attr_e('Product gallery thumbnails', 'woocommerce'); ?>">
                        <?php
                        foreach ($all_image_ids as $idx => $att_id) :
                            $thumb = wp_get_attachment_image($att_id, 'woocommerce_thumbnail', false, [
                                'class' => 'spc-thumb-img' . ($idx === 0 ? ' is-active' : ''),
                                'loading' => 'lazy'
                            ]);
                            $full = wp_get_attachment_image_url($att_id, 'full');
                        ?>
                            <a href="<?php echo esc_url($full); ?>" class="spc-thumb" data-full="<?php echo esc_url($full); ?>">
                                <?php echo $thumb; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="spc-mainimg">
                    <?php
                    if ($image_id) {
                        echo wp_get_attachment_image($image_id, 'large', false, ['id' => 'spc-current-img']);
                    } else {
                        echo wc_placeholder_img('large', ['id' => 'spc-current-img']);
                    }
                    ?>
                </div>
            </div>

            <!-- RIGHT: summary -->
            <div class="spc-summary" role="region" aria-label="<?php esc_attr_e('Product summary', 'woocommerce'); ?>">

                <?php

                // Breadcrumbs (directly under product name)
                echo '<div class="spc-breadcrumbs">';
                woocommerce_breadcrumb();
                echo '</div>';


                // Title
                the_title('<h1 class="spc-title">', '</h1>');



                // Price
                echo '<div class="spc-price">' . $product->get_price_html() . '</div>';

                // Short description
                $short_desc = apply_filters('woocommerce_short_description', $post->post_excerpt);
                if ($short_desc) {
                    echo '<div class="spc-shortdesc">' . $short_desc . '</div>';
                }

                // Stock
                if ($product->managing_stock() || $product->is_in_stock()) {
                    $stock_html = wc_get_stock_html($product);
                    if ($stock_html) {
                        echo '<div class="spc-stock">' . $stock_html . '</div>';
                    }
                }

                // Qty + Add to cart (row)
                echo '<div class="spc-cartrow">';
                woocommerce_template_single_add_to_cart(); // Woo outputs <form class="cart"> with quantity + button
                echo '</div>';


                // Meta: SKU + Categories
                echo '<div class="spc-meta">';
                $sku = $product->get_sku();
                if ($sku) {
                    echo '<div class="spc-sku"><strong>' . esc_html__('SKU', 'woocommerce') . ':</strong> ' . esc_html($sku) . '</div>';
                }
                $cats = wc_get_product_category_list($product->get_id(), ', ');
                if ($cats) {
                    echo '<div class="spc-cats"><strong>' . esc_html__('Category', 'woocommerce') . ':</strong> ' . wp_kses_post($cats) . '</div>';
                }
                echo '</div>';

                // // Share icons (use Woo's share hook if theme/plugins add providers)
                // echo '<div class="spc-share"><strong>' . esc_html__('Share:', 'woocommerce') . ' </strong>';
                // do_action('woocommerce_share'); // many themes/plugins hook into this
                // echo '</div>';
                ?>

            </div><!-- /summary -->
        </div><!-- /container -->

        <!-- Keep the rest of the single product content (tabs, related, etc.) if you want -->
        <div class="spc-after">
            <?php
            /**
             * Default single product hooks (tabs, upsells, related).
             * Remove these if you don’t want them.
             */
            do_action('woocommerce_after_single_product_summary'); // tabs, upsells, related
            ?>
        </div>

    </div><!-- /product -->

    <!-- tiny, optional, progressive enhancement to swap main image when a thumbnail is clicked -->
    <script>
        document.addEventListener('click', function(e) {
            var a = e.target.closest('.spc-thumb');
            if (!a) return;
            e.preventDefault();
            var full = a.getAttribute('data-full');
            var img = document.getElementById('spc-current-img');
            if (full && img) {
                img.setAttribute('src', full);
            }
            document.querySelectorAll('.spc-thumb-img.is-active').forEach(function(n) {
                n.classList.remove('is-active');
            });
            var inner = a.querySelector('.spc-thumb-img');
            if (inner) {
                inner.classList.add('is-active');
            }
        });
    </script>

<?php
endwhile;

get_footer('shop');
?>


<?php get_template_part( 'template-parts/footer-section' ); ?>


<script>
(function(){
  function num(el, attr) {
    var v = el.getAttribute(attr);
    return (v === null || v === '' || isNaN(Number(v))) ? null : Number(v);
  }
  function stepOf(el){ var s = num(el,'step'); return (s && s>0) ? s : 1; }

  function clamp(val, min, max, step, base) {
    var n = Number(val); if (isNaN(n)) n = (min ?? 1);
    if (step && step > 0) {
      var b = (typeof base === 'number') ? base : 0;
      n = Math.round((n - b) / step) * step + b;
    }
    if (typeof min === 'number') n = Math.max(n, min);
    if (typeof max === 'number') n = Math.min(n, max);
    return n;
  }

  function bind(q) {
    var input = q.querySelector('input.qty');
    if (!input) return;
    var minus = q.querySelector('.minus');
    var plus  = q.querySelector('.plus');

    function update(delta){
      var min = num(input,'min');
      var max = num(input,'max');
      var step = stepOf(input);
      var next = (Number(input.value) || min || 1) + delta;
      input.value = clamp(next, min, max, step, min ?? 0);
      input.dispatchEvent(new Event('change', {bubbles:true}));
    }

    minus && minus.addEventListener('click', function(){ update(-stepOf(input)); });
    plus  && plus.addEventListener('click',  function(){ update(+stepOf(input)); });
    input.addEventListener('blur', function(){
      input.value = clamp(input.value, num(input,'min'), num(input,'max'), stepOf(input), num(input,'min') ?? 0);
    });
  }

  function init(scope){
    (scope||document).querySelectorAll('.spc-cartrow .quantity').forEach(bind);
  }

  document.addEventListener('DOMContentLoaded', function(){ init(document); });
  document.body.addEventListener('updated_wc_div', function(){ init(document); });
  document.body.addEventListener('wc_fragments_loaded', function(){ init(document); });
})();
</script>
