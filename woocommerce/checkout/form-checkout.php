<?php
/**
 * Checkout Form (two-column layout)
 *
 * Copy to: yourtheme/woocommerce/checkout/form-checkout.php
 *
 * Keeps all WooCommerce hooks intact, only changes the structure/classes
 * so you can style it like the screenshot (billing left, order review right).
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.1.0
 */

defined( 'ABSPATH' ) || exit;?>




<?php get_template_part('template-parts/header', 'topbar'); ?>

<?php get_template_part('template-parts/header', 'menu'); ?>

<?php get_template_part( 'template-parts/mainmenu' ); ?>

<?php get_template_part('template-parts/shop-section'); ?>




<?php if ( is_checkout() ) : ?>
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


<?php endif; 
do_action( 'woocommerce_before_checkout_form', WC()->checkout() );

// If checkout registration is disabled and not logged in, show message.
if ( ! WC()->checkout()->is_registration_enabled() && WC()->checkout()->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}
?>



<form name="checkout" method="post" class="checkout woocommerce-checkout"
	action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">

	<div class="spc-checkout-wrap woocommerce-flex-row"><!-- FLEX WRAPPER -->

		<!-- LEFT: Customer details (Billing / Shipping / Notes) -->
		<div class="checkout-main">

			<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

			<?php if ( WC()->checkout()->get_checkout_fields() ) : ?>
				<div id="customer_details">

					<div class="woocommerce-billing-fields">
						<?php do_action( 'woocommerce_checkout_billing' ); ?>
					</div>

					<div class="woocommerce-shipping-fields">
						<?php do_action( 'woocommerce_checkout_shipping' ); ?>
					</div>

					<?php
					// Additional fields (order notes etc.) are output via this hook.
					do_action( 'woocommerce_checkout_after_customer_details' );
					?>

				</div>
			<?php endif; ?>

		</div><!-- /.checkout-main -->

		<!-- RIGHT: Order review (cart items, totals, payments, place order) -->
		<div class="checkout-side">

			<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>

			<h3 id="order_review_heading"><?php esc_html_e( 'Your order', 'woocommerce' ); ?></h3>

			<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

			<div id="order_review" class="woocommerce-checkout-review-order">
				<?php do_action( 'woocommerce_checkout_order_review' ); ?>
			</div>

			<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>

		</div><!-- /.checkout-side -->

	</div><!-- /.spc-checkout-wrap -->

</form>

<?php do_action( 'woocommerce_after_checkout_form', WC()->checkout() ); ?>

<?php get_template_part( 'template-parts/footer-section' ); ?>
