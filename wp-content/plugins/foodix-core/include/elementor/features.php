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
class TP_Features extends Widget_Base {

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
		return 'features';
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
		return __( 'Features', 'foodix' );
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
                    'layout-6' => esc_html__('Layout 6', 'foodix'),
                    'layout-7' => esc_html__('Layout 7', 'foodix'),
                    'layout-8' => esc_html__('Layout 8', 'foodix'),
                    'layout-9' => esc_html__('Layout 9', 'foodix'),
                    'layout-10' => esc_html__('Layout 10', 'foodix'),
                    'layout-11' => esc_html__('Layout 11', 'foodix'),
                    'layout-12' => esc_html__('Layout 12', 'foodix'),
                    'layout-13' => esc_html__('Layout 13', 'foodix'),
                    'layout-14' => esc_html__('Layout 14', 'foodix'),
                    'layout-15' => esc_html__('Layout 15', 'foodix'),
                    'layout-16' => esc_html__('Layout 16', 'foodix'),
                    'layout-17' => esc_html__('Layout 17', 'foodix'),
                ],
                'default' => 'layout-1',
            ]
        );
        $this->end_controls_section();

        // Sections Title
        $this->start_controls_section(
        'about_section_title',
            [
                'label' => esc_html__( 'Section Title', 'foodix' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-10','layout-12','layout-13','layout-14','layout-15','layout-17']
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
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-12','layout-17'],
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
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-12','layout-17']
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
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-12','layout-17']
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
                        'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-12','layout-17']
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
                        'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-12','layout-17']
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
            ]
        );
        $this->add_control(
            'choose_title_des',
                [
                'label'   => esc_html__( 'Description', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => esc_html__( 'An irresistible offer awaits today with fantastic deals on a wide range of delicious, mouthwatering burgers for everyone delight.', 'foodix' ),
                'label_block' => true,
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-10','layout-12','layout-13','layout-14','layout-15','layout-17']
                ]
                ]
        );
        $this->end_controls_section();
        $this->tp_button_render('banner', 'Button', ['layout-3', 'layout-12']);
        // layout Panel
        $this->start_controls_section(
            'tp_feature_list',
            [
                'label' => esc_html__('Features List', 'foodix'),
                'condition' => [
                    'tp_design_style' => ['layout-2','layout-3','layout-4','layout-5','layout-6','layout-7','layout-8','layout-9','layout-10','layout-11','layout-12','layout-13','layout-14','layout-15','layout-16','layout-17']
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
                    'style_10' => __( 'Style 10', 'foodix' ),
                    'style_11' => __( 'Style 11', 'foodix' ),
                    'style_12' => __( 'Style 12', 'foodix' ),
                    'style_13' => __( 'Style 13', 'foodix' ),
                    'style_14' => __( 'Style 14', 'foodix' ),
                    'style_15' => __( 'Style 15', 'foodix' ),
                    'style_16' => __( 'Style 16', 'foodix' ),
                    'style_17' => __( 'Style 17', 'foodix' ),
                ],
                'default' => 'style_1',
                'frontend_available' => true,
                'style_transfer' => true,
            ]
        );
        $repeater->add_control(
            'offer_sub_title',
            [
                'label' => esc_html__('Sub Title', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'About Our Industry',
                'placeholder' => esc_html__('Type Before Heading Text', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_12','style_15'],
                ]
            ]
        );
        $repeater->add_control(
            'menu_price',
            [
                'label' => esc_html__('Menu Price', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXT,
                'default' => '$25.50',
                'placeholder' => esc_html__('Menu Price', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_4','style_6','style_7','style_14','style_17'],
                ]
            ]
        );
        $repeater->add_control(
            'tp_feature_title',
            [
                'label' => esc_html__('Title', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Delish Burger.', 'foodix'),
                'placeholder' => esc_html__('Type Heading Text', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_1','style_2','style_3','style_4','style_5','style_6','style_7','style_8','style_9','style_10','style_12','style_13','style_14','style_17'],
                ]
            ]
        );
        $repeater->add_control(
            'tp_feature_price',
            [
                'label' => esc_html__('Price', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('$79.00', 'foodix'),
                'placeholder' => esc_html__('Type Price', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_5','style_9','style_13','style_15'],
                ]
            ]
        );
        $repeater->add_control(
            'month_year_text',
            [
                'label' => esc_html__('Month/Year', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Month', 'foodix'),
                'placeholder' => esc_html__('Type Month Year', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => 'style_15',
                ]
            ]
        );
        $repeater->add_control(
            'tp_feature_description',
            [
                'label' => esc_html__('Description', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('We’re using a new technology.', 'foodix'),
                'placeholder' => esc_html__('Type Info Text', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_5','style_9','style_10','style_12','style_14','style_15'],
                ]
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
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_8','style_11','style_16','style_17'],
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
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_8','style_11','style_16','style_17'],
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
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_8','style_11','style_16','style_17'],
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
                        'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_8','style_11','style_16','style_17'],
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
                        'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_8','style_11','style_16','style_17'],
                    ]
                ]
            );
        }
        $repeater->add_control(
            'choose_rep_des',
                [
                'label'   => esc_html__( 'Description', 'foodix' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => esc_html__( '25 items', 'foodix' ),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_2', 'style_3','style_4','style_6','style_8','style_13'],
                ]
                ]
        );
        $repeater->add_control(
            'menu_image',
            [
                'label' => esc_html__('Menu Image', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'repeater_condition' => ['style_4','style_5','style_6','style_7','style_9','style_10','style_12','style_13','style_17'],
                ]
            ]
        );
        $repeater->add_control(
            'bg_image2',
            [
                'label' => esc_html__('Menu Image Two', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'repeater_condition' => ['style_5','style_6','style_7','style_9','style_10','style_12'],
                ]
            ]
        );
        $repeater->add_control(
            'tp_gallery_image',
            [
                'label' => esc_html__('Gallery Image ', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'repeater_condition' => ['style_11','style_16'],
                ]
            ]
        );
        // Button
        $repeater->add_control(
            'tp_btn_link_switcher',
            [
                'label' => esc_html__( 'Add Button link', 'foodix' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'foodix' ),
                'label_off' => esc_html__( 'No', 'foodix' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'separator' => 'before',
                'condition' => [
                    'repeater_condition' => ['style_4','style_5','style_6','style_7','style_9','style_12','style_13','style_15','style_17'],
                ]
            ]
        );

        $repeater->add_control(
            'tp_btn_btn_text',
            [
                'label' => esc_html__('Button Text', 'foodix'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Button Text', 'foodix'),
                'title' => esc_html__('Enter button text', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'tp_btn_link_switcher' => 'yes',
                    'repeater_condition' => ['style_5','style_9','style_12','style_15'],
                ],
            ]
        );
        $repeater->add_control(
            'tp_btn_link_type',
            [
                'label' => esc_html__( 'Button Link Type', 'foodix' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    '1' => 'Custom Link',
                    '2' => 'Internal Page',
                ],
                'default' => '1',
                'condition' => [
                    'tp_btn_link_switcher' => 'yes',
                    'repeater_condition' => ['style_4','style_5','style_6','style_7','style_9','style_12','style_13','style_15','style_17'],
                ]
            ]
        );
        
        $repeater->add_control(
            'tp_btn_link',
            [
                'label' => esc_html__( 'Button Link link', 'foodix' ),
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
                    'tp_btn_link_type' => '1',
                    'tp_btn_link_switcher' => 'yes',
                    'repeater_condition' => ['style_4','style_5','style_6','style_7','style_9','style_12','style_13','style_15','style_17'],
                ]
            ]
        );

        $repeater->add_control(
            'tp_btn_page_link',
            [
                'label' => esc_html__( 'Select Button Link Page', 'foodix' ),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'label_block' => true,
                'options' => tp_get_all_pages(),
                'condition' => [
                    'tp_btn_link_type' => '2',
                    'tp_btn_link_switcher' => 'yes',
                    'repeater_condition' => ['style_4','style_5','style_6','style_7','style_9','style_12','style_13','style_15','style_17'],
                ]
            ]
        );

            $repeater->add_control(
                'tp_features_link_switcher',
                [
                    'label' => esc_html__( 'Add Features link', 'tpcore' ),
                    'type' => \Elementor\Controls_Manager::SWITCHER,
                    'label_on' => esc_html__( 'Yes', 'tpcore' ),
                    'label_off' => esc_html__( 'No', 'tpcore' ),
                    'return_value' => 'yes',
                    'default' => 'yes',
                    'separator' => 'before',
                    'condition' => [
                    'repeater_condition' => 'style_3',
                ]
                ]
            );

            $repeater->add_control(
                'tp_features_link_type',
                [
                    'label' => esc_html__( 'Features Link Type', 'tpcore' ),
                    'type' => \Elementor\Controls_Manager::SELECT,
                    'options' => [
                        '1' => 'Custom Link',
                        '2' => 'Internal Page',
                    ],
                    'default' => '1',
                    'condition' => [
                        'tp_features_link_switcher' => 'yes',
                        'repeater_condition' => 'style_3',
                        
                    ]
                ]
            );
            $repeater->add_control(
                'tp_features_link',
                [
                    'label' => esc_html__( 'Features link', 'tpcore' ),
                    'type' => \Elementor\Controls_Manager::URL,
                    'dynamic' => [
                        'active' => true,
                    ],
                    'placeholder' => esc_html__( 'https://your-link.com', 'tpcore' ),
                    'show_external' => true,
                    'default' => [
                        'url' => '#',
                        'is_external' => false,
                        'nofollow' => false,
                    ],
                    'condition' => [
                        'tp_features_link_type' => '1',
                        'tp_features_link_switcher' => 'yes',
                        'repeater_condition' => 'style_3',
                    ]
                ]
            );
            $repeater->add_control(
                'tp_features_page_link',
                [
                    'label' => esc_html__( 'Select Features Link Page', 'tpcore' ),
                    'type' => \Elementor\Controls_Manager::SELECT2,
                    'label_block' => true,
                    'options' => tp_get_all_pages(),
                    'condition' => [
                        'tp_features_link_type' => '2',
                        'tp_features_link_switcher' => 'yes',
                        'repeater_condition' => 'style_3',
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
                        'tp_feature_title' => esc_html__('Item One', 'foodix')
                    ],
                    [
                        'tp_feature_title' => esc_html__('Item Tow', 'foodix')
                    ],
                    [
                        'tp_feature_title' => esc_html__('Item Three', 'foodix')
                    ],
                    [
                        'tp_feature_title' => esc_html__('Item Four', 'foodix')
                    ],
                ],
                'title_field' => '{{{ tp_feature_title }}}',
            ]
        );
        $this->end_controls_section();
        // layout Panel
        $this->start_controls_section(
            'tp_food_item_cta',
            [
                'label' => esc_html__('Food Item CTA', 'foodix'),
                'condition' => [
                    'tp_design_style' => 'layout-1'
                ]
            ]
        );
        $this->add_control(
            'tp_cta_title_text',
            [
                'label' => esc_html__('Get online order now', 'foodix'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Get online order now', 'foodix'),
                'title' => esc_html__('Get online order now', 'foodix'),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'tp_cta_number',
            [
                'label' => esc_html__('0-800-345-8789', 'foodix'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('0-800-345-8789', 'foodix'),
                'title' => esc_html__('0-800-345-8789', 'foodix'),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'tp_cta_number_url',
            [
                'label' => esc_html__('080034-8789', 'foodix'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('08003458789', 'foodix'),
                'title' => esc_html__('08003458789', 'foodix'),
                'label_block' => true,
            ]
        );
        $this->end_controls_section();
        $this->tp_button_render('cta', 'CTA Button', 'layout-1'); 

        // Food Item Image
        $this->start_controls_section(
            'tp_food_item_image',
            [
                'label' => esc_html__('Food Item CTA', 'foodix'),
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-12']
                ]
            ]
        );
        $this->add_control(
            'food_item_image_BG',
            [
                'label' => esc_html__('Book Image BG', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => 'layout-12'
                ]
            ]
        );
        $this->add_control(
            'food_item_image_Main',
            [
                'label' => esc_html__('Book Image Main', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => 'layout-12'
                ]
            ]
        );
        $this->add_control(
            'food_item_image_1',
            [
                'label' => esc_html__('Food Item Image One', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => 'layout-1'
                ]
            ]
        );
        $this->add_control(
            'food_item_image_2',
            [
                'label' => esc_html__('Food Item Image Two', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => 'layout-1'
                ]
            ]
        );
        $this->add_control(
            'food_item_image_3',
            [
                'label' => esc_html__('Food Item Image Three', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'tp_design_style' => 'layout-1'
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'food_item_image_size',
                'default' => 'full',
                'exclude' => [
                    'custom'
                ],
                'condition' => [
                    'tp_design_style' => 'layout-1'
                ]
            ]
        );
        $this->end_controls_section();
        // Food Item Image
        $this->start_controls_section(
            'menu_Thumb_image',
            [
                'label' => esc_html__('Thumbnail', 'foodix'),
                'condition' => [
                    'tp_design_style' => 'layout-14'
                ]
            ]
        );
        $this->add_control(
            'menuThumbnail_image',
            [
                'label' => esc_html__('Thumbnail', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                
            ]
        );
        $this->end_controls_section();


	}

    // style_tab_content
    protected function style_tab_content(){
        $this->tp_section_style_controls('feature_section', 'Section - Style', '.pf-el-section');
        
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title', ['layout-1', 'layout-2', 'layout-3','layout-4','layout-6','layout-7','layout-10','layout-12','layout-13','layout-14','layout-15','layout-17']);
        $this->tp_icon_style('header_icon', 'Section Icon/Image/SVG', '.pf-el-head-icon', ['layout-1','layout-2', 'layout-3','layout-4','layout-6','layout-7','layout-10','layout-12','layout-13','layout-14','layout-15','layout-17']);

        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle', ['layout-1','layout-2', 'layout-3','layout-4','layout-6','layout-7','layout-10','layout-12','layout-13','layout-14','layout-15','layout-17']);
        $this->tp_basic_style_controls('section_des', 'Section - Description', '.pf-el-des', ['layout-1','layout-2', 'layout-3'.'layout-4','layout-6','layout-7','layout-10','layout-12','layout-13','layout-14','layout-15','layout-17']);

        $this->tp_icon_style('rep_cart_icon_style', 'Repeater Icon/Image/SVG', '.pf-el-rep-icon_cart', 'layout-7');
        $this->tp_icon_style('rep_icon_style', 'Repeater Icon/Image/SVG', '.pf-el-rep-icon', ['layout-2','layout-3','layout-8','layout-11','layout-16','layout-17']);
        $this->tp_basic_style_controls('rep_title_style', 'Repeater Title', '.pf-el-rep-title', ['layout-5','layout-6','layout-4','layout-7','layout-8','layout-9','layout-10','layout-12','layout-13','layout-14','layout-17']);
        $this->tp_basic_style_controls('rep_des_style', 'Repeater Description', '.pf-el-rep-des', ['layout-5','layout-6','layout-4','layout-8','layout-9','layout-10','layout-12','layout-13','layout-14','layout-15']);
        $this->tp_basic_style_controls('rep_price_style', 'Repeater Price', '.pf-el-rep-price', ['layout-5','layout-6','layout-4','layout-7','layout-9','layout-13','layout-14','layout-15','layout-17']);

        $this->tp_basic_style_controls('rep_subtitle_style', 'Repeater SubTitle', '.pf-el-rep-subtitle', 'layout-15');
        $this->tp_basic_style_controls('rep_subtitle_style_month', 'Repeater Month/Year', '.pf-el-rep-monthYear', 'layout-15');

        //$this->tp_link_controls_style('section_offer_btn', 'Section - Button', '.pf-el-offer-btn', 'layout-1');

        $this->tp_link_controls_style('section_btn', 'CTA Button', '.pf-el-btn', ['layout-3', 'layout-1','layout-12']);
        $this->tp_link_controls_style('section_get_start', 'Button', '.pf-el-btn_getStart', 'layout-15');
        $this->tp_link_controls_style('section_btn_order', 'Order Now Button', '.pf-el-btn', ['layout-5','layout-9']);

        $this->tp_basic_style_controls('Get_online_order_now', 'Get online order now', '.pf_cta_title', 'layout-1');
        $this->tp_basic_style_controls('phone_number', 'Phone Number', '.phone_cta', 'layout-1');
        $this->tp_icon_style('rep_avatar_style', 'CTA Icon/Image/SVG', '.pf-el-rep-button-icon', 'layout-1');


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
?>

<!--====== Start Why Choose Section ======-->
<section class="why-choose-section pt-120 pb-90 home-one pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-55 wow fadeInDown">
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
                    <p class="pf-el-des"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <div class="row">
            <?php foreach ($settings['feature_list'] as $item) : ?>
            <div class="col-xl-3 col-md-6 col-sm-12">
                <!--=== Iconic Box ===-->
                <div class="iconic-box style-six mb-40 wow fadeInDown">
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
                        <?php if(!empty($item['tp_feature_title'])) : ?>
                        <h4 class="pf-el-rep-title title"><?php echo pf_kses($item['tp_feature_title'])?></h4>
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
</section><!--====== End Why Choose Section ======-->


<?php elseif ( $settings['tp_design_style']  == 'layout-3' ) : 


    // Link
    if ('2' == $settings['tp_banner_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_banner_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-two pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_banner_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_banner_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-two pf-el-btn');
        }
    } 


    $this->add_render_attribute('title_args', 'class', 'pf-el-title');   
?>

<!--====== Start Category Section ======-->
<section class="category-section pt-130 pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <!--=== Section Title ===-->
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

                
                <?php echo pf_kses($settings['choose_sub_title'])?></span></span>
                <?php endif; ?>
                <div class="section-title mb-50 wow fadeInUp">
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
                    <p class="pf-el-des"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <!--=== Category Button ===-->
                <div class="category-button float-md-end mb-50 wow fadeInDown">
                    <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_banner_btn_text']); ?></a>
                </div>
            </div>
        </div>
        <div class="row">
            <?php foreach ($settings['feature_list'] as $item) : 

               if ('2' == $item['tp_features_link_type']) {
                $link = get_permalink($item['tp_features_page_link']);
                $target = '_self';
                $rel = 'nofollow';
            } else {
                $link = !empty($item['tp_features_link']['url']) ? $item['tp_features_link']['url'] : '';
                $target = !empty($item['tp_features_link']['is_external']) ? '_blank' : '';
                $rel = !empty($item['tp_features_link']['nofollow']) ? 'nofollow' : '';
            } 
                
            ?>
            <div class="col-xl-3 col-md-6 col-sm-12">
                <!--=== Category Item ===-->
                <a href="<?php echo esc_url($link); ?>" target="<?php echo esc_url($target); ?>" rel="<?php echo esc_url($rel); ?>" class="iconic-box style-four mb-40 wow fadeInUp">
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
                        <?php if(!empty($item['tp_feature_title'])) : ?>
                        <h4 class="pf-el-rep-title title"><?php echo pf_kses($item['tp_feature_title'])?></h4>
                        <?php endif; ?>
                        <?php if(!empty($item['choose_rep_des'])) : ?>
                        <span class="pf-el-rep-des"><?php echo pf_kses($item['choose_rep_des'])?></span>
                        <?php endif; ?>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Category Section ======-->


<?php elseif ( $settings['tp_design_style']  == 'layout-4' ) : 

    $this->add_render_attribute('title_args', 'class', 'pf-el-title');   

    // shape image
    if ( !empty($settings['tp_bg_offer_image']['url']) ) {
        $tp_bg_offer_image = !empty($settings['tp_bg_offer_image']['id']) ? wp_get_attachment_image_url( $settings['tp_bg_offer_image']['id'], $settings['tp_bg_offer_image_size']) : $settings['tp_bg_offer_image']['url'];
        $tp_bg_offer_image_alt = get_post_meta($settings["tp_bg_offer_image"]["id"], "_wp_attachment_image_alt", true);
    }

?>

<!--===== Start Menu Section ======-->
<section class="menu-section home-one pt-120 pb-100 pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--== Section Title ===-->
                <div class="section-title text-center mb-55 wow fadeInDown">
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
                     <p class="pf-el-des"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="row">
            <?php foreach ($settings['feature_list'] as $item) : 
            // btn Link
            if ('2' == $item['tp_btn_link_type']) {
                $link = get_permalink($item['tp_btn_page_link']);
                $target = '_self';
                $rel = 'nofollow';
            } else {
                $link = !empty($item['tp_btn_link']['url']) ? $item['tp_btn_link']['url'] : '';
                $target = !empty($item['tp_btn_link']['is_external']) ? '_blank' : '';
                $rel = !empty($item['tp_btn_link']['nofollow']) ? 'nofollow' : '';
            }
            // shape image
            if ( !empty($item['menu_image']['url']) ) {
                $menu_image = !empty($item['menu_image']['id']) ? wp_get_attachment_image_url( $item['menu_image']['id'], 'full') : $item['menu_image']['url'];
                $menu_image_alt = get_post_meta($item["menu_image"]["id"], "_wp_attachment_image_alt", true);
            }
            ?>
            <div class="col-lg-6">
                <!--== Menu Item ===-->
                <div class="menu-item style-eight mb-30 wow fadeInUp">
                    <?php if( !empty($menu_image) ) : ?>
                    <div class="menu-thumbnail">
                        <img src="<?php echo esc_url($menu_image)?>" alt="<?php echo esc_attr($menu_image_alt)?>">
                    </div>
                    <?php endif; ?>
                    <div class="menu-content-wrap">
                        <div class="content">
                            <?php if ( ! empty( $item['tp_feature_title'] ) ) : ?>
                                <h4 class="pf-el-rep-title title"><a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses( $item['tp_feature_title'] ); ?></a></h4>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['choose_rep_des'] ) ) : ?>
                                <p class="pf-el-rep-des"><?php echo pf_kses( $item['choose_rep_des'] ); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php if ( ! empty( $item['menu_price'] ) ) : ?>
                        <div class="price-box">
                            <p class="price pf-el-rep-price"><?php echo esc_html($item['menu_price'])?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--===== Ens Menu Section ======-->


<?php elseif ( $settings['tp_design_style']  == 'layout-5' ) : 
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');   
?>

<!--====== Start Banner Section ======-->
<section class="banner-section pb-90 pf-el-section">
    <div class="container">
        <div class="row">
            <?php foreach ($settings['feature_list'] as $item) : 
                
            if ('2' == $item['tp_btn_link_type']) {
                $link = get_permalink($item['tp_btn_page_link']);
                $target = '_self';
                $rel = 'nofollow';
            } else {
                $link = !empty($item['tp_btn_link']['url']) ? $item['tp_btn_link']['url'] : '';
                $target = !empty($item['tp_btn_link']['is_external']) ? '_blank' : '';
                $rel = !empty($item['tp_btn_link']['nofollow']) ? 'nofollow' : '';
            }
            // shape image
            if ( !empty($item['menu_image']['url']) ) {
                $menu_image = !empty($item['menu_image']['id']) ? wp_get_attachment_image_url( $item['menu_image']['id'], 'full') : $item['menu_image']['url'];
                $menu_image_alt = get_post_meta($item["menu_image"]["id"], "_wp_attachment_image_alt", true);
            }
            if ( !empty($item['bg_image2']['url']) ) {
                $bg_image2 = !empty($item['bg_image2']['id']) ? wp_get_attachment_image_url( $item['bg_image2']['id'], 'full') : $item['bg_image2']['url'];
                $bg_image2_alt = get_post_meta($item["bg_image2"]["id"], "_wp_attachment_image_alt", true);
            }
            ?>
            <div class="col-lg-6">
                <!--====== Foodix Banner Item ======-->
                <div class="foodix-banner-item style-two mb-40 wow fadeInDown">
                    <div class="banner-inner-wrap bg_cover" style="background-image: url(<?php echo esc_attr($menu_image)?>);">
                        <?php if(!empty($bg_image2)) : ?>
                        <div class="banner-img">
                            <img src="<?php echo esc_url($bg_image2)?>" alt="<?php echo esc_attr($bg_image2_alt)?>">
                        </div>
                        <?php endif; ?>
                        <div class="banner-content">
                            <?php if(!empty($item['tp_feature_title'])) : ?>
                            <h2 class="pf-el-rep-title"><?php echo pf_kses($item['tp_feature_title'])?></h2>
                            <?php endif; ?>
                            <?php if(!empty($item['tp_feature_description'])) : ?>
                            <p class="pf-el-rep-des"><?php echo pf_kses($item['tp_feature_description'])?></p>
                            <?php endif; ?>
                            <?php if(!empty($item['tp_feature_price'])) : ?>
                            <p class="price pf-el-rep-price"><?php echo pf_kses($item['tp_feature_price'])?></p>
                            <?php endif; ?>
                            <?php if(!empty($item['tp_btn_btn_text'])) : ?>
                            <a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>" class="theme-btn style-one pf-el-btn"><?php echo pf_kses($item['tp_btn_btn_text']); ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Banner Section ======-->


<?php elseif ( $settings['tp_design_style']  == 'layout-6' ) : 
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');   
?>

 <!--====== Start biryani Section ======-->
<section class="biryani-menu-section pt-130 pb-100 gray-bg home-four pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-50 wow fadeInDown">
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
                     <p class="pf-el-des"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="row">
            <?php foreach ($settings['feature_list'] as $item) : 
            // btn Link
            if ('2' == $item['tp_btn_link_type']) {
                $link = get_permalink($item['tp_btn_page_link']);
                $target = '_self';
                $rel = 'nofollow';
            } else {
                $link = !empty($item['tp_btn_link']['url']) ? $item['tp_btn_link']['url'] : '';
                $target = !empty($item['tp_btn_link']['is_external']) ? '_blank' : '';
                $rel = !empty($item['tp_btn_link']['nofollow']) ? 'nofollow' : '';
            }
            // shape image
            if ( !empty($item['menu_image']['url']) ) {
                $menu_image = !empty($item['menu_image']['id']) ? wp_get_attachment_image_url( $item['menu_image']['id'], 'full') : $item['menu_image']['url'];
                $menu_image_alt = get_post_meta($item["menu_image"]["id"], "_wp_attachment_image_alt", true);
            }
            if ( !empty($item['bg_image2']['url']) ) {
                $bg_image2 = !empty($item['bg_image2']['id']) ? wp_get_attachment_image_url( $item['bg_image2']['id'], 'full') : $item['bg_image2']['url'];
                $bg_image2_alt = get_post_meta($item["bg_image2"]["id"], "_wp_attachment_image_alt", true);
            }
            ?>
            <div class="col-xl-6">
                <!--=== Menu Item ===-->
                <div class="menu-item style-ten mb-30 wow fadeInDown">
                    <div class="menu-thumbnail">
                        <?php if( !empty($menu_image) ) : ?>
                        <img src="<?php echo esc_url($menu_image)?>" alt="<?php echo esc_attr($menu_image_alt)?>">
                        <?php endif; ?>
                        <?php if(!empty($bg_image2)) : ?>
                        <div class="menu-after"><img src="<?php echo esc_url($bg_image2)?>" alt="<?php echo esc_attr($bg_image2_alt)?>"></div>
                        <?php endif; ?>
                        </div>
                        <div class="menu-info">                        
                        <?php if ( ! empty( $item['tp_feature_title'] ) ) : ?>
                        <h3 class="pf-el-rep-title title"><a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses( $item['tp_feature_title'] ); ?></a></h3>
                        <?php endif; ?>

                        <?php if ( ! empty( $item['choose_rep_des'] ) ) : ?>
                            <p class="pf-el-rep-des"><?php echo pf_kses( $item['choose_rep_des'] ); ?></p>
                        <?php endif; ?>
                        
                        <?php if ( ! empty( $item['menu_price'] ) ) : ?>
                        <div class="price-box">
                            <p class="price pf-el-rep-price"><?php echo esc_html($item['menu_price'])?></p>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End biryani Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-7' ) : 

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');   

?>

<!--====== Start Steak Section ======-->
<section class="steak-menu-section pt-80 pb-90 home-four pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-55 wow fadeInDown">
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
                    <p class="pf-el-des"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <div class="row">
            <?php foreach ($settings['feature_list'] as $item) : 
            // btn Link
            if ('2' == $item['tp_btn_link_type']) {
                $link = get_permalink($item['tp_btn_page_link']);
                $target = '_self';
                $rel = 'nofollow';
            } else {
                $link = !empty($item['tp_btn_link']['url']) ? $item['tp_btn_link']['url'] : '';
                $target = !empty($item['tp_btn_link']['is_external']) ? '_blank' : '';
                $rel = !empty($item['tp_btn_link']['nofollow']) ? 'nofollow' : '';
            }
            // shape image
            if ( !empty($item['menu_image']['url']) ) {
                $menu_image = !empty($item['menu_image']['id']) ? wp_get_attachment_image_url( $item['menu_image']['id'], 'full') : $item['menu_image']['url'];
                $menu_image_alt = get_post_meta($item["menu_image"]["id"], "_wp_attachment_image_alt", true);
            }
            if ( !empty($item['bg_image2']['url']) ) {
                $bg_image2 = !empty($item['bg_image2']['id']) ? wp_get_attachment_image_url( $item['bg_image2']['id'], 'full') : $item['bg_image2']['url'];
                $bg_image2_alt = get_post_meta($item["bg_image2"]["id"], "_wp_attachment_image_alt", true);
            }
            ?>
            <div class="col-xl-3 col-md-6">
                <!--=== Menu Item ===-->
                <div class="menu-item style-eleven mb-40 bg_cover wow fadeInDown" style="background-image: url(<?php echo esc_attr($bg_image2)?>);">
                    <div class="menu-thumbnail">
                        <?php if( !empty($menu_image) ) : ?>
                        <img src="<?php echo esc_url($menu_image)?>" alt="<?php echo esc_attr($menu_image_alt)?>">
                        <?php endif; ?>
                        <div class="cart-button ">
                            <a class="pf-el-rep-icon_cart" href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><i class="far fa-shopping-basket"></i></a>
                        </div>
                    </div>
                    <div class="menu-info">

                        <?php if ( ! empty( $item['tp_feature_title'] ) ) : ?>
                        <h3 class="pf-el-rep-title title"><a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses( $item['tp_feature_title'] ); ?></a></h3>
                        <?php endif; ?>

                        <?php if ( ! empty( $item['menu_price'] ) ) : ?>
                        <div class="price-box">
                            <p class="price pf-el-rep-price"><?php echo esc_html($item['menu_price'])?></p>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Steak Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-8' ) : 

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');   

?>
<!--====== Start features Section ======-->
<section class="features-section gray-bg pt-60 pb-30 pf-el-section">
    <div class="container">
        <div class="row">
            <?php foreach ($settings['feature_list'] as $item) : 
               
                
            ?>
            <div class="col-xl-3 col-md-6 col-sm-12">
                <div class="iconic-info-box style-three mb-30">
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
                        <?php if(!empty($item['tp_feature_title'])) : ?>
                        <h4 class="pf-el-rep-title title"><?php echo pf_kses($item['tp_feature_title'])?></h4>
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
</section>

<?php elseif ( $settings['tp_design_style']  == 'layout-9' ) : 

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');   
?>

<!--====== Start Banner Section ======-->
<section class="foodix-banner-section gray-bg pf-el-section">
    <!--=== Foodix Banner ===-->
    <div class="foodix-banner-v1">
        <div class="container-fluid">
            <div class="row">
            <?php foreach ($settings['feature_list'] as $item) : 
            if ('2' == $item['tp_btn_link_type']) {
                $link = get_permalink($item['tp_btn_page_link']);
                $target = '_self';
                $rel = 'nofollow';
            } else {
                $link = !empty($item['tp_btn_link']['url']) ? $item['tp_btn_link']['url'] : '';
                $target = !empty($item['tp_btn_link']['is_external']) ? '_blank' : '';
                $rel = !empty($item['tp_btn_link']['nofollow']) ? 'nofollow' : '';
            }
            // shape image
            if ( !empty($item['menu_image']['url']) ) {
                $menu_image = !empty($item['menu_image']['id']) ? wp_get_attachment_image_url( $item['menu_image']['id'], 'full') : $item['menu_image']['url'];
                $menu_image_alt = get_post_meta($item["menu_image"]["id"], "_wp_attachment_image_alt", true);
            }
            if ( !empty($item['bg_image2']['url']) ) {
                $bg_image2 = !empty($item['bg_image2']['id']) ? wp_get_attachment_image_url( $item['bg_image2']['id'], 'full') : $item['bg_image2']['url'];
                $bg_image2_alt = get_post_meta($item["bg_image2"]["id"], "_wp_attachment_image_alt", true);
            }
            ?>
                <div class="col-xl-6">
                    <!--=== Foodix Banner ITem ===-->
                    <div class="foodix-banner-item style-one mb-40 wow fadeInLeft">
                        <div class="banner-inner-wrap bg_cover" style="background-image: url(<?php echo esc_attr($menu_image)?>);">
                            <?php if(!empty($bg_image2)) : ?>
                            <div class="banner-img">
                                <img src="<?php echo esc_url($bg_image2)?>" alt="<?php echo esc_attr($bg_image2_alt)?>">
                            </div>
                            <?php endif; ?>
                            <div class="banner-content">
                                <?php if(!empty($item['tp_feature_title'])) : ?>
                                <h2 class="pf-el-rep-title"><?php echo pf_kses($item['tp_feature_title'])?></h2>
                                <?php endif; ?>
                                <?php if(!empty($item['tp_feature_description'])) : ?>
                                <p class="pf-el-rep-des"><?php echo pf_kses($item['tp_feature_description'])?></p>
                                <?php endif; ?>
                                <?php if(!empty($item['tp_feature_price'])) : ?>
                                <p class="price pf-el-rep-price"><?php echo pf_kses($item['tp_feature_price'])?></p>
                                <?php endif; ?>
                                <?php if(!empty($item['tp_btn_btn_text'])) : ?>
                                <a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>" class="theme-btn style-one pf-el-btn"><?php echo pf_kses($item['tp_btn_btn_text']); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
             <?php endforeach; ?>
            </div>
        </div>
    </div>
</section><!--====== End Banner Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-10' ) : 
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');   
?>
<!--====== Start Special Offer Section ======-->
<section class="special-offer-section  pt-120 pb-90 gray-bg pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-50 wow fadeInDown">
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
                    <p class="pf-el-des"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <!--=== Special Off Slider ===-->
        <div class="special-off-slider wow fadeInUp">
            <?php foreach ($settings['feature_list'] as $item) : 
            
            if ( !empty($item['menu_image']['url']) ) {
                $menu_image = !empty($item['menu_image']['id']) ? wp_get_attachment_image_url( $item['menu_image']['id'], 'full') : $item['menu_image']['url'];
                $menu_image_alt = get_post_meta($item["menu_image"]["id"], "_wp_attachment_image_alt", true);
            }
            if ( !empty($item['bg_image2']['url']) ) {
                $bg_image2 = !empty($item['bg_image2']['id']) ? wp_get_attachment_image_url( $item['bg_image2']['id'], 'full') : $item['bg_image2']['url'];
                $bg_image2_alt = get_post_meta($item["bg_image2"]["id"], "_wp_attachment_image_alt", true);
            }
                
            ?>
            <!--=== Special Off Item ===-->
            <div class="special-off-item text-center mb-40">
                
                <?php if(!empty($bg_image2)) : ?>
                <div class="sp-shape">
                    <img src="<?php echo esc_url($bg_image2)?>" alt="<?php echo esc_attr($bg_image2_alt)?>">
                </div>
                <?php endif; ?>
                <div class="item-title">
                    <?php if(!empty($item['tp_feature_title'])) : ?>
                        <h4 class="pf-el-rep-title"><?php echo pf_kses($item['tp_feature_title'])?></h4>
                        <?php endif; ?>
                </div>
                <?php if(!empty($menu_image)) : ?>
                <div class="image">
                    <img src="<?php echo esc_url($menu_image)?>" alt="<?php echo esc_attr($menu_image_alt)?>">
                </div>
                <?php endif; ?>
                <div class="content">
                    <?php if(!empty($item['tp_feature_description'])) : ?>
                        <p class="pf-el-rep-des"><?php echo pf_kses($item['tp_feature_description'])?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Special Offer Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-11' ) : 
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');   
?>

 <!--====== Start Gallery Section ======-->
<section class="insta-gallery-section padl0 pf-el-section">
    <!--=== Gallery Wrapper ===-->
    <div class="instagram-wrapper wow fadeInDown">
        <!--=== Instagram Slider ===-->
        <div class="instagram-slider-one">

            <?php foreach ($settings['feature_list'] as $item) : 
            if ('2' == $item['tp_btn_link_type']) {
                $link = get_permalink($item['tp_btn_page_link']);
                $target = '_self';
                $rel = 'nofollow';
            } else {
                $link = !empty($item['tp_btn_link']['url']) ? $item['tp_btn_link']['url'] : '';
                $target = !empty($item['tp_btn_link']['is_external']) ? '_blank' : '';
                $rel = !empty($item['tp_btn_link']['nofollow']) ? 'nofollow' : '';
            }
            // shape image
            if ( !empty($item['tp_gallery_image']['url']) ) {
                $tp_gallery_image = !empty($item['tp_gallery_image']['id']) ? wp_get_attachment_image_url( $item['tp_gallery_image']['id'], 'full') : $item['tp_gallery_image']['url'];
                $tp_gallery_image_alt = get_post_meta($item["tp_gallery_image"]["id"], "_wp_attachment_image_alt", true);
            }

            ?>
            <?php if(!empty($tp_gallery_image)) : ?>
            <!--=== Gallery Item ===-->
            <div class="gallery-item style-one pf-el-section">
                <div class="gallery-img">
                    <img src="<?php echo esc_url($tp_gallery_image)?>" alt="<?php echo esc_attr($tp_gallery_image_alt)?>">
                    <div class="hover-content">
                        <a href="<?php echo esc_url($tp_gallery_image)?>" class="insta-icon">
                            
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
                    
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Gallery Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-12' ) : 

    if ( !empty($settings['food_item_image_BG']['url']) ) {
        $food_item_image_BG = !empty($settings['food_item_image_BG']['id']) ? wp_get_attachment_image_url( $settings['food_item_image_BG']['id'], 'full') : $settings['food_item_image_BG']['url'];
        $food_item_image_BG_alt = get_post_meta($settings["food_item_image_BG"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['food_item_image_Main']['url']) ) {
        $food_item_image_Main = !empty($settings['food_item_image_Main']['id']) ? wp_get_attachment_image_url( $settings['food_item_image_Main']['id'], 'full') : $settings['food_item_image_Main']['url'];
        $food_item_image_Main_alt = get_post_meta($settings["food_item_image_Main"]["id"], "_wp_attachment_image_alt", true);
    }

    $this->add_render_attribute('title_args', 'class', ' pf-el-title'); 
    
     // Link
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
?>

<!--====== Start Banner Section ======-->
<section class="banner-section pt-130 pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Foodix Banner ===-->
                <div class="foodix-banner-item style-three mb-30 wow fadeInDown">
                    <div class="banner-inner-wrap bg_cover" style="background-image: url(<?php echo esc_url($food_item_image_BG)?>);">
                        <?php if(!empty($food_item_image_Main)) : ?>
                        <div class="banner-img"><img src="<?php echo esc_url($food_item_image_Main)?>" alt="<?php echo esc_attr($food_item_image_Main_alt)?>"></div>
                        <?php endif; ?>
                        <div class="banner-content">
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
                            <p class="pf-el-des"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                            <?php endif; ?>

                            <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_banner_btn_text']); ?></a>
                        </div>
                    </div>
                </div>
            </div>

            <?php foreach ($settings['feature_list'] as $item) : 
            if ('2' == $item['tp_btn_link_type']) {
                $link = get_permalink($item['tp_btn_page_link']);
                $target = '_self';
                $rel = 'nofollow';
            } else {
                $link = !empty($item['tp_btn_link']['url']) ? $item['tp_btn_link']['url'] : '';
                $target = !empty($item['tp_btn_link']['is_external']) ? '_blank' : '';
                $rel = !empty($item['tp_btn_link']['nofollow']) ? 'nofollow' : '';
            }
            // shape image
            if ( !empty($item['menu_image']['url']) ) {
                $menu_image = !empty($item['menu_image']['id']) ? wp_get_attachment_image_url( $item['menu_image']['id'], 'full') : $item['menu_image']['url'];
                $menu_image_alt = get_post_meta($item["menu_image"]["id"], "_wp_attachment_image_alt", true);
            }
            if ( !empty($item['bg_image2']['url']) ) {
                $bg_image2 = !empty($item['bg_image2']['id']) ? wp_get_attachment_image_url( $item['bg_image2']['id'], 'full') : $item['bg_image2']['url'];
                $bg_image2_alt = get_post_meta($item["bg_image2"]["id"], "_wp_attachment_image_alt", true);
            }
            ?>
                <div class="col-xl-6">
                    <!--=== Foodix Banner ===-->
                    <div class="foodix-banner-item style-three mb-30 wow fadeInUp">
                        <div class="banner-inner-wrap bg_cover" style="background-image: url(<?php echo esc_attr($menu_image)?>);">
                            <?php if(!empty($bg_image2)) : ?>
                            <div class="banner-img">
                                <img src="<?php echo esc_url($bg_image2)?>" alt="<?php echo esc_attr($bg_image2_alt)?>">
                            </div>
                            <?php endif; ?>

                            <div class="banner-content">
                                <?php if(!empty($item['offer_sub_title'])) : ?>
                                <span class="pf-el-subtitle"><?php echo pf_kses($item['offer_sub_title'])?></span>
                                <?php endif; ?>
                                <?php if(!empty($item['tp_feature_title'])) : ?>
                                <h3 class="pf-el-rep-title"><?php echo pf_kses($item['tp_feature_title'])?></h3>
                                <?php endif; ?>
                                <?php if(!empty($item['tp_feature_description'])) : ?>
                                <p class="pf-el-rep-des"><?php echo pf_kses($item['tp_feature_description'])?></p>
                                <?php endif; ?>
                                <?php if(!empty($item['tp_btn_btn_text'])) : ?>
                                <a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>" class="theme-btn style-one pf-el-btn"><?php echo pf_kses($item['tp_btn_btn_text']); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Banner Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-13' ) : 

    $this->add_render_attribute('title_args', 'class', 'pf-el-title');   

    // shape image
    if ( !empty($settings['tp_bg_offer_image']['url']) ) {
        $tp_bg_offer_image = !empty($settings['tp_bg_offer_image']['id']) ? wp_get_attachment_image_url( $settings['tp_bg_offer_image']['id'], $settings['tp_bg_offer_image_size']) : $settings['tp_bg_offer_image']['url'];
        $tp_bg_offer_image_alt = get_post_meta($settings["tp_bg_offer_image"]["id"], "_wp_attachment_image_alt", true);
    }

?>

<!--====== Start Choose Food Section ======-->
<section class="choose-your-food-section pt-120 pb-100 pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title text-center mb-55 wow fadeInDown">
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
                    <p class="pf-el-des"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="row">

            <?php foreach ($settings['feature_list'] as $item) : 
            // btn Link
            if ('2' == $item['tp_btn_link_type']) {
                $link = get_permalink($item['tp_btn_page_link']);
                $target = '_self';
                $rel = 'nofollow';
            } else {
                $link = !empty($item['tp_btn_link']['url']) ? $item['tp_btn_link']['url'] : '';
                $target = !empty($item['tp_btn_link']['is_external']) ? '_blank' : '';
                $rel = !empty($item['tp_btn_link']['nofollow']) ? 'nofollow' : '';
            }
            // shape image
            if ( !empty($item['menu_image']['url']) ) {
                $menu_image = !empty($item['menu_image']['id']) ? wp_get_attachment_image_url( $item['menu_image']['id'], 'full') : $item['menu_image']['url'];
                $menu_image_alt = get_post_meta($item["menu_image"]["id"], "_wp_attachment_image_alt", true);
            }
            ?>

            <div class="col-xl-4 col-md-6 col-sm-12">
                <div class="menu-item style-six mb-30 text-center wow fadeInUp">
                    <?php if( !empty($menu_image) ) : ?>
                    <div class="menu-thumbnail">
                        <img src="<?php echo esc_url($menu_image)?>" alt="<?php echo esc_attr($menu_image_alt)?>">
                    </div>
                    <?php endif; ?>
                    <div class="menu-info">
                        <?php if ( ! empty( $item['tp_feature_title'] ) ) : ?>
                            <h3 class="pf-el-rep-title title"><a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses( $item['tp_feature_title'] ); ?></a></h3>
                        <?php endif; ?>

                        <?php if ( ! empty( $item['choose_rep_des'] ) ) : ?>
                        <p class="pf-el-rep-des"><?php echo pf_kses( $item['choose_rep_des'] ); ?></p>
                        <?php endif; ?>

                        <?php if ( ! empty( $item['tp_feature_price'] ) ) : ?>
                            <p class="price pf-el-rep-price"><?php echo esc_html($item['tp_feature_price'])?></p>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Choose Food Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-14' ) : 

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');   


    // shape image
    if ( !empty($settings['menuThumbnail_image']['url']) ) {
        $menuThumbnail_image = !empty($settings['menuThumbnail_image']['id']) ? wp_get_attachment_image_url( $settings['menuThumbnail_image']['id'], 'full') : $settings['menuThumbnail_image']['url'];
        $menuThumbnail_image_alt = get_post_meta($settings["menuThumbnail_image"]["id"], "_wp_attachment_image_alt", true);
    }

?>

<!--====== Start Menu Section ======-->
<section class="menu-section pt-120 pb-80 pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-50 wow fadeInDown">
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
                        <p class="pf-el-des"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-xl-6">
                <!--=== Section Content Box ===-->
                <div class="section-content-box mb-50">
                    <?php foreach ( $settings['feature_list'] as $item ) : ?>
                    <div class="menu-item style-two mb-40 wow fadeInUp">
                        <div class="menu-info">
                            <?php if( !empty($item['tp_feature_title']) ) : ?>
                                <h4 class="pf-el-rep-title">
                                    <?php echo pf_kses( $item['tp_feature_title'] ?? '' ); ?> 
                                    <span class="price pf-el-rep-price"><?php echo pf_kses( $item['menu_price'] ?? '' ) ?></span>
                                </h4>
                            <?php endif; ?>

                            <?php if( !empty($item['tp_feature_description']) ) : ?>
                                <p class="pf-el-rep-des"><?php echo pf_kses( $item['tp_feature_description'] ?? '' ); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                </div>
            </div>
            <div class="col-xl-6">
                <!--=== Section Image Box ===-->
                <?php if(!empty($menuThumbnail_image)) : ?>
                <div class="section-image-box style-two mb-50 text-end wow fadeInRight">
                    <div class="image-box">
                        <img src="<?php echo esc_url($menuThumbnail_image)?>" alt="<?php echo esc_attr($menuThumbnail_image_alt)?>">
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section><!--====== End Menu Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-15' ) : 

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');   

?>

 <!--====== Start Pricing Section ======-->
<section class="pricing-section pt-120 pb-90 pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                 <div class="section-title text-center mb-50 wow fadeInDown">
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
                        <p class="pf-el-des"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <?php foreach ($settings['feature_list'] as $item) : 
            // btn Link
            if ('2' == $item['tp_btn_link_type']) {
                $link = get_permalink($item['tp_btn_page_link']);
                $target = '_self';
                $rel = 'nofollow';
            } else {
                $link = !empty($item['tp_btn_link']['url']) ? $item['tp_btn_link']['url'] : '';
                $target = !empty($item['tp_btn_link']['is_external']) ? '_blank' : '';
                $rel = !empty($item['tp_btn_link']['nofollow']) ? 'nofollow' : '';
            }

            ?>
            <div class="col-xl-4 col-md-6 col-sm-12">
                <!--=== Pricing Item ===-->
                <div class="pricing-item style-one mb-40 wow fadeInUp" data-wow-delay=".25s">
                    <div class="pricing-head">
                        <?php if(!empty($item['offer_sub_title'])) : ?>
                        <span class="title pf-el-rep-subtitle"><?php echo pf_kses($item['offer_sub_title'])?></span>
                        <?php endif; ?>
                        <?php if(!empty($item['tp_feature_price'])) : ?>
                        <h2 class="price pf-el-rep-price"><?php echo pf_kses($item['tp_feature_price'])?><span class="duration pf-el-rep-monthYear"><?php echo pf_kses($item['month_year_text'])?></span></h2>
                        <?php endif; ?>
                    </div>
                    
                    <div class="pricing-body">
                        <?php if(!empty($item['tp_feature_description'])) : ?>
                            <div class="pf-el-rep-des"><?php echo pf_kses($item['tp_feature_description'])?></div>
                        
                        <?php endif; ?>
                        
                        <?php if(!empty($item['tp_btn_btn_text'])) : ?>
                        <a href="<?php echo esc_url($link); ?>" class="theme-btn style-two pf-el-btn_getStart" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>" class="theme-btn style-two"><?php echo pf_kses($item['tp_btn_btn_text'])?></a>
                        <?php endif; ?> 
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Pricing Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-16' ) : 
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');   
?>
 <!--====== Start Instagram Gallery Section ======-->
<section class="insta-gallery-section pf-el-section">
    <!--=== Start Instagram Gallery Section ===-->
    <div class="instagram-wrapper gray-bg pt-20 pb-20 wow fadeInDown">
        <div class="container-fluid">
            <!--=== Start Instagram Gallery Section ===-->
            <div class="instagram-slider-two">
                <?php foreach ($settings['feature_list'] as $item) : 

                // shape image
                if ( !empty($item['tp_gallery_image']['url']) ) {
                    $tp_gallery_image = !empty($item['tp_gallery_image']['id']) ? wp_get_attachment_image_url( $item['tp_gallery_image']['id'], 'full') : $item['tp_gallery_image']['url'];
                    $tp_gallery_image_alt = get_post_meta($item["tp_gallery_image"]["id"], "_wp_attachment_image_alt", true);
                }

                ?>
                <?php if(!empty($tp_gallery_image)) : ?>
                <!--=== Gallery Item ===-->
                <div class="gallery-item style-one">
                    <div class="gallery-img">
                        <img src="<?php echo esc_url($tp_gallery_image)?>" alt="<?php echo esc_attr($tp_gallery_image_alt)?>">
                        <div class="hover-content">
                            <a href="<?php echo esc_url($tp_gallery_image)?>" class="insta-icon img-popup">
                                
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
                            
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section><!--====== End Instagram Gallery Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-17' ) : 
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');   
?>
<!--====== Start Menu Section ======-->
<section class="kebab-menu-section pt-80 pb-90 home-four pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-45 wow fadeInDown">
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
                        <p class="pf-el-des"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <!--=== Menu Slider One ==-->
        <div class="menu-slider-one wow fadeInUp">
            <?php foreach ($settings['feature_list'] as $item) : 
            // btn Link
            if ('2' == $item['tp_btn_link_type']) {
                $link = get_permalink($item['tp_btn_page_link']);
                $target = '_self';
                $rel = 'nofollow';
            } else {
                $link = !empty($item['tp_btn_link']['url']) ? $item['tp_btn_link']['url'] : '';
                $target = !empty($item['tp_btn_link']['is_external']) ? '_blank' : '';
                $rel = !empty($item['tp_btn_link']['nofollow']) ? 'nofollow' : '';
            }
            // shape image
            if ( !empty($item['menu_image']['url']) ) {
                $menu_image = !empty($item['menu_image']['id']) ? wp_get_attachment_image_url( $item['menu_image']['id'], 'full') : $item['menu_image']['url'];
                $menu_image_alt = get_post_meta($item["menu_image"]["id"], "_wp_attachment_image_alt", true);
            }
            ?>
            <!--===  Menu Item  ===-->
            <div class="menu-item style-nine mb-40">
                <div class="menu-thumbnail">
                    <?php if( !empty($menu_image) ) : ?>
                        <img src="<?php echo esc_url($menu_image)?>" alt="<?php echo esc_attr($menu_image_alt)?>">
                    <?php endif; ?>
                    <div class="hover-content">
                        <div class="menu-content-wrap">
                            <div class="menu-info">
                            <?php if ( ! empty( $item['tp_feature_title'] ) ) : ?>
                                <h3 class="pf-el-rep-title title"><a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses( $item['tp_feature_title'] ); ?></a></h3>
                            <?php endif; ?>
                            <?php if ( ! empty( $item['menu_price'] ) ) : ?>
                                <p class="price pf-el-rep-price"><?php echo esc_html($item['menu_price'])?></p>
                            <?php endif; ?>
                            </div>
                            <?php if(!empty($link)) :?>
                            <div class="menu-button">
                                <a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>" class="cart-buttonn">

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

                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Menu Section ======-->

<?php else:

 // Link
    if ('2' == $settings['tp_cta_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_cta_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_cta_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_cta_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
        }
    } 
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');   

    // Food Item image
    if ( !empty($settings['food_item_image_1']['url']) ) {
        $food_item_image_1 = !empty($settings['food_item_image_1']['id']) ? wp_get_attachment_image_url( $settings['food_item_image_1']['id'], $settings['food_item_image_size_size']) : $settings['food_item_image_1']['url'];
        $food_item_image_1_alt = get_post_meta($settings["food_item_image_1"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['food_item_image_2']['url']) ) {
        $food_item_image_2 = !empty($settings['food_item_image_2']['id']) ? wp_get_attachment_image_url( $settings['food_item_image_2']['id'], $settings['food_item_image_size_size']) : $settings['food_item_image_2']['url'];
        $food_item_image_2_alt = get_post_meta($settings["food_item_image_2"]["id"], "_wp_attachment_image_alt", true);
    }
    if ( !empty($settings['food_item_image_3']['url']) ) {
        $food_item_image_3 = !empty($settings['food_item_image_3']['id']) ? wp_get_attachment_image_url( $settings['food_item_image_3']['id'], $settings['food_item_image_size_size']) : $settings['food_item_image_3']['url'];
        $food_item_image_3_alt = get_post_meta($settings["food_item_image_3"]["id"], "_wp_attachment_image_alt", true);
    }
?>
 <!--====== Start Food Section ======-->
<section class="home-four pf-el-section"> 
    <div class="our-food-section pt-130 pf-el-section">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-md-6">
                    <!--=== Section Title ===-->
                    <div class="section-title mb-50 wow fadeInDown">
                        <?php if(!empty($settings['choose_sub_title'])) : ?>
                        <span class="sub-title pf-el-subtitle">
                            
                        <?php if($settings['tp_box_icon_type'] == 'icon') : ?>
                        <?php if (!empty($settings['tp_box_icon']) || !empty($settings['tp_box_selected_icon']['value'])) : ?>
                        <span class="pf-el-head-icon d-flex">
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
                        <p class="pf-el-des"><?php echo pf_kses($settings['choose_title_des'])?></span></p>
                        <?php endif; ?>

                    </div>
                    <!--=== Food Item ===-->
                    <?php if(!empty($food_item_image_1)) : ?>
                    <div class="food-item mb-50">
                        <div class="food-thumbnail wow fadeInUp">
                            <img src="<?php echo esc_url($food_item_image_1)?>" alt="<?php echo esc_attr($food_item_image_1_alt)?>">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="col-xl-4 col-md-6">
                    <!--=== Food Item ===-->
                    <?php if(!empty($food_item_image_2)) : ?>
                    <div class="food-item mb-50 wow fadeInDown">
                        <div class="food-thumbnail">
                            <img src="<?php echo esc_url($food_item_image_2)?>" alt="<?php echo esc_attr($food_item_image_2_alt)?>">
                        </div>
                    </div>
                    <?php endif; ?>
                    <!--=== Order Item ===-->
                    <div class="iconic-info-box style-two mb-50 wow fadeInUp">
                        <div class="icon pf-el-rep-button-icon">
                            <i class="far fa-phone-alt"></i>
                        </div>
                        <div class="content">
                            <?php if( !empty($settings['tp_cta_title_text']) ) : ?>
                            <h4 class="title pf_cta_title"><?php echo pf_kses($settings['tp_cta_title_text'])?></h4>
                            <?php endif; ?>
                            <?php if( !empty($settings['tp_cta_number']) ) : ?>
                            <h4><a class="phone_cta" href="tel:<?php echo esc_attr($settings['tp_cta_number_url'])?>"><?php echo pf_kses($settings['tp_cta_number'])?></a></h4>
                            <?php endif; ?>
                            <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_cta_btn_text']); ?></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-12">
                    <!--=== Food Item ===-->
                    <?php if(!empty($food_item_image_3)) : ?>
                    <div class="food-item mb-50 wow fadeInRight">
                        <div class="food-thumbnail">
                            <img src="<?php echo esc_url($food_item_image_3)?>" alt="<?php echo esc_attr($food_item_image_3_alt)?>">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div><!--====== End Food Section ======-->
</section>
<?php endif; 
        
	}
}

$widgets_manager->register( new TP_Features() );