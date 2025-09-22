<?php get_template_part('template-parts/header', 'topbar'); ?>

<?php get_template_part('template-parts/header', 'menu'); ?>

<?php get_template_part( 'template-parts/mainmenu' ); ?>

<?php get_template_part('template-parts/shop-section'); ?>


<?php if ( is_shop() ) : ?>
<style>
    .browse-categories .categories-dropdown {
    display: block !important;
    visibility: hidden !important;
    opacity: 1   !important;
    /* position: static !important; keep it below button */
}
/* show on hover */
.browse-categories:hover .categories-dropdown {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    position: absolute !important; /* or relative depending on your layout */
}
</style>
<?php endif; ?>

<?php
/**
 * Product Archive (Shop) Template
 * Shows 3 products per row and uses native WooCommerce pagination.
 */
defined('ABSPATH') || exit;

get_header('shop');

do_action('woocommerce_before_main_content');

if ( apply_filters('woocommerce_show_page_title', true) ) : ?>
    <header class="woocommerce-products-header">
        <h1 class="woocommerce-products-header__title page-title">
            <?php woocommerce_page_title(); ?>
        </h1>
        <?php do_action('woocommerce_archive_description'); ?>
    </header>
<?php endif; ?>

<?php if ( woocommerce_product_loop() ) : ?>
  

    <?php
    /**
     * Hook: woocommerce_before_shop_loop
     * - result count
     * - catalog ordering
     */
    do_action('woocommerce_before_shop_loop');

    // Open products container (adds <ul class="products columns-x">)
    woocommerce_product_loop_start();

    if ( wc_get_loop_prop('total') ) :
        while ( have_posts() ) :
            the_post();

            /**
             * Hook: woocommerce_shop_loop
             * - sale flash, badges, etc.
             */
            do_action('woocommerce_shop_loop');

            // Single product card
            wc_get_template_part('content', 'product');

        endwhile;
    endif;

    // Close products container
    woocommerce_product_loop_end();

    /**
     * Hook: woocommerce_after_shop_loop
     * - pagination lives here (woocommerce_pagination)
     */
    do_action('woocommerce_after_shop_loop');

else :

    do_action('woocommerce_no_products_found');

endif;

// Optional theme sections


do_action('woocommerce_after_main_content');

// If you want a sidebar, uncomment the next line and style it:
// do_action('woocommerce_sidebar');

get_footer('shop');

?>

<?php get_template_part( 'template-parts/logo-section' ); ?>

<?php get_template_part( 'template-parts/footer-section' ); ?>

<script>
    
    (function () {
    const track = document.getElementById('logoStripTrack');
    if (!track) return;
  
    const prevBtn = document.querySelector('.logo-strip__nav--prev');
    const nextBtn = document.querySelector('.logo-strip__nav--next');
  
    // Original slides (never mutated)
    const originalSlides = Array.from(track.children);
    const totalOriginal = originalSlides.length;
  
    // State
    let V = getVisibleCount(); // how many are visible (5/3/2)
    let index = V;             // start after the leading clones
    let isAnimating = false;
  
    // ----- helpers -----
    function getVisibleCount() {
      const w = window.innerWidth;
      if (w >= 1025) return 5;
      if (w >= 641)  return 3;
      return 2;
    }
  
    function getGap() {
      const styles = window.getComputedStyle(track);
      const gap = parseFloat(styles.columnGap || styles.gap || 0);
      return isNaN(gap) ? 0 : gap;
    }
  
    function stepWidth() {
      const slide = track.querySelector('.logo-strip__slide');
      return slide ? slide.getBoundingClientRect().width + getGap() : 0;
    }
  
    function setTransform(i, withTransition = true) {
      if (!withTransition) track.style.transition = 'none';
      const x = -stepWidth() * i;
      track.style.transform = `translateX(${x}px)`;
      if (!withTransition) {
        // Force reflow so next transition can happen
        // eslint-disable-next-line no-unused-expressions
        track.offsetHeight;
        track.style.transition = '';
      }
    }
  
    function clearClones() {
      track.querySelectorAll('.logo-strip__slide[data-clone="1"]').forEach(n => n.remove());
    }
  
    function setupClones() {
      clearClones();
      V = Math.min(getVisibleCount(), totalOriginal); // guard if fewer than V slides
  
      // Clone first V to end
      originalSlides.slice(0, V).forEach(s => {
        const c = s.cloneNode(true);
        c.setAttribute('data-clone', '1');
        track.appendChild(c);
      });
  
      // Clone last V to start
      originalSlides.slice(-V).forEach(s => {
        const c = s.cloneNode(true);
        c.setAttribute('data-clone', '1');
        track.insertBefore(c, track.firstChild);
      });
  
      // Reset index and jump to the first real slide (after the prepended clones)
      index = V;
      setTransform(index, false);
    }
  
    function next() {
      if (isAnimating) return;
      isAnimating = true;
      index += 1;
      setTransform(index, true);
    }
  
    function prev() {
      if (isAnimating) return;
      isAnimating = true;
      index -= 1;
      setTransform(index, true);
    }
  
    // When a transition ends, if we are on a clone edge, snap to the same visual slide in the real set
    track.addEventListener('transitionend', () => {
      const lastRealIndex = V + totalOriginal - 1;
  
      if (index > lastRealIndex) {
        // moved past last real -> snap back to first real
        index = V;
        setTransform(index, false);
      } else if (index < V) {
        // moved before first real -> snap to last real
        index = V + totalOriginal - 1;
        setTransform(index, false);
      }
      isAnimating = false;
    });
  
    // Nav
    prevBtn && prevBtn.addEventListener('click', prev);
    nextBtn && nextBtn.addEventListener('click', next);
  
    // Build & start
    setupClones();
  
    // Rebuild clones and keep position on resize (so no blanks at breakpoints)
    let resizeTO;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTO);
      resizeTO = setTimeout(() => {
        const currentOffset = index - V; // where we were within real list
        setupClones();
        // restore similar position after rebuild
        index = V + Math.max(0, Math.min(totalOriginal - 1, currentOffset));
        setTransform(index, false);
      }, 150);
    });
  
    // Optional autoplay: uncomment to enable
    // let auto = setInterval(next, 3500);
    // track.addEventListener('mouseenter', () => clearInterval(auto));
    // track.addEventListener('mouseleave', () => (auto = setInterval(next, 3500)));
  })();

  
</script>