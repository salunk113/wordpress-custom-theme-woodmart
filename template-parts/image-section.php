<?php
$subheading = get_theme_mod( 'image_section_subheading', 'ALL-IN-ONE ECOMMERCE SOLUTION' );
$heading    = get_theme_mod( 'image_section_heading', 'WoodMart - WooCommerce Theme' );
$desc       = get_theme_mod( 'image_section_desc', '' );
$btn1_text  = get_theme_mod( 'image_section_btn1_text', 'READ MORE' );
$btn1_url   = get_theme_mod( 'image_section_btn1_url', '#' );
$btn2_text  = get_theme_mod( 'image_section_btn2_text', 'CONTACT US' );
$btn2_url   = get_theme_mod( 'image_section_btn2_url', '#' );
$image      = get_theme_mod( 'image_section_image', '' );
?>
<section class="image-section">
  <div class="image-section__inner">
    <div class="image-section__content">
      <?php if ( $subheading ) : ?>
        <p class="image-section__subheading"><?php echo esc_html( $subheading ); ?></p>
      <?php endif; ?>

      <?php if ( $heading ) : ?>
        <h2 class="image-section__heading"><?php echo esc_html( $heading ); ?></h2>
      <?php endif; ?>

      <?php if ( $desc ) : ?>
        <div class="image-section__desc"><?php echo wp_kses_post( wpautop( $desc ) ); ?></div>
      <?php endif; ?>

      <div class="image-section__buttons">
        <?php if ( $btn1_text ) : ?>
          <a class="btn btn-primary" href="<?php echo esc_url( $btn1_url ); ?>"><?php echo esc_html( $btn1_text ); ?></a>
        <?php endif; ?>
        <?php if ( $btn2_text ) : ?>
          <a class="btn btn-secondary" href="<?php echo esc_url( $btn2_url ); ?>"><?php echo esc_html( $btn2_text ); ?></a>
        <?php endif; ?>
      </div>
    </div>

    <div class="image-section__image">
      <?php if ( $image ) : ?>
        <img src="<?php echo esc_url( $image ); ?>" alt="">
      <?php endif; ?>
    </div>
  </div>
</section>
