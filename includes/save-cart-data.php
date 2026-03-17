<?php

if ( ! defined( 'ABSPATH' ) ) exit;

function wpa_save_addons_cart( $cart_item_data, $product_id ) {

    $args = array(
        'post_type'      => 'product_addon',
        'posts_per_page' => -1
    );

    $query = new WP_Query( $args );

    while ( $query->have_posts() ) {
        $query->the_post();

        $addon_id = get_the_ID();
        $field    = 'addon_' . $addon_id;

        // 1. Handle File Uploads
        if ( ! empty( $_FILES[$field]['name'] ) ) {
            require_once( ABSPATH . 'wp-admin/includes/file.php' );
            
            // Handle the upload via WordPress API
            $uploaded = wp_handle_upload( $_FILES[$field], array( 'test_form' => false ) );

            if ( ! isset( $uploaded['error'] ) ) {
                $cart_item_data['addons'][$addon_id] = array(
                    'label' => get_the_title(),
                    'value' => $uploaded['url']
                );
            }
        }

        // 2. Handle Text Inputs (Only if not already handled by a file)
        if ( isset( $_POST[$field] ) && ! empty( $_POST[$field] ) ) {
            $value = sanitize_text_field( $_POST[$field] );

            $cart_item_data['addons'][$addon_id] = array(
                'label' => get_the_title(),
                'value' => $value
            );
        }

        // 3. Add Price if it exists
        $price = get_post_meta( $addon_id, 'addon_price', true );
        if ( $price && isset( $cart_item_data['addons'][$addon_id] ) ) {
            $cart_item_data['addons'][$addon_id]['price'] = floatval( $price );
        }
    }

    wp_reset_postdata();

    return $cart_item_data;
}

add_filter( 'woocommerce_add_cart_item_data', 'wpa_save_addons_cart', 10, 2 );