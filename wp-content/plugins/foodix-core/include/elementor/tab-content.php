<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class Tab_Content extends Widget_Base {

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
		return 'tab_content';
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
		return __( 'Tab Content', 'foodix' );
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
            '_tab_content',
            [
                'label' => esc_html__( 'Tab Content', 'foodix' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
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
            'tab_content_title', [
                'label' => esc_html__( 'Title', 'foodix' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'This is Tab title' , 'foodix' ),
                'label_block' => true,
            ]
        );
                $repeater->add_control(
                    'tp_features_link_switcher',
                    [
                        'label' => esc_html__( 'Add Title link', 'tpcore' ),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'label_on' => esc_html__( 'Yes', 'tpcore' ),
                        'label_off' => esc_html__( 'No', 'tpcore' ),
                        'return_value' => 'yes',
                        'default' => 'yes',
                        'separator' => 'before',
                        'condition' => [
                        'repeater_condition' => 'style_5',
                    ]
                    ]
                );

                $repeater->add_control(
                    'tp_features_link_type',
                    [
                        'label' => esc_html__( 'Title Link Type', 'tpcore' ),
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'options' => [
                            '1' => 'Custom Link',
                            '2' => 'Internal Page',
                        ],
                        'default' => '1',
                        'condition' => [
                            'tp_features_link_switcher' => 'yes',
                            'repeater_condition' => 'style_5',
                            
                        ]
                    ]
                );
                $repeater->add_control(
                    'tp_features_link',
                    [
                        'label' => esc_html__( 'Title link', 'tpcore' ),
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
                            'repeater_condition' => 'style_5',
                        ]
                    ]
                );
                $repeater->add_control(
                    'tp_features_page_link',
                    [
                        'label' => esc_html__( 'Select Title Link Page', 'tpcore' ),
                        'type' => \Elementor\Controls_Manager::SELECT2,
                        'label_block' => true,
                        'options' => tp_get_all_pages(),
                        'condition' => [
                            'tp_features_link_type' => '2',
                            'tp_features_link_switcher' => 'yes',
                            'repeater_condition' => 'style_5',
                        ]
                    ]
                );
        $repeater->add_control(
            'tab_content_description',
            [
                'label' => esc_html__('Description', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Savor the exceptional with our NEW Steak! Discover succulence redefined.',
                'label_block' => true,
            ]
        );
        $repeater->add_control(
            'tp_tab_price',
            [
                'label' => esc_html__('Price', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('$79.00', 'foodix'),
                'placeholder' => esc_html__('Type Price', 'foodix'),
                'label_block' => true,
            ]
        );
        $repeater->add_control(
            'tab_content_product_image',
            [
                'label' => esc_html__('Upload Image', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );
        $repeater->add_control(
            'tab_content_product_image_hover',
            [
                'label' => esc_html__('Upload Image For BG Hover', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'repeater_condition' => 'style_2',
                ]
            ]
        );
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
                    'repeater_condition' => ['style_1','style_2','style_3','style_4','style_5','style_7','style_9'],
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
                    'repeater_condition' => ['style_3','style_5','style_12'],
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
                    'repeater_condition' => ['style_1','style_2','style_3','style_4','style_5','style_7','style_9'],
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
                    'repeater_condition' => ['style_1','style_2','style_3','style_4','style_5','style_7','style_9'],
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
                    'repeater_condition' => ['style_1','style_2','style_3','style_4','style_5','style_7','style_9'],
                ]
            ]
        );
        $repeater->add_control(
            'rating_value',
            [
                'label'   => esc_html__( 'Rating)', 'textdomain' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    '1' => '1 Star',
                    '2' => '2 Stars',
                    '3' => '3 Stars',
                    '4' => '4 Stars',
                    '5' => '5 Stars',
                ],
                'default' => '5',
                'condition' => [
                    'repeater_condition' => ['style_1','style_5',]
                ]
            ]
        );
        $repeater->add_control(
            'menu_rating_text',
            [
                'label' => esc_html__('Rating number', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('300', 'foodix'),
                'placeholder' => esc_html__('Type Text', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => 'style_5'
                ]
            ]
        );
        $this->add_control(
            'tab_content_item',
            [
                'label' => esc_html__( 'Repeater Tab Content', 'foodix' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'tab_content_title' => esc_html__( 'This is accordion item title #1', 'foodix' ),
                    ],
                    [
                        'tab_content_title' => esc_html__( 'This is accordion item title #2', 'foodix' ),
                    ],
                    [
                        'tab_content_title' => esc_html__( 'This is accordion item title #3', 'foodix' ),
                    ],
                    
                ],
                'title_field' => '{{{ tab_content_title }}}',
            ]
        );
        $this->end_controls_section();

		$this->start_controls_section(
            '_accordion_thumb',
            [
                'label' => esc_html__( 'Thumb', 'foodix' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'tp_design_style' => 'layout-20'
                ]
            ]
        );

        $this->add_control(
            'accordion_image',
            [
                'label' => esc_html__( 'Thumb Image', 'foodix' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'thumbnail_size',
                'default' => 'thumbnail',
                'exclude' => ['custom'],
                'separator' => 'none',
                'condition' => [
                    'tp_design_style' => 'layout-1'
                ]
            ]
        );
        $this->end_controls_section();
        // section column
        $this->tp_columns('col', ['layout-1','layout-2','layout-3','layout-4','layout-5']);
        
	}

	protected function style_tab_content(){
		$this->tp_section_style_controls('faq_section', 'Section - Style', '.pf-el-section');
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle', ['layout-10','layout-20']);
        $this->tp_icon_style('title_icon', 'Section Icon/Image/SVG', '.pf-el-section-icon', ['layout-1','layout-20']);

        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title', ['layout-1','layout-2','layout-3','layout-4','layout-5']);
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content', ['layout-1','layout-2','layout-3','layout-4','layout-5']);
        # repeater 
        $this->tp_basic_style_controls('rep_title_style', 'Price', '.pf-el-rep-price', ['layout-1', 'layout-2', 'layout-3','layout-4','layout-5']);
        //$this->tp_basic_style_controls('rep_des_style', 'Faq Description', '.pf-el-rep-des', ['layout-1', 'layout-2', 'layout-3']);
        $this->tp_link_controls_style('section_btn', 'Button', '.pf-el-btn', ['layout-3','layout-5']);
        $this->tp_icon_style('cart_icon', 'Cart Icon/Image/SVG', '.pf-el-section-cart-icon', ['layout-1','layout-20']);
        $this->tp_icon_style('cart_icon_rrating', 'Rating Icon/Image/SVG', '.pf-el-section-rating-icon', ['layout-5','layout-20']);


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


<?php if ( $settings['tp_design_style']  == 'layout-2' ): ?>

<div class="row justify-content-center pf-el-section">
    <?php foreach ( $settings['tab_content_item'] as $key => $item) : 
    if ( !empty($item['tab_content_product_image']['url']) ) {
        $tab_content_product_image = !empty($item['tab_content_product_image']['id']) ? wp_get_attachment_image_url( $item['tab_content_product_image']['id'], 'full') : $item['tab_content_product_image']['url'];
        $tab_content_product_image_alt = get_post_meta($item["tab_content_product_image"]["id"], "_wp_attachment_image_alt", true);
    }

    if ( !empty($item['tab_content_product_image_hover']['url']) ) {
        $tab_content_product_image_hover = !empty($item['tab_content_product_image_hover']['id']) ? wp_get_attachment_image_url( $item['tab_content_product_image_hover']['id'], 'full') : $item['tab_content_product_image_hover']['url'];
        $tab_content_product_image_hover_alt = get_post_meta($item["tab_content_product_image_hover"]["id"], "_wp_attachment_image_alt", true);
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
    <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
        <!--=== Menu Item ===-->
        <div class="menu-item style-seven text-center mb-35">
            <div class="menu-thumbnail">
                <?php if(!empty($tab_content_product_image)) : ?>
                    <img src="<?php echo esc_url($tab_content_product_image)?>" alt="<?php echo esc_attr($tab_content_product_image_alt)?>">
                <?php endif; ?>
                 <?php if(!empty($tab_content_product_image_hover)) : ?>
                <div class="hover-img">
                    <img src="<?php echo esc_url($tab_content_product_image_hover)?>" alt="<?php echo esc_attr($tab_content_product_image_hover_alt)?>">
                </div>
                 <?php endif; ?>
            </div>
            <div class="menu-info">
                <?php if(!empty($item['tab_content_title']) ) : ?>
                <h3 class="title pf-el-title"><a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses($item['tab_content_title'])?></a></h3>
                <?php endif; ?>
                <?php if(!empty($item['tab_content_description']) ) : ?>
                <p class="pf-el-content"><?php echo pf_kses($item['tab_content_description'])?></p>
                <?php endif; ?>
                <?php if(!empty($item['tp_tab_price']) ) : ?>
                <p class="price pf-el-rep-price"><?php echo pf_kses($item['tp_tab_price'])?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>


<?php elseif ( $settings['tp_design_style']  == 'layout-3' ) : 

?>
<div class="row justify-content-center pf-el-section">
        <?php foreach ( $settings['tab_content_item'] as $key => $item) : 

        if ( !empty($item['tab_content_product_image']['url']) ) {
            $tab_content_product_image = !empty($item['tab_content_product_image']['id']) ? wp_get_attachment_image_url( $item['tab_content_product_image']['id'], 'full') : $item['tab_content_product_image']['url'];
            $tab_content_product_image_alt = get_post_meta($item["tab_content_product_image"]["id"], "_wp_attachment_image_alt", true);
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
        <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
            <!--=== Menu Item ===-->
            <div class="menu-item style-one mb-40">
                <?php if(!empty($tab_content_product_image)) : ?>
                <div class="menu-thumbnail">
                    <img src="<?php echo esc_url($tab_content_product_image)?>" alt="<?php echo esc_attr($tab_content_product_image_alt)?>">
                </div>
                <?php endif; ?>
                <div class="menu-info">
                    <?php if(!empty($item['tab_content_title']) ) : ?>
                    <h4 class="pf-el-title"><a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses($item['tab_content_title'])?></a></h4>
                    <?php endif; ?>
                    <?php if(!empty($item['tab_content_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses($item['tab_content_description'])?></p>
                    <?php endif; ?>
                    <?php if(!empty($item['tp_tab_price']) ) : ?>
                    <p class="price pf-el-rep-price"><?php echo pf_kses($item['tp_tab_price'])?></p>
                    <?php endif; ?>

                    <?php if(!empty($item['tp_btn_btn_text'])) : ?>
                        <a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>" class="theme-btn style-two pf-el-btn"><?php echo pf_kses($item['tp_btn_btn_text']); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php elseif ( $settings['tp_design_style']  == 'layout-4' ) : 
?>
<div class="row pf-el-section">

    <?php foreach ( $settings['tab_content_item'] as $key => $item) : 
    if ( !empty($item['tab_content_product_image']['url']) ) {
        $tab_content_product_image = !empty($item['tab_content_product_image']['id']) ? wp_get_attachment_image_url( $item['tab_content_product_image']['id'], 'full') : $item['tab_content_product_image']['url'];
        $tab_content_product_image_alt = get_post_meta($item["tab_content_product_image"]["id"], "_wp_attachment_image_alt", true);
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

    <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
        <div class="menu-item style-three mb-30">
            <?php if(!empty($tab_content_product_image)) : ?>
            <div class="menu-thumbnail">
                <img src="<?php echo esc_url($tab_content_product_image)?>" alt="<?php echo esc_attr($tab_content_product_image_alt)?>">
            </div>
            <?php endif; ?>
            <div class="menu-info">
                <?php if(!empty($item['tab_content_title']) ) : ?>
                <h4 class="pf-el-title title"><a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses($item['tab_content_title'])?></a></h4>
                <?php endif; ?>
                <?php if(!empty($item['tab_content_description']) ) : ?>
                <p class="pf-el-content"><?php echo pf_kses($item['tab_content_description'])?></p>
                <?php endif; ?>
                <?php if(!empty($item['tp_tab_price']) ) : ?>
                <p class="price pf-el-rep-price"><?php echo pf_kses($item['tp_tab_price'])?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php elseif ( $settings['tp_design_style']  == 'layout-5' ) : 
?>
<div class="row pf-el-section">
    <?php foreach ( $settings['tab_content_item'] as $key => $item) : 
    if ( !empty($item['tab_content_product_image']['url']) ) {
        $tab_content_product_image = !empty($item['tab_content_product_image']['id']) ? wp_get_attachment_image_url( $item['tab_content_product_image']['id'], 'full') : $item['tab_content_product_image']['url'];
        $tab_content_product_image_alt = get_post_meta($item["tab_content_product_image"]["id"], "_wp_attachment_image_alt", true);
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


    if ('2' == $item['tp_features_link_type']) {
        $link2 = get_permalink($item['tp_features_page_link']);
        $target2 = '_self';
        $rel2 = 'nofollow';
    } else {
        $link2 = !empty($item['tp_features_link']['url']) ? $item['tp_features_link']['url'] : '';
        $target2 = !empty($item['tp_features_link']['is_external']) ? '_blank' : '';
        $rel2 = !empty($item['tp_features_link']['nofollow']) ? 'nofollow' : '';
    } 

    ?>                    
    <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
        <div class="menu-item style-four mb-30">
            <?php if(!empty($tab_content_product_image)) : ?>
            <div class="menu-thumbnail">
                <img src="<?php echo esc_url($tab_content_product_image)?>" alt="<?php echo esc_attr($tab_content_product_image_alt)?>">
            </div>
            <?php endif; ?>
            <div class="menu-info">
                <div class="menu-meta">
                    <?php if(!empty($item['tp_tab_price']) ) : ?>
                        <span class="price pf-el-rep-price"><?php echo pf_kses($item['tp_tab_price'])?></span>
                    <?php endif; ?>


                    <span class="rating custom-rating-menu pf-el-section-rating-icon">

                    <?php
                    $rating = intval( $item['rating_value'] ); // 1–5
                    $max_stars = 5;
                    ?>


                        <!-- Filled Stars -->
                        <?php for ( $i = 1; $i <= $rating; $i++ ) : ?>
                            <li><i class="fas fa-star"></i></li>
                        <?php endfor; ?>

                        <!-- Empty Stars -->
                        <?php for ( $i = $rating + 1; $i <= $max_stars; $i++ ) : ?>
                            <li><i class="far fa-star"></i></li>
                        <?php endfor; ?>

                        <!-- Rating Number -->
                        

                        <?php if(!empty($item['tab_content_title']) ) : ?>  
                        <a><?php echo pf_kses($item['menu_rating_text'])?></a>
                        <?php endif; ?>
                    
                    </span>
                </div>
                <?php if(!empty($item['tab_content_title']) ) : ?>
                <h4 class="title pf-el-title"><a href="<?php echo esc_url($link2); ?>" target="<?php echo esc_url($target2); ?>" rel="<?php echo esc_url($rel2); ?>"><?php echo pf_kses($item['tab_content_title'])?></a></h4>
                <?php endif; ?>

                <?php if(!empty($item['tab_content_description']) ) : ?>
                <ul class="check-list style-one pf-el-content"><?php echo pf_kses($item['tab_content_description'])?></ul>
                <?php endif; ?>
                

                <?php if(!empty($item['tp_btn_btn_text']) ) : ?>
                <a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>" class="theme-btn style-two pf-el-btn"><i class="far fa-cart-plus"></i> <?php echo pf_kses($item['tp_btn_btn_text'])?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
     <?php endforeach; ?>
</div>

<?php else : 
?>

<div class="row justify-content-center pf-el-section">
        <?php foreach ( $settings['tab_content_item'] as $key => $item) : 
        if ( !empty($item['tab_content_product_image']['url']) ) {
            $tab_content_product_image = !empty($item['tab_content_product_image']['id']) ? wp_get_attachment_image_url( $item['tab_content_product_image']['id'], 'full') : $item['tab_content_product_image']['url'];
            $tab_content_product_image_alt = get_post_meta($item["tab_content_product_image"]["id"], "_wp_attachment_image_alt", true);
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

        <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
            <!--=== Menu Item ===-->
            <div class="menu-item style-five mb-40 pf-el-section">
                <?php if(!empty($tab_content_product_image)) : ?>
                <div class="menu-thumbnail">
                    <img src="<?php echo esc_url($tab_content_product_image)?>" alt="<?php echo esc_attr($tab_content_product_image_alt)?>">
                </div>
                <?php endif; ?>
                <div class="menu-info">
                    <?php if(!empty($item['tab_content_title']) ) : ?>
                    <h4 class="title pf-el-title"><a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses($item['tab_content_title'])?></a></h4>
                    <?php endif; ?>

                    <?php
                    $rating = intval( $item['rating_value'] ); // 1–5
                    $max_stars = 5;
                    ?>

                    <ul class="ratings pf-el-section-icon">

                        <!-- Filled Stars -->
                        <?php for ( $i = 1; $i <= $rating; $i++ ) : ?>
                            <li><i class="fas fa-star"></i></li>
                        <?php endfor; ?>

                        <!-- Empty Stars -->
                        <?php for ( $i = $rating + 1; $i <= $max_stars; $i++ ) : ?>
                            <li><i class="far fa-star"></i></li>
                        <?php endfor; ?>

                        <!-- Rating Number -->
                        <li><a>(<?php echo esc_html( $rating ); ?>)</a></li>
                    </ul>

                    <?php if(!empty($item['tab_content_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses($item['tab_content_description'])?></p>
                    <?php endif; ?>
                    <div class="menu-bottom">
                        <?php if(!empty($item['tp_tab_price']) ) : ?>
                        <p class="price pf-el-rep-price"><?php echo pf_kses($item['tp_tab_price'])?></p>
                        <?php endif; ?>
                        <a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>" class="cart-icon pf-el-section-cart-icon"><i class="fas fa-cart-plus"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
</div>

<?php endif;
	}

}

$widgets_manager->register( new Tab_Content() );