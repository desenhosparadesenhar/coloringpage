<?php
/**
 * Simple script to flush rewrite rules
 * Run this once after theme activation to ensure new URL structure works
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    // If this is being called directly, try to load WordPress
    $wp_load_path = dirname(dirname(dirname(dirname(__FILE__)))) . '/wp-load.php';
    if (file_exists($wp_load_path)) {
        require_once($wp_load_path);
    } else {
        exit('WordPress not found');
    }
}

// Check if user is admin
if (!current_user_can('manage_options')) {
    exit('Access denied');
}

// Flush rewrite rules
flush_rewrite_rules(true);

echo "✅ Rewrite rules flushed successfully!\n";
echo "Your new URL structure should now work:\n";
echo "- Coloring Pages: /coloringpages/page-name\n";
echo "- Printables: /printables/page-name\n";
?>
