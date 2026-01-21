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
class Error_404 extends Widget_Base {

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
		return 'tp-faq';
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
		return __( 'Error', 'foodix' );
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
                ],
                'default' => 'layout-1',
            ]
        );
        $this->end_controls_section();


        // title/content
        $this->tp_section_title_render_controls('error', 'Section Title', 'Sub Title', 'your title here', $default_description = 'Hic nesciunt galisum aut dolorem aperiam eum soluta quod ea cupiditate.', 'layout-1');
        $this->tp_button_render('cta', 'Error Button', 'layout-1'); 



		$this->start_controls_section(
            '_accordion_thumb',
            [
                'label' => esc_html__( 'BG Image', 'foodix' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'tp_design_style' => 'layout-1'
                ]
            ]
        );

        $this->add_control(
            'error_bg_image',
            [
                'label' => esc_html__( 'BG Image', 'foodix' ),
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
                'name' => 'bg_error_size',
                'default' => 'thumbnail',
                'exclude' => ['custom'],
                'separator' => 'none',
                'condition' => [
                    'tp_design_style' => 'layout-1'
                ]
            ]
        );
        $this->end_controls_section();

        
	}

	protected function style_tab_content(){
		$this->tp_section_style_controls('faq_section', 'Section - Style', '.pf-el-section');
        $this->tp_basic_style_controls('section_subtitle', 'Section - Subtitle', '.pf-el-subtitle', 'layout-1');
        $this->tp_icon_style('title_icon', 'Section Icon/Image/SVG', '.pf-el-section-icon', 'layout-1');

        $this->tp_basic_style_controls('section_title', 'Section - Title', '.pf-el-title', 'layout-1');
        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content', 'layout-1');
        # repeater 
        $this->tp_basic_style_controls('rep_title_style', 'Faq Title', '.pf-el-rep-title', ['layout-1', 'layout-2', 'layout-3']);
        $this->tp_basic_style_controls('rep_des_style', 'Faq Description', '.pf-el-rep-des', ['layout-1', 'layout-2', 'layout-3']);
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


<?php elseif ( $settings['tp_design_style']  == 'layout-3' ) : 

?>

<?php else : 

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
    if ( !empty($settings['error_bg_image']['url']) ) {
        $error_bg_image = !empty($settings['error_bg_image']['id']) ? wp_get_attachment_image_url( $settings['error_bg_image']['id'], $settings['bg_error_size_size']) : $settings['error_bg_image']['url'];
        $error_bg_image_alt = get_post_meta($settings["error_bg_image"]["id"], "_wp_attachment_image_alt", true);
    }
?>



<!--====== Start Error  Section ======-->
<section class="error-section pb-130 pt-130 pf-el-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--====== Error Wrapper ======-->
                <div class="error-wrapper bg_cover pt-130 pb-130" style="background-image: url(<?php echo esc_url($error_bg_image)?>);">
                    <div class="error-content text-center text-white">
                        <?php if ( !empty($settings['tp_error_sub_title']) ) : ?>
                        <span class="number pf-el-subtitle">
                            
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
                        
                        <?php echo pf_kses($settings['tp_error_sub_title']); ?></span>
                        <?php endif; ?>
                        <?php
                        if ( !empty($settings['tp_error_title' ]) ) :
                            printf( '<%1$s %2$s>%3$s</%1$s>',
                            tag_escape( $settings['tp_error_title_tag'] ),
                            $this->get_render_attribute_string( 'title_args' ),
                            pf_kses( $settings['tp_error_title' ] )
                            );
                        endif;
                        ?>
                        <?php if ( !empty($settings['tp_error_description']) ) : ?>
                        <p class="pf-el-content"><?php echo pf_kses( $settings['tp_error_description'] ); ?></p>
                        <?php endif; ?>
                        <?php if(!empty($settings['tp_cta_btn_text'])) : ?>
                        <div class="error-button">
                            <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_cta_btn_text']); ?></a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!--====== End Error Section ======-->
<?php endif;
	}

}

$widgets_manager->register( new Error_404() );