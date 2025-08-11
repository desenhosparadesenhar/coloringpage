<?php
/**
 * ColoringHub Theme Functions
 *
 * @package ColoringHub
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 */
function coloringhub_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(400, 300, true);
    add_image_size('coloringhub-hero', 1200, 600, true);
    add_image_size('coloringhub-featured', 800, 600, true);
    add_image_size('coloringhub-card', 400, 300, true);
    add_image_size('coloringhub-thumbnail', 150, 150, true);

    // Register navigation menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'coloringhub'),
        'footer' => esc_html__('Footer Menu', 'coloringhub'),
    ));

    // Switch default core markup to output valid HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Add theme support for custom backgrounds
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
        'default-image' => '',
    ));

    // Add theme support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ));

    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for Block Styles
    add_theme_support('wp-block-styles');

    // Add support for full and wide align images
    add_theme_support('align-wide');

    // Add support for editor styles
    add_theme_support('editor-styles');

    // Enqueue editor styles
    add_editor_style('editor-style.css');

    // Add support for responsive embedded content
    add_theme_support('responsive-embeds');

    // Remove default block patterns
    remove_theme_support('core-block-patterns');
}
add_action('after_setup_theme', 'coloringhub_setup');

/**
 * Set the content width based on the theme's design and stylesheet
 */
function coloringhub_content_width() {
    $GLOBALS['content_width'] = apply_filters('coloringhub_content_width', 1200);
}
add_action('after_setup_theme', 'coloringhub_content_width', 0);

/**
 * Register widget areas
 */
