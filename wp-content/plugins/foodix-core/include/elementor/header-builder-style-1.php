<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Utils;
use \Elementor\Control_Media;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Text_Shadow;
use \Elementor\Group_Control_Typography;
Use \Elementor\Core\Schemes\Typography;
use \Elementor\Group_Control_Background;
use \Elementor\Repeater;


if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Header_01 extends Widget_Base {

    use \TPCore\Widgets\TPCoreElementFunctions;
    use \TPCore\Widgets\tpTraitBuilder;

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
		return 'pf-header';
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
		return __( 'Header Builder 1', 'foodix' );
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
     * Menu index.
     *
     * @access protected
     * @var $nav_menu_index
     */
    protected $nav_menu_index = 1;

    /**
     * Retrieve the menu index.
     *
     * Used to get index of nav menu.
     *
     * @since 1.3.0
     * @access protected
     *
     * @return string nav index.
     */
    protected function get_nav_menu_index() {
        return $this->nav_menu_index++;
    }

    /**
     * Retrieve the list of available menus.
     *
     * Used to get the list of available menus.
     *
     * @since 1.3.0
     * @access private
     *
     * @return array get WordPress menus list.
     */
    private function get_available_menus() {

        $menus = wp_get_nav_menus();

        $options = [];

        foreach ( $menus as $menu ) {
            $options[ $menu->slug ] = $menu->name;
        }

        return $options;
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
            'tp_header_top',
            [
                'label' => esc_html__('Header Info', 'foodix'),
            ]
        ); 
       

        $this->add_control(
            'tp_header_search_switch',
            [
                'label' => esc_html__( 'Header Search Switch', 'foodix' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'foodix' ),
                'label_off' => esc_html__( 'Hide', 'foodix' ),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );  

        $this->add_control(
            'tp_header_cart_switch',
            [
                'label' => esc_html__( 'Header Cart Switch', 'foodix' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'foodix' ),
                'label_off' => esc_html__( 'Hide', 'foodix' ),
                'return_value' => 'yes',
                'default' => 0,
            ]
        );
        $this->add_control(
            'tp_header_button_switch',
            [
                'label' => esc_html__( 'Header Button Without Mobile Switch', 'foodix' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'foodix' ),
                'label_off' => esc_html__( 'Hide', 'foodix' ),
                'return_value' => 'yes',
                'default' => 0,
            ]
        );
        $this->add_control(
            'tp_header_button_mob_switch',
            [
                'label' => esc_html__( 'Header Button For Mobile Switch', 'foodix' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'foodix' ),
                'label_off' => esc_html__( 'Hide', 'foodix' ),
                'return_value' => 'yes',
                'default' => 0,
            ]
        );

 
        $this->end_controls_section();

		// _tp_image
		$this->start_controls_section(
            '_tp_image',
            [
                'label' => esc_html__('Site Logo', 'foodix'),
            ]
        );

        $this->add_control(
            'tp_image',
            [
                'label' => esc_html__( 'Choose Logo', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        
		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			[
				'name'    => 'tp_image_size',
				'label'   => __( 'Image Size', 'header-footer-elementor' ),
				'default' => 'medium',
			]
		);

        $this->end_controls_section();


		$this->start_controls_section(
            'section_menu',
            [
                'label' => __( 'Menu', 'header-footer-elementor' ),
            ]
        );

        $menus = $this->get_available_menus();

        if ( ! empty( $menus ) ) {
            $this->add_control(
                'menu',
                [
                    'label'        => __( 'Menu', 'header-footer-elementor' ),
                    'type'         => Controls_Manager::SELECT,
                    'options'      => $menus,
                    'default'      => array_keys( $menus )[0],
                    'save_default' => true,
                    /* translators: %s Nav menu URL */
                    'description'  => sprintf( __( 'Go to the <a href="%s" target="_blank">Menus screen</a> to manage your menus.', 'header-footer-elementor' ), admin_url( 'nav-menus.php' ) ),
                ]
            );
        } else {
            $this->add_control(
                'menu',
                [
                    'type'            => Controls_Manager::RAW_HTML,
                    /* translators: %s Nav menu URL */
                    'raw'             => sprintf( __( '<strong>There are no menus in your site.</strong><br>Go to the <a href="%s" target="_blank">Menus screen</a> to create one.', 'header-footer-elementor' ), admin_url( 'nav-menus.php?action=edit&menu=0' ) ),
                    'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
                ]
            );
        }

        $this->add_control(
            'menu_last_item',
            [
                'label'     => __( 'Last Menu Item', 'header-footer-elementor' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'none' => __( 'Default', 'header-footer-elementor' ),
                    'cta'  => __( 'Button', 'header-footer-elementor' ),
                ],
                'default'   => 'none',
                'condition' => [
                    'layout!' => 'expandible',
                ],
            ]
        );

        $this->end_controls_section();


        $this->start_controls_section(
         'tp_offcanvas_secs',
             [
               'label' => esc_html__( 'Offcanvas Controls', 'foodix' ),
               'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
             ]
        );
        

        $this->add_control(
               'tp_side_logo',
               [
                  'label' => esc_html__( 'Choose Logo', 'foodix' ),
                  'type' => \Elementor\Controls_Manager::MEDIA,
                  'default' => [
                     'url' => \Elementor\Utils::get_placeholder_image_src(),
                  ],
               ]
         );
         
         $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
               'name'    => 'tp_side_logo_size',
               'label'   => __( 'Image Size', 'header-footer-elementor' ),
               'default' => 'medium',
            ]
         );

        $this->add_control(
            'tp_ofc_follow_text',
            [
                'label' => esc_html__('Offcanvas Follow Text', 'foodix'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Follow Us', 'foodix'),
                'label_block' => true,
                'description' => tp_get_allowed_html_desc( 'basic' ),
            ]
        );

        $this->end_controls_section();

        $this->tp_builder_button_links2('rBtn1', 'Button');

        // Social Icon
        $this->start_controls_section(
        'tp_ofc_social_sec',
            [
                'label' => esc_html__( 'Offcanvas Social', 'foodix' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $repeater = new \Elementor\Repeater();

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
                    ]
                ]
            );
        }

        $repeater->add_control(
            'tp_ofc_social_link',
            [
                'label' => esc_html__('Social Link', 'foodix'),
                'type' => Controls_Manager::TEXT,
                'default' => __('#', 'foodix'),
                'label_block' => true,
                'description' => tp_get_allowed_html_desc( 'basic' ),
            ]
        );
            
        $this->add_control(
            'tp_ofc_social_list',
            [
            'label'       => esc_html__( 'Social Icon List', 'foodix' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [
                'tp_ofc_social_link'   => esc_html__( 'fb.com', 'foodix' ),
                ],
                [
                'tp_ofc_social_link'   => esc_html__( 'tw.com', 'foodix' ),
                ],
            ],
            ]
        );
           
        $this->end_controls_section();
   

	}

    // style_tab_content
    protected function style_tab_content(){
        $this->tp_section_style_controls('header_section', 'Section - Style', '.pf-el-section');
        $this->tp_icon_style('logo_style', 'Logo', '.pf-el-logo');
        $this->tp_link_controls_style('menu_style', 'Menu', '.pf-el-menu a');
        $this->tp_link_controls_style('btn1_style', 'Button', '.pf-el-btn1');
        # offcanvas
        $this->tp_icon_style('off_logo_style', 'Offcanvas Logo', '.pf-el-off-logo');
        $this->tp_link_controls_style('off_social_style', 'Offcanvas Social', '.pf-el-off-social');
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


      
        $menus = $this->get_available_menus();

        if ( empty( $menus ) ) {
            return false;
        }

        require_once get_parent_theme_file_path(). '/inc/class-navwalker.php';

        $args = [
            'echo'        => false,
            'menu'        => $settings['menu'],
            'menu_class'  => 'pf-nav-menu',
            'menu_id'     => 'menu-' . $this->get_nav_menu_index() . '-' . $this->get_id(),
            'fallback_cb' => 'foodix_Navwalker_Class::fallback',
            'container'   => '',
            'walker'         => new foodix_Navwalker_Class,
        ];


        $menu_html = wp_nav_menu( $args );
        
        // group image size
        $size = $settings['tp_image_size_size'];        

        if ( 'custom' !== $size ) {
            $image_size = $size;
        } else {
            require_once ELEMENTOR_PATH . 'includes/libraries/bfi-thumb/bfi-thumb.php';
            $image_dimension = $settings['tp_image_size_custom_dimension'];
            $image_size = [
                // Defaults sizes.
                0           => null, // Width.
                1           => null, // Height.

                'bfi_thumb' => true,
                'crop'      => true,
            ];
            $has_custom_size = false;
            if ( ! empty( $image_dimension['width'] ) ) {
                $has_custom_size = true;
                $image_size[0]   = $image_dimension['width'];
            }

            if ( ! empty( $image_dimension['height'] ) ) {
                $has_custom_size = true;
                $image_size[1]   = $image_dimension['height'];
            }

            if ( ! $has_custom_size ) {
                $image_size = 'full';
            }
        }

        // side logo image size
        $side_logo_image_size = $settings['tp_side_logo_size_size'];   

	    if ( !empty($settings['tp_image']['url']) ) {
	        $tp_image = !empty($settings['tp_image']['id']) ? wp_get_attachment_image_url( $settings['tp_image']['id'], $image_size, true) : $settings['tp_image']['url'];
	        $tp_image_alt = get_post_meta($settings["tp_image"]["id"], "_wp_attachment_image_alt", true);
	    }	

        
	    if ( !empty($settings['tp_side_logo']['url']) ) {
	        $tp_side_logo = !empty($settings['tp_side_logo']['id']) ? wp_get_attachment_image_url( $settings['tp_side_logo']['id'], $side_logo_image_size, true) : $settings['tp_side_logo']['url'];
	        $tp_side_logo_alt = get_post_meta($settings["tp_side_logo"]["id"], "_wp_attachment_image_alt", true);
	    }
       
        // Link 1
        if ('2' == $settings['tp_rBtn1_link_type']) {
            $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_rBtn1_page_link']));
            $this->add_render_attribute('tp-button-arg', 'target', '_self');
            $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn1');
        } else {
            if ( ! empty( $settings['tp_rBtn1_link']['url'] ) ) {
                $this->add_link_attributes( 'tp-button-arg', $settings['tp_rBtn1_link'] );
                $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn1');
            }
        }

   

		?>



    <!--======  Start Header Area  ======-->
    <header class="header-area header-one pf-el-section">
        <div class="container-fluid">
            <!--====  Header Navigation  ===-->
            <div class="header-navigation">
                <!--====  Header Nav Inner  ===-->
                <div class="nav-inner-menu">
                    <!--====  Primary Menu  ===-->
                    <div class="primary-menu">
                        <?php if(!empty($tp_image)) :?>
                        <!--====  Site Branding  ===-->
                        <div class="site-branding pf-el-logo">
                            <a href="<?php print esc_url( home_url( '/' ) );?>" class="brand-logo">
                                <img src="<?php echo esc_url($tp_image); ?>" alt="<?php echo esc_attr($tp_image_alt); ?>">
                            </a>
                        </div>
                        <?php endif; ?>
                        <!--=== Theme Main Menu ===-->
                        <div class="theme-nav-menu">
                            <!-- Theme Menu Top -->
                            <div class="theme-menu-top d-flex justify-content-between d-block d-lg-none mb-4">
                                <?php if(!empty($tp_side_logo)) :?>
                                <div class="site-branding pf-el-off-logo">
                                    <a href="<?php print esc_url( home_url( '/' ) );?>" class="brand-logo">
                                        <img src="<?php echo esc_url($tp_side_logo); ?>" alt="<?php echo esc_attr($tp_side_logo_alt); ?>">
                                    </a>
                                </div>
                                <?php endif; ?>
                                <div class="navbar-close">
                                    <i class="far fa-times"></i>
                                </div>
                            </div>
                            <!--=== Main Menu ===-->
                            <nav class="main-menu pf-el-menu">
                                <?php echo $menu_html; ?>
                            </nav>
                            <!--=== Theme Nav Button ===-->
                            <?php if($settings['tp_header_button_mob_switch'] == 'yes') : ?>
                            <div class="theme-nav-button mt-3 d-block d-md-none">
                                <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_rBtn1_text']);?></a>
                            </div>
                            <?php endif; ?>
                            <!--=== Theme Menu Bottom ===-->
                            <div class="theme-menu-bottom mt-5 d-block d-lg-none">
                                <?php if(!empty($settings['tp_ofc_follow_text'])) : ?>
                                <h5><?php echo pf_kses($settings['tp_ofc_follow_text'])?></h5>
                                <?php endif; ?>
                                <ul class="social-link">
                                <?php foreach($settings['tp_ofc_social_list'] as $item) : if(!empty($item['tp_ofc_social_link'])) : ?>
                                    <li>
                                    <a class="pf-el-off-social" href="<?php echo esc_url($item['tp_ofc_social_link']); ?>">
                                    <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                                        <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                                        <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                        <?php endif; ?>
                                    <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                                        <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                        <img src="<?php echo $item['tp_box_icon_image']['url']; ?>" alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                        <?php endif; ?>
                                    <?php else : ?>
                                        <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                        <?php echo $item['tp_box_icon_svg']; ?>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    </a>
                                    </li>
                                <?php endif; endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        <!--=== Header Nav Right ===-->
                        <div class="nav-right-item">
                            <div class="nav-action">
                                <?php if($settings['tp_header_search_switch'] == 'yes') : ?>
                                <div class="search-btn action-btn" data-bs-toggle="modal" data-bs-target="#search-modal"><i class="far fa-search"></i></div>
                                <?php endif; ?>
                                <?php if($settings['tp_header_cart_switch'] == 'yes') : ?>
                                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                                <div class="mini-ajax-cart-main p-relative">
                                    <a class="shopping-btn action-btn " href="<?php echo wc_get_cart_url(); ?>">
                                        <i class="far fa-shopping-bag"></i>
                                        <span class="cart__count pf-cart-item"><?php echo esc_html( WC()->cart->cart_contents_count ); ?></span>
                                    </a>
                                    <div class="mini_shopping_cart_box"><?php woocommerce_mini_cart(); ?></div>
                                </div>
                                <?php endif; ?>
                                <?php endif; ?>

                            </div>
                            <?php if($settings['tp_header_button_switch'] == 'yes') : ?>
                            <div class="nav-button d-none d-md-block">
                                <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_rBtn1_text']);?></a>
                            </div>
                            <?php endif; ?>
                            <div class="navbar-toggler">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header><!--======  End Header Area  ======-->

<?php

	}
}

$widgets_manager->register( new TP_Header_01() );
