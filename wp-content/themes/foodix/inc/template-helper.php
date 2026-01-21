<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package foodix
 */

function get_header_style($style){
    if ( $style == 'header_2'  ) {
        get_template_part( 'template-parts/header/header-2' );
    }
    elseif ( $style == 'header_3'  ) {
        get_template_part( 'template-parts/header/header-3' );
    }
    elseif ( $style == 'header_4' ) {
        get_template_part( 'template-parts/header/header-4' );
    }
    elseif ( $style == 'header_5' ) {
        get_template_part( 'template-parts/header/header-5' );
    }
    elseif ( $style == 'header_6' ) {
        get_template_part( 'template-parts/header/header-6' );
    }
    else{
        get_template_part( 'template-parts/header/header-1');
    }
}

function foodix_check_header() {
    $tp_header_tabs = function_exists('tpmeta_field')? tpmeta_field('foodix_header_tabs') : false;
    $tp_header_style_meta = function_exists('tpmeta_field')? tpmeta_field('foodix_header_style') : '';
    $elementor_header_template_meta = function_exists('tpmeta_field')? tpmeta_field('foodix_header_templates') : false;

    $foodix_header_option_switch = get_theme_mod('foodix_header_elementor_switch', false);
    $header_default_style_kirki = get_theme_mod( 'header_layout_custom', 'header_1' );
    $elementor_header_templates_kirki = get_theme_mod( 'foodix_header_templates' );
    
    if($tp_header_tabs == 'default'){
        if($foodix_header_option_switch){
            if($elementor_header_templates_kirki){
                echo \Elementor\Plugin::$instance->frontend->get_builder_content($elementor_header_templates_kirki);
            }
        }else{ 
            if($header_default_style_kirki){
                get_header_style($header_default_style_kirki);
            }else{
                get_template_part( 'template-parts/header/header-1' );
            }
        }
    }elseif($tp_header_tabs == 'custom'){
        if ($tp_header_style_meta) {
            get_header_style($tp_header_style_meta);
        }else{
            get_header_style($header_default_style_kirki);
        }  
    }elseif($tp_header_tabs == 'elementor'){
        if($elementor_header_template_meta){
            echo \Elementor\Plugin::$instance->frontend->get_builder_content($elementor_header_template_meta);
        }else{
            echo \Elementor\Plugin::$instance->frontend->get_builder_content($elementor_header_templates_kirki);
        }
    }else{
        if($foodix_header_option_switch){

            if($elementor_header_templates_kirki){
                echo \Elementor\Plugin::$instance->frontend->get_builder_content($elementor_header_templates_kirki);
            }else{
                get_template_part( 'template-parts/header/header-1' );
            }
        }else{
            get_header_style($header_default_style_kirki);

        }
        
    }

}
add_action( 'foodix_header_style', 'foodix_check_header', 10 );



/**
 * [foodix_header_lang description]
 * @return [type] [description]
 */

function foodix_header_lang_defualt() {
    $foodix_header_lang = get_theme_mod( 'foodix_header_lang', true );
    if ( $foodix_header_lang ): ?>

<span class="pf-header-lang-selected-lang pf-lang-toggle"
    id="pf-header-lang-toggle"><?php print esc_html__( 'English', 'foodix' );?></span>

<?php do_action( 'foodix_language' );?>

<?php endif;?>
<?php
}

/**
 * [foodix_language_list description]
 * @return [type] [description]
 */
