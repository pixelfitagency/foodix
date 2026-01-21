<?php

/**
 * foodix_scripts description
 * @return [type] [description]
 */
function foodix_scripts() {

    /**
     * all css files
    */ 

    wp_enqueue_style( 'foodix-fonts', esc_url( foodix_fonts_url() ), [], null );
    wp_enqueue_style( 'font-foodix', FOODIX_THEME_ASSETS . 'fonts/fontawesome/css/all.min.css', array() );
    // wp_enqueue_style( 'all-min', FOODIX_THEME_CSS_DIR . 'all.min.css', [] );
    wp_enqueue_style( 'animate', FOODIX_THEME_CSS_DIR . 'animate.css', [] );
    wp_enqueue_style( 'bootstrap-min', FOODIX_THEME_CSS_DIR.'bootstrap.min.css', [] );
    wp_enqueue_style( 'foodix-default', FOODIX_THEME_CSS_DIR . 'default.css', [] );
    wp_enqueue_style( 'foodix-unit', FOODIX_THEME_CSS_DIR . 'foodix-unit.css', [] );
    wp_enqueue_style( 'jquery-ui', FOODIX_THEME_CSS_DIR . 'jquery-ui.min.css', [] );
    wp_enqueue_style( 'magnific-popup', FOODIX_THEME_CSS_DIR . 'magnific-popup.css', [] );
    wp_enqueue_style( 'nice-select', FOODIX_THEME_CSS_DIR . 'nice-select.css', [] );
    wp_enqueue_style( 'slick', FOODIX_THEME_CSS_DIR . 'slick.css', [] );
    wp_enqueue_style( 'foodix-style', FOODIX_THEME_CSS_DIR .'style.css', [] );
    wp_enqueue_style( 'foodix-custom', FOODIX_THEME_CSS_DIR .'foodix-custom.css', [] );
    wp_enqueue_style( 'foodix-custom-style', FOODIX_THEME_CSS_DIR .'foodix-custom-style.css', [] );

    wp_enqueue_style( 'foodix-style', get_stylesheet_uri() );


    /**
     * all js files
    */ 


    wp_enqueue_script( 'bootstrap-min', FOODIX_THEME_JS_DIR . 'plugins/bootstrap.min.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'jquery-magnific-popup-min', FOODIX_THEME_JS_DIR . 'plugins/jquery.magnific-popup.min.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'jquery-nice-select-min', FOODIX_THEME_JS_DIR . 'plugins/jquery.nice-select.min.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'parallax-min', FOODIX_THEME_JS_DIR . 'plugins/parallax.min.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'popper-min', FOODIX_THEME_JS_DIR . 'plugins/popper.min.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'simplyCountdown-min', FOODIX_THEME_JS_DIR . 'plugins/simplyCountdown.min.js', [ 'jquery' ], '', true );
    wp_enqueue_script( 'slick-min', FOODIX_THEME_JS_DIR . 'plugins/slick.min.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'wow-min', FOODIX_THEME_JS_DIR . 'plugins/wow.min.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'foodix-countdown', FOODIX_THEME_JS_DIR . 'pf-countdown.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'foodix-quantity', FOODIX_THEME_JS_DIR . 'foodix-quantity.js', [ 'jquery' ], false, true );
    wp_enqueue_script( 'foodix-theme', FOODIX_THEME_JS_DIR . 'theme.js', [ 'jquery' ], false, true );


    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'foodix_scripts' );


/*
Register Fonts
 */
function foodix_fonts_url() {
    $font_url = '';

    /*
    Translators: If there are characters in your language that are not supported
    by chosen font(s), translate this to 'off'. Do not translate into your own language.
     */
    if ( 'off' !== _x( 'on', 'Google font: on or off', 'foodix' ) ) {
        $font_url = 'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800&family=Hanken+Grotesk:ital,wght@0,100..900;1,100..900&display=swap';
    }
    return $font_url;
}