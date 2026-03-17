<?php
add_filter('woocommerce_add_cart_item_data', 'wpa_save_file_upload', 10, 2);

function wpa_save_file_upload($cart_item_data, $product_id){

foreach($_FILES as $key => $file){

if(isset($file['name']) && !empty($file['name'])){

require_once(ABSPATH . 'wp-admin/includes/file.php');

$uploaded = wp_handle_upload($file, array('test_form' => false));

if(isset($uploaded['url'])){
$cart_item_data[$key] = $uploaded['url'];
}

}

}

return $cart_item_data;
}

add_action('woocommerce_checkout_create_order_line_item', 'wpa_save_file_order', 10, 4);

function wpa_save_file_order($item, $cart_item_key, $values, $order){

foreach($values as $key => $value){

if(strpos($key, 'addon_') !== false){

$item->add_meta_data('Uploaded File', $value, true);

}

}

}