function _foodix_language( $mar ) {
    return $mar;
}
function foodix_language_list() {

    $mar = '';
    $languages = apply_filters( 'wpml_active_languages', NULL, 'orderby=id&order=desc' );
    if ( !empty( $languages ) ) {
        $mar = '<ul class="pf-header-lang-list pf-lang-list">';
        foreach ( $languages as $lan ) {
            $active = $lan['active'] == 1 ? 'active' : '';
            $mar .= '<li class="' . $active . '"><a href="' . $lan['url'] . '">' . $lan['translated_name'] . '</a></li>';
        }
        $mar .= '</ul>';
    } else {
        //remove this code when send themeforest reviewer team
        $mar .= '<ul class="pf-header-lang-list pf-lang-list pf-header-lan-list-area">';
        $mar .= '<li><a href="#">' . esc_html__( 'English', 'foodix' ) . '</a></li>';
        $mar .= '<li><a href="#">' . esc_html__( 'Bangla', 'foodix' ) . '</a></li>';
        $mar .= '<li><a href="#">' . esc_html__( 'French', 'foodix' ) . '</a></li>';
        $mar .= '<li><a href="#">' . esc_html__( 'Hindi', 'foodix' ) . '</a></li>';
        $mar .= ' </ul>';
    }
    print _foodix_language( $mar );
}
add_action( 'foodix_language', 'foodix_language_list' );


// header logo
function foodix_header_logo() { ?>
    <?php 
        $foodix_logo_on = function_exists('tpmeta_field')? tpmeta_field('foodix_en_secondary_logo') : '';
        $foodix_logo = get_template_directory_uri() . '/assets/img/logo/logo-black.png';
        $foodix_logo_white = get_template_directory_uri() . '/assets/img/logo/logo.png';

        $foodix_site_logo = get_theme_mod( 'header_logo', $foodix_logo );
        $foodix_secondary_logo = get_theme_mod( 'header_secondary_logo', $foodix_logo_white );
      ?>

    <?php if ( $foodix_logo_on == 'on' ) : ?>
    <a class="main-logo" href="<?php print esc_url( home_url( '/' ) );?>">
        <img src="<?php print esc_url( $foodix_secondary_logo );?>" alt="<?php print esc_attr__( 'logo', 'foodix' );?>" />
    </a>
    <?php else : ?>
    <a class="standard-logo" href="<?php print esc_url( home_url( '/' ) );?>">
        <img src="<?php print esc_url( $foodix_site_logo );?>" alt="<?php print esc_attr__( 'logo', 'foodix' );?>" />
    </a>
    <?php endif; ?>
<?php
}


// header logo
function foodix_header_black_logo() { ?>
    <?php 
        $foodix_logo = get_template_directory_uri() . '/assets/img/logo/logo-black.png';

        $foodix_black_logo = get_theme_mod( 'header_logo', $foodix_logo );
    ?>

    <a href="<?php print esc_url( home_url( '/' ) );?>">
        <img src="<?php print esc_url( $foodix_black_logo );?>" alt="<?php print esc_attr__( 'logo', 'foodix' );?>" />
    </a>
<?php
}

/**
 * [foodix_header_social_profiles description]
 * @return [type] [description]
 */
