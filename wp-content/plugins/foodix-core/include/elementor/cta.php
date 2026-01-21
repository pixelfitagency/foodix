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

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_CTA extends Widget_Base {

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
		return 'tp-cta';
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
		return __( 'CTA', 'foodix' );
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


	// controls file 
	protected function register_controls_section(){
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
                    'layout-6' => esc_html__('Layout 6', 'foodix'),
                    'layout-7' => esc_html__('Layout 7', 'foodix'),
                    'layout-8' => esc_html__('Layout 8', 'foodix'),
                    'layout-9' => esc_html__('Layout 9', 'foodix'),
                    'layout-10' => esc_html__('Layout 10', 'foodix'),
                    'layout-11' => esc_html__('Layout 11', 'foodix'),
                    'layout-12' => esc_html__('Layout 12', 'foodix'),
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();

        // title/content
        // subscriber form
        $this->start_controls_section(
            'tp_subs_sec',
            [
                'label' => esc_html__('CTA Section', 'foodix'),
                'condition' => [
                        'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-5','layout-6','layout-7','layout-8','layout-9','layout-10','layout-11']
                    ]
            ]
        );
        
        $this->add_control(
            'choose_sub_title',
            [
                'label' => esc_html__('Sub Title', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'About Our Industry',
                'placeholder' => esc_html__('Type Before Heading Text', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-6','layout-7','layout-80','layout-9','layout-1000','layout-11']
                ]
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
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-80','layout-11']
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
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-80','layout-11']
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
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-80','layout-11']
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
                        'tp_design_style' => ['layout-1','layout-2','layout-3','layout-80','layout-11']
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
                        'tp_design_style' => ['layout-1','layout-2','layout-3','layout-80','layout-11']
                    ]
                ]
            );
        }
        $this->add_control(
            'tp_choose_title',
            [
                'label' => esc_html__('Title', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Pioneering Innovations in the Global Agriculture', 'foodix'),
                'placeholder' => esc_html__('Type Heading Text', 'foodix'),
                'label_block' => true,
                'condition' => [
                        'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-5','layout-6','layout-7','layout-8','layout-9','layout-10','layout-11']
                    ]
                
            ]
        );
        $this->add_control(
            'tp_choose_title_tag',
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
                'condition' => [
                        'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-5','layout-6','layout-7','layout-8','layout-9','layout-10','layout-11']
                    ]
            ]
        );
        $this->add_control(
            'choose_title_des',
                [
                'label'   => esc_html__( 'Description', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => esc_html__( 'Discover sustainable farming methods and technology innovations that boost productivity while protecting the environment for a healthier.', 'foodix' ),
                'label_block' => true,
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-6','layout-7','layout-80','layout-9','layout-11']
                ]
                ]
        );
        $this->add_control(
            'cta_title_short_desc',
                [
                'label'   => esc_html__( 'Short Description', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => esc_html__( 'Order Online', 'foodix' ),
                'label_block' => true,
                'condition' => [
                    'tp_design_style' => 'layout-7'
                ]
                ]
        );
        $this->add_control(
            'cta_play_link',
            [
                'label' => esc_html__( 'Play Button URL', 'foodix' ),
                'type' => \Elementor\Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
                ],
                'placeholder' => esc_html__( 'https://your-link.com', 'foodix' ),
                'show_external' => true,
                'default' => [
                    'url' => '#',
                    'is_external' => false,
                    'nofollow' => false,
                ],
                'condition' => [
                    'tp_design_style' => ['layout-4','layout-8','layout-10','layout-111']
                ]
            ]
        );
        $this->end_controls_section();

        // _tp_image
		$this->start_controls_section(
            '_tp_image',
            [
                'label' => esc_html__('Background Image', 'foodix'),
                'condition' => [
                        'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-5','layout-6','layout-7','layout-8','layout-9','layout-10','layout-11']
                ]
            ]
        );

        $this->add_control(
            'tp_image',
            [
                'label' => esc_html__( 'Choose Image Main BG', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                        'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-5','layout-6','layout-7','layout-8','layout-9','layout-10','layout-11']
                ]
                
            ]
        );
        $this->add_control(
            'tp_image1',
            [
                'label' => esc_html__( 'Choose Image One', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => ['layout-5','layout-6','layout-9'],
                ],
                
            ],
        );
        $this->add_control(
            'tp_image2',
            [
                'label' => esc_html__( 'Choose Image Two', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => ['layout-100','layout-20','layout-30','layout-40','layout-60','layout-5','layout-70','layout-80',]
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
		$this->start_controls_section(
            '_tp_button',
            [
                'label' => esc_html__('Button', 'foodix'),
                'condition' => [
                    'tp_design_style' => ['layout-2','layout-3','layout-5','layout-6','layout-7','layout-9']
                ]
            ]
        );
        // button
        $this->add_control(
            'tp_top_link_switcher',
            [
                'label' => esc_html__( 'Add About link', 'foodix' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'foodix' ),
                'label_off' => esc_html__( 'No', 'foodix' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'separator' => 'before',
                'condition' => [
                    'tp_design_style' => ['layout-5','layout-6','layout-7','layout-9']
                ]
            ]
        );
        
        $this->add_control(
        'top_btn_text',
            [
                'label'   => esc_html__( 'Button Text', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__( 'Read More', 'foodix' ),
                'label_block' => true,
                'condition' => [
                    'tp_top_link_switcher' => 'yes',
                    'tp_design_style' => ['layout-5','layout-6','layout-7','layout-9']
                ]
            ]
        );

        $this->add_control(
            'tp_top_link_type',
            [
                'label' => esc_html__( 'About Link Type', 'foodix' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    '1' => 'Custom Link',
                    '2' => 'Internal Page',
                ],
                'default' => '1',
                'condition' => [
                    'tp_top_link_switcher' => 'yes',
                    'tp_design_style' => ['layout-5','layout-6','layout-7','layout-9']
                ]
            ]
        );

        $this->add_control(
            'tp_top_link',
            [
                'label' => esc_html__( 'About Link link', 'foodix' ),
                'type' => \Elementor\Controls_Manager::URL,
                'dynamic' => [
                    'active' => true,
                ],
                'placeholder' => esc_html__( 'https://your-link.com', 'foodix' ),
                'show_external' => true,
                'default' => [
                    'url' => '#',
                    'is_external' => false,
                    'nofollow' => false,
                ],
                'condition' => [
                    'tp_top_link_type' => '1',
                    'tp_top_link_switcher' => 'yes',
                    'tp_design_style' => ['layout-5','layout-6','layout-7','layout-9']
                ]
            ]
        );
        $this->add_control(
            'tp_top_page_link',
            [
                'label' => esc_html__( 'Select About Link Page', 'foodix' ),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'label_block' => true,
                'options' => tp_get_all_pages(),
                'condition' => [
                    'tp_top_link_type' => '2',
                    'tp_top_link_switcher' => 'yes',
                    'tp_design_style' => ['layout-5','layout-6','layout-7','layout-9']
                ]
            ]
        );

        $this->add_control(
            'button_number',
            [
                'label' => esc_html__('Number', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'Number',
                'placeholder' => esc_html__('Type Your Number', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'tp_design_style' => ['layout-2','layout-3','layout-7']
                ]
            ]
        );
        $this->add_control(
            'button_number_url',
            [
                'label' => esc_html__('Number URL', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'Number',
                'placeholder' => esc_html__('Type Your Number Url', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'tp_design_style' => ['layout-2','layout-3','layout-7']
                ]
            ]
        );

        $this->end_controls_section();
        $this->start_controls_section(
        '_tp_contact_form',
            [
                'label' => esc_html__('Booking Form', 'foodix'),
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-11']
                ]
            ]
        );
        $this->add_control(
            'Booking_Form_Title',
            [
                'label' => esc_html__('Booking Form Title', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'Title',
                'placeholder' => esc_html__('Type Your Title Here', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'tp_design_style' => ['layout-2','layout-3','layout-100','layout-30','layout-300','layout-3000']
                ]
            ]
        );
        $this->add_control(
            'Booking_Form_shortcode',
            [
                'label' => esc_html__('Booking Form ShortCode', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'Form ShortCode',
                'placeholder' => esc_html__('Type Your Shortcode Here', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-11']
                ]
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            '_tp_icon_forlr',
            [
                'label' => esc_html__('Icon', 'foodix'),
                'condition' => [
                    'tp_design_style' => 'layout-30'
                ]
            ]
        );
        $this->add_control(
            'tp_box_icon_type2',
            [
                'label' => esc_html__('Select Icon Type', 'foodix'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'Icon',
                'options' => [
                    'image' => esc_html__('Image', 'foodix'),
                    'icon' => esc_html__('Icon', 'foodix'),
                    'svg' => esc_html__('SVG', 'foodix'),
                ],
                
            ]
        );
        $this->add_control(
            'tp_box_icon_svg2',
            [
                'show_label' => false,
                'type' => Controls_Manager::TEXTAREA,
                'label_block' => true,
                'placeholder' => esc_html__('SVG Code Here', 'foodix'),
                'condition' => [
                    'tp_box_icon_type2' => 'svg',
                ]
            ]
        );

        $this->add_control(
            'tp_box_icon_image2',
            [
                'label' => esc_html__('Upload Icon Image', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_box_icon_type2' => 'image',
                ]
            ]
        );

        if (tp_is_elementor_version('<', '2.6.0')) {
            $this->add_control(
                'tp_box_icon2',
                [
                    'show_label' => false,
                    'type' => Controls_Manager::ICON,
                    'label_block' => true,
                    'default' => 'fa fa-star',
                    'condition' => [
                        'tp_box_icon_type2' => 'icon',
                    ]
                ]
            );
        } else {
        $this->add_control(
            'tp_box_selected_icon2',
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
                        'tp_box_icon_type2' => 'icon',
                    ]
                ]
            );
        }
        $this->end_controls_section();
        $this->start_controls_section(
            '_tp_Countdown_forlr',
            [
                'label' => esc_html__('Countdown', 'foodix'),
                'condition' => [
                    'tp_design_style' => 'layout-5'
                ]
            ]
        );
        $this->add_control(
            'top_Year_text',
            [
                'label'   => esc_html__( 'Year', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__( '2025', 'foodix' ),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'top_month_text',
            [
                'label'   => esc_html__( 'Month', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__( '12', 'foodix' ),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'top_day_text',
            [
                'label'   => esc_html__( 'Day', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__( '22', 'foodix' ),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'top_hour_text',
            [
                'label'   => esc_html__( 'Hours', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__( '5', 'foodix' ),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'top_minute_text',
            [
                'label'   => esc_html__( 'Minute', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__( '5', 'foodix' ),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'top_second_text',
            [
                'label'   => esc_html__( 'Second', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__( '5', 'foodix' ),
                'label_block' => true,
            ]
        );
        $this->end_controls_section();
                // layout Panel
        $this->start_controls_section(
            'tp_feature_list',
            [
                'label' => esc_html__('Features List', 'foodix'),
                'condition' => [
                    'tp_design_style' => ['layout-9','layout-12']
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
                    'style_6' => __( 'Style 6', 'foodix' ),
                    'style_7' => __( 'Style 7', 'foodix' ),
                    'style_8' => __( 'Style 8', 'foodix' ),
                    'style_9' => __( 'Style 9', 'foodix' ),
                    'style_12' => __( 'Style 12', 'foodix' ),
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
                'default' => 'Icon',
                'options' => [
                    'image' => esc_html__('Image', 'foodix'),
                    'icon' => esc_html__('Icon', 'foodix'),
                    'svg' => esc_html__('SVG', 'foodix'),
                ],
                'condition' => [
                    'repeater_condition' => ['style_9','style_12']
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
                    'repeater_condition' => ['style_9','style_12']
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
                    'repeater_condition' => ['style_9','style_12']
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
                        'repeater_condition' => ['style_9','style_12']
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
                        'repeater_condition' => ['style_9','style_12']
                    ]
                ]
            );
        }
        $repeater->add_control(
            'feature_title',
                [
                'label'   => esc_html__( 'Title', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => esc_html__( 'title', 'foodix' ),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => 'style_12'
                ]
                ]
        );
        $repeater->add_control(
            'choose_rep_des',
                [
                'label'   => esc_html__( 'Description', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => esc_html__( '25 items', 'foodix' ),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_9','style_12']
                ]
                ]
        );
        $this->add_control(
            'feature_list',
            [
                'label' => esc_html__('Freature List', 'foodix'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'feature_title' => esc_html__('Title', 'foodix')
                    ],
                    [
                        'feature_title' => esc_html__('Title', 'foodix')
                    ],

                ],
                'title_field' => '{{{ feature_title }}}',
            ]
        );
        $this->end_controls_section();


	}

	// style_tab_content
	protected function style_tab_content(){
        $this->tp_section_style_controls('cta_section', 'Section Style', '.ele-section'); 
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle', ['layout-1', 'layout-2', 'layout-3', 'layout-6', 'layout-7', 'layout-9', 'layout-11']);
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title', ['layout-1', 'layout-2','layout-3', 'layout-4','layout-5', 'layout-6','layout-7', 'layout-8','layout-9', 'layout-10','layout-11']);
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content', ['layout-1', 'layout-2', 'layout-3', 'layout-6', 'layout-7', 'layout-9', 'layout-11']);
        $this->tp_basic_style_controls('section_desc_sub', 'Section - Sub Description', '.pf-el-content-sub', 'layout-7');
        $this->tp_link_controls_style('cta_btn', 'CTA Button', '.pf-el-head-btn',['layout-1', 'layout-2', 'layout-3', 'layout-5', 'layout-6', 'layout-7', 'layout-9']);
        $this->tp_link_controls_style('cta_btn_two', 'CTA Button Two', '.pf-el-head-btn_tow',['layout-1', 'layout-2', 'layout-3', 'layout-5', 'layout-6', 'layout-7']);
        $this->tp_link_controls_style('cta_icon', 'CTA Icon', '.pf-el-head-icon',['layout-4','layout-8','layout-10']);

        $this->tp_basic_style_controls('section_title_form', 'Section - Form Title', '.pf-el-title_form',['layout-2', 'layout-3']);

        // Rep
        $this->tp_icon_style('rep_cart_icon_style', 'Repeater Icon/Image/SVG', '.pf-el-rep-icon', ['layout-9','layout-12']);
        $this->tp_basic_style_controls('rep_des_style_title', 'Repeater Title', '.pf-el-rep-title', ['layout-9','layout-12']);
        $this->tp_basic_style_controls('rep_des_style', 'Repeater Description', '.pf-el-rep-des', ['layout-9','layout-12']);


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

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');

    // Link
    if ('2' == $settings['tp_top_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_top_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-head-btn');
    } else {
        if ( ! empty( $settings['tp_top_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_top_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-head-btn');
        }
    } 
    
    // shape image
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_shape_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_shape_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }
?>

<!--====== Start Booking Section ======-->
<section class="booking-section home-one">
    <div class="booking-wrapper bg_cover pt-130 " style="background-image: url(<?php echo esc_url($tp_shape_image)?>);">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!--== Section Content Box ===-->
                    <div class="section-content-box wow fadeInDown">
                        <div class="section-title text-white">
                            <?php if(!empty($settings['choose_sub_title'])) : ?>
                            <span class="sub-title pf-el-subtitle">
                                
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

                            <?php echo pf_kses($settings['choose_sub_title'])?></span>
                            <?php endif; ?>

                            <?php 
                            if ( !empty($settings['tp_choose_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_choose_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_choose_title' ] )
                                );
                            endif;
                            ?>

                        </div>
                        <div class="booking-button">
                            <?php if(!empty($settings['choose_title_des'])) : ?>
                            <p class="pf-el-content"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                            <?php endif; ?>
                            <?php if(!empty($settings['button_number'])) : ?>
                            <a href="tel:<?php echo esc_attr($settings['button_number_url'])?>" class="theme-btn style-one"><i class="far fa-phone"></i> <?php echo esc_html($settings['button_number'])?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <!--== Booking Form Box ===-->
                    <div class="booking-form-box wow fadeInUp">
                        <?php if(!empty($settings['Booking_Form_Title'])) : ?>
                        <div class="booking-title text-center mb-30">
                            <h3 class="pf-el-title_form"><?php echo esc_html($settings['Booking_Form_Title'])?></h3>
                        </div>
                        <?php endif; ?>
                        
                        <?php if(!empty($settings['Booking_Form_shortcode'])) : ?>
                        <?php echo do_shortcode($settings['Booking_Form_shortcode'])?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Booking Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-3' ) : 
    // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }


    $this->add_render_attribute('title_args', 'class', ' pf-el-title');
?>

<!--====== Start Booking Section ======-->
<section class="booking-section home-four ele-section">
    <div class="booking-wrapper-three bg_cover pt-130 pb-80" style="background-image: url(<?php echo esc_url($tp_image)?>);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!--== Section Content Box ===-->
                    <div class="section-content-box wow fadeInLeft mb-50">
                        <div class="section-title mb-50 text-white">
                            <?php if(!empty($settings['choose_sub_title'])) : ?>
                            <span class="sub-title pf-el-subtitle">
                                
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

                            
                            <?php echo pf_kses($settings['choose_sub_title'])?></span>
                            <?php endif; ?>

                            <?php 
                            if ( !empty($settings['tp_choose_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_choose_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_choose_title' ] )
                                );
                            endif;
                            ?>

                        </div>
                        <div class="happy-button">
                            <?php if(!empty($settings['choose_title_des'])) : ?>
                            <p class="pf-el-content"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                            <?php endif; ?>                            
                            <?php if(!empty($settings['button_number'])) : ?>
                            <a href="tel:<?php echo esc_attr($settings['button_number_url'])?>" class="theme-btn style-one pf-el-head-btn"><i class="far fa-phone"></i> <?php echo esc_html($settings['button_number'])?></a>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <!--== Booking Form Box ===-->
                    <div class="booking-form-box wow fadeInRight mb-50">
                         <?php if(!empty($settings['Booking_Form_Title'])) : ?>
                        <div class="booking-title text-center">
                            <h3 class="pf-el-title_form"><?php echo esc_html($settings['Booking_Form_Title'])?></h3>
                        </div>
                        <?php endif; ?>
                        <?php if(!empty($settings['Booking_Form_shortcode'])) : ?>
                        <?php echo do_shortcode($settings['Booking_Form_shortcode'])?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Booking Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-4' ) : 
    // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }

    $this->add_render_attribute('title_args', 'class', 'text-uppercase pf-el-title');
?>
 <!--====== Start Intro Section ======-->
<section class="intro-section pt-120 pb-120 ele-section">
    <div class="container">
        <!--=== Intro Bg Wrapper ===-->
        <div class="intro-wrapper_three bg_cover pt-130 pb-125" style="background-image: url(<?php echo esc_url($tp_image)?>);">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-content-box text-white text-center wow fadeInDown">
                        <div class="play-button">
                            <?php if(!empty($settings['cta_play_link']['url'])) : ?>
                            <a href="<?php echo esc_url($settings['cta_play_link']['url'])?>" class="video-popup pf-el-head-icon"><i class="fas fa-play"></i></a>
                            <?php endif; ?>
                        </div>
                        <?php 
                            if ( !empty($settings['tp_choose_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_choose_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_choose_title' ] )
                                );
                            endif;
                            ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Intro Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-5' ) : 
        // shape image
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_shape_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_shape_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image1']['url']) ) {
        $tp_shape_image1 = !empty($settings['tp_image1']['id']) ? wp_get_attachment_image_url( $settings['tp_image1']['id'], $settings['tp_image_size_size']) : $settings['tp_image1']['url'];
        $tp_shape_image_alt1 = get_post_meta($settings["tp_image1"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image2']['url']) ) {
        $tp_shape_image2 = !empty($settings['tp_image2']['id']) ? wp_get_attachment_image_url( $settings['tp_image2']['id'], $settings['tp_image_size_size']) : $settings['tp_image2']['url'];
        $tp_shape_image_alt2 = get_post_meta($settings["tp_image2"]["id"], "_wp_attachment_image_alt", true);
    }
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');


    // Link
    if ('2' == $settings['tp_top_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_top_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-head-btn');
    } else {
        if ( ! empty( $settings['tp_top_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_top_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-head-btn');
        }
    }

?>
<!--====== Start Offer Section ======-->
<section class="offer-combo-section home-one ele-section">
    <div class="offer-bg-wrapper bg_cover p-r z-1 pt-130 pb-80" style="background-image: url(<?php echo esc_attr($tp_shape_image)?>);">
        <?php if(!empty( $tp_shape_image1 )) : ?>
        <div class="shape shape-one"><span><img src="<?php echo esc_attr($tp_shape_image1)?>" alt="<?php echo esc_attr($tp_shape_image_alt1)?>"></span></div>
        <?php endif; ?>
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!--=== Section Content Box ===-->
                    <div class="section-content-box text-center text-lg-start mb-50 wow fadeInLeft">
                        <div class="section-title text-white mb-30">
                            <?php if(!empty($settings['choose_sub_title'])) : ?>
                            <span class="sub-title pf-el-subtitle">
                                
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

                            <?php echo pf_kses($settings['choose_sub_title'])?></span>
                            <?php endif; ?>

                            <?php 
                            if ( !empty($settings['tp_choose_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_choose_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_choose_title' ] )
                                );
                            endif;
                            ?>

                        </div>
                        <?php if(!empty($settings['choose_title_des'])) : ?>
                        <p class="pf-el-des mb-45 pf-el-content"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                        <?php endif; ?>
                        <!-- <div class="offer-countdown">
                            <div class="simply-countdown"></div>
                        </div> -->


                        <!-- Countdown Container -->

                        <div class="offer-countdown"
                            data-year="<?php echo esc_html($settings['top_Year_text'])?>"
                            data-month="<?php echo esc_html($settings['top_month_text'])?>"
                            data-day="<?php echo esc_html($settings['top_day_text'])?>"
                            data-hour="<?php echo esc_html($settings['top_hour_text'])?>"
                            data-minute="<?php echo esc_html($settings['top_minute_text'])?>"
                            data-second="<?php echo esc_html($settings['top_second_text'])?>">
                            <div class="simply-countdown">
                                <div class="simply-section simply-days-section">
                                    <div><span class="simply-amount"><?php echo esc_html__('00','foodix')?></span><span class="simply-word"><?php echo esc_html__('Days','foodix')?></span></div>
                                </div>
                                <div class="simply-section simply-hours-section">
                                    <div><span class="simply-amount"><?php echo esc_html__('00','foodix')?></span><span class="simply-word"><?php echo esc_html__('Hours','foodix')?></span></div>
                                </div>
                                <div class="simply-section simply-minutes-section">
                                    <div><span class="simply-amount"><?php echo esc_html__('00','foodix')?></span><span class="simply-word"><?php echo esc_html__('Min','foodix')?></span></div>
                                </div>
                                <div class="simply-section simply-seconds-section">
                                    <div><span class="simply-amount"><?php echo esc_html__('00','foodix')?></span><span class="simply-word"><?php echo esc_html__('Sec','foodix')?></span></div>
                                </div>
                            </div>
                        </div>

                        <?php if ( !empty($settings['top_btn_text']) ) : ?>
                        <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['top_btn_text']); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <!--=== Offer Image Box ===-->
                    <?php if(!empty( $tp_shape_image2 )) : ?>
                    <div class="offer-image-box text-center text-lg-end mb-50 wow fadeInRight">
                        <img src="<?php echo esc_attr($tp_shape_image2)?>" alt="<?php echo esc_attr($tp_shape_image_alt2)?>">
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Offer Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-6' ) : 
        // shape image
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_shape_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_shape_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image1']['url']) ) {
        $tp_shape_image1 = !empty($settings['tp_image1']['id']) ? wp_get_attachment_image_url( $settings['tp_image1']['id'], $settings['tp_image_size_size']) : $settings['tp_image1']['url'];
        $tp_shape_image_alt1 = get_post_meta($settings["tp_image1"]["id"], "_wp_attachment_image_alt", true);
    }

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');


    // Link
    if ('2' == $settings['tp_top_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_top_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-head-btn');
    } else {
        if ( ! empty( $settings['tp_top_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_top_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-head-btn');
        }
    }

?>

<!--====== Start Order Bg Section ======-->
<section class="order-bg-section ele-section">
    <!--=== Order BG Wrapper ===-->
    <div class="order-bg-wrapper bg_cover pt-50" style="background-image: url(<?php echo esc_url($tp_shape_image)?>);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!--=== Section Content Box ===-->
                    <div class="section-content-box text-white mb-45 wow fadeInLeft">
                        <!--=== Section Title ===-->
                        <div class="section-title mb-40">
                            <?php if(!empty($settings['choose_sub_title'])) : ?>
                            <span class="sub-title pf-el-subtitle">
                            <?php echo pf_kses($settings['choose_sub_title'])?></span>
                            <?php endif; ?>
                            <?php 
                            if ( !empty($settings['tp_choose_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_choose_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_choose_title' ] )
                                );
                            endif;
                            ?>

                            <?php if(!empty($settings['choose_title_des'])) : ?>
                            <p class="pf-el-content"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                            <?php endif; ?> 

                        </div>
                        <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['top_btn_text']); ?></a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <!--=== Order Image Box ===-->
                    <div class="order-image-box-two mb-45 wow fadeInRight">
                        <img src="<?php echo esc_url($tp_shape_image1)?>" alt="<?php echo esc_attr($tp_shape_image_alt1)?>">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Order Bg Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-7' ) : 
        // shape image
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_shape_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_shape_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }


    $this->add_render_attribute('title_args', 'class', ' pf-el-title');


    // Link
    if ('2' == $settings['tp_top_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_top_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-head-btn');
    } else {
        if ( ! empty( $settings['tp_top_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_top_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-head-btn');
        }
    }

?>

<!--====== Start Happy Hour Section ======-->
<section class="happy-hour-section ele-section">
    <!--=== Booking Wrapper ===-->
    <div class="happy-wrapper p-r z-1 bg_cover pt-120 pb-120" style="background-image: url(<?php echo esc_url($tp_shape_image)?>);">
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <!--=== Section Content Box ===-->
                    <div class="section-content-box text-white wow fadeInDown">
                        <div class="section-title mb-20">
                            <?php if(!empty($settings['choose_sub_title'])) : ?>
                            <span class="sub-title pf-el-subtitle">
                             
                            <?php echo pf_kses($settings['choose_sub_title'])?></span>
                            <?php endif; ?>

                            <?php 
                            if ( !empty($settings['tp_choose_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_choose_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_choose_title' ] )
                                );
                            endif;
                            ?>

                        </div>
                        <?php if(!empty($settings['choose_title_des'])) : ?>
                        <p class="pf-el-content"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                        <?php endif; ?>
                        <div class="happy-button">
                            <?php if(!empty($settings['cta_title_short_desc'])) : ?>
                            <p class="pf-el-content-sub"><?php echo pf_kses($settings['cta_title_short_desc'])?></p>
                            <?php endif; ?>
                            <?php if(!empty($settings['button_number'])) : ?>
                            <a href="tel:<?php echo esc_attr($settings['button_number_url'])?>" class="theme-btn style-one pf-el-head-btn_tow"><i class="far fa-phone"></i> <?php echo esc_html($settings['button_number'])?></a>
                            <?php endif; ?>
                             <?php if ( !empty($settings['top_btn_text']) ) : ?>
                            <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><i class="far fa-hand-point-up"></i><?php echo pf_kses($settings['top_btn_text']); ?></a>
                            <?php endif; ?>

                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Happy Hour Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-8' ) : 
    // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }

    $this->add_render_attribute('title_args', 'class', 'text-uppercase pf-el-title');
?>

<!--====== Start Intro Section ======-->
<section class="intro-section ele-section">
    <!--=== Intro Wrapper ===-->
    <div class="intro-wrapper_one bg_cover pt-130 pb-70" style="background-image: url(<?php echo esc_url($tp_image)?>);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!--=== Section Content Box ===-->
                    <div class="section-content-box text-center wow fadeInDown">
                        <?php if(!empty($settings['cta_play_link']['url'])) : ?>
                        <a href="<?php echo esc_url($settings['cta_play_link']['url'])?>" class="video-popup pf-el-head-icon"><i class="fas fa-play"></i></a>
                        <?php endif; ?>
                        <div class="section-title text-white mb-50">
                            <?php 
                            if ( !empty($settings['tp_choose_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_choose_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_choose_title' ] )
                                );
                            endif;
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Intro Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-9' ) : 
        // shape image
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_shape_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_shape_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['tp_image1']['url']) ) {
        $tp_shape_image1 = !empty($settings['tp_image1']['id']) ? wp_get_attachment_image_url( $settings['tp_image1']['id'], $settings['tp_image_size_size']) : $settings['tp_image1']['url'];
        $tp_shape_image_alt1 = get_post_meta($settings["tp_image1"]["id"], "_wp_attachment_image_alt", true);
    }

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');


    // Link
    if ('2' == $settings['tp_top_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_top_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-head-btn');
    } else {
        if ( ! empty( $settings['tp_top_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_top_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-head-btn');
        }
    }

?>

<!--====== Start Order Section ======-->
<section class="order-section ele-section">
    <!--=== Order Bg Wrapper ===-->
    <div class="order-bg-wrapper pt-120 pb-65 bg_cover" style="background-image: url(<?php echo esc_url($tp_shape_image)?>);">
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <!--=== Section Content Box ===-->
                    <div class="section-content-box text-white">
                        <!--=== Section Title ===-->
                        <div class="section-title section-title-left mb-50 wow fadeInDown">
                            <?php if(!empty($settings['choose_sub_title'])) : ?>
                            <span class="sub-title pf-el-subtitle">
                            <?php echo pf_kses($settings['choose_sub_title'])?></span>
                            <?php endif; ?>

                            <?php 
                            if ( !empty($settings['tp_choose_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_choose_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_choose_title' ] )
                                );
                            endif;
                            ?>
                        </div>
                       <?php if(!empty($settings['choose_title_des'])) : ?>
                        <p class="wow fadeInUp pf-el-content"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                        <?php endif; ?>
                        <div class="row">
                            <?php foreach ($settings['feature_list'] as $item) : 
                            
                            ?>
                            <div class="col-md-6">
                                <!--=== Iconic Box ===-->
                                <div class="iconic-box style-two mb-40 wow fadeInDown">
                                    <div class="icon">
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
                                    </div>
                                    <div class="content">
                                        <?php if(!empty($item['choose_rep_des'])) : ?>
                                        <h5 class="pf-el-rep-des"><?php echo pf_kses($item['choose_rep_des'])?></h5>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if(!empty($settings['top_btn_text'])) : ?>
                        <!--=== Order Button ===-->
                        <div class="order-button wow fadeInUp">
                            <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['top_btn_text']); ?></a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-xl-6">
                    <?php if(!empty($tp_shape_image1)) : ?>
                    <!--=== Section Image Box ===-->
                    <div class="section-image-box mb-50 wow fadeInRight">
                        <img src="<?php echo esc_url($tp_shape_image1)?>" alt="<?php echo esc_attr($tp_shape_image_alt1)?>">
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Order Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-10' ) : 
    // thumbnail
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }

    $this->add_render_attribute('title_args', 'class', 'text-uppercase pf-el-title');
?>

<!--====== Start Intro Section ======-->
<section class="intro-section ele-section">
    <!--=== Intro Wrapper ===-->
    <div class="intro-wrapper_one bg_cover pt-115 pb-95" style="background-image: url(<?php echo esc_url($tp_image)?>);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!--=== Section Content Box ===-->
                    <div class="section-content-box text-center wow fadeInDown">
                        <div class="section-title text-white mb-50">
                            <?php 
                            if ( !empty($settings['tp_choose_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_choose_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_choose_title' ] )
                                );
                            endif;
                            ?>
                        </div>
                        <?php if(!empty($settings['cta_play_link']['url'])) : ?>
                        <a href="<?php echo esc_url($settings['cta_play_link']['url'])?>" class="video-popup pf-el-head-icon"><i class="fas fa-play"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Intro Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-11' ) : 
    // BG image
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_shape_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_shape_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }

    
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');

?>
<!--====== Start Booking Section ======-->
<section class="booking-section ele-section">
    <!--=== Booking BG Wrapper Title ===-->
    <div class="booking-wrapper-two bg_cover pt-120 pb-130 p-r z-1" style="background-image: url(<?php echo esc_url($tp_shape_image)?>);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!--=== Section Title ===-->
                    <div class="section-title text-center text-white mb-50 wow fadeInDown">
                        <?php if(!empty($settings['choose_sub_title'])) : ?>
                        <span class="sub-title pf-el-subtitle">
                            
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
                        
                        <?php echo pf_kses($settings['choose_sub_title'])?></span>
                        <?php endif; ?>

                        <?php 
                        if ( !empty($settings['tp_choose_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_choose_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_choose_title' ] )
                            );
                        endif;
                        ?>
                        <?php if(!empty($settings['choose_title_des'])) : ?>
                            <p class="pf-el-content"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                        <?php endif; ?> 
                    </div>
                </div>
            </div>
            <!--=== Contact Form Wrapper ===-->
            <div class="booking-form-box wow fadeInUp">
                
                <?php if(!empty($settings['Booking_Form_shortcode'])) : ?>
                <?php echo do_shortcode($settings['Booking_Form_shortcode'])?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section><!--====== End Booking Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-12' ) : 
    // BG image
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_shape_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_shape_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');

?>
 <!--====== End Contact Info Section ======-->
<section class="contact-info-section pt-130 pb-100 ele-section">
    <div class="container">
        <div class="row justify-content-center">
            <?php foreach ($settings['feature_list'] as $item) : ?>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <!--=== Iconic Info Box ===-->
                <div class="iconic-info-box style-one text-center mb-30 wow fadeInDown">
                    <div class="icon">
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
                    </div>
                    <div class="content">
                        <?php if(!empty($item['feature_title'])) : ?>
                        <h4 class="pf-el-rep-title"><?php echo pf_kses($item['feature_title'])?></h4>
                        <?php endif; ?>
                        <?php if(!empty($item['choose_rep_des'])) : ?>
                        <p class="pf-el-rep-des"><?php echo pf_kses($item['choose_rep_des'])?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Contact Info Section ======-->

<?php else:
    // BG image
    if ( !empty($settings['tp_image']['url']) ) {
        $tp_shape_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $settings['tp_image_size_size']) : $settings['tp_image']['url'];
        $tp_shape_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
    }

    
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');


    // Link
    if ('2' == $settings['tp_top_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_top_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-head-btn');
    } else {
        if ( ! empty( $settings['tp_top_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_top_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-head-btn');
        }
    } 
?>
<!--====== Start Reservation Section ======-->
<section class="reservation-section">
    <div class="booking-wrapper-two bg_cover pt-120 pb-130" style="background-image: url(<?php echo esc_url($tp_shape_image)?>);">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!--=== Section Title ===-->
                    <div class="section-content-box wow fadeInDown">
                        <div class="section-title text-white mb-40">
                            <?php if(!empty($settings['choose_sub_title'])) : ?>
                            <span class="sub-title pf-el-subtitle">
                                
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


                            <?php echo pf_kses($settings['choose_sub_title'])?></span>
                            <?php endif; ?>

                            <?php 
                            if ( !empty($settings['tp_choose_title' ]) ) :
                                printf( '<%1$s %2$s>%3$s</%1$s>',
                                tag_escape( $settings['tp_choose_title_tag'] ),
                                $this->get_render_attribute_string( 'title_args' ),
                                pf_kses( $settings['tp_choose_title' ] )
                                );
                            endif;
                            ?>

                            <?php if(!empty($settings['choose_title_des'])) : ?>
                            <p class="pf-el-content"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                            <?php endif; ?> 

                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-6">
                    <!--=== Booking Form Wrapper ===-->
                    <div class="booking-form-box wow fadeInUp">
                        <?php if(!empty($settings['Booking_Form_shortcode'])) : ?>
                        <?php echo do_shortcode($settings['Booking_Form_shortcode'])?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Reservation Section ======-->

<?php endif; 
	}
}

$widgets_manager->register( new TP_CTA() );