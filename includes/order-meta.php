<?php

if(!defined('ABSPATH')) exit;

function wpa_add_order_item_meta($item,$cart_item_key,$values,$order){

if(isset($values['print_name'])){
$item->add_meta_data('Print Name',$values['print_name']);
}

if(isset($values['product_size'])){
$item->add_meta_data('Size',$values['product_size']);
}

if(isset($values['gift_wrap'])){
$item->add_meta_data('Gift Wrap','Yes');
}

}

add_action('woocommerce_checkout_create_order_line_item','wpa_add_order_item_meta',10,4);