<?php 

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function foodix_widgets_init() {

    /**
     * blog sidebar
     */
    register_sidebar( [
        'name'          => esc_html__( 'Blog Sidebar', 'foodix' ),
        'id'            => 'blog-sidebar',
        'before_widget' => '<div id="%1$s" class="sidebar-widget sidebar-search-widget sidebar-tag-widget mb-30 %2$s"><div class="widget-content">',
        'after_widget'  => '</div></div>',
        'before_title'  => '<h4 class="sidebar-title">',
        'after_title'   => '</h4>',
    ] );

    /**
     * Product sidebar
     */
    // if(class_exists("WooCommerce")) :
    // register_sidebar( [
    //     'name'          => esc_html__( 'Product Sidebar', 'foodix' ),
    //     'id'            => 'products-sidebar',
    //     'before_widget' => '<div id="%1$s" class="sidebar-widget search-for-woo product-cat-for-woo product-price-filter-widget mb-30 %2$s"><div class="widget-content">',
    //     'after_widget'  => '</div></div>',
    //     'before_title'  => '<h4 class="widget-title">',
    //     'after_title'   => '</h4>',
    // ] );
    // endif;


    $footer_widgets = get_theme_mod( 'footer_widget_number', 4 );

    // footer default
    for ( $num = 1; $num <= $footer_widgets; $num++ ) {
        register_sidebar( [
            'name'          => sprintf( esc_html__( 'Footer %1$s', 'foodix' ), $num ),
            'id'            => 'footer-' . $num,
            'description'   => sprintf( esc_html__( 'Footer Column %1$s', 'foodix' ), $num ),
            'before_widget' => '<div id="%1$s" class="footer-widget footer-2-col-'.$num.' %2$s"> <div class="widget-content">',
            'after_widget'  => '</div></div>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ] );
    }
}
add_action( 'widgets_init', 'foodix_widgets_init' );