function foodix_header_social_profiles() {
    $foodix_topbar_fb_url = get_theme_mod( 'header_facebook_link', __( '#', 'foodix' ) );
    $foodix_topbar_twitter_url = get_theme_mod( 'header_twitter_link', __( '#', 'foodix' ) );
    $foodix_topbar_instagram_url = get_theme_mod( 'header_instagram_link', __( '#', 'foodix' ) );
    $foodix_topbar_linkedin_url = get_theme_mod( 'header_linkedin_link', __( '#', 'foodix' ) );
    $foodix_topbar_youtube_url = get_theme_mod( 'header_youtube_link', __( '#', 'foodix' ) );
    $foodix_topbar_pinterest_url = get_theme_mod( 'header_pinterest_link', __( '#', 'foodix' ) );
    ?>
<!-- new -->
<ul>
     <?php if ( !empty( $foodix_topbar_fb_url ) ): ?>
<li><a target="_blank" href="<?php echo esc_url( $foodix_topbar_fb_url ); ?>"><i class="fab fa-facebook-f"></i></a></li>
<?php endif; ?>

<?php if ( !empty( $foodix_topbar_twitter_url ) ): ?>
<li><a target="_blank" href="<?php echo esc_url( $foodix_topbar_twitter_url ); ?>"><i class="fab fa-twitter"></i></a></li>
<?php endif; ?>

<?php if ( !empty( $foodix_topbar_instagram_url ) ): ?>
<li><a target="_blank" href="<?php echo esc_url( $foodix_topbar_instagram_url ); ?>"><i class="fab fa-instagram"></i></a></li>
<?php endif; ?>

<?php if ( !empty( $foodix_topbar_linkedin_url ) ): ?>
<li><a target="_blank" href="<?php echo esc_url( $foodix_topbar_linkedin_url ); ?>"><i class="fab fa-linkedin"></i></a></li>
<?php endif; ?>

<?php if ( !empty( $foodix_topbar_youtube_url ) ): ?>
<li><a target="_blank" href="<?php echo esc_url( $foodix_topbar_youtube_url ); ?>"><i class="fab fa-youtube"></i></a></li>
<?php endif; ?>

<?php if ( !empty( $foodix_topbar_pinterest_url ) ): ?>
<li><a target="_blank" href="<?php echo esc_url( $foodix_topbar_pinterest_url ); ?>"><i class="fab fa-pinterest"></i></a></li>
<?php endif; ?>
</ul>


<?php
}

// foodix_footer_social_profiles 
function foodix_footer_social_profiles() {
    $foodix_footer_fb_url = get_theme_mod( 'foodix_footer_fb_url', __( '#', 'foodix' ) );
    $foodix_footer_twitter_url = get_theme_mod( 'foodix_footer_twitter_url', __( '#', 'foodix' ) );
    $foodix_footer_instagram_url = get_theme_mod( 'foodix_footer_instagram_url', __( '#', 'foodix' ) );
    $foodix_footer_linkedin_url = get_theme_mod( 'foodix_footer_linkedin_url', __( '#', 'foodix' ) );
    $foodix_footer_youtube_url = get_theme_mod( 'foodix_footer_youtube_url', __( '#', 'foodix' ) );
    ?>


<?php if ( !empty( $foodix_footer_fb_url ) ): ?>
<a href="<?php print esc_url( $foodix_footer_fb_url );?>">
    <?php echo esc_html__('Fb.','foodix'); ?>
</a>
<?php endif;?>

<?php if ( !empty( $foodix_footer_twitter_url ) ): ?>
<a href="<?php print esc_url( $foodix_footer_twitter_url );?>">
    <?php echo esc_html__('Tw.','foodix'); ?>
</a>
<?php endif;?>

<?php if ( !empty( $foodix_footer_instagram_url ) ): ?>
<a href="<?php print esc_url( $foodix_footer_instagram_url );?>">
    <?php echo esc_html__('In.','foodix'); ?>
</a>
<?php endif;?>

<?php if ( !empty( $foodix_footer_linkedin_url ) ): ?>
<a href="<?php print esc_url( $foodix_footer_linkedin_url );?>">
    <?php echo esc_html__('Ln.','foodix'); ?>
</a>
<?php endif;?>

<?php if ( !empty( $foodix_footer_youtube_url ) ): ?>
<a href="<?php print esc_url( $foodix_footer_youtube_url );?>">
    <?php echo esc_html__('Yt.','foodix'); ?>
</a>
<?php endif;?>

<?php
    }

/**
 * [foodix_header_menu description]
 * @return [type] [description]
 */
function foodix_header_menu() {
    ?>
<?php
        wp_nav_menu( [
            'theme_location' => 'main-menu',
            'menu_class'     => '',
            'container'      => '',
            'fallback_cb'    => 'foodix_Navwalker_Class::fallback',
            'walker'         => new \TPCore\Widgets\foodix_Navwalker_Class,
        ] );
    ?>
<?php
}


