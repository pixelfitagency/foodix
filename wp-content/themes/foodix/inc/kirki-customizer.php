<?php


new \Kirki\Panel(
    'panel_id',
    [
        'priority' => 10,
        'title' => esc_html__('Foodix Panel', 'foodix'),
        'description' => esc_html__('Foodix Panel Description.', 'foodix'),
    ]
);

// header_top_section
function header_top_section(){
    // header_top_bar section 
    new \Kirki\Section(
        'header_top_section',
        [
            'title' => esc_html__('Header Info', 'foodix'),
            'description' => esc_html__('Header Section Information.', 'foodix'),
            'panel' => 'panel_id',
            'priority' => 100,
        ]
    );
    // header_top_bar section 

    // header_top_bar section Start
        new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'foodix_header_elementor_switch',
            'label'       => esc_html__( 'Header Custom/Elementor Switch', 'foodix' ),
            'description' => esc_html__( 'Header Custom/Elementor On/Off', 'foodix' ),
            'section'     => 'header_top_section',
            'default'     => 'off',
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'foodix' ),
                'off' => esc_html__( 'Disable', 'foodix' ),
            ],
        ]
    ); 

    $header_post_type = array(
        'post_type'      => 'pf-header',
        'posts_per_page' => -1,
    );
    $header_post_type_loop = get_posts($header_post_type);

    $header_post_obj_arr = array();
    foreach($header_post_type_loop as $post){
        $header_post_obj_arr[$post->ID] = $post->post_title;
    }


    wp_reset_query();


    new \Kirki\Field\Select(
        [
            'settings'    => 'foodix_header_templates',
            'label'       => esc_html__( 'Elementor Header Template', 'foodix' ),
            'section'     => 'header_top_section',
            'placeholder' => esc_html__( 'Choose an option', 'foodix' ),
            'choices'     => $header_post_obj_arr,
            'active_callback' => [
                [
                    'setting' => 'foodix_header_elementor_switch',
                    'operator' => '==',
                    'value' => true
                ]
            ]
        ]
    );


    new \Kirki\Field\Radio_Image(
        [
            'settings' => 'header_layout_custom',
            'label' => esc_html__('Chose Header Style', 'foodix'),
            'section' => 'header_top_section',
            'priority' => 10,
            'choices' => [
                'header_1' => get_template_directory_uri() . '/inc/img/header/header-1.png',
                'header_2' => get_template_directory_uri() . '/inc/img/header/header-2.png',
                'header_3' => get_template_directory_uri() . '/inc/img/header/header-3.png',
                'header_4' => get_template_directory_uri() . '/inc/img/header/header-4.png',
            ],
            'default' => 'header_1',
            'active_callback' => [
                [
                    'setting' => 'foodix_header_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );


    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'header_right_switch',
            'label' => esc_html__('Header Right Switch', 'foodix'),
            'description' => esc_html__('Header Right switch On/Off', 'foodix'),
            'section' => 'header_top_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'foodix'),
                'off' => esc_html__('Disable', 'foodix'),
            ],
            'active_callback' => [
                [
                    'setting' => 'foodix_header_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'header_preloader_switch',
            'label' => esc_html__('Header Preloader Switch', 'foodix'),
            'description' => esc_html__('Header Preloader switch On/Off', 'foodix'),
            'section' => 'header_top_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'foodix'),
                'off' => esc_html__('Disable', 'foodix'),
            ],
            
        ]
    );


    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'header_backtotop_switch',
            'label' => esc_html__('Header Back to Top Switch', 'foodix'),
            'description' => esc_html__('Header Back to Top switch On/Off', 'foodix'),
            'section' => 'header_top_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'foodix'),
                'off' => esc_html__('Disable', 'foodix'),
            ],
            
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'header_top_button_switch',
            'label' => esc_html__('Header Button On/Off', 'foodix'),
            'description' => esc_html__('Header Button switch On/Off', 'foodix'),
            'section' => 'header_top_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'foodix'),
                'off' => esc_html__('Disable', 'foodix'),
            ],
            'active_callback' => [
                [
                    'setting' => 'foodix_header_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'header_search_icon_switch',
            'label' => esc_html__('Header Search Icon On/Off', 'foodix'),
            'description' => esc_html__('Header Search Icon switch On/Off', 'foodix'),
            'section' => 'header_top_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'foodix'),
                'off' => esc_html__('Disable', 'foodix'),
            ],
            'active_callback' => [
                [
                    'setting' => 'foodix_header_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'header_cart_switch',
            'label' => esc_html__('Header Cart Icon On/Off', 'foodix'),
            'description' => esc_html__('Header Cart Icon switch On/Off', 'foodix'),
            'section' => 'header_top_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'foodix'),
                'off' => esc_html__('Disable', 'foodix'),
            ],
            'active_callback' => [
                [
                    'setting' => 'foodix_header_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );

    new \Kirki\Field\Text(
        [
            'settings' => 'header_button_text',
            'label' => esc_html__('Button Text', 'foodix'),
            'section' => 'header_top_section',
            'default' => esc_html__('Get A Quote', 'foodix'),
            'priority' => 10,
            'active_callback' => [
                [
                    'setting' => 'foodix_header_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );

    new \Kirki\Field\URL(
        [
            'settings' => 'header_button_link',
            'label' => esc_html__('Button URL', 'foodix'),
            'section' => 'header_top_section',
            'default' => '#',
            'priority' => 10,
            'active_callback' => [
                [
                    'setting' => 'foodix_header_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );



}
header_top_section();


// header_side_section
function header_side_section()
{
    new \Kirki\Section(
        'header_side_section',
        [
            'title' => esc_html__('Header Side Info', 'foodix'),
            'description' => esc_html__('Header Side Information.', 'foodix'),
            'panel' => 'panel_id',
            'priority' => 110,
        ]
    );


    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'header_side_info_switch',
            'label' => esc_html__('Header Side Info Switch', 'foodix'),
            'description' => esc_html__('Header Side Info switch On/Off', 'foodix'),
            'section' => 'header_side_section',
            'default' => 'off',
            'choices' => [
                'on' => esc_html__('Enable', 'foodix'),
                'off' => esc_html__('Disable', 'foodix'),
            ],
        ]
    );


    // Contacts Text 
    new \Kirki\Field\Text(
        [
            'settings' => 'header_side_follow_text',
            'label' => esc_html__('Follow Us Text', 'foodix'),
            'section' => 'header_side_section',
            'default' => esc_html__('Follow Us', 'foodix'),
            'priority' => 10,
        ]
    );

}
header_side_section();

// header_social_section
function header_social_section()
{
    // header_top_bar section 
    new \Kirki\Section(
        'header_social_section',
        [
            'title' => esc_html__('Social Area', 'foodix'),
            'description' => esc_html__('Social URL.', 'foodix'),
            'panel' => 'panel_id',
            'priority' => 120,
        ]
    );
    // header_top_bar section 

    new \Kirki\Field\URL(
        [
            'settings' => 'header_facebook_link',
            'label' => esc_html__('Facebook URL', 'foodix'),
            'section' => 'header_social_section',
            'default' => '#',
            'priority' => 10,
        ]
    );

    new \Kirki\Field\URL(
        [
            'settings' => 'header_twitter_link',
            'label' => esc_html__('Twitter URL', 'foodix'),
            'section' => 'header_social_section',
            'default' => '#',
            'priority' => 10,
        ]
    );

    new \Kirki\Field\URL(
        [
            'settings' => 'header_linkedin_link',
            'label' => esc_html__('Linkedin URL', 'foodix'),
            'section' => 'header_social_section',
            'default' => '#',
            'priority' => 10,
        ]
    );

    new \Kirki\Field\URL(
        [
            'settings' => 'header_instagram_link',
            'label' => esc_html__('Instagram URL', 'foodix'),
            'section' => 'header_social_section',
            'default' => '#',
            'priority' => 10,
        ]
    );

    new \Kirki\Field\URL(
        [
            'settings' => 'header_youtube_link',
            'label' => esc_html__('Youtube URL', 'foodix'),
            'section' => 'header_social_section',
            'default' => '#',
            'priority' => 10,
        ]
    );

    new \Kirki\Field\URL(
        [
            'settings' => 'header_facebook_link',
            'label' => esc_html__('Facebook URL', 'foodix'),
            'section' => 'header_social_section',
            'default' => '#',
            'priority' => 10,
        ]
    );
    new \Kirki\Field\URL(
        [
            'settings' => 'header_pinterest_link',
            'label' => esc_html__('Pinterest URL', 'foodix'),
            'section' => 'header_social_section',
            'default' => '#',
            'priority' => 10,
        ]
    );

}
header_social_section();

// header_logo_section
function header_logo_section()
{
    // header_logo_section 
    new \Kirki\Section(
        'header_logo_section',
        [
            'title' => esc_html__('Header Logo', 'foodix'),
            'description' => esc_html__('Header Logo Settings.', 'foodix'),
            'panel' => 'panel_id',
            'priority' => 130,
        ]
    );

    // header_logo_section section 
    new \Kirki\Field\Image(
        [
            'settings' => 'header_logo',
            'label' => esc_html__('Header Logo', 'foodix'),
            'description' => esc_html__('Theme Default/Primary Logo Here', 'foodix'),
            'section' => 'header_logo_section',
            'default' => get_template_directory_uri() . '/assets/images/logo/logo-main.png',
        ]
    );
    new \Kirki\Field\Image(
        [
            'settings' => 'header_mobile_logo',
            'label' => esc_html__('Header Side Logo', 'foodix'),
            'description' => esc_html__('Header Side Logo Here', 'foodix'),
            'section' => 'header_logo_section',
            'default' => get_template_directory_uri() . '/assets/images/logo/logo-main.png',
        ]
    );

}
header_logo_section();

// header_breadcrumb_section
function header_breadcrumb_section()
{
    // header_logo_section section 
    new \Kirki\Section(
        'header_breadcrumb_section',
        [
            'title' => esc_html__('Breadcrumb', 'foodix'),
            'description' => esc_html__('Breadcrumb Settings.', 'foodix'),
            'panel' => 'panel_id',
            'priority' => 160,
        ]
    );

    // header_logo_section section 
    new \Kirki\Field\Image(
        [
            'settings' => 'breadcrumb_image',
            'label' => esc_html__('Breadcrumb Image', 'foodix'),
            'description' => esc_html__('Breadcrumb Image add/remove', 'foodix'),
            'section' => 'header_breadcrumb_section',
        ]
    );


    new \Kirki\Field\Color(
        [
            'settings' => 'breadcrumb_bg_color',
            'label' => __('Breadcrumb BG Color', 'foodix'),
            'description' => esc_html__('You can change breadcrumb bg color from here.', 'foodix'),
            'section' => 'header_breadcrumb_section',
            'default' => '#858585',
        ]
    );



}
header_breadcrumb_section();

// full site typography
function full_site_typography()
{
    new \Kirki\Section(
        'full_site_typography',
        [
            'title' => esc_html__('Typography', 'foodix'),
            'description' => esc_html__('Typography Settings.', 'foodix'),
            'panel' => 'panel_id',
            'priority' => 190,
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'foodix_typo_body',
            'label' => esc_html__('Typography Body Text', 'foodix'),
            'description' => esc_html__('Body Typography Control.', 'foodix'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'body',
                ],
            ],
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'foodix_typo_h1',
            'label' => esc_html__('Typography Heading 1 Font', 'foodix'),
            'description' => esc_html__('H1 Typography Control.', 'foodix'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'h1',
                ],
            ],
        ]
    );


    new \Kirki\Field\Typography(
        [
            'settings' => 'foodix_typo_h2',
            'label' => esc_html__('Typography Heading 2 Font', 'foodix'),
            'description' => esc_html__('H2 Typography Control.', 'foodix'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'h2',
                ],
            ],
        ]
    );


    new \Kirki\Field\Typography(
        [
            'settings' => 'foodix_typo_h3',
            'label' => esc_html__('Typography Heading 3 Font', 'foodix'),
            'description' => esc_html__('H3 Typography Control.', 'foodix'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'h3',
                ],
            ],
        ]
    );


    new \Kirki\Field\Typography(
        [
            'settings' => 'foodix_typo_h4',
            'label' => esc_html__('Typography Heading 4 Font', 'foodix'),
            'description' => esc_html__('H4 Typography Control.', 'foodix'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'h4',
                ],
            ],
        ]
    );


    new \Kirki\Field\Typography(
        [
            'settings' => 'foodix_typo_h5',
            'label' => esc_html__('Typography Heading 5 Font', 'foodix'),
            'description' => esc_html__('H5 Typography Control.', 'foodix'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'h5',
                ],
            ],
        ]
    );


    new \Kirki\Field\Typography(
        [
            'settings' => 'foodix_typo_h6',
            'label' => esc_html__('Typography Heading 6 Font', 'foodix'),
            'description' => esc_html__('H6 Typography Control.', 'foodix'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => 'h6',
                ],
            ],
        ]
    );

    new \Kirki\Field\Typography(
        [
            'settings' => 'full_site_typography_settings',
            'label' => esc_html__('Typography Control', 'foodix'),
            'description' => esc_html__('The full set of options.', 'foodix'),
            'section' => 'full_site_typography',
            'priority' => 10,
            'transport' => 'auto',
            'default' => [
                'font-family' => '',
                'variant' => '',
                'color' => '',
                'font-size' => '',
                'line-height' => '',
                'text-align' => '',
            ],
            'output' => [
                [
                    'element' => '.tpbreadcrumb-title',
                ],
            ],
        ]
    );
}
full_site_typography();

// footer section
function footer_layout_section()
{
    new \Kirki\Section(
        'footer_layout_section',
        [
            'title' => esc_html__('Footer', 'foodix'),
            'description' => esc_html__('Footer Settings.', 'foodix'),
            'panel' => 'panel_id',
            'priority' => 190,
        ]
    );
    // Footer Style Start
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings'    => 'foodix_footer_elementor_switch',
            'label'       => esc_html__( 'Footer Custom/Elementor Switch', 'foodix' ),
            'description' => esc_html__( 'Footer Custom/Elementor On/Off', 'foodix' ),
            'section'     => 'footer_layout_section',
            'default'     => 'off',
            'choices'     => [
                'on'  => esc_html__( 'Enable', 'foodix' ),
                'off' => esc_html__( 'Disable', 'foodix' ),
            ],
        ]
    ); 

    $footer_post_type = array(
        'post_type'      => 'pf-footer',
        'posts_per_page' => -1,
    );
    $footer_post_type_loop = get_posts($footer_post_type);
    $footer_post_obj_arr = array();
    foreach($footer_post_type_loop as $post){
        $footer_post_obj_arr[$post->ID] = $post->post_title;
    }

    wp_reset_postdata();

    new \Kirki\Field\Select(
        [
            'settings'    => 'foodix_footer_templates',
            'label'       => esc_html__( 'Elementor Footer Template', 'foodix' ),
            'section'     => 'footer_layout_section',
            'placeholder' => esc_html__( 'Choose an option', 'foodix' ),
            'choices'     => $footer_post_obj_arr,
            'active_callback' => [
                [
                    'setting' => 'foodix_footer_elementor_switch',
                    'operator' => '==',
                    'value' => true
                ]
            ]
        ]
    );

    // footer_widget_number section 
    new \Kirki\Field\Select(
        [
            'settings' => 'footer_widget_number',
            'label' => esc_html__('Footer Widget Number', 'foodix'),
            'section' => 'footer_layout_section',
            'default' => '4',
            'placeholder' => esc_html__('Choose an option', 'foodix'),
            'choices' => [
                '1' => esc_html__('1', 'foodix'),
                '2' => esc_html__('2', 'foodix'),
                '3' => esc_html__('3', 'foodix'),
                '4' => esc_html__('4', 'foodix'),
            ],
            'active_callback' => [
                [
                    'setting' => 'foodix_footer_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );

    new \Kirki\Field\Radio_Image(
        [
            'settings' => 'footer_layout',
            'label' => esc_html__('Footer Layout Control', 'foodix'),
            'section' => 'footer_layout_section',
            'priority' => 10,
            'choices' => [
                'footer_1' => get_template_directory_uri() . '/inc/img/footer/footer-1.png',
            ],
            'default' => 'footer_1',
            'active_callback' => [
                [
                    'setting' => 'foodix_footer_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );


    // footer_layout_section section 

    new \Kirki\Field\Color(
        [
            'settings' => 'footer_bg_color',
            'label' => __('Footer BG Color', 'foodix'),
            'description' => esc_html__('You can change footer bg color from here.', 'foodix'),
            'section' => 'footer_layout_section',
            'default' => '#121619',
            'active_callback' => [
                [
                    'setting' => 'foodix_footer_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'footer_copyright_switch',
            'label' => esc_html__('Footer Copyright On/Off', 'foodix'),
            'section' => 'footer_layout_section',
            'default' => true,
            'priority' => 10,
            'active_callback' => [
                [
                    'setting' => 'foodix_footer_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'footer_shape_switch',
            'label' => esc_html__('Footer Shape On/Off', 'foodix'),
            'section' => 'footer_layout_section',
            'default' => false,
            'priority' => 10,
            'active_callback' => [
                [
                    'setting' => 'foodix_footer_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );

    new \Kirki\Field\Text(
        [
            'settings' => 'footer_copyright',
            'label' => esc_html__('Footer Copyright', 'foodix'),
            'section' => 'footer_layout_section',
            'default' => esc_html__('© 2025 All rights reserved design by Pixelfit', 'foodix'),
            'priority' => 10,
            'active_callback' => [
                [
                    'setting' => 'foodix_footer_elementor_switch',
                    'operator' => '==',
                    'value' => false
                ]
            ]
        ]
    );



}
footer_layout_section();

// blog_section
function blog_section()
{
    // blog_section section 
    new \Kirki\Section(
        'blog_section',
        [
            'title' => esc_html__('Blog Section', 'foodix'),
            'description' => esc_html__('Blog Section Settings.', 'foodix'),
            'panel' => 'panel_id',
            'priority' => 150,
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'foodix_blog_btn_switch',
            'label' => esc_html__('Blog BTN On/Off', 'foodix'),
            'section' => 'blog_section',
            'default' => true,
            'priority' => 10,
        ]
    );

    // blog_section BTN 
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'foodix_blog_cat',
            'label' => esc_html__('Blog Category Meta On/Off', 'foodix'),
            'section' => 'blog_section',
            'default' => false,
            'priority' => 10,
        ]
    );

    // blog_section Author Meta 
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'foodix_blog_author',
            'label' => esc_html__('Blog Author Meta On/Off', 'foodix'),
            'section' => 'blog_section',
            'default' => true,
            'priority' => 10,
        ]
    );
    // blog_section Date Meta 
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'foodix_blog_date',
            'label' => esc_html__('Blog Date Meta On/Off', 'foodix'),
            'section' => 'blog_section',
            'default' => true,
            'priority' => 10,
        ]
    );

    // blog_section Comments Meta 
    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'foodix_blog_comments',
            'label' => esc_html__('Blog Comments Meta On/Off', 'foodix'),
            'section' => 'blog_section',
            'default' => true,
            'priority' => 10,
        ]
    );


    // blog_section Blog BTN text 
    new \Kirki\Field\Text(
        [
            'settings' => 'foodix_blog_btn',
            'label' => esc_html__('Blog Button Text', 'foodix'),
            'section' => 'blog_section',
            'default' => "Read More",
            'priority' => 10,
        ]
    );

    new \Kirki\Field\Checkbox_Switch(
        [
            'settings' => 'foodix_singleblog_social',
            'label' => esc_html__('Single Blog Social Share', 'foodix'),
            'section' => 'blog_section',
            'default' => false,
            'priority' => 10,
        ]
    );

}
blog_section();


// 404 section
function error_404_section()
{
    // 404_section section 
    new \Kirki\Section(
        'error_404_section',
        [
            'title' => esc_html__('404 Page', 'foodix'),
            'description' => esc_html__('404 Page Settings.', 'foodix'),
            'panel' => 'panel_id',
            'priority' => 150,
        ]
    );


    
    // for page

    $page_post_type = array(
        'post_type'      => 'page',
        'posts_per_page' => -1,
    );
    $page_post_type_loop = get_posts($page_post_type);

    $page_post_obj_arr = array();
    foreach($page_post_type_loop as $post){
        $page_post_obj_arr[$post->ID] = $post->post_title;
    }


    wp_reset_query();

    // 404_section 
    new \Kirki\Field\Select(
        [
            'settings'    => 'foodix_page_templates',
            'label'       => esc_html__( 'Elementor Page Template', 'foodix' ),
            'section'     => 'error_404_section',
            'placeholder' => esc_html__( 'Choose an option', 'foodix' ),
            'choices'     => $page_post_obj_arr,
        ]
    );


}
error_404_section();

// theme color section
function theme_color_section()
{
    new \Kirki\Section(
        'theme_color_section',
        [
            'title' => esc_html__('Theme Color', 'foodix'),
            'description' => esc_html__('Foodix theme color Settings.', 'foodix'),
            'panel' => 'panel_id',
            'priority' => 150,
        ]
    );
    new \Kirki\Field\Color(
        [
            'settings' => 'foodix_color_1',
            'label' => __('Theme Color 1', 'foodix'),
            'description' => esc_html__('this is theme color 1 control.', 'foodix'),
            'section' => 'theme_color_section',
            'default' => '#00A3C3',
        ]
    );
    new \Kirki\Field\Color(
        [
            'settings' => 'foodix_color_2',
            'label' => __('Theme Color 2', 'foodix'),
            'description' => esc_html__('this is theme color 2 control.', 'foodix'),
            'section' => 'theme_color_section',
            'default' => '#16243E',
        ]
    );
    new \Kirki\Field\Color(
        [
            'settings' => 'foodix_gra_color_1',
            'label' => __('Gradient Color 1', 'foodix'),
            'description' => esc_html__('this is theme gradient 1 color control.', 'foodix'),
            'section' => 'theme_color_section',
            'default' => '#004D6E',
        ]
    );
    new \Kirki\Field\Color(
        [
            'settings' => 'foodix_gra_color_2',
            'label' => __('Gradient Color 2', 'foodix'),
            'description' => esc_html__('this is theme gradient 2 color control.', 'foodix'),
            'section' => 'theme_color_section',
            'default' => '#00ACCC',
        ]
    );
    new \Kirki\Field\Color(
        [
            'settings' => 'foodix_body',
            'label' => __('Body Text Color', 'foodix'),
            'description' => esc_html__('this is theme body text color control.', 'foodix'),
            'section' => 'theme_color_section',
            'default' => '#333F4D',
        ]
    );
}
theme_color_section();
