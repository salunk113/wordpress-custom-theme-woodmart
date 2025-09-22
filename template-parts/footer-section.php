<?php
/**
 * Template Part: Footer Section (custom, extended)
 */

$logo_url  = get_theme_mod( 'footer_logo' );
$about_h   = get_theme_mod( 'footer_about_heading', __( 'About', 'mytheme' ) );
$about_txt = get_theme_mod( 'footer_about_text', '' );

$contact_h = get_theme_mod( 'footer_contact_heading', __( 'Contact', 'mytheme' ) );
$address   = get_theme_mod( 'footer_address', '' );
$phone     = get_theme_mod( 'footer_phone', '' );
$fax       = get_theme_mod( 'footer_fax', '' );
$email     = get_theme_mod( 'footer_email', '' );

$links_h   = get_theme_mod( 'footer_links_heading', __( 'USEFUL LINKS', 'mytheme' ) );
$links     = array();
for ( $i = 1; $i <= 6; $i++ ) {
    $label = trim( (string) get_theme_mod( "footer_link_{$i}_label" ) );
    $url   = trim( (string) get_theme_mod( "footer_link_{$i}_url" ) );
    if ( $label && $url ) {
        $links[] = array( 'label' => $label, 'url' => $url );
    }
}

/* Recent posts settings */
$recent_on   = (bool) get_theme_mod( 'footer_recent_enable', 1 );
$recent_h    = get_theme_mod( 'footer_recent_heading', __( 'RECENT POSTS', 'mytheme' ) );
$recent_count = max( 1, min( 5, (int) get_theme_mod( 'footer_recent_count', 3 ) ) );

/* Bottom: Our Store */
$store_h = get_theme_mod( 'footer_store_heading', __( 'Our Store', 'mytheme' ) );
$store_lines = array();
for ( $i = 1; $i <= 5; $i++ ) {
    $v = trim( (string) get_theme_mod( "footer_store_text_$i" ) );
    if ( $v ) $store_lines[] = $v;
}

/* Bottom: Footer Menu */
$menu_h = get_theme_mod( 'footer_menu_heading', __( 'Footer Menu', 'mytheme' ) );
$menu_links = array();
for ( $i = 1; $i <= 5; $i++ ) {
    $label = trim( (string) get_theme_mod( "footer_menu_link_{$i}_label" ) );
    $url   = trim( (string) get_theme_mod( "footer_menu_link_{$i}_url" ) );
    if ( $label && $url ) $menu_links[] = array( 'label' => $label, 'url' => $url );
}

/** helpers */
$tel_href = function( $number ) {
    $clean = preg_replace( '/[^0-9+]/', '', (string) $number );
    return $clean ? 'tel:' . $clean : '';
};
$email_href = function( $mail ) {
    $safe = sanitize_email( $mail );
    return $safe ? 'mailto:' . antispambot( $safe ) : '';
};
?>

