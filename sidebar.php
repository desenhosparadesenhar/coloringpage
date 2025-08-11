<?php
/**
 * The sidebar containing the main widget area
 *
 * @package ColoringHub
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside id="secondary" class="widget-area sidebar" role="complementary" aria-label="<?php esc_attr_e('Sidebar', 'coloringhub'); ?>">
    <div class="sidebar-content">
        
        <!-- Search Widget -->
        <section class="widget widget-search">
            <h3 class="widget-title"><?php esc_html_e('Search Coloring Pages', 'coloringhub'); ?></h3>
            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="sidebar-search-form">
                <div class="search-input-group">
                    <input type="search" 
                           class="search-input" 
                           placeholder="<?php esc_attr_e('Search...', 'coloringhub'); ?>" 
                           value="<?php echo get_search_query(); ?>" 
                           name="s" 
                           aria-label="<?php esc_attr_e('Search', 'coloringhub'); ?>" />
                    <button type="submit" class="search-button" aria-label="<?php esc_attr_e('Search', 'coloringhub'); ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </button>
                </div>
            </form>
        </section>
        
        <!-- Recent Posts Widget -->
        <section class="widget widget-recent-posts">
            <h3 class="widget-title"><?php esc_html_e('Recent Coloring Pages', 'coloringhub'); ?></h3>
            <div class="recent-posts-list">
                <?php
                $recent_posts = new WP_Query(array(
                    'posts_per_page' => 5,
                    'post_status' => 'publish',
                    'ignore_sticky_posts' => true
                ));
                
                if ($recent_posts->have_posts()) :
                    while ($recent_posts->have_posts()) : $recent_posts->the_post();
                ?>
                    <article class="recent-post-item">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="recent-post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('thumbnail', array('loading' => 'lazy')); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="recent-post-content">
                            <h4 class="recent-post-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h4>
                            <div class="recent-post-meta">
                                <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                    <?php echo esc_html(get_the_date()); ?>
                                </time>
                                <?php if (coloringhub_has_download_file()) : ?>
                                    <span class="download-indicator">📄 <?php esc_html_e('PDF', 'coloringhub'); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php 
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </section>
        
        <!-- Categories Widget -->
        <section class="widget widget-categories">
            <h3 class="widget-title"><?php esc_html_e('Categories', 'coloringhub'); ?></h3>
            <ul class="categories-list">
                <?php
                wp_list_categories(array(
                    'orderby' => 'count',
                    'order' => 'DESC',
                    'show_count' => true,
                    'title_li' => '',
                    'number' => 10,
                    'hide_empty' => true,
                ));
                ?>
            </ul>
        </section>
        
        <!-- Popular Keywords -->
        <section class="widget widget-tags">
            <h3 class="widget-title"><?php esc_html_e('Popular Keywords', 'coloringhub'); ?></h3>
            <div class="keywords-cloud">
                <?php
                $keywords = get_theme_mod('site_keywords', 'free printable coloring pages, dibujos para colorear, Hello Kitty coloring sheets, Elmo pages, mandala para colorear PDF');
                $keywords_array = explode(', ', $keywords);
                
                foreach (array_slice($keywords_array, 0, 8) as $keyword) :
                ?>
                    <a href="<?php echo esc_url(home_url('/?s=' . urlencode($keyword))); ?>" 
                       class="keyword-item">
                        <?php echo esc_html($keyword); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        
        <!-- Archives Widget -->
        <section class="widget widget-archives">
            <h3 class="widget-title"><?php esc_html_e('Archives', 'coloringhub'); ?></h3>
            <ul class="archives-list">
                <?php
                wp_get_archives(array(
                    'type' => 'monthly',
                    'limit' => 12,
                    'show_post_count' => true,
                ));
                ?>
            </ul>
        </section>
        
        <!-- Dynamic Sidebar -->
        <?php dynamic_sidebar('sidebar-1'); ?>
        
    </div>
</aside>

<style>
/* Sidebar Styles */
.sidebar {
    width: 100%;
    max-width: 350px;
    margin-top: 2rem;
}

