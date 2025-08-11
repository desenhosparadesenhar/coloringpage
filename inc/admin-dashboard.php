<?php
/**
 * Admin Dashboard Enhancements for ColoringHub
 *
 * @package ColoringHub
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Add custom admin menu for Coloring Pages management
 */
function coloringhub_add_admin_menu() {
    // Add main menu page
    add_menu_page(
        __('Coloring Hub', 'coloringhub'),
        __('Coloring Hub', 'coloringhub'),
        'manage_options',
        'coloringhub-dashboard',
        'coloringhub_dashboard_page',
        'dashicons-art',
        25
    );

    // Add submenu pages
    add_submenu_page(
        'coloringhub-dashboard',
        __('Dashboard', 'coloringhub'),
        __('Dashboard', 'coloringhub'),
        'manage_options',
        'coloringhub-dashboard',
        'coloringhub_dashboard_page'
    );

    add_submenu_page(
        'coloringhub-dashboard',
        __('Grid Layout', 'coloringhub'),
        __('Grid Layout', 'coloringhub'),
        'manage_options',
        'coloringhub-grid-layout',
        'coloringhub_grid_layout_page'
    );

    add_submenu_page(
        'coloringhub-dashboard',
        __('Analytics', 'coloringhub'),
        __('Analytics', 'coloringhub'),
        'manage_options',
        'coloringhub-analytics',
        'coloringhub_analytics_page'
    );

    add_submenu_page(
        'coloringhub-dashboard',
        __('PDF URLs', 'coloringhub'),
        __('PDF URLs', 'coloringhub'),
        'manage_options',
        'coloringhub-pdf-urls',
        'coloringhub_pdf_urls_page'
    );

    add_submenu_page(
        'coloringhub-dashboard',
        __('Settings', 'coloringhub'),
        __('Settings', 'coloringhub'),
        'manage_options',
        'coloringhub-settings',
        'coloringhub_settings_page'
    );
}
add_action('admin_menu', 'coloringhub_add_admin_menu');

/**
 * Main Dashboard Page
 */
