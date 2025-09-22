<?php
/**
 * Template Part: Featured Products section (tabs: Best Sellers / Featured / Sales)
 * Path: template-parts/featured-products.php
 *
 * Requires WooCommerce.
 */

if ( ! function_exists( 'wc_get_products' ) ) {
    echo '<p style="color:#c00">WooCommerce is required for this section.</p>';
    return;
}

/**
 * Get "real" total sales for a product.
 * - Simple/External/Grouped: uses product's total_sales
 * - Variable: sums total_sales across all variations (so sold variations count)
 */
if ( ! function_exists( 'fp_get_real_total_sales' ) ) {
    function fp_get_real_total_sales( WC_Product $product ): int {
        if ( $product->is_type( 'variable' ) ) {
            $sum = 0;
            // Get all variations for this parent and sum their total_sales
            $variations = wc_get_products( array(
                'type'   => 'variation',
                'parent' => $product->get_id(),
                'limit'  => -1,
                'return' => 'objects',
                'status' => 'publish',
            ) );
            foreach ( $variations as $v ) {
                // Variation inherits WC_Product methods
                $sum += (int) $v->get_total_sales();
            }
            // Some stores also increment parent. If so, include it.
            $sum += (int) $product->get_total_sales();
            return $sum;
        }

        return (int) $product->get_total_sales();
    }
}

/**
 * Product has at least one completed sale?
 */
if ( ! function_exists( 'fp_has_completed_sale' ) ) {
    function fp_has_completed_sale( WC_Product $product ): bool {
        return fp_get_real_total_sales( $product ) > 0;
    }
}

/**
 * Fetch products for each tab (we compute "sold" & sort in PHP so variable products are accurate)
 */
if ( ! function_exists( 'fp_get_products_for_tab' ) ) {
    function fp_get_products_for_tab( $tab_key = 'bestsellers' ) {

        // Base: fetch all published catalog products; the slider handles paging visually
        $all = wc_get_products( array(
            'status' => 'publish',
            'limit'  => -1,
            'return' => 'objects',
            // 'stock_status' => 'instock', // uncomment if you want to hide OOS items
        ) );

        // Precompute real sales for each product once
        $with_sales = array();
        foreach ( $all as $p ) {
            $with_sales[] = array(
                'product' => $p,
                'sales'   => fp_get_real_total_sales( $p ),
                'date'    => $p->get_date_created() ? $p->get_date_created()->getTimestamp() : 0,
            );
        }

        switch ( $tab_key ) {

            case 'bestsellers':
                // Sort by sales DESC, then date DESC
                usort( $with_sales, function( $a, $b ) {
                    if ( $a['sales'] === $b['sales'] ) {
                        return $b['date'] <=> $a['date'];
                    }
                    return $b['sales'] <=> $a['sales'];
                } );
                // Return all (even zero-sales, so you still have products), or filter zeros if you prefer
                // If you want only items with sales in "bestsellers", uncomment next line:
                // $with_sales = array_filter( $with_sales, fn($row) => $row['sales'] > 0 );
                return array_map( fn($row) => $row['product'], $with_sales );

            case 'featured':
                // Only featured, newest first
                $featured = array_filter( $with_sales, function( $row ) {
                    /** @var WC_Product $p */
                    $p = $row['product'];
                    return $p->is_featured();
                } );
                usort( $featured, fn($a, $b) => $b['date'] <=> $a['date'] );
                return array_map( fn($row) => $row['product'], $featured );

            case 'sales':
                // ONLY products that have at least one completed sale
                $sold = array_filter( $with_sales, fn($row) => $row['sales'] > 0 );
                // Sort by sales DESC, then date DESC (so your top sellers lead)
                usort( $sold, function( $a, $b ) {
                    if ( $a['sales'] === $b['sales'] ) {
                        return $b['date'] <=> $a['date'];
                    }
                    return $b['sales'] <=> $a['sales'];
                } );
                return array_map( fn($row) => $row['product'], $sold );

            default:
                return array_map( fn($row) => $row['product'], $with_sales );
        }
    }
}

