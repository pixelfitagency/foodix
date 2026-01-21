<?php

/**
 * Template part for displaying post btn
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package foodix
 */

$foodix_blog_btn = get_theme_mod( 'foodix_blog_btn', __('Discover More','foodix') );
$foodix_blog_btn_switch = get_theme_mod( 'foodix_blog_btn_switch', true );

?>
<?php if ( !empty( $foodix_blog_btn_switch ) ): ?>
    <div class="foodix-button">
        <a href="<?php the_permalink();?>" class="read-more"><?php print esc_html( $foodix_blog_btn );?><i class="fas fa-arrow-right"></i></a>
    </div>
<?php endif;?>