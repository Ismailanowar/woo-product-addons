<?php

if(!defined('ABSPATH')) exit;

function wpa_add_addon_price($cart){

if(is_admin() && !defined('DOING_AJAX')) return;

foreach($cart->get_cart() as $cart_item){

if(isset($cart_item['addons'])){

$extra_price = 0;

foreach($cart_item['addons'] as $addon){

if(isset($addon['price'])){
$extra_price += $addon['price'];
}

}

if($extra_price > 0){

$product = $cart_item['data'];
$base_price = $product->get_price();

/* 👉 Add extra price */
$product->set_price($base_price + $extra_price);

}

}

}

}

add_action('woocommerce_before_calculate_totals','wpa_add_addon_price');