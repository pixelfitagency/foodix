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
class product extends Widget_Base {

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
		return 'product';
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
		return __( 'Products', 'foodix' );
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
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();

        // title/content
        $this->tp_section_title_render_controls('Product', 'Section Title', 'Sub Title', 'your title here', $default_description = 'Hic nesciunt galisum aut dolorem aperiam eum soluta quod ea cupiditate.', 'layout-1');

        
        // Product Query
        $this->tp_query_controls('product', 'Product', 'product');
        
        // section column
        $this->tp_columns('col', 'layout-1');

        // layout Panel
        $this->start_controls_section(
            'add_features_sec',
            [
                'label' => esc_html__('Additional Features', 'foodix'),
                'condition' => [
                    'tp_design_style' => 'layout-1'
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
		$this->tp_section_style_controls('product_section', 'Section Style', '.pf-el-section');


        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle', 'layout-1');
        $this->tp_icon_style('title_icon', 'Section Icon/Image/SVG', '.pf-el-section-icon', 'layout-1');

        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title', 'layout-1');
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content', 'layout-1');


        # repeater 
        $this->tp_link_controls_style('rep_title_style', 'Product Title', '.pf-el-rep-title', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5', 'layout-6', 'layout-7']);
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
        $query_args = TP_Helper::get_query_args('product', 'product_cat', $this->get_settings());

        // The Query
        $query = new \WP_Query($query_args);


        //$filter_list = $settings['product_cat'];

        ?>

<?php if ( $settings['tp_design_style']  == 'layout-2' ) : ?>

<?php else : 
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');

?>
<section class="foodix-shop-sec pt-130 pb-90 pf-el-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <!--=== Section Title ===-->
                    <div class="section-title text-center mb-50" data-aos="fade-up" data-aos-duration="1000">
                        <?php if ( !empty($settings['tp_Product_sub_title']) ) : ?>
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
                        
                        
                        <?php echo pf_kses($settings['tp_Product_sub_title']); ?>
                    </span>
                    <?php endif; ?>
                        <?php
                            if ( !empty($settings['tp_Product_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_Product_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_Product_title' ] )
                                );
                            endif;
                        ?>
                        <?php if ( !empty($settings['tp_Product_description']) ) : ?>
                            <p class="pf-el-content"><?php echo pf_kses( $settings['tp_Product_description'] ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="row">
            <?php if ($query->have_posts()) :
                $i = 0.0;
                while ($query->have_posts()) : 
                $query->the_post();
                global $product;
                global $post;
                global $woocommerce;
                $rating = wc_get_rating_html($product->get_average_rating());
                $ratingcount = $product->get_review_count();
                $terms = get_the_terms(get_the_ID(), 'product_cat');
                $attachment_ids = $product->get_gallery_image_ids();
            ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                    <!--=== foodix Product Item ===-->
                    <div class="foodix-product-item mb-30" data-aos="fade-up" data-aos-duration="1200">
                        <div class="product-thumbnail">
                            <?php the_post_thumbnail(); ?>
                            <?php if( $product->is_on_sale()) : ?>
                                <div class="new">
                                    <?php woocommerce_show_product_loop_sale_flash($post->ID); ?>
                                </div>
                            <?php endif; ?>
                            <div class="action-button">
                                <div class="action-button-child">
                                <?php foodix_template_loop_add_to_cart();?>  
                                <?php if ( function_exists( 'woosq_init' ) ) : ?>
                                <a class="toptip-show-hover" href="">
                                    <div class="toltip-child">
                                    <?php echo do_shortcode('[woosq]'); ?>
                                    <div class="product-action-tooltip one"><?php echo esc_html__('Quick view','foodix')?></div>
                                </div>
                                </a>
                                <?php endif; ?>
                                <?php if ( function_exists( 'woosw_init' ) ) : ?>
                                <a class="toptip-show-hover" href="">
                                    <?php echo do_shortcode('[woosw]');?>
                                    <span class="product-action-tooltip two"><?php echo esc_html__('Wishlist','foodix')?></span>
                                </a>
                                <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="product-info">
                            <h4 class="pf-el-rep-title"><a href="<?php the_permalink(); ?>"><?php the_title();?></a></h4>
                            <?php if(!empty($rating)) : ?>
                                <div class="product__rating d-flex justify-content-center">
                                    <?php echo wp_kses_post($rating); ?>
                                </div>
                                <?php else : ?>
                                <div class="product__rating d-flex justify-content-center">
                                    <span>
                                        <i class="fal fa-star"></i>
                                    </span>
                                    <span>
                                        <i class="fal fa-star"></i>
                                    </span>
                                    <span>
                                        <i class="fal fa-star"></i>
                                    </span>
                                    <span>
                                        <i class="fal fa-star"></i>
                                    </span>
                                    <span>
                                        <i class="fal fa-star"></i>
                                    </span>
                                </div>
                            <?php endif; ?>
                            <p class="price pf-el-price-title"><?php woocommerce_template_loop_price();?></p>
                        </div>
                    </div>
                </div>
            
            <?php endwhile; wp_reset_query(); endif; ?>
        </div>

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
</section><!--====== End Shop Section ======-->

<?php endif;  
	}

}

$widgets_manager->register( new product() );