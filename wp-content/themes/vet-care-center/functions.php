<?php
/**
 * Vet Care Center functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Vet Care Center
 */

if ( ! defined( 'VET_CARE_CENTER_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( 'VET_CARE_CENTER_VERSION', wp_get_theme()->get( 'Version' ) );
}

if ( ! function_exists( 'vet_care_center_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function vet_care_center_setup() {

		load_theme_textdomain( 'vet-care-center', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		add_theme_support( 'align-wide' );

		add_theme_support( 'woocommerce' );

		// Add support for block styles.
		add_theme_support( 'wp-block-styles' );

		// Enqueue editor styles.
		add_editor_style( 'style.css' );

		// Experimental support for adding blocks inside nav menus
		add_theme_support( 'block-nav-menus' );

		// Add support for experimental link color control.
		add_theme_support( 'experimental-link-color' );
	}
endif;
add_action( 'after_setup_theme', 'vet_care_center_setup' );

function vet_care_center_scripts() {
    $VET_CARE_CENTER_VERSION_string = '1.0.0'; // Add this line

    wp_enqueue_style('vet-care-center-style', get_stylesheet_uri(), array() );
    wp_enqueue_script('jquery-wow', get_template_directory_uri() . '/assets/js/wow.js', array('jquery'));
    wp_enqueue_style('animate-css', get_template_directory_uri() . '/assets/css/animate.css');

    //font-awesome
    wp_enqueue_style( 'fontawesome', get_template_directory_uri() . '/font-awesome/css/all.css', array(), '6.7.0' );
    wp_enqueue_style( 'owl.carousel-style', get_template_directory_uri().'/assets/css/owl.carousel.css', array(), $VET_CARE_CENTER_VERSION_string );
    wp_enqueue_script( 'owl.carousel-js', get_template_directory_uri(). '/assets/js/owl.carousel.js', array('jquery') ,$VET_CARE_CENTER_VERSION_string,true);
    
    wp_enqueue_script('vet-care-center-custom-scripts', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), '', true);
    wp_style_add_data( 'vet-care-center-style', 'rtl', 'replace' );

}
add_action( 'wp_enqueue_scripts', 'vet_care_center_scripts' );


/**
 * Enqueue block editor styles
 */
function vet_care_center_enqueue_block_editor_styles() {
    wp_enqueue_style(
        'vet-care-center-block-editor-style', // Handle
        get_theme_file_uri( '/assets/css/block-editor.css' ), // File URI
        array(), // Dependencies
        filemtime( get_theme_file_path( '/assets/css/block-editor.css' ) ) // Version with file modification time for cache busting
    );
}
add_action( 'enqueue_block_editor_assets', 'vet_care_center_enqueue_block_editor_styles' );


function vet_care_center_init_setup() {

	// Add block patterns
	require get_template_directory() . '/inc/block-patterns.php';
	
	// TGM
	require_once get_template_directory() . '/inc/tgm/tgm.php';

}
add_action( 'after_setup_theme', 'vet_care_center_init_setup' );