<?php

// shop page hooks

use function TPCore\Widgets\pf_kses;

remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
remove_action('woocommerce_before_shop_loop', 'woocommerce_output_all_notices', 10);

remove_action('woocommerce_shop_loop_header', 'woocommerce_product_taxonomy_archive_header', 10);
remove_action('woocommerce_after_shop_loop', 'woocommerce_pagination', 10);

remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);

// content-product hooks--
// action remove
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10);
remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10);
remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);
remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10);
remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5);
remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);

//single hook remove
remove_action('woocommerce_single_product_summary','woocommerce_template_single_title',5);
remove_action('woocommerce_single_product_summary','woocommerce_template_single_rating',10);
remove_action('woocommerce_single_product_summary','woocommerce_template_single_price',10);
remove_action('woocommerce_single_product_summary','woocommerce_template_single_excerpt',20);
remove_action('woocommerce_single_product_summary','woocommerce_template_single_add_to_cart',30);
remove_action('woocommerce_single_product_summary','woocommerce_template_single_meta',40);
remove_action('woocommerce_single_product_summary','woocommerce_template_single_sharing',50);
remove_action('woocommerce_before_single_product_summary','woocommerce_show_product_sale_flash',10);


// outputs opening divs
remove_action('woocommerce_before_main_content','woocommerce_output_content_wrapper',10);
remove_action('woocommerce_after_main_content','woocommerce_output_content_wrapper_end',10);



//remove_action( 'woocommerce_product_thumbnails', 'woocommerce_show_product_thumbnails', 20 );
//remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );


// compare_false
add_filter( 'woosc_button_position_archive', '__return_false' );
add_filter( 'woosc_button_position_single', '__return_false' );

// wishlist false
add_filter( 'woosw_button_position_archive', '__return_false' );
add_filter( 'woosw_button_position_single', '__return_false' );

// Quick View
add_filter( 'woosq_button_position', '__return_false' );



// Remove default WooCommerce gallery
//remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );

// Add your own gallery
//add_action( 'woocommerce_before_single_product_summary', 'my_custom_product_gallery', 20 );
function my_custom_product_gallery() {
    global $product;

    // Get featured (main) image
    $featured_img_id  = $product->get_image_id();
    $featured_img_url = wp_get_attachment_image_url( $featured_img_id, 'full' );
    $featured_img_alt = $featured_img_id ? get_post_meta( $featured_img_id, '_wp_attachment_image_alt', true ) : 'Product';

    // Get gallery images
    $attachment_ids   = $product->get_gallery_image_ids();

    // Count total images
    $total_images = 1 + count( $attachment_ids ); // featured + gallery
    $custom_widt100 = ($total_images > 1) ? '' : 'width-100-custom';

    ?>

    <?php if($total_images > 1) :?>
            <!-- Thumbnail slider -->
            <div class="product-thumb-slider">
                <?php if ( $featured_img_url ) : ?>
                    <div class="product-img">
                        <img src="<?php echo esc_url( $featured_img_url ); ?>" alt="<?php echo esc_attr( $featured_img_alt ); ?>">
                    </div>
                <?php endif; ?>

                <?php if ( $attachment_ids ) :
                    foreach ( $attachment_ids as $attachment_id ) :
                        $thumb_url = wp_get_attachment_image_url( $attachment_id, 'thumbnail' );
                        $thumb_alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
                ?>
                        <div class="product-img">
                            <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $thumb_alt ); ?>">
                        </div>
                <?php endforeach; endif; ?>
            </div>
            <!-- Big slider -->
            <div class="product-big-slider ">
                <?php if ( $featured_img_url ) : ?>
                    <div class="product-img">
                        <a href="<?php echo esc_url( $featured_img_url ); ?>" class="img-popup">
                            <img src="<?php echo esc_url( $featured_img_url ); ?>" alt="<?php echo esc_attr( $featured_img_alt ); ?>">
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ( $attachment_ids ) :
                    foreach ( $attachment_ids as $attachment_id ) :
                        $big_url = wp_get_attachment_image_url( $attachment_id, 'full' );
                        $big_alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
                ?>
                        <div class="product-img">
                            <a href="<?php echo esc_url( $big_url ); ?>" class="img-popup">
                                <img src="<?php echo esc_url( $big_url ); ?>" alt="<?php echo esc_attr( $big_alt ); ?>">
                            </a>
                        </div>
                <?php endforeach; endif; ?>
            </div>
    <?php else :?>
            <!-- Big slider -->
            <div class="product-big-slider <?php echo esc_attr($custom_widt100)?>">
                <?php if ( $featured_img_url ) : ?>
                    <div class="product-img">
                        <a href="<?php echo esc_url( $featured_img_url ); ?>" class="img-popup">
                            <img src="<?php echo esc_url( $featured_img_url ); ?>" alt="<?php echo esc_attr( $featured_img_alt ); ?>">
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ( $attachment_ids ) :
                    foreach ( $attachment_ids as $attachment_id ) :
                        $big_url = wp_get_attachment_image_url( $attachment_id, 'full' );
                        $big_alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
                ?>
                        <div class="product-img">
                            <a href="<?php echo esc_url( $big_url ); ?>" class="img-popup">
                                <img src="<?php echo esc_url( $big_url ); ?>" alt="<?php echo esc_attr( $big_alt ); ?>">
                            </a>
                        </div>
                <?php endforeach; endif; ?>
            </div>
    <?php endif; ?>  
    
    <?php
}





