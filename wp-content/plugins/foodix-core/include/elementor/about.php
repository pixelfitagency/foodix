<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;
use \Elementor\Control_Media;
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
class TP_About extends Widget_Base {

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
		return 'about';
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
		return __( 'About', 'foodix' );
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


        // Features Sections
        $this->start_controls_section(
        'about_section_title',
            [
                'label' => esc_html__( 'Section Title', 'foodix' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'tp_design_style' => ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']
                ]
            ]
        );
        $this->add_control(
            'about_sub_title',
            [
                'label' => esc_html__('Sub Title', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'About Our Industry',
                'placeholder' => esc_html__('Type Before Heading Text', 'foodix'),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'tp_box_icon_type',
            [
                'label' => esc_html__('Select Icon Type', 'foodix'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'Icon',
                'options' => [
                    'image' => esc_html__('Image', 'foodix'),
                    'icon' => esc_html__('Icon', 'foodix'),
                    'svg' => esc_html__('SVG', 'foodix'),
                ],
                'condition' => [
                    'tp_design_style' => ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']
                ]
            ]
        );
        $this->add_control(
            'tp_box_icon_svg',
            [
                'show_label' => false,
                'type' => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'placeholder' => esc_html__('SVG Code Here', 'foodix'),
                'condition' => [
                    'tp_box_icon_type' => 'svg',
                    'tp_design_style' => ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']
                ]
            ]
        );

        $this->add_control(
            'tp_box_icon_image',
            [
                'label' => esc_html__('Upload Icon Image', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_box_icon_type' => 'image',
                    'tp_design_style' => ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']
                ]
            ]
        );

        if (tp_is_elementor_version('<', '2.6.0')) {
            $this->add_control(
                'tp_box_icon',
                [
                    'show_label' => false,
                    'type' => Controls_Manager::ICON,
                    'label_block' => true,
                    'default' => 'fa fa-star',
                    'condition' => [
                        'tp_box_icon_type' => 'icon',
                        'tp_design_style' => ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']
                    ]
                ]
            );
        } else {
        $this->add_control(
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
                        'tp_design_style' => ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']
                    ]
                ]
            );
        }
        $this->add_control(
            'tp_about_title',
            [
                'label' => esc_html__('Title', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Pioneering Innovations in the Global Agriculture', 'foodix'),
                'placeholder' => esc_html__('Type Heading Text', 'foodix'),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'tp_about_title_tag',
            [
                'label' => esc_html__('Title HTML Tag', 'foodix'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'h1' => [
                        'title' => esc_html__('H1', 'foodix'),
                        'icon' => 'eicon-editor-h1'
                    ],
                    'h2' => [
                        'title' => esc_html__('H2', 'foodix'),
                        'icon' => 'eicon-editor-h2'
                    ],
                    'h3' => [
                        'title' => esc_html__('H3', 'foodix'),
                        'icon' => 'eicon-editor-h3'
                    ],
                    'h4' => [
                        'title' => esc_html__('H4', 'foodix'),
                        'icon' => 'eicon-editor-h4'
                    ],
                    'h5' => [
                        'title' => esc_html__('H5', 'foodix'),
                        'icon' => 'eicon-editor-h5'
                    ],
                    'h6' => [
                        'title' => esc_html__('H6', 'foodix'),
                        'icon' => 'eicon-editor-h6'
                    ]
                ],
                'default' => 'h2',
                'toggle' => false,
            ]
        );
        $this->add_control(
            'about_title_des',
                [
                'label'   => esc_html__( 'Description', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => esc_html__( 'Discover sustainable farming methods and technology innovations that boost productivity while protecting the environment for a healthier.', 'foodix' ),
                'label_block' => true,
                'condition' => [
                    'tp_design_style' => ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']
                ]
                ]
        );
        $this->end_controls_section();
        // Features Sections
        $this->start_controls_section(
        'about_features_list_sec',
            [
                'label' => esc_html__( 'Features List', 'foodix' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'tp_design_style' => ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']
                ]
            ]
        );

        $this->add_control(
            'tp_light_switcher',
            [
                'label' => esc_html__( 'Light Version', 'foodix' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'foodix' ),
                'label_off' => esc_html__( 'No', 'foodix' ),
                'return_value' => 'yes',
                'default' => '0',
                'separator' => 'before',
                'condition' => [
                    'tp_design_style' => 'layout-1',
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
                    'style_4' => __( 'Style 4', 'foodix' ),
                    'style_5' => __( 'Style 5', 'foodix' ),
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
                    'repeater_condition' => ['style_1', 'style_2', 'style_3','style_4','style_5']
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
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_4','style_5']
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
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_4','style_5']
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
                        'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_4','style_5']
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
                        'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_4','style_5']
                    ]
                ]
            );
        }
        
        $repeater->add_control(
        'about_features_title',
            [
            'label'   => esc_html__( 'About List Title', 'foodix' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => esc_html__( 'See the action in live', 'foodix' ),
            'label_block' => true,
            'condition' => [
                'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_4','style_5']
            ]
            ]
        );
        
        $repeater->add_control(
        'about_features_des',
            [
            'label'   => esc_html__( 'Description', 'foodix' ),
            'type'        => \Elementor\Controls_Manager::TEXTAREA,
            'default'     => esc_html__( 'Understand how your keyword/group is ranking specific cases.', 'foodix' ),
            'label_block' => true,
            'condition' => [
                'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_4','style_5']
            ]
            ]
        );
        
