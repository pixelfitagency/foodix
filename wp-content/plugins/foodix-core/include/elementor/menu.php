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
class PF_Menu extends Widget_Base {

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
		return 'menu';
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
		return __( 'Menu', 'foodix' );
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
                    // 'layout-3' => esc_html__('Layout 3', 'foodix'),
                    // 'layout-4' => esc_html__('Layout 4', 'foodix'),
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
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-10','layout-12','layout-13','layout-14','layout-15']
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
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-12'],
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
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-12']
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
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-12']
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
                        'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-12']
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
                        'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-12']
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
                'default'     => esc_html__( 'Discover sustainable farming methods and technology innovations that boost productivity while protecting the environment for a healthier.', 'foodix' ),
                'label_block' => true,
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-6','layout-7','layout-12','layout-13','layout-14','layout-15']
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
                    'tp_design_style' => ['layout-1','layout-2','layout-3','layout-4','layout-5','layout-6','layout-7','layout-8','layout-9','layout-10','layout-11','layout-12','layout-13','layout-14','layout-15','layout-16']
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
                'label' => esc_html__('Price', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXT,
                'default' => '$25.50',
                'placeholder' => esc_html__('Menu Price', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_1','style_2','style_7','style_14'],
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
                    'repeater_condition' => ['style_1','style_2','style_3','style_4','style_5','style_6','style_7','style_8','style_9','style_10','style_12','style_13','style_14'],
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
                    'repeater_condition' => ['style_1','style_2','style_10','style_12','style_14','style_15'],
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
                    'repeater_condition' => ['style_10', 'style_20'],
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
                    'repeater_condition' => ['style_10', 'style_20'],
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
                    'repeater_condition' => ['style_10', 'style_20'],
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
                        'repeater_condition' => ['style_10', 'style_20'],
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
                        'repeater_condition' => ['style_10', 'style_20'],
                    ]
                ]
            );
        }
        $repeater->add_control(
            'menu_image',
            [
                'label' => esc_html__('Menu Image', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'repeater_condition' => ['style_1','style_2','style_6','style_7','style_9','style_10','style_12','style_13'],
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
                    'repeater_condition' => ['style_1','style_2','style_6','style_7','style_9','style_12','style_15'],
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
                    'repeater_condition' => ['style_1','style_2','style_6','style_7','style_9','style_12','style_15'],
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
                    'repeater_condition' => ['style_1','style_2','style_6','style_7','style_9','style_12','style_15'],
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
                    'repeater_condition' => ['style_1','style_2','style_6','style_7','style_9','style_12','style_15'],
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
                    'tp_design_style' => 'layout-100'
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
        $this->tp_button_render('cta', 'CTA Button', 'layout-100'); 

        // Food Item Image
        $this->start_controls_section(
            'menu_Thumb_image',
            [
                'label' => esc_html__('Thumbnail', 'foodix'),
                'condition' => [
                    'tp_design_style' => ['layout-1','layout-2']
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
        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'thumbnail_menu',
                'default' => 'full',
                'exclude' => [
                    'custom'
                ],
                
            ]
        );
        $this->end_controls_section();


	}

    // style_tab_content
    protected function style_tab_content(){
        $this->tp_section_style_controls('feature_section', 'Section - Style', '.pf-el-section');
        
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title', ['layout-1', 'layout-2', 'layout-3','layout-4','layout-6','layout-7','layout-10','layout-12','layout-13','layout-14','layout-15']);
        $this->tp_icon_style('header_icon', 'Section Icon/Image/SVG', '.pf-el-head-icon', ['layout-1','layout-2', 'layout-3','layout-4','layout-6','layout-7','layout-10','layout-12','layout-13','layout-14','layout-15']);

        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle', ['layout-1','layout-2', 'layout-3','layout-4','layout-6','layout-7','layout-10','layout-12','layout-13','layout-14','layout-15']);
        $this->tp_basic_style_controls('section_des', 'Section - Description', '.pf-el-des', ['layout-1','layout-2', 'layout-3'.'layout-4','layout-6','layout-7','layout-10','layout-12','layout-13','layout-14','layout-15']);



        // Repeater
        // $this->tp_icon_style('rep_cart_icon_style', 'Repeater Icon/Image/SVG', '.pf-el-rep-icon_cart', 'layout-70');
        // $this->tp_icon_style('rep_icon_style', 'Repeater Icon/Image/SVG', '.pf-el-rep-icon', ['layout-20','layout-30','layout-80']);
        $this->tp_basic_style_controls('rep_title_style', 'Repeater Title', '.pf-el-rep-title', ['layout-1','layout-2']);
        $this->tp_basic_style_controls('rep_des_style', 'Repeater Description', '.pf-el-rep-des', ['layout-1','layout-2',]);
        $this->tp_basic_style_controls('rep_price_style', 'Repeater Price', '.pf-el-rep-price', ['layout-1','layout-2']);


        //$this->tp_link_controls_style('section_offer_btn', 'Section - Button', '.pf-el-offer-btn', 'layout-1');

        $this->tp_link_controls_style('section_get_start', 'Button', '.pf-el-btn_getStart', 'layout-150');

        // $this->tp_basic_style_controls('Get_online_order_now', 'Get online order now', '.pf_cta_title', 'layout-1');
        // $this->tp_basic_style_controls('phone_number', 'Phone Number', '.phone_cta', 'layout-1');
        // $this->tp_icon_style('rep_avatar_style', 'CTA Icon/Image/SVG', '.pf-el-rep-button-icon', 'layout-1');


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
    if ( !empty($settings['menuThumbnail_image']['url']) ) {
        $menuThumbnail_image = !empty($settings['menuThumbnail_image']['id']) ? wp_get_attachment_image_url( $settings['menuThumbnail_image']['id'], $settings['thumbnail_menu_size']) : $settings['menuThumbnail_image']['url'];
        $menuThumbnail_image_alt = get_post_meta($settings["menuThumbnail_image"]["id"], "_wp_attachment_image_alt", true);
    }

?>

<!--====== Start Menu Section ======-->
<section class="menu-page-section pt-110 pb-80 pf-el-section">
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
            <div class="col-xl-6">
                <div class="menu-item-list">
                    <?php foreach ($settings['feature_list'] as $item) : 

                    if ( !empty($item['menu_image']['url']) ) {
                        $menu_image = !empty($item['menu_image']['id']) ? wp_get_attachment_image_url( $item['menu_image']['id'], 'full') : $item['menu_image']['url'];
                        $menu_image_alt = get_post_meta($item["menu_image"]["id"], "_wp_attachment_image_alt", true);
                    }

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
                    <div class="menu-item style-three mb-30 wow fadeInUp">
                        <?php if(!empty($menu_image)) : ?>
                        <div class="menu-thumbnail">
                            <img src="<?php echo esc_url($menu_image)?>" alt="<?php echo esc_attr($menu_image_alt)?>">
                        </div>
                        <?php endif; ?>
                        <div class="menu-info">
                            <?php if(!empty($item['tp_feature_title'])) : ?>
                            <h4 class="title pf-el-rep-title"><a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses($item['tp_feature_title'])?></a></h4>
                            <?php endif; ?>
                            <?php if(!empty($item['tp_feature_description'])) : ?>
                            <p class="pf-el-rep-des"><?php echo pf_kses($item['tp_feature_description'])?></p>
                            <?php endif; ?>
                            <?php if(!empty($item['menu_price'])) : ?>
                            <p class="price pf-el-rep-price"><?php echo pf_kses($item['menu_price'])?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-xl-6">
                <?php if(!empty($menuThumbnail_image)) : ?>
                <div class="menu-image-box mb-50 wow fadeInLeft">
                    <img src="<?php echo esc_url($menuThumbnail_image)?>" alt="<?php echo esc_attr($menuThumbnail_image_alt)?>">
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section><!--====== End Menu Section ======-->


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




<?php elseif ( $settings['tp_design_style']  == 'layout-4' ) : 

    $this->add_render_attribute('title_args', 'class', 'pf-el-title');   

    // shape image
    if ( !empty($settings['tp_bg_offer_image']['url']) ) {
        $tp_bg_offer_image = !empty($settings['tp_bg_offer_image']['id']) ? wp_get_attachment_image_url( $settings['tp_bg_offer_image']['id'], $settings['tp_bg_offer_image_size']) : $settings['tp_bg_offer_image']['url'];
        $tp_bg_offer_image_alt = get_post_meta($settings["tp_bg_offer_image"]["id"], "_wp_attachment_image_alt", true);
    }

?>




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
    if ( !empty($settings['menuThumbnail_image']['url']) ) {
        $menuThumbnail_image = !empty($settings['menuThumbnail_image']['id']) ? wp_get_attachment_image_url( $settings['menuThumbnail_image']['id'], $settings['thumbnail_menu_size']) : $settings['menuThumbnail_image']['url'];
        $menuThumbnail_image_alt = get_post_meta($settings["menuThumbnail_image"]["id"], "_wp_attachment_image_alt", true);
    }

?>
<!--====== Start Menu Section ======-->
<section class="menu-page-section gray-bg pt-110 pb-80 pf-el-section">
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
            <div class="col-xl-6">
                <?php if(!empty($menuThumbnail_image)) : ?>
                <div class="menu-image-box mb-50 wow fadeInLeft">
                    <img src="<?php echo esc_url($menuThumbnail_image)?>" alt="<?php echo esc_attr($menuThumbnail_image_alt)?>">
                </div>
                <?php endif; ?>
            </div>
            <div class="col-xl-6">
                <div class="menu-item-list">
                    <?php foreach ($settings['feature_list'] as $item) : 

                    if ( !empty($item['menu_image']['url']) ) {
                        $menu_image = !empty($item['menu_image']['id']) ? wp_get_attachment_image_url( $item['menu_image']['id'], 'full') : $item['menu_image']['url'];
                        $menu_image_alt = get_post_meta($item["menu_image"]["id"], "_wp_attachment_image_alt", true);
                    }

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
                    <div class="menu-item style-three mb-30 wow fadeInUp">
                        <?php if(!empty($menu_image)) : ?>
                        <div class="menu-thumbnail">
                            <img src="<?php echo esc_url($menu_image)?>" alt="<?php echo esc_attr($menu_image_alt)?>">
                        </div>
                        <?php endif; ?>
                        <div class="menu-info">
                            <?php if(!empty($item['tp_feature_title'])) : ?>
                            <h4 class="title pf-el-rep-title"><a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses($item['tp_feature_title'])?></a></h4>
                            <?php endif; ?>
                            <?php if(!empty($item['tp_feature_description'])) : ?>
                            <p class="pf-el-rep-des"><?php echo pf_kses($item['tp_feature_description'])?></p>
                            <?php endif; ?>
                            <?php if(!empty($item['menu_price'])) : ?>
                            <p class="price pf-el-rep-price"><?php echo pf_kses($item['menu_price'])?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Menu Section ======-->
<?php endif; 
        
	}
}

$widgets_manager->register( new PF_Menu() );