/**
 * [foodix_footer_menu description]
 * @return [type] [description]
 */
function foodix_onepage_menu_01() {
    wp_nav_menu( [
        'theme_location' => 'onepage-menu-menu-01',
        'menu_class'     => 'pf-onepage-menu',
        'container'      => '',
        'fallback_cb'    => 'foodix_Navwalker_Class::fallback',
        'walker'         =>  new \TPCore\Widgets\foodix_Navwalker_Class,
    ] );
}


 /*
 * foodix footer
 */
add_action( 'foodix_footer_style', 'foodix_check_footer', 10 );


function get_footer_style($style){
    if( $style == 'footer_2'  ) {
        get_template_part( 'template-parts/footer/footer-2' );
    }elseif ( $style == 'footer_3'  ) {
        get_template_part( 'template-parts/footer/footer-3' );
    }elseif ( $style == 'footer_4' ) {
        get_template_part( 'template-parts/footer/footer-4' );
    }else{
        get_template_part( 'template-parts/footer/footer-1');
    }
}

function foodix_check_footer() {
    $tp_footer_tabs = function_exists('tpmeta_field')? tpmeta_field('foodix_footer_tabs') : '';
    $foodix_footer_style = function_exists( 'tpmeta_field' ) ? tpmeta_field( 'foodix_footer_style' ) : NULL;
    $footer_template = function_exists('tpmeta_field')? tpmeta_field('foodix_footer_template') : false;

    $foodix_footer_option_switch = get_theme_mod( 'foodix_footer_elementor_switch', false );
    $elementor_footer_template = get_theme_mod( 'foodix_footer_templates');
    $foodix_default_footer_style = get_theme_mod( 'footer_layout', 'footer_1' );

    if($tp_footer_tabs == 'default'){
        if($foodix_footer_option_switch){
            if($elementor_footer_template){
                echo \Elementor\Plugin::$instance->frontend->get_builder_content($elementor_footer_template);
            }
        }else{ 
            if($foodix_default_footer_style){
                get_footer_style($foodix_default_footer_style);
            }else{
                get_template_part( 'template-parts/footer/footer-1' );
            }
        }
    }elseif($tp_footer_tabs == 'custom'){
        if ($foodix_footer_style) {
            get_footer_style($foodix_footer_style);
        }else{
            get_footer_style($foodix_default_footer_style);
        }  
    }elseif($tp_footer_tabs == 'elementor'){
        if($footer_template){
            echo \Elementor\Plugin::$instance->frontend->get_builder_content($footer_template);
        }else{
            echo \Elementor\Plugin::$instance->frontend->get_builder_content($elementor_footer_template);
        }

    }else{
        if($foodix_footer_option_switch){

            if($elementor_footer_template){
                echo \Elementor\Plugin::$instance->frontend->get_builder_content($elementor_footer_template);
            }else{
                get_template_part( 'template-parts/footer/footer-1' );
            }
        }else{
            get_footer_style($foodix_default_footer_style);

        }
    }
}

// foodix_copyright_text
function foodix_copyright_text() {
   print get_theme_mod( 'footer_copyright', esc_html__( '© 2025 All rights reserved by Pixelfit', 'foodix' ) );
}


/**
 *
 * pagination
 */


if ( !function_exists( 'foodix_pagination' ) ) {
    function foodix_pagination(){
        $pages = paginate_links( array( 
            'type' => 'array',
            'prev_text'    => __('<i class="far fa-arrow-left"></i>','foodix'),
            'next_text'    => __('<i class="far fa-arrow-right"></i>','foodix'),
        ) );
            if( $pages ) {
            echo '<ul class="foodix-pagination d-flex mt-60 wow fadeInDown">';
            foreach ( $pages as $page ) {
                echo "<li>$page</li>";
            }
            echo '</ul>';
        }
    }
}

