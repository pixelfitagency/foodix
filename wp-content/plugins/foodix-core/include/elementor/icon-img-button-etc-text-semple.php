<!-- Reapter Icon show start -->
<?php if($item['tp_box_icon_type'] == 'icon') : ?>
<?php if (!empty($item['tp_box_icon']) || !empty($item['tp_box_selected_icon']['value'])) : ?>
<span class="pf-el-rep-icon">
    <?php tp_render_icon($item, 'tp_box_icon', 'tp_box_selected_icon'); ?>
</span>
<?php endif; ?>
<?php elseif( $item['tp_box_icon_type'] == 'image' ) : ?>
<?php if (!empty($item['tp_box_icon_image']['url'])): ?>
<span class="pf-el-rep-icon">
    <img src="<?php echo $item['tp_box_icon_image']['url']; ?>"
        alt="<?php echo get_post_meta(attachment_url_to_postid($item['tp_box_icon_image']['url']), '_wp_attachment_image_alt', true); ?>">
</span>
<?php endif; ?>
<?php else : ?>
<?php if (!empty($item['tp_box_icon_svg'])): ?>
<span class="pf-el-rep-icon">
    <?php echo $item['tp_box_icon_svg']; ?>
</span>
<?php endif; ?>
<?php endif; ?>

<!-- Reapter Icon show end -->
 
 <!-- Not Reapter -->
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
<!-- End -->

<!-- Reapter Html H1 Tag start -->
 <?php
        $this->add_render_attribute('title_args', 'class', 'ele-title');
        $this->add_render_attribute('title_args', 'data-aos', 'fade-up');
        $this->add_render_attribute('title_args', 'data-aos-duration', '1200');


if ( !empty($item['tp_slider_title' ]) ) :
    printf( '<%1$s %2$s>%3$s</%1$s>',
    tag_escape( $item['tp_slider_title_tag'] ),
    $this->get_render_attribute_string( 'title_args' ),
    pf_kses( $item['tp_slider_title' ] )
    );
endif;
?>
<!-- Reapter Html H1 Tag end -->
<!-- Reapter Button Start -->
// btn Link
if ('2' == $item['tp_btn_link_type']) {
    $link = get_permalink($item['tp_btn_page_link']);
    $target = '_self';
    $rel = 'nofollow';
} else {
    $link = !empty($item['tp_btn_link']['url']) ? $item['tp_btn_link']['url'] : '';
    $target = !empty($item['tp_btn_link']['is_external']) ? '_blank' : '';
    $rel = !empty($item['tp_btn_link']['nofollow']) ? 'nofollow' : '';
}
/////////////
 <?php if(!empty($link)) : ?>
    <a class="theme-btn style-one" href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>"><?php echo pf_kses($item['tp_btn_btn_text']); ?></a>
<?php endif; ?>
<!-- Reapter Button End -->


<!-- Normal Button Start -->
 // Link
    if ('2' == $settings['tp_faq_btn_link_type']) {
        $this->add_render_attribute('tp-button-arg', 'href', get_permalink($settings['tp_faq_btn_page_link']));
        $this->add_render_attribute('tp-button-arg', 'target', '_self');
        $this->add_render_attribute('tp-button-arg', 'rel', 'nofollow');
        $this->add_render_attribute('tp-button-arg', 'class', 'pf-el-btn');
    } else {
        if ( ! empty( $settings['tp_faq_btn_link']['url'] ) ) {
            $this->add_link_attributes( 'tp-button-arg', $settings['tp_faq_btn_link'] );
            $this->add_render_attribute('tp-button-arg', 'class', 'pf-el-btn');
        }
    } 

    <a <?php echo $this->get_render_attribute_string( 'tp-button-arg' ); ?>><?php echo pf_kses($settings['tp_banner_btn_text']); ?></a>
    ////////////
    // button
    //$this->tp_button_render('faq', 'Button', 'layout-1'); 
<!-- Normal Button End -->