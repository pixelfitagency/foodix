<?php 

/**
 * Template part for displaying footer layout three
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package foodix
*/

    $footer_copyright_switch = get_theme_mod( 'footer_copyright_switch', true );
    $footer_shape_switch = get_theme_mod( 'footer_shape_switch', false );


    
    // theme
    $footer_bg_color = get_theme_mod( 'footer_bg_color', '#121619' );



    // page
    $foodix_footer_bg_color = function_exists('tpmeta_field')? tpmeta_field('foodix_footer_bg_color') : '';


    // Footer BG Img
    $footer_bg_color_main =  !empty( $foodix_footer_bg_color)  ? $foodix_footer_bg_color : $footer_bg_color;



    // footer_columns
    $footer_columns = 0;
    $footer_widgets = get_theme_mod( 'footer_widget_number', 4 );

    switch ( $footer_widgets ) {
    case '1':
        $footer_class[1] = 'col-lg-12 mb-40';
        break;
    case '2':
        $footer_class[1] = 'col-lg-6 col-md-6 mb-30';
        $footer_class[2] = 'col-lg-6 col-md-6 mb-30';
        break;
    case '3':
        $footer_class[1] = 'col-xl-4 col-lg-4 col-md-6 mb-30';
        $footer_class[2] = 'col-xl-4 col-lg-4 col-md-6 mb-30';
        $footer_class[3] = 'col-xl-4 col-lg-4 mb-30';
        break;
    case '4':
        $footer_class[1] = 'col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-30';
        $footer_class[2] = 'col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-30';
        $footer_class[3] = 'col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-30';
        $footer_class[4] = 'col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-30';
        break;
    default:
        $footer_class = 'col-xl-3 col-lg-6 col-md-6 mb-30';
        break;
    }

?>


 

<!--====== Start Footer ======-->
<footer class="footer-default p-r z-1" data-bg-color-main="<?php echo esc_attr($footer_bg_color_main)?>">
    <?php if ( is_active_sidebar('footer-1') OR is_active_sidebar('footer-2') OR is_active_sidebar('footer-3') OR is_active_sidebar('footer-4') ): ?>
    <?php if($footer_shape_switch == 'on') : ?>

        <div class="footer-shape f-shape_one scene">
            <span data-depth=".3">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/shape/shape-2.png' ); ?>" alt="shape">
            </span>
        </div>

        <div class="footer-shape f-shape_two scene">
            <span data-depth=".4">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/shape/shape-3.png' ); ?>" alt="shape">
            </span>
        </div>

        <div class="footer-shape f-shape_three scene">
            <span data-depth=".5">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/shape/shape-4.png' ); ?>" alt="shape">
            </span>
        </div>

        <div class="footer-shape f-shape_four scene">
            <span data-depth=".6">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/shape/shape-5.png' ); ?>" alt="shape">
            </span>
        </div>

        <div class="footer-shape f-shape_five scene">
            <span data-depth=".7">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/shape/shape-6.png' ); ?>" alt="shape">
            </span>
        </div>

        <div class="footer-shape f-shape_six scene">
            <span data-depth=".8">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/shape/shape-7.png' ); ?>" alt="shape">
            </span>
        </div>

        <div class="footer-shape f-shape_seven scene">
            <span data-depth=".9">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/shape/shape-8.png' ); ?>" alt="shape">
            </span>
        </div>


    <?php endif; ?>
    <div class="container">
        <!--=== Footer Widget Area ===-->
        <div class="footer-widget-area pt-120 pb-75">
            <div class="row">
                <?php
                    for ( $num = 1; $num <= $footer_widgets; $num++ ) {
                        print '<div class="' . esc_attr( $footer_class[$num] ) . '">';
                        dynamic_sidebar( 'footer-' . $num );
                        print '</div>';
                    }
                ?>

            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php if($footer_copyright_switch == 'on') : ?>
    <!--=== Copyright Area ===-->
    <div class="copyright-area text-center">
        <div class="container">
            <div class="copyright-text">
                <p><?php print foodix_copyright_text(); ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>
</footer><!--====== End Footer ======-->