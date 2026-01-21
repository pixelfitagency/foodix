<?php
// Check if comments are allowed
if (comments_open()) :
    ?>
    <div id="comments" class="comments-area mt-60 mb-50 wow fadeInUp">
        <?php
        // Display the comments list
        if (have_comments()) :
            ?>
            <h3 class="comments-title">
                <?php
                $comment_count = get_comments_number();
                echo esc_html($comment_count) . ' ' . _n('Comment', 'Comments', $comment_count, 'foodix');
                ?>
            </h3>

            <ul class="comments-list">
                <?php
                wp_list_comments(array(
                    'style'       => 'ul',
                    'short_ping'  => true,
                    'callback' => 'custom_comment_list'
                ));
                ?>
            </ul>

            <?php
            // Display comment pagination if needed
            the_comments_pagination(array(
                'prev_text' => esc_html__('Previous', 'foodix'),
                'next_text' => esc_html__('Next', 'foodix'),
            ));
        endif;
        
        if ( is_user_logged_in() ) {
            $cl = 'loginformuser';
        } else {
            $cl = '';
        }

        $commenter = wp_get_current_commenter();
        $req = get_option('require_name_email');

        $fields = array(
            'author' => '<div class="comment-form"><div class="row"><div class="col-lg-6"><div class="form-group"><input type="text" class="form_control" name="author" id="author" placeholder="' . esc_attr__('Name*', 'foodix') . '" value="' . esc_attr($commenter['comment_author']) . '" ' . ($req ? 'required' : '') . '></div>
         </div>',
            'email' => '<div class="col-lg-6">
            <div class="form-group">
               <input type="email" class="form_control" name="email" id="email" placeholder="' . esc_attr__('Email', 'foodix') . '" value="' . esc_attr($commenter['comment_author_email']) . '" ' . ($req ? 'required' : '') . '>
            </div>
         </div>',
            'url' => '<div class="col-lg-12">
            <div class="form-group">
               <input type="text" class="form_control" name="url" id="url" placeholder="' . esc_attr__('Website', 'foodix') . '" value="' . esc_attr($commenter['comment_author_url']) . '">
            </div>
         </div></div></div>',
        );


        $defaults = [
            'fields'             => $fields,
            'comment_field' => '<div class="col-lg-12 ' . $cl . '">
                    <div class="form-group">
                       <textarea id="comment" rows="5" cols="8" class="form_control" name="comment" placeholder="' . esc_attr__('Your Comment Here...', 'foodix') . '" required></textarea>
                    </div>
                </div>
            ',
            'submit_button' => '<div class="col-lg-12">
                                    <div class="form-group mt-2">
                                       <button type="submit" class="theme-btn style-one"><span>' . esc_html__('Submit Comment', 'foodix') . '</span></button>
                                    </div>
                                </div>',

            'comment_notes_after' => '<div class="col-xxl-12">
    <div class="postbox__comment-agree d-flex align-items-center mb-25">' .
    '<input class="e-check-input mr-10" type="checkbox" id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" value="yes" checked>' .
    '<label class="e-check-label" for="wp-comment-cookies-consent">' . esc_html__('Save my name, email, and website in this browser for the next time I comment.', 'foodix') . '</label></div>
</div>'

        ];
        // Display the comment form
        comment_form($defaults);
        ?>
    </div><!-- .comments-area -->
<?php endif; ?>


<?php

// custom_comment_list
function custom_comment_list($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;

    if ($comment->comment_type == 'pingback' || $comment->comment_type == 'trackback') {
        // Display pingbacks and trackbacks differently if needed
        ?>
        <li class="pingback">
            <p><?php esc_html_e('Pingback:', 'foodix'); ?> <?php comment_author_link(); ?></p>
        </li>
        <?php
    } else {
        // Display regular comments
        ?>
        <li <?php comment_class('comment-li'); ?> id="comment-<?php comment_ID(); ?>">
                <div class="commentt d-flex">
                    <div class="comment-avatar">
                        <?php echo get_avatar($comment, 80); ?>
                    </div>
                    <div class="comment-wrap ">
                        <div class="comment-author-content">
                            <span class="author-name"><?php comment_author(); ?>
                                <span class="date"> <?php comment_date(); ?></span>
                            </span>
                        </div>
                        <?php if ($comment->comment_approved == '0') : ?>
                            <p><?php esc_html_e('Your comment is awaiting moderation.', 'foodix'); ?></p>
                        <?php endif; ?>
                        <?php comment_text(); ?>
                        <div class="reply comment-reply-for-post">
                        <?php comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => $args['max_depth']))); ?>
                        </div>
                    </div>
                </div>
        <?php
    }
}