.sidebar-content {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.widget {
    background: var(--white);
    border: 1px solid var(--border-color);
    border-radius: calc(var(--radius) + 2px);
    padding: 1.5rem;
    box-shadow: var(--shadow);
}

.widget-title {
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: var(--text-dark);
    border-bottom: 2px solid var(--primary-color);
    padding-bottom: 0.5rem;
}

/* Search Widget */
.search-input-group {
    display: flex;
    gap: 0.5rem;
}

.sidebar-search-form .search-input {
    flex: 1;
    padding: 0.75rem;
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    background: var(--white);
    font-size: 0.875rem;
    outline: none;
    transition: border-color 0.2s ease;
}

.sidebar-search-form .search-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.1);
}

.sidebar-search-form .search-button {
    padding: 0.75rem;
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: var(--radius);
    cursor: pointer;
    transition: background 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.sidebar-search-form .search-button:hover {
    background: var(--accent-color);
}

/* Recent Posts Widget */
.recent-posts-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.recent-post-item {
    display: flex;
    gap: 0.75rem;
    align-items: flex-start;
}

.recent-post-thumbnail {
    flex-shrink: 0;
    width: 60px;
    height: 60px;
    overflow: hidden;
    border-radius: var(--radius);
}

.recent-post-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.recent-post-content {
    flex: 1;
    min-width: 0;
}

.recent-post-title {
    font-size: 0.875rem;
    font-weight: 500;
    line-height: 1.3;
    margin-bottom: 0.25rem;
}

.recent-post-title a {
    text-decoration: none;
    color: var(--text-dark);
    transition: color 0.2s ease;
}

.recent-post-title a:hover {
    color: var(--primary-color);
}

.recent-post-meta {
    font-size: 0.75rem;
    color: var(--text-light);
    display: flex;
    flex-direction: column;
    gap: 0.125rem;
}

.download-indicator {
    color: #10b981;
    font-weight: 500;
}

/* Categories Widget */
.categories-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.categories-list li {
    margin-bottom: 0.5rem;
}

.categories-list a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0.75rem;
    background: var(--bg-light);
    border-radius: var(--radius);
    text-decoration: none;
    color: var(--text-dark);
    transition: all 0.2s ease;
    font-size: 0.875rem;
}

.categories-list a:hover {
    background: var(--primary-color);
    color: white;
    transform: translateX(2px);
}

.categories-list .post-count {
    background: rgba(255, 255, 255, 0.2);
    padding: 0.125rem 0.375rem;
    border-radius: 0.75rem;
    font-size: 0.75rem;
    font-weight: 500;
}

/* Keywords Widget */
.keywords-cloud {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.keyword-item {
    font-size: 0.75rem;
    padding: 0.375rem 0.75rem;
    background: var(--bg-light);
    color: var(--text-dark);
    border-radius: 1rem;
    text-decoration: none;
    transition: all 0.2s ease;
    border: 1px solid transparent;
}

.keyword-item:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
    transform: translateY(-1px);
}

/* Archives Widget */
.archives-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.archives-list li {
    margin-bottom: 0.5rem;
}

.archives-list a {
    display: block;
    padding: 0.5rem 0.75rem;
    background: var(--bg-light);
    border-radius: var(--radius);
    text-decoration: none;
    color: var(--text-dark);
    transition: all 0.2s ease;
    font-size: 0.875rem;
}

.archives-list a:hover {
    background: var(--primary-color);
    color: white;
    transform: translateX(2px);
}

/* Responsive */
@media (max-width: 1024px) {
    .sidebar {
        max-width: 100%;
        margin-top: 3rem;
    }
    
    .sidebar-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
    }
}

@media (max-width: 768px) {
    .sidebar-content {
        grid-template-columns: 1fr;
    }
    
    .widget {
        padding: 1rem;
    }
    
    .recent-post-item {
        flex-direction: column;
        text-align: center;
    }
    
    .recent-post-thumbnail {
        width: 80px;
        height: 80px;
        margin: 0 auto;
    }
}
</style>
