<?php
/**
 * Template part for displaying coloring page cards
 *
 * @package ColoringHub
 */

$post_id = get_the_ID();
$post_type = get_post_type($post_id);
$categories = get_the_terms($post_id, $post_type == 'printable' ? 'printable_category' : 'coloring_category');
$difficulty = coloringhub_get_field('difficulty_level', $post_id);
$download_count = coloringhub_get_download_count($post_id);
$pdf_download = coloringhub_get_field('pdf_download', $post_id);

// Generate the correct URL based on post type
$post_url = $post_type == 'printable'
    ? home_url('/printables/' . get_post_field('post_name', $post_id))
    : home_url('/coloringpages/' . get_post_field('post_name', $post_id));
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('card coloring-page-card'); ?> itemscope itemtype="https://schema.org/Article">
    <?php if (has_post_thumbnail()) : ?>
        <div class="card-image-container">
            <a href="<?php echo esc_url($post_url); ?>" class="card-image-link">
                <?php
                the_post_thumbnail('coloringhub-card', array(
                    'class' => 'card-image',
                    'loading' => 'lazy',
                    'alt' => get_the_title() . ' - ' . esc_attr__('Free printable coloring page', 'coloringhub'),
                    'itemprop' => 'image'
                ));
                ?>
                <div class="card-overlay">
                    <div class="overlay-content">
                        <span class="preview-text"><?php esc_html_e('Download & Print', 'coloringhub'); ?></span>
                    </div>
                </div>
            </a>
            
            <!-- Quick Actions -->
            <div class="card-actions">
                <button class="btn-favorite" 
                        aria-label="<?php esc_attr_e('Add to favorites', 'coloringhub'); ?>"
                        data-post-id="<?php echo esc_attr($post_id); ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z"/>
                    </svg>
                </button>
                
                <?php if ($pdf_download) : ?>
                    <a href="<?php echo esc_url($pdf_download['url']); ?>"
                       class="btn-quick-view"
                       target="_blank"
                       aria-label="<?php esc_attr_e('Quick view PDF', 'coloringhub'); ?>"
                       onclick="coloringHubIncrementDownload(<?php echo esc_js($post_id); ?>)">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </a>
                <?php endif; ?>
            </div>
            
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
        <header class="card-header">
            <h3 class="card-title" itemprop="headline">
                <a href="<?php echo esc_url($post_url); ?>" class="card-title-link">
                    <?php the_title(); ?>
                </a>
            </h3>
            
            <div class="card-meta">
                <div class="meta-stats">
                    <div class="stat-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7,10 12,15 17,10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        <span><?php echo number_format($download_count); ?></span>
                    </div>
                    
                    <div class="stat-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2Z"/>
                        </svg>
                        <span>4.8</span>
                    </div>
                </div>
                
                <time class="published" datetime="<?php echo esc_attr(get_the_date('c')); ?>" itemprop="datePublished">
                    <?php echo esc_html(get_the_date()); ?>
                </time>
            </div>
        </header>
        
        <div class="card-description" itemprop="description">
            <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
        </div>
        
        <footer class="card-footer">
            <a href="<?php echo esc_url($post_url); ?>" class="btn btn-primary btn-download-print">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7,10 12,15 17,10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                <?php esc_html_e('Download & Print', 'coloringhub'); ?>
            </a>
            
            <div class="card-tags">
                <?php 
                $tags = get_the_terms($post_id, 'coloring_tag');
                if ($tags && !is_wp_error($tags)) :
                    foreach (array_slice($tags, 0, 2) as $tag) :
                ?>
                    <span class="tag"><?php echo esc_html($tag->name); ?></span>
                <?php 
                    endforeach;
                endif; 
                ?>
            </div>
        </footer>
    </div>
    
    <!-- Schema.org structured data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "<?php echo esc_js(get_the_title()); ?>",
        "description": "<?php echo esc_js(wp_trim_words(get_the_excerpt(), 20)); ?>",
        "image": "<?php echo esc_js(get_the_post_thumbnail_url($post_id, 'full')); ?>",
        "datePublished": "<?php echo esc_js(get_the_date('c')); ?>",
        "dateModified": "<?php echo esc_js(get_the_modified_date('c')); ?>",
        "author": {
            "@type": "Organization",
            "name": "ColoringHub"
        },
        "publisher": {
            "@type": "Organization",
            "name": "ColoringHub",
            "logo": {
                "@type": "ImageObject",
                "url": "<?php echo esc_js(get_template_directory_uri() . '/assets/images/logo.png'); ?>"
            }
        },
        "mainEntityOfPage": {
            "@type": "WebPage",
            "@id": "<?php echo esc_js(get_permalink()); ?>"
        },
        "keywords": "<?php echo esc_js(implode(', ', ['free printable coloring pages', 'dibujos para colorear', 'coloring pages for kids and adults'])); ?>"
    }
    </script>
