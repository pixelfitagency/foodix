<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package foodix
 */
?>

<!doctype html>
<html <?php language_attributes();?>>

<head>
   <meta charset="<?php bloginfo( 'charset' );?>">
   <?php if ( is_singular() && pings_open( get_queried_object() ) ): ?>
   <?php endif;?>
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="profile" href="https://gmpg.org/xfn/11">
   <?php wp_head();?>
</head>

<body <?php body_class();?>>

   <?php wp_body_open();?>


   <?php
        $foodix_preloader = get_theme_mod( 'header_preloader_switch', false );
        $foodix_backtotop = get_theme_mod( 'header_backtotop_switch', false );

        $foodix_preloader_logo = get_template_directory_uri() . '/assets/img/logo/preloder.png';

        $foodix_preloader_logo_url = get_theme_mod('preloader_logo', $foodix_preloader_logo);

    ?>
   <?php if ( !empty( $foodix_preloader ) ): ?>
      <!--====== Start Loader Area ======-->
        <div class="fd-preloader">
            <div class="loader"></div>
        </div><!--====== End Loader Area ======-->

   <?php endif;?>

   <?php if ( !empty( $foodix_backtotop ) ): ?>
      <!--====== Back To Top  ======-->
      <a href="#" class="back-to-top" ><i class="far fa-angle-up"></i></a>
   <?php endif;?>



   <!-- header start -->
   <?php do_action( 'foodix_header_style' );?>
   <!-- header end -->

   <!-- wrapper-box start -->
   <?php do_action( 'foodix_before_main_content' );?>

   