// product-content single
if( !function_exists('foodix_content_single_details') ) {
    function foodix_content_single_details( ) {
        global $product;
        global $post;
        global $woocommerce;
        $rating = wc_get_rating_html($product->get_average_rating());
        $ratingcount = $product->get_review_count();
        $regularPrice = $product->get_regular_price();

        $attachment_ids = $product->get_gallery_image_ids();

        foreach( $attachment_ids as $attachment_id ) {
            $image_link = wp_get_attachment_url( $attachment_id );
        }

        $categories = get_the_terms( $post->ID, 'product_cat' );


        $stock_label = $product->get_stock_status() == 'instock' ? 'In Stock' : '';


        $single_product_info = get_theme_mod('product_single_page_info', __('2-day Delivery - Speedy and reliable parcel delivery!','foodix'))

    ?>




    <div class="menu-info-content mb-50 wow fadeInRight">
        
        <div class="details-review-stock">
            
                <?php if(!empty($product->get_stock_quantity())) : ?>
                    <div class="product__details-stock">
                    <span><?php echo esc_html($product->get_stock_quantity()); ?> <?php echo esc_html($stock_label); ?></span>
                    </div>
                <?php endif; ?>
        
            <span class="review">
                <?php if(!empty($rating)) : ?>
                    <div class="shop-details__ratting d-flex">
                        <?php echo wp_kses_post($rating); ?>
                        <span class="review-text">( <?php echo esc_html($ratingcount); ?> <?php echo esc_html__('', 'foodix'); echo esc_html($ratingcount) <= 1 ? 'Review' : 'Reviews'; ?> )</span>
                    </div>
                    <?php else : ?>
                    <div class="shop-details__ratting">
                        <span><i class="fal fa-star"></i></span>
                        <span><i class="fal fa-star"></i></span>
                        <span><i class="fal fa-star"></i></span>
                        <span><i class="fal fa-star"></i></span>
                        <span><i class="fal fa-star"></i></span>
                        <span>( <?php echo esc_html($ratingcount); ?> <?php echo esc_html__('customer ', 'foodix'); echo esc_html($ratingcount) <= 1 ? 'review' : 'reviews'; ?> )</span>
                    </div>
                <?php endif; ?> 
            </span>
        </div>
        <h4 class="title"><?php the_title(); ?></h4>

        <?php if ( has_excerpt() ) : ?>
            <div class="mb-10">
                <?php woocommerce_template_single_excerpt(); ?>
            </div>
        <?php endif; ?>


        <span class="price"><?php woocommerce_template_single_price(); ?></span>
        
        <?php woocommerce_template_single_add_to_cart(); ?>
        


        <div class="product-meta">
            <?php woocommerce_template_single_meta(); ?>
        </div>
        <?php if(function_exists('product_social_share')) : ?>
            <?php product_social_share()?>
        <?php endif; ?>
        
        <?php if($single_product_info) : ?>
        <div class="product-delivery">
            <?php echo pf_kses($single_product_info)?>
        </div>
        <?php endif; ?>
    </div>

<?php
    }
}
add_action( 'woocommerce_single_product_summary', 'foodix_content_single_details', 4 );



