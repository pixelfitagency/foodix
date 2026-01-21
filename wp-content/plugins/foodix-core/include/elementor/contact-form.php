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
class TP_Contact_Form extends Widget_Base {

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
		return 'tp-contact-form';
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
		return __( 'Contact Form', 'foodix' );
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


    public function get_tp_contact_form(){
        if ( ! class_exists( 'WPCF7' ) ) {
            return;
        }
        $tp_cfa         = array();
        $tp_cf_args     = array( 'posts_per_page' => -1, 'post_type'=> 'wpcf7_contact_form' );
        $tp_forms       = get_posts( $tp_cf_args );
        $tp_cfa         = ['0' => esc_html__( 'Select Form', 'foodix' ) ];
        if( $tp_forms ){
            foreach ( $tp_forms as $tp_form ){
                $tp_cfa[$tp_form->ID] = $tp_form->post_title;
            }
        }else{
            $tp_cfa[ esc_html__( 'No contact form found', 'foodix' ) ] = 0;
        }
        return $tp_cfa;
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
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();
        
        $this->tp_section_title_render_controls('contact', 'Section Title', 'Sub Title', 'your title here', 'Hic nesciunt galisum aut dolorem aperiam eum soluta quod ea cupiditate.', ['layout-1', 'layout-2']);
		$this->start_controls_section(
            '_contact_thumb',
            [
                'label' => esc_html__( 'Thumb', 'foodix' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'tp_design_style' => 'layout-2'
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
                    'tp_design_style' => ['layout-1', 'layout-2']
                ]
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'tpcore_contact',
            [
                'label' => esc_html__('Contact Form', 'foodix'),
            ]
        );

        $this->add_control(
            'tpcore_select_contact_form',
            [
                'label'   => esc_html__( 'Select Form', 'foodix' ),
                'type'    => Controls_Manager::SELECT,
                'default' => '0',
                'options' => $this->get_tp_contact_form(),
            ]
        );
        $this->add_control(
            'contact_form_title', [
                'label' => esc_html__( 'Contact Form Title', 'foodix' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'Contract From' , 'foodix' ),
                'label_block' => true,
                'condition' => [
                    'tp_design_style' => ['layout-10', 'layout-20']
                ]
            ]
        );
        $this->add_control(
            'contact_form_description',
            [
                'label' => esc_html__('Contact Form Description', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Reach out anytime — we re here to help with your organic food needs.',
                'label_block' => true,
                'condition' => [
                    'tp_design_style' => ['layout-10', 'layout-20']
                ]
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'map',
            [
                'label' => esc_html__('Map', 'foodix'),
                'condition' => [
                    'tp_design_style' => 'layout-1'
                ]
            ]
        );
        $this->add_control(
            'Map_Code', [
                'label' => esc_html__( 'Map Code', 'foodix' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__( 'Enter Map Code Here' , 'foodix' ),
                'label_block' => true,
            ]
        );
        $this->end_controls_section();

	}

    protected function style_tab_content(){
        $this->tp_section_style_controls('contact_section', 'Section Style', '.ele-section');
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle', ['layout-1', 'layout-2']);
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title', ['layout-1', 'layout-2']);
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content', ['layout-1', 'layout-2']);
		$this->tp_icon_style('section_title_icon', 'Section Icon/Image/SVG', '.pf-el-section-icon');

		//$this->tp_basic_style_controls('section_contact_title', 'Section - Contact Form Title', '.pf-el-cft_title', 'layout-1');
		//$this->tp_basic_style_controls('section_contact_desc_title', 'Section - Contact Form Description', '.pf-el-cft_d_title', 'layout-1');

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

<?php if ( $settings['tp_design_style']  == 'layout-2' ):

    $this->add_render_attribute('title_args', 'class', 'pf-el-title');

    if ( !empty($settings['accordion_image']['url']) ) {
        $accordion_image = !empty($settings['accordion_image']['id']) ? wp_get_attachment_image_url( $settings['accordion_image']['id'], $settings['thumbnail_size_size']) : $settings['accordion_image']['url'];
        $accordion_image_alt = get_post_meta($settings["accordion_image"]["id"], "_wp_attachment_image_alt", true);
    } 

?>

<!--====== Start Contact Section ======-->
<section class="contact-section pt-120 gray-bg ele-section">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-md-12">
                <!--=== Section Content Box ===-->
                <div class="contact-wrapper">
                    <!--===  Section title  ===-->
                    <div class="section-title mb-50 wow fadeInDown">
                        <?php if ( !empty($settings['tp_contact_sub_title']) ) : ?>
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

                        <?php echo pf_kses( $settings['tp_contact_sub_title'] ); ?></span>
                        <?php endif; ?>

                        <?php
                        if ( !empty($settings['tp_contact_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_contact_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_contact_title' ] )
                            );
                        endif;
                        ?>
                    <?php if ( !empty($settings['tp_contact_description']) ) : ?>
                    <p class="mb-35 pf-el-content"><?php echo pf_kses( $settings['tp_contact_description'] ); ?></p>
                    <?php endif; ?>
                    </div>
                    <!--===  Contact Form  ===-->
                    <?php if( !empty($settings['tpcore_select_contact_form']) ) : ?>
                    <?php echo do_shortcode( '[contact-form-7  id="'.$settings['tpcore_select_contact_form'].'"]' ); ?>
                    <?php else : ?>
                    <?php echo '<div class="alert alert-info"><p class="m-0">' . __('Please Select contact form.', 'foodix' ). '</p></div>'; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-xl-6 col-md-12 d-none d-xl-block">
                <!--=== Contact Image Box ===-->
                <?php if(!empty($accordion_image)) : ?>
                <div class="contact-image-box text-end wow fadeInDown">
                    <img src="<?php echo esc_url($accordion_image)?>" alt="<?php echo esc_attr($accordion_image_alt)?>">
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section><!--====== End Contact Section ======-->

<?php else :

 	if ( !empty($settings['accordion_image']['url']) ) {
        $accordion_image = !empty($settings['accordion_image']['id']) ? wp_get_attachment_image_url( $settings['accordion_image']['id'], $settings['thumbnail_size_size']) : $settings['accordion_image']['url'];
        $accordion_image_alt = get_post_meta($settings["accordion_image"]["id"], "_wp_attachment_image_alt", true);
    } 
    $this->add_render_attribute('title_args', 'class', 'traffic-item-content-title pf-el-title');
?>


<!--====== Start Booking Section ======-->
<section class="booking-map-section ele-section">
    <div class="booking-map-wrapper">
        <?php if(!empty($settings['Map_Code'])) : ?>
        <div class="map-box">
            
            <?php echo pf_kses($settings['Map_Code'])?>
        </div>
        <?php endif; ?>
        <div class="booking-form-wrapper">
            <div class="section-content-box wow fadeInUp">
                <div class="section-title text-white">
                    <?php if ( !empty($settings['tp_contact_sub_title']) ) : ?>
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
                    
                    <?php echo pf_kses( $settings['tp_contact_sub_title'] ); ?></span>
                    <?php endif; ?>

                    <?php
                        if ( !empty($settings['tp_contact_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_contact_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_contact_title' ] )
                            );
                        endif;
                    ?>
                </div>
                <?php if ( !empty($settings['tp_contact_description']) ) : ?>
                <p class="mb-35 pf-el-content"><?php echo pf_kses( $settings['tp_contact_description'] ); ?></p>
                <?php endif; ?>

                <?php if( !empty($settings['tpcore_select_contact_form']) ) : ?>
                <?php echo do_shortcode( '[contact-form-7  id="'.$settings['tpcore_select_contact_form'].'"]' ); ?>
                <?php else : ?>
                <?php echo '<div class="alert alert-info"><p class="m-0">' . __('Please Select contact form.', 'foodix' ). '</p></div>'; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section><!--====== End Booking Section ======-->


<?php endif; 
	}
}

$widgets_manager->register( new TP_Contact_Form() );