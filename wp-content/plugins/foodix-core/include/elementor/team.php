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
class TP_Team extends Widget_Base {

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
        return 'tp-team';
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
        return __( 'Team', 'foodix' );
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
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();

        $this->tp_section_title_render_controls('team', 'Section Title', 'Sub Title', 'your title here', $default_description = 'Hic nesciunt galisum aut dolorem aperiam eum soluta quod ea cupiditate.', ['layout-1', 'layout-2', 'layout-3', 'layout-4']);


        // member list
        $this->start_controls_section(
            '_section_teams',
            [
                'label' => __( 'Members', 'foodix' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'repeater_condition',
            [
                'label' => __( 'Field condition', 'foodix' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'style_1' => __( 'Style 1', 'foodix' ),
                ],
                'default' => 'style_1',
                'frontend_available' => true,
                'style_transfer' => true,
            ]
        );

        $repeater->start_controls_tabs(
            '_tab_style_member_box_itemr'
        );

        $repeater->start_controls_tab(
            '_tab_member_info',
            [
                'label' => __( 'Information', 'foodix' ),
            ]
        );

        $repeater->add_control(
            'image',
            [
                'type' => Controls_Manager::MEDIA,
                'label' => __( 'Image', 'foodix' ),
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );                      

        $repeater->add_control(
            'title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'label' => __( 'Title', 'foodix' ),
                'default' => __( 'TP Member Name', 'foodix' ),
                'placeholder' => __( 'Type title here', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $repeater->add_control(
            'designation',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'show_label' => true,
                'label' => __( 'Job Title', 'foodix' ),
                'default' => __( 'TP Officer', 'foodix' ),
                'placeholder' => __( 'Type designation here', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );  

        $repeater->add_control(
            'item_url',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => true,
                'show_label' => false,
                'placeholder' => __( 'Type link here', 'foodix' ),
                'default' => __( '#', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );
        
        $repeater->end_controls_tab();

        $repeater->start_controls_tab(
            '_tab_member_links',
            [
                'label' => __( 'Links', 'foodix' ),
            ]
        );

        $repeater->add_control(
            'show_social',
            [
                'label' => __( 'Show Social Links?', 'foodix' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'foodix' ),
                'label_off' => __( 'No', 'foodix' ),
                'return_value' => 'yes',
                'style_transfer' => true,
            ]
        );

        $repeater->add_control(
            'web_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Website Address', 'foodix' ),
                'placeholder' => __( 'Add your profile link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );        

        $repeater->add_control(
            'email_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Email', 'foodix' ),
                'placeholder' => __( 'Add your email link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );           

        $repeater->add_control(
            'phone_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Phone', 'foodix' ),
                'placeholder' => __( 'Add your phone link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );        

        $repeater->add_control(
            'facebook_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Facebook', 'foodix' ),
                'default' => __( '#', 'foodix' ),
                'placeholder' => __( 'Add your facebook link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );                

        $repeater->add_control(
            'twitter_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Twitter', 'foodix' ),
                'default' => __( '#', 'foodix' ),
                'placeholder' => __( 'Add your twitter link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $repeater->add_control(
            'instagram_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Instagram', 'foodix' ),
                'default' => __( '#', 'foodix' ),
                'placeholder' => __( 'Add your instagram link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );       

        $repeater->add_control(
            'linkedin_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'LinkedIn', 'foodix' ),
                'placeholder' => __( 'Add your linkedin link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );        

        $repeater->add_control(
            'youtube_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Youtube', 'foodix' ),
                'placeholder' => __( 'Add your youtube link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );        

        $repeater->add_control(
            'googleplus_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Google Plus', 'foodix' ),
                'placeholder' => __( 'Add your Google Plus link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );        

        $repeater->add_control(
            'flickr_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Flickr', 'foodix' ),
                'placeholder' => __( 'Add your flickr link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );        

        $repeater->add_control(
            'vimeo_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Vimeo', 'foodix' ),
                'placeholder' => __( 'Add your vimeo link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $repeater->add_control(
            'behance_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Behance', 'foodix' ),
                'placeholder' => __( 'Add your hehance link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );        

        $repeater->add_control(
            'dribble_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Dribbble', 'foodix' ),
                'placeholder' => __( 'Add your dribbble link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );        

        $repeater->add_control(
            'pinterest_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Pinterest', 'foodix' ),
                'placeholder' => __( 'Add your pinterest link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        );

        $repeater->add_control(
            'gitub_title',
            [
                'type' => Controls_Manager::TEXT,
                'label_block' => false,
                'label' => __( 'Github', 'foodix' ),
                'placeholder' => __( 'Add your github link', 'foodix' ),
                'dynamic' => [
                    'active' => true,
                ]
            ]
        ); 

        $repeater->end_controls_tab();
        $repeater->end_controls_tabs();

        // REPEATER
        $this->add_control(
            'teams',
            [
                'show_label' => false,
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '<# print(title || "Carousel Item"); #>',
                'default' => [
                    [
                        'image' => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                    ],
                    [
                        'image' => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                    ],
                    [
                        'image' => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                    ],
                    [
                        'image' => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                    ],
                    [
                        'image' => [
                            'url' => Utils::get_placeholder_image_src(),
                        ],
                    ]
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'thumbnail',
                'default' => 'medium_large',
                'separator' => 'before',
                'exclude' => [
                    'custom'
                ]
            ]
        );

        $this->add_control(
            'title_tag',
            [
                'label' => __( 'Title HTML Tag', 'foodix' ),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'h1'  => [
                        'title' => __( 'H1', 'foodix' ),
                        'icon' => 'eicon-editor-h1'
                    ],
                    'h2'  => [
                        'title' => __( 'H2', 'foodix' ),
                        'icon' => 'eicon-editor-h2'
                    ],
                    'h3'  => [
                        'title' => __( 'H3', 'foodix' ),
                        'icon' => 'eicon-editor-h3'
                    ],
                    'h4'  => [
                        'title' => __( 'H4', 'foodix' ),
                        'icon' => 'eicon-editor-h4'
                    ],
                    'h5'  => [
                        'title' => __( 'H5', 'foodix' ),
                        'icon' => 'eicon-editor-h5'
                    ],
                    'h6'  => [
                        'title' => __( 'H6', 'foodix' ),
                        'icon' => 'eicon-editor-h6'
                    ]
                ],
                'default' => 'h3',
                'toggle' => false,
            ]
        );

        $this->end_controls_section();

        // colum controls
        $this->tp_columns('col', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-7']);

    }

    protected function style_tab_content(){
        $this->tp_section_style_controls('team_section', 'Section - Style', '.pf-el-section');

        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle',[ 'layout-1', 'layout-2', 'layout-3','layout-4']);
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title',[ 'layout-1', 'layout-2', 'layout-3','layout-4']);
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content',[ 'layout-1', 'layout-2', 'layout-3','layout-4']);
        $this->tp_icon_style('title_icon_style', 'Title Icon/Image/SVG', '.pf-el-section-icon', ['layout-1', 'layout-2', 'layout-3','layout-4']);


        $this->tp_section_style_controls('team_item', 'Team Item', '.pf-el-item');

        $this->tp_link_controls_style('team_name', 'Member Name', '.pf-el-team-name', ['layout-1', 'layout-2', 'layout-3', 'layout-4']);
        $this->tp_basic_style_controls('team_designation', 'Member Designation', '.pf-el-team-desi', ['layout-1', 'layout-2', 'layout-3', 'layout-4']);
        //$this->tp_link_controls_style('team_social', 'Member Social Icon', '.pf-el-team-social', ['layout-1', 'layout-2']);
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

<?php if ( $settings['tp_design_style'] === 'layout-2' ) :
    $this->add_render_attribute('title_args', 'class', 'pf-el-title');   
?>

<!--====== Start Team Section ======-->
<section class="team-section pt-130 home-four pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-60 wow fadeInDown">
                    <?php if ( !empty($settings['tp_team_sub_title']) ) : ?>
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

                    <?php echo pf_kses($settings['tp_team_sub_title']); ?></span>
                    <?php endif; ?>
                    <?php
                        if ( !empty($settings['tp_team_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_team_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_team_title' ] )
                            );
                        endif;
                    ?>
                    <?php if ( !empty($settings['tp_team_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses( $settings['tp_team_description'] ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="row">
            <?php foreach ( $settings['teams'] as $key => $item ) :
                $title = pf_kses( $item['title' ] );
                $item_url = esc_url($item['item_url']);
                $key = $key+1;
                if ( !empty($item['image']['url']) ) {
                    $tp_team_image_url = !empty($item['image']['id']) ? wp_get_attachment_image_url( $item['image']['id'], $settings['thumbnail_size']) : $item['image']['url'];
                    $tp_team_image_alt = get_post_meta($item["image"]["id"], "_wp_attachment_image_alt", true);
                }     
                $this->add_render_attribute( 'title_team', 'class', 'pf-el-team-name' );       
            ?>
            
            <div class="col-xl-3 col-md-6 col-sm-12">
                <!--=== Team Item ===-->
                <div class="team-item style-four mb-40 wow fadeInDown">
                    <div class="member-image">
                        <?php if(!empty($tp_team_image_url)) : ?>
                        <img src="<?php echo esc_url($tp_team_image_url); ?>" alt="<?php echo esc_attr($tp_team_image_alt); ?>">
                        <?php endif; ?>
                        <div class="hover-content">
                            <ul class="social-link">
                                <?php if ( ! empty( $item['web_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['web_title'] ); ?>"><i class="fas fa-globe"></i></a></li>
                                <?php endif; ?>

                                <?php if ( ! empty( $item['phone_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['phone_title'] ); ?>"><i class="fas fa-phone"></i></a></li>
                                <?php endif; ?>

                                <?php if ( ! empty( $item['facebook_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['facebook_title'] ); ?>"><i class="fab fa-facebook-f"></i></a></li>
                                <?php endif; ?>

                                <?php if ( ! empty( $item['twitter_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['twitter_title'] ); ?>"><i class="fab fa-twitter"></i></a></li>
                                <?php endif; ?>

                                <?php if ( ! empty( $item['linkedin_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['linkedin_title'] ); ?>"><i class="fab fa-linkedin"></i></a></li>
                                <?php endif; ?>

                                <?php if ( ! empty( $item['instagram_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['instagram_title'] ); ?>"><i class="fab fa-instagram"></i></a></li>
                                <?php endif; ?>

                                <?php if ( ! empty( $item['youtube_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['youtube_title'] ); ?>"><i class="fab fa-youtube"></i></a></li>
                                <?php endif; ?>

                                <?php if ( ! empty( $item['googleplus_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['googleplus_title'] ); ?>"><i class="fab fa-google-plus-g"></i></a></li>
                                <?php endif; ?>

                                <?php if ( ! empty( $item['flickr_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['flickr_title'] ); ?>"><i class="fab fa-flickr"></i></a></li>
                                <?php endif; ?>

                                <?php if ( ! empty( $item['vimeo_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['vimeo_title'] ); ?>"><i class="fab fa-vimeo-v"></i></a></li>
                                <?php endif; ?>

                                <?php if ( ! empty( $item['behance_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['behance_title'] ); ?>"><i class="fab fa-behance"></i></a></li>
                                <?php endif; ?>

                                <?php if ( ! empty( $item['dribble_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['dribble_title'] ); ?>"><i class="fab fa-dribbble"></i></a></li>
                                <?php endif; ?>

                                <?php if ( ! empty( $item['pinterest_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['pinterest_title'] ); ?>"><i class="fab fa-pinterest-p"></i></a></li>
                                <?php endif; ?>

                                <?php if ( ! empty( $item['gitub_title'] ) ) : ?>
                                    <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['gitub_title'] ); ?>"><i class="fab fa-github"></i></a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                    <div class="member-info">
                        <?php
                        $title_tag  = tag_escape( $settings['title_tag'] );
                        $title_attr = $this->get_render_attribute_string( 'title_team' );

                        if ( ! empty( $item_url ) ) {
                            // With link
                            printf(
                                '<%1$s %2$s><a class="pf-el-team-name title" href="%4$s">%3$s</a></%1$s>',
                                $title_tag,
                                $title_attr,
                                $title,
                                esc_url( $item_url )
                            );
                        } else {
                            // Without link
                            printf(
                                '<%1$s %2$s>%3$s</%1$s>',
                                $title_tag,
                                $title_attr,
                                $title
                            );
                        }
                        ?>
                        <?php if( !empty($item['designation']) ) : ?>
                        <span class="position pf-el-team-desi"><?php echo pf_kses( $item['designation'] ); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Team Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-3' ) : 
    $this->add_render_attribute('title_args', 'class', 'title pf-el-title');   
?>
<!--====== Start Chefs Section ======-->
<section class="chefs-section pt-120 pb-85 pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-55 wow fadeInDown">
                    <?php if ( !empty($settings['tp_team_sub_title']) ) : ?>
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

                    <?php echo pf_kses($settings['tp_team_sub_title']); ?></span>
                    <?php endif; ?>

                    <?php
                        if ( !empty($settings['tp_team_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_team_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_team_title' ] )
                            );
                        endif;
                    ?>
                    <?php if ( !empty($settings['tp_team_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses( $settings['tp_team_description'] ); ?></p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <div class="row">
            <?php foreach ( $settings['teams'] as $key => $item ) :
                $title = pf_kses( $item['title' ] );
                $item_url = esc_url($item['item_url']);
                $key = $key+1;
                if ( !empty($item['image']['url']) ) {
                    $tp_team_image_url = !empty($item['image']['id']) ? wp_get_attachment_image_url( $item['image']['id'], $settings['thumbnail_size']) : $item['image']['url'];
                    $tp_team_image_alt = get_post_meta($item["image"]["id"], "_wp_attachment_image_alt", true);
                }     
                $this->add_render_attribute( 'title_team', 'class', 'pf-el-team-name' );       

            ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                <!--=== Chefs Item ===-->
                <div class="team-item style-one mb-40 wow fadeInUp">
                    <div class="member-image">
                        <?php if(!empty($tp_team_image_url)) : ?>
                            <img src="<?php echo esc_url($tp_team_image_url); ?>" alt="<?php echo esc_attr($tp_team_image_alt); ?>">
                        <?php endif; ?>
                        <?php if( !empty($item['show_social'] ) ) : ?>
                        <ul class="social-link">
                            <?php if ( ! empty( $item['web_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['web_title'] ); ?>"><i class="fas fa-globe"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['phone_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['phone_title'] ); ?>"><i class="fas fa-phone"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['facebook_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['facebook_title'] ); ?>"><i class="fab fa-facebook-f"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['twitter_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['twitter_title'] ); ?>"><i class="fab fa-twitter"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['linkedin_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['linkedin_title'] ); ?>"><i class="fab fa-linkedin"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['instagram_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['instagram_title'] ); ?>"><i class="fab fa-instagram"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['youtube_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['youtube_title'] ); ?>"><i class="fab fa-youtube"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['googleplus_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['googleplus_title'] ); ?>"><i class="fab fa-google-plus-g"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['flickr_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['flickr_title'] ); ?>"><i class="fab fa-flickr"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['vimeo_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['vimeo_title'] ); ?>"><i class="fab fa-vimeo-v"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['behance_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['behance_title'] ); ?>"><i class="fab fa-behance"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['dribble_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['dribble_title'] ); ?>"><i class="fab fa-dribbble"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['pinterest_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['pinterest_title'] ); ?>"><i class="fab fa-pinterest-p"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['gitub_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['gitub_title'] ); ?>"><i class="fab fa-github"></i></a></li>
                            <?php endif; ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                    <div class="member-info">
                        <?php
                                $title_tag  = tag_escape( $settings['title_tag'] );
                                $title_attr = $this->get_render_attribute_string( 'title_team' );

                                if ( ! empty( $item_url ) ) {
                                    // With link
                                    printf(
                                        '<%1$s %2$s><a class="pf-el-team-name title" href="%4$s">%3$s</a></%1$s>',
                                        $title_tag,
                                        $title_attr,
                                        $title,
                                        esc_url( $item_url )
                                    );
                                } else {
                                    // Without link
                                    printf(
                                        '<%1$s %2$s>%3$s</%1$s>',
                                        $title_tag,
                                        $title_attr,
                                        $title
                                    );
                                }
                                ?>
                        <?php if( !empty($item['designation']) ) : ?>
                        <span class="position pf-el-team-desi"><?php echo pf_kses( $item['designation'] ); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Chefs Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-4' ) : 
    $this->add_render_attribute('title_args', 'class', 'title pf-el-title');   
?>
<!--====== Start Team Section ======-->
<section class="team-section pt-110 pb-80 pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-55 wow fadeInDown">
                    <?php if ( !empty($settings['tp_team_sub_title']) ) : ?>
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

                    <?php echo pf_kses($settings['tp_team_sub_title']); ?></span>
                    <?php endif; ?>
                    <?php
                        if ( !empty($settings['tp_team_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_team_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_team_title' ] )
                            );
                        endif;
                    ?>
                    <?php if ( !empty($settings['tp_team_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses( $settings['tp_team_description'] ); ?></p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <?php foreach ( $settings['teams'] as $key => $item ) :
                $title = pf_kses( $item['title' ] );
                $item_url = esc_url($item['item_url']);
                $key = $key+1;
                if ( !empty($item['image']['url']) ) {
                    $tp_team_image_url = !empty($item['image']['id']) ? wp_get_attachment_image_url( $item['image']['id'], $settings['thumbnail_size']) : $item['image']['url'];
                    $tp_team_image_alt = get_post_meta($item["image"]["id"], "_wp_attachment_image_alt", true);
                }     
                $this->add_render_attribute( 'title_team', 'class', 'pf-el-team-name' );       
            ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                <!--=== Team Item ===-->
                <div class="team-item style-two mb-40 wow fadeInUp pf-el-item" data-wow-delay=".25s">
                    <?php if(!empty($tp_team_image_url)) : ?>
                    <div class="member-image">
                        <img src="<?php echo esc_url($tp_team_image_url); ?>" alt="<?php echo esc_attr($tp_team_image_alt); ?>">
                    </div>
                    <?php endif; ?>
                    <div class="member-info">
                        <?php
                        $title_tag  = tag_escape( $settings['title_tag'] );
                        $title_attr = $this->get_render_attribute_string( 'title_team' );

                        if ( ! empty( $item_url ) ) {
                            // With link
                            printf(
                                '<%1$s %2$s><a class="pf-el-team-name title" href="%4$s">%3$s</a></%1$s>',
                                $title_tag,
                                $title_attr,
                                $title,
                                esc_url( $item_url )
                            );
                        } else {
                            // Without link
                            printf(
                                '<%1$s %2$s>%3$s</%1$s>',
                                $title_tag,
                                $title_attr,
                                $title
                            );
                        }
                        ?>
                        <?php if( !empty($item['designation']) ) : ?>
                        <span class="position pf-el-team-desi"><?php echo pf_kses( $item['designation'] ); ?></span>
                        <?php endif; ?>
                        <?php if( !empty($item['show_social'] ) ) : ?>
                        <ul class="social-link">
                            <?php if ( ! empty( $item['web_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['web_title'] ); ?>"><i class="fas fa-globe"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['phone_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['phone_title'] ); ?>"><i class="fas fa-phone"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['facebook_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['facebook_title'] ); ?>"><i class="fab fa-facebook-f"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['twitter_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['twitter_title'] ); ?>"><i class="fab fa-twitter"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['linkedin_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['linkedin_title'] ); ?>"><i class="fab fa-linkedin"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['instagram_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['instagram_title'] ); ?>"><i class="fab fa-instagram"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['youtube_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['youtube_title'] ); ?>"><i class="fab fa-youtube"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['googleplus_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['googleplus_title'] ); ?>"><i class="fab fa-google-plus-g"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['flickr_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['flickr_title'] ); ?>"><i class="fab fa-flickr"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['vimeo_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['vimeo_title'] ); ?>"><i class="fab fa-vimeo-v"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['behance_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['behance_title'] ); ?>"><i class="fab fa-behance"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['dribble_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['dribble_title'] ); ?>"><i class="fab fa-dribbble"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['pinterest_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['pinterest_title'] ); ?>"><i class="fab fa-pinterest-p"></i></a></li>
                            <?php endif; ?>

                            <?php if ( ! empty( $item['gitub_title'] ) ) : ?>
                                <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['gitub_title'] ); ?>"><i class="fab fa-github"></i></a></li>
                            <?php endif; ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Team Section ======-->
<?php else : 
    $this->add_render_attribute('title_args', 'class', 'pf-el-title');   
?>
 <!--===== Start Team Section ======-->
<section class="team-section pt-120 pb-90 home-one pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--== Section Title ===-->
                <div class="section-title text-center mb-60 wow fadeInDown">
                    <?php if ( !empty($settings['tp_team_sub_title']) ) : ?>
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

                    <?php echo pf_kses($settings['tp_team_sub_title']); ?></span>
                    <?php endif; ?>
                    <?php
                        if ( !empty($settings['tp_team_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_team_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_team_title' ] )
                            );
                        endif;
                    ?>
                    <?php if ( !empty($settings['tp_team_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses( $settings['tp_team_description'] ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <?php foreach ( $settings['teams'] as $key => $item ) :
                $title = pf_kses( $item['title' ] );
                $item_url = esc_url($item['item_url']);
                $key = $key+1;
                if ( !empty($item['image']['url']) ) {
                    $tp_team_image_url = !empty($item['image']['id']) ? wp_get_attachment_image_url( $item['image']['id'], $settings['thumbnail_size']) : $item['image']['url'];
                    $tp_team_image_alt = get_post_meta($item["image"]["id"], "_wp_attachment_image_alt", true);
                }     
                $this->add_render_attribute( 'title_team', 'class', 'pf-el-team-name' );       
            ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                <!--== Team Item ===-->
                <div class="team-item style-three mb-40 wow fadeInUp pf-el-item">
                    <div class="member-image">
                        <?php if(!empty($tp_team_image_url)) : ?>
                        <img src="<?php echo esc_url($tp_team_image_url); ?>" alt="<?php echo esc_attr($tp_team_image_alt); ?>">
                        <?php endif; ?>
                        <div class="hover-content">
                            <?php if( !empty($item['show_social'] ) ) : ?>
                            <div class="social-box">
                                <ul class="social-link">
                                    <?php if ( ! empty( $item['web_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['web_title'] ); ?>"><i class="fas fa-globe"></i></a></li>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['phone_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['phone_title'] ); ?>"><i class="fas fa-phone"></i></a></li>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['facebook_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['facebook_title'] ); ?>"><i class="fab fa-facebook-f"></i></a></li>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['twitter_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['twitter_title'] ); ?>"><i class="fab fa-twitter"></i></a></li>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['linkedin_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['linkedin_title'] ); ?>"><i class="fab fa-linkedin"></i></a></li>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['instagram_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['instagram_title'] ); ?>"><i class="fab fa-instagram"></i></a></li>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['youtube_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['youtube_title'] ); ?>"><i class="fab fa-youtube"></i></a></li>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['googleplus_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['googleplus_title'] ); ?>"><i class="fab fa-google-plus-g"></i></a></li>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['flickr_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['flickr_title'] ); ?>"><i class="fab fa-flickr"></i></a></li>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['vimeo_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['vimeo_title'] ); ?>"><i class="fab fa-vimeo-v"></i></a></li>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['behance_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['behance_title'] ); ?>"><i class="fab fa-behance"></i></a></li>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['dribble_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['dribble_title'] ); ?>"><i class="fab fa-dribbble"></i></a></li>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['pinterest_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['pinterest_title'] ); ?>"><i class="fab fa-pinterest-p"></i></a></li>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['gitub_title'] ) ) : ?>
                                        <li><a class="pf-el-team-social" href="<?php echo esc_url( $item['gitub_title'] ); ?>"><i class="fab fa-github"></i></a></li>
                                    <?php endif; ?>
                                </ul>

                            </div>
                            <?php endif; ?>
                            <div class="member-info">
                                
                                    <?php
                                    $title_tag = tag_escape( $settings['title_tag'] );

                                    // Add class conditionally
                                    if ( empty( $item_url ) ) {
                                        $this->add_render_attribute( 'title_team', 'class', 'title' );
                                    }

                                    $title_attr = $this->get_render_attribute_string( 'title_team' );

                                    if ( ! empty( $item_url ) ) {
                                        // With link
                                        printf(
                                            '<%1$s %2$s><a class="pf-el-team-name title" href="%4$s">%3$s</a></%1$s>',
                                            $title_tag,
                                            $title_attr,
                                            $title,
                                            esc_url( $item_url )
                                        );
                                    } else {
                                        // Without link → title class applied here
                                        printf(
                                            '<%1$s %2$s>%3$s</%1$s>',
                                            $title_tag,
                                            $title_attr,
                                            $title
                                        );
                                    }
                                    ?>

                                <?php if( !empty($item['designation']) ) : ?>
                                <span class="position pf-el-team-desi"><?php echo pf_kses( $item['designation'] ); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--===== End Team Section ======-->

<?php endif;
    }
}

$widgets_manager->register( new TP_Team() );