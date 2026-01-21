<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package foodix
 */
$is_full_width = is_active_sidebar( 'blog-sidebar' ) ? "blog-search-content-d-none" : "";

?>

<section class="no-results not-found sidebar-widget-area">
	<header class="page-header">
		<h1 class="page-title blog-search-title"><?php esc_html_e( 'Nothing Found', 'foodix' );?></h1>
	</header><!-- .page-header -->

	<div class="pageontent blog-search-content blog-search-content-custom sidebar-widget sidebar-search-widget <?php echo esc_attr($is_full_width)?>  mt-20 mb-10">
		<?php
            if ( is_home() && current_user_can( 'publish_posts' ) ):

            printf(
                '<p>' . wp_kses(
                    /* translators: 1: link to WP admin new post page. */
                    __( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'foodix' ),
                    [
                        'a' => [
                            'href' => [],
                        ],
                    ]
                ) . '</p>',
                esc_url( admin_url( 'post-new.php' ) )
            );

            elseif ( is_search() ):
        ?>

        <p class="mb-20"><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'foodix' );?></p>
        <?php
            get_search_form();
            else:
        ?>

        <p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'foodix' );?></p>
        <?php
            get_search_form();

            endif;
        ?>
	</div><!-- .page-content -->
</section><!-- .no-results -->