/** Render grid for one tab. */
if ( ! function_exists( 'fp_render_tab_grid' ) ) {
    function fp_render_tab_grid( $tab_key ) {
        $products = fp_get_products_for_tab( $tab_key );
        $active   = ( 'bestsellers' === $tab_key ) ? ' is-active' : '';
        $classes  = 'fp-tab-panel' . $active;

        echo '<div class="' . esc_attr( $classes ) . '" data-fp-panel="' . esc_attr( $tab_key ) . '">';

        echo '<button class="fp-arrow fp-prev" type="button" aria-label="Previous"><span>&lsaquo;</span></button>';
        echo '<div class="fp-viewport"><div class="fp-grid">';

        if ( ! empty( $products ) ) {
            foreach ( $products as $product ) {

                // Make Woo template tags (like add_to_cart) see the current product.
                $GLOBALS['product'] = $product;

                $id           = $product->get_id();
                $link         = $product->get_permalink();
                $title        = $product->get_name();
                $cats         = wc_get_product_category_list( $id, ', ' );
                $price_html   = $product->get_price_html();
                $thumb_html   = $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) );
                $short_desc   = $product->get_short_description();

                // NEW: get first gallery image (if available) for hover overlay.
                $gallery_ids      = method_exists( $product, 'get_gallery_image_ids' ) ? (array) $product->get_gallery_image_ids() : array();
                $hover_image_html = '';
                if ( ! empty( $gallery_ids ) ) {
                    // Use Woo image size; adjust if you prefer another size like 'woocommerce_single'.
                    $hover_image_html = wp_get_attachment_image(
                        $gallery_ids[0],
                        'woocommerce_thumbnail',
                        false,
                        array(
                            'class'   => 'fp-hover-img',
                            'loading' => 'lazy',
                            'alt'     => esc_attr( $title ),
                        )
                    );
                }

                echo '<article class="fp-product">';

                // Badges
                echo '<div class="fp-badges">';
                // SALE badge only if the product has any completed sale(s)
                if ( fp_has_completed_sale( $product ) ) {
                    echo '<span class="fp-badge fp-badge-sale">SALE</span>';
                }
                if ( $product->is_featured() ) {
                    echo '<span class="fp-badge fp-badge-featured">FEATURED</span>';
                }
                echo '</div>';

                // Image.
                echo '<a class="fp-thumb" href="' . esc_url( $link ) . '">' . $thumb_html . '</a>';

                // Meta.
                echo '<div class="fp-meta">';
                echo '<h3 class="fp-title"><a href="' . esc_url( $link ) . '">' . esc_html( $title ) . '</a></h3>';
                if ( $cats ) {
                    echo '<div class="fp-cats">' . wp_kses_post( $cats ) . '</div>';
                }
                echo '<div class="fp-price">' . wp_kses_post( $price_html ) . '</div>';
                echo '</div>';

                // Hover overlay.
                echo '<div class="fp-hover">';

                // NEW: show first gallery image inside hover overlay (if exists).
                if ( ! empty( $hover_image_html ) ) {
                    echo '<div class="fp-hover-media">' . wp_kses_post( $hover_image_html ) . '</div>';
                }

                // Meta.
                echo '<div class="fp-meta">';
                echo '<h3 class="fp-title"><a href="' . esc_url( $link ) . '">' . esc_html( $title ) . '</a></h3>';
                if ( $cats ) {
                    echo '<div class="fp-cats">' . wp_kses_post( $cats ) . '</div>';
                }
                echo '<div class="fp-price">' . wp_kses_post( $price_html ) . '</div>';
                echo '</div>';

                // Existing short description (kept under the image).
                if ( ! empty( $short_desc ) ) {
                    echo '<div class="fp-desc">' . wp_kses_post( wp_trim_words( $short_desc, 28 ) ) . '</div>';
                }
                

                echo '<div class="fp-actions">';
                if ( function_exists( 'woocommerce_template_loop_add_to_cart' ) ) {
                    ob_start();
                    woocommerce_template_loop_add_to_cart();
                    echo wp_kses_post( ob_get_clean() );
                }
                echo '</div>';
                echo '</div>';

                echo '</article>';
            }
        } else {
            echo '<p class="fp-empty">No products found.</p>';
        }

        echo '</div></div>';
        echo '<button class="fp-arrow fp-next" type="button" aria-label="Next"><span>&rsaquo;</span></button>';
        echo '</div>';
    }
}

?>

<section class="featured-products">
    <div class="fp-inner">
        <p class="fp-kicker">WOODMART COLLECTIONS</p>
        <h2 class="fp-heading">FEATURED PRODUCTS</h2>
        <p class="fp-sub">Visit our shop to see amazing creations from our designers.</p>

        <nav class="fp-tabs" role="tablist" aria-label="Product filters">
            <button class="fp-tab is-active" role="tab" aria-selected="true" data-fp-tab="bestsellers">BEST SELLERS</button>
            <button class="fp-tab" role="tab" aria-selected="false" data-fp-tab="featured">FEATURED</button>
            <button class="fp-tab" role="tab" aria-selected="false" data-fp-tab="sales">SALES</button>
        </nav>

        <div class="fp-panels">
            <?php
            fp_render_tab_grid( 'bestsellers' );
            fp_render_tab_grid( 'featured' );
            fp_render_tab_grid( 'sales' );
            ?>
        </div>
    </div>
</section>

<script>
(function() {
    const root = document.currentScript.closest('.featured-products');
    if (!root) return;

    // Tabs
    const tabs = root.querySelectorAll('.fp-tab');
    const panels = root.querySelectorAll('.fp-tab-panel');

    function activate(tabKey) {
        tabs.forEach(btn => {
            const active = btn.dataset.fpTab === tabKey;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        panels.forEach(panel => {
            panel.classList.toggle('is-active', panel.dataset.fpPanel === tabKey);
        });
    }

    tabs.forEach(btn => {
        btn.addEventListener('click', () => activate(btn.dataset.fpTab));
    });

    // Slider buttons scroll the viewport width
    root.querySelectorAll('.fp-tab-panel').forEach(panel => {
        const viewport = panel.querySelector('.fp-viewport');
        const prev = panel.querySelector('.fp-prev');
        const next = panel.querySelector('.fp-next');

        function scrollByPage(dir) {
            const amount = viewport.clientWidth * (dir === 'next' ? 1 : -1);
            viewport.scrollBy({ left: amount, behavior: 'smooth' });
        }

        if (prev) prev.addEventListener('click', () => scrollByPage('prev'));
        if (next) next.addEventListener('click', () => scrollByPage('next'));

        panel.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft')  { prev && prev.click(); }
            if (e.key === 'ArrowRight') { next && next.click(); }
        });
    });
})();
</script>