        $this->add_control(
            'about_features_list',
            [
            'label'       => esc_html__( 'About List', 'foodix' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [
                'about_features_title'   => esc_html__( '100% Quality Product', 'foodix' ),
                ],
                [
                'about_features_title'   => esc_html__( 'Get Professional Advice', 'foodix' ),
                ],
            ],
            'title_field' => '{{{ about_features_title }}}',
            ]
        );
        
        $this->end_controls_section();

        // Arogress Sections
        $this->start_controls_section(
        'about_progress_list_sec',
            [
                'label' => esc_html__( 'Progress List', 'foodix' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'tp_design_style' =>  'layout-4'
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
                    'style_4' => __( 'Style 4', 'foodix' ),
                ],
                'default' => 'style_1',
                'frontend_available' => true,
                'style_transfer' => true,
            ]
        );
        $repeater->add_control(
        'about_progress_title',
            [
            'label'   => esc_html__( 'About Progress Text', 'foodix' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => esc_html__( 'Agriculture', 'foodix' ),
            'label_block' => true,
            ]
        );
        $repeater->add_control(
        'about_progress_number',
            [
            'label'   => esc_html__( 'About Progress Number', 'foodix' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => esc_html__( '100', 'foodix' ),
            'label_block' => true,
            ]
        );
        $repeater->add_control(
        'about_progress_symble',
            [
            'label'   => esc_html__( 'About Progress Symble', 'foodix' ),
            'type'        => \Elementor\Controls_Manager::TEXT,
            'default'     => esc_html__( '+', 'foodix' ),
            'label_block' => true,
            'condition' => [
                    'repeater_condition' => 'style_4'
                ]
            ]
        );
        $repeater->add_control(
            'box_text_color',
            [
                'label' => esc_html__('Color', 'your-textdomain'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#fff',
                'condition' => [
                    'repeater_condition' => 'style_4'
                ]
            ]
        );
        $repeater->add_control(
            'box_bg_color',
            [
                'label' => esc_html__('Background Color', 'your-textdomain'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#f5f5f5',
                'condition' => [
                    'repeater_condition' => 'style_4'
                ]
            ]
        );
        
        $this->add_control(
            'about_progress_list',
            [
            'label'       => esc_html__( 'Progress List', 'foodix' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [
                'about_progress_title'   => esc_html__( 'Agriculture', 'foodix' ),
                ],
                [
                'about_progress_title'   => esc_html__( 'Organic', 'foodix' ),
                ],
            ],
            'title_field' => '{{{ about_progress_title }}}',
            ]
        );
        $this->end_controls_section();


        
        $this->tp_button_render('about', 'Button', ['layout-1', 'layout-2', 'layout-3', 'layout-5']);  

       

        // _tp_image
		$this->start_controls_section(
            '_tp_image',
            [
                'label' => esc_html__('Thumbnail', 'foodix'),
            ]
        );

        $this->add_control(
            'tp_image',
            [
                'label' => esc_html__( 'Choose Image One', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );
        $this->add_control(
            'tp_image_shape',
            [
                'label' => esc_html__( 'Choose Image Two', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => ['layout-2','layout-3','layout-5'],
                ]
            ]
        );
        $this->add_control(
            'tp_image_3',
            [
                'label' => esc_html__( 'Choose Image Three', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => ['layout-3','layout-5']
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

        // Why Choose US Info
		$this->start_controls_section(
            '_tp_choose_info',
            [
                'label' => esc_html__('Why Choose US Right Info', 'foodix'),
                'condition' => [
                    'tp_design_style' => 'layout-2',
                ]
            ]
        );
        $this->add_control(
            'tp_choose_discount_text',
            [
                'label'   => esc_html__( 'Discount Text', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__( '50% Discount', 'foodix' ),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'tp_choose_Delicious_text',
            [
                'label'   => esc_html__( 'Delicious Text', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__( 'Delicious', 'foodix' ),
                'label_block' => true,
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'shape_of_of',
            [
                'label' => esc_html__('Shape On Of', 'foodix'),
                'condition' => [
                    'tp_design_style' => 'layout-5',
                ]
            ]
        );
        $this->add_control(
            'shape_switch',
            [
                'label' => esc_html__( 'ON OF', 'foodix' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'foodix' ),
                'label_off' => esc_html__( 'No', 'foodix' ),
                'return_value' => 'yes',
                'default' => '0',
                'separator' => 'before',
                
            ]
        );
        $this->end_controls_section();


       
        

	}

    // style_tab_content
    protected function style_tab_content(){
        $this->tp_section_style_controls('about_section', 'Section - Style', '.pf-el-section');
        $this->tp_icon_style('rep_avatar_stylet', 'CTA Icon/Image/SVG', '.pf-el-rep-icont', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);


        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);
        $this->tp_link_controls_style('section_btn', 'Section - Button', '.pf-el-btn', ['layout-1', 'layout-2','layout-3', 'layout-5']);

        # repeater 

        $this->tp_basic_style_controls('rep_title_style', 'Repeater Features Title', '.pf-el-rep-title', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);
        $this->tp_basic_style_controls('rep_des_style', 'Repeater Features Description', '.pf-el-rep-des', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);

        $this->tp_icon_style('rep_avatar_style', 'CTA Icon/Image/SVG', '.pf-el-rep-icon', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);
        $this->tp_basic_style_controls('section_info_title', 'Section - Discount', '.pf-el-discount', 'layout-2');
        $this->tp_basic_style_controls('section_info_Delicious', 'Section - Delicious', '.pf-el-Delicious', 'layout-2');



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
    // thumbnail
    if ( !empty($settings['tp_image_shape']['url']) ) {
        $tp_image_shape = !empty($settings['tp_image_shape']['id']) ? wp_get_attachment_image_url( $settings['tp_image_shape']['id'], $settings['tp_image_size_size']) : $settings['tp_image_shape']['url'];
        $tp_image_shape_alt = get_post_meta($settings["tp_image_shape"]["id"], "_wp_attachment_image_alt", true);
    }


    $this->add_render_attribute('title_args', 'class', ' pf-el-title');


        // Link
    if ('2' == $settings['tp_about_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_about_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_about_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_about_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
        }
    }
?>

<!--====== Start Why Choose Section ======-->
<section class="why-choose-section pb-80 home-four pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <!--=== Section Image Box ===-->
                <div class="section-image-box style-three wow fadeInRight">
                    <?php if(!empty($settings['tp_choose_discount_text'])) : ?>
                    <div class="discount-item">
                        <div class="discount-inner bg_cover" style="background-image: url(<?php echo esc_url($tp_image_shape)?>);">
                            <h2 class="pf-el-discount"><?php echo pf_kses($settings['tp_choose_discount_text'])?></h2>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if(!empty($tp_image)) : ?>
                        <img src="<?php echo esc_url($tp_image) ?>" alt="<?php echo esc_attr($tp_image_alt)?>">
                    <?php endif; ?>
                    <?php if(!empty($settings['tp_choose_Delicious_text'])) : ?>
                    <div class="fill-text pf-el-Delicious"><?php echo pf_kses($settings['tp_choose_Delicious_text'])?></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6">
                <!--=== Section Content Box ===-->
                <div class="section-content-box mb-50">
                    <!--=== Section Title ===-->
                    <div class="section-title wow fadeInDown">

                        <?php if(!empty($settings['about_sub_title'])) : ?>
                        <span class="sub-title pf-el-subtitle">
                        <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                        <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                        <span class="pf-el-title-icon">
                            <?php tp_render_icon($settings, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                        </span>
                        <?php endif; ?>
                        <?php elseif( $settings['tp_box_icon_type'] == 'image' ) : ?>
                        <?php if (!empty($settings['tp_box_icon_image']['url'])): ?>
                        <span class="pf-el-title-icon">
                            <img src="<?php echo $settings['tp_box_icon_image']['url']; ?>"
                                alt="<?php echo get_post_meta(attachment_url_to_postid($settings['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                        </span>
                        <?php endif; ?>
                        <?php else : ?>
                        <?php if (!empty($settings['tp_box_icon_svg'])): ?>
                        <span class="pf-el-title-icon">
                            <?php echo $settings['tp_box_icon_svg']; ?>
                        </span>
                        <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php echo pf_kses($settings['about_sub_title'])?></span>
                        <?php endif; ?>

                        <?php 
                            if ( !empty($settings['tp_about_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_about_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_about_title' ] )
                                );
                            endif;
                        ?>

                    </div>
                    <?php if(!empty($settings['about_title_des'])) : ?>
                    <p class=" pf-el-content wow fadeInUp"><?php echo pf_kses($settings['about_title_des'])?></p>
                    <?php endif; ?>
                    
                    
                    <div class="row">
                        <?php foreach ($settings['about_features_list'] as $item) : ?>
                        <div class="col-xl-6 col-lg-12 col-sm-6">
                            <!--=== Iconic Box ===-->
                            <div class="iconic-box style-five mb-30 wow fadeInDown">
                                <div class="icon pf-el-rep-icon">
                                    <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                                    <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                                    <i class="pf-el-rep-icon">
                                        <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                    </i>
                                    <?php endif; ?>
                                    <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                                    <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                    <i class="pf-el-rep-icon">
                                        <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                            alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                    </i>
                                    <?php endif; ?>
                                    <?php else : ?>
                                    <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                    <i class="pf-el-rep-icon">
                                        <?php echo $item['tp_box_icon_svg']; ?>
                                    </i>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                                <div class="content">
                                    <?php if(!empty($item['about_features_title'])) : ?>
                                    <h3 class="pf-el-rep-title title"><?php echo pf_kses($item['about_features_title'])?></h3>
                                    <?php endif; ?>
                                    <?php if(!empty($item['about_features_des'])) : ?>
                                    <p class="pf-el-rep-des"><?php echo pf_kses($item['about_features_des'])?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach;?>
                    </div>
                    <div class="about-button wow fadeInUp">
                        <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_about_btn_text']); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Banner Section ======-->


<?php elseif ( $settings['tp_design_style']  == 'layout-3' ) : 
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

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');


    // Link
    if ('2' == $settings['tp_about_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_about_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_about_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_about_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
        }
    }


        // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }
    // thumbnail
    if ( !empty($settings['tp_image_shape']['url']) ) {
        $tp_image_shape = !empty($settings['tp_image_shape']['id']) ? wp_get_attachment_image_url( $settings['tp_image_shape']['id'], $settings['tp_image_size_size']) : $settings['tp_image_shape']['url'];
        $tp_image_shape_alt = get_post_meta($settings["tp_image_shape"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image_3']['url']) ) {
        $tp_image_3 = !empty($settings['tp_image_3']['id']) ? wp_get_attachment_image_url( $settings['tp_image_3']['id'], $settings['tp_image_size_size']) : $settings['tp_image_3']['url'];
        $tp_image_3_alt = get_post_meta($settings["tp_image_3"]["id"], "_wp_attachment_image_alt", true);
    }

?>

<!--====== Start About Section ======-->
<section class="about-section pt-130 pb-80 gray-bg">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <!--=== Section Content Box ===-->
                <div class="section-content-box mb-50">
                    <div class="section-title mb-35 wow fadeInDown">
                        <?php if(!empty($settings['about_sub_title'])) : ?>
                        <span class="sub-title pf-el-subtitle">
                            
                        <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                        <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                        <span class="pf-el-rep-icont">
                            <?php tp_render_icon($settings, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                        </span>
                        <?php endif; ?>
                        <?php elseif( $settings['tp_box_icon_type'] == 'image' ) : ?>
                        <?php if (!empty($settings['tp_box_icon_image']['url'])): ?>
                        <i class="pf-el-rep-icont">
                            <img src="<?php echo $settings['tp_box_icon_image']['url']; ?>"
                                alt="<?php echo get_post_meta(attachment_url_to_postid($settings['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                        </i>
                        <?php endif; ?>
                        <?php else : ?>
                        <?php if (!empty($settings['tp_box_icon_svg'])): ?>
                        <i class="pf-el-rep-icont">
                            <?php echo $settings['tp_box_icon_svg']; ?>
                        </i>
                        <?php endif; ?>
                        <?php endif; ?>


                        <?php echo pf_kses($settings['about_sub_title'])?></span>
                        <?php endif; ?>
                        <?php 
                        if ( !empty($settings['tp_about_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_about_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_about_title' ] )
                            );
                        endif;
                        ?>
                    <?php if(!empty($settings['about_title_des'])) : ?>
                    <p class="wow fadeInUp pf-el-content"><?php echo pf_kses($settings['about_title_des'])?></p>
                    <?php endif; ?>
                    </div>
                    <div class="row">
                         <?php foreach ($settings['about_features_list'] as $item) : ?>
                        <div class="col-sm-6">
                            <!--=== Iconic Box ===-->
                            <div class="iconic-box style-three mb-30 wow fadeInUp">
                                <div class="icon pf-el-rep-icon">
                                <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                                <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                                <i class="pf-el-rep-icon">
                                    <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                </i>
                                <?php endif; ?>
                                <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                                <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                <i class="pf-el-rep-icon">
                                    <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                        alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                </i>
                                <?php endif; ?>
                                <?php else : ?>
                                <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                <i class="pf-el-rep-icon">
                                    <?php echo $item['tp_box_icon_svg']; ?>
                                </i>
                                <?php endif; ?>
                                <?php endif; ?>
                                </div>
                                <div class="content">
                                    <?php if(!empty($item['about_features_title'])) : ?>
                                    <h5 class="pf-el-rep-title"><?php echo pf_kses($item['about_features_title'])?></h5>
                                    <?php endif; ?>
                                    <?php if(!empty($item['about_features_des'])) : ?>
                                    <p class="pf-el-rep-des"><?php echo pf_kses($item['about_features_des'])?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <!--=== About Button ===-->
                    <div class="about-button wow fadeInUp">
                        <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_about_btn_text']); ?></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <!--=== About Image Box ===-->
                <div class="section-image-box style-two mb-20">
                    <div class="row">
                        <div class="col-lg-6">
                            <?php if(!empty($tp_image)) : ?>
                            <!--=== About Image ===-->
                            <div class="image-box mb-30 wow fadeInDown">
                                <img src="<?php echo esc_url($tp_image)?>" alt="<?php echo esc_attr($tp_image_alt)?>">
                            </div>
                            <?php endif; ?>
                            <?php if(!empty($tp_image_shape)) : ?>
                            <!--=== About Image ===-->
                            <div class="image-box mb-30 wow fadeInUp">
                                <img src="<?php echo esc_url($tp_image_shape)?>" alt="<?php echo esc_attr($tp_image_shape_alt)?>">
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-lg-6">
                            <?php if(!empty($tp_image_3)) : ?>
                            <!--=== About Image ===-->
                            <div class="image-box mb-30 wow fadeInRight">
                                <img src="<?php echo esc_url($tp_image_3)?>" alt="<?php echo esc_attr($tp_image_3_alt)?>">
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End About Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-4' ) : 
    // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');

?>
<!--====== Start Benefit Section ======-->
<section class="agricko-benefit-sec pt-130 pb-130 pf-el-section">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-xl-6 col-lg-10">
                <div class="benefit-image-box mb-5 mb-xl-0" data-aos="fade-up" data-aos-duration="1000" >
                    <?php if(!empty($tp_image)) : ?>
                    <img src="<?php echo esc_url($tp_image) ?>" alt="<?php echo esc_attr($tp_image_alt)?>">
                    <?php endif; ?>
                    <div class="foodix-counter-wrap">
                        <?php foreach ($settings['about_progress_list'] as $item) : ?>
                            <div class="foodix-counter-box innerpage-one bg_one text-center" style="background-color:<?php echo esc_attr($item['box_bg_color'])?>;">
                                <div class="content">
                                    <h2 class="pf-el-repprogress-symble" style="color:<?php echo esc_attr($item['box_text_color'])?>;"><span class="counter pf-el-repprogress-title"><?php echo pf_kses($item['about_progress_number'])?></span><?php echo pf_kses($item['about_progress_symble'])?></h2>
                                    <p class="pf-el-repprogress-des" style="color:<?php echo esc_attr($item['box_text_color'])?>;"><?php echo pf_kses($item['about_progress_title'])?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-8">
                <div class="foodix-content-box">
                    <div class="section-title mb-20" data-aos="fade-up" data-aos-duration="1000" >
                        <?php if(!empty($settings['about_sub_title'])) : ?>
                        <span class="sub-title pf-el-subtitle">

                                <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                                <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                                <i class="pf-el-rep-icont">
                                    <?php tp_render_icon($settings, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                </i>
                                <?php endif; ?>
                                <?php elseif( $settings['tp_box_icon_type'] == 'image' ) : ?>
                                <?php if (!empty($settings['tp_box_icon_image']['url'])): ?>
                                <i class="pf-el-rep-icont">
                                    <img src="<?php echo $settings['tp_box_icon_image']['url']; ?>"
                                        alt="<?php echo get_post_meta(attachment_url_to_postid($settings['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                </i>
                                <?php endif; ?>
                                <?php else : ?>
                                <?php if (!empty($settings['tp_box_icon_svg'])): ?>
                                <i class="pf-el-rep-icont">
                                    <?php echo $settings['tp_box_icon_svg']; ?>
                                </i>
                                <?php endif; ?>
                                <?php endif; ?>
                            
                            <?php echo pf_kses($settings['about_sub_title'])?></span>
                            <?php endif; ?>

                            <?php 
                            if ( !empty($settings['tp_about_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_about_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_about_title' ] )
                                );
                            endif;
                            ?>
                    </div>
                    
                    <?php if(!empty($settings['about_title_des'])) : ?>
                    <p class="mb-25 pf-el-content" data-aos="fade-up" data-aos-duration="1200"><?php echo pf_kses($settings['about_title_des'])?></p>
                    <?php endif; ?>

                    <div class="foodix-benefit-list">

                    <?php foreach ($settings['about_features_list'] as $item) : ?>
                        <div class="foodix-iconic-left-box-two mb-30" data-aos="fade-up" data-aos-duration="1400" >
                            <div class="icon">

                                <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                                <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                                <i class="pf-el-rep-icon">
                                    <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                </i>
                                <?php endif; ?>
                                <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                                <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                <i class="pf-el-rep-icon">
                                    <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                        alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                </i>
                                <?php endif; ?>
                                <?php else : ?>
                                <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                <i class="pf-el-rep-icon">
                                    <?php echo $item['tp_box_icon_svg']; ?>
                                </i>
                                <?php endif; ?>
                                <?php endif; ?>

                            </div>
                            <div class="content">
                                <?php if(!empty($item['about_features_title'])) : ?>
                                <h4 class="pf-el-rep-title"><?php echo pf_kses($item['about_features_title'])?></h4>
                                <?php endif; ?>
                                <?php if(!empty($item['about_features_des'])) : ?>
                                <p class="pf-el-rep-des"><?php echo pf_kses($item['about_features_des'])?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Benefit Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-5' ) : 

    // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image_shape']['url']) ) {
        $tp_image_shape = !empty($settings['tp_image_shape']['id']) ? wp_get_attachment_image_url( $settings['tp_image_shape']['id'], $settings['tp_image_size_size']) : $settings['tp_image_shape']['url'];
        $tp_image_shape_alt = get_post_meta($settings["tp_image_shape"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image_3']['url']) ) {
        $tp_image_3 = !empty($settings['tp_image_3']['id']) ? wp_get_attachment_image_url( $settings['tp_image_3']['id'], $settings['tp_image_size_size']) : $settings['tp_image_3']['url'];
        $tp_image_3_alt = get_post_meta($settings["tp_image_3"]["id"], "_wp_attachment_image_alt", true);
    }


    $this->add_render_attribute('title_args', 'class', ' pf-el-title');

    // Link
    if ('2' == $settings['tp_about_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_about_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_about_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_about_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
        }
    }
?>

<!--====== Start About Section ======-->
<section class="about-section pf-el-section">
    <!--=== About Wrapper ===-->
    <div class="about-wrapper_one p-r z-1 pt-105 pb-80">
        <?php if(!empty($settings['shape_switch'])) : ?>
        <div class="shape shape-one scene"><span data-depth=".3"><span class="circle"></span></span></div>
        <div class="shape shape-two scene"><span data-depth=".4"><span class="circle"></span></span></div>
        <?php endif; ?>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6">
                    <!--=== Section Content Box ===-->
                    <div class="section-image-box style-one mb-50">
                        <div class="image-box">
                            <?php if(!empty($tp_image)) : ?>
                            <div class="shape-element element-one scene"><span data-depth=".2"><img src="<?php echo esc_url($tp_image)?>" alt="<?php echo esc_attr($tp_image_alt)?>"></span></div>
                            <?php endif; ?>
                            <?php if(!empty($tp_image_shape)) : ?>
                            <div class="shape-element element-two scene"><span data-depth=".25"><img src="<?php echo esc_url($tp_image_shape)?>" alt="<?php echo esc_attr($tp_image_shape_alt)?>"></span></div>
                            <?php endif; ?>
                            <?php if(!empty($tp_image_3)) : ?>
                            <img src="<?php echo esc_url($tp_image_3)?>" alt="<?php echo esc_attr($tp_image_3_alt)?>">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <!--=== Content Box ===-->
                    <div class="section-content-box mb-50">
                        <!--=== Section Title ===-->
                        <div class="section-title section-title-left mb-20 wow fadeInDown">
                            <?php if(!empty($settings['about_sub_title'])) : ?>
                            <span class="sub-title pf-el-subtitle">
                                
                            <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                            <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                            <span class="pf-el-rep-icont">
                                <?php tp_render_icon($settings, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                            </span>
                            <?php endif; ?>
                            <?php elseif( $settings['tp_box_icon_type'] == 'image' ) : ?>
                            <?php if (!empty($settings['tp_box_icon_image']['url'])): ?>
                            <i class="pf-el-rep-icont">
                                <img src="<?php echo $settings['tp_box_icon_image']['url']; ?>"
                                    alt="<?php echo get_post_meta(attachment_url_to_postid($settings['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                            </i>
                            <?php endif; ?>
                            <?php else : ?>
                            <?php if (!empty($settings['tp_box_icon_svg'])): ?>
                            <i class="pf-el-rep-icont">
                                <?php echo $settings['tp_box_icon_svg']; ?>
                            </i>
                            <?php endif; ?>
                            <?php endif; ?>
                            
                            <?php echo pf_kses($settings['about_sub_title'])?></span>
                            <?php endif; ?>
                            <?php 
                            if ( !empty($settings['tp_about_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_about_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_about_title' ] )
                                );
                            endif;
                            ?>
                        </div>
                        <?php if(!empty($settings['about_title_des'])) : ?>
                        <p class="wow fadeInUp pf-el-content"><?php echo pf_kses($settings['about_title_des'])?></p>
                        <?php endif; ?>
                        <div class="row">
                            <?php foreach ($settings['about_features_list'] as $item) : ?>
                            <div class="col-md-6">
                                <!--=== Iconic Box ===-->
                                <div class="iconic-box style-one mb-30 wow fadeInUp">
                                    <div class="icon">
                                        <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                                        <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                                        <i class="pf-el-rep-icon">
                                            <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                        </i>
                                        <?php endif; ?>
                                        <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                                        <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                        <i class="pf-el-rep-icon">
                                            <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                                alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                        </i>
                                        <?php endif; ?>
                                        <?php else : ?>
                                        <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                        <i class="pf-el-rep-icon">
                                            <?php echo $item['tp_box_icon_svg']; ?>
                                        </i>
                                        <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="content">
                                       <?php if(!empty($item['about_features_title'])) : ?>
                                        <h5 class="pf-el-rep-title title"><?php echo pf_kses($item['about_features_title'])?></h5>
                                        <?php endif; ?>
                                        <?php if(!empty($item['about_features_des'])) : ?>
                                        <p class="pf-el-rep-des"><?php echo pf_kses($item['about_features_des'])?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if(!empty($settings['tp_about_btn_text'])) : ?>
                        <div class="about-button wow fadeInDown">
                            <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_about_btn_text']); ?></a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End About Section ======-->


<?php else:

    // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }



    $this->add_render_attribute('title_args', 'class', ' pf-el-title');

    // Link
    if ('2' == $settings['tp_about_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_about_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_about_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_about_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
        }
    }
?>

<!--====== Start About Section ======-->
<section class="about-section pt-90 pb-80 pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <!--=== About Image Box ===-->
                <div class="about-image-box mb-50 text-center text-xl-start wow fadeInLeft">
                    <?php if(!empty($tp_image)) : ?>
                        <img src="<?php echo esc_url($tp_image) ?>" alt="<?php echo esc_attr($tp_image_alt)?>">
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-xl-6">
                <!--=== Section Content Box ===-->
                <div class="section-content-box mb-50">
                    <!--=== Section Title ===-->
                    <div class="section-title wow fadeInDown home-one">
                        <?php if(!empty($settings['about_sub_title'])) : ?>
                        <span class="sub-title pf-el-subtitle">

                        <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                        <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                        <span class="pf-el-rep-icont">
                            <?php tp_render_icon($settings, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                        </span>
                        <?php endif; ?>
                        <?php elseif( $settings['tp_box_icon_type'] == 'image' ) : ?>
                        <?php if (!empty($settings['tp_box_icon_image']['url'])): ?>
                        <i class="pf-el-rep-icont">
                            <img src="<?php echo $settings['tp_box_icon_image']['url']; ?>"
                                alt="<?php echo get_post_meta(attachment_url_to_postid($settings['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                        </i>
                        <?php endif; ?>
                        <?php else : ?>
                        <?php if (!empty($settings['tp_box_icon_svg'])): ?>
                        <i class="pf-el-rep-icont">
                            <?php echo $settings['tp_box_icon_svg']; ?>
                        </i>
                        <?php endif; ?>
                        <?php endif; ?>

                        <?php echo pf_kses($settings['about_sub_title'])?></span>
                        <?php endif; ?>
                        <?php 
                        if ( !empty($settings['tp_about_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_about_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_about_title' ] )
                            );
                        endif;
                        ?>

                    </div>
                    <?php if(!empty($settings['about_title_des'])) : ?>
                    <p class="wow fadeInUp pf-el-content"><?php echo pf_kses($settings['about_title_des'])?></p>
                    <?php endif; ?>
                    <div class="row">
                        <?php foreach ($settings['about_features_list'] as $item) : ?>
                        <div class="col-sm-6">
                            <!--=== Iconic Box ===-->
                            <div class="iconic-box style-five mb-30 wow fadeInDown">
                                <div class="icon">

                                <!-- <img src="assets/images/icon/icon-7.svg" alt="Icon"> -->
                                <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                                <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                                <i class="pf-el-rep-icon">
                                    <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                </i>
                                <?php endif; ?>
                                <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                                <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                <i class="pf-el-rep-icon">
                                    <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                        alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                </i>
                                <?php endif; ?>
                                <?php else : ?>
                                <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                <i class="pf-el-rep-icon">
                                    <?php echo $item['tp_box_icon_svg']; ?>
                                </i>
                                <?php endif; ?>
                                <?php endif; ?>

                                </div>
                                <div class="content">
                                    <?php if(!empty($item['about_features_title'])) : ?>
                                    <h3 class="pf-el-rep-title title"><?php echo pf_kses($item['about_features_title'])?></h3>
                                    <?php endif; ?>
                                    <?php if(!empty($item['about_features_des'])) : ?>
                                    <p class="pf-el-rep-des"><?php echo pf_kses($item['about_features_des'])?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="about-button wow fadeInUp">
                        <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_about_btn_text']); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End About Section ======-->

<?php endif; 
        
	}
}

$widgets_manager->register( new TP_About() );