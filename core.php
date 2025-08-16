<?php
/*
Plugin Name: Product search plugin by ajax
Plugin URI: https://wordpress.org/plugins/wc-live-search
Description: Product search plugin by ajax
Author: Mohsen Hooshangi
Version: 1.0.0
Licence: GPLv2 or Later
Author URI: http://mh-develop.local
*/
defined('ABSPATH') || exit;
if(in_array('woocommerce/woocommerce.php',apply_filters('active_plugin',get_option('active_plugins'))));

define('WC_LS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WC_LS_PLUGIN_URL', plugin_dir_URL(__FILE__));


function wc_ls_register_assets()
{
    

    
    
    //CSS
    wp_register_style('wc-swiper-slider-style', 'https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css', '', '1.0.0');
    wp_register_style('wc-ls-style', WC_LS_PLUGIN_URL . 'assets/css/style.css', '', '1.0.0');
    wp_enqueue_style('wc-ls-style');
    wp_enqueue_style('wc-swiper-slider-style');
    //JS
    wp_enqueue_script('wc-swiper-slider-js', 'https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js', ['jquery'], '1.0.0', 'true');
    
    wp_enqueue_script('wc-ls-ajax-js', WC_LS_PLUGIN_URL . 'assets/js/ajax.js', ['jquery'], '1.0.0', 'true');
    wp_localize_script('wc-ls-ajax-js', 'wc_ls_ajax', [
        'wc_ls_ajaxurl' => admin_url('admin-ajax.php'),
        '_wc_ls_nonce' => wp_create_nonce(),
    ]);
     wp_enqueue_script('wc-main-js', WC_LS_PLUGIN_URL . 'assets/js/main.js', ['jquery'], '1.0.0', 'true');
   
}


add_action('wp_enqueue_scripts', 'wc_ls_register_assets');

include WC_LS_PLUGIN_DIR.'view/wc-ls-live-search.php';
include WC_LS_PLUGIN_DIR.'_inc/live-search.php';



