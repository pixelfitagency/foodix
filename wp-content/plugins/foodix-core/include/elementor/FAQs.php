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
class FAQs extends Widget_Base {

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
		return 'tp-faqs';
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
		return __( 'FAQs', 'foodix' );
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
        $this->tp_section_title_render_controls('faq', 'Section Title', 'Sub Title', 'your title here', $default_description = 'Hic nesciunt galisum aut dolorem aperiam eum soluta quod ea cupiditate.', 'layout-1');


		$this->start_controls_section(
            '_accordion',
            [
                'label' => esc_html__( 'Accordion', 'foodix' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

		$repeater->add_control(
            'tp_accordion_active_switch',
            [
                'label' => esc_html__( 'Show', 'foodix' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'foodix' ),
                'label_off' => esc_html__( 'Hide', 'foodix' ),
                'return_value' => 'yes',
                'default' => '0',
            ]
        );

        $repeater->add_control(
            'accordion_title', [
                'label' => esc_html__( 'Accordion Item', 'foodix' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'This is accordion item title' , 'foodix' ),
                'label_block' => true,
            ]
        );
        $repeater->add_control(
            'accordion_description',
            [
                'label' => esc_html__('Description', 'foodix'),
                'description' => tp_get_allowed_html_desc( 'intermediate' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Facilis fugiat hic ipsam iusto laudantium libero maiores minima molestiae mollitia repellat rerum sunt ullam voluptates? Perferendis, suscipit.',
                'label_block' => true,
            ]
        );
        $this->add_control(
            'accordions',
            [
                'label' => esc_html__( 'Repeater Accordion', 'foodix' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'accordion_title' => esc_html__( 'This is accordion item title #1', 'foodix' ),
                    ],
                    [
                        'accordion_title' => esc_html__( 'This is accordion item title #2', 'foodix' ),
                    ],
                    [
                        'accordion_title' => esc_html__( 'This is accordion item title #3', 'foodix' ),
                    ],
                    [
                        'accordion_title' => esc_html__( 'This is accordion item title #4', 'foodix' ),
                    ],
                ],
                'title_field' => '{{{ accordion_title }}}',
            ]
        );
        $this->end_controls_section();

		$this->start_controls_section(
            '_accordion_thumb',
            [
                'label' => esc_html__( 'Thumb', 'foodix' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'tp_design_style' => 'layout-100'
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
        $this->tp_columns('col', ['layout-1', 'layout-200']);

        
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

<!-- Faq Area -->
<div class="faq-area faq-area-two mt-20 pf-el-section" data-aos="fade-up" data-aos-duration="1200">
    <!--====== Accordion  ======-->
    <div class="accordion" id="accordionOne">
        <?php foreach ( $settings['accordions'] as $key => $item) : 
            $collapsed = $item['tp_accordion_active_switch'] ? '' : 'collapsed';
            $show = $item['tp_accordion_active_switch'] ? 'show' : '';
            $true = $item['tp_accordion_active_switch'] ? 'true' : 'false';
        ?>
        <!--====== Accordion Item  ======-->
        <div class="accordion-card accordion-card-two mb-30" data-aos="fade-up" data-aos-duration="800">
            <div class="accordion-header">
                <h6 class="accordion-title pf-el-rep-title" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo esc_attr($key+1); ?>" aria-expanded="<?php echo esc_attr($true); ?>">
                    <?php if(!empty($item['accordion_title'])) : ?>
                    <?php echo pf_kses($item['accordion_title'])?>
                    <?php endif; ?>
                </h6>
            </div>
            <div id="collapse-<?php echo esc_attr($key+1); ?>" class="accordion-collapse collapse <?php echo esc_attr($show); ?>" data-bs-parent="#accordionOne">
                <div class="accordion-content">
                    <?php if(!empty($item['accordion_description'])) : ?>
                        <p class="pf-el-rep-des"><?php echo pf_kses($item['accordion_description'])?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>


<?php elseif ( $settings['tp_design_style']  == 'layout-3' ) : 

?>
<div class="accordion pf-el-section" id="accordionOne" data-aos="fade-up" data-aos-duration="1000" >
    <?php foreach ( $settings['accordions'] as $key => $item) : 
        $collapsed = $item['tp_accordion_active_switch'] ? '' : 'collapsed';
        $show = $item['tp_accordion_active_switch'] ? 'show' : '';
        $true = $item['tp_accordion_active_switch'] ? 'true' : 'false';
    ?>
    <!--====== Accordion Item  ======-->
    <div class="accordion-card-two mb-30" data-aos="fade-up" data-aos-duration="800">
        <div class="accordion-header">
            <h6 class="accordion-title pf-el-rep-title" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo esc_attr($key+1); ?>" aria-expanded="<?php echo esc_attr($true); ?>">
                <?php if(!empty($item['accordion_title'])) : ?>
                    <?php echo pf_kses($item['accordion_title'])?>
                <?php endif; ?>
            </h6>
        </div>
        <div id="collapse-<?php echo esc_attr($key+1); ?>" class="accordion-collapse collapse <?php echo esc_attr($show); ?>" data-bs-parent="#accordionOne">
            <div class="accordion-content">
                <?php if(!empty($item['accordion_description'])) : ?>
                    <p class="pf-el-rep-des"><?php echo pf_kses($item['accordion_description'])?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php else : 

    if ( !empty($settings['accordion_image']['url']) ) {
        $accordion_image = !empty($settings['accordion_image']['id']) ? wp_get_attachment_image_url( $settings['accordion_image']['id'], $settings['thumbnail_size_size']) : $settings['accordion_image']['url'];
        $accordion_image_alt = get_post_meta($settings["accordion_image"]["id"], "_wp_attachment_image_alt", true);
    } 
     $this->add_render_attribute('title_args', 'class', ' pf-el-title');
?>

<!--====== Start Faqs Section ======-->
<section class="faqs-section pt-120 pb-115 gray-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--===  Section Title  ===-->
                <div class="section-title text-center mb-55 wow fadeInDown">
                    <?php if ( !empty($settings['tp_faq_sub_title']) ) : ?>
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

                        <?php echo pf_kses($settings['tp_faq_sub_title']); ?>
                    </span>
                    <?php endif; ?>

                    <?php
                    if ( !empty($settings['tp_faq_title' ]) ) :
                        printf( '<%1$s %2$s>%3$s</%1$s>',
                        tag_escape( $settings['tp_faq_title_tag'] ),
                        $this->get_render_attribute_string( 'title_args' ),
                        pf_kses( $settings['tp_faq_title' ] )
                        );
                    endif;
                    ?>
                    <?php if ( !empty($settings['tp_faq_description']) ) : ?>
                    <p class="pf-el-content"><?php echo pf_kses( $settings['tp_faq_description'] ); ?></p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <div class="row">
            <?php foreach ( $settings['accordions'] as $key => $item) : 
                        $collapsed = $item['tp_accordion_active_switch'] ? '' : 'collapsed';
                        $show = $item['tp_accordion_active_switch'] ? 'show' : '';
                        $true = $item['tp_accordion_active_switch'] ? 'true' : 'false';
                    ?>
            <div class="col-xl-<?php echo esc_attr($settings['tp_col_for_desktop']); ?> col-lg-<?php echo esc_attr($settings['tp_col_for_laptop']); ?> col-md-<?php echo esc_attr($settings['tp_col_for_tablet']); ?> col-<?php echo esc_attr($settings['tp_col_for_mobile']); ?>">
                <!--=== Accordion ===-->
                <div class="accordion wow fadeInUp" id="accordionOne">
                    
                    <!--=== Accordion Item ===-->
                    <div class="accordion-card style-one mb-15 wow fadeInDown">
                        <div class="accordion-header">
                            <h6 class="accordion-title pf-el-rep-title" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo esc_attr($key+1); ?>" aria-expanded="<?php echo esc_attr($true); ?>">
                                <?php if(!empty($item['accordion_title'])) : ?>
                                <?php echo pf_kses($item['accordion_title'])?>
                                <?php endif; ?>
                            </h6>
                        </div>
                        <div id="collapse<?php echo esc_attr($key+1); ?>" class="accordion-collapse collapse <?php echo esc_attr($show); ?>" data-bs-parent="#accordionOne">
                            <div class="accordion-content">
                                <?php if(!empty($item['accordion_description'])) : ?>
                                    <p class="pf-el-rep-des"><?php echo pf_kses($item['accordion_description'])?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section><!--====== End Faqs Section ======-->
<?php endif;
	}

}

$widgets_manager->register( new FAQs() );