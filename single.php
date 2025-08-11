<?php
/**
 * The template for displaying all single posts
 *
 * @package ColoringHub
 */

get_header(); ?>

<main id="primary" class="site-main">
    <?php
    while (have_posts()) :
        the_post();
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            
            <!-- Hero Section with Featured Image -->
            <?php if (has_post_thumbnail()) : ?>
            <section class="post-hero" style="background: var(--gradient-bg); padding: 3rem 0;">
                <div class="container">
                    <div class="grid grid-2" style="align-items: center; gap: 3rem;">
                        <div>
                            <div class="post-meta" style="margin-bottom: 1rem; color: var(--text-light);">
                                <time datetime="<?php echo get_the_date('c'); ?>">
                                    <?php echo get_the_date(); ?>
                                </time>
                                
                                <?php
                                $categories = get_the_category();
                                if (!empty($categories)) :
                                ?>
                                    • <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" style="color: var(--primary-color);">
                                        <?php echo esc_html($categories[0]->name); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                            
                            <h1 class="post-title" style="margin-bottom: 1.5rem;">
                                <?php the_title(); ?>
                            </h1>
                            
                            <?php if (has_excerpt()) : ?>
                                <div class="post-excerpt" style="font-size: 1.125rem; color: var(--text-light); margin-bottom: 2rem;">
                                    <?php the_excerpt(); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php
                            $download_link = coloringhub_get_download_link(get_the_content());
                            if ($download_link) :
                            ?>
                                <a href="<?php echo esc_url($download_link); ?>" class="btn btn-primary" download style="margin-right: 1rem;">
                                    📄 <?php esc_html_e('Download PDF', 'coloringhub'); ?>
                                </a>
                                <span style="color: var(--text-light); font-size: 0.875rem;">
                                    <?php esc_html_e('Free printable PDF ready for download', 'coloringhub'); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div>
                            <?php the_post_thumbnail('coloringhub-featured', array('style' => 'border-radius: 1rem; box-shadow: var(--shadow-lg);')); ?>
                        </div>
                    </div>
                </div>
            </section>
            <?php else : ?>
            <!-- Simple Header without Featured Image -->
            <section class="post-header" style="background: var(--bg-light); padding: 3rem 0; text-align: center;">
                <div class="container">
                    <div class="post-meta" style="margin-bottom: 1rem; color: var(--text-light);">
                        <time datetime="<?php echo get_the_date('c'); ?>">
                            <?php echo get_the_date(); ?>
                        </time>
                        
                        <?php
                        $categories = get_the_category();
                        if (!empty($categories)) :
                        ?>
                            • <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" style="color: var(--primary-color);">
                                <?php echo esc_html($categories[0]->name); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <h1 class="post-title"><?php the_title(); ?></h1>
                    
                    <?php
                    $download_link = coloringhub_get_download_link(get_the_content());
                    if ($download_link) :
                    ?>
                        <div style="margin-top: 2rem;">
                            <a href="<?php echo esc_url($download_link); ?>" class="btn btn-primary" download>
                                📄 <?php esc_html_e('Download PDF', 'coloringhub'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
            <?php endif; ?>
            
            <!-- Post Content -->
            <section class="post-content section">
                <div class="container">
                    <div style="max-width: 800px; margin: 0 auto;">
                        <div class="entry-content">
                            <?php
                            the_content();
                            
                            wp_link_pages(array(
                                'before' => '<div class="page-links">' . esc_html__('Pages:', 'coloringhub'),
                                'after'  => '</div>',
                            ));
                            ?>
                        </div>
                        
                        <!-- Tags -->
                        <?php
                        $tags = get_the_tags();
                        if ($tags) :
                        ?>
                            <div class="post-tags" style="margin: 3rem 0; padding: 2rem 0; border-top: 1px solid var(--border-color);">
                                <h3 style="margin-bottom: 1rem;"><?php esc_html_e('Tags:', 'coloringhub'); ?></h3>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                                    <?php foreach ($tags as $tag) : ?>
                                        <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" 
                                           class="tag-badge" 
                                           style="background: var(--bg-light); border: 1px solid var(--border-color);">
                                            <?php echo esc_html($tag->name); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
            
            <!-- Download CTA Section -->
            <?php if ($download_link) : ?>
            <section class="download-cta" style="background: var(--gradient-bg); padding: 3rem 0; text-align: center;">
                <div class="container">
                    <h2><?php esc_html_e('Ready to Start Coloring?', 'coloringhub'); ?></h2>
                    <p style="margin-bottom: 2rem; color: var(--text-light);">
                        <?php esc_html_e('Download this free printable coloring page and start your creative journey!', 'coloringhub'); ?>
                    </p>
                    <a href="<?php echo esc_url($download_link); ?>" class="btn btn-primary" download style="margin-right: 1rem;">
                        📄 <?php esc_html_e('Download PDF', 'coloringhub'); ?>
                    </a>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-outline">
                        <?php esc_html_e('Browse More Pages', 'coloringhub'); ?>
                    </a>
                </div>
            </section>
            <?php endif; ?>
            
        </article><!-- #post-<?php the_ID(); ?> -->
        
        <!-- Post Navigation -->
        <nav class="post-navigation section" style="border-top: 1px solid var(--border-color);">
            <div class="container">
                <div class="grid grid-2" style="gap: 2rem;">
                    <?php
                    $prev_post = get_previous_post();
                    $next_post = get_next_post();
                    ?>
                    
                    <div class="nav-previous">
                        <?php if ($prev_post) : ?>
                            <a href="<?php echo esc_url(get_permalink($prev_post)); ?>" class="post-nav-link">
                                <span class="nav-direction">← <?php esc_html_e('Previous', 'coloringhub'); ?></span>
                                <span class="nav-title"><?php echo esc_html($prev_post->post_title); ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="nav-next" style="text-align: right;">
                        <?php if ($next_post) : ?>
                            <a href="<?php echo esc_url(get_permalink($next_post)); ?>" class="post-nav-link">
                                <span class="nav-direction"><?php esc_html_e('Next', 'coloringhub'); ?> →</span>
                                <span class="nav-title"><?php echo esc_html($next_post->post_title); ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Related Posts -->
        <?php
        $related_posts = new WP_Query(array(
            'posts_per_page' => 3,
            'post__not_in' => array(get_the_ID()),
            'orderby' => 'rand',
            'meta_query' => array(
                array(
                    'key' => '_thumbnail_id',
                    'compare' => 'EXISTS'
                ),
            ),
        ));
        
        if ($related_posts->have_posts()) :
        ?>
        <section class="related-posts section" style="background: var(--bg-light);">
            <div class="container">
                <h2 class="section-title"><?php esc_html_e('You Might Also Like', 'coloringhub'); ?></h2>
                
                <div class="grid grid-3">
                    <?php
                    while ($related_posts->have_posts()) :
                        $related_posts->the_post();
                    ?>
                        <article class="card">
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('coloringhub-card', array('class' => 'card-image', 'loading' => 'lazy')); ?>
                                </a>
                            <?php endif; ?>
                            
                            <div class="card-content">
                                <h3 class="card-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                
                                <p class="card-description">
                                    <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                                </p>
                                
                                <?php
                                $related_download = coloringhub_get_download_link(get_the_content());
                                if ($related_download) :
                                ?>
                                    <a href="<?php echo esc_url($related_download); ?>" class="btn btn-primary" download>
                                        📄 <?php esc_html_e('Download', 'coloringhub'); ?>
                                    </a>
                                <?php else : ?>
                                    <a href="<?php the_permalink(); ?>" class="btn btn-outline">
                                        <?php esc_html_e('View', 'coloringhub'); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
        <?php
        wp_reset_postdata();
        endif;
        ?>
        
        <!-- Comments -->
        <?php
        if (comments_open() || get_comments_number()) :
        ?>
        <section class="comments-section section">
            <div class="container">
                <div style="max-width: 800px; margin: 0 auto;">
                    <?php comments_template(); ?>
                </div>
            </div>
        </section>
        <?php endif; ?>
        
    <?php endwhile; ?>
</main><!-- #main -->

<style>
.post-nav-link {
    display: block;
    padding: 1rem;
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    text-decoration: none;
    transition: all 0.2s ease;
}

.post-nav-link:hover {
    border-color: var(--primary-color);
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

.nav-direction {
    display: block;
    font-size: 0.875rem;
    color: var(--text-light);
    margin-bottom: 0.25rem;
}

.nav-title {
    display: block;
    font-weight: 600;
    color: var(--text-dark);
}

.post-nav-link:hover .nav-title {
    color: var(--primary-color);
}
</style>

<?php get_footer(); ?>
