<?php
/**
 * The template for displaying archive pages
 *
 * @package ColoringHub
 */

get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        
        <header class="archive-header">
            <h1 class="archive-title">
                <?php the_archive_title(); ?>
            </h1>
            
            <?php if (get_the_archive_description()) : ?>
                <div class="archive-description">
                    <?php the_archive_description(); ?>
                </div>
            <?php endif; ?>
            
            <?php if (is_category() || is_tag()) : ?>
                <div class="archive-meta">
                    <?php
                    global $wp_query;
                    $total_posts = $wp_query->found_posts;
                    /* translators: %d: number of posts */
                    printf(esc_html(_n('%d post found', '%d posts found', $total_posts, 'coloringhub')), $total_posts);
                    ?>
                </div>
            <?php endif; ?>
            
            <!-- Archive Search -->
            <div class="archive-search">
                <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                    <input type="search" 
                           placeholder="<?php esc_attr_e('Search in this archive...', 'coloringhub'); ?>" 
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
        
        <?php if (have_posts()) : ?>
            
            <div class="archive-content">
                <div class="posts-grid grid grid-3">
                    <?php while (have_posts()) : the_post(); ?>
                        
                        <article id="post-<?php the_ID(); ?>" <?php post_class('card archive-card'); ?>>
                            
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="card-image-container">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('coloringhub-card', array('class' => 'card-image', 'loading' => 'lazy')); ?>
                                    </a>
                                    
                                    <?php if (coloringhub_has_download_file()) : ?>
                                        <div class="download-badge">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                                <polyline points="7,10 12,15 17,10"/>
                                                <line x1="12" y1="15" x2="12" y2="3"/>
                                            </svg>
                                            <?php esc_html_e('PDF', 'coloringhub'); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-content">
                                <div class="card-meta">
                                    <time class="published" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                        <?php echo esc_html(get_the_date()); ?>
                                    </time>
                                    
                                    <?php if (has_category() && !is_category()) : ?>
                                        <span class="post-categories">
                                            <?php the_category(', '); ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if (has_tag() && !is_tag()) : ?>
                                        <span class="post-tags-count">
                                            <?php
                                            $tags = get_the_tags();
                                            if ($tags) {
                                                /* translators: %d: number of tags */
                                                printf(esc_html(_n('%d tag', '%d tags', count($tags), 'coloringhub')), count($tags));
                                            }
                                            ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <h2 class="card-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                                
                                <div class="card-description">
                                    <?php the_excerpt(); ?>
                                </div>
                                
                                <div class="card-actions">
                                    <?php $download_link = coloringhub_get_download_link(); ?>
                                    <?php if ($download_link) : ?>
                                        <a href="<?php echo esc_url($download_link['url']); ?>" 
                                           class="btn btn-primary btn-small" 
                                           download
                                           target="_blank">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                                <polyline points="7,10 12,15 17,10"/>
                                                <line x1="12" y1="15" x2="12" y2="3"/>
                                            </svg>
                                            <?php esc_html_e('Download', 'coloringhub'); ?>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="<?php the_permalink(); ?>" class="btn btn-outline btn-small">
                                        <?php esc_html_e('View', 'coloringhub'); ?>
                                    </a>
                                </div>
                            </div>
                            
                        </article>
                        
                    <?php endwhile; ?>
                </div>
                
                <?php coloringhub_pagination(); ?>
            </div>
            
        <?php else : ?>
            
            <section class="no-results">
                <header class="page-header">
                    <h1 class="page-title"><?php esc_html_e('Nothing Found', 'coloringhub'); ?></h1>
                </header>
                
                <div class="page-content">
                    <p>
                        <?php
                        if (is_category()) {
                            esc_html_e('No posts found in this category. Try searching for something else.', 'coloringhub');
                        } elseif (is_tag()) {
                            esc_html_e('No posts found with this tag. Try searching for something else.', 'coloringhub');
                        } elseif (is_date()) {
                            esc_html_e('No posts found for this date. Try browsing other months.', 'coloringhub');
                        } else {
                            esc_html_e('No posts found in this archive. Try searching for something else.', 'coloringhub');
                        }
                        ?>
                    </p>
                    
                    <div class="search-form-container">
                        <?php get_search_form(); ?>
                    </div>
                    
                    <div class="archive-suggestions">
                        <h3><?php esc_html_e('Try these popular searches:', 'coloringhub'); ?></h3>
                        <div class="popular-tags">
                            <?php
                            $keywords = get_theme_mod('site_keywords', 'free printable coloring pages, dibujos para colorear, Hello Kitty coloring sheets, Elmo pages, mandala para colorear PDF');
                            $keywords_array = explode(', ', $keywords);
                            
                            foreach (array_slice($keywords_array, 0, 5) as $keyword) :
                            ?>
                                <a href="<?php echo esc_url(home_url('/?s=' . urlencode($keyword))); ?>" class="tag-badge">
                                    <?php echo esc_html($keyword); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="back-to-home">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                            <?php esc_html_e('Back to Homepage', 'coloringhub'); ?>
                        </a>
                    </div>
                </div>
            </section>
            
        <?php endif; ?>
        
    </div>
