<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Blog_Post extends Widget_Base {

    use \TPCore\Widgets\TPCoreElementFunctions;

	/**
	 * Retrieve the widget name.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'blogpost';
	}

	/**
	 * Retrieve the widget title.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Blog Post', 'foodix' );
	}

	/**
	 * Retrieve the widget icon.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'tp-icon';
	}

	/**
	 * Retrieve the list of categories the widget belongs to.
	 *
	 * Used to determine where to display the widget in the editor.
	 *
	 * Note that currently Elementor supports only one category.
	 * When multiple categories passed, Elementor uses the first one.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'foodix' ];
	}

	/**
	 * Retrieve the list of scripts the widget depended on.
	 *
	 * Used to set scripts dependencies required to run the widget.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return array Widget scripts dependencies.
	 */
	public function get_script_depends() {
		return [ 'foodix' ];
	}

	/**
	 * Register the widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
    protected function register_controls(){
        $this->register_controls_section();
        $this->style_tab_content();
    }   

	protected function register_controls_section() {

        // layout Panel
        $this->start_controls_section(
            'tp_layout',
            [
                'label' => esc_html__('Design Layout', 'foodix'),
            ]
        );
        $this->add_control(
            'tp_design_style',
            [
                'label' => esc_html__('Select Layout', 'foodix'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'layout-1' => esc_html__('Layout 1', 'foodix'),
                    'layout-2' => esc_html__('Layout 2', 'foodix'),
                    'layout-3' => esc_html__('Layout 3', 'foodix'),
                    'layout-4' => esc_html__('Layout 4', 'foodix'),
                    'layout-5' => esc_html__('Layout 5', 'foodix'),
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();
        
        // Title Section
        $this->tp_section_title_render_controls('blog', 'Section Title', 'Sub Title', 'your title here', $default_description = 'Hic nesciunt galisum aut dolorem aperiam eum soluta quod ea cupiditate.', ['layout-1','layout-2','layout-4', 'layout-5']);


        // Blog Query
        $this->tp_query_controls('blog', 'Blog','post');
        
        // section column
        $this->tp_columns('col', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);

        // layout Panel
        $this->start_controls_section(
            'add_features_sec',
            [
                'label' => esc_html__('Additional Features', 'foodix'),
                'condition' => [
                    'tp_design_style' => ['layout-3', 'layout-30']
                ]
            ]
        );
        $this->add_control(
        'tp_post_pagination',
        [
            'label'        => esc_html__( 'Pagination On/Off', 'foodix' ),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'label_on'     => esc_html__( 'Show', 'foodix' ),
            'label_off'    => esc_html__( 'Hide', 'foodix' ),
            'return_value' => 'yes',
            'default'      => '0',
        ]
        );

        $this->end_controls_section();

	}

    // style_tab_content
    protected function style_tab_content(){
		$this->tp_section_style_controls('blog_section', 'Section Style', '.pf-el-section');

        // Title Section
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle',[ 'layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title',[ 'layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content',[ 'layout-1', 'layout-2', 'layout-4', 'layout-5']);

        # repeater 
        //$this->tp_link_controls_style('rep_cat_style', 'Blog Category', '.pf-el-rep-cat', ['layout-1', 'layout-3']);
        $this->tp_link_controls_style('rep_title_style', 'Blog Title', '.pf-el-rep-title', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5', 'layout-6', 'layout-7']);
        $this->tp_basic_style_controls('rep_des_style', 'Blog Description', '.pf-el-rep-des', ['layout-1','layout-2', 'layout-4','layout-5']);
        $this->tp_link_controls_style('rep_btn_style', 'Blog Button', '.pf-el-rep-btn', ['layout-2', 'layout-3', 'layout-4','layout-5']);

        //$this->tp_icon_style('rep_avatar_style', 'Blog button Icon/Image/SVG', '.pf-el-rep-button-icon', 'layout-2');
        $this->tp_basic_style_controls('rep_ava_name_style', 'Blog Avatar Name', '.pf-el-rep-ava-name', ['layout-1', 'layout-2', 'layout-3', 'layout-6', 'layout-7']);
        $this->tp_basic_style_controls('rep_comment_style', 'Blog Comment', '.pf-el-rep-comment', ['layout-1', 'layout-2', 'layout-3','layout-5']);
        $this->tp_basic_style_controls('rep_comment_style_cat', 'Blog Category', '.pf-el-rep-category', ['layout-4','layout-5']);
        $this->tp_basic_style_controls('rep_comment_style_date', 'Blog Date', '.pf-el-rep-date', ['layout-4','layout-5']);
    }

	/**
	 * Render the widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

        /**
         * Setup the post arguments.
        */
        $query_args = TP_Helper::get_query_args('post', 'category', $this->get_settings());

        // The Query
        $query = new \WP_Query($query_args);


        $filter_list = $settings['category'];

        ?>

<?php if ( $settings['tp_design_style']  == 'layout-2' ) : 
    $this->add_render_attribute('title_args', 'class', 'pf-el-title');
?>

<!--====== Start Blog Section ======-->
<section class="blog-section pt-130 pb-100 home-four pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-55 wow fadeInDown">
                    <?php if ( !empty($settings['tp_blog_sub_title']) ) : ?>
                    <span class="sub-title pf-el-subtitle">
                        
                    <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                    <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                    <span class="pf-el-section-icon">
                        <?php tp_render_icon($settings, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                    </span>
                    <?php endif; ?>
                    <?php elseif( $settings['tp_box_icon_type'] == 'image' ) : ?>
                    <?php if (!empty($settings['tp_box_icon_image']['url'])): ?>
                    <span class="pf-el-section-icon">
                        <img src="<?php echo $settings['tp_box_icon_image']['url']; ?>"
                            alt="<?php echo get_post_meta(attachment_url_to_postid($settings['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                    </span>
                    <?php endif; ?>
                    <?php else : ?>
                    <?php if (!empty($settings['tp_box_icon_svg'])): ?>
                    <span class="pf-el-section-icon">
                        <?php echo $settings['tp_box_icon_svg']; ?>
                    </span>
                    <?php endif; ?>
                    <?php endif; ?>

                    <?php echo pf_kses($settings['tp_blog_sub_title']); ?></span>
                    <?php endif; ?>

                    <?php
                        if ( !empty($settings['tp_blog_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_blog_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_blog_title' ] )
                            );
                        endif;
                    ?>
                    <?php if ( !empty($settings['tp_blog_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses( $settings['tp_blog_description'] ); ?></p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <?php if ($query->have_posts()) :
            $i = 0.0;
            while ($query->have_posts()) : 
            $query->the_post();
            global $post;
            $categories = get_the_category($post->ID);
            $author_id = get_the_author_meta('ID');
            $author_avatar_url = get_avatar_url($author_id);
            $i+=0.3;
            ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                    <!--=== Blog Post Item ===-->
                    <div class="blog-post-item style-four mb-40 wow fadeInUp">
                        <?php if(!empty(has_post_thumbnail())) : ?>
                        <div class="post-thumbnail">
                            <?php the_post_thumbnail(); ?>
                        </div>
                        <?php endif; ?>

                        <div class="post-content">
                            <div class="post-meta">
                                <span class="pf-el-rep-ava-name"><i class="far fa-user-alt"></i><a href="#"><?php echo ucwords(get_the_author()); ?></a></span>
                                <span class="pf-el-rep-comment"><i class="far fa-comment"></i><a href="#"><?php comments_number();?></a></span>
                            </div>
                            <h4 class="title pf-el-rep-title"><a href="<?php the_permalink(); ?>"><?php echo wp_trim_words(get_the_title(), $settings['tp_blog_title_word'], '...'); ?></a></h4>
                            <?php if (!empty($settings['tp_post_content'])):
                            $tp_post_content_limit = (!empty($settings['tp_post_content_limit'])) ? $settings['tp_post_content_limit'] : '';
                        ?>
                        <p class="pf-el-rep-des"><?php print wp_trim_words(get_the_excerpt(get_the_ID()), $tp_post_content_limit, ''); ?></p>
                        <?php endif; ?>
                            <?php if(!empty($settings['tp_post_button'])) : ?>
                            <a href="<?php the_permalink(); ?>" class="read-more style-one pf-el-rep-btn"><?php echo pf_kses($settings['tp_post_button']); ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; wp_reset_query(); endif; ?>
        </div>
    </div>
</section><!--====== End Blog Section ======-->


<?php elseif ( $settings['tp_design_style']  == 'layout-3' ) : ?>

<!--====== Start Blogs Page ======-->
<section class="blogs-grid-section pt-130 pb-130 pf-el-section">
    <div class="container">
        <div class="row">
            <?php if ($query->have_posts()) :
            $i = 0.0;
            while ($query->have_posts()) : 
            $query->the_post();
            global $post;
            $categories = get_the_category($post->ID);
            $author_id = get_the_author_meta('ID');
            $author_avatar_url = get_avatar_url($author_id);
            $i+=0.3;
            ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                <!--=== Blog Post Item ===-->
                <div class="blog-post-item style-two mb-30 wow fadeInUp">
                    <?php if(!empty(has_post_thumbnail())) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail(); ?>
                    </div>
                    <?php endif; ?>
                    <div class="post-content">
                        <div class="post-meta">
                            <?php  
                            $categories = get_the_category();
                            if ( !empty($categories) ) :
                            $first_cat = $categories[0];
                        ?>
                            <span>
                                <a class="pf-el-rep-category" href="<?php echo esc_url( get_category_link( $first_cat->term_id ) ); ?>">
                                    <?php echo esc_html( $first_cat->name ); ?>
                                </a>
                            </span>
                        <?php endif; ?>
                        <span class="pf-el-rep-date">
                                <?php echo get_the_date(); ?>
                        </span>

                        </div>
                        <h4 class="post-title pf-el-rep-title"><a href="<?php the_permalink(); ?>"><?php echo wp_trim_words(get_the_title(), $settings['tp_blog_title_word'], '...'); ?></a></h4>

                        <?php if (!empty($settings['tp_post_content'])):
                            $tp_post_content_limit = (!empty($settings['tp_post_content_limit'])) ? $settings['tp_post_content_limit'] : '';
                        ?>
                        <p class="pf-el-rep-des"><?php print wp_trim_words(get_the_excerpt(get_the_ID()), $tp_post_content_limit, ''); ?></p>
                        <?php endif; ?>

                        <?php if(!empty($settings['tp_post_button'])) : ?>
                        <a href="<?php the_permalink(); ?>" class="read-more pf-el-rep-btn"><?php echo pf_kses($settings['tp_post_button']); ?><i class="far fa-arrow-right"></i></a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
            <?php endwhile; wp_reset_query(); endif; ?>

        </div>
        <div class="row">
            <div class="col-lg-12">
                <!--=== Foodix Pagination ===-->
                <!-- <ul class="foodix-pagination d-flex justify-content-center mt-20 wow fadeInDown">
                    <li><a href="blog-grid.html"><i class="far fa-arrow-left"></i></a></li>
                    <li><a href="blog-grid.html">01</a></li>
                    <li><a href="blog-grid.html">02</a></li>
                    <li><a href="blog-grid.html">03</a></li>
                    <li><a href="blog-grid.html"><i class="far fa-arrow-right"></i></a></li>
                </ul> -->



                <?php if($settings['tp_post_pagination'] == 'yes' && '-1' != $settings['posts_per_page']) :?>
            <div class="foodix-pagination text-center mt-30">
                <?php
                    $big = 999999999;

                    if (get_query_var('paged')) {
                        $paged = get_query_var('paged');
                    } else if (get_query_var('page')) {
                        $paged = get_query_var('page');
                    } else {
                        $paged = 1;
                    }

                    echo paginate_links( array(
                        'base'       => str_replace( $big, '%#%', get_pagenum_link( $big ) ),
                        'format'     => '?paged=%#%',
                        'current'    => $paged,
                        'total'      => $query->max_num_pages,
                        'type'       =>'list',
                        'prev_text'  =>'<i class="far fa-angle-left"></i>',
                        'next_text'  =>'<i class="far fa-angle-right"></i>',
                        'show_all'   => false,
                        'end_size'   => 1,
                        'mid_size'   => 4,
                    ) );
                    ?>
            </div>
            <?php endif; ?>



            </div>
        </div>
    </div>
</section><!--====== End Blogs Page ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-4' ) : 
    $this->add_render_attribute('title_args', 'class', 'pf-el-title');
?>
<!--====== Start Blog Section ======-->
<section class="blog-section pt-120 pb-80 pf-el-section">
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <!--=== Section Title ===-->
            <div class="section-title text-center mb-55 wow fadeInDown">
                <?php if ( !empty($settings['tp_blog_sub_title']) ) : ?>
                <span class="sub-title pf-el-subtitle">

                <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                <span class="pf-el-section-icon">
                    <?php tp_render_icon($settings, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                </span>
                <?php endif; ?>
                <?php elseif( $settings['tp_box_icon_type'] == 'image' ) : ?>
                <?php if (!empty($settings['tp_box_icon_image']['url'])): ?>
                <span class="pf-el-section-icon">
                    <img src="<?php echo $settings['tp_box_icon_image']['url']; ?>"
                        alt="<?php echo get_post_meta(attachment_url_to_postid($settings['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                </span>
                <?php endif; ?>
                <?php else : ?>
                <?php if (!empty($settings['tp_box_icon_svg'])): ?>
                <span class="pf-el-section-icon">
                    <?php echo $settings['tp_box_icon_svg']; ?>
                </span>
                <?php endif; ?>
                <?php endif; ?>

                <?php echo pf_kses($settings['tp_blog_sub_title']); ?></span>
                <?php endif; ?>
                 <?php
                    if ( !empty($settings['tp_blog_title' ]) ) :
                        printf( '<%1$s %2$s>%3$s</%1$s>',
                        tag_escape( $settings['tp_blog_title_tag'] ),
                        $this->get_render_attribute_string( 'title_args' ),
                        pf_kses( $settings['tp_blog_title' ] )
                        );
                    endif;
                ?>

                <?php if ( !empty($settings['tp_blog_description']) ) : ?>
                <p class="pf-el-content"><?php echo pf_kses( $settings['tp_blog_description'] ); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <?php if ($query->have_posts()) :
            $i = 0.0;
            while ($query->have_posts()) : 
            $query->the_post();
            global $post;
            $categories = get_the_category($post->ID);
            $author_id = get_the_author_meta('ID');
            $author_avatar_url = get_avatar_url($author_id);
            $i+=0.3;
        ?>

        <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
            <!--=== Blog Post Item ===-->
            <div class="blog-post-item style-two mb-40 wow fadeInDown">
                <?php if(!empty(has_post_thumbnail())) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail(); ?>
                    </div>
                <?php endif; ?>
                <div class="post-content">
                    <div class="post-meta">
                        <?php  
                            $categories = get_the_category();
                            if ( !empty($categories) ) :
                            $first_cat = $categories[0];
                        ?>
                            <span>
                                <a class="pf-el-rep-category" href="<?php echo esc_url( get_category_link( $first_cat->term_id ) ); ?>">
                                    <?php echo esc_html( $first_cat->name ); ?>
                                </a>
                            </span>
                        <?php endif; ?>

                        <span class="pf-el-rep-date">
                                <?php echo get_the_date(); ?>
                        </span>
                    </div>

                    <h4 class="post-title pf-el-rep-title"><a href="<?php the_permalink(); ?>"><?php echo wp_trim_words(get_the_title(), $settings['tp_blog_title_word'], '...'); ?></a></h4>
                        <?php if (!empty($settings['tp_post_content'])):
                            $tp_post_content_limit = (!empty($settings['tp_post_content_limit'])) ? $settings['tp_post_content_limit'] : '';
                        ?>
                        <p class="pf-el-rep-des"><?php print wp_trim_words(get_the_excerpt(get_the_ID()), $tp_post_content_limit, ''); ?></p>
                        <?php endif; ?>

                    <?php if(!empty($settings['tp_post_button'])) : ?>
                    <a href="<?php the_permalink(); ?>" class="read-more pf-el-rep-btn"><?php echo pf_kses($settings['tp_post_button']); ?><i class="far fa-arrow-right"></i></a>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <?php endwhile; wp_reset_query(); endif; ?>
    </div>
</div>
</section><!--====== End Blog Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-5' ) : 
    $this->add_render_attribute('title_args', 'class', 'pf-el-title');
?>
<!--====== Start Blog Section ======-->
<section class="blog-section pt-120 pb-80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-50 wow fadeInDown">
                    <?php if ( !empty($settings['tp_blog_sub_title']) ) : ?>
                    <span class="sub-title pf-el-subtitle">
                        
                    <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                    <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                    <span class="pf-el-section-icon">
                        <?php tp_render_icon($settings, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                    </span>
                    <?php endif; ?>
                    <?php elseif( $settings['tp_box_icon_type'] == 'image' ) : ?>
                    <?php if (!empty($settings['tp_box_icon_image']['url'])): ?>
                    <span class="pf-el-section-icon">
                        <img src="<?php echo $settings['tp_box_icon_image']['url']; ?>"
                            alt="<?php echo get_post_meta(attachment_url_to_postid($settings['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                    </span>
                    <?php endif; ?>
                    <?php else : ?>
                    <?php if (!empty($settings['tp_box_icon_svg'])): ?>
                    <span class="pf-el-section-icon">
                        <?php echo $settings['tp_box_icon_svg']; ?>
                    </span>
                    <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php echo pf_kses($settings['tp_blog_sub_title']); ?></span>
                    <?php endif; ?>
                    <?php
                    if ( !empty($settings['tp_blog_title' ]) ) :
                        printf( '<%1$s %2$s>%3$s</%1$s>',
                        tag_escape( $settings['tp_blog_title_tag'] ),
                        $this->get_render_attribute_string( 'title_args' ),
                        pf_kses( $settings['tp_blog_title' ] )
                        );
                    endif;
                    ?>
                    <?php if ( !empty($settings['tp_blog_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses( $settings['tp_blog_description'] ); ?></p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <?php if ($query->have_posts()) :
                $i = 0.0;
                while ($query->have_posts()) : 
                $query->the_post();
                global $post;
                $categories = get_the_category($post->ID);
                $author_id = get_the_author_meta('ID');
                $author_avatar_url = get_avatar_url($author_id);
                $i+=0.3;
                
            ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                <!--=== Blog Post Item ===-->
                <div class="blog-post-item style-one mb-40 wow fadeInUp" data-wow-delay=".25s">
                    
                    <?php if(!empty(has_post_thumbnail())) : ?>
                        <div class="post-thumbnail">
                            <?php the_post_thumbnail(); ?>
                            <?php  
                                $categories = get_the_category();
                                if ( !empty($categories) ) :
                                $first_cat = $categories[0];
                            ?>
                                <a href="<?php echo esc_url( get_category_link( $first_cat->term_id ) ); ?>" class="category-btn pf-el-rep-category"><?php echo esc_html( $first_cat->name ); ?></a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <div class="post-content">
                        <div class="post-meta">
                            <span class="pf-el-rep-date"><i class="far fa-calendar-alt"></i><a><?php echo get_the_date(); ?></a></span>
                            
                            <span class="pf-el-rep-comment"><i class="far fa-comment"></i><a><?php comments_number();?></a></span>
                        </div>
                        <h4 class="post-title pf-el-rep-title"><a href="<?php the_permalink(); ?>"><?php echo wp_trim_words(get_the_title(), $settings['tp_blog_title_word'], '...'); ?></a></h4>

                        <?php if (!empty($settings['tp_post_content'])):
                            $tp_post_content_limit = (!empty($settings['tp_post_content_limit'])) ? $settings['tp_post_content_limit'] : '';
                        ?>
                        <p class="pf-el-rep-des"><?php print wp_trim_words(get_the_excerpt(get_the_ID()), $tp_post_content_limit, ''); ?></p>
                        <?php endif; ?>
                        <?php if(!empty($settings['tp_post_button'])) : ?>
                        <a href="<?php the_permalink(); ?>" class="read-more pf-el-rep-btn"><?php echo pf_kses($settings['tp_post_button']); ?><i class="fas fa-arrow-right"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; wp_reset_query(); endif; ?>
        </div>
    </div>
</section><!--====== End Blog Section ======-->

<?php else : 
    $this->add_render_attribute('title_args', 'class', 'pf-el-title');       
?>
<!--====== Start Blog Section ======-->
<section class="blog-section pt-130 pb-100 pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-55 wow fadeInDown">
                    <?php if ( !empty($settings['tp_blog_sub_title']) ) : ?>
                    <span class="sub-title pf-el-subtitle">
                        
                    <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                    <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                    <span class="pf-el-section-icon">
                        <?php tp_render_icon($settings, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                    </span>
                    <?php endif; ?>
                    <?php elseif( $settings['tp_box_icon_type'] == 'image' ) : ?>
                    <?php if (!empty($settings['tp_box_icon_image']['url'])): ?>
                    <span class="pf-el-section-icon">
                        <img src="<?php echo $settings['tp_box_icon_image']['url']; ?>"
                            alt="<?php echo get_post_meta(attachment_url_to_postid($settings['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                    </span>
                    <?php endif; ?>
                    <?php else : ?>
                    <?php if (!empty($settings['tp_box_icon_svg'])): ?>
                    <span class="pf-el-section-icon">
                        <?php echo $settings['tp_box_icon_svg']; ?>
                    </span>
                    <?php endif; ?>
                    <?php endif; ?>

                    <?php echo pf_kses($settings['tp_blog_sub_title']); ?></span>
                    <?php endif; ?>
                    <?php
                        if ( !empty($settings['tp_blog_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_blog_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_blog_title' ] )
                            );
                        endif;
                    ?>
                    <?php if ( !empty($settings['tp_blog_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses( $settings['tp_blog_description'] ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">

        <?php if ($query->have_posts()) :
            $i = 0.0;
            while ($query->have_posts()) : 
            $query->the_post();
            global $post;
            $categories = get_the_category($post->ID);
            $author_id = get_the_author_meta('ID');
            $author_avatar_url = get_avatar_url($author_id);
            $i+=0.3;
        ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                <!--=== Blog Post Item ===-->
                <div class="blog-post-item style-three mb-40 wow fadeInUp">
                    <?php if(!empty(has_post_thumbnail())) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail(); ?>
                    </div>
                    <?php endif; ?>

                    <div class="post-content">
                        <div class="post-meta">
                            <span class="pf-el-rep-ava-name"><i class="far fa-user-alt"></i><?php echo ucwords(get_the_author()); ?></span>
                            <span class="pf-el-rep-comment"><i class="far fa-comment"></i><?php comments_number();?></span>
                        </div>
                        <h4 class="title pf-el-rep-title"><a href="<?php the_permalink(); ?>"><?php echo wp_trim_words(get_the_title(), $settings['tp_blog_title_word'], '...'); ?></a></h4>
                        
                        <?php if (!empty($settings['tp_post_content'])):
                            $tp_post_content_limit = (!empty($settings['tp_post_content_limit'])) ? $settings['tp_post_content_limit'] : '';
                        ?>
                        <p class="pf-el-rep-des"><?php print wp_trim_words(get_the_excerpt(get_the_ID()), $tp_post_content_limit, ''); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        <?php endwhile; wp_reset_query(); endif; ?>
        </div>
    </div>
</section><!--====== End Blog Section ======-->

<?php if($settings['tp_post_pagination'] == 'yes' && '-1' != $settings['posts_per_page']) :?>
<div class="foodix-pagination text-center mt-30 d-none">
    <?php
        $big = 999999999;

        if (get_query_var('paged')) {
            $paged = get_query_var('paged');
        } else if (get_query_var('page')) {
            $paged = get_query_var('page');
        } else {
            $paged = 1;
        }

        echo paginate_links( array(
            'base'       => str_replace( $big, '%#%', get_pagenum_link( $big ) ),
            'format'     => '?paged=%#%',
            'current'    => $paged,
            'total'      => $query->max_num_pages,
            'type'       =>'list',
            'prev_text'  =>'<i class="far fa-angle-left"></i>',
            'next_text'  =>'<i class="far fa-angle-right"></i>',
            'show_all'   => false,
            'end_size'   => 1,
            'mid_size'   => 4,
        ) );
        ?>
</div>
<?php endif; ?>

<?php endif;  
	}

}

$widgets_manager->register( new TP_Blog_Post() );