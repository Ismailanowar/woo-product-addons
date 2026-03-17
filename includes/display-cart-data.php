<?php

if(!defined('ABSPATH')) exit;

function wpa_display_cart_item_data($item_data,$cart_item){

if(isset($cart_item['addons'])){

foreach($cart_item['addons'] as $addon){

$label = $addon['label'];
$value = $addon['value'];

if(isset($addon['price'])){
$value .= ' (+$'.$addon['price'].')';
}

$item_data[] = array(
'name' => $label,
'value' => $value
);

}

}

return $item_data;
}

add_filter('woocommerce_get_item_data','wpa_display_cart_item_data',10,2);