</main>

<?php get_sidebar(); ?>
<?php get_footer(); ?>

<style>
/* Archive page specific styles */
.archive-header {
    text-align: center;
    margin-bottom: 3rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid var(--border-color);
}

.archive-title {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.archive-description {
    color: var(--text-light);
    font-size: 1.125rem;
    max-width: 600px;
    margin: 0 auto 1.5rem;
    line-height: 1.6;
}

.archive-meta {
    color: var(--text-light);
    font-size: 0.875rem;
    margin-bottom: 2rem;
}

.archive-search {
    max-width: 400px;
    margin: 0 auto;
}

.archive-content {
    margin-bottom: 3rem;
}

.archive-card {
    position: relative;
}

.card-image-container {
    position: relative;
    overflow: hidden;
}

.download-badge {
    position: absolute;
    top: 0.75rem;
    right: 0.75rem;
    background: #10b981;
    color: white;
    padding: 0.375rem 0.75rem;
    border-radius: 1rem;
    font-size: 0.75rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.25rem;
    box-shadow: var(--shadow);
}

.card-actions {
    display: flex;
    gap: 0.5rem;
    margin-top: 1rem;
}

.btn-small {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
}

.post-categories a,
.post-tags-count {
    color: var(--text-light);
    font-size: 0.875rem;
    text-decoration: none;
}

.post-categories a:hover {
    color: var(--primary-color);
}

/* No results section */
.no-results {
    text-align: center;
    padding: 3rem 2rem;
    background: var(--bg-light);
    border-radius: calc(var(--radius) + 4px);
    margin: 2rem 0;
}

.no-results .page-header {
    margin-bottom: 2rem;
}

.no-results .page-title {
    font-size: 2rem;
    color: var(--text-light);
}

.no-results p {
    margin-bottom: 2rem;
    color: var(--text-light);
    font-size: 1.125rem;
}

.search-form-container {
    max-width: 400px;
    margin: 2rem auto;
}

.archive-suggestions {
    margin: 2rem 0;
}

.archive-suggestions h3 {
    margin-bottom: 1rem;
    color: var(--text-dark);
    font-size: 1.125rem;
}

.back-to-home {
    margin-top: 2rem;
}

/* Category and tag specific styling */
.category .archive-title::before {
    content: "📁 ";
    opacity: 0.7;
}

.tag .archive-title::before {
    content: "🏷️ ";
    opacity: 0.7;
}

.date .archive-title::before {
    content: "📅 ";
    opacity: 0.7;
}

.author .archive-title::before {
    content: "👤 ";
    opacity: 0.7;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .archive-title {
        font-size: 2rem;
    }
    
    .archive-description {
        font-size: 1rem;
    }
    
    .posts-grid {
        grid-template-columns: 1fr;
    }
    
    .card-actions {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .no-results {
        padding: 2rem 1rem;
    }
}

@media (max-width: 480px) {
    .btn-small {
        width: 100%;
        justify-content: center;
    }
    
    .download-badge {
        top: 0.5rem;
        right: 0.5rem;
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
}
</style>
