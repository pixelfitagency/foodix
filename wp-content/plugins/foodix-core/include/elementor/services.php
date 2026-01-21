<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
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
class TP_Services extends Widget_Base {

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
        return 'services';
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
        return __( 'Services', 'foodix' );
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
                    'layout-3' => esc_html__('Layout 3 Project Style One', 'foodix'),
                    'layout-4' => esc_html__('Layout 4 Project Style Two', 'foodix'),
                    'layout-5' => esc_html__('Layout 5 Project Full Width', 'foodix'),
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();

        $this->tp_section_title_render_controls('services', 'Section Title', 'Sub Title', 'your title here', $default_description = 'Hic nesciunt galisum aut dolorem aperiam eum soluta quod ea cupiditate.', ['layout-1', 'layout-2', 'layout-3']);

        // Service group
        $this->start_controls_section(
            'tp_services',
            [
                'label' => esc_html__('List', 'foodix'),
                'description' => esc_html__( 'Control all the style settings from Style tab', 'foodix' ),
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
                    'repeater_condition' => ['style_1', 'style_4', 'style_5']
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
                    'repeater_condition' => ['style_1', 'style_4', 'style_5']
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
                    'repeater_condition' => ['style_1', 'style_4', 'style_5']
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
                        'repeater_condition' => ['style_1', 'style_4', 'style_5']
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
                        'repeater_condition' => ['style_1', 'style_4', 'style_5']
                    ]
                ]
            );
        }


        
        $repeater->add_control(
            'tp_box_bg',
            [
                'label' => esc_html__('Upload Background Image', 'foodix'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_4', 'style_5']
                ]
            ]
        );
        
        $repeater->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'tp_box_bg_size',
                'default' => 'full',
                'exclude' => [
                    'custom'
                ],
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_4', 'style_5']
                ]
            ]
        );

        $repeater->add_control(
            'tp_service_tag', [
                'label' => esc_html__('Tag', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('tag', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_4', 'style_5']
                ]
            ]
        );

        $repeater->add_control(
            'tp_service_title', [
                'label' => esc_html__('Title', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Service Title', 'foodix'),
                'label_block' => true,
            ]
        );


        $repeater->add_control(
            'tp_services_link_switcher',
            [
                'label' => esc_html__( 'Add Services link', 'foodix' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'foodix' ),
                'label_off' => esc_html__( 'No', 'foodix' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'separator' => 'before',
            ]
        );
        
        $repeater->add_control(
            'tp_service_btn_text', [
                'label' => esc_html__('Button Text', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Learn More', 'foodix'),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_3', 'style_5', 'style_7'],
                    'tp_services_link_switcher' => 'yes'
                ]
            ]
        );

        $repeater->add_control(
            'tp_services_link_type',
            [
                'label' => esc_html__( 'Service Link Type', 'foodix' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    '1' => 'Custom Link',
                    '2' => 'Internal Page',
                ],
                'default' => '1',
                'condition' => [
                    'tp_services_link_switcher' => 'yes'
                ]
            ]
        );

        $repeater->add_control(
            'tp_services_link',
            [
                'label' => esc_html__( 'Service Link link', 'foodix' ),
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
                    'tp_services_link_type' => '1',
                    'tp_services_link_switcher' => 'yes',
                ]
            ]
        );
        $repeater->add_control(
            'tp_services_page_link',
            [
                'label' => esc_html__( 'Select Service Link Page', 'foodix' ),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'label_block' => true,
                'options' => tp_get_all_pages(),
                'condition' => [
                    'tp_services_link_type' => '2',
                    'tp_services_link_switcher' => 'yes',
                ]
            ]
        );
        
        $this->add_control(
            'tp_service_list',
            [
                'label' => esc_html__('Item List', 'foodix'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'tp_service_title' => esc_html__('Business Stratagy', 'foodix'),
                    ],
                    [
                        'tp_service_title' => esc_html__('Website Development', 'foodix')
                    ],
                    [
                        'tp_service_title' => esc_html__('Marketing & Reporting', 'foodix')
                    ]
                ],
                'title_field' => '{{{ tp_service_title }}}',
            ]
        );
        
        $this->end_controls_section();

        // section column
        $this->tp_columns('col', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);

    }

    // style_tab_content
    protected function style_tab_content(){
        $this->tp_section_style_controls('services_section', 'Section - Style', '.pf-el-section');
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle',[ 'layout-1', 'layout-2', 'layout-3']);
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title',[ 'layout-1', 'layout-2', 'layout-3']);
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content',[ 'layout-1', 'layout-2']);
         $this->tp_icon_style('title_icon_style', 'Title Icon/Image/SVG', '.pf-el-section-icon', ['layout-1', 'layout-2']);

        # repeater 
        $this->tp_icon_style('rep_icon_style', 'Repeater Icon/Image/SVG', '.pf-el-rep-icon', ['layout-1', 'layout-4', 'layout-5']);
        $this->tp_icon_style('rep_icon_bg', 'Repeater Icon/Image/SVG BG', '.pf-el-rep-icon_bg', ['layout-1', 'layout-6']);
        $this->tp_basic_style_controls('rep_tag_style', 'Repeater Tag', '.pf-el-rep-tag', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);
        $this->tp_basic_style_controls('rep_title_style', 'Repeater Title', '.pf-el-rep-title', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);
        //$this->tp_basic_style_controls('rep_des_style', 'Repeater Description', '.pf-el-rep-des', ['layout-2', 'layout-3', 'layout-5', 'layout-6', 'layout-7']);
        //$this->tp_link_controls_style('rep_btn_style', 'Repeater Button', '.pf-el-rep-btn', ['layout-2', 'layout-3', 'layout-4', 'layout-5', 'layout-6', 'layout-7']);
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
 <!--====== Start Service Section ======-->
<section class="foodix-service-sec pt-80 pb-90">
    <div class="container">
        <?php if(!empty($settings['tp_services_section_title_show'])) : ?>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-60" data-aos="fade-up" data-aos-duration="1000">
                    <?php if ( !empty($settings['tp_services_sub_title']) ) : ?>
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
                    
                    <?php echo pf_kses($settings['tp_services_sub_title']); ?></span>
                    <?php endif; ?>
                        <?php
                        if ( !empty($settings['tp_services_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_services_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_services_title' ] )
                            );
                        endif;
                    ?>
                    <?php if ( !empty($settings['tp_services_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses( $settings['tp_services_description'] ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <div class="row">
            <?php foreach ($settings['tp_service_list'] as $key => $item) :
                // Link
                if ('2' == $item['tp_services_link_type']) {
                    $link = get_permalink($item['tp_services_page_link']);
                    $target = '_self';
                    $rel = 'nofollow';
                } else {
                    $link = !empty($item['tp_services_link']['url']) ? $item['tp_services_link']['url'] : '';
                    $target = !empty($item['tp_services_link']['is_external']) ? '_blank' : '';
                    $rel = !empty($item['tp_services_link']['nofollow']) ? 'nofollow' : '';
                }

                // background image
                if ( !empty($item['tp_box_bg']['url']) ) {
                    $tp_box_bg = !empty($item['tp_box_bg']['id']) ? wp_get_attachment_image_url( $item['tp_box_bg']['id'], $item['tp_box_bg_size_size']) : $item['tp_box_bg']['url'];
                    $tp_box_bg_alt = get_post_meta($item["tp_box_bg"]["id"], "_wp_attachment_image_alt", true);
                }

            ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                <!--=== foodix Service Item ===-->
                <div class="foodix-service-item mb-40" data-aos="fade-up" data-aos-duration="1200">
                    <div class="thumbnail">
                        <?php if(!empty($tp_box_bg)) : ?>
                        <img src="<?php echo esc_url($tp_box_bg); ?>" alt="<?php echo esc_attr($tp_box_bg_alt); ?>">
                        <?php endif; ?>
                        <div class="hover-overlay"></div>
                        <div class="hover-content">
                            <div class="content">
                                <?php if (!empty($item['tp_service_tag' ])): ?>
                                <span ><p class="pf-el-rep-tag"><?php echo pf_kses($item['tp_service_tag' ]); ?></p></span>
                                <?php endif; ?>
                                <?php if (!empty($item['tp_service_title' ])): ?>
                                <h4 ><a class="pf-el-rep-title" href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses($item['tp_service_title' ]); ?></a></h4>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Service Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-3' ) : 
    $this->add_render_attribute('title_args', 'class', 'section-title-4 pf-el-title');
?>
<!--====== Start Project Section ======-->
<section class="foodix-project-sec pt-90 pb-190 pf-el-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <!-- Section Title -->
                <div class="section-title text-center mb-60" data-aos="fade-up" data-aos-duration="1000">
                    <?php if ( !empty($settings['tp_services_sub_title']) ) : ?>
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
                    
                    <?php echo pf_kses($settings['tp_services_sub_title']); ?></span>
                    <?php endif; ?>
                        <?php
                        if ( !empty($settings['tp_services_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_services_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_services_title' ] )
                            );
                        endif;
                    ?>
                    <?php if ( !empty($settings['tp_services_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses( $settings['tp_services_description'] ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <?php foreach ($settings['tp_service_list'] as $key => $item) :
                // Link
                if ('2' == $item['tp_services_link_type']) {
                    $link = get_permalink($item['tp_services_page_link']);
                    $target = '_self';
                    $rel = 'nofollow';
                } else {
                    $link = !empty($item['tp_services_link']['url']) ? $item['tp_services_link']['url'] : '';
                    $target = !empty($item['tp_services_link']['is_external']) ? '_blank' : '';
                    $rel = !empty($item['tp_services_link']['nofollow']) ? 'nofollow' : '';
                }

                // background image
                if ( !empty($item['tp_box_bg']['url']) ) {
                    $tp_box_bg = !empty($item['tp_box_bg']['id']) ? wp_get_attachment_image_url( $item['tp_box_bg']['id'], $item['tp_box_bg_size_size']) : $item['tp_box_bg']['url'];
                    $tp_box_bg_alt = get_post_meta($item["tp_box_bg"]["id"], "_wp_attachment_image_alt", true);
                }

            ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                <!-- foodix Project Item -->
                <div class="foodix-project-item-two mb-40" data-aos="fade-up" data-aos-duration="1000">
                    <div class="thumbnail">
                        <?php if(!empty($tp_box_bg)) : ?>
                        <img src="<?php echo esc_url($tp_box_bg); ?>" alt="<?php echo esc_attr($tp_box_bg_alt); ?>">
                        <?php endif; ?>
                        <div class="hover-overlay"></div>
                        <div class="hover-content">
                            <div class="content text-center">
                                <?php if (!empty($item['tp_service_title' ])): ?>
                                <h4 ><a class="pf-el-rep-title" href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses($item['tp_service_title' ]); ?></a></h4>
                                <?php endif; ?>
                                <?php if (!empty($item['tp_service_tag' ])): ?>
                                <span ><a class="pf-el-rep-tag"><?php echo pf_kses($item['tp_service_tag' ]); ?></a></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Project Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-4' ) : 
    //$this->add_render_attribute('title_args', 'class', 'pf-el-title');
?>

<!--====== Start Project Section ======-->
<section class="foodix-project-sec pt-130 pb-190 pf-el-section">
    <div class="container">
        <div class="row">
            <?php foreach ($settings['tp_service_list'] as $key => $item) :
                // Link
                if ('2' == $item['tp_services_link_type']) {
                    $link = get_permalink($item['tp_services_page_link']);
                    $target = '_self';
                    $rel = 'nofollow';
                } else {
                    $link = !empty($item['tp_services_link']['url']) ? $item['tp_services_link']['url'] : '';
                    $target = !empty($item['tp_services_link']['is_external']) ? '_blank' : '';
                    $rel = !empty($item['tp_services_link']['nofollow']) ? 'nofollow' : '';
                }

                // background image
                if ( !empty($item['tp_box_bg']['url']) ) {
                    $tp_box_bg = !empty($item['tp_box_bg']['id']) ? wp_get_attachment_image_url( $item['tp_box_bg']['id'], $item['tp_box_bg_size_size']) : $item['tp_box_bg']['url'];
                    $tp_box_bg_alt = get_post_meta($item["tp_box_bg"]["id"], "_wp_attachment_image_alt", true);
                }

            ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                <!--=== foodix Project Item ===-->
                <div class="foodix-project-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                    <div class="thumbnail">
                        <?php if(!empty($tp_box_bg)) : ?>
                        <img src="<?php echo esc_url($tp_box_bg); ?>" alt="<?php echo esc_attr($tp_box_bg_alt); ?>">
                        <?php endif; ?>
                        <div class="hover-overlay">
                            <div class="hover-content-wrap">
                                <div class="content">
                                    <?php if (!empty($item['tp_service_title' ])): ?>
                                    <h4 ><a class="pf-el-rep-title" href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses($item['tp_service_title' ]); ?></a></h4>
                                    <?php endif; ?>
                                    <?php if (!empty($item['tp_service_tag' ])): ?>
                                    <span ><p class="pf-el-rep-tag"><?php echo pf_kses($item['tp_service_tag' ]); ?></p></span>
                                    <?php endif; ?>
                                </div>
                                <div class="icon-button">
                                    <a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>" class="icon-btn">
                                        
                                        <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                                        <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                                        <div class="services-inner-thumb pf-el-rep-icon">
                                            <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                        </div>
                                        <?php endif; ?>
                                        <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                                        <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                        <div class="services-inner-thumb pf-el-rep-icon">
                                            <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                                alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                        </div>
                                        <?php endif; ?>
                                        <?php else : ?>
                                        <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                        <div class="services-inner-thumb pf-el-rep-icon">
                                            <?php echo $item['tp_box_icon_svg']; ?>
                                        </div>
                                        <?php endif; ?>
                                        <?php endif; ?>

                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Project Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-5' ) : 
    //$this->add_render_attribute('title_args', 'class', 'pf-el-title');
?>
<!--====== Start Project Section ======-->
<section class="foodix-project-full-sec pt-130 pb-190 pf-el-section">
    <div class="container-fluid">
        <div class="row">
            <?php foreach ($settings['tp_service_list'] as $key => $item) :
                // Link
                if ('2' == $item['tp_services_link_type']) {
                    $link = get_permalink($item['tp_services_page_link']);
                    $target = '_self';
                    $rel = 'nofollow';
                } else {
                    $link = !empty($item['tp_services_link']['url']) ? $item['tp_services_link']['url'] : '';
                    $target = !empty($item['tp_services_link']['is_external']) ? '_blank' : '';
                    $rel = !empty($item['tp_services_link']['nofollow']) ? 'nofollow' : '';
                }

                // background image
                if ( !empty($item['tp_box_bg']['url']) ) {
                    $tp_box_bg = !empty($item['tp_box_bg']['id']) ? wp_get_attachment_image_url( $item['tp_box_bg']['id'], $item['tp_box_bg_size_size']) : $item['tp_box_bg']['url'];
                    $tp_box_bg_alt = get_post_meta($item["tp_box_bg"]["id"], "_wp_attachment_image_alt", true);
                }

            ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                <!--=== foodix Project Item ===-->
                <div class="foodix-project-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                    <div class="thumbnail">
                        <?php if(!empty($tp_box_bg)) : ?>
                        <img src="<?php echo esc_url($tp_box_bg); ?>" alt="<?php echo esc_attr($tp_box_bg_alt); ?>">
                        <?php endif; ?>
                        <div class="hover-overlay">
                            <div class="hover-content-wrap">
                                <div class="content">
                                    <?php if (!empty($item['tp_service_title' ])): ?>
                                    <h4 ><a class="pf-el-rep-title" href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses($item['tp_service_title' ]); ?></a></h4>
                                    <?php endif; ?>
                                    <?php if (!empty($item['tp_service_tag' ])): ?>
                                    <span ><p class="pf-el-rep-tag"><?php echo pf_kses($item['tp_service_tag' ]); ?></p></span>
                                    <?php endif; ?>
                                </div>
                                <div class="icon-button">
                                    <a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>" class="icon-btn">
                                        
                                        <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                                        <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                                        <div class="services-inner-thumb pf-el-rep-icon">
                                            <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                                        </div>
                                        <?php endif; ?>
                                        <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                                        <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                                        <div class="services-inner-thumb pf-el-rep-icon">
                                            <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                                alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                                        </div>
                                        <?php endif; ?>
                                        <?php else : ?>
                                        <?php if (!empty($item['tp_box_icon_svg'])): ?>
                                        <div class="services-inner-thumb pf-el-rep-icon">
                                            <?php echo $item['tp_box_icon_svg']; ?>
                                        </div>
                                        <?php endif; ?>
                                        <?php endif; ?>

                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Project Section ======-->

<?php else:
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');
?>
<!--====== Start Service Section ======-->
<section class="foodix-service-sec pt-130 pb-100 pf-el-section">
    <div class="container">
        <?php if(!empty($settings['tp_services_section_title_show'])) : ?>
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-50" data-aos="fade-up" data-aos-duration="1000">
                    <?php if ( !empty($settings['tp_services_sub_title']) ) : ?>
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
                    
                    <?php echo pf_kses($settings['tp_services_sub_title']); ?></span>
                    <?php endif; ?>
                        <?php
                        if ( !empty($settings['tp_services_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_services_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_services_title' ] )
                            );
                        endif;
                    ?>
                    <?php if ( !empty($settings['tp_services_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses( $settings['tp_services_description'] ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <div class="row justify-content-center">
            <?php foreach ($settings['tp_service_list'] as $key => $item) :
                // Link
                if ('2' == $item['tp_services_link_type']) {
                    $link = get_permalink($item['tp_services_page_link']);
                    $target = '_self';
                    $rel = 'nofollow';
                } else {
                    $link = !empty($item['tp_services_link']['url']) ? $item['tp_services_link']['url'] : '';
                    $target = !empty($item['tp_services_link']['is_external']) ? '_blank' : '';
                    $rel = !empty($item['tp_services_link']['nofollow']) ? 'nofollow' : '';
                }

                // background image
                if ( !empty($item['tp_box_bg']['url']) ) {
                    $tp_box_bg = !empty($item['tp_box_bg']['id']) ? wp_get_attachment_image_url( $item['tp_box_bg']['id'], $item['tp_box_bg_size_size']) : $item['tp_box_bg']['url'];
                    $tp_box_bg_alt = get_post_meta($item["tp_box_bg"]["id"], "_wp_attachment_image_alt", true);
                }

            ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                <!--=== foodix Service Item ===-->
                <div class="foodix-service-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                    <div class="thumbnail">
                        <?php if(!empty($tp_box_bg)) : ?>
                        <img src="<?php echo esc_url($tp_box_bg); ?>" alt="<?php echo esc_attr($tp_box_bg_alt); ?>">
                        <?php endif; ?>
                        <div class="hover-overlay"></div>
                        <div class="hover-content-wrap">
                            <div class="content">
                                <?php if (!empty($item['tp_service_title' ])): ?>
                                <h4 class="pf-el-rep-title"><a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses($item['tp_service_title' ]); ?></a></h4>
                                <?php endif; ?>
                                <?php if (!empty($item['tp_service_tag' ])): ?>
                                <a class="pf-el-rep-tag"><?php echo pf_kses($item['tp_service_tag' ]); ?></a>
                                <?php endif; ?>
                            </div>
                            <div class="icon-button">
                            <a href="<?php echo esc_url($link); ?>" class="icon-btn pf-el-rep-icon_bg">
                                    
                                
                            <?php if($item['tp_box_icon_type'] == 'icon') : ?>
                            <?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
                            <div class="services-inner-thumb pf-el-rep-icon">
                                <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
                            </div>
                            <?php endif; ?>
                            <?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
                            <?php if (!empty($item['tp_box_icon_image']['url'])): ?>
                            <div class="services-inner-thumb pf-el-rep-icon">
                                <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
                                    alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
                            </div>
                            <?php endif; ?>
                            <?php else : ?>
                            <?php if (!empty($item['tp_box_icon_svg'])): ?>
                            <div class="services-inner-thumb pf-el-rep-icon">
                                <?php echo $item['tp_box_icon_svg']; ?>
                            </div>
                            <?php endif; ?>
                            <?php endif; ?>
                            
                            </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Service Section ======-->

<?php endif; 
    }
}

$widgets_manager->register( new TP_Services() ); 