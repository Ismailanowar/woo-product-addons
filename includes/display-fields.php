<?php
add_filter('woocommerce_get_item_data', 'wpa_display_file_cart', 10, 2);

function wpa_display_file_cart($item_data, $cart_item){

foreach($cart_item as $key => $value){

if(strpos($key, 'addon_') !== false){

$item_data[] = array(
'name' => 'Uploaded File',
'value' => '<a href="'.$value.'" target="_blank">View File</a>'
);

}

}

return $item_data;
}