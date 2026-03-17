<?php

function wpa_display_addons(){

$args = array(
'post_type' => 'product_addon',
'posts_per_page' => -1
);

$query = new WP_Query($args);

if($query->have_posts()){

echo '<div class="wpa-addons">';

while($query->have_posts()){
$query->the_post();

$addon_id = get_the_ID(); // ✅ define here
$type = get_post_meta($addon_id, 'addon_type', true); // ✅ define here

echo '<p>';
echo '<strong>'.get_the_title().'</strong><br>';
echo 'TYPE: '.$type.'<br>';

// ✅ condition inside loop
if($type == 'file'){
    echo '<input type="file" name="addon_'.$addon_id.'">';
}

if($type == 'text'){
    echo '<input type="text" name="addon_'.$addon_id.'">';
}

if($type == 'checkbox'){
    echo '<input type="checkbox" name="addon_'.$addon_id.'" value="yes">';
}

echo '</p>';

}

echo '</div>';

} else {
echo 'NO ADDON FOUND';
}

wp_reset_postdata();
}

add_action('woocommerce_before_add_to_cart_form', 'wpa_display_addons');