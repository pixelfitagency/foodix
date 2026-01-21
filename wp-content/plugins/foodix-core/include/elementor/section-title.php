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
class TP_section_title extends Widget_Base {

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
		return 'tp-section-title';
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
		return __( 'Section Title', 'foodix' );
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
                ],
                'default' => 'layout-1',
            ]
        );

        $this->end_controls_section();

        // title/content
        $this->tp_section_title_render_controls('section', 'Section Title', 'Sub Title', 'your title here', $default_description = 'Hic nesciunt galisum aut dolorem aperiam eum soluta quod ea cupiditate.', ['layout-1', 'layout-2']);

        $this->tp_button_render('section', 'Button', 'layout-2'); 

        
	}

    // style_tab_content
    protected function style_tab_content(){
        $this->tp_section_style_controls('testi_section', 'Section - Style', '.pf-el-section');
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle', ['layout-1', 'layout-2']);
        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title', ['layout-1', 'layout-2']);
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content', ['layout-1', 'layout-2']);
        $this->tp_icon_style('section_icon', 'Section Icon/Image/SVG', '.pf-el-section-icon', ['layout-1', 'layout-2']);

        $this->tp_link_controls_style('section_btn', 'Section - Button', '.pf-el-btn', 'layout-2');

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

<!--	testimonial style 2 -->
<?php if ( $settings['tp_design_style']  == 'layout-2' ):
$this->add_render_attribute('title_args', 'class', ' pf-el-title');


   if ('2' == $settings['tp_section_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_section_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_section_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_section_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
        }
    }

?>
<div class="container">
    <div class="row align-items-center justify-content-center">
        <div class="col-lg-6">
            <!--==== Section-title ===-->
            <div class="section-title mb-50 text-center text-lg-start" data-aos="fade-up" data-aos-duration="1000">
                <?php if ( !empty($settings['tp_section_sub_title']) ) : ?>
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
                
                
               <?php echo pf_kses($settings['tp_section_sub_title']); ?></span>
                <?php endif; ?>
                <?php
                if ( !empty($settings['tp_section_title' ]) ) :
                    printf( '<%1$s %2$s>%3$s</%1$s>',
                    tag_escape( $settings['tp_section_title_tag'] ),
                    $this->get_render_attribute_string( 'title_args' ),
                    pf_kses( $settings['tp_section_title' ] )
                    );
                endif;
                ?>
                <?php if ( !empty($settings['tp_section_description']) ) : ?>
                <p class="pf-el-content"><?php echo pf_kses( $settings['tp_section_description'] ); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-6">
            <!--=== foodix Button ===-->
            <div class="foodix-button mb-60 text-lg-end text-center" data-aos="fade-up" data-aos-duration="1200">
                <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_section_btn_text']); ?></a>
            </div>
        </div>
    </div>
</div>

<?php else:
    $this->add_render_attribute('title_args', 'class', ' pf-el-title');
?>
<div class="section-title mb-50 text-center pf-el-section" data-aos="fade-up" data-aos-duration="1000">
    <?php if ( !empty($settings['tp_section_sub_title']) ) : ?>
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

    <?php echo pf_kses($settings['tp_section_sub_title']); ?></span>
    <?php endif; ?>
    <?php
    if ( !empty($settings['tp_section_title' ]) ) :
        printf( '<%1$s %2$s>%3$s</%1$s>',
        tag_escape( $settings['tp_section_title_tag'] ),
        $this->get_render_attribute_string( 'title_args' ),
        pf_kses( $settings['tp_section_title' ] )
        );
    endif;
    ?>
    <?php if ( !empty($settings['tp_section_description']) ) : ?>
    <p class="pf-el-content"><?php echo pf_kses( $settings['tp_section_description'] ); ?></p>
    <?php endif; ?>
</div>
<?php endif; 
	}
}

$widgets_manager->register( new TP_section_title() );