function coloringhub_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'coloringhub'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here.', 'coloringhub'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer 1', 'coloringhub'),
        'id'            => 'footer-1',
        'description'   => esc_html__('Footer widget area 1.', 'coloringhub'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer 2', 'coloringhub'),
        'id'            => 'footer-2',
        'description'   => esc_html__('Footer widget area 2.', 'coloringhub'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer 3', 'coloringhub'),
        'id'            => 'footer-3',
        'description'   => esc_html__('Footer widget area 3.', 'coloringhub'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer 4', 'coloringhub'),
        'id'            => 'footer-4',
        'description'   => esc_html__('Footer widget area 4.', 'coloringhub'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'coloringhub_widgets_init');

/**
 * Enqueue scripts and styles
 */
function coloringhub_scripts() {
    // Main stylesheet
    wp_enqueue_style('coloringhub-style', get_stylesheet_uri(), array(), '1.0.1');

    // Main JavaScript
    wp_enqueue_script('coloringhub-script', get_template_directory_uri() . '/js/theme.js', array(), '1.0.1', true);

    // Localize script for AJAX
    wp_localize_script('coloringhub-script', 'coloringhub_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('coloringhub_nonce'),
    ));

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'coloringhub_scripts');

/**
 * Theme Customizer
 */
function coloringhub_customize_register($wp_customize) {
    
    // Hero Section
    $wp_customize->add_section('coloringhub_hero', array(
        'title'    => __('Hero Section', 'coloringhub'),
        'priority' => 30,
    ));

    // Hero Title
    $wp_customize->add_setting('hero_title', array(
        'default'           => __('Discover Free Printable Coloring Pages for Kids and Adults!', 'coloringhub'),
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hero_title', array(
        'label'   => __('Hero Title', 'coloringhub'),
        'section' => 'coloringhub_hero',
        'type'    => 'text',
    ));

    // Hero Subtitle
    $wp_customize->add_setting('hero_subtitle', array(
        'default'           => __('Explore free printable coloring pages for all ages. From kids\' favorites to intricate designs for adults, start your coloring fun now!', 'coloringhub'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('hero_subtitle', array(
        'label'   => __('Hero Subtitle', 'coloringhub'),
        'section' => 'coloringhub_hero',
        'type'    => 'textarea',
    ));

    // Hero Background Image
    $wp_customize->add_setting('hero_background_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_background_image', array(
        'label'   => __('Hero Background Image', 'coloringhub'),
        'section' => 'coloringhub_hero',
    )));

    // Featured Cards Section (4 Cards)
    $wp_customize->add_section('coloringhub_featured_cards', array(
        'title'    => __('Featured Cards Section', 'coloringhub'),
        'priority' => 31,
    ));

    // Featured Cards for 4 cards layout
    for ($i = 1; $i <= 4; $i++) {
        // Card Image
        $wp_customize->add_setting("featured_card_{$i}_image", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));

        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "featured_card_{$i}_image", array(
            'label'   => sprintf(__('Featured Card %d Image', 'coloringhub'), $i),
            'section' => 'coloringhub_featured_cards',
        )));

        // Card Title
        $default_titles = array(
            1 => __('Coloring Pages', 'coloringhub'),
            2 => __('Printable Calendars', 'coloringhub'),
            3 => __('Educational Printables', 'coloringhub'),
            4 => __('Mandala Designs', 'coloringhub')
        );

        $wp_customize->add_setting("featured_card_{$i}_title", array(
            'default'           => $default_titles[$i],
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("featured_card_{$i}_title", array(
            'label'   => sprintf(__('Featured Card %d Title', 'coloringhub'), $i),
            'section' => 'coloringhub_featured_cards',
            'type'    => 'text',
        ));

        // Card Description
        $default_descriptions = array(
            1 => __('Thousands of free coloring pages for kids and adults', 'coloringhub'),
            2 => __('Monthly calendars and planners to print and color', 'coloringhub'),
            3 => __('Educational worksheets and activity sheets', 'coloringhub'),
            4 => __('Beautiful mandala designs for relaxation', 'coloringhub')
        );

        $wp_customize->add_setting("featured_card_{$i}_description", array(
            'default'           => $default_descriptions[$i],
            'sanitize_callback' => 'sanitize_textarea_field',
        ));

        $wp_customize->add_control("featured_card_{$i}_description", array(
            'label'   => sprintf(__('Featured Card %d Description', 'coloringhub'), $i),
            'section' => 'coloringhub_featured_cards',
            'type'    => 'textarea',
        ));

        // Card Link
        $wp_customize->add_setting("featured_card_{$i}_link", array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));

        $wp_customize->add_control("featured_card_{$i}_link", array(
            'label'   => sprintf(__('Featured Card %d Link', 'coloringhub'), $i),
            'section' => 'coloringhub_featured_cards',
            'type'    => 'url',
        ));
    }

    // Sample Coloring Pages Section
    $wp_customize->add_section('coloringhub_sample_pages', array(
        'title'    => __('Sample Coloring Pages', 'coloringhub'),
        'priority' => 32,
    ));

    // Sample Pages for grid (6 items)
    for ($i = 1; $i <= 6; $i++) {
        // Sample Image
        $wp_customize->add_setting("sample_page_{$i}_image", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));

        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "sample_page_{$i}_image", array(
            'label'   => sprintf(__('Sample Page %d Image', 'coloringhub'), $i),
            'section' => 'coloringhub_sample_pages',
        )));

        // Sample Title
        $default_sample_titles = array(
            1 => __('Cute Puppy', 'coloringhub'),
            2 => __('Beautiful Bird', 'coloringhub'),
            3 => __('Magic Unicorn', 'coloringhub'),
            4 => __('Flower Garden', 'coloringhub'),
            5 => __('Ocean Adventure', 'coloringhub'),
            6 => __('Space Explorer', 'coloringhub')
        );

        $wp_customize->add_setting("sample_page_{$i}_title", array(
            'default'           => $default_sample_titles[$i],
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("sample_page_{$i}_title", array(
            'label'   => sprintf(__('Sample Page %d Title', 'coloringhub'), $i),
            'section' => 'coloringhub_sample_pages',
            'type'    => 'text',
        ));

        // Sample Category
        $default_categories = array(
            1 => __('Animals', 'coloringhub'),
            2 => __('Nature', 'coloringhub'),
            3 => __('Fantasy', 'coloringhub'),
            4 => __('Flowers', 'coloringhub'),
            5 => __('Ocean', 'coloringhub'),
            6 => __('Space', 'coloringhub')
        );

        $wp_customize->add_setting("sample_page_{$i}_category", array(
            'default'           => $default_categories[$i],
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control("sample_page_{$i}_category", array(
            'label'   => sprintf(__('Sample Page %d Category', 'coloringhub'), $i),
            'section' => 'coloringhub_sample_pages',
            'type'    => 'text',
        ));

        // Sample Download Link
        $wp_customize->add_setting("sample_page_{$i}_download", array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));

        $wp_customize->add_control("sample_page_{$i}_download", array(
            'label'   => sprintf(__('Sample Page %d Download Link', 'coloringhub'), $i),
            'section' => 'coloringhub_sample_pages',
            'type'    => 'url',
        ));

        // Sample Page Link
        $wp_customize->add_setting("sample_page_{$i}_link", array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ));

        $wp_customize->add_control("sample_page_{$i}_link", array(
            'label'   => sprintf(__('Sample Page %d View Link', 'coloringhub'), $i),
            'section' => 'coloringhub_sample_pages',
            'type'    => 'url',
        ));
    }

    // Popular Tags Section
    $wp_customize->add_section('coloringhub_popular_tags', array(
        'title'    => __('Popular Tags/Categories', 'coloringhub'),
        'priority' => 33,
    ));

    $wp_customize->add_setting('popular_tags_list', array(
        'default'           => 'Mermaid, Mario, Hello Kitty, My Melody, Pok��mon, Barbie, Christmas, Animals, Flowers, Dinosaurs',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('popular_tags_list', array(
        'label'       => __('Popular Tags (comma separated)', 'coloringhub'),
        'description' => __('These tags will be displayed as clickable badges on the homepage.', 'coloringhub'),
        'section'     => 'coloringhub_popular_tags',
        'type'        => 'textarea',
    ));

    // Section Titles
    $wp_customize->add_section('coloringhub_section_titles', array(
        'title'    => __('Section Titles & Content', 'coloringhub'),
        'priority' => 34,
    ));

    $wp_customize->add_setting('featured_cards_section_title', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('featured_cards_section_title', array(
        'label'   => __('Featured Cards Section Title (optional)', 'coloringhub'),
        'section' => 'coloringhub_section_titles',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('sample_pages_section_title', array(
        'default'           => __('Free Coloring Pages', 'coloringhub'),
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('sample_pages_section_title', array(
        'label'   => __('Sample Pages Section Title', 'coloringhub'),
        'section' => 'coloringhub_section_titles',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('sample_pages_section_subtitle', array(
        'default'           => __('Hey, creative kids! Get ready to step into ColoringHub.com, the coolest corner on the internet for free coloring pages!', 'coloringhub'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('sample_pages_section_subtitle', array(
        'label'   => __('Sample Pages Section Subtitle', 'coloringhub'),
        'section' => 'coloringhub_section_titles',
        'type'    => 'textarea',
    ));

    // SEO Settings
    $wp_customize->add_section('coloringhub_seo', array(
        'title'    => __('SEO Settings', 'coloringhub'),
        'priority' => 32,
    ));

    $wp_customize->add_setting('site_keywords', array(
        'default'           => 'free printable coloring pages, dibujos para colorear, Hello Kitty coloring sheets, Elmo pages, mandala para colorear PDF',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('site_keywords', array(
        'label'       => __('Site Keywords (comma separated)', 'coloringhub'),
        'description' => __('These keywords will be displayed as popular tags on the homepage.', 'coloringhub'),
        'section'     => 'coloringhub_seo',
        'type'        => 'textarea',
    ));

    // Social Media Settings
    $wp_customize->add_section('coloringhub_social', array(
        'title'    => __('Social Media', 'coloringhub'),
        'priority' => 33,
    ));

    $social_networks = array(
        'facebook' => 'Facebook',
        'twitter' => 'Twitter',
        'instagram' => 'Instagram',
        'pinterest' => 'Pinterest',
        'youtube' => 'YouTube',
    );

    foreach ($social_networks as $network => $label) {
        $wp_customize->add_setting("social_{$network}", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));

        $wp_customize->add_control("social_{$network}", array(
            'label'   => sprintf(__('%s URL', 'coloringhub'), $label),
            'section' => 'coloringhub_social',
            'type'    => 'url',
        ));
    }
}
add_action('customize_register', 'coloringhub_customize_register');

/**
 * Custom excerpt length
 */
function coloringhub_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'coloringhub_excerpt_length');

/**
 * Custom excerpt more
 */
function coloringhub_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'coloringhub_excerpt_more');

/**
 * Custom post navigation
 */
function coloringhub_post_navigation() {
    the_posts_navigation(array(
        'prev_text' => __('← Older Posts', 'coloringhub'),
        'next_text' => __('Newer Posts →', 'coloringhub'),
    ));
}

/**
 * Fallback menu for primary navigation
 */
function coloringhub_fallback_menu() {
    echo '<ul id="primary-menu" class="menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'coloringhub') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/printables')) . '">' . esc_html__('Printables', 'coloringhub') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/coloring-pages')) . '">' . esc_html__('Coloring Pages', 'coloringhub') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/about')) . '">' . esc_html__('About', 'coloringhub') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/contact')) . '">' . esc_html__('Contact', 'coloringhub') . '</a></li>';
    echo '</ul>';
}

/**
 * Add custom classes to body
 */
function coloringhub_body_classes($classes) {
    // Add class for mobile menu state
    $classes[] = 'coloringhub-theme';
    
    // Add class if no sidebar
    if (!is_active_sidebar('sidebar-1')) {
        $classes[] = 'no-sidebar';
    }
    
    return $classes;
}
add_filter('body_class', 'coloringhub_body_classes');

/**
 * Enhanced image sizes for theme
 */
function coloringhub_image_size_names_choose($sizes) {
    return array_merge($sizes, array(
        'coloringhub-hero' => __('Hero Size (1200×600)', 'coloringhub'),
        'coloringhub-featured' => __('Featured Size (800×600)', 'coloringhub'),
        'coloringhub-card' => __('Card Size (400×300)', 'coloringhub'),
        'coloringhub-thumbnail' => __('Small Thumbnail (150×150)', 'coloringhub'),
    ));
}
add_filter('image_size_names_choose', 'coloringhub_image_size_names_choose');

/**
 * Get download link for file blocks
 */
function coloringhub_get_download_link($content) {
    // Check if content contains file blocks
    if (has_block('core/file', $content)) {
        $blocks = parse_blocks($content);
        foreach ($blocks as $block) {
            if ($block['blockName'] === 'core/file' && isset($block['attrs']['href'])) {
                return $block['attrs']['href'];
            }
        }
    }
    return false;
}

/**
 * Add theme support for Gutenberg
 */
function coloringhub_gutenberg_support() {
    // Add support for editor color palette
    add_theme_support('editor-color-palette', array(
        array(
            'name'  => __('Primary Purple', 'coloringhub'),
            'slug'  => 'primary-purple',
            'color' => '#8b5cf6',
        ),
        array(
            'name'  => __('Accent Pink', 'coloringhub'),
            'slug'  => 'accent-pink',
            'color' => '#ec4899',
        ),
        array(
            'name'  => __('Dark Gray', 'coloringhub'),
            'slug'  => 'dark-gray',
            'color' => '#1f2937',
        ),
        array(
            'name'  => __('Light Gray', 'coloringhub'),
            'slug'  => 'light-gray',
            'color' => '#6b7280',
        ),
        array(
            'name'  => __('White', 'coloringhub'),
            'slug'  => 'white',
            'color' => '#ffffff',
        ),
    ));

    // Disable custom colors
    add_theme_support('disable-custom-colors');

    // Add gradient support
    add_theme_support('editor-gradient-presets', array(
        array(
            'name'     => __('Purple to Pink', 'coloringhub'),
            'gradient' => 'linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%)',
            'slug'     => 'purple-to-pink',
        ),
    ));
}
add_action('after_setup_theme', 'coloringhub_gutenberg_support');

/**
 * Optimize images on upload
 */
function coloringhub_optimize_images($metadata, $attachment_id) {
    if (!isset($metadata['sizes'])) {
        return $metadata;
    }

    // Add loading="lazy" to images by default
    add_filter('wp_get_attachment_image_attributes', function($attr) {
        $attr['loading'] = 'lazy';
        return $attr;
    });

    return $metadata;
}
add_filter('wp_generate_attachment_metadata', 'coloringhub_optimize_images', 10, 2);

/**
 * Security enhancements
 */
function coloringhub_security_headers() {
    // Remove WordPress version from RSS feeds
    add_filter('the_generator', '__return_empty_string');
    
    // Remove WordPress version from scripts and styles
    add_filter('style_loader_src', 'coloringhub_remove_version_strings');
    add_filter('script_loader_src', 'coloringhub_remove_version_strings');
}

function coloringhub_remove_version_strings($src) {
    if (strpos($src, 'ver=')) {
        $src = remove_query_arg('ver', $src);
    }
    return $src;
}

add_action('init', 'coloringhub_security_headers');

/**
 * Performance optimizations
 */
function coloringhub_performance_optimizations() {
    // Remove emoji scripts if not needed
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    
    // Remove shortlink
    remove_action('wp_head', 'wp_shortlink_wp_head');
    
    // Remove feed links if not needed
    // remove_action('wp_head', 'feed_links', 2);
    // remove_action('wp_head', 'feed_links_extra', 3);
}
add_action('init', 'coloringhub_performance_optimizations');

/**
 * Add custom CSS for theme options
 */
function coloringhub_custom_css() {
    $hero_bg = get_theme_mod('hero_background_image');

    if ($hero_bg) {
        echo '<style type="text/css">';
        echo '.hero-section { background-image: linear-gradient(rgba(255,255,255,0.8), rgba(255,255,255,0.8)), url(' . esc_url($hero_bg) . '); background-size: cover; background-position: center; }';
        echo '</style>';
    }
}
add_action('wp_head', 'coloringhub_custom_css');

/**
 * Include additional functionality files
 */
require_once get_template_directory() . '/inc/admin-dashboard.php';
require_once get_template_directory() . '/inc/ajax-handlers.php';

/**
 * Add custom URL rewrite rules for /printables/ and /coloringpages/ structure
 */
function coloringhub_add_rewrite_rules() {
    // Add rewrite rule for /printables/slug
    add_rewrite_rule(
        '^printables/([^/]+)/?$',
        'index.php?coloringhub_printable=$matches[1]',
        'top'
    );

    // Add rewrite rule for /coloringpages/slug
    add_rewrite_rule(
        '^coloringpages/([^/]+)/?$',
        'index.php?coloringhub_coloring_page=$matches[1]',
        'top'
    );
}
add_action('init', 'coloringhub_add_rewrite_rules');

/**
 * Add query vars for custom posts
 */
function coloringhub_add_query_vars($vars) {
    $vars[] = 'coloringhub_printable';
    $vars[] = 'coloringhub_coloring_page';
    return $vars;
}
add_filter('query_vars', 'coloringhub_add_query_vars');

/**
 * Template redirect for custom URLs
 */
function coloringhub_template_redirect() {
    global $wp_query;

    // Handle /coloringpages/slug URLs
    if (get_query_var('coloringhub_coloring_page')) {
        $slug = get_query_var('coloringhub_coloring_page');
        $post = get_page_by_path($slug, OBJECT, 'coloring_page');
        $template_file = '/single-coloring_page.php';

        if ($post && $post->post_status === 'publish') {
            coloringhub_setup_single_post_query($wp_query, $post, $template_file);
            exit;
        } else {
            coloringhub_show_404();
            exit;
        }
    }

    // Handle /printables/slug URLs
    if (get_query_var('coloringhub_printable')) {
        $slug = get_query_var('coloringhub_printable');
        $post = get_page_by_path($slug, OBJECT, 'printable');
        $template_file = '/single-printable.php';

        if ($post && $post->post_status === 'publish') {
            coloringhub_setup_single_post_query($wp_query, $post, $template_file);
            exit;
        } else {
            coloringhub_show_404();
            exit;
        }
    }
}

/**
 * Helper function to set up the query for single posts
 */
function coloringhub_setup_single_post_query($wp_query, $post, $template_file) {
    // Set up the query
    $wp_query->is_single = true;
    $wp_query->is_singular = true;
    $wp_query->is_home = false;
    $wp_query->is_page = false;
    $wp_query->is_archive = false;
    $wp_query->queried_object = $post;
    $wp_query->queried_object_id = $post->ID;
    $wp_query->post = $post;
    $wp_query->posts = array($post);
    $wp_query->post_count = 1;
    $wp_query->found_posts = 1;
    $wp_query->max_num_pages = 1;

    // Include the appropriate single template
    include(get_template_directory() . $template_file);
}

/**
 * Helper function to show 404 page
 */
function coloringhub_show_404() {
    global $wp_query;
    $wp_query->set_404();
    status_header(404);
    include(get_template_directory() . '/404.php');
}
add_action('template_redirect', 'coloringhub_template_redirect');

/**
 * Flush rewrite rules on theme activation
 */
function coloringhub_flush_rewrite_rules() {
    coloringhub_add_rewrite_rules();
    flush_rewrite_rules();
}
add_action('after_setup_theme', 'coloringhub_flush_rewrite_rules');

/**
 * Admin enhancements
 */
function coloringhub_admin_init() {
    // Register custom post type for coloring pages
    register_post_type('coloring_page', array(
        'labels' => array(
            'name' => __('Coloring Pages', 'coloringhub'),
            'singular_name' => __('Coloring Page', 'coloringhub'),
            'add_new' => __('Add New', 'coloringhub'),
            'add_new_item' => __('Add New Coloring Page', 'coloringhub'),
            'edit_item' => __('Edit Coloring Page', 'coloringhub'),
            'new_item' => __('New Coloring Page', 'coloringhub'),
            'view_item' => __('View Coloring Page', 'coloringhub'),
            'search_items' => __('Search Coloring Pages', 'coloringhub'),
            'not_found' => __('No coloring pages found', 'coloringhub'),
            'not_found_in_trash' => __('No coloring pages found in trash', 'coloringhub'),
            'all_items' => __('All Coloring Pages', 'coloringhub'),
            'archives' => __('Coloring Page Archives', 'coloringhub'),
            'insert_into_item' => __('Insert into coloring page', 'coloringhub'),
            'uploaded_to_this_item' => __('Uploaded to this coloring page', 'coloringhub'),
            'filter_items_list' => __('Filter coloring pages list', 'coloringhub'),
            'items_list_navigation' => __('Coloring pages list navigation', 'coloringhub'),
            'items_list' => __('Coloring pages list', 'coloringhub'),
        ),
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'coloring-page'),
        'capability_type' => 'post',
        'has_archive' => true,
        'hierarchical' => false,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-art',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'comments', 'custom-fields'),
        'show_in_rest' => true,
    ));

    // Register custom post type for printables
    register_post_type('printable', array(
        'labels' => array(
            'name' => __('Printables', 'coloringhub'),
            'singular_name' => __('Printable', 'coloringhub'),
            'add_new' => __('Add New', 'coloringhub'),
            'add_new_item' => __('Add New Printable', 'coloringhub'),
            'edit_item' => __('Edit Printable', 'coloringhub'),
            'new_item' => __('New Printable', 'coloringhub'),
            'view_item' => __('View Printable', 'coloringhub'),
            'search_items' => __('Search Printables', 'coloringhub'),
            'not_found' => __('No printables found', 'coloringhub'),
            'not_found_in_trash' => __('No printables found in trash', 'coloringhub'),
            'all_items' => __('All Printables', 'coloringhub'),
            'archives' => __('Printable Archives', 'coloringhub'),
            'insert_into_item' => __('Insert into printable', 'coloringhub'),
            'uploaded_to_this_item' => __('Uploaded to this printable', 'coloringhub'),
            'filter_items_list' => __('Filter printables list', 'coloringhub'),
            'items_list_navigation' => __('Printables list navigation', 'coloringhub'),
            'items_list' => __('Printables list', 'coloringhub'),
        ),
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'printable'),
        'capability_type' => 'post',
        'has_archive' => true,
        'hierarchical' => false,
        'menu_position' => 6,
        'menu_icon' => 'dashicons-admin-page',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'comments', 'custom-fields'),
        'show_in_rest' => true,
    ));

    // Register taxonomies for coloring pages
    register_taxonomy('coloring_category', 'coloring_page', array(
        'labels' => array(
            'name' => __('Categories', 'coloringhub'),
            'singular_name' => __('Category', 'coloringhub'),
            'search_items' => __('Search Categories', 'coloringhub'),
            'all_items' => __('All Categories', 'coloringhub'),
            'parent_item' => __('Parent Category', 'coloringhub'),
            'parent_item_colon' => __('Parent Category:', 'coloringhub'),
            'edit_item' => __('Edit Category', 'coloringhub'),
            'update_item' => __('Update Category', 'coloringhub'),
            'add_new_item' => __('Add New Category', 'coloringhub'),
            'new_item_name' => __('New Category Name', 'coloringhub'),
            'menu_name' => __('Categories', 'coloringhub'),
        ),
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'coloring-category'),
        'show_in_rest' => true,
    ));

    register_taxonomy('coloring_tag', 'coloring_page', array(
        'labels' => array(
            'name' => __('Tags', 'coloringhub'),
            'singular_name' => __('Tag', 'coloringhub'),
            'search_items' => __('Search Tags', 'coloringhub'),
            'popular_items' => __('Popular Tags', 'coloringhub'),
            'all_items' => __('All Tags', 'coloringhub'),
            'edit_item' => __('Edit Tag', 'coloringhub'),
            'update_item' => __('Update Tag', 'coloringhub'),
            'add_new_item' => __('Add New Tag', 'coloringhub'),
            'new_item_name' => __('New Tag Name', 'coloringhub'),
            'separate_items_with_commas' => __('Separate tags with commas', 'coloringhub'),
            'add_or_remove_items' => __('Add or remove tags', 'coloringhub'),
            'choose_from_most_used' => __('Choose from the most used tags', 'coloringhub'),
            'menu_name' => __('Tags', 'coloringhub'),
        ),
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'coloring-tag'),
        'show_in_rest' => true,
    ));

    // Register taxonomies for printables
    register_taxonomy('printable_category', 'printable', array(
        'labels' => array(
            'name' => __('Categories', 'coloringhub'),
            'singular_name' => __('Category', 'coloringhub'),
            'search_items' => __('Search Categories', 'coloringhub'),
            'all_items' => __('All Categories', 'coloringhub'),
            'parent_item' => __('Parent Category', 'coloringhub'),
            'parent_item_colon' => __('Parent Category:', 'coloringhub'),
            'edit_item' => __('Edit Category', 'coloringhub'),
            'update_item' => __('Update Category', 'coloringhub'),
            'add_new_item' => __('Add New Category', 'coloringhub'),
            'new_item_name' => __('New Category Name', 'coloringhub'),
            'menu_name' => __('Categories', 'coloringhub'),
        ),
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'printable-category'),
        'show_in_rest' => true,
    ));

    register_taxonomy('printable_tag', 'printable', array(
        'labels' => array(
            'name' => __('Tags', 'coloringhub'),
            'singular_name' => __('Tag', 'coloringhub'),
            'search_items' => __('Search Tags', 'coloringhub'),
            'popular_items' => __('Popular Tags', 'coloringhub'),
            'all_items' => __('All Tags', 'coloringhub'),
            'edit_item' => __('Edit Tag', 'coloringhub'),
            'update_item' => __('Update Tag', 'coloringhub'),
            'add_new_item' => __('Add New Tag', 'coloringhub'),
            'new_item_name' => __('New Tag Name', 'coloringhub'),
            'separate_items_with_commas' => __('Separate tags with commas', 'coloringhub'),
            'add_or_remove_items' => __('Add or remove tags', 'coloringhub'),
            'choose_from_most_used' => __('Choose from the most used tags', 'coloringhub'),
            'menu_name' => __('Tags', 'coloringhub'),
        ),
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'printable-tag'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'coloringhub_admin_init');

/**
 * Helper function to get download count
 */
function coloringhub_get_download_count($post_id) {
    $count = get_post_meta($post_id, 'download_count', true);
    return $count ? intval($count) : 0;
}

/**
 * Helper function to get field value (compatibility function)
 */
function coloringhub_get_field($field_name, $post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    return get_post_meta($post_id, $field_name, true);
}

/**
 * Add meta boxes for coloring pages and printables
 */
function coloringhub_add_meta_boxes() {
    add_meta_box(
        'coloring_page_details',
        __('Coloring Page Details', 'coloringhub'),
        'coloringhub_meta_box_callback',
        'coloring_page',
        'normal',
        'high'
    );

    add_meta_box(
        'printable_details',
        __('Printable Details', 'coloringhub'),
        'coloringhub_printable_meta_box_callback',
        'printable',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'coloringhub_add_meta_boxes');

/**
 * Meta box callback function
 */
function coloringhub_meta_box_callback($post) {
    // Add nonce for security
    wp_nonce_field('coloringhub_meta_box', 'coloringhub_meta_box_nonce');

    // Get current values
    $difficulty_level = get_post_meta($post->ID, 'difficulty_level', true);
    $pdf_download = get_post_meta($post->ID, 'pdf_download', true);
    $download_count = get_post_meta($post->ID, 'download_count', true);
    ?>

    <table class="form-table">
        <tr>
            <th scope="row">
                <label for="difficulty_level"><?php _e('Difficulty Level', 'coloringhub'); ?></label>
            </th>
            <td>
                <select name="difficulty_level" id="difficulty_level">
                    <option value=""><?php _e('Select Difficulty', 'coloringhub'); ?></option>
                    <option value="easy" <?php selected($difficulty_level, 'easy'); ?>><?php _e('Easy', 'coloringhub'); ?></option>
                    <option value="medium" <?php selected($difficulty_level, 'medium'); ?>><?php _e('Medium', 'coloringhub'); ?></option>
                    <option value="hard" <?php selected($difficulty_level, 'hard'); ?>><?php _e('Hard', 'coloringhub'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="pdf_download"><?php _e('PDF Download URL', 'coloringhub'); ?></label>
            </th>
            <td>
                <input type="url" name="pdf_download" id="pdf_download" value="<?php echo esc_attr($pdf_download); ?>" class="regular-text" />
                <p class="description"><?php _e('Enter the URL to the PDF file for download.', 'coloringhub'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="download_count"><?php _e('Download Count', 'coloringhub'); ?></label>
            </th>
            <td>
                <input type="number" name="download_count" id="download_count" value="<?php echo esc_attr($download_count); ?>" class="small-text" min="0" />
                <p class="description"><?php _e('Number of downloads for this coloring page.', 'coloringhub'); ?></p>
            </td>
        </tr>
    </table>

    <?php
}

/**
 * Printable meta box callback function
 */
function coloringhub_printable_meta_box_callback($post) {
    // Add nonce for security
    wp_nonce_field('coloringhub_printable_meta_box', 'coloringhub_printable_meta_box_nonce');

    // Get current values
    $printable_type = get_post_meta($post->ID, 'printable_type', true);
    $pdf_download = get_post_meta($post->ID, 'pdf_download', true);
    $download_count = get_post_meta($post->ID, 'download_count', true);
    $difficulty_level = get_post_meta($post->ID, 'difficulty_level', true);
    ?>

    <table class="form-table">
        <tr>
            <th scope="row">
                <label for="printable_type"><?php _e('Printable Type', 'coloringhub'); ?></label>
            </th>
            <td>
                <select name="printable_type" id="printable_type">
                    <option value=""><?php _e('Select Type', 'coloringhub'); ?></option>
                    <option value="worksheet" <?php selected($printable_type, 'worksheet'); ?>><?php _e('Worksheet', 'coloringhub'); ?></option>
                    <option value="template" <?php selected($printable_type, 'template'); ?>><?php _e('Template', 'coloringhub'); ?></option>
                    <option value="planner" <?php selected($printable_type, 'planner'); ?>><?php _e('Planner', 'coloringhub'); ?></option>
                    <option value="card" <?php selected($printable_type, 'card'); ?>><?php _e('Card', 'coloringhub'); ?></option>
                    <option value="craft" <?php selected($printable_type, 'craft'); ?>><?php _e('Craft', 'coloringhub'); ?></option>
                    <option value="educational" <?php selected($printable_type, 'educational'); ?>><?php _e('Educational', 'coloringhub'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="difficulty_level"><?php _e('Difficulty Level', 'coloringhub'); ?></label>
            </th>
            <td>
                <select name="difficulty_level" id="difficulty_level">
                    <option value=""><?php _e('Select Difficulty', 'coloringhub'); ?></option>
                    <option value="easy" <?php selected($difficulty_level, 'easy'); ?>><?php _e('Easy', 'coloringhub'); ?></option>
                    <option value="medium" <?php selected($difficulty_level, 'medium'); ?>><?php _e('Medium', 'coloringhub'); ?></option>
                    <option value="hard" <?php selected($difficulty_level, 'hard'); ?>><?php _e('Hard', 'coloringhub'); ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="pdf_download"><?php _e('PDF Download URL', 'coloringhub'); ?></label>
            </th>
            <td>
                <input type="url" name="pdf_download" id="pdf_download" value="<?php echo esc_attr($pdf_download); ?>" class="regular-text" />
                <p class="description"><?php _e('Enter the URL to the PDF file for download.', 'coloringhub'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="download_count"><?php _e('Download Count', 'coloringhub'); ?></label>
            </th>
            <td>
                <input type="number" name="download_count" id="download_count" value="<?php echo esc_attr($download_count); ?>" class="small-text" min="0" />
                <p class="description"><?php _e('Number of downloads for this printable.', 'coloringhub'); ?></p>
            </td>
        </tr>
    </table>

    <?php
}

/**
 * Save meta box data
 */
function coloringhub_save_meta_box($post_id) {
    // Check if nonce is valid for coloring pages
    if (isset($_POST['coloringhub_meta_box_nonce']) && wp_verify_nonce($_POST['coloringhub_meta_box_nonce'], 'coloringhub_meta_box')) {
        $is_coloring_page = true;
    }
    // Check if nonce is valid for printables
    elseif (isset($_POST['coloringhub_printable_meta_box_nonce']) && wp_verify_nonce($_POST['coloringhub_printable_meta_box_nonce'], 'coloringhub_printable_meta_box')) {
        $is_printable = true;
    } else {
        return;
    }

    // Check if user has permission to edit the post
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Check if not an autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Save common fields
    if (isset($_POST['difficulty_level'])) {
        update_post_meta($post_id, 'difficulty_level', sanitize_text_field($_POST['difficulty_level']));
    }

    if (isset($_POST['pdf_download'])) {
        update_post_meta($post_id, 'pdf_download', esc_url_raw($_POST['pdf_download']));
    }

    if (isset($_POST['download_count'])) {
        update_post_meta($post_id, 'download_count', intval($_POST['download_count']));
    }

    // Save printable-specific fields
    if (isset($is_printable) && isset($_POST['printable_type'])) {
        update_post_meta($post_id, 'printable_type', sanitize_text_field($_POST['printable_type']));
    }
}
add_action('save_post', 'coloringhub_save_meta_box');
