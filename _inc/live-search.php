<?php
add_action('wp_ajax_wc_live_search', 'wc_live_search');
add_action('wp_ajax_nopriv_wc_live_search', 'wc_live_search');
function wc_live_search()
{
    if (isset($_POST['_nonce']) && !wp_verify_nonce($_POST['_nonce'])) {
        die('access denied!!!');
    }
    $tax_query[] = [
        'taxonomy' => 'product_visibility',
        'field' => 'name',
        'operator' => 'NOT'
    ];
    $args = [
        'tax_query' => $tax_query,
        'posts_per_page' => 10,
        's' => esc_attr($_POST['keyword']),
        'post_type' => 'post'
    ];
    $query = new WC_Product_Query($args);
    $products = $query->get_products();
/*    var_dump($products);*/
    if ($products) {
        $total_result = [];
        $total_slider_result = [];
        foreach ($products as $product) {
            
            $single_result = '<li><img src="' . get_the_post_thumbnail_url($product->id) . '"><a href="' . get_permalink($product->id) . '">' . $product->get_name() . '</a></li>';
         $single_slider_result = '<div class="swiper-slide wc-ls-swiper-slide"><img src="'. get_the_post_thumbnail_url($product->id) . '"><a href="' . get_permalink($product->id) . '">' . $product->get_name() . '</a></div>';
         
            array_push($total_result, $single_result);
            array_push($total_slider_result, $single_slider_result);
        }
        wp_send_json([
            'success'=>true,
            'total_result'=>$total_result,
            'total_slider_result'=>$total_slider_result
        ],200);
        
    }
    wp_reset_postdata();
    die();
}