// theme color
function foodix_custom_color() {
    $foodix_color_1    = get_theme_mod( 'foodix_color_1', '#00A3C3' );
    $foodix_color_2    = get_theme_mod( 'foodix_color_2', '#16243E' );
    $foodix_gra_color_1 = get_theme_mod( 'foodix_gra_color_1', '#004D6E' );
    $foodix_gra_color_2 = get_theme_mod( 'foodix_gra_color_2', '#00ACCC' );
    $foodix_body       = get_theme_mod( 'foodix_body', '#333F4D' );

    // enqueue the CSS file first
    wp_enqueue_style( 'foodix-custom', FOODIX_THEME_CSS_DIR . 'foodix-custom.css', [] );

    // Only add inline style if at least one color is set
    if ( !empty($foodix_color_1) || !empty($foodix_color_2) || !empty($foodix_gra_color_1) || !empty($foodix_gra_color_2) || !empty($foodix_body) ) {
        $custom_css = "
            :root {
                --pf-theme-primary: {$foodix_color_1};
                --pf-theme-secondary: {$foodix_color_2};
                --pf-gradient-primary: linear-gradient(90deg, {$foodix_gra_color_1} 0%, {$foodix_gra_color_2} 100%);
                --pf-text-1: {$foodix_body};
            }
        ";
        wp_add_inline_style( 'foodix-custom', $custom_css );
    }
}
add_action( 'wp_enqueue_scripts', 'foodix_custom_color' );





// foodix_kses_intermediate
function foodix_kses_intermediate( $string = '' ) {
    return wp_kses( $string, foodix_get_allowed_html_tags( 'intermediate' ) );
}

function foodix_get_allowed_html_tags( $level = 'basic' ) {
    $allowed_html = [
        'b'      => [],
        'i'      => [],
        'u'      => [],
        'em'     => [],
        'br'     => [],
        'abbr'   => [
            'title' => [],
        ],
        'span'   => [
            'class' => [],
        ],
        'strong' => [],
        'a'      => [
            'href'  => [],
            'title' => [],
            'class' => [],
            'id'    => [],
        ],
    ];

    if ($level === 'intermediate') {
        $allowed_html['a'] = [
            'href' => [],
            'title' => [],
            'class' => [],
            'id' => [],
        ];
        $allowed_html['div'] = [
            'class' => [],
            'id' => [],
        ];
        $allowed_html['img'] = [
            'src' => [],
            'class' => [],
            'alt' => [],
        ];
        $allowed_html['del'] = [
            'class' => [],
        ];
        $allowed_html['ins'] = [
            'class' => [],
        ];
        $allowed_html['bdi'] = [
            'class' => [],
        ];
        $allowed_html['i'] = [
            'class' => [],
            'data-rating-value' => [],
        ];
    }

    return $allowed_html;
}



