<?php

if(!defined('ABSPATH')) exit;

function wpa_register_addon_post_type(){

$args=array(
'label'=>'Product Addons',
'public'=>false,
'show_ui'=>true,
'menu_icon'=>'dashicons-plus',
'supports'=>array('title')
);

register_post_type('product_addon',$args);

}

add_action('init','wpa_register_addon_post_type');