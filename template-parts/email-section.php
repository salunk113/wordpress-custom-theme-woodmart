<section class="email-section" id="email-section">
  <div class="email-section__inner">

    <?php if ( $image = get_theme_mod('email_section_image') ) : ?>
      <div class="email-section__media">
        <img src="<?php echo esc_url($image); ?>" alt="<?php esc_attr_e('Newsletter illustration','yourtextdomain'); ?>">
      </div>
    <?php endif; ?>

    <div class="email-section__content">
      <h2 class="email-section__title">JOIN OUR NEWSLETTER NOW</h2>

      <form class="email-section__form" id="emailSectionForm">
        <input
          type="email"
          name="email"
          class="email-section__input"
          placeholder="Your email address"
          required
          aria-label="Email address"
        />
        <button class="email-section__btn" type="submit">SIGN UP</button>

        <?php /* security nonce for AJAX */ ?>
        <input type="hidden" name="email_section_nonce" value="<?php echo esc_attr( wp_create_nonce( 'email_section_subscribe' ) ); ?>">
      </form>

      <p class="email-section__policy">
        Will be used in accordance with our <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>
      </p>

      <div class="email-section__message" id="emailSectionMsg" aria-live="polite" role="status"></div>
    </div>
  </div>
</section>
