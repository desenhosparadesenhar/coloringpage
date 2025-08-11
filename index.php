<?php
/**
 * The main template file
 *
 * @package ColoringHub
 */

get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        
        <?php if (have_posts()) : ?>
            
            <!-- Page Header -->
            <header class="page-header" style="text-align: center; padding: 3rem 0;">
                <?php if (is_home() && !is_front_page()) : ?>
                    <h1 class="page-title"><?php single_post_title(); ?></h1>
                <?php elseif (is_search()) : ?>
                    <h1 class="page-title">
                        <?php printf(esc_html__('Search Results for: %s', 'coloringhub'), '<span>' . get_search_query() . '</span>'); ?>
                    </h1>
                <?php elseif (is_archive()) : ?>
                    <h1 class="page-title"><?php the_archive_title(); ?></h1>
                    <?php the_archive_description('<div class="archive-description">', '</div>'); ?>
                <?php else : ?>
                    <h1 class="page-title"><?php esc_html_e('Latest Posts', 'coloringhub'); ?></h1>
                    <p class="page-description"><?php esc_html_e('Discover our newest coloring pages and creative content.', 'coloringhub'); ?></p>
                <?php endif; ?>
            </header>
            
            <!-- Posts Grid -->
            <div class="grid grid-3">
                <?php
                while (have_posts()) :
                    the_post();
                ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('card'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('coloringhub-card', array('class' => 'card-image', 'loading' => 'lazy')); ?>
                            </a>
                        <?php endif; ?>
                        
                        <div class="card-content">
                            <div class="card-meta">
                                <time datetime="<?php echo get_the_date('c'); ?>">
                                    <?php echo get_the_date(); ?>
                                </time>
                                
                                <?php
                                $categories = get_the_category();
                                if (!empty($categories)) :
                                ?>
                                    <span class="category">
                                        <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>">
                                            <?php echo esc_html($categories[0]->name); ?>
                                        </a>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <h2 class="card-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            
                            <div class="card-description">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <?php
                            $download_link = coloringhub_get_download_link(get_the_content());
                            if ($download_link) :
                            ?>
                                <a href="<?php echo esc_url($download_link); ?>" class="btn btn-primary" download>
                                    📄 <?php esc_html_e('Download PDF', 'coloringhub'); ?>
                                </a>
                            <?php else : ?>
                                <a href="<?php the_permalink(); ?>" class="btn btn-outline">
                                    <?php esc_html_e('Read More', 'coloringhub'); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            
            <!-- Pagination -->
            <div style="margin-top: 3rem;">
                <?php coloringhub_post_navigation(); ?>
            </div>
            
        <?php else : ?>
            
            <!-- No Posts Found -->
            <section class="no-results" style="text-align: center; padding: 4rem 0;">
                <h1><?php esc_html_e('Nothing here', 'coloringhub'); ?></h1>
                
                <?php if (is_search()) : ?>
                    <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with different keywords.', 'coloringhub'); ?></p>
                    
                    <!-- Search Form -->
                    <div style="max-width: 400px; margin: 2rem auto;">
                        <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                            <input type="search" 
                                   placeholder="<?php esc_attr_e('Search again...', 'coloringhub'); ?>" 
                                   value="<?php echo get_search_query(); ?>" 
                                   name="s" 
                                   required />
                            <button type="submit">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8"/>
                                    <path d="m21 21-4.35-4.35"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                    
                <?php else : ?>
                    <p><?php esc_html_e('It looks like nothing was found at this location. Maybe try a search?', 'coloringhub'); ?></p>
                    
                    <!-- Search Form -->
                    <div style="max-width: 400px; margin: 2rem auto;">
                        <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                            <input type="search" 
                                   placeholder="<?php esc_attr_e('Search coloring pages...', 'coloringhub'); ?>" 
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
                    </div>
                    
                    <!-- Popular Tags -->
                    <div class="popular-tags" style="margin-top: 2rem;">
                        <p style="margin-bottom: 1rem; color: var(--text-light);"><?php esc_html_e('Try searching for:', 'coloringhub'); ?></p>
                        <?php
                        $keywords = get_theme_mod('site_keywords', 'free printable coloring pages, dibujos para colorear, Hello Kitty coloring sheets, Elmo pages');
                        $keywords_array = explode(', ', $keywords);
                        
                        foreach (array_slice($keywords_array, 0, 4) as $keyword) :
                        ?>
                            <span class="tag-badge" role="button" tabindex="0" 
                                  onclick="document.querySelector('.search-form input').value='<?php echo esc_js($keyword); ?>'; document.querySelector('.search-form').submit();"
                                  onkeydown="if(event.key==='Enter'||event.key===' '){this.click();}">
                                <?php echo esc_html($keyword); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                    
                <?php endif; ?>
                
                <div style="margin-top: 2rem;">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                        <?php esc_html_e('Back to Homepage', 'coloringhub'); ?>
                    </a>
                </div>
            </section>
            
        <?php endif; ?>
        
    </div>
</main><!-- #main -->

<?php get_footer(); ?>
