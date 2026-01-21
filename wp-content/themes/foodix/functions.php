<?php

/**
 * foodix functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package foodix
 */

if ( !function_exists( 'foodix_setup' ) ):
    /**
     * Sets up theme defaults and registers support for various WordPress features.
     *
     * Note that this function is hooked into the after_setup_theme hook, which
     * runs before the init hook. The init hook is too late for some features, such
     * as indicating support for post thumbnails.
     */
    function foodix_setup() {
        /*
         * Make theme available for translation.
         * Translations can be filed in the /languages/ directory.
         * If you're building a theme based on foodix, use a find and replace
         * to change 'foodix' to the name of your theme in all the template files.
         */
        load_theme_textdomain( 'foodix', get_template_directory() . '/languages' );

        // Add default posts and comments RSS feed links to head.
        add_theme_support( 'automatic-feed-links' );

        /*
         * Let WordPress manage the document title.
         * By adding theme support, we declare that this theme does not use a
         * hard-coded <title> tag in the document head, and expect WordPress to
         * provide it for us.
         */
        add_theme_support( 'title-tag' );

        /*
         * Enable support for Post Thumbnails on posts and pages.
         *
         * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
         */
        add_theme_support( 'post-thumbnails' );

        // This theme uses wp_nav_menu() in one location.
        register_nav_menus( [
            'main-menu' => esc_html__( 'Main Menu', 'foodix' ),
        ] );

        /*
         * Switch default core markup for search form, comment form, and comments
         * to output valid HTML5.
         */
        add_theme_support( 'html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ] );

        // Set up the WordPress core custom background feature.
        add_theme_support( 'custom-background', apply_filters( 'foodix_custom_background_args', [
            'default-color' => 'ffffff',
            'default-image' => '',
        ] ) );

        // Add theme support for selective refresh for widgets.
        add_theme_support( 'customize-selective-refresh-widgets' );

        //Enable custom header
        add_theme_support( 'custom-header' );

        /**
         * Add support for core custom logo.
         *
         * @link https://codex.wordpress.org/Theme_Logo
         */
        add_theme_support( 'custom-logo', [
            'height'      => 250,
            'width'       => 250,
            'flex-width'  => true,
            'flex-height' => true,
        ] );

        /**
         * Enable suporrt for Post Formats
         *
         * see: https://codex.wordpress.org/Post_Formats
         */
        add_theme_support( 'post-formats', [
            'image',
            'audio',
            'video',
            'gallery',
            'quote',
        ] );

        // Add support for Block Styles.
        add_theme_support( 'wp-block-styles' );

        // Add support for full and wide align images.
        add_theme_support( 'align-wide' );

        // Add support for editor styles.
        add_theme_support( 'editor-styles' );

        // Add support for responsive embedded content.
        add_theme_support( 'responsive-embeds' );

        remove_theme_support( 'widgets-block-editor' );
        
        // Add support for woocommerce.
        add_theme_support('woocommerce');

        // Remove woocommerce defauly styles
        add_filter( 'woocommerce_enqueue_styles', '__return_false' );

        add_theme_support( 'wc-product-gallery-lightbox' );
        add_theme_support( 'wc-product-gallery-slider' );

    }
endif;
add_action( 'after_setup_theme', 'foodix_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function foodix_content_width() {
    // This variable is intended to be overruled from themes.
    // Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
    // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
    $GLOBALS['content_width'] = apply_filters( 'foodix_content_width', 640 );
}
add_action( 'after_setup_theme', 'foodix_content_width', 0 );



/**
 * Enqueue scripts and styles.
 */

define( 'FOODIX_THEME_DIR', get_template_directory() );
define( 'FOODIX_THEME_URI', get_template_directory_uri() );
define( 'FOODIX_THEME_CSS_DIR', FOODIX_THEME_URI . '/assets/css/' );
define( 'FOODIX_THEME_JS_DIR', FOODIX_THEME_URI . '/assets/js/' );
define( 'FOODIX_THEME_ASSETS', FOODIX_THEME_URI . '/assets/' );
define( 'FOODIX_THEME_INC', FOODIX_THEME_DIR . '/inc/' );



// wp_body_open
if ( !function_exists( 'wp_body_open' ) ) {
    function wp_body_open() {
        do_action( 'wp_body_open' );
    }
}

/**
 * Implement the Custom Header feature.
 */
require FOODIX_THEME_INC . 'custom-header.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require FOODIX_THEME_INC . 'template-functions.php';

/**
 * Custom template helper function for this theme.
 */
require FOODIX_THEME_INC . 'template-helper.php';

/**
 * initialize kirki customizer class.
 */
add_action('init', function () {
if ( class_exists( 'Kirki' ) ) {
    include_once FOODIX_THEME_INC . 'kirki-customizer.php';
}
});
/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
    require FOODIX_THEME_INC . 'jetpack.php';
}

/**
 * include foodix functions file
 */
require_once FOODIX_THEME_INC . 'class-navwalker.php';
require_once FOODIX_THEME_INC . 'class-tgm-plugin-activation.php';
require_once FOODIX_THEME_INC . 'add_plugin.php';
require_once FOODIX_THEME_INC . '/common/foodix-breadcrumb.php';
require_once FOODIX_THEME_INC . '/common/foodix-scripts.php';
require_once FOODIX_THEME_INC . '/common/foodix-widgets.php';
if ( function_exists('tpmeta_kick')) {
    require_once FOODIX_THEME_INC . 'tp-metabox.php';
}

if ( class_exists( 'WooCommerce' ) ) {
    require_once FOODIX_THEME_INC . '/woocommerce/px-woocommerce.php';
}

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function foodix_pingback_header() {
    if ( is_singular() && pings_open() ) {
        printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
    }
}
add_action( 'wp_head', 'foodix_pingback_header' );

// change textarea position in comment form
// ----------------------------------------------------------------------------------------
function foodix_move_comment_textarea_to_bottom( $fields ) {
    $comment_field       = $fields[ 'comment' ];
    unset( $fields[ 'comment' ] );
    $fields[ 'comment' ] = $comment_field;
    return $fields;
}
add_filter( 'comment_form_fields', 'foodix_move_comment_textarea_to_bottom' );


//Foodix Search Form
if( !function_exists( 'foodix_search_form' ) ){
    function foodix_search_form( $form ) {
        $form = '<div class="sidebar-search-widget"><div class=" widget-content"><form action="' . esc_url( home_url( '/' ) ) . '">
            <div class="form_group">
                <input type="search" class="" placeholder="' . esc_attr__( 'Keywords', 'foodix' ) . '" name="s" value="' . esc_attr( get_search_query() ) . '" required>
                <button type="submit" class="search-btn"><i class="far fa-search"></i></button>
            </div>
        </form></div></div>';

        return $form;
    }
    add_filter( 'get_search_form', 'foodix_search_form' );
}



add_action( 'admin_enqueue_scripts', 'foodix_admin_custom_scripts' );

// foodix_admin_custom_scripts
function foodix_admin_custom_scripts() {
    wp_enqueue_media();

    wp_enqueue_style(
        'foodix-customizer-style',
        get_template_directory_uri() . '/inc/css/customizer-style.css',
        []
    );

    wp_enqueue_script(
        'foodix-admin-custom',
        get_template_directory_uri() . '/inc/js/admin_custom.js',
        [ 'jquery' ],
        null,
        true
    );
}
add_action( 'admin_enqueue_scripts', 'foodix_admin_custom_scripts' );