// WP kses allowed tags
// ----------------------------------------------------------------------------------------
function foodix_kses($raw){

   $allowed_tags = array(
      'a'                         => array(
         'class'   => array(),
         'href'    => array(),
         'rel'  => array(),
         'title'   => array(),
         'target' => array(),
      ),
      'abbr'                      => array(
         'title' => array(),
      ),
      'b'                         => array(),
      'blockquote'                => array(
         'cite' => array(),
      ),
      'cite'                      => array(
         'title' => array(),
      ),
      'code'                      => array(),
      'del'                    => array(
         'datetime'   => array(),
         'title'      => array(),
      ),
      'dd'                     => array(),
      'div'                    => array(
         'class'   => array(),
         'title'   => array(),
         'style'   => array(),
      ),
      'dl'                     => array(),
      'dt'                     => array(),
      'em'                     => array(),
      'h1'                     => array(),
      'h2'                     => array(),
      'h3'                     => array(),
      'h4'                     => array(),
      'h5'                     => array(),
      'h6'                     => array(),
      'i'                         => array(
         'class' => array(),
      ),
      'img'                    => array(
         'alt'  => array(),
         'class'   => array(),
         'height' => array(),
         'src'  => array(),
         'width'   => array(),
      ),
      'li'                     => array(
         'class' => array(),
      ),
      'ol'                     => array(
         'class' => array(),
      ),
      'p'                         => array(
         'class' => array(),
      ),
      'q'                         => array(
         'cite'    => array(),
         'title'   => array(),
      ),
      'span'                      => array(
         'class'   => array(),
         'title'   => array(),
         'style'   => array(),
      ),
      'iframe'                 => array(
         'width'         => array(),
         'height'     => array(),
         'scrolling'     => array(),
         'frameborder'   => array(),
         'allow'         => array(),
         'src'        => array(),
      ),
      'strike'                 => array(),
      'br'                     => array(),
      'strong'                 => array(),
      'data-wow-duration'            => array(),
      'data-wow-delay'            => array(),
      'data-wallpaper-options'       => array(),
      'data-stellar-background-ratio'   => array(),
      'ul'                     => array(
         'class' => array(),
      ),
      'svg' => array(
           'class' => true,
           'aria-hidden' => true,
           'aria-labelledby' => true,
           'role' => true,
           'xmlns' => true,
           'width' => true,
           'height' => true,
           'viewbox' => true, // <= Must be lower case!
       ),
       'g'     => array( 'fill' => true ),
       'title' => array( 'title' => true ),
       'path'  => array( 'd' => true, 'fill' => true,  ),
      );

   if (function_exists('wp_kses')) { // WP is here
      $allowed = wp_kses($raw, $allowed_tags);
   } else {
      $allowed = $raw;
   }

   return $allowed;
}
// blog single social share
function foodix_blog_social_share(){

    $foodix_singleblog_social = get_theme_mod( 'foodix_singleblog_social', false );
    $post_url = get_the_permalink();

    if(!empty($foodix_singleblog_social)) : ?>

            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo esc_url($post_url);?>"
                target="_blank"><i class="fab fa-linkedin-in"></i></a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url($post_url);?>" target="_blank"><i
                    class="fab fa-facebook-f"></i></a>
            <a href="https://twitter.com/share?url=<?php echo esc_url($post_url);?>" target="_blank"><i
                    class="fab fa-twitter"></i></a>
            <a href="http://pinterest.com/pin/create/button/?url=<?php echo esc_url($post_url);?>" target="_blank"><i
                    class="fab fa-pinterest"></i></a>
<?php endif ; 

}

// product single social share
function foodix_product_social_share(){
    $post_url = get_the_permalink();
    ?>
<div class="pf-shop-details__social">
    <span><?php echo esc_html__('Share:', 'foodix');?></span>
    <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo esc_url($post_url);?>" target="_blank"><i
            class="fa-brands fa-linkedin-in"></i></a>
    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url($post_url);?>" target="_blank"><i
            class="fa-brands fa-facebook"></i></a>
    <a href="https://twitter.com/share?url=<?php echo esc_url($post_url);?>" target="_blank"><i
            class="fa-brands fa-twitter"></i></a>
    <a href="http://pinterest.com/pin/create/button/?url=<?php echo esc_url($post_url);?>" target="_blank"><i
            class="fa-brands fa-pinterest-p"></i></a>
</div>
<?php
}

// / This code filters the Archive widget to include the post count inside the link /
add_filter( 'get_archives_link', 'foodix_archive_count_span' );
function foodix_archive_count_span( $links ) {
    $links = str_replace('</a>&nbsp;(', '<span > (', $links);
    $links = str_replace(')', ')</span></a> ', $links);
    return $links;
}


// / This code filters the Category widget to include the post count inside the link /
add_filter('wp_list_categories', 'foodix_cat_count_span');
function foodix_cat_count_span($links) {
  $links = str_replace('</a> (', '<span> (', $links);
  $links = str_replace(')', ')</span></a>', $links);
  return $links;
}




