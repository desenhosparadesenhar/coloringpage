<?php
/**
 * Archive template for Coloring Pages
 *
 * @package ColoringHub
 */

get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        
        <header class="archive-header">
            <h1 class="archive-title">
                <?php _e('Coloring Pages Archive', 'coloringhub'); ?>
            </h1>
            <div class="archive-description">
                <p><?php _e('Discover our collection of free printable coloring pages for kids and adults. From simple designs to intricate patterns!', 'coloringhub'); ?></p>
            </div>
            
            <!-- Archive Search -->
            <div class="archive-search">
                <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                    <input type="hidden" name="post_type" value="coloring_page" />
                    <input type="search" 
                           placeholder="<?php esc_attr_e('Search coloring pages...', 'coloringhub'); ?>" 
                           value="<?php echo get_search_query(); ?>" 
                           name="s" 
                           aria-label="<?php esc_attr_e('Search', 'coloringhub'); ?>" />
                    <button type="submit" aria-label="<?php esc_attr_e('Search', 'coloringhub'); ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </button>
                </form>
            </div>
        </header>
        
        <?php
        // Get coloring pages with proper query
        $coloring_query = new WP_Query(array(
            'post_type' => 'coloring_page',
            'posts_per_page' => 12,
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC'
        ));
        
        if ($coloring_query->have_posts()) : ?>
            
            <div class="archive-content">
                <div class="posts-grid grid grid-3">
                    <?php while ($coloring_query->have_posts()) : $coloring_query->the_post(); 
                        $post_id = get_the_ID();
                        $categories = get_the_terms($post_id, 'coloring_category');
                        $pdf_download = get_post_meta($post_id, 'pdf_download', true);
                        $download_count = coloringhub_get_download_count($post_id);
                        $difficulty = get_post_meta($post_id, 'difficulty_level', true);
                        $post_url = home_url('/coloringpages/' . get_post_field('post_name', $post_id));
                    ?>
                        
                        <article id="post-<?php the_ID(); ?>" <?php post_class('card archive-card'); ?>>
                            
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="card-image-container">
                                    <a href="<?php echo esc_url($post_url); ?>">
                                        <?php the_post_thumbnail('coloringhub-card', array('class' => 'card-image', 'loading' => 'lazy')); ?>
                                    </a>
                                    
                                    <?php if ($pdf_download) : ?>
                                        <div class="download-badge">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                                <polyline points="7,10 12,15 17,10"/>
                                                <line x1="12" y1="15" x2="12" y2="3"/>
                                            </svg>
                                            <?php esc_html_e('PDF', 'coloringhub'); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Labels -->
                                    <div class="card-labels">
                                        <?php if ($categories && !is_wp_error($categories)) : ?>
                                            <span class="badge badge-category">
                                                <?php echo esc_html($categories[0]->name); ?>
                                            </span>
                                        <?php endif; ?>
                                        
                                        <?php if ($difficulty) : ?>
                                            <span class="badge badge-difficulty difficulty-<?php echo esc_attr($difficulty); ?>">
                                                <?php echo esc_html(ucfirst($difficulty)); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-content">
                                <div class="card-meta">
                                    <time class="published" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                        <?php echo esc_html(get_the_date()); ?>
                                    </time>
                                    
                                    <span class="download-count">
                                        <?php echo number_format($download_count); ?> <?php _e('downloads', 'coloringhub'); ?>
                                    </span>
                                </div>
                                
                                <h2 class="card-title">
                                    <a href="<?php echo esc_url($post_url); ?>"><?php the_title(); ?></a>
                                </h2>
                                
                                <div class="card-description">
                                    <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
                                </div>
                                
                                <div class="card-actions">
                                    <?php if ($pdf_download) : ?>
                                        <a href="<?php echo esc_url($pdf_download); ?>" 
                                           class="btn btn-primary btn-small" 
                                           target="_blank"
                                           onclick="coloringHubIncrementDownload(<?php echo esc_js($post_id); ?>)">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            <?php esc_html_e('View', 'coloringhub'); ?>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="<?php echo esc_url($post_url); ?>" class="btn btn-outline btn-small">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <polyline points="7,10 12,15 17,10"/>
                                            <line x1="12" y1="15" x2="12" y2="3"/>
                                        </svg>
                                        <?php esc_html_e('Download & Print', 'coloringhub'); ?>
                                    </a>
                                </div>
                            </div>
                            
                        </article>
                        
                    <?php endwhile; ?>
                </div>
                
                <!-- Pagination -->
                <div class="archive-pagination">
                    <?php
                    echo paginate_links(array(
                        'total' => $coloring_query->max_num_pages,
                        'current' => max(1, get_query_var('paged')),
                        'prev_text' => '← ' . __('Previous', 'coloringhub'),
                        'next_text' => __('Next', 'coloringhub') . ' →',
                    ));
                    ?>
                </div>
            </div>
            
        <?php else : ?>
            
            <section class="no-results">
                <header class="page-header">
                    <h1 class="page-title"><?php esc_html_e('No Coloring Pages Found', 'coloringhub'); ?></h1>
                </header>
                
                <div class="page-content">
                    <p><?php esc_html_e('No coloring pages have been published yet. Check back soon for new content!', 'coloringhub'); ?></p>
                    
                    <div class="cta-buttons">
                        <a href="<?php echo esc_url(home_url('/printable/')); ?>" class="btn btn-primary">
                            <?php esc_html_e('Browse Printables', 'coloringhub'); ?>
                        </a>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-outline">
                            <?php esc_html_e('Back to Homepage', 'coloringhub'); ?>
                        </a>
                    </div>
                </div>
            </section>
            
        <?php endif; 
        wp_reset_postdata(); ?>
        
    </div>