/*************************************************
## Free shipping progress bar.
*************************************************/
function foodix_shipping_progress_bar() {
        
        $total           = WC()->cart->get_displayed_subtotal();
        $limit           = get_theme_mod( 'shipping_progress_bar_amount' );
        $percent         = 100;


        if ( $total < $limit ) {
            $percent = floor( ( $total / $limit ) * 100 );
            $message = str_replace( '[remainder]', wc_price( $limit - $total ), get_theme_mod( 'shipping_progress_bar_message_initial') );
        } else {
            $message = get_theme_mod( 'shipping_progress_bar_message_success' );
        }
        
    ?>

<div class="free-progress-bar">
    <div class="free-shipping-notice">
        <?php echo wp_kses( $message, 'post' ); ?>
    </div>
    <div class="progress-bar">
        <span class="progress progress-bar progress-bar-striped progress-bar-animated"
            data-width="<?php echo esc_attr( $percent ); ?>%"></span>
    </div>
</div>

<?php
}
    
if(get_theme_mod( 'shipping_progress_bar_location_card_page',0) == '1'){
    add_action( 'woocommerce_before_cart_table',  'foodix_shipping_progress_bar' );
}

if(get_theme_mod( 'shipping_progress_bar_location_mini_cart',0) == '1'){
    add_action( 'woocommerce_before_mini_cart_contents', 'foodix_shipping_progress_bar' );
}

if(get_theme_mod( 'shipping_progress_bar_location_checkout',0) == '1'){
    add_action( 'woocommerce_checkout_before_customer_details', 'foodix_shipping_progress_bar' );
}


/*************************************************
## sale percentage
*************************************************/

function foodix_sale_percentage(){
   global $product;
   $output = '';

   if ( $product->is_on_sale() && $product->is_type( 'variable' ) ) {
      $percentage = ceil(100 - ($product->get_variation_sale_price() / $product->get_variation_regular_price( 'min' )) * 100);
      $output .= '<span class="product__details-offer">-'.$percentage.'%</span>';
   } elseif( $product->is_on_sale() && $product->get_regular_price()  && !$product->is_type( 'grouped' )) {
      $percentage = ceil(100 - ($product->get_sale_price() / $product->get_regular_price()) * 100);
      $output .= '<span class="product__details-offer">-'.$percentage.'%</span>';
   }
   return $output;
}


// woocommerce mini cart content
add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
    ob_start();
    ?>
<div class="mini_shopping_cart_box">
    <?php woocommerce_mini_cart(); ?>
</div>
<?php $fragments['.mini_shopping_cart_box'] = ob_get_clean();
    return $fragments;
});

if ( ! function_exists( 'foodix_header_add_to_cart_fragment' ) ) {
    function foodix_header_add_to_cart_fragment( $fragments ) {
        ob_start(); ?>
        <span class="cart__count pf-cart-item">
            <?php echo esc_html( WC()->cart->cart_contents_count ); ?>
        </span>
        <?php
        $fragments['.pf-cart-item'] = ob_get_clean();
        return $fragments;
    }
}
add_filter( 'woocommerce_add_to_cart_fragments', 'foodix_header_add_to_cart_fragment' );



