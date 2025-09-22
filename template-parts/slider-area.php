<div class="slider-area">
    <div class="swiper my-slider">
        <div class="swiper-wrapper">
            <?php for ($i = 1; $i <= 3; $i++) :
                $product_id = get_theme_mod("mytheme_slider_product_$i");
                if ($product_id) :
                    $product = wc_get_product($product_id);
                    if ($product) :
                        $image_id  = $product->get_image_id();
                        $image_url = wp_get_attachment_image_url($image_id, 'large');
            ?>
                <div class="swiper-slide">
                    <div class="slide-content">
                        <div class="slide-left">
                            <h2 class="product-title"><?php echo esc_html($product->get_name()); ?></h2>
                            <div class="product-desc">
                                <?php echo wp_kses_post(wp_trim_words($product->get_short_description(), 25)); ?>
                            </div>
                            <div class="product-price">
                                <?php echo wp_kses_post($product->get_price_html()); ?>
                            </div>
                            
                        </div>
                        <div class="slide-right">
                            <?php if ($image_url) : ?>
                                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($product->get_name()); ?>">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php
                    endif;
                endif;
            endfor; ?>
        </div>

        <!-- Navigation arrows -->
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>

        <!-- Pagination dots -->
        <div class="swiper-pagination"></div>
    </div>
</div>