</article>

<style>
.coloring-page-card {
    position: relative;
    background: hsl(var(--card));
    border: 1px solid hsl(var(--border));
    border-radius: calc(var(--radius) + 4px);
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.coloring-page-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
    border-color: hsl(var(--primary) / 0.3);
}

.card-image-container {
    position: relative;
    overflow: hidden;
    aspect-ratio: 4/3;
}

.card-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.card-image-link:hover .card-image {
    transform: scale(1.05);
}

.card-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s ease;
}

.card-image-link:hover .card-overlay {
    opacity: 1;
}

.overlay-content {
    text-align: center;
    color: white;
}

.preview-text {
    font-weight: 600;
    font-size: 1rem;
}

.card-actions {
    position: absolute;
    top: 0.75rem;
    right: 0.75rem;
    display: flex;
    gap: 0.5rem;
    opacity: 0;
    transition: all 0.3s ease;
}

.coloring-page-card:hover .card-actions {
    opacity: 1;
}

.btn-favorite,
.btn-quick-view {
    background: rgba(255, 255, 255, 0.95);
    border: none;
    border-radius: 50%;
    width: 2.25rem;
    height: 2.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    color: hsl(var(--muted-foreground));
    text-decoration: none;
}

.btn-favorite:hover {
    color: hsl(var(--accent));
    background: white;
    transform: scale(1.1);
}

.btn-quick-view:hover {
    color: hsl(var(--primary));
    background: white;
    transform: scale(1.1);
}

.card-labels {
    position: absolute;
    top: 0.75rem;
    left: 0.75rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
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
    background: hsl(var(--primary));
    color: hsl(var(--primary-foreground));
}

.badge-difficulty {
    background: rgba(255, 255, 255, 0.95);
    color: #374151;
}

.difficulty-easy {
    color: #059669;
}

.difficulty-medium {
    color: #d97706;
}

.difficulty-hard {
    color: #dc2626;
}

.card-content {
    padding: 1.25rem;
}

.card-header {
    margin-bottom: 1rem;
}

.card-title {
    font-size: 1.125rem;
    font-weight: 600;
    line-height: 1.4;
    margin-bottom: 0.5rem;
}

.card-title-link {
    text-decoration: none;
    color: inherit;
    transition: color 0.2s ease;
}

.card-title-link:hover {
    color: hsl(var(--primary));
}

.card-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.875rem;
    color: hsl(var(--muted-foreground));
}

.meta-stats {
    display: flex;
    gap: 1rem;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.card-description {
    color: hsl(var(--muted-foreground));
    line-height: 1.5;
    margin-bottom: 1rem;
}

.card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
}

.btn-download-print {
    background: linear-gradient(135deg, #8b5cf6, #ec4899);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: var(--radius);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.875rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    transition: all 0.2s ease;
    min-width: 100%;
    box-shadow: 0 2px 4px rgba(139, 92, 246, 0.3);
}

.btn-download-print:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(139, 92, 246, 0.4);
}

.card-tags {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.tag {
    font-size: 0.75rem;
    color: hsl(var(--muted-foreground));
    background: hsl(var(--muted));
    padding: 0.125rem 0.5rem;
    border-radius: 0.375rem;
}

@media (max-width: 768px) {
    .card-content {
        padding: 1rem;
    }
    
    .card-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .card-footer {
        flex-direction: column;
        align-items: stretch;
        gap: 0.75rem;
    }

    .btn-download-print {
        justify-content: center;
        padding: 1rem 1.5rem;
        font-size: 1rem;
    }
}
</style>
