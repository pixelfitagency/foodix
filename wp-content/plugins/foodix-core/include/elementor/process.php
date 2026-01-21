<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Process extends Widget_Base {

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
		return 'process';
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
		return __( 'Process', 'foodix' );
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
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();

        
        // tp_section_title
        $this->tp_section_title_render_controls('process', 'Section Title', 'Sub Title', 'your title here', $default_description = 'Hic nesciunt galisum aut dolorem aperiam eum soluta quod ea cupiditate.', ['layout-1', 'layout-3']);
        $this->tp_button_render('process', 'Button', ['layout-1', 'layout-3']);  


        // Process group
        $this->start_controls_section(
            'tp_process',
            [
                'label' => esc_html__('List', 'foodix'),
                'description' => esc_html__( 'Control all the style settings from Style tab', 'foodix' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'gallery_image_bg',
            [
                'label' => esc_html__('Upload Gallery Background Image', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => 'layout-3'
                ]
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'repeater_condition',
            [
                'label' => __( 'Field condition', 'foodix' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'style_1' => __( 'Style 1', 'foodix' ),
                    'style_2' => __( 'Style 2', 'foodix' ),
                    'style_3' => __( 'Style 3', 'foodix' ),
                ],
                'default' => 'style_1',
                'frontend_available' => true,
                'style_transfer' => true,
            ]
        );

        $repeater->add_control(
            'tp_box_icon_type',
            [
                'label' => esc_html__('Select Icon Type', 'foodix'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'icon',
                'options' => [
                    'image' => esc_html__('Image', 'foodix'),
                    'icon' => esc_html__('Icon', 'foodix'),
                    'svg' => esc_html__('SVG', 'foodix'),
                ],
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_30']
                ]
            ]
        );

        $repeater->add_control(
            'tp_box_icon_svg',
            [
                'show_label' => false,
                'type' => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'placeholder' => esc_html__('SVG Code Here', 'foodix'),
                'condition' => [
                    'tp_box_icon_type' => 'svg',
                    'repeater_condition' => ['style_1', 'style_2', 'style_30']
                ]
            ]
        );

        $repeater->add_control(
            'tp_box_icon_image',
            [
                'label' => esc_html__('Upload Icon Image', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_box_icon_type' => 'image',
                    'repeater_condition' => ['style_1', 'style_2', 'style_30']
                ]
            ]
        );

        if (tp_is_elementor_version('<', '2.6.0')) {
            $repeater->add_control(
                'tp_box_icon',
                [
                    'show_label' => false,
                    'type' => Controls_Manager::ICON,
                    'label_block' => true,
                    'default' => 'fa fa-star',
                    'condition' => [
                        'tp_box_icon_type' => 'icon',
                        'repeater_condition' => ['style_1', 'style_2', 'style_30']
                    ]
                ]
            );
        } else {
            $repeater->add_control(
                'tp_box_selected_icon',
                [
                    'show_label' => false,
                    'type' => Controls_Manager::ICONS,
                    'fa4compatibility' => 'icon',
                    'label_block' => true,
                    'default' => [
                        'value' => 'fas fa-star',
                        'library' => 'solid',
                    ],
                    'condition' => [
                        'tp_box_icon_type' => 'icon',
                        'repeater_condition' => ['style_1', 'style_2', 'style_30']
                    ]
                ]
            );
        }


        $repeater->add_control(
            'tp_process_title', [
                'label' => esc_html__('Title', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Title', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_30']
                ]
            ]
        );

        $repeater->add_control(
            'tp_process_desc', [
                'label' => esc_html__('Description', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('Description', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_20', 'style_30']
                ]
            ]
        );

        $repeater->add_control(
            'gallery_image',
            [
                'label' => esc_html__('Upload Gallery Image', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'repeater_condition' => 'style_3'
                ]
            ]
        );

        $this->add_control(
            'tp_process_list',
            [
                'label' => esc_html__('Processs - List', 'foodix'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'tp_process_title' => esc_html__('List', 'foodix'),
                    ],
                    [
                        'tp_process_title' => esc_html__('List', 'foodix')
                    ],
                    [
                        'tp_process_title' => esc_html__('List', 'foodix')
                    ],
                ],
                'title_field' => '{{{ tp_process_title }}}',
            ]
        );
        
        $this->end_controls_section();



	}

    // style_tab_content
    protected function style_tab_content(){
        $this->tp_section_style_controls('process_section', 'Section - Style', '.pf-el-section');
        $this->tp_icon_style('sec_icon_style', 'Section Icon/Image/SVG', '.pf-el-section-icon', ['layout-1', 'layout-20', 'layout-3']);
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle', ['layout-10', 'layout-20', 'layout-3']);
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title', ['layout-1', 'layout-2', 'layout-3']);
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content', ['layout-1', 'layout-20', 'layout-3']);
        $this->tp_link_controls_style('section_btn', 'Section - Button', '.pf-el-btn', ['layout-1', 'layout-20','layout-3']);

        # repeater 
        $this->tp_icon_style('rep_icon_style', 'Repeater Icon/Image/SVG', '.pf-el-rep-icon', ['layout-1', 'layout-20', 'layout-30']);
        $this->tp_basic_style_controls('rep_title_style', 'Repeater Title', '.pf-el-rep-title', ['layout-1', 'layout-20', 'layout-30', 'layout-40', 'layout-50', 'layout-60']);
        $this->tp_basic_style_controls('rep_des_style', 'Repeater Description', '.pf-el-rep-des', ['layout-1', 'layout-20', 'layout-30']);
        $this->tp_basic_style_controls('rep_addi_style', 'Repeater Additional Info', '.pf-el-rep-addi', 'layout-20');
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
        
        ?>

<?php if ( $settings['tp_design_style']  == 'layout-2' ) : 
    // shape image
    if ( !empty($settings['tp_shape_image_1']['url']) ) {
        $tp_shape_image = !empty($settings['tp_shape_image_1']['id']) ? wp_get_attachment_image_url( $settings['tp_shape_image_1']['id'], $settings['shape_image_size_size']) : $settings['tp_shape_image_1']['url'];
        $tp_shape_image_alt = get_post_meta($settings["tp_shape_image_1"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shape_image_2']['url']) ) {
        $tp_shape_image2 = !empty($settings['tp_shape_image_2']['id']) ? wp_get_attachment_image_url( $settings['tp_shape_image_2']['id'], $settings['shape_image_size_size']) : $settings['tp_shape_image_2']['url'];
        $tp_shape_image_alt2 = get_post_meta($settings["tp_shape_image_2"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shape_image_3']['url']) ) {
        $tp_shape_image3 = !empty($settings['tp_shape_image_3']['id']) ? wp_get_attachment_image_url( $settings['tp_shape_image_3']['id'], $settings['shape_image_size_size']) : $settings['tp_shape_image_3']['url'];
        $tp_shape_image_alt3 = get_post_meta($settings["tp_shape_image_3"]["id"], "_wp_attachment_image_alt", true);
    }

?>

<!--====== Start Animated-headline Section ======-->
<section class="animated-headline-area primary-dark-bg pt-20 pb-20 pf-el-section">
    <div class="animated-list-wrap">
        <div class="animated-wrap">
            <?php foreach ($settings['tp_process_list'] as $key => $item) : 
                $key = $key + 1;
            ?>
            <div class="animated-inner left">
                <span class="animated-list-item pf-el-title">
                    <?php if(!empty($item['tp_process_title'])) : ?>
                    <b><?php echo pf_kses($item['tp_process_title']); ?> 
                        
                    <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                    <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                    <span class="pf-el-rep-icon">
                        <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                    </span>
                    <?php endif; ?>
                    <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                    <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                    <span class="pf-el-rep-icon">
                        <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                            alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                    </span>
                    <?php endif; ?>
                    <?php else : ?>
                    <?php if (!empty($item['tp_box_icon_svg'])): ?>
                    <span class="pf-el-rep-icon">
                        <?php echo $item['tp_box_icon_svg']; ?>
                    </span>
                    <?php endif; ?>
                    <?php endif; ?>
                
                
                </b>
                <?php endif; ?>
                </span>
            </div>
            <?php endforeach; ?>


        </div>
    </div>
</section><!--====== End Animated-headline Section ======-->


<?php elseif ( $settings['tp_design_style']  == 'layout-3' ) : 
    // shape image
    if ( !empty($settings['gallery_image_bg']['url']) ) {
        $gallery_image_bg = !empty($settings['gallery_image_bg']['id']) ? wp_get_attachment_image_url( $settings['gallery_image_bg']['id'], 'full') : $settings['gallery_image_bg']['url'];
    }


    // Link
    if ('2' == $settings['tp_process_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_process_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'circle-btn pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_process_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_process_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'circle-btn pf-el-btn');
        }
    }

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');
    
?>
<!--====== Start Gallery Section ======-->
<section class="gallery-section pf-el-section">
    <div class="gallery-wrapper-bg bg_cover pt-120 pb-130" style="background-image: url(<?php echo esc_url($gallery_image_bg)?>);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="section-title section-title-left mb-50 wow fadeInLeft">
                        <?php if ( !empty($settings['tp_process_sub_title']) ) : ?>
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
                        
                        <?php echo pf_kses($settings['tp_process_sub_title']); ?></span>
                        <?php endif; ?>

                        <?php
                        if ( !empty($settings['tp_process_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_process_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_process_title' ] )
                            );
                        endif;
                        ?>
                        <?php if ( !empty($settings['tp_process_description']) ) : ?>
                        <p class="pf-el-content"><?php echo pf_kses( $settings['tp_process_description'] ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="circle-button float-lg-end mb-50 wow fadeInRight">
                        <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><i class="far fa-arrow-right"></i><?php echo pf_kses($settings['tp_process_btn_text']); ?></a>
                    </div>
                </div>
            </div>
            <div class="gallery-slider-wrapper wow fadeInDown">
                <div class="gallery-slider-two">
                    <?php foreach ($settings['tp_process_list'] as $key => $item) : 
                    if ( !empty($item['gallery_image']['url']) ) {
                        $gallery_image = !empty($item['gallery_image']['id']) ? wp_get_attachment_image_url( $item['gallery_image']['id'], 'full') : $item['gallery_image']['url'];
                        $gallery_image_alt = get_post_meta($item["gallery_image"]["id"], "_wp_attachment_image_alt", true);
                    } 
                    ?>
                    <?php if(!empty($gallery_image)) : ?>
                    <div class="gallery-item style-four">
                        <div class="gallery-img">
                            <img src="<?php echo esc_url($gallery_image)?>" alt="<?php echo esc_attr($gallery_image_alt)?>">
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Gallery Section ======-->


<?php else: 

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');
    // Link
    if ('2' == $settings['tp_process_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_process_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_process_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_process_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
        }
    }
?>
<!--====== Start Choose Section ======-->
<section class="foodix-choose-sec foodix-choose-sec-home2 pt-130 pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <!--=== foodix Content Box ===-->
                <div class="foodix-content-box">
                    <div class="section-title mb-20" data-aos="fade-up" data-aos-duration="1000">
                        <?php if ( !empty($settings['tp_process_sub_title']) ) : ?>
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
                        
                        <?php echo pf_kses($settings['tp_process_sub_title']); ?></span>
                        <?php endif; ?>
                        <?php
                        if ( !empty($settings['tp_process_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_process_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_process_title' ] )
                            );
                        endif;
                        ?>
                    </div>
                    <?php if ( !empty($settings['tp_process_description']) ) : ?>
                    <p class="pf-el-content" data-aos="fade-up" data-aos-duration="1200"><?php echo pf_kses( $settings['tp_process_description'] ); ?></p>
                    <?php endif; ?>
                    
                    <div class="foodix-button mt-30" data-aos="fade-up" data-aos-duration="1400">
                        <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_process_btn_text']); ?></a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <!--=== foodix Iconiclist Box ===-->
                <div class="foodix-iconic-list">
                    <div class="iconic-list-area">
                        <div class="row">
                            <?php foreach ($settings['tp_process_list'] as $key => $item) : 
                                $key = $key + 1;
                            ?>
                            <div class="col-md-6">
                                <!--=== foodix Iconic Box ===-->
                                <div class="foodix-iconic-text-box mb-30 id<?php echo esc_attr($key)?>" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="content">
                                        <?php if(!empty($item['tp_process_title'])) : ?>
                                        <h4 class="pf-el-rep-title">
                                            
                                        <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                                        <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                                        <span class="pf-el-rep-icon">
                                            <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                        </span>
                                        <?php endif; ?>
                                        <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                                        <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                        <span class="pf-el-rep-icon">
                                            <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                                alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                        </span>
                                        <?php endif; ?>
                                        <?php else : ?>
                                        <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                        <span class="pf-el-rep-icon">
                                            <?php echo $item['tp_box_icon_svg']; ?>
                                        </span>
                                        <?php endif; ?>
                                        <?php endif; ?>
                                        
                                        <?php echo pf_kses($item['tp_process_title']); ?></h4>
                                        <?php endif; ?>
                                        <?php if(!empty($item['tp_process_desc'])) : ?>
                                        <p class="pf-el-rep-des"><?php echo pf_kses($item['tp_process_desc']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Choose Section ======-->

<?php endif; 
	}
}

$widgets_manager->register( new TP_Process() );