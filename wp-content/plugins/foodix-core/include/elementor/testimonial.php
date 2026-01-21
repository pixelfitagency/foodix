<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Repeater;
use \Elementor\Utils;
use TPCore\Elementor\Controls\Group_Control_TPBGGradient;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Testimonial extends Widget_Base {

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
		return 'tp-testimonial';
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
		return __( 'Testimonial', 'foodix' );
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

        // title/content
        $this->tp_section_title_render_controls('testimonial', 'Section Title', 'Sub Title', 'your title here', $default_description = 'Hic nesciunt galisum aut dolorem aperiam eum soluta quod ea cupiditate.', ['layout-1', 'layout-2', 'layout-3', 'layout-4', 'layout-5']);

        // Review group
        $this->start_controls_section(
            'review_list',
            [
                'label' => esc_html__( 'Review List', 'foodix' ),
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

        // rating
        $repeater->add_control(
            'tp_testi_rating',
            [
                'label' => esc_html__('Select Rating Count', 'foodix'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '1' => esc_html__('Single Star', 'foodix'),
                    '2' => esc_html__('2 Star', 'foodix'),
                    '3' => esc_html__('3 Star', 'foodix'),
                    '4' => esc_html__('4 Star', 'foodix'),
                    '5' => esc_html__('5 Star', 'foodix'),
                ],
                'default' => '5',
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_5']
                ]
            ]
        );

        $repeater->add_control(
            'reviewer_image',
            [
                'label' => esc_html__( 'Reviewer Image', 'foodix' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'dynamic' => [
                    'active' => true,
                ],
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_5']
                ]
            ]
        );
        $repeater->add_control(
            'review_content',
            [
                'label' => esc_html__( 'Review Content', 'foodix' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'rows' => 10,
                'default' => 'Aklima The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections Bonorum et Malorum original.',
                'placeholder' => esc_html__( 'Type your review content here', 'foodix' ),
            ]
        );
        $repeater->add_control(
            'reviewer_name', [
                'label' => esc_html__( 'Reviewer Name', 'foodix' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Rasalina William' , 'foodix' ),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_5']
                ]
            ]
        );

        $repeater->add_control(
            'reviewer_title', [
                'label' => esc_html__( 'Reviewer Designation', 'foodix' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'CEO at YES Germany' , 'foodix' ),
                'label_block' => true,
                'condition' => [
                    'repeater_condition' => ['style_1', 'style_2', 'style_3', 'style_5']
                ]
            ]
        );

        $this->add_control(
            'reviews_list',
            [
                'label' => esc_html__( 'Review List', 'foodix' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' =>  $repeater->get_controls(),
                'default' => [
                    [
                        'reviewer_name' => esc_html__( 'Rasalina William', 'foodix' ),
                        'reviewer_title' => esc_html__( 'CEO at YES Germany', 'foodix' ),
                        'review_content' => esc_html__( 'Construction can be defined as the art of building something. These construction quotes will put into perspective the fact that construction can be', 'foodix' ),
                    ],
                    [
                        'reviewer_name' => esc_html__( 'Rasalina William', 'foodix' ),
                        'reviewer_title' => esc_html__( 'CEO at YES Germany', 'foodix' ),
                        'review_content' => esc_html__( 'Construction can be defined as the art of building something. These construction quotes will put into perspective the fact that construction can be', 'foodix' ),
                    ],
                    [
                        'reviewer_name' => esc_html__( 'Rasalina William', 'foodix' ),
                        'reviewer_title' => esc_html__( 'CEO at YES Germany', 'foodix' ),
                        'review_content' => esc_html__( 'Construction can be defined as the art of building something. These construction quotes will put into perspective the fact that construction can be', 'foodix' ),
                    ],

                ],
                'title_field' => '{{{ reviewer_name }}}',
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
                    'tp_design_style' => ['style_1', 'style_2', 'style_3']
                ]
            ]
        );
        $this->end_controls_section();
        // Review group
        $this->start_controls_section(
            'testimonial_bg',
            [
                'label' => esc_html__( 'Testimonial Background Image', 'foodix' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'tp_design_style' => 'layout-2'
                ]
            ]
        );
        $this->add_control(
            'testimonial_bg_img',
            [
                'label' => esc_html__( 'Choose Image', 'foodix' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
                'dynamic' => [
                    'active' => true,
                ],
                'condition' => [
                    'tp_design_style' => 'layout-2'
                ]
            ]
        );
        $this->end_controls_section();
        
	}

    // style_tab_content
    protected function style_tab_content(){
        $this->tp_section_style_controls('testi_section', 'Section - Style', '.pf-el-section');
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle', ['layout-1', 'layout-2', 'layout-3', 'layout-4','layout-5']);
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title', ['layout-1', 'layout-2', 'layout-3', 'layout-4','layout-5']);
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content', ['layout-1', 'layout-2', 'layout-3', 'layout-4','layout-5']);
        $this->tp_icon_style('section_icon', 'Section Icon/Image/SVG', '.pf-el-section-icon', ['layout-1', 'layout-2', 'layout-3', 'layout-4','layout-5']);

        # repeater 
        $this->tp_basic_style_controls('rep_content_style', 'Testimonial Content', '.pf-el-rep-content', ['layout-1', 'layout-2', 'layout-3', 'layout-4','layout-5']);
        $this->tp_basic_style_controls('rep_name_style', 'Testimonial Name', '.pf-el-rep-name', ['layout-1', 'layout-2', 'layout-3', 'layout-4','layout-5']);
        $this->tp_basic_style_controls('rep_desi_style', 'Testimonial Designation', '.pf-el-rep-desi', ['layout-1', 'layout-2', 'layout-3', 'layout-4','layout-5']);
        $this->tp_icon_style('rep_star_style', 'Testimonial Review Star', '.pf-el-rep-star', ['layout-1', 'layout-2', 'layout-3', 'layout-4','layout-5']);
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

<!--	Testimonial style 2 -->
<?php if ( $settings['tp_design_style']  == 'layout-2' ):
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');

    // thumbnail
    if ( !empty($settings['testimonial_bg_img']['url']) ) {
        $testimonial_bg_imag = !empty($settings['testimonial_bg_img']['id']) ? wp_get_attachment_image_url( $settings['testimonial_bg_img']['id'], 'full') : $settings['testimonial_bg_img']['url'];
        $testimonial_bg_imag_alt = get_post_meta($settings["testimonial_bg_img"]["id"], "_wp_attachment_image_alt", true);
    }
?>
<!--====== Start Testimonial Section ======-->
<section class="testimonial-section pt-130 home-four">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title text-center mb-50 wow fadeInDown">
                    <?php if ( !empty($settings['tp_testimonial_sub_title']) ) : ?>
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

                    <?php echo pf_kses($settings['tp_testimonial_sub_title']); ?></span>
                    <?php endif; ?>

                    <?php
                    if ( !empty($settings['tp_testimonial_title' ]) ) :
                        printf( '<%1$s %2$s>%3$s</%1$s>',
                        tag_escape( $settings['tp_testimonial_title_tag'] ),
                        $this->get_render_attribute_string( 'title_args' ),
                        pf_kses( $settings['tp_testimonial_title' ] )
                        );
                    endif;
                    ?>
                    <?php if ( !empty($settings['tp_testimonial_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses( $settings['tp_testimonial_description'] ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="testimonial-slider-three wow fadeInUp">
            <?php foreach ($settings['reviews_list'] as $index => $item) : 
            if ( !empty($item['reviewer_image']['url']) ) {
                $tp_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url( $item['reviewer_image']['id'], $settings['thumbnail_size_size']) : $item['reviewer_image']['url'];
                $tp_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
            }    
            ?>
            <!--=== Testimonial Item ===-->
            <div class="testimonial-item style-four">
                <div class="testimonial-content">
                    <div class="author-thumb-item">
                        <?php if(!empty($tp_reviewer_image)) : ?>
                        <div class="author-thumb">
                            <img src="<?php echo esc_url($tp_reviewer_image); ?>" alt="<?php echo esc_attr($tp_reviewer_image_alt); ?>">
                        </div>
                        <?php endif; ?>
                        <div class="author-info">
                            <?php if ( !empty($item['reviewer_name']) ) : ?>
                            <h5 class="pf-el-rep-name"><?php echo pf_kses($item['reviewer_name']); ?></h5>
                            <?php endif; ?>
                            <?php if(!empty($item['reviewer_title'])) : ?>
                            <span class="position pf-el-rep-desi"><?php echo pf_kses($item['reviewer_title']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ( !empty($item['review_content']) ) : ?>
                    <p class="pf-el-rep-content"><?php echo pf_kses($item['review_content']); ?></p>
                    <?php endif; ?>
                    <ul class="ratings">
                        <!-- <li><i class="fas fa-star"></i></li>
                        <li><i class="fas fa-star"></i></li>
                        <li><i class="fas fa-star"></i></li>
                        <li><i class="fas fa-star"></i></li>
                        <li><i class="fas fa-star"></i></li> -->

                        <?php if ( !empty($item['tp_testi_rating']) ) : ?>
                            <div class="ratings pf-el-rep-star pf-el-rep-star">
                                <?php
                                $tp_rating = intval($item['tp_testi_rating']);
                                $tp_rating_minus = 5 - $tp_rating;

                                // Filled stars
                                for ($i = 1; $i <= $tp_rating; $i++) :
                                    echo '<li><i class="fas fa-star"></i></li>'; // Solid star
                                endfor;

                                // Empty stars
                                for ($i = 1; $i <= $tp_rating_minus; $i++) :
                                    echo '<li><i class="far fa-star"></i></li>'; // Outline star
                                endfor;
                                ?>
                            </div>
                        <?php endif; ?>


                    </ul>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Testimonial Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-3' ) : 

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');   
?>
<!--====== Start Testimonial Section ======-->
<section class="testimonial-section gray-bg pt-120 pb-130">
    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!--=== Section Title ===-->
                    <div class="section-title text-center mb-55 wow fadeInDown">
                        <?php if ( !empty($settings['tp_testimonial_sub_title']) ) : ?>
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

                        <?php echo pf_kses($settings['tp_testimonial_sub_title']); ?></span>
                        <?php endif; ?>
                        <?php
                        if ( !empty($settings['tp_testimonial_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_testimonial_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_testimonial_title' ] )
                            );
                        endif;
                        ?>

                        <?php if ( !empty($settings['tp_testimonial_description']) ) : ?>
                        <p class="pf-el-content"><?php echo pf_kses( $settings['tp_testimonial_description'] ); ?></p>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
            <!--=== Testimonial Slider ===-->
            <div class="testimonial-slider-two wow fadeInUp">
                <?php foreach ($settings['reviews_list'] as $index => $item) : 

                if ( !empty($item['reviewer_image']['url']) ) {
                    $tp_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url( $item['reviewer_image']['id'], $settings['thumbnail_size_size']) : $item['reviewer_image']['url'];
                    $tp_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                }    
                
                ?>
                <!--=== Testimonial Item ===-->
                <div class="testimonial-item style-two mb-40">
                    <div class="testimonial-content">
                        <div class="author-thumb-item">
                            <?php if(!empty($tp_reviewer_image)) : ?>
                                <div class="author-thumb">
                                    <img src="<?php echo esc_url($tp_reviewer_image); ?>" alt="<?php echo esc_attr($tp_reviewer_image_alt); ?>">
                                </div>
                                <?php endif; ?>
                                
                            <div class="author-info">
                                <?php if ( !empty($item['reviewer_name']) ) : ?>
                                    <h5 class="pf-el-rep-name"><?php echo pf_kses($item['reviewer_name']); ?></h5>
                                <?php endif; ?>
                                <?php if(!empty($item['reviewer_title'])) : ?>
                                    <span class="pf-el-rep-desi"><?php echo pf_kses($item['reviewer_title']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if ( !empty($item['review_content']) ) : ?>
                        <p class="pf-el-rep-content"><?php echo pf_kses($item['review_content']); ?></p>
                        <?php endif; ?>

                        <?php if ( !empty($item['tp_testi_rating']) ) : ?>
                            <ul class="ratings rating-four pf-el-rep-star">
                                <?php
                                $tp_rating = intval($item['tp_testi_rating']);
                                $tp_rating_minus = 5 - $tp_rating;

                                // Filled stars
                                for ($i = 1; $i <= $tp_rating; $i++) :
                                    echo '<li><i class="fas fa-star"></i></li>'; // Solid star
                                endfor;

                                // Empty stars
                                for ($i = 1; $i <= $tp_rating_minus; $i++) :
                                    echo '<li><i class="far fa-star"></i></li>'; // Outline star
                                endfor;
                                ?>
                            </ul>
                        <?php endif; ?>

                    </div>
                </div>
                <?php endforeach?>
            </div>
        </div>
    </div>
</section><!--====== End Testimonial Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-4' ) : 

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');

    // thumbnail
    if ( !empty($settings['testimonial_bg_img']['url']) ) {
        $testimonial_bg_imag = !empty($settings['testimonial_bg_img']['id']) ? wp_get_attachment_image_url( $settings['testimonial_bg_img']['id'], 'full') : $settings['testimonial_bg_img']['url'];
        $testimonial_bg_imag_alt = get_post_meta($settings["testimonial_bg_img"]["id"], "_wp_attachment_image_alt", true);
    } 
?>
<!--====== Start Testimonial Section ======-->
<section class="testimonial-section pt-120 pb-130">
    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!--=== Section Title ===-->
                    <div class="section-title text-center mb-55 wow fadeInDown pf-el-section">
                        <?php if ( !empty($settings['tp_testimonial_sub_title']) ) : ?>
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
                        
                        <?php echo pf_kses($settings['tp_testimonial_sub_title']); ?></span>
                        <?php endif; ?>
                        <?php
                        if ( !empty($settings['tp_testimonial_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_testimonial_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_testimonial_title' ] )
                            );
                        endif;
                        ?>
                        <?php if ( !empty($settings['tp_testimonial_description']) ) : ?>
                        <p class="pf-el-content"><?php echo pf_kses( $settings['tp_testimonial_description'] ); ?></p>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
            <div class="row">
                <!--=== Testimonial Slider Two ===-->
                <div class="testimonial-slider-two wow fadeInUp">

                    <?php foreach ($settings['reviews_list'] as $index => $item) : 
                    if ( !empty($item['reviewer_image']['url']) ) {
                        $tp_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url( $item['reviewer_image']['id'], $settings['thumbnail_size_size']) : $item['reviewer_image']['url'];
                        $tp_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                    }    
                    ?>
                    <!--=== Testimonial Item ===-->
                    <div class="testimonial-item style-two mb-40">
                        <div class="testimonial-content">
                            <div class="author-thumb-item">

                                <?php if(!empty($tp_reviewer_image)) : ?>
                                <div class="author-thumb">
                                    <img src="<?php echo esc_url($tp_reviewer_image); ?>" alt="<?php echo esc_attr($tp_reviewer_image_alt); ?>">
                                </div>
                                <?php endif; ?>

                                <div class="author-info">
                                    <?php if ( !empty($item['reviewer_name']) ) : ?>
                                    <h5 class="pf-el-rep-name"><?php echo pf_kses($item['reviewer_name']); ?></h5>
                                    <?php endif; ?>
                                    <?php if(!empty($item['reviewer_title'])) : ?>
                                    <span class="pf-el-rep-desi"><?php echo pf_kses($item['reviewer_title']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if ( !empty($item['review_content']) ) : ?>
                            <p class="pf-el-rep-content"><?php echo pf_kses($item['review_content']); ?></p>
                            <?php endif; ?>
                            
                            <?php if ( !empty($item['tp_testi_rating']) ) : ?>
                            <ul class="ratings rating-four pf-el-rep-star">
                                <?php
                                $tp_rating = intval($item['tp_testi_rating']);
                                $tp_rating_minus = 5 - $tp_rating;

                                // Filled stars
                                for ($i = 1; $i <= $tp_rating; $i++) :
                                    echo '<li><i class="fas fa-star"></i></li>'; // Solid star
                                endfor;

                                // Empty stars
                                for ($i = 1; $i <= $tp_rating_minus; $i++) :
                                    echo '<li><i class="far fa-star"></i></li>'; // Outline star
                                endfor;
                                ?>
                            </ul>
                        <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach?>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Testimonial Section ======-->

<?php elseif ( $settings['tp_design_style']  == 'layout-5' ) : 

    $this->add_render_attribute('title_args', 'class', ' pf-el-title');

    // thumbnail
    if ( !empty($settings['testimonial_bg_img']['url']) ) {
        $testimonial_bg_imag = !empty($settings['testimonial_bg_img']['id']) ? wp_get_attachment_image_url( $settings['testimonial_bg_img']['id'], 'full') : $settings['testimonial_bg_img']['url'];
        $testimonial_bg_imag_alt = get_post_meta($settings["testimonial_bg_img"]["id"], "_wp_attachment_image_alt", true);
    } 
?>
<!--====== Start Testimoinial Section ======-->
<section class="testimoinial-section home-one gray-bg pt-120 pb-130 pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--=== Section Title ===-->
                <div class="section-title text-center mb-50 wow fadeInDown">
                    <?php if ( !empty($settings['tp_testimonial_sub_title']) ) : ?>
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
                    
                    <?php echo pf_kses($settings['tp_testimonial_sub_title']); ?></span>
                    <?php endif; ?>
                    <?php
                    if ( !empty($settings['tp_testimonial_title' ]) ) :
                        printf( '<%1$s %2$s>%3$s</%1$s>',
                        tag_escape( $settings['tp_testimonial_title_tag'] ),
                        $this->get_render_attribute_string( 'title_args' ),
                        pf_kses( $settings['tp_testimonial_title' ] )
                        );
                    endif;
                    ?>
                    <?php if ( !empty($settings['tp_testimonial_description']) ) : ?>
                        <p class="pf-el-content"><?php echo pf_kses( $settings['tp_testimonial_description'] ); ?></p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <!--=== Testimonial Slider ===-->
        <div class="testimonial-slider-one wow fadeInUp">
            <?php foreach ($settings['reviews_list'] as $index => $item) : 
            if ( !empty($item['reviewer_image']['url']) ) {
                $tp_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url( $item['reviewer_image']['id'], $settings['thumbnail_size_size']) : $item['reviewer_image']['url'];
                $tp_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
            }    
            ?>
            <!--=== Testimonial Item ===-->
            <div class="testimonial-item style-one mb-40">
                <div class="testimonial-content">
                    <div class="author-thumb-item d-flex mb-25">
                        <?php if(!empty($tp_reviewer_image)) : ?>
                        <div class="author-thumb">
                            <img src="<?php echo esc_url($tp_reviewer_image); ?>" alt="<?php echo esc_attr($tp_reviewer_image_alt); ?>">
                        </div>
                        <?php endif; ?>
                        <div class="author-info">
                            <?php if ( !empty($item['reviewer_name']) ) : ?>
                            <h5 class="pf-el-rep-name"><?php echo pf_kses($item['reviewer_name']); ?></h5>
                            <?php endif; ?>
                            <?php if(!empty($item['reviewer_title'])) : ?>
                            <span class="pf-el-rep-desi"><?php echo pf_kses($item['reviewer_title']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ( !empty($item['review_content']) ) : ?>
                    <p class="pf-el-rep-content"><?php echo pf_kses($item['review_content']); ?></p>
                    <?php endif; ?>
                    <?php if ( !empty($item['tp_testi_rating']) ) : ?>
                        <ul class="ratings rating-four pf-el-rep-star">
                            <?php
                            $tp_rating = intval($item['tp_testi_rating']);
                            $tp_rating_minus = 5 - $tp_rating;

                            // Filled stars
                            for ($i = 1; $i <= $tp_rating; $i++) :
                                echo '<li><i class="fas fa-star"></i></li>'; // Solid star
                            endfor;

                            // Empty stars
                            for ($i = 1; $i <= $tp_rating_minus; $i++) :
                                echo '<li><i class="far fa-star"></i></li>'; // Outline star
                            endfor;
                            ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach?>
        </div>
    </div>
</section><!--====== End Testimoinial Section ======-->

<?php else:
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');
?>
<!--===== Start Testimonial Section ======-->
<section class="testimonial-section pf-el-section">
    <!--=== Testimonial Wrapper ===-->
    <div class="testimonial-wrapper-bgc gray-bg pt-120 pb-130">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!--=== Section Title ===-->
                    <div class="section-title text-center mb-50 wow fadeInDown">
                        <?php if ( !empty($settings['tp_testimonial_sub_title']) ) : ?>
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

                        <?php echo pf_kses($settings['tp_testimonial_sub_title']); ?></span>
                        <?php endif; ?>
                        <?php
                        if ( !empty($settings['tp_testimonial_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_testimonial_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_testimonial_title' ] )
                            );
                        endif;
                        ?>
                        <?php if ( !empty($settings['tp_testimonial_description']) ) : ?>
                        <p class="pf-el-content"><?php echo pf_kses( $settings['tp_testimonial_description'] ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!--=== Testimonial Slider Two ===-->
            <div class="testimonial-slider-two wow fadeInUp">
                <?php foreach ($settings['reviews_list'] as $index => $item) : 

                if ( !empty($item['reviewer_image']['url']) ) {
                    $tp_reviewer_image = !empty($item['reviewer_image']['id']) ? wp_get_attachment_image_url( $item['reviewer_image']['id'], $settings['thumbnail_size_size']) : $item['reviewer_image']['url'];
                    $tp_reviewer_image_alt = get_post_meta($item["reviewer_image"]["id"], "_wp_attachment_image_alt", true);
                }    
                
                ?>
                <!--=== Testimonial Item ===-->
                <div class="testimonial-item style-three mb-60">
                    <div class="testimonial-content">

                        <?php if ( !empty($item['tp_testi_rating']) ) : ?>
                            <ul class="ratings pf-el-rep-star">
                                <?php
                                $tp_rating = intval($item['tp_testi_rating']);
                                $tp_rating_minus = 5 - $tp_rating;

                                // Filled stars
                                for ($i = 1; $i <= $tp_rating; $i++) :
                                    echo '<li><i class="fas fa-star"></i></li>'; // Solid star
                                endfor;

                                // Empty stars
                                for ($i = 1; $i <= $tp_rating_minus; $i++) :
                                    echo '<li><i class="far fa-star"></i></li>'; // Outline star
                                endfor;
                                ?>
                            </ul>
                        <?php endif; ?>


                        <?php if ( !empty($item['review_content']) ) : ?>
                        <p class="pf-el-rep-content"><?php echo pf_kses($item['review_content']); ?></p>
                        <?php endif; ?>

                        <div class="author-quote-item d-flex">
                            <div class="author-thumb-item d-flex">
                                
                                <?php if(!empty($tp_reviewer_image)) : ?>
                                <div class="author-thumb">
                                    <img src="<?php echo esc_url($tp_reviewer_image); ?>" alt="<?php echo esc_attr($tp_reviewer_image_alt); ?>">
                                </div>
                                <?php endif; ?>
                                <div class="author-info">
                                    <?php if ( !empty($item['reviewer_name']) ) : ?>
                                    <h5 class="pf-el-rep-name"><?php echo pf_kses($item['reviewer_name']); ?></h5>
                                    <?php endif; ?>
                                    <?php if(!empty($item['reviewer_title'])) : ?>
                                    <span class="pf-el-rep-desi"><?php echo pf_kses($item['reviewer_title']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="quote">
                                <i class="far fa-quote-right"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <?php endforeach?>
            </div>
        </div>
    </div>
</section><!--===== End Testimonial Section ======-->

<?php endif; 
	}
}

$widgets_manager->register( new TP_Testimonial() );