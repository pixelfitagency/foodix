<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Background;
use \Elementor\Control_Media;
use \Elementor\Repeater;
use \Elementor\Utils;
use TPCore\Elementor\Controls\Group_Control_TPBGGradient;
use TPCore\Elementor\Controls\Group_Control_TPGradient;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Hero_Banner extends Widget_Base {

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
		return 'hero-banner';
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
		return __( 'Hero Banner', 'foodix' );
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
        $this->start_controls_section(
            'tp_text',
            [
                'label' => esc_html__('Let’s Eat Text', 'foodix'),
                'condition' => [
                    'tp_design_style' => 'layout-2',
                ]
            ]
        );
        $this->add_control(
            'tp_Let_Eat_title',
            [
                'label' => esc_html__('Let’s Eat Title', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'Let’s Eat',
                'placeholder' => esc_html__('Type Let’s Eat Text', 'foodix'),
                'label_block' => true,
            ]
        );
        $this->end_controls_section();

        // tp_section_title
        $this->tp_section_title_render_controls('banner', 'Section Title', 'Sub Title', 'your title here', $default_description = 'Hic nesciunt galisum aut dolorem aperiam eum soluta quod ea cupiditate.', ['layout-1','layout-3','layout-4','layout-5']);

        $this->tp_button_render('banner', 'Button', ['layout-1', 'layout-3', 'layout-4','layout-5']);  
        $this->tp_button_render('banner2', 'Button Two', ['layout-10', 'layout-11']);  

        
        // _tp_image
		$this->start_controls_section(
            '_tp_image',
            [
                'label' => esc_html__('Thumbnail', 'foodix'),
                // 'condition' => [
                //     'tp_design_style' => ['layout-1', 'layout-2', 'layout-3', 'layout-4','layout-5']
                // ]
            ]
        );

        $this->add_control(
            'tp_image',
            [
                'label' => esc_html__( 'Choose Image', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'tp_image2',
            [
                'label' => esc_html__( 'Choose Image 2', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-3','layout-4'],
                ]
            ]
        );
        $this->add_control(
            'tp_image3',
            [
                'label' => esc_html__( 'Choose Image 3', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => ['layout-3','layout-4']
                ]
            ]
        );
        $this->add_control(
            'tp_image4',
            [
                'label' => esc_html__( 'Choose Image 4', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => 'layout-4'
                ]
            ]
        );
        $this->add_control(
            'tp_image_background',
            [
                'label' => esc_html__( 'Choose Image For Section Background', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-3', 'layout-4','layout-5']
                ]
            ]
        );

        
        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'tp_image_size',
                'default' => 'full',
                'exclude' => [
                    'custom'
                ]
            ]
        );
        $this->end_controls_section();

    
        // _tp_shap_image
		$this->start_controls_section(
            '_tp_Shape_image',
            [
                'label' => esc_html__('Shape Image', 'foodix'),
                'condition' => [
                    'tp_design_style' => ['layout-2', 'layout-3','layout-5'],
                ]
            ]
        );
        $this->add_control(
            'tp_shap_image1',
            [
                'label' => esc_html__( 'Choose Image One', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                
            ]
        );
        $this->add_control(
            'tp_shap_image2',
            [
                'label' => esc_html__( 'Choose Image Two', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                
            ]
        );
        $this->add_control(
            'tp_shap_image3',
            [
                'label' => esc_html__( 'Choose Image Three', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                
            ]
        );
        $this->add_control(
            'tp_shap_image4',
            [
                'label' => esc_html__( 'Choose Image Four', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-2','layout-5']
                ]
            ]
        );
        $this->add_control(
            'tp_shap_image5',
            [
                'label' => esc_html__( 'Choose Image Five', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-2','layout-5']
                ]
            ]
        );
        $this->add_control(
            'tp_shap_image6',
            [
                'label' => esc_html__( 'Choose Image Six', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-2','Layout-50']
                ]
            ]
        );
        $this->add_control(
            'tp_shap_image7',
            [
                'label' => esc_html__( 'Choose Image Saven', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-2','Layout-50']
                ]
            ]
        );
        $this->add_control(
            'tp_shap_image8',
            [
                'label' => esc_html__( 'Choose Image Eight', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-2','Layout-50']
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'shape_image_size1', // // Usage: `{name}_size` and `{name}_custom_dimension`, in this case `thumbnail_size` and `thumbnail_custom_dimension`.
                'exclude' => ['custom'],
                'condition' => [
                    'tp_shape_switch' => 'yes',
                ]
            ]
        );

        $this->end_controls_section();

	}

    // style_tab_content
    protected function style_tab_content(){

        $this->tp_section_style_controls('banner_section', 'Section Style', '.ele-section');
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle', ['layout-1', 'layout-3','layout-4','layout-5']);
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title', ['layout-1','layout-2', 'layout-3','layout-4','layout-5']);
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content', ['layout-1', 'layout-3','layout-4','layout-5']);
        $this->tp_link_controls_style('section_btn', 'Button', '.pf-el-btn', ['layout-1','layout-3','layout-4','layout-5']);
        $this->tp_link_controls_style('section_btn2', 'Button Two', '.pf-el-btn2', ['layout-40', 'layout-50']);

        # repeater 
        $this->tp_icon_style('rep_icon_style', 'Section Title Icon/Image/SVG', '.pf-el-head-icon', ['layout-1','layout-3','layout-5']);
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

    // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }


    // shape image
    if ( !empty($settings['tp_shap_image1']['url']) ) {
        $tp_shap_image1 = !empty($settings['tp_shap_image1']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image1']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image1']['url'];
        $tp_shap_image_alt1 = get_post_meta($settings["tp_shap_image1"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image2']['url']) ) {
        $tp_shap_image2 = !empty($settings['tp_shap_image2']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image2']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image2']['url'];
        $tp_shape_image_alt2 = get_post_meta($settings["tp_shap_image2"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image3']['url']) ) {
        $tp_shap_image3 = !empty($settings['tp_shap_image3']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image3']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image3']['url'];
        $tp_shape_image_alt3 = get_post_meta($settings["tp_shap_image3"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image4']['url']) ) {
        $tp_shap_image4 = !empty($settings['tp_shap_image4']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image4']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image4']['url'];
        $tp_shape_image_alt4 = get_post_meta($settings["tp_shap_image4"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image5']['url']) ) {
        $tp_shap_image5 = !empty($settings['tp_shap_image5']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image5']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image5']['url'];
        $tp_shape_image_alt5 = get_post_meta($settings["tp_shap_image5"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image6']['url']) ) {
        $tp_shap_image6 = !empty($settings['tp_shap_image6']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image6']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image6']['url'];
        $tp_shape_image_alt6 = get_post_meta($settings["tp_shap_image6"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image7']['url']) ) {
        $tp_shap_image7 = !empty($settings['tp_shap_image7']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image7']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image7']['url'];
        $tp_shape_image_alt7 = get_post_meta($settings["tp_shap_image7"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image8']['url']) ) {
        $tp_shap_image8 = !empty($settings['tp_shap_image8']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image8']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image8']['url'];
        $tp_shape_image_alt8 = get_post_meta($settings["tp_shap_image8"]["id"], "_wp_attachment_image_alt", true);
    }
    
    // Link
    if ('2' == $settings['tp_banner_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_banner_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'green-btn pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_banner_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_banner_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'green-btn pf-el-btn');
        }
    } 

    $this->add_render_attribute('title_args', 'class', 'tpbanner-title-two mb-20 pf-el-title');
?>

<!--====== Start Hero Section ======-->
<section class="hero-section ele-section">
    <!--====== Hero Wrapper ======-->
    <div class="hero-wrapper-five p-r">

    <?php if ( !empty($tp_shap_image1) ) : ?>
    <div class="elements el-one scene">
        <span data-depth=".5">
            <img src="<?php echo esc_url($tp_shap_image1); ?>" alt="<?php echo esc_attr($tp_shap_image_alt1); ?>">
        </span>
    </div>
    <?php endif; ?>

    <?php if ( !empty($tp_shap_image2) ) : ?>
    <div class="elements el-two scene">
        <span data-depth=".10">
            <img src="<?php echo esc_url($tp_shap_image2); ?>" alt="<?php echo esc_attr($tp_shape_image_alt2); ?>">
        </span>
    </div>
    <?php endif; ?>

    <?php if ( !empty($tp_shap_image3) ) : ?>
    <div class="elements el-three scene">
        <span data-depth=".15">
            <img src="<?php echo esc_url($tp_shap_image3); ?>" alt="<?php echo esc_attr($tp_shape_image_alt3); ?>">
        </span>
    </div>
    <?php endif; ?>

    <?php if ( !empty($tp_shap_image4) ) : ?>
    <div class="elements el-four scene">
        <span data-depth=".20">
            <img src="<?php echo esc_url($tp_shap_image4); ?>" alt="<?php echo esc_attr($tp_shape_image_alt4); ?>">
        </span>
    </div>
    <?php endif; ?>

    <?php if ( !empty($tp_shap_image5) ) : ?>
    <div class="elements el-five scene">
        <span data-depth=".25">
            <img src="<?php echo esc_url($tp_shap_image5); ?>" alt="<?php echo esc_attr($tp_shape_image_alt5); ?>">
        </span>
    </div>
    <?php endif; ?>

    <?php if ( !empty($tp_shap_image6) ) : ?>
    <div class="elements el-six scene">
        <span data-depth=".35">
            <img src="<?php echo esc_url($tp_shap_image6); ?>" alt="<?php echo esc_attr($tp_shape_image_alt6); ?>">
        </span>
    </div>
    <?php endif; ?>

    <?php if ( !empty($tp_shap_image7) ) : ?>
    <div class="hero-bg-img text-center">
        <img src="<?php echo esc_url($tp_shap_image7); ?>" alt="<?php echo esc_attr($tp_shape_image_alt7); ?>">
    </div>
    <?php endif; ?>

    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                <?php if ( !empty($settings['tp_Let_Eat_title']) ) : ?>
                <div class="hero-content text-center">
                    <h1 class="wow fadeInDown pf-el-title" data-wow-delay=".6s">
                        <?php echo pf_kses($settings['tp_Let_Eat_title']); ?>
                    </h1>
                </div>
                <?php endif; ?>

                <?php if ( !empty($tp_image) ) : ?>
                <div class="hero-image text-center">
                    <img class="wow fadeInUp" src="<?php echo esc_url($tp_image); ?>" alt="<?php echo esc_attr($tp_image_alt); ?>">

                    <?php if ( !empty($tp_shap_image8) ) : ?>
                    <div class="after-image wow zoomIn">
                        <div class="image scene">
                            <span data-depth=".25">
                                <img src="<?php echo esc_url($tp_shap_image8); ?>" alt="<?php echo esc_attr($tp_shape_image_alt8); ?>">
                            </span>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

</div>

</section>
<!--====== End Hero Section ======-->


<?php elseif ( $settings['tp_design_style']  == 'layout-3' ) : 

    // Link
    if ('2' == $settings['tp_banner_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_banner_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_banner_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_banner_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
        }
    } 

    $this->add_render_attribute('title_args', 'class', 'wow fadeInDown pf-el-title');
    $this->add_render_attribute('title_args', 'data-wow-delay', '.5s');



        // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image2']['url']) ) {
        $tp_image2 = !empty($settings['tp_image2']['id']) ? wp_get_attachment_image_url( $settings['tp_image2']['id'], $settings['tp_image_size_size']) : $settings['tp_image2']['url'];
        $tp_image_alt2 = get_post_meta($settings["tp_image2"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image3']['url']) ) {
        $tp_image3 = !empty($settings['tp_image3']['id']) ? wp_get_attachment_image_url( $settings['tp_image3']['id'], $settings['tp_image_size_size']) : $settings['tp_image3']['url'];
        $tp_image_alt3 = get_post_meta($settings["tp_image3"]["id"], "_wp_attachment_image_alt", true);
    }
    // Bg
    if ( !empty($settings['tp_image_background']['url']) ) {
        $tp_image_background = !empty($settings['tp_image_background']['id']) ? wp_get_attachment_image_url( $settings['tp_image_background']['id'], $settings['tp_image_size_size']) : $settings['tp_image_background']['url'];
        $tp_image_background_alt = get_post_meta($settings["tp_image_background"]["id"], "_wp_attachment_image_alt", true);
    }


        // shape image
    if ( !empty($settings['tp_shap_image1']['url']) ) {
        $tp_shap_image1 = !empty($settings['tp_shap_image1']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image1']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image1']['url'];
        $tp_shap_image_alt1 = get_post_meta($settings["tp_shap_image1"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image2']['url']) ) {
        $tp_shap_image2 = !empty($settings['tp_shap_image2']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image2']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image2']['url'];
        $tp_shape_image_alt2 = get_post_meta($settings["tp_shap_image2"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image3']['url']) ) {
        $tp_shap_image3 = !empty($settings['tp_shap_image3']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image3']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image3']['url'];
        $tp_shape_image_alt3 = get_post_meta($settings["tp_shap_image3"]["id"], "_wp_attachment_image_alt", true);
    }

?>

<!--====== Start Hero Section ======-->
<section class="hero-section ele-section">
    <!--=== Hero Wrapper ===-->
    <div class="hero-wrapper-two bg_cover" style="background-image: url(<?php echo esc_url($tp_image_background)?>);">
        <?php if(!empty($tp_shap_image1)) : ?>
        <div class="shape shape-one scene"><span data-depth=".5"><img src="<?php echo esc_url($tp_shap_image1)?>" alt="<?php echo esc_attr($tp_shap_image_alt1)?>"></span></div>
        <?php endif; ?>
        <?php if(!empty($tp_shap_image2)) : ?>
        <div class="shape shape-two scene"><span data-depth=".7"><img src="<?php echo esc_url($tp_shap_image2)?>" alt="<?php echo esc_attr($tp_shape_image_alt2)?>"></span></div>
        <?php endif; ?>
        <?php if(!empty($tp_shap_image3)) : ?>
        <div class="shape shape-three scene"><span data-depth=".8"><img src="<?php echo esc_url($tp_shap_image3)?>" alt="<?php echo esc_attr($tp_shape_image_alt3)?>"></span></div>
        <?php endif; ?>

        <!--=== Hero Image ===-->
        <div class="hero-image">
            <?php if(!empty($tp_image)) : ?>
            <img src="<?php echo esc_url($tp_image)?>" class="wow fadeInRight" data-wow-delay=".65s" alt="<?php echo esc_attr($tp_image_alt)?>">
            <?php endif; ?>
            <?php if(!empty($tp_image2)) : ?>
            <div class="text-shape text-one wow bounceInUp"><span><img src="<?php echo esc_url($tp_image2)?>" alt="<?php echo esc_attr($tp_image_alt2)?>"></span></div>
            <?php endif; ?>
             <?php if(!empty($tp_image3)) : ?>
            <div class="text-shape text-two wow bounceInRight"><span><img src="<?php echo esc_url($tp_image3)?>" alt="<?php echo esc_attr($tp_image_alt3)?>"></span></div>
            <?php endif; ?>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <!--=== Hero Content ===-->
                    <div class="hero-content">
                        <?php if ( !empty($settings['tp_banner_sub_title']) ) : ?>

                        <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                        <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                        <span class="pf-el-head-icon">
                            <?php tp_render_icon($settings, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                        </span>
                        <?php endif; ?>
                        <?php elseif( $settings['tp_box_icon_type'] == 'image' ) : ?>
                        <?php if (!empty($settings['tp_box_icon_image']['url'])): ?>
                        <span class="pf-el-head-icon">
                            <img src="<?php echo $settings['tp_box_icon_image']['url']; ?>"
                                alt="<?php echo get_post_meta(attachment_url_to_postid($settings['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                        </span>
                        <?php endif; ?>
                        <?php else : ?>
                        <?php if (!empty($settings['tp_box_icon_svg'])): ?>
                        <span class="pf-el-head-icon">
                            <?php echo $settings['tp_box_icon_svg']; ?>
                        </span>
                        <?php endif; ?>
                        <?php endif; ?>


                        <span class="tag-line wow fadeInUp pf-el-subtitle" data-wow-delay=".4s"><?php echo pf_kses( $settings['tp_banner_sub_title'] ); ?></span>
                        <?php endif; ?>
                        <?php
                        if ( !empty($settings['tp_banner_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_banner_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_banner_title' ] )
                            );
                        endif;
                        ?>
                        <?php if ( !empty($settings['tp_banner_description']) ) : ?>
                        <p class="wow fadeInDown pf-el-content" data-wow-delay=".6s"><?php echo pf_kses( $settings['tp_banner_description'] ); ?></p>
                        <?php endif; ?>

                        <?php if ( !empty($settings['tp_banner_btn_text']) ) : ?>
                            <div class="hero-button wow fadeInDown" data-wow-delay=".7s">
                                <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_banner_btn_text']); ?></a>
                            </div>
                        <?php endif; ?>


                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Hero Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-4' ) : 

    // Link
    if ('2' == $settings['tp_banner_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_banner_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_banner_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_banner_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
        }
    } 
    $this->add_render_attribute('title_args', 'class', 'wow fadeInDown pf-el-title');
    $this->add_render_attribute('title_args', 'data-wow-delay', '.6s');


        // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image2']['url']) ) {
        $tp_image2 = !empty($settings['tp_image2']['id']) ? wp_get_attachment_image_url( $settings['tp_image2']['id'], $settings['tp_image_size_size']) : $settings['tp_image2']['url'];
        $tp_image_alt2 = get_post_meta($settings["tp_image2"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image3']['url']) ) {
        $tp_image3 = !empty($settings['tp_image3']['id']) ? wp_get_attachment_image_url( $settings['tp_image3']['id'], $settings['tp_image_size_size']) : $settings['tp_image3']['url'];
        $tp_image_alt3 = get_post_meta($settings["tp_image3"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image4']['url']) ) {
        $tp_image4 = !empty($settings['tp_image4']['id']) ? wp_get_attachment_image_url( $settings['tp_image4']['id'], $settings['tp_image_size_size']) : $settings['tp_image4']['url'];
        $tp_image_alt4 = get_post_meta($settings["tp_image4"]["id"], "_wp_attachment_image_alt", true);
    }
    // Bg
    if ( !empty($settings['tp_image_background']['url']) ) {
        $tp_image_background = !empty($settings['tp_image_background']['id']) ? wp_get_attachment_image_url( $settings['tp_image_background']['id'], $settings['tp_image_size_size']) : $settings['tp_image_background']['url'];
        $tp_image_background_alt = get_post_meta($settings["tp_image_background"]["id"], "_wp_attachment_image_alt", true);
    }

?>

<!--====== Start Hero Section ======-->
<section class="hero-section ele-section">
    <!--=== Hero Wrapper ===-->
    <div class="hero-wrapper-three bg_cover" style="background-image: url(<?php echo esc_url($tp_image_background)?>);">
        <?php if(!empty($tp_image2)) : ?>
        <div class="shape shape-one scene"><span data-depth=".5"><img src="<?php echo esc_url($tp_image2)?>" alt="<?php echo esc_attr($tp_image_alt2)?>"></span></div>
        <?php endif; ?>
        <?php if(!empty($tp_image4)) : ?>
        <div class="shape shape-two scene"><span data-depth=".7"><img src="<?php echo esc_url($tp_image4)?>" alt="<?php echo esc_attr($tp_image_alt4)?>"></span></div>
        <?php endif; ?>
        <?php if(!empty($tp_image3)) : ?>
        <div class="shape shape-three "><span ><img src="<?php echo esc_url($tp_image3)?>" alt="<?php echo esc_attr($tp_image_alt3)?>"></span></div>
        <?php endif; ?>
        <!--=== Hero Image ===-->
        <?php if(!empty($tp_image)) : ?>
        <div class="hero-image wow fadeInRight"data-wow-delay=".5s">
            <img src="<?php echo esc_url($tp_image)?>" alt="<?php echo esc_attr($tp_image_alt)?>">
        </div>
        <?php endif; ?>
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!--=== Hero Content ===-->
                    <div class="hero-content">
                        <?php if ( !empty($settings['tp_banner_sub_title']) ) : ?>

                        <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                        <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                        <span class="pf-el-head-icon">
                            <?php tp_render_icon($settings, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                        </span>
                        <?php endif; ?>
                        <?php elseif( $settings['tp_box_icon_type'] == 'image' ) : ?>
                        <?php if (!empty($settings['tp_box_icon_image']['url'])): ?>
                        <span class="pf-el-head-icon">
                            <img src="<?php echo $settings['tp_box_icon_image']['url']; ?>"
                                alt="<?php echo get_post_meta(attachment_url_to_postid($settings['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                        </span>
                        <?php endif; ?>
                        <?php else : ?>
                        <?php if (!empty($settings['tp_box_icon_svg'])): ?>
                        <span class="pf-el-head-icon">
                            <?php echo $settings['tp_box_icon_svg']; ?>
                        </span>
                        <?php endif; ?>
                        <?php endif; ?>

                        <span class="wow fadeInDown pf-el-subtitle"><?php echo pf_kses( $settings['tp_banner_sub_title'] ); ?></span>
                        <?php endif; ?>

                        <?php
                        if ( !empty($settings['tp_banner_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_banner_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_banner_title' ] )
                            );
                        endif;
                        ?>
                        <?php if ( !empty($settings['tp_banner_description']) ) : ?>
                        <p class="wow fadeInDown pf-el-content" data-wow-delay=".6s"><?php echo pf_kses( $settings['tp_banner_description'] ); ?></p>
                        <?php endif; ?>

                        <div class="hero-button wow fadeInDown" data-wow-delay=".7s">
                            <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_banner_btn_text']); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Hero Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-5' ) : 

    // Link
    if ('2' == $settings['tp_banner_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_banner_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_banner_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_banner_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
        }
    } 
    $this->add_render_attribute('title_args', 'class', 'wow fadeInUp pf-el-title');
    $this->add_render_attribute('title_args', 'data-wow-delay', '.6s');


        // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image1']['url']) ) {
        $tp_shap_image1 = !empty($settings['tp_shap_image1']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image1']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image1']['url'];
        $tp_shap_image1_alt = get_post_meta($settings["tp_shap_image1"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image2']['url']) ) {
        $tp_shap_image2 = !empty($settings['tp_shap_image2']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image2']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image2']['url'];
        $tp_shap_image2_alt = get_post_meta($settings["tp_shap_image2"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image3']['url']) ) {
        $tp_shap_image3 = !empty($settings['tp_shap_image3']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image3']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image3']['url'];
        $tp_shap_image3_alt = get_post_meta($settings["tp_shap_image3"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image4']['url']) ) {
        $tp_shap_image4 = !empty($settings['tp_shap_image4']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image4']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image4']['url'];
        $tp_shap_image4_alt = get_post_meta($settings["tp_shap_image4"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_shap_image5']['url']) ) {
        $tp_shap_image5 = !empty($settings['tp_shap_image5']['id']) ? wp_get_attachment_image_url( $settings['tp_shap_image5']['id'], $settings['shape_image_size1_size']) : $settings['tp_shap_image5']['url'];
        $tp_shap_image5_alt = get_post_meta($settings["tp_shap_image5"]["id"], "_wp_attachment_image_alt", true);
    }

        // Bg
    if ( !empty($settings['tp_image_background']['url']) ) {
        $tp_image_background = !empty($settings['tp_image_background']['id']) ? wp_get_attachment_image_url( $settings['tp_image_background']['id'], $settings['tp_image_size_size']) : $settings['tp_image_background']['url'];
        $tp_image_background_alt = get_post_meta($settings["tp_image_background"]["id"], "_wp_attachment_image_alt", true);
    }

?>
<!--====== Start Hero Section ======-->
<section class="hero-section ele-section">
    <div class="hero-wrapper bg_cover" style="background-image: url(<?php echo esc_url($tp_image_background)?>);">
        <?php if(!empty($tp_image)) : ?>
        <div class="image-one scene"><span data-depth=".3"><img src="<?php echo esc_url($tp_image)?>" alt="<?php echo esc_attr($tp_image_alt)?>"></span></div>
        <?php endif; ?>
        <?php if(!empty($tp_shap_image1)) : ?>
        <div class="shape shape-one scene"><span data-depth=".5"><img src="<?php echo esc_url($tp_shap_image1)?>" alt="<?php echo esc_attr($tp_shap_image1_alt)?>"></span></div>
        <?php endif; ?>
        <?php if(!empty($tp_shap_image2)) : ?>
        <div class="shape shape-two scene"><span data-depth=".7"><img src="<?php echo esc_url($tp_shap_image2)?>" alt="<?php echo esc_attr($tp_shap_image2_alt)?>"></span></div>
        <?php endif; ?>
        <?php if(!empty($tp_shap_image3)) : ?>
        <div class="shape shape-three scene"><span data-depth=".8"><img src="<?php echo esc_url($tp_shap_image3)?>" alt="<?php echo esc_attr($tp_shap_image3_alt)?>"></span></div>
        <?php endif;?>
        <?php if(!empty($tp_shap_image4)) : ?>
        <div class="shape shape-four scene"><span data-depth=".9"><img src="<?php echo esc_url($tp_shap_image4)?>" alt="<?php echo esc_attr($tp_shap_image4_alt)?>"></span></div>
        <?php endif; ?>
        <?php if(!empty($tp_shap_image5)) : ?>
        <div class="shape shape-five scene"><span data-depth=".4"><img src="<?php echo esc_url($tp_shap_image5)?>" alt="<?php echo esc_attr($tp_shap_image5_alt)?>"></span></div>
        <?php endif; ?>
        <div class="container">
            <div class="row">
                <div class="col-xl-8">
                    <div class="hero-content">
                        <?php if ( !empty($settings['tp_banner_sub_title']) ) : ?>
                        <span class="tag-line wow fadeInDown pf-el-subtitle" data-wow-delay=".5s">
                            
                         <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                        <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                        <span class="pf-el-head-icon">
                            <?php tp_render_icon($settings, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                        </span>
                        <?php endif; ?>
                        <?php elseif( $settings['tp_box_icon_type'] == 'image' ) : ?>
                        <?php if (!empty($settings['tp_box_icon_image']['url'])): ?>
                        <span class="pf-el-head-icon">
                            <img src="<?php echo $settings['tp_box_icon_image']['url']; ?>"
                                alt="<?php echo get_post_meta(attachment_url_to_postid($settings['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                        </span>
                        <?php endif; ?>
                        <?php else : ?>
                        <?php if (!empty($settings['tp_box_icon_svg'])): ?>
                        <span class="pf-el-head-icon">
                            <?php echo $settings['tp_box_icon_svg']; ?>
                        </span>
                        <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php echo pf_kses( $settings['tp_banner_sub_title'] ); ?></span>
                        <?php endif; ?>
                        
                        <?php
                        if ( !empty($settings['tp_banner_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_banner_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_banner_title' ] )
                            );
                        endif;
                        ?>
                        
                        <?php if ( !empty($settings['tp_banner_description']) ) : ?>
                        <p class="wow fadeInDown pf-el-content" data-wow-delay=".7s"><?php echo pf_kses( $settings['tp_banner_description'] ); ?></p>
                        <?php endif; ?>
                        
                        <?php if(!empty($settings['tp_banner_btn_text'])) : ?>
                        <div class="hero-button wow fadeInUp"data-wow-delay=".75s">
                            <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_banner_btn_text']); ?></a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Hero Section ======-->

<?php else :

    // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image2']['url']) ) {
        $tp_image2 = !empty($settings['tp_image2']['id']) ? wp_get_attachment_image_url( $settings['tp_image2']['id'], $settings['tp_image_size_size']) : $settings['tp_image2']['url'];
        $tp_image_alt2 = get_post_meta($settings["tp_image2"]["id"], "_wp_attachment_image_alt", true);
    }

   
    // Bg
    if ( !empty($settings['tp_image_background']['url']) ) {
        $tp_image_background = !empty($settings['tp_image_background']['id']) ? wp_get_attachment_image_url( $settings['tp_image_background']['id'], 'full') : $settings['tp_image_background']['url'];
        $tp_image_background_alt = get_post_meta($settings["tp_image_background"]["id"], "_wp_attachment_image_alt", true);
    }

    // Link
    if ('2' == $settings['tp_banner_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_banner_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_banner_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_banner_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
        }
    } 

    $this->add_render_attribute('title_args', 'class', 'wow fadeInUp pf-el-title');
    $this->add_render_attribute('title_args', 'data-wow-delay', '.6s');
?>

<!--====== Start Hero Section ======-->
<section class="hero-section ele-section">
    <div class="hero-wrapper-four">
        <div class="hero-bg bg_cover" style="background-image: url(<?php echo esc_url($tp_image_background)?>);"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6 order-2 order-xl-1">
                    <!--=== Hero Content ===-->
                    <div class="hero-content">
                        <?php if ( !empty($settings['tp_banner_sub_title']) ) : ?>

                        <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                        <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                        <span class="pf-el-head-icon">
                            <?php tp_render_icon($settings, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                        </span>
                        <?php endif; ?>
                        <?php elseif( $settings['tp_box_icon_type'] == 'image' ) : ?>
                        <?php if (!empty($settings['tp_box_icon_image']['url'])): ?>
                        <span class="pf-el-head-icon">
                            <img src="<?php echo $settings['tp_box_icon_image']['url']; ?>"
                                alt="<?php echo get_post_meta(attachment_url_to_postid($settings['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                        </span>
                        <?php endif; ?>
                        <?php else : ?>
                        <?php if (!empty($settings['tp_box_icon_svg'])): ?>
                        <span class="pf-el-head-icon">
                            <?php echo $settings['tp_box_icon_svg']; ?>
                        </span>
                        <?php endif; ?>
                        <?php endif; ?>

                        <span class="tag-line wow fadeInDown pf-el-subtitle" data-wow-delay=".5s"><?php echo pf_kses( $settings['tp_banner_sub_title'] ); ?></span>
                        <?php endif; ?>
                        <?php
                        if ( !empty($settings['tp_banner_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_banner_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_banner_title' ] )
                            );
                        endif;
                        ?>
                        <?php if ( !empty($settings['tp_banner_description']) ) : ?>
                        <p class="wow fadeInDown pf-el-content" data-wow-delay=".7s"><?php echo pf_kses( $settings['tp_banner_description'] ); ?></p>
                        <?php endif; ?>
                        <?php if ( !empty($settings['tp_banner_btn_text']) ) : ?>
                        <div class="hero-button wow fadeInUp" data-wow-delay=".75s">
                            <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_banner_btn_text']); ?></a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-xl-6 order-1 order-xl-2">
                    <!--=== Hero Image ===-->
                    <div class="hero-image text-center text-xl-end">
                        <?php if(!empty($tp_image)) : ?>
                        <div class="shape wow bounceInUp"><span><img src="<?php echo esc_url($tp_image)?>" alt="<?php echo esc_attr($tp_image_alt)?>"></span></div>
                        <?php endif; ?>
                        <?php if(!empty($tp_image2)) : ?>
                        <img class="hero-img wow fadeInRight" data-wow-delay=".9s" src="<?php echo esc_url($tp_image2)?>" alt="<?php echo esc_attr($tp_image_alt2)?>">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Hero Section ======-->

<?php endif;
        
	}

}

$widgets_manager->register( new TP_Hero_Banner() );