<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package foodix
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function foodix_body_classes( $classes ) {
    // Adds a class of hfeed to non-singular pages.
    if ( !is_singular() ) {
        $classes[] = 'hfeed';
    }
    // Adds a class of no-sidebar when there is no sidebar present.
    if ( !is_active_sidebar( 'sidebar-1' ) ) {
        $classes[] = 'no-sidebar';
    }
    if (  function_exists('tutor') ) {
        $user_name = sanitize_text_field(get_query_var('tutor_student_username'));
        $get_user = tutor_utils()->get_user_by_login($user_name);
    }

    if ( !empty($get_user) ) {
        $classes[] = 'profile-breadcrumb';
    }

    return $classes;
}
add_filter( 'body_class', 'foodix_body_classes' );

/**
 * Get tags.
 */


function foodix_get_tag() {
    $html = '';
    if ( has_tag() ) {
        $html .= '<div class="tag-links">';
        $html .= '<span>' . esc_html__( 'Tag:', 'foodix' ) . '</span> ';
        $html .= get_the_tag_list( '', ' ', '' );
        $html .= '</div>';
    }
    return $html;
}
/**
 * Get categories.
 */
function foodix_get_category() {

    $categories = get_the_category( get_the_ID() );
    $x = 0;
    foreach ( $categories as $category ) {

        if ( $x == 2 ) {
            break;
        }
        $x++;
        print '<a class="news-tag" href="' . get_category_link( $category->term_id ) . '">' . $category->cat_name . '</a>';

    }
}

/** img alt-text **/
function foodix_img_alt_text( $img_er_id = null ) {
    $image_id = $img_er_id;
    $image_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', false );
    $image_title = get_the_title( $image_id );

    if ( !empty( $image_id ) ) {
        if ( $image_alt ) {
            $alt_text = get_post_meta( $image_id, '_wp_attachment_image_alt', false );
        } else {
            $alt_text = get_the_title( $image_id );
        }
    } else {
        $alt_text = esc_html__( 'Image Alt Text', 'foodix' );
    }

    return $alt_text;
}

// foodix_ofer_sidebar_func
function foodix_offer_sidebar_func() {
    if ( is_active_sidebar( 'offer-sidebar' ) ) {

        dynamic_sidebar( 'offer-sidebar' );
    }
}
add_action( 'foodix_offer_sidebar', 'foodix_offer_sidebar_func', 20 );

// foodix_service_sidebar
function foodix_service_sidebar_func() {
    if ( is_active_sidebar( 'services-sidebar' ) ) {

        dynamic_sidebar( 'services-sidebar' );
    }
}
add_action( 'foodix_service_sidebar', 'foodix_service_sidebar_func', 20 );

// foodix_portfolio_sidebar
function foodix_portfolio_sidebar_func() {
    if ( is_active_sidebar( 'portfolio-sidebar' ) ) {

        dynamic_sidebar( 'portfolio-sidebar' );
    }
}
add_action( 'foodix_portfolio_sidebar', 'foodix_portfolio_sidebar_func', 20 );

// foodix_faq_sidebar
function foodix_faq_sidebar_func() {
    if ( is_active_sidebar( 'faq-sidebar' ) ) {

        dynamic_sidebar( 'faq-sidebar' );
    }
}
add_action( 'foodix_faq_sidebar', 'foodix_faq_sidebar_func', 20 );



// Registers custom block styles.
if ( ! function_exists( 'foodix_block_styles' ) ) :
	/**
	 * Registers custom block styles.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function foodix_block_styles() {
		register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => __( 'Checkmark', 'foodix' ),
				'inline_style' => '
				ul.is-style-checkmark-list {
					list-style-type: "\2713";
				}

				ul.is-style-checkmark-list li {
					padding-inline-start: 1ch;
				}',
			)
		);
	}
endif;
add_action( 'init', 'foodix_block_styles' );


/**
 * Register pattern categories.
 */

if ( ! function_exists( 'foodix_pattern_categories' ) ) :
	/**
	 * Register pattern categories
	 *
	 * @since Twenty Twenty-Four 1.0
	 * @return void
	 */
	function foodix_pattern_categories() {

		register_block_pattern_category(
			'foodix_page',
			array(
				'label'       => _x( 'Pages', 'Block pattern category', 'foodix' ),
				'description' => __( 'A collection of full page layouts.', 'foodix' ),
			)
		);
	}
endif;

add_action( 'init', 'foodix_pattern_categories' );

// Enqueues editor-style.css in the editors.
if ( ! function_exists( 'foodix_editor_style' ) ) :
	/**
	 * Enqueues editor-style.css in the editors.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function foodix_editor_style() {
		add_editor_style( get_parent_theme_file_uri( 'assets/css/editor-style.css' ) );
	}
endif;
add_action( 'after_setup_theme', 'foodix_editor_style' );
