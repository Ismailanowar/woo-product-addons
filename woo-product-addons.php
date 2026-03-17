<?php
/*
Plugin Name: Woo Product Addons
Description: Add custom addons to WooCommerce products.
Version: 1.0
Author: Md Ismail Hossain
*/

if(!defined('ABSPATH')){
exit;
}
/* Enable file upload in product form */
add_filter('woocommerce_product_single_add_to_cart_form_attributes', function($attr){
    $attr['enctype'] = 'multipart/form-data';
    return $attr;
});


function wpa_init_plugin(){

if(!class_exists('WooCommerce')){
return;
}


require_once plugin_dir_path(__FILE__).'includes/save-cart-data.php';
require_once plugin_dir_path(__FILE__).'includes/save-fields.php';
require_once plugin_dir_path(__FILE__).'includes/display-cart-data.php';
require_once plugin_dir_path(__FILE__).'includes/display-fields.php';
require_once plugin_dir_path(__FILE__).'includes/order-meta.php';
require_once plugin_dir_path(__FILE__).'includes/price-calculation.php';
require_once plugin_dir_path(__FILE__).'includes/addon-post-type.php';
require_once plugin_dir_path(__FILE__).'includes/addon-meta-box.php';
require_once plugin_dir_path(__FILE__).'includes/frontend-fields.php';
}

add_action('plugins_loaded','wpa_init_plugin');

function wpa_enqueue_scripts(){

wp_enqueue_script(
'wpa-script',
plugin_dir_url(__FILE__).'assets/js/script.js',
array('jquery'),
null,
true
);

}

add_action('wp_enqueue_scripts','wpa_enqueue_scripts');