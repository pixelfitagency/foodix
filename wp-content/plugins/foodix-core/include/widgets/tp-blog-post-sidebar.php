<?php
/**
 * PF Recent Post Widget
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class PF_Custom_Recent_Post_Widget extends WP_Widget {

    public function __construct() {

        parent::__construct(
            'pf_custom_recent_post_widget',
            esc_html__( 'PF Recent Posts', 'foodix' ),
            array(
                'description' => esc_html__( 'Displays recent posts with order, thumbnails and title word limit.', 'foodix' ),
            )
        );
    }

    /**
     * Front-end Display
     */
    public function widget( $args, $instance ) {

        $title      = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Recent Posts', 'foodix' );
        $post_count = ! empty( $instance['post_count'] ) ? absint( $instance['post_count'] ) : 4;
        $word_limit = ! empty( $instance['word_limit'] ) ? absint( $instance['word_limit'] ) : 10;

        // IMPORTANT: Default order value (fix for missing admin field)
        $order      = ! empty( $instance['order'] ) ? $instance['order'] : 'DESC';

        echo $args['before_widget'];

        if ( ! empty( $title ) ) {
            echo $args['before_title'] . esc_html( $title ) . $args['after_title'];
        }
        ?>

        <div class="sidebar-widget sidebar-post-widget recent-custom-css">
            <div class="widget-content">
                <ul class="recent-post-list">

                <?php
                $recent_posts = new WP_Query( array(
                    'post_type'           => 'post',
                    'posts_per_page'      => $post_count,
                    'orderby'             => 'date',
                    'order'               => ( $order === 'ASC' ) ? 'ASC' : 'DESC',
                    'ignore_sticky_posts' => true,
                ) );

                if ( $recent_posts->have_posts() ) :
                    while ( $recent_posts->have_posts() ) :
                        $recent_posts->the_post();

                        $trimmed_title = wp_trim_words( get_the_title(), $word_limit, '...' );
                        ?>
                        
                        <li class="post-thumbnail-content">

                            <?php 
                            if ( has_post_thumbnail() ) :
                                echo wp_get_attachment_image(
                                    get_post_thumbnail_id(),
                                    'thumbnail',
                                    false,
                                    array( 'alt' => esc_attr( get_the_title() ) )
                                );
                            endif;
                            ?>

                            <div class="post-title-date">
                                <h6>
                                    <a href="<?php echo esc_url( get_permalink() ); ?>">
                                        <?php echo esc_html( $trimmed_title ); ?>
                                    </a>
                                </h6>

                                <span class="posted-on">
                                    <a href="<?php echo esc_url( get_permalink() ); ?>">
                                        <?php echo esc_html( get_the_date() ); ?>
                                    </a>
                                </span>
                            </div>
                        </li>

                    <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>

                </ul>
            </div>
        </div>

        <?php
        echo $args['after_widget'];
    }

    /**
     * Admin Form
     */
    public function form( $instance ) {

        $title      = isset( $instance['title'] ) ? $instance['title'] : '';
        $post_count = isset( $instance['post_count'] ) ? $instance['post_count'] : 4;
        $word_limit = isset( $instance['word_limit'] ) ? $instance['word_limit'] : 10;

        // IMPORTANT: This ensures dropdown ALWAYS shows
        $order      = isset( $instance['order'] ) ? $instance['order'] : 'DESC';
        ?>

        <p>
            <label><?php esc_html_e( 'Title:', 'foodix' ); ?></label>
            <input class="widefat" 
                   type="text"
                   name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>"
                   value="<?php echo esc_attr( $title ); ?>">
        </p>

        <p>
            <label><?php esc_html_e( 'Number of Posts:', 'foodix' ); ?></label>
            <input class="widefat" 
                   type="number"
                   min="1"
                   name="<?php echo esc_attr( $this->get_field_name( 'post_count' ) ); ?>"
                   value="<?php echo esc_attr( $post_count ); ?>">
        </p>

        <p>
            <label><?php esc_html_e( 'Title Word Limit:', 'foodix' ); ?></label>
            <input class="widefat" 
                   type="number"
                   min="1"
                   name="<?php echo esc_attr( $this->get_field_name( 'word_limit' ) ); ?>"
                   value="<?php echo esc_attr( $word_limit ); ?>">
        </p>

        <p>
            <label><?php esc_html_e( 'Post Order:', 'foodix' ); ?></label>
            <select class="widefat" name="<?php echo esc_attr( $this->get_field_name( 'order' ) ); ?>">
                <option value="DESC" <?php selected( $order, 'DESC' ); ?>>
                    <?php esc_html_e( 'Descending (Newest → Oldest)', 'foodix' ); ?>
                </option>
                <option value="ASC" <?php selected( $order, 'ASC' ); ?>>
                    <?php esc_html_e( 'Ascending (Oldest → Newest)', 'foodix' ); ?>
                </option>
            </select>
        </p>

        <?php
    }

    /**
     * Save Settings
     */
    public function update( $new, $old ) {

        $instance = array();

        $instance['title']      = sanitize_text_field( $new['title'] );
        $instance['post_count'] = absint( $new['post_count'] );
        $instance['word_limit'] = absint( $new['word_limit'] );

        // IMPORTANT FIX: Always save valid ASC or DESC
        $instance['order']      = ( $new['order'] === 'ASC' ) ? 'ASC' : 'DESC';

        return $instance;
    }
}

/**
 * Register Widget
 */
function pf_register_custom_recent_post_widget() {
    register_widget( 'PF_Custom_Recent_Post_Widget' );
}
add_action( 'widgets_init', 'pf_register_custom_recent_post_widget' );
