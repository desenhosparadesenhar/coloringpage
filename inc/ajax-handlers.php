<?php
/**
 * AJAX Handlers for ColoringHub Theme
 *
 * @package ColoringHub
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Increment download count for coloring pages and printables
 */
function coloringhub_increment_download_count() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'coloringhub_nonce')) {
        wp_die('Security check failed');
    }

    $post_id = intval($_POST['post_id']);

    if (!$post_id) {
        wp_send_json_error('Invalid post ID');
    }

    // Check if post exists and is a coloring page or printable
    $post = get_post($post_id);
    if (!$post || !in_array($post->post_type, array('coloring_page', 'printable'))) {
        wp_send_json_error('Invalid post');
    }

    // Increment download count
    $current_count = get_post_meta($post_id, 'download_count', true);
    $current_count = $current_count ? intval($current_count) : 0;
    $new_count = $current_count + 1;

    update_post_meta($post_id, 'download_count', $new_count);

    // Log download for analytics (optional)
    coloringhub_log_download($post_id);

    wp_send_json_success(array(
        'new_count' => $new_count,
        'formatted_count' => number_format($new_count)
    ));
}
add_action('wp_ajax_increment_download_count', 'coloringhub_increment_download_count');
add_action('wp_ajax_nopriv_increment_download_count', 'coloringhub_increment_download_count');

/**
 * Log download for analytics
 */
function coloringhub_log_download($post_id) {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'coloringhub_downloads';
    
    // Create table if it doesn't exist
    $wpdb->query("
        CREATE TABLE IF NOT EXISTS $table_name (
            id int(11) NOT NULL AUTO_INCREMENT,
            post_id int(11) NOT NULL,
            user_ip varchar(45) NOT NULL,
            user_agent text,
            download_date datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY post_id (post_id),
            KEY download_date (download_date)
        )
    ");
    
    // Insert download log
    $wpdb->insert(
        $table_name,
        array(
            'post_id' => $post_id,
            'user_ip' => coloringhub_get_user_ip(),
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'], 0, 500),
            'download_date' => current_time('mysql')
        ),
        array('%d', '%s', '%s', '%s')
    );
}

/**
 * Get user IP address
 */
function coloringhub_get_user_ip() {
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        return $_SERVER['HTTP_CF_CONNECTING_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } elseif (!empty($_SERVER['HTTP_X_REAL_IP'])) {
        return $_SERVER['HTTP_X_REAL_IP'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

/**
 * Search coloring pages via AJAX
 */
function coloringhub_search_coloring_pages() {
    $search_term = sanitize_text_field($_POST['search_term']);
    $category = sanitize_text_field($_POST['category']);
    $difficulty = sanitize_text_field($_POST['difficulty']);
    
    $args = array(
        'post_type' => 'coloring_page',
        'posts_per_page' => 12,
        'post_status' => 'publish',
        's' => $search_term,
    );
    
    // Add category filter
    if ($category && $category !== 'all') {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'coloring_category',
                'field' => 'slug',
                'terms' => $category,
            ),
        );
    }
    
    // Add difficulty filter
    if ($difficulty && $difficulty !== 'all') {
        $args['meta_query'] = array(
            array(
                'key' => 'difficulty_level',
                'value' => $difficulty,
                'compare' => '=',
            ),
        );
    }
    
    $query = new WP_Query($args);
    $results = array();
    
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            
            $categories = get_the_terms(get_the_ID(), 'coloring_category');
            $category_name = $categories && !is_wp_error($categories) ? $categories[0]->name : '';
            
            $pdf_download = get_field('pdf_download');
            
            $results[] = array(
                'id' => get_the_ID(),
                'title' => get_the_title(),
                'permalink' => get_permalink(),
                'thumbnail' => get_the_post_thumbnail_url(get_the_ID(), 'coloringhub-card'),
                'category' => $category_name,
                'difficulty' => get_field('difficulty_level'),
                'download_count' => coloringhub_get_download_count(get_the_ID()),
                'pdf_url' => $pdf_download ? $pdf_download['url'] : '',
                'excerpt' => wp_trim_words(get_the_excerpt(), 15),
            );
        }
        wp_reset_postdata();
    }
    
    wp_send_json_success(array(
        'posts' => $results,
        'found_posts' => $query->found_posts,
        'max_pages' => $query->max_num_pages,
    ));
}
add_action('wp_ajax_search_coloring_pages', 'coloringhub_search_coloring_pages');
add_action('wp_ajax_nopriv_search_coloring_pages', 'coloringhub_search_coloring_pages');

