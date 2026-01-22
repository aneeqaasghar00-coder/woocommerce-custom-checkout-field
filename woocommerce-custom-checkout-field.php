<?php
/**
 * Plugin Name: WooCommerce Custom Checkout Field
 * Description: Adds a custom field to the WooCommerce checkout page.
 * Version: 1.0
 * Author: Aneeqa
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('woocommerce_after_order_notes', function ($checkout) {
    woocommerce_form_field('custom_note', [
        'type'        => 'text',
        'class'       => ['form-row-wide'],
        'label'       => __('Custom Note'),
        'placeholder' => __('Enter additional information'),
    ], $checkout->get_value('custom_note'));
});

add_action('woocommerce_checkout_update_order_meta', function ($order_id) {
    if (!empty($_POST['custom_note'])) {
        update_post_meta($order_id, 'custom_note', sanitize_text_field($_POST['custom_note']));
    }
});
