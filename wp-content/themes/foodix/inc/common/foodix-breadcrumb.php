<?php
/**
 * Breadcrumbs for foodix theme.
 *
 * @package     foodix
 * @author      Pixelfit
 * @copyright   Copyright (c) 2025, Pixelfit
 * @link        https://pixelfit.agency/
 * @since       foodix 1.0.0
 */



function foodix_breadcrumb_func() {
    global $post;  
    $breadcrumb_class = '';
    $breadcrumb_show = 1;

    if ( is_front_page() && is_home() ) {
        $title = get_theme_mod('breadcrumb_blog_title', __('Blog','foodix'));
        $breadcrumb_class = 'home_front_page';
    }
    elseif ( is_front_page() ) {
        $title = get_theme_mod('breadcrumb_blog_title', __('Blog','foodix'));
        $breadcrumb_show = 0;
    }
    elseif ( is_home() ) {
        if ( get_option( 'page_for_posts' ) ) {
            $title = get_the_title( get_option( 'page_for_posts') );
        }
    }
    elseif ( is_single() && 'post' == get_post_type() ) {
      $title = get_the_title();
    } 
    elseif ( is_single() && 'product' == get_post_type() ) {
        $title = get_theme_mod( 'breadcrumb_product_details', __( 'Shop', 'foodix' ) );
    } 
    elseif ( is_single() && 'courses' == get_post_type() ) {
      $title = esc_html__( 'Course Details', 'foodix' );
    } 
    elseif ( is_search() ) {
        $title = esc_html__( 'Search Results for : ', 'foodix' ) . get_search_query();
    } 
    elseif ( is_404() ) {
        $title = esc_html__( 'Page not Found', 'foodix' );
    } 
    elseif ( is_archive() ) {
        $title = get_the_archive_title();
    } 
    else {
        $title = get_the_title();
    }
 


    $_id = get_the_ID();

    if ( is_single() && 'product' == get_post_type() ) { 
        $_id = $post->ID;
    } 
    elseif ( function_exists("is_shop") AND is_shop()  ) { 
        $_id = wc_get_page_id('shop');
    } 
    elseif ( is_home() && get_option( 'page_for_posts' ) ) {
        $_id = get_option( 'page_for_posts' );
    }



    $is_breadcrumb = function_exists('tpmeta_field')? tpmeta_field('foodix_check_bredcrumb') : 'on';

    $con1 = $is_breadcrumb && ($is_breadcrumb== 'on') && $breadcrumb_show == 1;

    $con_main = is_404() ? is_404() : $con1;
    
      if (  $con_main ) {


        $hide_bg_img = function_exists('tpmeta_field')? tpmeta_field('foodix_check_bredcrumb_img') : 'on';

        // Meta field Img
        $bg_img_from_page = function_exists('tpmeta_image_field')? tpmeta_image_field('foodix_breadcrumb_bg') : '';

        // get_theme_mod Img
        $bg_img = get_theme_mod( 'breadcrumb_image' );

        $breadcrumb_bg_color = get_theme_mod( 'breadcrumb_bg_color', '#858585' );

        if ( $hide_bg_img == 'off' ) {
            $bg_main_img = '';
        }else{  
            $bg_main_img = !empty( $bg_img_from_page ) ? $bg_img_from_page['url'] : $bg_img;
        }
        
    ?>


<section class="page-banner">
    <div class="page-bg-wrapper p-r z-1 bg_cover pt-100 pb-110" data-bg-color-main="<?php echo esc_attr( $breadcrumb_bg_color ); ?>" data-bg-img="<?php print esc_attr($bg_main_img);?>">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!--=== Page Banner Content ===-->
                    <div class="page-banner-content text-center">
                        <h1 class="page-title"><?php echo wp_kses_post( $title ); ?></h1>
                        <?php if(function_exists('bcn_display')) : ?>
                        <ul class="breadcrumb-link">
                           <?php bcn_display(); ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Page Section ======-->

<?php
      }
}

add_action( 'foodix_before_main_content', 'foodix_breadcrumb_func' );

