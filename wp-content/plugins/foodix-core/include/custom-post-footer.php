<?php 
class TpFooterPost 
{
	private $type = 'pf-footer';
    private $slug;
    private $name;
    private $plural_name;

	public function __construct() {
		$this->name = __('Footer', 'tpcore');
        $this->slug = 'pf-footer';
        $this->plural_name = __('Footer', 'tpcore');

		add_action( 'init', array( $this, 'register_custom_post_type' ) );
		// add_filter( 'single_template', array( $this, 'get_custom_pt_single_template' ) );
	}
	
	public function footer_template_include( $template ) {
		if ( is_singular( 'pf-footer' ) ) {
			return $this->get_template( 'single-footer.php');
		}
		return $template;
	}
	
	public function get_template( $template ) {
		if ( $theme_file = locate_template( array( $template ) ) ) {
			$file = $theme_file;
		} else {
			$file = TPCORE_ADDONS_DIR . '/include/template/' . $template;
		}
		return apply_filters( __FUNCTION__, $file, $template );
	}
	
	
	public function register_custom_post_type() {
		$labels = array(
			'name' => $this->name,
            'singular_name' => $this->name,
            'add_new' => sprintf( __('Add New Template', 'tpcore'), $this->name ),
            'add_new_item' => sprintf( __('Add New %s', 'tpcore'), $this->name ),
            'edit_item' => sprintf( __('Edit %s', 'tpcore'), $this->name ),
            'new_item' => sprintf( __('New %s', 'tpcore'), $this->name ),
            'all_items' => sprintf( __('All Templates', 'tpcore'), $this->plural_name ),
            'view_item' => sprintf( __('View %s', 'tpcore'), $this->name ),
            'search_items' => sprintf( __('Search %s', 'tpcore'), $this->name ),
            'not_found' => sprintf( __('No %s found' , 'tpcore'), strtolower($this->name) ),
            'not_found_in_trash' => sprintf( __('No %s found in Trash', 'tpcore'), strtolower($this->name) ),
            'parent_item_colon' => '',
            'menu_name' => $this->name,
		);

		$args = array(
			'labels' => $labels,
            'public' => true,
            'exclude_from_search' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'rewrite' => [ 'slug' => $this->slug ],
            'menu_position' => 10,
            'supports' => ['title', 'editor', 'thumbnail', 'page-attributes','elementor'],
            'menu_icon' => 'dashicons-admin-page'
		);

		register_post_type( $this->type, $args );

        // ✅ Ensure Elementor supports new CPTs
        $cpt_support = get_option('elementor_cpt_support', []);
        if ( !in_array('pf-header', $cpt_support) || !in_array('pf-footer', $cpt_support) ) {
            $cpt_support = array_unique( array_merge($cpt_support, ['pf-header', 'pf-footer']) );
            update_option('elementor_cpt_support', $cpt_support);
        }
	}
	

	public function wrapper_header_open() {
        global $post;
        if ($post->post_type == $this->type) {
            // echo "<footer class='tpc-theme-footer'>";
            //     echo "<div class='tpc-site-footer'>";
            //         echo "<div class='container-wrapper'>";
        }
    }

    public function wrapper_header_close() {
        global $post;
        if ($post->post_type == $this->type) {
            //         echo '</div>';
            //     echo '</div>';
            // echo '</footer>';
        }
    }
}

new TpFooterPost();
