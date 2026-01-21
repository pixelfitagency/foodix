 <?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package foodix
 */

$gallery_images = function_exists('tpmeta_gallery_field')? tpmeta_gallery_field('foodix_post_gallery') : '';
$foodix_singleblog_social = get_theme_mod( 'foodix_singleblog_social', false );
  
if ( is_single() ): ?>

<div id="post-<?php the_ID();?>" <?php post_class( 'blog-details-wrapper gallery-content' );?>>
    <div class="blog-post-item wow fadeInUp">
        <div class="main-post">
            <div class="post-content">

                <?php if ( !empty( $gallery_images ) ): ?>
                <div class="post-thumbnail mb-30 p-relative">
                <div class="blog_post_gallery">
                    <!--=== Foodix Testimonial Item ===-->
                    <?php foreach ( $gallery_images as $key => $image ): ?>
                        <div class="blog_post_ggallery">
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                        </div>
                    <?php endforeach;?>
                </div>
                </div>
                <?php endif; ?>

                <div class="post-content">
                    <?php get_template_part( 'template-parts/blog/blog-meta' ); ?>
                    <h4 class="post-title"><?php the_title();?></h4>
                    <?php the_content();?>
                    <?php
                        wp_link_pages( [
                            'before'      => '<div class="page-links">' . esc_html__( 'Pages:', 'foodix' ),
                            'after'       => '</div>',
                            'link_before' => '<span class="page-number">',
                            'link_after'  => '</span>',
                        ] );
                    ?>
                </div>
            </div>
        </div>
        <?php if(has_tag()) : ?>
        <div class="entry-footer wow fadeInUp">
                <?php if(function_exists('foodix_get_tag')) : ?>
                <?php echo foodix_get_tag(); ?>
                <?php endif; ?>
            <?php if(!empty($foodix_singleblog_social)) : ?>
            <?php if(function_exists('foodix_blog_social_share')) :?>
            <div class="social-share">
                <span><?php echo esc_html__('Share:','foodix')?></span>
                <?php foodix_blog_social_share() ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>


<?php else: 
    $categories = get_the_terms( $post->ID, 'category' );    
    $foodix_blog_cat = get_theme_mod( 'foodix_blog_cat', false );
?>

<div id="post-<?php the_ID();?>" <?php post_class( 'blog-post-item style-two mb-35 wow fadeInUp gallery-content' );?>>
    <div class="post-content">

    <?php if ( !empty( $gallery_images ) ): ?>
    <div class="post-thumbnail p-relative">
    <div class="blog_post_gallery">
        <!--=== Foodix Testimonial Item ===-->
        <?php foreach ( $gallery_images as $key => $image ): ?>
            <div class="blog_post_ggallery">
                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
            </div>
        <?php endforeach;?>
    </div>
    </div>
    <?php endif; ?>


    <div class="post-content mt-10">
        <?php get_template_part( 'template-parts/blog/blog-meta' ); ?>
        <h4 class="post-title">
             <a href="<?php the_permalink();?>"><?php the_title();?></a>
         </h4>
        <?php the_excerpt();?>
        <?php get_template_part( 'template-parts/blog/blog-btn' ); ?>
    </div>
    </div>
</div>


<?php
endif;?>

