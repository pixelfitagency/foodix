<!--====== Start Sidemenu-wrapper-cart Area ======-->
<div class="sidemenu-wrapper-cart">
    <div class="sidemenu-content">
        <div class="widget widget-shopping-cart">
            <h4><?php echo esc_html__('My cart','foodix')?></h4>
            <div class="sidemenu-cart-close"><i class="far fa-times"></i></div>
            <div class="widget-shopping-cart-content">
                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                <div class="mini_shopping_cart_box"><?php woocommerce_mini_cart(); ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div><!--====== End Sidemenu-wrapper-cart Area ======-->