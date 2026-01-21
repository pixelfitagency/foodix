<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package foodix
 */
?>

<article id="post-<?php the_ID();?>"
    <?php post_class( 'postbox__blockquote  postbox_quote__item format-quote mb-40' );?>>
    <div class="post__text">
        <?php the_content();?>
    </div>
</article>