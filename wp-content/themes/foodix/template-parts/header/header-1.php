<?php 

	/**
	 * Template part for displaying header layout one
	 *
	 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
	 *
	 * @package Foodix
	*/

    // Header Logo
    // $foodix_logo = get_template_directory_uri() . '/assets/images/logo/logo-main.png';
    // $foodix_site_logo = get_theme_mod( 'header_logo', $foodix_logo );

    $foodix_side_logo_url = get_template_directory_uri() . '/assets/images/logo/logo-main.png';
     $header_mobile_logo = get_theme_mod( 'header_mobile_logo', $foodix_side_logo_url );

   // Button Text
   $header_top_button_switch = get_theme_mod( 'header_top_button_switch', false);
   $header_button_text = get_theme_mod( 'header_button_text', __( 'Get A Quote', 'foodix' ) );

    // Header Side Follow Text
   $header_follow_text = get_theme_mod( 'header_side_follow_text', __( 'Follow Us', 'foodix' ) );
   // Button link
   $header_button_link = get_theme_mod( 'header_button_link', __( '#', 'foodix' ) );
   


    // Header Side info switch
    $header_side_info_switch = get_theme_mod( 'header_side_info_switch', false);

    // Header Search and cart icon switch
    $header_search_icon_switch = get_theme_mod( 'header_search_icon_switch', false);
    $header_cart_switch = get_theme_mod( 'header_cart_switch', false);

    // Header Right Switch
    $header_right_switch = get_theme_mod( 'header_right_switch', false);
    $foodix_menu_position = $header_right_switch ? '' : 'header_right_switch_off';



    // Mate Field
    $header_logo_img_from_page = function_exists('tpmeta_image_field')? tpmeta_image_field('foodix_header_logo_Fromp_image') : '';

    if(!empty( $header_logo_img_from_page )){
        $foodix_site_logo = $header_logo_img_from_page['url'];
    }else{
        $foodix_logo = get_template_directory_uri() . '/assets/images/logo/logo-main.png';
        $foodix_site_logo = get_theme_mod( 'header_logo', $foodix_logo );

        $foodix_side_logo_url = get_template_directory_uri() . '/assets/images/logo/logo-main.png';
        $header_mobile_logo = get_theme_mod( 'header_mobile_logo', $foodix_side_logo_url );
    };


?>

<!-- header area end -->
<?php get_template_part( 'template-parts/header/header-side-info' ); ?>

<!--====== Start Overlay ======-->
<div class="offcanvas__overlay"></div>

<!--====== Start Header Area ======-->
<header class="header-area page-header">
    <div class="container">
        <div class="header-navigation">
            <div class="nav-overlay"></div>
            <div class="primary-menu">
                <?php if(!empty($foodix_site_logo)) : ?>
                <!--=== Site Branding ===-->
                <div class="site-branding">
                    <a href="<?php print esc_url( home_url( '/' ) );?>" class="brand-logo"><img src="<?php echo esc_url($foodix_site_logo); ?>" alt="<?php print esc_attr__( 'Brand Logo', 'foodix' );?>"></a>
                </div>
                <?php endif; ?>
                <div class="nav-inner-menu">
                    <!--=== Foodix Nav Menu ===-->
                    <div class="foodix-nav-menu">
                        <?php if(!empty($header_mobile_logo)) : ?>
                        <!--=== Mobile Logo ===-->
                        <div class="mobile-logo mb-30 d-block d-xl-none text-center">
                            <a href="<?php print esc_url( home_url( '/' ) );?>" class="brand-logo"><img src="<?php echo esc_url($header_mobile_logo); ?>" alt="<?php print esc_attr__( 'Brand Logo', 'foodix' );?>"></a>
                        </div>
                        <?php endif; ?>
                        <!--=== Main Menu ===-->
                        <?php if(function_exists('foodix_header_menu')) : ?>
                            <nav class="main-menu">
                                <?php foodix_header_menu(); ?>
                            </nav>
                        <?php endif; ?>

                        <?php if(!empty($header_side_info_switch)) : ?>
                        <?php if(!empty($header_top_button_switch)) : ?>
                        <?php if(!empty($header_button_text)) : ?>
                        <!--=== Nav Button ===-->
                        <div class="nav-button mt-10 d-block d-xl-none text-center">
                            
                        <div class="header-side-social text-start mb-30">
                            <?php if(!empty($header_follow_text)) :?>
                                <h3 class="mb-20"><?php echo esc_html($header_follow_text)?></h3>
                            <?php endif; ?>
                            <?php 
                            if(function_exists('foodix_header_social_profiles')) :
                                    foodix_header_social_profiles();
                            endif; 
                            ?>
                        </div>

                            <a href="<?php echo esc_url($header_button_link); ?>" class="theme-btn style-one"><?php echo esc_html($header_button_text)?></a>
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>
                        <?php endif; ?>

                    </div>
                    <!--=== Nav Right Item ===-->
                    <div class="nav-right-item">
                         <?php if(!empty($header_right_switch)) : ?>
                        <?php if(!empty($header_top_button_switch)) : ?>
                        <?php if(!empty($header_button_text)) : ?>
                        <div class="nav-button nav-button-ml-40 d-none d-xl-block">
                            <a href="<?php echo esc_url($header_button_link); ?>" class="theme-btn style-one"><?php echo esc_html($header_button_text)?></a>
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>

                        <?php if(!empty($header_cart_switch)) : ?>
                        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                        <div class="cart-button">
                            <i class="far fa-shopping-cart"></i>
                            <span id="tp-cart-item" class="cart__count pf-cart-item"><?php echo esc_html( WC()->cart->cart_contents_count ); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>

                        <?php endif; ?>
                        <div class="navbar-toggler">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header><!--====== End Header Area ======-->



<?php // foodix_search_form
function foodix_search_form_header() {
    ?>
        <!--====== Search From ======-->
    <div class="modal fade search-modal" id="search-modal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form>
                    <div class="form-group">
                        <input type="search" class="form_control" placeholder="<?php print esc_attr__( 'Search...', 'foodix' );?>" name="s" value="<?php print esc_attr( get_search_query() )?>">
                        <button class="button-for-search-header" type="submit"><label><i class="fa fa-search"></i></label></button>
                    </div>
                </form>
            </div>
        </div>
    </div><!--====== Search From ======-->

<?php
}
//add_action( 'foodix_before_main_content', 'foodix_search_form_header' );?>

<!-- Mini Cart -->
<?php get_template_part( 'template-parts/header/mini-cart-sidebar' ); ?>