function coloringhub_dashboard_page() {
    // Get statistics
    $total_coloring_pages = wp_count_posts('coloring_page')->publish;
    $total_printables = wp_count_posts('printable')->publish;
    $total_downloads = coloringhub_get_total_downloads();
    $recent_pages = coloringhub_get_recent_coloring_pages(3);
    $recent_printables = coloringhub_get_recent_printables(3);
    $popular_pages = coloringhub_get_popular_coloring_pages(3);
    $popular_printables = coloringhub_get_popular_printables(3);
    ?>

    <div class="wrap coloringhub-admin">
        <h1><?php _e('ColoringHub Dashboard', 'coloringhub'); ?></h1>

        <!-- Statistics Cards -->
        <div class="coloringhub-stats-grid">
            <div class="coloringhub-stat-card">
                <div class="stat-icon">🎨</div>
                <div class="stat-content">
                    <h3><?php echo number_format($total_coloring_pages); ?></h3>
                    <p><?php _e('Coloring Pages', 'coloringhub'); ?></p>
                </div>
            </div>

            <div class="coloringhub-stat-card">
                <div class="stat-icon">📄</div>
                <div class="stat-content">
                    <h3><?php echo number_format($total_printables); ?></h3>
                    <p><?php _e('Printables', 'coloringhub'); ?></p>
                </div>
            </div>

            <div class="coloringhub-stat-card">
                <div class="stat-icon">📥</div>
                <div class="stat-content">
                    <h3><?php echo number_format($total_downloads); ?></h3>
                    <p><?php _e('Total Downloads', 'coloringhub'); ?></p>
                </div>
            </div>

            <div class="coloringhub-stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <h3><?php echo number_format(coloringhub_get_total_views()); ?></h3>
                    <p><?php _e('Total Views', 'coloringhub'); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Recent and Popular Pages -->
        <div class="coloringhub-content-grid">
            <!-- Recent Pages -->
            <div class="coloringhub-widget">
                <h2><?php _e('Recent Coloring Pages', 'coloringhub'); ?></h2>
                <div class="coloringhub-pages-list">
                    <?php if ($recent_pages) : ?>
                        <?php foreach ($recent_pages as $page) : ?>
                            <div class="coloringhub-page-item">
                                <div class="page-thumbnail">
                                    <?php if (has_post_thumbnail($page->ID)) : ?>
                                        <?php echo get_the_post_thumbnail($page->ID, array(50, 50)); ?>
                                    <?php else : ?>
                                        <div class="placeholder-thumbnail">🎨</div>
                                    <?php endif; ?>
                                </div>
                                <div class="page-details">
                                    <h4><a href="<?php echo get_edit_post_link($page->ID); ?>"><?php echo esc_html($page->post_title); ?></a></h4>
                                    <p><?php echo esc_html(get_the_date('M j, Y', $page->ID)); ?></p>
                                </div>
                                <div class="page-stats">
                                    <span><?php echo number_format(coloringhub_get_download_count($page->ID)); ?> downloads</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p><?php _e('No coloring pages found.', 'coloringhub'); ?></p>
                    <?php endif; ?>
                </div>
                <p><a href="<?php echo admin_url('edit.php?post_type=coloring_page'); ?>" class="button"><?php _e('View All Pages', 'coloringhub'); ?></a></p>
            </div>
            
            <!-- Popular Pages -->
            <div class="coloringhub-widget">
                <h2><?php _e('Most Popular Pages', 'coloringhub'); ?></h2>
                <div class="coloringhub-pages-list">
                    <?php if ($popular_pages) : ?>
                        <?php foreach ($popular_pages as $page) : ?>
                            <div class="coloringhub-page-item">
                                <div class="page-thumbnail">
                                    <?php if (has_post_thumbnail($page->ID)) : ?>
                                        <?php echo get_the_post_thumbnail($page->ID, array(50, 50)); ?>
                                    <?php else : ?>
                                        <div class="placeholder-thumbnail">🎨</div>
                                    <?php endif; ?>
                                </div>
                                <div class="page-details">
                                    <h4><a href="<?php echo get_edit_post_link($page->ID); ?>"><?php echo esc_html($page->post_title); ?></a></h4>
                                    <p><?php echo esc_html(get_the_date('M j, Y', $page->ID)); ?></p>
                                </div>
                                <div class="page-stats">
                                    <span><?php echo number_format(coloringhub_get_download_count($page->ID)); ?> downloads</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p><?php _e('No popular pages yet.', 'coloringhub'); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="coloringhub-quick-actions">
            <h2><?php _e('Quick Actions', 'coloringhub'); ?></h2>
            <div class="action-buttons">
                <a href="<?php echo admin_url('post-new.php?post_type=coloring_page'); ?>" class="button button-primary"><?php _e('Add New Coloring Page', 'coloringhub'); ?></a>
                <a href="<?php echo admin_url('post-new.php?post_type=printable'); ?>" class="button button-primary"><?php _e('Add New Printable', 'coloringhub'); ?></a>
                <a href="<?php echo admin_url('admin.php?page=coloringhub-pdf-urls'); ?>" class="button button-secondary" style="background: #8b5cf6; color: white; border-color: #8b5cf6;"><?php _e('Manage PDF URLs', 'coloringhub'); ?></a>
                <a href="<?php echo admin_url('admin.php?page=coloringhub-grid-layout'); ?>" class="button"><?php _e('Manage Grid Layout', 'coloringhub'); ?></a>
                <a href="<?php echo admin_url('edit-tags.php?taxonomy=coloring_category&post_type=coloring_page'); ?>" class="button"><?php _e('Manage Categories', 'coloringhub'); ?></a>
                <a href="<?php echo admin_url('admin.php?page=coloringhub-analytics'); ?>" class="button"><?php _e('View Analytics', 'coloringhub'); ?></a>
            </div>
        </div>
    </div>
    
    <?php
}