/**
 * Get popular coloring pages
 */
function coloringhub_get_popular_pages() {
    $period = sanitize_text_field($_POST['period']) ?: '30'; // days
    
    $args = array(
        'post_type' => 'coloring_page',
        'posts_per_page' => 12,
        'post_status' => 'publish',
        'meta_key' => 'download_count',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
        'date_query' => array(
            array(
                'after' => $period . ' days ago',
            ),
        ),
    );
    
    $query = new WP_Query($args);
    $results = array();
    
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            
            $categories = get_the_terms(get_the_ID(), 'coloring_category');
            $category_name = $categories && !is_wp_error($categories) ? $categories[0]->name : '';
            
            $results[] = array(
                'id' => get_the_ID(),
                'title' => get_the_title(),
                'permalink' => get_permalink(),
                'thumbnail' => get_the_post_thumbnail_url(get_the_ID(), 'coloringhub-card'),
                'category' => $category_name,
                'download_count' => coloringhub_get_download_count(get_the_ID()),
            );
        }
        wp_reset_postdata();
    }
    
    wp_send_json_success($results);
}
add_action('wp_ajax_get_popular_pages', 'coloringhub_get_popular_pages');
add_action('wp_ajax_nopriv_get_popular_pages', 'coloringhub_get_popular_pages');

/**
 * Track page views
 */
function coloringhub_track_page_view() {
    if (!wp_verify_nonce($_POST['nonce'], 'coloringhub_nonce')) {
        wp_die('Security check failed');
    }
    
    $post_id = intval($_POST['post_id']);
    
    if (!$post_id) {
        wp_send_json_error('Invalid post ID');
    }
    
    // Check if we've already tracked this view in this session
    if (!isset($_SESSION)) {
        session_start();
    }
    
    $session_key = 'viewed_' . $post_id;
    if (isset($_SESSION[$session_key])) {
        wp_send_json_success('Already tracked');
    }
    
    // Increment view count
    $current_views = get_post_meta($post_id, 'view_count', true);
    $current_views = $current_views ? intval($current_views) : 0;
    $new_views = $current_views + 1;
    
    update_post_meta($post_id, 'view_count', $new_views);
    
    // Mark as viewed in session
    $_SESSION[$session_key] = true;
    
    wp_send_json_success(array(
        'new_count' => $new_views,
    ));
}
add_action('wp_ajax_track_page_view', 'coloringhub_track_page_view');
add_action('wp_ajax_nopriv_track_page_view', 'coloringhub_track_page_view');

/**
 * Get related coloring pages
 */
function coloringhub_get_related_pages() {
    $post_id = intval($_POST['post_id']);
    
    if (!$post_id) {
        wp_send_json_error('Invalid post ID');
    }
    
    // Get categories of current post
    $categories = get_the_terms($post_id, 'coloring_category');
    
    $args = array(
        'post_type' => 'coloring_page',
        'posts_per_page' => 6,
        'post_status' => 'publish',
        'post__not_in' => array($post_id),
    );
    
    if ($categories && !is_wp_error($categories)) {
        $category_ids = wp_list_pluck($categories, 'term_id');
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'coloring_category',
                'field' => 'term_id',
                'terms' => $category_ids,
            ),
        );
    }
    
    $query = new WP_Query($args);
    $results = array();
    
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            
            $categories = get_the_terms(get_the_ID(), 'coloring_category');
            $category_name = $categories && !is_wp_error($categories) ? $categories[0]->name : '';
            
            $results[] = array(
                'id' => get_the_ID(),
                'title' => get_the_title(),
                'permalink' => get_permalink(),
                'thumbnail' => get_the_post_thumbnail_url(get_the_ID(), 'coloringhub-card'),
                'category' => $category_name,
                'download_count' => coloringhub_get_download_count(get_the_ID()),
            );
        }
        wp_reset_postdata();
    }
    
    wp_send_json_success($results);
}
add_action('wp_ajax_get_related_pages', 'coloringhub_get_related_pages');
add_action('wp_ajax_nopriv_get_related_pages', 'coloringhub_get_related_pages');
