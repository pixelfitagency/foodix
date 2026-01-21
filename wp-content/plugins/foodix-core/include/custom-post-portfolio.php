<?php 
class TpPortfoliosPost 
{
	function __construct() {
		add_action( 'init', array( $this, 'register_custom_post_type' ) );
		add_action( 'init', array( $this, 'create_cat' ) );
		add_filter( 'template_include', array( $this, 'portfolios_template_include' ) );
	}
	
	public function portfolios_template_include( $template ) {
		if ( is_singular( 'pf-portfolios' ) ) {
			return $this->get_template( 'single-pf-portfolios.php');
		}
		return $template;
	}
	
	public function get_template( $template ) {
		if ( $theme_file = locate_template( array( $template ) ) ) {
			$file = $theme_file;
		} 
		else {
			$file = TPCORE_ADDONS_DIR . '/include/template/'. $template;
		}
		return apply_filters( __FUNCTION__, $file, $template );
	}
	
	
	public function register_custom_post_type() {
		$seomy_portfolios_slug = get_theme_mod( 'seomy_portfolios_slug', __( 'pf-portfolios', 'foodix' ) );
		$labels = array(
			'name'                  => esc_html_x( 'Project', 'Post Type General Name', 'foodix' ),
			'singular_name'         => esc_html_x( 'Project', 'Post Type Singular Name', 'foodix' ),
			'menu_name'             => esc_html__( 'Project', 'foodix' ),
			'name_admin_bar'        => esc_html__( 'Project', 'foodix' ),
			'archives'              => esc_html__( 'Item Archives', 'foodix' ),
			'parent_item_colon'     => esc_html__( 'Parent Item:', 'foodix' ),
			'all_items'             => esc_html__( 'All Items', 'foodix' ),
			'add_new_item'          => esc_html__( 'Add New Project', 'foodix' ),
			'add_new'               => esc_html__( 'Add New', 'foodix' ),
			'new_item'              => esc_html__( 'New Item', 'foodix' ),
			'edit_item'             => esc_html__( 'Edit Item', 'foodix' ),
			'update_item'           => esc_html__( 'Update Item', 'foodix' ),
			'view_item'             => esc_html__( 'View Item', 'foodix' ),
			'search_items'          => esc_html__( 'Search Item', 'foodix' ),
			'not_found'             => esc_html__( 'Not found', 'foodix' ),
			'not_found_in_trash'    => esc_html__( 'Not found in Trash', 'foodix' ),
			'featured_image'        => esc_html__( 'Featured Image', 'foodix' ),
			'set_featured_image'    => esc_html__( 'Set featured image', 'foodix' ),
			'remove_featured_image' => esc_html__( 'Remove featured image', 'foodix' ),
			'use_featured_image'    => esc_html__( 'Use as featured image', 'foodix' ),
			'inserbt_into_item'     => esc_html__( 'Insert into item', 'foodix' ),
			'uploaded_to_this_item' => esc_html__( 'Uploaded to this item', 'foodix' ),
			'items_list'            => esc_html__( 'Items list', 'foodix' ),
			'items_list_navigation' => esc_html__( 'Items list navigation', 'foodix' ),
			'filter_items_list'     => esc_html__( 'Filter items list', 'foodix' ),
		);

		$args   = array(
			'label'                 => esc_html__( 'Portfolio', 'foodix' ),
			'labels'                => $labels,
			'supports'              => ['title', 'editor', 'thumbnail', 'elementor'],
			'hierarchical'          => false,
			'public'                => true,
			'show_ui'               => true,
			'show_in_menu'          => true,
			'menu_position'         => 5,
			'menu_icon'   			=> 'dashicons-shield',
			'show_in_admin_bar'     => true,
			'show_in_nav_menus'     => true,
			'can_export'            => true,
			'has_archive'           => true,		
			'exclude_from_search'   => false,
			'publicly_queryable'    => true,
			'capability_type'       => 'page',
			'rewrite' => array(
				'slug' => $seomy_portfolios_slug,
				'with_front' => false
			),
		);

		register_post_type( 'pf-portfolios', $args );
	}
	
	public function create_cat() {
		$labels = array(
			'name'                       => esc_html_x( 'Project Categories', 'Taxonomy General Name', 'foodix' ),
			'singular_name'              => esc_html_x( 'Project Categories', 'Taxonomy Singular Name', 'foodix' ),
			'menu_name'                  => esc_html__( 'Project Categories', 'foodix' ),
			'all_items'                  => esc_html__( 'All Project Category', 'foodix' ),
			'parent_item'                => esc_html__( 'Parent Item', 'foodix' ),
			'parent_item_colon'          => esc_html__( 'Parent Item:', 'foodix' ),
			'new_item_name'              => esc_html__( 'New Project Category Name', 'foodix' ),
			'add_new_item'               => esc_html__( 'Add New Project Category', 'foodix' ),
			'edit_item'                  => esc_html__( 'Edit Project Category', 'foodix' ),
			'update_item'                => esc_html__( 'Update Project Category', 'foodix' ),
			'view_item'                  => esc_html__( 'View Project Category', 'foodix' ),
			'separate_items_with_commas' => esc_html__( 'Separate items with commas', 'foodix' ),
			'add_or_remove_items'        => esc_html__( 'Add or remove items', 'foodix' ),
			'choose_from_most_used'      => esc_html__( 'Choose from the most used', 'foodix' ),
			'popular_items'              => esc_html__( 'Popular Project Category', 'foodix' ),
			'search_items'               => esc_html__( 'Search Project Category', 'foodix' ),
			'not_found'                  => esc_html__( 'Not Found', 'foodix' ),
			'no_terms'                   => esc_html__( 'No Project Category', 'foodix' ),
			'items_list'                 => esc_html__( 'Project Category list', 'foodix' ),
			'items_list_navigation'      => esc_html__( 'Project Category list navigation', 'foodix' ),
		);

		$args = array(
			'labels'                     => $labels,
			'hierarchical'               => true,
			'public'                     => true,
			'show_ui'                    => true,
			'show_admin_column'          => true,
			'show_in_nav_menus'          => true,
			'show_tagcloud'              => true,
		);

		register_taxonomy('portfolios-cat','pf-portfolios', $args );
	}

}

new TpPortfoliosPost();