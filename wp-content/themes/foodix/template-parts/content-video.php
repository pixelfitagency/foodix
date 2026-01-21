<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package foodix
 */

 $foodix_video_url = function_exists('tpmeta_field')? tpmeta_field('foodix_post_video') : '';
 $categories = get_the_terms( $post->ID, 'category' );
$foodix_blog_cat = get_theme_mod( 'foodix_blog_cat', false );
$foodix_singleblog_social = get_theme_mod( 'foodix_singleblog_social', false );

if ( is_single() ): 
?> 

<div id="post-<?php the_ID();?>" <?php post_class( 'blog-details-wrapper' );?>>
    <div class="blog-post-item wow fadeInUp">
        <div class="main-post">
            <div class="post-content">
                <?php if ( has_post_thumbnail() ): ?>
                <div class="post-thumbnail mb-30 p-relative">
                    <?php the_post_thumbnail( 'full', ['class' => 'img-responsive'] );?>
                    <?php if(!empty($foodix_video_url)) : ?>
                    <div class="post-content-video-icon">
                        <a class="video-popup" href="<?php echo esc_url($foodix_video_url); ?>"><i class="fas fa-play-circle"></i></a>
                    </div>
                    <?php endif; ?>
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

<?php else: ?>

<div id="post-<?php the_ID();?>" <?php post_class( 'blog-post-item style-two mb-35 wow fadeInUp' );?>>
    <div class="post-content">
    <?php if ( has_post_thumbnail() ): ?>
    <div class="post-thumbnail p-relative">
        <?php the_post_thumbnail( 'full', ['class' => 'img-responsive'] );?>
        <?php if(!empty($foodix_video_url)) : ?>
        <div class="post-content-video-icon">
            <a class="video-popup" href="<?php echo esc_url($foodix_video_url); ?>"><i class="fas fa-play-circle"></i></a>
        </div>
        <?php endif; ?>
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