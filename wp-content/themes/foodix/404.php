<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package foodix
 */


$elementor_page_templates_kirki = get_theme_mod( 'foodix_page_templates' );

get_header();
?>


<!--====== Start Error  Section ======-->
<section class="error-section pb-130 pt-130">
   <div class="container">
         <div class="row">
            <div class="col-lg-12">
               <!--====== Error Wrapper ======-->
               
               <?php 
                  $page_id = $elementor_page_templates_kirki;

                  if ( $page_id ) {

                     // Get Elementor document
                     $document = \Elementor\Plugin::$instance->documents->get( $page_id );

                     // Check if page is really built with Elementor
                     if ( $document && $document->is_built_with_elementor() ) {

                        // Render Elementor content
                        echo \Elementor\Plugin::$instance->frontend->get_builder_content( $page_id );

                     } else {

                        // Render default WordPress page content
                        $post = get_post( $page_id );

                        if ( $post ) {
                              echo apply_filters( 'the_content', $post->post_content );
                        } else {
                              echo 'Selected page not found.';
                        }
                     }
                  }
                  ?>


            </div>
         </div>
   </div>
</section><!--====== End Error Section ======-->

<?php
get_footer();
