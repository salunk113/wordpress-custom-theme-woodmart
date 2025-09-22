<?php
/**
 * Template part: Logo Section
 * Shows up to 6 logos from the Customizer in a 5-up looping slider.
 *
 * Usage in front-page.php: get_template_part( 'template-parts/logo-section' );
 */

$logos = array();
for ( $i = 1; $i <= 6; $i++ ) {
    $url = get_theme_mod( "logo_img_$i" );
    if ( $url ) {
        $logos[] = esc_url( $url );
    }
}

if ( empty( $logos ) ) {
    return; // nothing selected
}
?>
<section class="logo-strip" aria-label="<?php esc_attr_e( 'Brand logos', 'mytheme' ); ?>">
    <div class="logo-strip__viewport">
        <ul class="logo-strip__track" id="logoStripTrack">
            <?php foreach ( $logos as $idx => $logo_url ) : ?>
                <li class="logo-strip__slide">
                    <img
                        src="<?php echo $logo_url; ?>"
                        alt="<?php printf( esc_attr__( 'Brand logo %d', 'mytheme' ), $idx + 1 ); ?>"
                        loading="lazy"
                        decoding="async"
                    />
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <button class="logo-strip__nav logo-strip__nav--prev" type="button" aria-label="<?php esc_attr_e( 'Previous', 'mytheme' ); ?>">‹</button>
    <button class="logo-strip__nav logo-strip__nav--next" type="button" aria-label="<?php esc_attr_e( 'Next', 'mytheme' ); ?>">›</button>
</section>
