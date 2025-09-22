<?php
/**
 * Template Part: Image Carousel (hero slider)
 * File: template-parts/image-carocel.php
 *
 * Shows exactly 3 products selected in Customizer.
 *  - Left: product image
 *  - Right: category (small), product name (big), short description, price + Add to cart
 *  - Green background with big "BESTSELLERS" watermark text
 *  - One slide visible at a time, arrows + dots, loops
 */

if ( ! function_exists( 'wc_get_product' ) ) {
	echo '<p style="color:#c00">WooCommerce is required for this section.</p>';
	return;
}

/** Get product IDs from Customizer (fallback to latest products if missing) */
$ids = array_filter( array(
	absint( get_theme_mod( 'ic_product_1', 0 ) ),
	absint( get_theme_mod( 'ic_product_2', 0 ) ),
	absint( get_theme_mod( 'ic_product_3', 0 ) ),
) );

$products = array();
foreach ( $ids as $id ) {
	$p = wc_get_product( $id );
	if ( $p && 'publish' === $p->get_status() ) {
		$products[] = $p;
	}
}
if ( empty( $products ) ) {
	// Fallback: latest 3 published products
	$products = wc_get_products( array(
		'status'     => 'publish',
		'limit'      => 3,
		'orderby'    => 'date',
		'order'      => 'DESC',
		'visibility' => 'catalog',
	) );
}

?>
<section class="ic-hero">
	<div class="ic-hero__bg-text" aria-hidden="true">BESTSELLERS</div>

	<button class="ic-hero__arrow ic-hero__prev" type="button" aria-label="Previous slide">‹</button>

	<div class="ic-hero__viewport">
		<div class="ic-hero__track">
			<?php foreach ( $products as $product ) :
				$GLOBALS['product'] = $product; // for WC helpers (price/html)
				$id          = $product->get_id();
				$title       = $product->get_name();
				$link        = $product->get_permalink();
				$cats        = wc_get_product_category_list( $id, ', ' );
				$short_desc  = $product->get_short_description();
				$price_html  = $product->get_price_html();
				$image_html  = $product->get_image( 'large', array( 'loading' => 'lazy' ) );

				$add_url     = $product->add_to_cart_url();
				$add_text    = $product->add_to_cart_text();
				$add_classes = implode( ' ', array_filter( array(
					'button',
					'product_type_' . $product->get_type(),
					$product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
					$product->supports( 'ajax_add_to_cart' ) ? 'ajax_add_to_cart' : '',
				) ) );
			?>
			<article class="ic-hero__slide">
				<div class="ic-hero__inner">
					<div class="ic-hero__left">
						<a class="ic-hero__image" href="<?php echo esc_url( $link ); ?>">
							<?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>

					<div class="ic-hero__right">
						<?php if ( $cats ) : ?>
							<p class="ic-hero__kicker"><?php echo wp_kses_post( $cats ); ?></p>
						<?php endif; ?>

						<h2 class="ic-hero__title"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $title ); ?></a></h2>

						<?php if ( $short_desc ) : ?>
							<div class="ic-hero__desc"><?php echo wp_kses_post( wpautop( wp_trim_words( $short_desc, 35 ) ) ); ?></div>
						<?php endif; ?>

						<div class="ic-hero__buy">
							<div class="ic-hero__price"><?php echo wp_kses_post( $price_html ); ?></div>
							<a href="<?php echo esc_url( $add_url ); ?>"
							   data-product_id="<?php echo esc_attr( $id ); ?>"
							   class="ic-hero__cta <?php echo esc_attr( $add_classes ); ?>">
								<?php echo esc_html( $add_text ); ?>
							</a>
						</div>
					</div>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</div>

	<button class="ic-hero__arrow ic-hero__next" type="button" aria-label="Next slide">›</button>

	<div class="ic-hero__dots" role="tablist" aria-label="Carousel pagination"></div>
</section>

<script>
/* lightweight slider: 1 slide at a time, arrows + dots, loops */
(function(){
	const root = document.currentScript.previousElementSibling; // .ic-hero section
	if(!root || !root.classList.contains('ic-hero')) return;

	const track   = root.querySelector('.ic-hero__track');
	const slides  = Array.from(root.querySelectorAll('.ic-hero__slide'));
	const prevBtn = root.querySelector('.ic-hero__prev');
	const nextBtn = root.querySelector('.ic-hero__next');
	const dotsEl  = root.querySelector('.ic-hero__dots');

	let index = 0;
	const total = slides.length;

	function go(i){
		index = (i + total) % total;
		track.style.transform = 'translateX(' + (-index * 100) + '%)';
		updateDots();
	}

	function makeDots(){
		dotsEl.innerHTML = '';
		for(let i=0;i<total;i++){
			const b = document.createElement('button');
			b.type = 'button';
			b.setAttribute('aria-label','Go to slide ' + (i+1));
			b.addEventListener('click', ()=> go(i));
			dotsEl.appendChild(b);
		}
		updateDots();
	}
	function updateDots(){
		const dots = dotsEl.querySelectorAll('button');
		dots.forEach((d, i)=> d.classList.toggle('is-active', i === index));
	}

	prevBtn.addEventListener('click', ()=> go(index-1));
	nextBtn.addEventListener('click', ()=> go(index+1));
	makeDots();
	go(0);
})();
</script>
