<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>


<div class="topbar">
    <div class="topbar-left">
        <span class="border-topbarmenu"><?php echo esc_html(get_theme_mod('mytheme_left_text', 'ENGLISH')); ?></span>
        <span class="border-topbarmenu-right"><?php echo esc_html(get_theme_mod('mytheme_left_text', 'COUNTRY')); ?></span>

        <span class="border-topbarmenu-padding"><?php echo esc_html(get_theme_mod('mytheme_shipping_text', 'FREE SHIPPING FOR ALL ORDERS OF $150')); ?></span>
    </div>

    <div class="topbar-right">
        <div class="social-icons">
            <a href="<?php echo esc_url(get_theme_mod('mytheme_facebook_link', '#')); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="<?php echo esc_url(get_theme_mod('mytheme_x_link', '#')); ?>" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="<?php echo esc_url(get_theme_mod('mytheme_instagram_link', '#')); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="<?php echo esc_url(get_theme_mod('mytheme_youtube_link', '#')); ?>" target="_blank"><i class="fab fa-youtube"></i></a>
        </div>
        <div class="social-links">
        <a href="<?php echo esc_url(get_theme_mod('mytheme_newsletter_link', '#')); ?>"  class="border-topbarmenu">NEWSLETTER</a>
        <a href="<?php echo esc_url(get_theme_mod('mytheme_contact_link', '#')); ?>"  class="border-topbarmenu-padding">CONTACT US</a>
        <a href="<?php echo esc_url(get_theme_mod('mytheme_faqs_link', '#')); ?>"  class="border-topbarmenu">FAQS</a>
        </div>
    </div>
</div>