<footer class="custom-footer" role="contentinfo">
  <div class="custom-footer__inner custom-footer__grid">
    <!-- Col 1: logo + about -->
    <div class="custom-footer__col custom-footer__col--about">
      <?php if ( $logo_url ) : ?>
        <div class="custom-footer__logo">
          <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo('name') ); ?>" loading="lazy" decoding="async">
        </div>
      <?php endif; ?>

      <?php if ( $about_h ) : ?>
        <h3 class="custom-footer__heading"><?php echo esc_html( $about_h ); ?></h3>
      <?php endif; ?>

      <?php if ( $about_txt ) : ?>
        <div class="custom-footer__about">
          <?php echo wpautop( wp_kses_post( $about_txt ) ); ?>
        </div>
      <?php endif; ?>

      <!-- email add -->

      <ul class="custom-footer__contact">
        <?php if ( $address ) : ?>
          <li><span class="icon" aria-hidden="true">📍</span><span><?php echo nl2br( esc_html( $address ) ); ?></span></li>
        <?php endif; ?>
        <?php if ( $phone ) : ?>
          <li><span class="icon" aria-hidden="true">☎️</span> 
            <?php $tel = $tel_href( $phone ); ?>
            <?php if ( $tel ) : ?><a href="<?php echo esc_url( $tel ); ?>"><?php echo esc_html( $phone ); ?></a><?php else : ?><span><?php echo esc_html( $phone ); ?></span><?php endif; ?>
          </li>
        <?php endif; ?>
        
        <?php if ( $email ) : ?>
          <li><span class="icon" aria-hidden="true">✉️</span><a href="<?php echo esc_url( $email_href( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></li>
        <?php endif; ?>
      </ul>



    </div>

     <!-- Col 4: recent posts -->
     <?php if ( $recent_on ) : ?>
      <div class="custom-footer__col custom-footer__col--recent">
        <?php if ( $recent_h ) : ?>
          <h3 class="custom-footer__heading"><?php echo esc_html( $recent_h ); ?></h3>
        <?php endif; ?>

        <?php
        $q = new WP_Query( array(
          'posts_per_page'      => $recent_count,
          'post_status'         => 'publish',
          'ignore_sticky_posts' => true,
          'no_found_rows'       => true,
        ) );
        if ( $q->have_posts() ) : ?>
          <ul class="custom-footer__recent">
            <?php while ( $q->have_posts() ) : $q->the_post(); ?>
              <li>
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
              </li>
            <?php endwhile; wp_reset_postdata(); ?>
          </ul>
        <?php else : ?>
          <p class="custom-footer__muted"><?php esc_html_e( 'No posts yet.', 'mytheme' ); ?></p>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <!-- Col 2: our store -->
    <div class="custom-footer__col custom-footer__col--contact">
    <div class="custom-footer__bottomcol custom-footer__bottomcol--store">
      <?php if ( $store_h ) : ?><h4 class="custom-footer__subheading"><?php echo esc_html( $store_h ); ?></h4><?php endif; ?>
      <?php if ( ! empty( $store_lines ) ) : ?>
        <ul class="custom-footer__list">
          <?php foreach ( $store_lines as $line ) : ?>
            <li><?php echo esc_html( $line ); ?></li>
          <?php endforeach; ?>
        </ul>
      <?php else : ?>
        <p class="custom-footer__muted"><?php esc_html_e( 'Add store info in Customizer.', 'mytheme' ); ?></p>
      <?php endif; ?>
    </div>

    </div>

    

    <!-- Col 3: useful links -->
    <div class="custom-footer__col custom-footer__col--links">
      <?php if ( $links_h ) : ?>
        <h3 class="custom-footer__heading"><?php echo esc_html( $links_h ); ?></h3>
      <?php endif; ?>
      <?php if ( ! empty( $links ) ) : ?>
        <ul class="custom-footer__links">
          <?php foreach ( $links as $item ) : ?>
            <li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
          <?php endforeach; ?>
        </ul>
      <?php else : ?>
        <p class="custom-footer__muted"><?php esc_html_e( 'Add links in the Customizer.', 'mytheme' ); ?></p>
      <?php endif; ?>
    </div>

   

          <!-- last footer menu -->
    <div class="custom-footer__bottomcol custom-footer__bottomcol--menu">
      <?php if ( $menu_h ) : ?><h4 class="custom-footer__subheading"><?php echo esc_html( $menu_h ); ?></h4><?php endif; ?>
      <?php if ( ! empty( $menu_links ) ) : ?>
        <ul class="custom-footer__list">
          <?php foreach ( $menu_links as $item ) : ?>
            <li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
          <?php endforeach; ?>
        </ul>
      <?php else : ?>
        <p class="custom-footer__muted"><?php esc_html_e( 'Add footer menu links in Customizer.', 'mytheme' ); ?></p>
      <?php endif; ?>
    </div>


  </div>

  <!-- Bottom row: Our Store (left) + Footer Menu (right) -->
 

  <?php if ( get_theme_mod( 'footer_copyright' ) ) : ?>
    <div class="custom-footer__bottom">
      <p><?php echo wp_kses_post( get_theme_mod( 'footer_copyright' ) ); ?></p>
    </div>
  <?php endif; ?>
</footer>
