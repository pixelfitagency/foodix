<?php
/**
 * The main template file
 *
 * @package  WordPress
 * @subpackage  tpcore
 */

use function TPCore\Widgets\pf_kses;

get_header();

$rep_values = function_exists('tpmeta_field') ? tpmeta_field('seomy_port_repeater') : '';
$image = function_exists('tpmeta_image_field') ? tpmeta_image_field('seomy_pro_img') : NULL;

$port_breadcrumb_shape = get_theme_mod('port_breadcrumb_shape', false);
$port_related_post = get_theme_mod('port_related_post', false);
$port_related_post_title = get_theme_mod('port_related_post_title', __('Related Portfolio Posts', 'seomy'));

?>



<!-- project-details-area start -->
<div class="tp-project-details-area pt-50 pb-90">
   <div class="container">
      <?php
            
      if( have_posts() ):
      while( have_posts() ): the_post(); ?>

      <?php the_content(); ?>

      <?php
         endwhile; wp_reset_query();
         endif;
      ?>

   </div>
</div>
<!-- project-details-area end -->

<?php get_footer();  ?>