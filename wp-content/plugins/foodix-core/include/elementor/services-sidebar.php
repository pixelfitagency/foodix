<?php
namespace TPCore\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Tp Core
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TP_Services_sidebar extends Widget_Base {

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
		return 'servicesSidebar';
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
		return __( 'Services Sidebar', 'foodix' );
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
        
         // Blog Query
        $this->tp_query_controls('pf-services', 'Blog','pf-services');

        // title Panel
        $this->start_controls_section(
            'title_services',
            [
                'label' => esc_html__('Services Title', 'foodix'),
            ]
        );
        $this->add_control(
            'tp_service_title', [
                'label' => esc_html__('Title', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'basic' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Title', 'foodix'),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();
         // Info
        $this->start_controls_section(
            'services_info',
            [
                'label' => esc_html__('Services Info', 'foodix'),
            ]
        );
        $this->add_control(
            'tp_image5',
            [
                'label' => esc_html__( 'Choose Bg Image', 'foodix' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );
        $this->add_control(
            'tp_service_info',
            [
                'label' => esc_html__('Experience Text', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Experience Text', 'foodix'),
                'placeholder' => esc_html__('Type Title ', 'foodix'),
                'label_block' => true,
            ]
        );

        $this->end_controls_section();
        $this->tp_button_render('about', 'Button', ['layout-1', 'layout-2']);
	}

    // style_tab_content
    protected function style_tab_content(){
		$this->tp_section_style_controls('blog_section', 'Section Style', '.pf-el-section');
        # repeater 
        $this->tp_link_controls_style('rep_title_style', 'Services Title', '.pf-el-title');
        $this->tp_link_controls_style('rep_title_list_style', 'Services List Title', '.pf-el-rep-title');


        $this->tp_link_controls_style('section_btn', 'Section - Button', '.pf-el-btn');

        $this->tp_basic_style_controls('section_desc', 'Section - Description', '.pf-el-content');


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

        /**
         * Setup the post arguments.
        */
       $query_args = TP_Helper::get_query_args('pf-services', 'services-cat', $this->get_settings());

        // The Query
        $query = new \WP_Query($query_args);


        //$filter_list = $settings['services-cat'];

        ?>

<?php if ( $settings['tp_design_style']  == 'layout-2' ) : ?>


<?php else : 
    
        // shape image
if ( !empty($settings['tp_image5']['url']) ) {
    $tp_shape_image = !empty($settings['tp_image5']['id']) ? wp_get_attachment_image_url( $settings['tp_image5']['id'], 'full') : $settings['tp_image5']['url'];
    $tp_shape_image_alt = get_post_meta($settings["tp_image5"]["id"], "_wp_attachment_image_alt", true);
}

        // Link
    if ('2' == $settings['tp_about_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_about_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_about_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_about_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'theme-btn style-one pf-el-btn');
        }
    }

    ?>

<div class="sidebar-widget-area pf-el-section">
    <!--===  Sidebar Widget  ===-->
    <div class="sidebar-widget sidebar-categories-widget mb-30" data-aos="fade-up" data-aos-duration="800">
        <?php if(!empty($settings['tp_service_title'])) : ?>
        <h4 class="widget-title pf-el-title"><?php echo pf_kses($settings['tp_service_title'])?></h4>
        <?php endif; ?>
        <div class="widget-content">
            <ul>
            <?php if ($query->have_posts()) :
                $i = 0.0;
                while ($query->have_posts()) : 
                $query->the_post();
                global $post;
                $categories = get_the_category($post->ID);
                $author_id = get_the_author_meta('ID');
                $author_avatar_url = get_avatar_url($author_id);
                $i+=0.3;
            ?>

            <li><a class="pf-el-rep-title" href="<?php the_permalink(); ?>"><?php echo wp_trim_words(get_the_title(), $settings['tp_blog_title_word'], ''); ?><i class="far fa-long-arrow-right"></i></a></li>


            <?php endwhile; wp_reset_postdata(); endif; ?>
            </ul>
        </div>
    </div>
    <!--===  Sidebar Widget  ===-->
    <div class="sidebar-widget sidebar-banner-widget mb-30 bg_cover" data-bg-img="<?php echo esc_attr($tp_shape_image)?>" data-aos="fade-up" data-aos-duration="800">
        <div class="widget-content">
            <div class="pf-el-content">
            <?php if(!empty($settings['tp_service_info'])) : ?>
            <?php echo pf_kses($settings['tp_service_info'])?>
            <?php endif; ?>
            </div>
            
        <?php if ( !empty($settings['tp_about_btn_text']) ) : ?>
        <div class="foodix-button">
            <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_about_btn_text']); ?></a>
        </div>
        <?php endif; ?>


        </div>
    </div>
</div>

<?php endif;  
	}

}

$widgets_manager->register( new TP_Services_sidebar() );