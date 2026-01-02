<?php
/**
 * Plugin Name: Test kiwa
 * Description: A starter plugin for development.
 * Version: 1.0.0
 * Author: Your Name
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

add_action('admin_notices', function () {
    echo '<div class="notice notice-success"><p>My Plugin is active and running!</p></div>';
});
