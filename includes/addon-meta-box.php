<?php

if(!defined('ABSPATH')) exit;

function wpa_add_addon_meta_box(){

add_meta_box(
'wpa_addon_settings',
'Addon Settings',
'wpa_addon_meta_box_html',
'product_addon'
);

}

add_action('add_meta_boxes','wpa_add_addon_meta_box');


function wpa_addon_meta_box_html($post){

$type=get_post_meta($post->ID,'addon_type',true);
$options=get_post_meta($post->ID,'addon_options',true);
$price=get_post_meta($post->ID,'addon_price',true);

?>
<p>
<label>Show If (Addon ID)</label><br>
<input type="text" name="addon_condition">
</p>

<p>
<label>Select Product</label><br>

<select name="addon_product">

<option value="">All Products</option>

<?php
$products = get_posts(array(
'post_type'=>'product',
'numberposts'=>-1
));

foreach($products as $product){
?>

<option value="<?php echo $product->ID; ?>"
<?php selected(get_post_meta($post->ID,'addon_product',true),$product->ID); ?>>

<?php echo $product->post_title; ?>

</option>

<?php } ?>

</select>
</p>

<p>
<label>Field Type</label><br>
<select name="addon_type">
<option value="text" <?php selected($type,'text'); ?>>Text</option>
<option value="select" <?php selected($type,'select'); ?>>Select</option>
<option value="checkbox" <?php selected($type,'checkbox'); ?>>Checkbox</option>
<option value="file" <?php selected($type,'file'); ?>>File Upload</option>
</select>
</p>

<p>
<label>Options (comma separated)</label><br>
<input type="text" name="addon_options" value="<?php echo esc_attr($options); ?>">
</p>

<p>
<label>Extra Price</label><br>
<input type="number" name="addon_price" value="<?php echo esc_attr($price); ?>">
</p>

<?php
}


function wpa_save_addon_meta($post_id){

if(isset($_POST['addon_condition'])){
update_post_meta($post_id,'addon_condition',sanitize_text_field($_POST['addon_condition']));
}


if(isset($_POST['addon_product'])){
update_post_meta($post_id,'addon_product',sanitize_text_field($_POST['addon_product']));
}

if(isset($_POST['addon_type'])){
update_post_meta($post_id,'addon_type',sanitize_text_field($_POST['addon_type']));
}

if(isset($_POST['addon_options'])){
update_post_meta($post_id,'addon_options',sanitize_text_field($_POST['addon_options']));
}

if(isset($_POST['addon_price'])){
update_post_meta($post_id,'addon_price',sanitize_text_field($_POST['addon_price']));
}

}

add_action('save_post','wpa_save_addon_meta');