// product-content archive
if( !function_exists('foodix_content_product_grid') ) {
    function foodix_content_product_grid( ) {
    global $product;
    global $post;
    global $woocommerce;
    $rating = wc_get_rating_html($product->get_average_rating());
    $ratingcount = $product->get_review_count();
    $terms = get_the_terms(get_the_ID(), 'product_cat');
    $attachment_ids = $product->get_gallery_image_ids();

    foreach( $attachment_ids as $key => $attachment_id ) {
        $image_link =  wp_get_attachment_url( $attachment_id );
        $arr[] = $image_link;
    }
    
?>
<!--=== Foodix Product Item ===-->
<div class="menu-item style-four mb-30 wow fadeInUp">
    <?php if(!empty(has_post_thumbnail())) : ?>
    <div class="menu-thumbnail">

        <?php the_post_thumbnail(); ?>
        
        <?php if( $product->is_on_sale()) : ?>
            <div class="new">
                <?php woocommerce_show_product_loop_sale_flash($post->ID); ?>
            </div>
        <?php endif; ?>

        <?php if ( function_exists( 'woosw_init' ) ) : ?>
        <div  class="wishlist-btn">
            <?php echo do_shortcode('[woosw]'); ?>                                                                              
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="menu-info">
    <div class="menu-meta">
        <span class="price"><?php woocommerce_template_loop_price();?></span>
        <?php if(!empty($rating)) : ?>
        <div class="ratingg"><?php echo wp_kses_post($rating); ?></div>
        <?php else : ?>
            <div class="product__rating d-flex justify-content-center">
                <span>
                    <i class="fal fa-star"></i>
                </span>
                <span>
                    <i class="fal fa-star"></i>
                </span>
                <span>
                    <i class="fal fa-star"></i>
                </span>
                <span>
                    <i class="fal fa-star"></i>
                </span>
                <span>
                    <i class="fal fa-star"></i>
                </span>
            </div>
        <?php endif; ?>
    </div>
    <h4 class="title"><a href="<?php the_permalink(); ?>"><?php the_title();?></a></h4>
    <p class="mb-10"><?php echo wp_kses_post( $product->get_short_description() );?></p>

    <div class="archive-addtocart-button">
        <?php foodix_template_loop_add_to_cart(); ?>  
    </div>
    
    </div>
</div>


<?php
    }
}
add_action( 'woocommerce_before_shop_loop_item', 'foodix_content_product_grid', 10 );


// smart quickview
add_filter( 'woosq_button_html', 'foodix_woosq_button_html', 10, 2 );
function foodix_woosq_button_html( $output , $prodid ) {
    return $output = '<a href="#" class="icon-btn woosq-btn woosq-btn-' . esc_attr( $prodid ) . ' ' . get_option( 'woosq_button_class' ) . '" data-id="' . esc_attr( $prodid ) . '" data-effect="mfp-3d-unfold"><svg width="19" height="16" viewBox="0 0 19 16" fill="none" xmlns="http://www.w3.org/2000/svg">
   <path d="M9.49943 5.34978C8.23592 5.34978 7.20896 6.37595 7.20896 7.63732C7.20896 8.89774 8.23592 9.92296 9.49943 9.92296C10.7629 9.92296 11.7908 8.89774 11.7908 7.63732C11.7908 6.37595 10.7629 5.34978 9.49943 5.34978M9.49941 11.3456C7.45025 11.3456 5.78394 9.68213 5.78394 7.63738C5.78394 5.59169 7.45025 3.92725 9.49941 3.92725C11.5486 3.92725 13.2158 5.59169 13.2158 7.63738C13.2158 9.68213 11.5486 11.3456 9.49941 11.3456" fill="currentColor"/>
   
   <path d="M1.49145 7.63683C3.25846 11.5338 6.23484 13.8507 9.50001 13.8517C12.7652 13.8507 15.7416 11.5338 17.5086 7.63683C15.7416 3.7408 12.7652 1.42386 9.50001 1.42291C6.23579 1.42386 3.25846 3.7408 1.49145 7.63683V7.63683ZM9.50173 15.2742H9.49793H9.49698C5.56775 15.2714 2.03943 12.5219 0.0577129 7.91746C-0.0192376 7.73822 -0.0192376 7.53526 0.0577129 7.35601C2.03943 2.75248 5.5687 0.00306822 9.49698 0.000223018C9.49888 -0.000725381 9.49888 -0.000725381 9.49983 0.000223018C9.50173 -0.000725381 9.50173 -0.000725381 9.50268 0.000223018C13.4319 0.00306822 16.9602 2.75248 18.942 7.35601C19.0199 7.53526 19.0199 7.73822 18.942 7.91746C16.9612 12.5219 13.4319 15.2714 9.50268 15.2742H9.50173Z" fill="currentColor"/>

   </svg></a>';
}