/**
 * Grid Layout Management Page
 */
function coloringhub_grid_layout_page() {
    if (isset($_POST['submit']) && wp_verify_nonce($_POST['coloringhub_grid_nonce'], 'coloringhub_grid_layout')) {
        // Save grid layout settings
        update_option('coloringhub_grid_layout', sanitize_text_field($_POST['grid_layout']));
        update_option('coloringhub_posts_per_page', intval($_POST['posts_per_page']));
        update_option('coloringhub_featured_posts', array_map('intval', $_POST['featured_posts'] ?? []));
        
        echo '<div class="notice notice-success"><p>' . __('Grid layout settings saved!', 'coloringhub') . '</p></div>';
    }
    
    $current_layout = get_option('coloringhub_grid_layout', 'grid-3');
    $posts_per_page = get_option('coloringhub_posts_per_page', 12);
    $featured_posts = get_option('coloringhub_featured_posts', []);
    $all_pages = get_posts(array('post_type' => 'coloring_page', 'numberposts' => 50, 'post_status' => 'publish'));
    ?>
    
    <div class="wrap coloringhub-admin">
        <h1><?php _e('Grid Layout Management', 'coloringhub'); ?></h1>
        
        <form method="post" action="">
            <?php wp_nonce_field('coloringhub_grid_layout', 'coloringhub_grid_nonce'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><?php _e('Grid Layout', 'coloringhub'); ?></th>
                    <td>
                        <select name="grid_layout">
                            <option value="grid-2" <?php selected($current_layout, 'grid-2'); ?>><?php _e('2 Columns', 'coloringhub'); ?></option>
                            <option value="grid-3" <?php selected($current_layout, 'grid-3'); ?>><?php _e('3 Columns', 'coloringhub'); ?></option>
                            <option value="grid-4" <?php selected($current_layout, 'grid-4'); ?>><?php _e('4 Columns', 'coloringhub'); ?></option>
                            <option value="masonry" <?php selected($current_layout, 'masonry'); ?>><?php _e('Masonry Layout', 'coloringhub'); ?></option>
                        </select>
                        <p class="description"><?php _e('Choose how coloring pages are displayed in the grid.', 'coloringhub'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Posts Per Page', 'coloringhub'); ?></th>
                    <td>
                        <input type="number" name="posts_per_page" value="<?php echo esc_attr($posts_per_page); ?>" min="6" max="50" />
                        <p class="description"><?php _e('Number of coloring pages to show per page.', 'coloringhub'); ?></p>
                    </td>
                </tr>
            </table>
            
            <h2><?php _e('Featured Coloring Pages', 'coloringhub'); ?></h2>
            <p><?php _e('Select up to 6 coloring pages to feature prominently on the homepage.', 'coloringhub'); ?></p>
            
            <div class="coloringhub-featured-grid">
                <?php foreach ($all_pages as $page) : ?>
                    <label class="coloringhub-featured-item">
                        <input type="checkbox" name="featured_posts[]" value="<?php echo $page->ID; ?>" 
                               <?php checked(in_array($page->ID, $featured_posts)); ?> />
                        <div class="featured-thumbnail">
                            <?php if (has_post_thumbnail($page->ID)) : ?>
                                <?php echo get_the_post_thumbnail($page->ID, array(100, 100)); ?>
                            <?php else : ?>
                                <div class="placeholder-thumbnail">🎨</div>
                            <?php endif; ?>
                        </div>
                        <span class="featured-title"><?php echo esc_html($page->post_title); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
            
            <?php submit_button(__('Save Grid Layout', 'coloringhub')); ?>
        </form>
        
        <!-- Preview Section -->
        <div class="coloringhub-preview-section">
            <h2><?php _e('Layout Preview', 'coloringhub'); ?></h2>
            <div class="grid-preview <?php echo esc_attr($current_layout); ?>">
                <?php for ($i = 1; $i <= 6; $i++) : ?>
                    <div class="preview-card">
                        <div class="preview-image"></div>
                        <div class="preview-content">
                            <h4><?php printf(__('Sample Page %d', 'coloringhub'), $i); ?></h4>
                            <p><?php _e('Sample description text', 'coloringhub'); ?></p>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
    
    <?php
}

/**
 * Analytics Page
 */
function coloringhub_analytics_page() {
    $period = isset($_GET['period']) ? sanitize_text_field($_GET['period']) : '30';
    $analytics_data = coloringhub_get_analytics_data($period);
    ?>
    
    <div class="wrap coloringhub-admin">
        <h1><?php _e('Analytics', 'coloringhub'); ?></h1>
        
        <!-- Period Selector -->
        <div class="coloringhub-period-selector">
            <a href="?page=coloringhub-analytics&period=7" class="button <?php echo $period === '7' ? 'button-primary' : ''; ?>">
                <?php _e('Last 7 Days', 'coloringhub'); ?>
            </a>
            <a href="?page=coloringhub-analytics&period=30" class="button <?php echo $period === '30' ? 'button-primary' : ''; ?>">
                <?php _e('Last 30 Days', 'coloringhub'); ?>
            </a>
            <a href="?page=coloringhub-analytics&period=90" class="button <?php echo $period === '90' ? 'button-primary' : ''; ?>">
                <?php _e('Last 90 Days', 'coloringhub'); ?>
            </a>
        </div>
        
        <!-- Analytics Cards -->
        <div class="coloringhub-analytics-grid">
            <div class="analytics-card">
                <h3><?php _e('Downloads', 'coloringhub'); ?></h3>
                <div class="metric-value"><?php echo number_format($analytics_data['downloads']); ?></div>
                <div class="metric-change"><?php echo coloringhub_format_change($analytics_data['downloads_change']); ?></div>
            </div>
            
            <div class="analytics-card">
                <h3><?php _e('Views', 'coloringhub'); ?></h3>
                <div class="metric-value"><?php echo number_format($analytics_data['views']); ?></div>
                <div class="metric-change"><?php echo coloringhub_format_change($analytics_data['views_change']); ?></div>
            </div>
            
            <div class="analytics-card">
                <h3><?php _e('Popular Categories', 'coloringhub'); ?></h3>
                <div class="popular-categories">
                    <?php foreach ($analytics_data['popular_categories'] as $category) : ?>
                        <div class="category-item">
                            <span class="category-name"><?php echo esc_html($category->name); ?></span>
                            <span class="category-count"><?php echo number_format($category->count); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="analytics-card">
                <h3><?php _e('Top Downloads', 'coloringhub'); ?></h3>
                <div class="top-downloads">
                    <?php foreach ($analytics_data['top_downloads'] as $page) : ?>
                        <div class="download-item">
                            <span class="page-title"><?php echo esc_html($page->post_title); ?></span>
                            <span class="download-count"><?php echo number_format(coloringhub_get_download_count($page->ID)); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php
}

/**
 * PDF URLs Management Page
 */
function coloringhub_pdf_urls_page() {
    // Handle form submission
    if (isset($_POST['submit']) && wp_verify_nonce($_POST['coloringhub_pdf_nonce'], 'coloringhub_pdf_urls')) {
        $updates = 0;

        // Update coloring pages PDF URLs
        if (isset($_POST['coloring_pdfs'])) {
            foreach ($_POST['coloring_pdfs'] as $post_id => $pdf_url) {
                $pdf_url = esc_url_raw(trim($pdf_url));
                update_post_meta($post_id, 'pdf_download', $pdf_url);
                $updates++;
            }
        }

        // Update printables PDF URLs
        if (isset($_POST['printable_pdfs'])) {
            foreach ($_POST['printable_pdfs'] as $post_id => $pdf_url) {
                $pdf_url = esc_url_raw(trim($pdf_url));
                update_post_meta($post_id, 'pdf_download', $pdf_url);
                $updates++;
            }
        }

        echo '<div class="notice notice-success"><p>' . sprintf(__('%d PDF URLs updated successfully!', 'coloringhub'), $updates) . '</p></div>';
    }

    // Get all coloring pages and printables
    $coloring_pages = get_posts(array(
        'post_type' => 'coloring_page',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'title',
        'order' => 'ASC'
    ));

    $printables = get_posts(array(
        'post_type' => 'printable',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'title',
        'order' => 'ASC'
    ));
    ?>

    <div class="wrap coloringhub-admin">
        <h1><?php _e('PDF URL Management', 'coloringhub'); ?></h1>
        <p><?php _e('Manage custom PDF download URLs for each coloring page and printable. When a user clicks the download button, they will be redirected to the custom PDF URL you specify here.', 'coloringhub'); ?></p>

        <form method="post" action="">
            <?php wp_nonce_field('coloringhub_pdf_urls', 'coloringhub_pdf_nonce'); ?>

            <!-- Coloring Pages Section -->
            <h2><?php _e('Coloring Pages', 'coloringhub'); ?></h2>
            <div class="coloringhub-pdf-management">
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th style="width: 50px;"><?php _e('Thumbnail', 'coloringhub'); ?></th>
                            <th style="width: 30%;"><?php _e('Title', 'coloringhub'); ?></th>
                            <th style="width: 40%;"><?php _e('PDF Download URL', 'coloringhub'); ?></th>
                            <th style="width: 80px;"><?php _e('Downloads', 'coloringhub'); ?></th>
                            <th style="width: 80px;"><?php _e('Actions', 'coloringhub'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($coloring_pages) : ?>
                            <?php foreach ($coloring_pages as $page) :
                                $pdf_url = get_post_meta($page->ID, 'pdf_download', true);
                                $downloads = coloringhub_get_download_count($page->ID);
                            ?>
                                <tr>
                                    <td>
                                        <?php if (has_post_thumbnail($page->ID)) : ?>
                                            <?php echo get_the_post_thumbnail($page->ID, array(40, 40)); ?>
                                        <?php else : ?>
                                            <div style="width: 40px; height: 40px; background: #8b5cf6; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: white;">🎨</div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo esc_html($page->post_title); ?></strong>
                                        <div class="row-actions">
                                            <span class="edit">
                                                <a href="<?php echo get_edit_post_link($page->ID); ?>"><?php _e('Edit', 'coloringhub'); ?></a> |
                                            </span>
                                            <span class="view">
                                                <a href="<?php echo get_permalink($page->ID); ?>" target="_blank"><?php _e('View', 'coloringhub'); ?></a>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="url" name="coloring_pdfs[<?php echo $page->ID; ?>]"
                                               value="<?php echo esc_attr($pdf_url); ?>"
                                               placeholder="https://example.com/file.pdf"
                                               class="regular-text" />
                                    </td>
                                    <td>
                                        <span class="download-count"><?php echo number_format($downloads); ?></span>
                                    </td>
                                    <td>
                                        <?php if ($pdf_url) : ?>
                                            <a href="<?php echo esc_url($pdf_url); ?>" target="_blank" class="button button-small"><?php _e('Test', 'coloringhub'); ?></a>
                                        <?php else : ?>
                                            <span class="dashicons dashicons-warning" style="color: #d63638;" title="<?php _e('No PDF URL set', 'coloringhub'); ?>"></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5"><?php _e('No coloring pages found.', 'coloringhub'); ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Printables Section -->
            <h2 style="margin-top: 40px;"><?php _e('Printables', 'coloringhub'); ?></h2>
            <div class="coloringhub-pdf-management">
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th style="width: 50px;"><?php _e('Thumbnail', 'coloringhub'); ?></th>
                            <th style="width: 30%;"><?php _e('Title', 'coloringhub'); ?></th>
                            <th style="width: 40%;"><?php _e('PDF Download URL', 'coloringhub'); ?></th>
                            <th style="width: 80px;"><?php _e('Downloads', 'coloringhub'); ?></th>
                            <th style="width: 80px;"><?php _e('Actions', 'coloringhub'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($printables) : ?>
                            <?php foreach ($printables as $printable) :
                                $pdf_url = get_post_meta($printable->ID, 'pdf_download', true);
                                $downloads = coloringhub_get_download_count($printable->ID);
                            ?>
                                <tr>
                                    <td>
                                        <?php if (has_post_thumbnail($printable->ID)) : ?>
                                            <?php echo get_the_post_thumbnail($printable->ID, array(40, 40)); ?>
                                        <?php else : ?>
                                            <div style="width: 40px; height: 40px; background: #10b981; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: white;">📄</div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo esc_html($printable->post_title); ?></strong>
                                        <div class="row-actions">
                                            <span class="edit">
                                                <a href="<?php echo get_edit_post_link($printable->ID); ?>"><?php _e('Edit', 'coloringhub'); ?></a> |
                                            </span>
                                            <span class="view">
                                                <a href="<?php echo get_permalink($printable->ID); ?>" target="_blank"><?php _e('View', 'coloringhub'); ?></a>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="url" name="printable_pdfs[<?php echo $printable->ID; ?>]"
                                               value="<?php echo esc_attr($pdf_url); ?>"
                                               placeholder="https://example.com/file.pdf"
                                               class="regular-text" />
                                    </td>
                                    <td>
                                        <span class="download-count"><?php echo number_format($downloads); ?></span>
                                    </td>
                                    <td>
                                        <?php if ($pdf_url) : ?>
                                            <a href="<?php echo esc_url($pdf_url); ?>" target="_blank" class="button button-small"><?php _e('Test', 'coloringhub'); ?></a>
                                        <?php else : ?>
                                            <span class="dashicons dashicons-warning" style="color: #d63638;" title="<?php _e('No PDF URL set', 'coloringhub'); ?>"></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5"><?php _e('No printables found.', 'coloringhub'); ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px;">
                <?php submit_button(__('Update PDF URLs', 'coloringhub'), 'primary', 'submit', false, array('style' => 'margin-right: 10px;')); ?>
                <button type="button" class="button" onclick="coloringHubBulkClear()"><?php _e('Clear All URLs', 'coloringhub'); ?></button>
            </div>
        </form>

        <!-- Instructions Box -->
        <div class="postbox" style="margin-top: 30px;">
            <div class="postbox-header">
                <h2 class="hndle"><?php _e('Instructions', 'coloringhub'); ?></h2>
            </div>
            <div class="inside">
                <h4><?php _e('How to use PDF URL Management:', 'coloringhub'); ?></h4>
                <ol>
                    <li><?php _e('Enter the full URL to your PDF file in the "PDF Download URL" field for each coloring page or printable.', 'coloringhub'); ?></li>
                    <li><?php _e('URLs should be complete (including http:// or https://) and point directly to a PDF file.', 'coloringhub'); ?></li>
                    <li><?php _e('Use the "Test" button to verify that your PDF URLs work correctly.', 'coloringhub'); ?></li>
                    <li><?php _e('When visitors click the download button on your site, they will be redirected to the custom PDF URL.', 'coloringhub'); ?></li>
                    <li><?php _e('If no PDF URL is set, the download button will show a message asking users to contact admin.', 'coloringhub'); ?></li>
                </ol>

                <h4><?php _e('Best Practices:', 'coloringhub'); ?></h4>
                <ul>
                    <li><?php _e('Host your PDF files on a reliable file hosting service (Google Drive, Dropbox, your own server, etc.)', 'coloringhub'); ?></li>
                    <li><?php _e('Ensure PDF files are publicly accessible (not password protected)', 'coloringhub'); ?></li>
                    <li><?php _e('Use descriptive filenames for your PDF files', 'coloringhub'); ?></li>
                    <li><?php _e('Test all URLs regularly to ensure they still work', 'coloringhub'); ?></li>
                </ul>
            </div>
        </div>
    </div>

    <script>
    function coloringHubBulkClear() {
        if (confirm('<?php echo esc_js(__('Are you sure you want to clear all PDF URLs? This action cannot be undone.', 'coloringhub')); ?>')) {
            document.querySelectorAll('input[type="url"]').forEach(function(input) {
                input.value = '';
            });
        }
    }
    </script>

    <style>
    .coloringhub-pdf-management table img {
        border-radius: 4px;
    }
    .download-count {
        font-weight: 600;
        color: #2271b1;
    }
    .row-actions {
        visibility: hidden;
    }
    .coloringhub-pdf-management tr:hover .row-actions {
        visibility: visible;
    }
    .postbox .inside ol, .postbox .inside ul {
        padding-left: 20px;
    }
    .postbox .inside li {
        margin-bottom: 8px;
    }
    </style>

    <?php
}

/**
 * Settings Page
 */
function coloringhub_settings_page() {
    if (isset($_POST['submit']) && wp_verify_nonce($_POST['coloringhub_settings_nonce'], 'coloringhub_settings')) {
        // Save settings
        update_option('coloringhub_enable_analytics', isset($_POST['enable_analytics']));
        update_option('coloringhub_enable_favorites', isset($_POST['enable_favorites']));
        update_option('coloringhub_auto_optimize', isset($_POST['auto_optimize']));
        update_option('coloringhub_seo_mode', sanitize_text_field($_POST['seo_mode']));
        
        echo '<div class="notice notice-success"><p>' . __('Settings saved!', 'coloringhub') . '</p></div>';
    }
    
    $settings = array(
        'enable_analytics' => get_option('coloringhub_enable_analytics', true),
        'enable_favorites' => get_option('coloringhub_enable_favorites', true),
        'auto_optimize' => get_option('coloringhub_auto_optimize', true),
        'seo_mode' => get_option('coloringhub_seo_mode', 'standard'),
    );
    ?>
    
    <div class="wrap coloringhub-admin">
        <h1><?php _e('ColoringHub Settings', 'coloringhub'); ?></h1>
        
        <form method="post" action="">
            <?php wp_nonce_field('coloringhub_settings', 'coloringhub_settings_nonce'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><?php _e('Enable Analytics', 'coloringhub'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="enable_analytics" <?php checked($settings['enable_analytics']); ?> />
                            <?php _e('Track downloads and page views', 'coloringhub'); ?>
                        </label>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Enable Favorites', 'coloringhub'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="enable_favorites" <?php checked($settings['enable_favorites']); ?> />
                            <?php _e('Allow users to save favorite coloring pages', 'coloringhub'); ?>
                        </label>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('Auto Optimize Images', 'coloringhub'); ?></th>
                    <td>
                        <label>
                            <input type="checkbox" name="auto_optimize" <?php checked($settings['auto_optimize']); ?> />
                            <?php _e('Automatically optimize uploaded images', 'coloringhub'); ?>
                        </label>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php _e('SEO Mode', 'coloringhub'); ?></th>
                    <td>
                        <select name="seo_mode">
                            <option value="standard" <?php selected($settings['seo_mode'], 'standard'); ?>><?php _e('Standard', 'coloringhub'); ?></option>
                            <option value="enhanced" <?php selected($settings['seo_mode'], 'enhanced'); ?>><?php _e('Enhanced', 'coloringhub'); ?></option>
                            <option value="advanced" <?php selected($settings['seo_mode'], 'advanced'); ?>><?php _e('Advanced', 'coloringhub'); ?></option>
                        </select>
                        <p class="description"><?php _e('Choose SEO optimization level for coloring pages.', 'coloringhub'); ?></p>
                    </td>
                </tr>
            </table>
            
            <?php submit_button(__('Save Settings', 'coloringhub')); ?>
        </form>
    </div>
    
    <?php
}

/**
 * Helper Functions
 */

function coloringhub_get_total_downloads() {
    global $wpdb;
    $total = $wpdb->get_var("
        SELECT SUM(meta_value) 
        FROM {$wpdb->postmeta} 
        WHERE meta_key = 'download_count' 
        AND meta_value IS NOT NULL
    ");
    return $total ? intval($total) : 0;
}

function coloringhub_get_total_views() {
    global $wpdb;
    $total = $wpdb->get_var("
        SELECT SUM(meta_value) 
        FROM {$wpdb->postmeta} 
        WHERE meta_key = 'view_count' 
        AND meta_value IS NOT NULL
    ");
    return $total ? intval($total) : 0;
}

function coloringhub_get_avg_downloads_per_page() {
    $total_downloads = coloringhub_get_total_downloads();
    $total_pages = wp_count_posts('coloring_page')->publish;
    return $total_pages > 0 ? round($total_downloads / $total_pages, 1) : 0;
}

function coloringhub_get_recent_coloring_pages($limit = 5) {
    return get_posts(array(
        'post_type' => 'coloring_page',
        'posts_per_page' => $limit,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC'
    ));
}

function coloringhub_get_popular_coloring_pages($limit = 5) {
    return get_posts(array(
        'post_type' => 'coloring_page',
        'posts_per_page' => $limit,
        'post_status' => 'publish',
        'meta_key' => 'download_count',
        'orderby' => 'meta_value_num',
        'order' => 'DESC'
    ));
}

function coloringhub_get_recent_printables($limit = 5) {
    return get_posts(array(
        'post_type' => 'printable',
        'posts_per_page' => $limit,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC'
    ));
}

function coloringhub_get_popular_printables($limit = 5) {
    return get_posts(array(
        'post_type' => 'printable',
        'posts_per_page' => $limit,
        'post_status' => 'publish',
        'meta_key' => 'download_count',
        'orderby' => 'meta_value_num',
        'order' => 'DESC'
    ));
}

function coloringhub_get_analytics_data($period = '30') {
    // This is a simplified version - in a real implementation,
    // you'd query the actual analytics database
    return array(
        'downloads' => coloringhub_get_total_downloads(),
        'downloads_change' => 15.2,
        'views' => coloringhub_get_total_views(),
        'views_change' => 8.7,
        'popular_categories' => get_terms(array(
            'taxonomy' => 'coloring_category',
            'hide_empty' => true,
            'number' => 5
        )),
        'top_downloads' => coloringhub_get_popular_coloring_pages(5)
    );
}

function coloringhub_format_change($change) {
    $class = $change >= 0 ? 'positive' : 'negative';
    $symbol = $change >= 0 ? '+' : '';
    return '<span class="change ' . $class . '">' . $symbol . number_format($change, 1) . '%</span>';
}

/**
 * Enqueue admin styles and scripts
 */
function coloringhub_admin_enqueue_scripts($hook) {
    if (strpos($hook, 'coloringhub') === false) {
        return;
    }
    
    wp_enqueue_style('coloringhub-admin', get_template_directory_uri() . '/assets/css/admin.css', array(), '1.0.0');
    wp_enqueue_script('coloringhub-admin', get_template_directory_uri() . '/assets/js/admin.js', array('jquery'), '1.0.0', true);
}
add_action('admin_enqueue_scripts', 'coloringhub_admin_enqueue_scripts');