</main>

<?php get_sidebar(); ?>
<?php get_footer(); ?>

<style>
/* Coloring Pages Archive Specific Styles */
.archive-header {
    text-align: center;
    margin-bottom: 3rem;
    padding: 3rem 1rem;
    background: linear-gradient(135deg, #fef3ff 0%, #f3e8ff 100%);
    border-radius: 16px;
    position: relative;
    overflow: hidden;
}

.archive-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="coloring" width="50" height="50" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%238b5cf6" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23coloring)"/></svg>');
    pointer-events: none;
}

.archive-title {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, #8b5cf6, #ec4899);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    position: relative;
    z-index: 1;
}

.archive-description {
    color: #8b5cf6;
    font-size: 1.125rem;
    max-width: 600px;
    margin: 0 auto 2rem;
    line-height: 1.6;
    position: relative;
    z-index: 1;
}

.archive-search {
    max-width: 400px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

.posts-grid {
    margin-bottom: 3rem;
}

.card-labels {
    position: absolute;
    top: 1rem;
    left: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    z-index: 2;
}

.badge {
    font-size: 0.75rem;
    font-weight: 500;
    padding: 0.25rem 0.75rem;
    border-radius: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.025em;
}

.badge-category {
    background: #8b5cf6;
    color: white;
}

.badge-difficulty {
    background: rgba(255, 255, 255, 0.95);
    border: 1px solid #8b5cf6;
}

.difficulty-easy {
    color: #059669;
    border-color: #059669;
}

.difficulty-medium {
    color: #d97706;
    border-color: #d97706;
}

.difficulty-hard {
    color: #dc2626;
    border-color: #dc2626;
}

.download-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: #8b5cf6;
    color: white;
    padding: 0.375rem 0.75rem;
    border-radius: 1rem;
    font-size: 0.75rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.25rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    z-index: 2;
}

.card-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    font-size: 0.875rem;
    color: #6b7280;
}

.download-count {
    color: #8b5cf6;
    font-weight: 600;
}

.card-actions {
    display: flex;
    gap: 0.5rem;
    margin-top: 1rem;
}

.btn-small {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    border-radius: 6px;
}

.archive-pagination {
    text-align: center;
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 1px solid #e5e7eb;
}

.archive-pagination .page-numbers {
    display: inline-flex;
    padding: 0.5rem 1rem;
    margin: 0 0.25rem;
    background: white;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    color: #374151;
    text-decoration: none;
    transition: all 0.2s ease;
}

.archive-pagination .page-numbers:hover,
.archive-pagination .page-numbers.current {
    background: #8b5cf6;
    color: white;
    border-color: #8b5cf6;
}

.cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 2rem;
    flex-wrap: wrap;
}

/* No results section */
.no-results {
    text-align: center;
    padding: 4rem 2rem;
    background: #f9fafb;
    border-radius: 16px;
    margin: 2rem 0;
}

.no-results .page-title {
    font-size: 2rem;
    color: #6b7280;
    margin-bottom: 1rem;
}

.no-results p {
    margin-bottom: 2rem;
    color: #6b7280;
    font-size: 1.125rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .archive-header {
        padding: 2rem 1rem;
    }
    
    .archive-title {
        font-size: 2rem;
    }
    
    .archive-description {
        font-size: 1rem;
    }
    
    .posts-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .card-actions {
        flex-direction: column;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .cta-buttons .btn {
        width: 100%;
        max-width: 300px;
    }
}

@media (max-width: 480px) {
    .card-labels {
        top: 0.5rem;
        left: 0.5rem;
    }
    
    .download-badge {
        top: 0.5rem;
        right: 0.5rem;
        padding: 0.25rem 0.5rem;
        font-size: 0.7rem;
    }
    
    .btn-small {
        padding: 0.75rem 1rem;
        width: 100%;
        justify-content: center;
    }
}
</style>