// archive product add to cart button
function foodix_template_loop_add_to_cart( $args = array() ) {
    global $product;

    $stock = $product->is_in_stock();

    $stock_class = $stock ? 'stock-available' : 'stock-out';

    $price = $product->get_regular_price();

    $price_class = $price ? NULL : 'price-empty';

        if ( $product ) {
            $defaults = array(
                'quantity'   => 1,
                'class'      => implode(
                    ' ',
                    array_filter(
                        array(
                            ' icon-btn button product-action product-action-1 '.$stock_class.' '.$price_class,
                            'product_type_' . $product->get_type(),
                            $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
                            $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '',
                        )
                    )
                ),
                'attributes' => array(
                    'data-product_id'  => $product->get_id(),
                    'data-product_sku' => $product->get_sku(),
                    'aria-label'       => $product->add_to_cart_description(),
                    'rel'              => 'nofollow',
                ),
            );

            $args = wp_parse_args( $args, $defaults );

            if ( isset( $args['attributes']['aria-label'] ) ) {
                $args['attributes']['aria-label'] = wp_strip_all_tags( $args['attributes']['aria-label'] );
            }
        }


         // check product type 
         if( $product->is_type( 'simple' ) ){
            $btntext = esc_html__("Add to Cart",'foodix');
         } elseif( $product->is_type( 'variable' ) ){
            $btntext = esc_html__("Select Options",'foodix');
         } elseif( $product->is_type( 'external' ) ){
            $btntext = esc_html__("Buy Now",'foodix');
         } elseif( $product->is_type( 'grouped' ) ){
            $btntext = esc_html__("View Products",'foodix');
         }
         else{
            $btntext = "Add to Cart";
         } 

        echo sprintf( '<a href="%s" data-quantity="%s" class="%s theme-btn style-two" %s>%s</a>',
            esc_url( $product->add_to_cart_url() ),
            esc_attr( isset( $args['quantity'] ) ? $args['quantity'] : 1 ),
            esc_attr( isset( $args['class'] ) ? $args['class'] : ' icon-btn button product-action product-action-1 '.$stock_class ),
            isset( $args['attributes'] ) ? wc_implode_html_attributes( $args['attributes'] ) : '',
            '<i class="far fa-cart-plus"></i><span class="product-addtocart-tooltip">'.$btntext.'</span>'
        );
}

// woocommerce_breadcrumb modilfy
if ( ! function_exists( 'woocommerce_breadcrumb' ) ) {

    /**
     * Output the WooCommerce Breadcrumb.
     *
     * @param array $args Arguments.
     */
    function woocommerce_breadcrumb( $args = array() ) {
        $args = wp_parse_args(
            $args,
            apply_filters(
                'woocommerce_breadcrumb_defaults',
                array(
                    'delimiter'   => '&nbsp;&#47;&nbsp;',
                    'wrap_before' => '<nav class="woocommerce-breadcrumb">',
                    'wrap_after'  => '</nav>',
                    'before'      => '',
                    'after'       => '',
                    'home'        => _x( 'Home', 'breadcrumb', 'foodix' ),
                )
            )
        );

        $breadcrumbs = new WC_Breadcrumb();

        if ( ! empty( $args['home'] ) ) {
            $breadcrumbs->add_crumb( $args['home'], apply_filters( 'woocommerce_breadcrumb_home_url', home_url() ) );
        }

        $args['breadcrumb'] = $breadcrumbs->generate();

        /**
         * WooCommerce Breadcrumb hook
         *
         * @hooked WC_Structured_Data::generate_breadcrumblist_data() - 10
         */
        do_action( 'woocommerce_breadcrumb', $breadcrumbs, $args );

        wc_get_template( 'global/breadcrumb.php', $args );
    }
}

/*************************************************
## foodix Woo Search Form
*************************************************/ 

add_filter( 'get_product_search_form' , 'foodix_custom_product_searchform' );

function foodix_custom_product_searchform( $form ) {

	$form = '<div class="sidebar-widget sidebar-search-widget"><div class="form-group p-relative">
                <form action="' . esc_url( home_url( '/shop'  ) ) . '" role="get_search_form()" method="get" id="searchform">
                <input type="search" class="form_control" value="' . get_search_query() . '" name="s" placeholder="'.esc_attr__('Search Product','foodix').'" autocomplete="off">
                <button type="submit" class="search-btn"><i class="far fa-search"></i></button> 
                </form>
            </div></div>';

	return $form;
}