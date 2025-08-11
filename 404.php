<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package ColoringHub
 */

get_header(); ?>

<main id="primary" class="site-main">
    <section class="error-404 not-found">
        <div class="container">
            
            <!-- 404 Header -->
            <div style="text-align: center; padding: 4rem 0;">
                <div style="font-size: 8rem; margin-bottom: 1rem;">🎨</div>
                <h1 style="font-size: 4rem; margin-bottom: 1rem; color: var(--primary-color);">404</h1>
                <h2 style="margin-bottom: 2rem;"><?php esc_html_e('Oops! Page Not Found', 'coloringhub'); ?></h2>
                <p style="font-size: 1.125rem; color: var(--text-light); max-width: 600px; margin: 0 auto 3rem;">
                    <?php esc_html_e('It looks like the coloring page you\'re looking for has wandered off! Don\'t worry, we have plenty of other amazing coloring pages waiting for you.', 'coloringhub'); ?>
                </p>
            </div>
            
            <!-- Search Section -->
            <div style="max-width: 500px; margin: 0 auto 4rem;">
                <h3 style="text-align: center; margin-bottom: 1.5rem;"><?php esc_html_e('Search for Coloring Pages', 'coloringhub'); ?></h3>
                
                <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                    <input type="search" 
                           placeholder="<?php esc_attr_e('Search for free printable coloring pages...', 'coloringhub'); ?>" 
                           value="" 
                           name="s" 
                           required />
                    <button type="submit">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </button>
                </form>
                
                <!-- Popular Search Tags -->
                <div class="popular-tags" style="margin-top: 2rem;">
                    <p style="text-align: center; margin-bottom: 1rem; color: var(--text-light);"><?php esc_html_e('Popular searches:', 'coloringhub'); ?></p>
                    <?php
                    $keywords = get_theme_mod('site_keywords', 'free printable coloring pages, dibujos para colorear, Hello Kitty coloring sheets, Elmo pages, mandala para colorear PDF');
                    $keywords_array = explode(', ', $keywords);
                    
                    foreach (array_slice($keywords_array, 0, 5) as $keyword) :
                    ?>
                        <span class="tag-badge" role="button" tabindex="0" 
                              onclick="document.querySelector('.search-form input').value='<?php echo esc_js($keyword); ?>'; document.querySelector('.search-form').submit();"
                              onkeydown="if(event.key==='Enter'||event.key===' '){this.click();}">
                            <?php echo esc_html($keyword); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Featured Content -->
            <div style="margin-bottom: 4rem;">
                <h3 style="text-align: center; margin-bottom: 2rem;"><?php esc_html_e('Browse Our Popular Coloring Pages', 'coloringhub'); ?></h3>
                
                <div class="grid grid-3">
                    <?php
                    // Get recent posts with featured images
                    $featured_posts = new WP_Query(array(
                        'posts_per_page' => 6,
                        'post_status' => 'publish',
                        'meta_query' => array(
                            array(
                                'key' => '_thumbnail_id',
                                'compare' => 'EXISTS'
                            ),
                        ),
                        'orderby' => 'comment_count',
                        'order' => 'DESC'
                    ));
                    
                    if ($featured_posts->have_posts()) :
                        while ($featured_posts->have_posts()) :
                            $featured_posts->the_post();
                    ?>
                            <article class="card">
                                <?php if (has_post_thumbnail()) : ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('coloringhub-card', array('class' => 'card-image', 'loading' => 'lazy')); ?>
                                    </a>
                                <?php endif; ?>
                                
                                <div class="card-content">
                                    <h4 class="card-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h4>
                                    
                                    <p class="card-description">
                                        <?php echo wp_trim_words(get_the_excerpt(), 12); ?>
                                    </p>
                                    
                                    <?php
                                    $download_link = coloringhub_get_download_link(get_the_content());
                                    if ($download_link) :
                                    ?>
                                        <a href="<?php echo esc_url($download_link); ?>" class="btn btn-primary" download>
                                            📄 <?php esc_html_e('Download', 'coloringhub'); ?>
                                        </a>
                                    <?php else : ?>
                                        <a href="<?php the_permalink(); ?>" class="btn btn-outline">
                                            <?php esc_html_e('View', 'coloringhub'); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </article>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        // Fallback content if no posts
                    ?>
                        <div style="grid-column: 1 / -1; text-align: center; padding: 2rem;">
                            <p style="color: var(--text-light);"><?php esc_html_e('No coloring pages available yet. Check back soon!', 'coloringhub'); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Navigation Links -->
            <div style="text-align: center; padding: 2rem 0; border-top: 1px solid var(--border-color);">
                <h3 style="margin-bottom: 2rem;"><?php esc_html_e('Quick Links', 'coloringhub'); ?></h3>
                
                <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 1rem;">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                        ���� <?php esc_html_e('Home', 'coloringhub'); ?>
                    </a>
                    
                    <?php if (has_nav_menu('primary')) : ?>
                        <?php
                        $menu_items = wp_get_nav_menu_items(get_nav_menu_locations()['primary']);
                        if ($menu_items) :
                            foreach (array_slice($menu_items, 0, 3) as $item) :
                        ?>
                                <a href="<?php echo esc_url($item->url); ?>" class="btn btn-outline">
                                    <?php echo esc_html($item->title); ?>
                                </a>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    <?php else : ?>
                        <a href="<?php echo esc_url(home_url('/about/')); ?>" class="btn btn-outline">
                            📖 <?php esc_html_e('About', 'coloringhub'); ?>
                        </a>
                        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-outline">
                            📧 <?php esc_html_e('Contact', 'coloringhub'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Help Section -->
            <div style="background: var(--bg-light); padding: 3rem; border-radius: 1rem; text-align: center; margin-top: 2rem;">
                <h3 style="margin-bottom: 1rem;"><?php esc_html_e('Need Help?', 'coloringhub'); ?></h3>
                <p style="color: var(--text-light); margin-bottom: 2rem;">
                    <?php esc_html_e('If you were looking for a specific coloring page or came here from a link, please let us know so we can help you find what you\'re looking for.', 'coloringhub'); ?>
                </p>
                
                <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 1rem;">
                    <?php if (get_theme_mod('social_facebook')) : ?>
                        <a href="<?php echo esc_url(get_theme_mod('social_facebook')); ?>" target="_blank" rel="noopener" class="btn btn-outline">
                            📘 <?php esc_html_e('Facebook', 'coloringhub'); ?>
                        </a>
                    <?php endif; ?>
                    
                    <?php if (get_theme_mod('social_twitter')) : ?>
                        <a href="<?php echo esc_url(get_theme_mod('social_twitter')); ?>" target="_blank" rel="noopener" class="btn btn-outline">
                            🐦 <?php esc_html_e('Twitter', 'coloringhub'); ?>
                        </a>
                    <?php endif; ?>
                    
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-outline">
                        📧 <?php esc_html_e('Contact Us', 'coloringhub'); ?>
                    </a>
                </div>
            </div>
            
        </div>
    </section>
</main><!-- #main -->

<script>
// Add some interactive fun to the 404 page
document.addEventListener('DOMContentLoaded', function() {
    const emoji = document.querySelector('div[style*="font-size: 8rem"]');
    if (emoji) {
        emoji.style.cursor = 'pointer';
        emoji.style.transition = 'transform 0.3s ease';
        
        emoji.addEventListener('click', function() {
            this.style.transform = 'rotate(360deg) scale(1.1)';
            setTimeout(() => {
                this.style.transform = 'rotate(0deg) scale(1)';
            }, 300);
        });
    }
});
</script>

<?php get_footer(); ?>
