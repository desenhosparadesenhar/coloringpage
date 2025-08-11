<?php
/**
 * Static Front Page Template - Fully Customizable Homepage
 *
 * @package ColoringHub
 */

get_header(); ?>

<main id="primary" class="site-main">
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <?php echo esc_html(get_theme_mod('hero_title', __('Discover Free Printable Coloring Pages for Kids and Adults!', 'coloringhub'))); ?>
                </h1>
                <p class="hero-subtitle">
                    <?php echo esc_html(get_theme_mod('hero_subtitle', __('Explore free printable coloring pages for all ages. From kids\' favorites to intricate designs for adults, start your coloring fun now!', 'coloringhub'))); ?>
                </p>
                
                <!-- Search Form -->
                <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
                    <input type="search" 
                           placeholder="<?php esc_attr_e('Search for free printable coloring pages...', 'coloringhub'); ?>" 
                           value="<?php echo get_search_query(); ?>" 
                           name="s" 
                           required 
                           aria-label="<?php esc_attr_e('Search', 'coloringhub'); ?>" />
                    <button type="submit" aria-label="<?php esc_attr_e('Search', 'coloringhub'); ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </button>
                </form>
                
                <!-- Popular Tags -->
                <div class="popular-tags">
                    <?php
                    $popular_tags = get_theme_mod('popular_tags_list', 'Mermaid, Mario, Hello Kitty, My Melody, Pokémon, Barbie, Christmas, Animals, Flowers, Dinosaurs');
                    $tags_array = array_map('trim', explode(',', $popular_tags));
                    
                    foreach (array_slice($tags_array, 0, 10) as $tag) :
                        if (!empty($tag)) :
                    ?>
                        <span class="tag-badge" role="button" tabindex="0" 
                              onclick="document.querySelector('.search-form input').value='<?php echo esc_js($tag); ?>'; document.querySelector('.search-form').submit();"
                              onkeydown="if(event.key==='Enter'||event.key===' '){this.click();}">
                            <?php echo esc_html($tag); ?>
                        </span>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Featured Cards Section -->
    <?php
    $has_featured_cards = false;
    for ($i = 1; $i <= 4; $i++) {
        if (get_theme_mod("featured_card_{$i}_image") || get_theme_mod("featured_card_{$i}_title")) {
            $has_featured_cards = true;
            break;
        }
    }
    
    if ($has_featured_cards) :
        $section_title = get_theme_mod('featured_cards_section_title');
    ?>
    <section class="section featured-cards-section">
        <div class="container">
            <?php if ($section_title) : ?>
                <h2 class="section-title"><?php echo esc_html($section_title); ?></h2>
            <?php endif; ?>
            
            <div class="grid grid-4">
                <?php for ($i = 1; $i <= 4; $i++) : 
                    $card_image = get_theme_mod("featured_card_{$i}_image");
                    $card_title = get_theme_mod("featured_card_{$i}_title");
                    $card_description = get_theme_mod("featured_card_{$i}_description");
                    $card_link = get_theme_mod("featured_card_{$i}_link", '#');
                    
                    if ($card_image || $card_title) :
                ?>
                    <div class="card featured-card">
                        <?php if ($card_image) : ?>
                            <a href="<?php echo esc_url($card_link); ?>">
                                <img src="<?php echo esc_url($card_image); ?>" 
                                     alt="<?php echo esc_attr($card_title); ?>"
                                     class="card-image"
                                     loading="lazy" />
                            </a>
                        <?php endif; ?>
                        
                        <div class="card-content">
                            <?php if ($card_title) : ?>
                                <h3 class="card-title">
                                    <a href="<?php echo esc_url($card_link); ?>"><?php echo esc_html($card_title); ?></a>
                                </h3>
                            <?php endif; ?>
                            
                            <?php if ($card_description) : ?>
                                <p class="card-description">
                                    <?php echo esc_html($card_description); ?>
                                </p>
                            <?php endif; ?>
                            
                            <a href="<?php echo esc_url($card_link); ?>" class="btn btn-outline">
                                <?php esc_html_e('Explore', 'coloringhub'); ?>
                            </a>
                        </div>
                    </div>
                <?php endif; endfor; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Sample Coloring Pages Section -->
    <section class="section sample-pages-section">
        <div class="container">
            <h2 class="section-title">
                <?php echo esc_html(get_theme_mod('sample_pages_section_title', __('Free Coloring Pages', 'coloringhub'))); ?>
            </h2>
            <p class="section-subtitle">
                <?php echo esc_html(get_theme_mod('sample_pages_section_subtitle', __('Hey, creative kids! Get ready to step into ColoringHub.com, the coolest corner on the internet for free coloring pages!', 'coloringhub'))); ?>
            </p>
            
            <div class="grid grid-3">
                <?php
                // Get featured coloring pages (either from customizer or admin settings)
                $featured_posts = get_option('coloringhub_featured_posts', []);
                $has_sample_pages = false;

                // If featured posts are set via admin, use those
                if (!empty($featured_posts)) {
                    $sample_query = new WP_Query(array(
                        'post_type' => 'coloring_page',
                        'post__in' => $featured_posts,
                        'posts_per_page' => 6,
                        'orderby' => 'post__in',
                        'post_status' => 'publish'
                    ));

                    if ($sample_query->have_posts()) :
                        $has_sample_pages = true;
                        while ($sample_query->have_posts()) : $sample_query->the_post();
                            $post_id = get_the_ID();
                            $categories = get_the_terms($post_id, 'coloring_category');
                            $category_name = $categories && !is_wp_error($categories) ? $categories[0]->name : __('General', 'coloringhub');
                            $pdf_download = get_post_meta($post_id, 'pdf_download', true);
                            $download_count = coloringhub_get_download_count($post_id);
                ?>
                    <article class="card sample-page-card">
                        <a href="<?php echo esc_url(home_url('/post/' . get_post_field('post_name', $post_id))); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('coloringhub-card', array(
                                    'class' => 'card-image',
                                    'loading' => 'lazy',
                                    'alt' => get_the_title() . ' - ' . esc_attr__('Free printable coloring page', 'coloringhub')
                                )); ?>
                            <?php else : ?>
                                <div class="card-image" style="height: 200px; background: var(--gradient-bg); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                                    🎨
                                </div>
                            <?php endif; ?>
                        </a>

                        <div class="card-content">
                            <div class="card-meta">
                                <span class="category-badge" style="background: var(--bg-light); color: var(--primary-color); padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 500;">
                                    <?php echo esc_html($category_name); ?>
                                </span>

                                <span class="download-available" style="color: #10b981; font-weight: 500; font-size: 0.875rem;">
                                    📄 <?php esc_html_e('PDF Available', 'coloringhub'); ?>
                                </span>
                            </div>

                            <h3 class="card-title">
                                <a href="<?php echo esc_url(home_url('/post/' . get_post_field('post_name', $post_id))); ?>"><?php the_title(); ?></a>
                            </h3>

                            <div class="card-actions" style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                                <?php if ($pdf_download) : ?>
                                    <a href="<?php echo esc_url($pdf_download); ?>"
                                       class="btn btn-primary"
                                       download
                                       style="flex: 1;"
                                       onclick="coloringHubIncrementDownload(<?php echo esc_js($post_id); ?>)">
                                        📄 <?php esc_html_e('Download', 'coloringhub'); ?>
                                    </a>
                                <?php endif; ?>

                                <a href="<?php echo esc_url(home_url('/post/' . get_post_field('post_name', $post_id))); ?>" class="btn btn-outline" style="flex: 1;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 0.25rem;">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                        <polyline points="7,10 12,15 17,10"/>
                                        <line x1="12" y1="15" x2="12" y2="3"/>
                                    </svg>
                                    <?php esc_html_e('Download & Print', 'coloringhub'); ?>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                } else {
                    // Fallback: try to get from customizer settings first, then use defaults
                    for ($i = 1; $i <= 6; $i++) :
                        $sample_image = get_theme_mod("sample_page_{$i}_image");
                        $sample_title = get_theme_mod("sample_page_{$i}_title");
                        $sample_category = get_theme_mod("sample_page_{$i}_category");
                        $sample_download = get_theme_mod("sample_page_{$i}_download", '#');
                        $sample_link = get_theme_mod("sample_page_{$i}_link", '#');

                        if ($sample_image || $sample_title) :
                            $has_sample_pages = true;
                    ?>
                        <article class="card sample-page-card">
                            <?php if ($sample_image) : ?>
                                <a href="<?php echo esc_url($sample_link); ?>">
                                    <img src="<?php echo esc_url($sample_image); ?>"
                                         alt="<?php echo esc_attr($sample_title); ?>"
                                         class="card-image"
                                         loading="lazy" />
                                </a>
                            <?php endif; ?>

                            <div class="card-content">
                                <div class="card-meta">
                                    <?php if ($sample_category) : ?>
                                        <span class="category-badge" style="background: var(--bg-light); color: var(--primary-color); padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 500;">
                                            <?php echo esc_html($sample_category); ?>
                                        </span>
                                    <?php endif; ?>

                                    <span class="download-available" style="color: #10b981; font-weight: 500; font-size: 0.875rem;">
                                        📄 <?php esc_html_e('PDF Available', 'coloringhub'); ?>
                                    </span>
                                </div>

                                <?php if ($sample_title) : ?>
                                    <h3 class="card-title">
                                        <a href="<?php echo esc_url($sample_link); ?>"><?php echo esc_html($sample_title); ?></a>
                                    </h3>
                                <?php endif; ?>

                                <div class="card-actions" style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                                    <?php if ($sample_download && $sample_download !== '#') : ?>
                                        <a href="<?php echo esc_url($sample_download); ?>" class="btn btn-primary" download style="flex: 1;">
                                            📄 <?php esc_html_e('Download', 'coloringhub'); ?>
                                        </a>
                                    <?php endif; ?>

                                    <a href="<?php echo esc_url($sample_link); ?>" class="btn btn-outline" style="flex: 1;">
                                        <?php esc_html_e('View', 'coloringhub'); ?>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endif; endfor;
                }

                if (!$has_sample_pages) : ?>
                    <!-- Default content when no sample pages are configured -->
                    <div class="card sample-page-card">
                        <div class="card-image" style="height: 200px; background: var(--gradient-bg); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                            🎨
                        </div>
                        <div class="card-content">
                            <div class="card-meta">
                                <span class="category-badge" style="background: var(--bg-light); color: var(--primary-color); padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 500;">
                                    <?php esc_html_e('Animals', 'coloringhub'); ?>
                                </span>
                                <span class="download-available" style="color: #10b981; font-weight: 500; font-size: 0.875rem;">
                                    📄 <?php esc_html_e('PDF Available', 'coloringhub'); ?>
                                </span>
                            </div>
                            <h3 class="card-title">
                                <a href="#"><?php esc_html_e('Sample Coloring Page', 'coloringhub'); ?></a>
                            </h3>
                            <div class="card-actions" style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                                <a href="#" class="btn btn-primary" style="flex: 1;">
                                    📄 <?php esc_html_e('Download', 'coloringhub'); ?>
                                </a>
                                <a href="#" class="btn btn-outline" style="flex: 1;">
                                    <?php esc_html_e('View', 'coloringhub'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card sample-page-card">
                        <div class="card-image" style="height: 200px; background: var(--gradient-bg); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                            🌸
                        </div>
                        <div class="card-content">
                            <div class="card-meta">
                                <span class="category-badge" style="background: var(--bg-light); color: var(--primary-color); padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 500;">
                                    <?php esc_html_e('Flowers', 'coloringhub'); ?>
                                </span>
                                <span class="download-available" style="color: #10b981; font-weight: 500; font-size: 0.875rem;">
                                    📄 <?php esc_html_e('PDF Available', 'coloringhub'); ?>
                                </span>
                            </div>
                            <h3 class="card-title">
                                <a href="#"><?php esc_html_e('Beautiful Flowers', 'coloringhub'); ?></a>
                            </h3>
                            <div class="card-actions" style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                                <a href="#" class="btn btn-primary" style="flex: 1;">
                                    📄 <?php esc_html_e('Download', 'coloringhub'); ?>
                                </a>
                                <a href="#" class="btn btn-outline" style="flex: 1;">
                                    <?php esc_html_e('View', 'coloringhub'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card sample-page-card">
                        <div class="card-image" style="height: 200px; background: var(--gradient-bg); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                            🦄
                        </div>
                        <div class="card-content">
                            <div class="card-meta">
                                <span class="category-badge" style="background: var(--bg-light); color: var(--primary-color); padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 500;">
                                    <?php esc_html_e('Fantasy', 'coloringhub'); ?>
                                </span>
                                <span class="download-available" style="color: #10b981; font-weight: 500; font-size: 0.875rem;">
                                    📄 <?php esc_html_e('PDF Available', 'coloringhub'); ?>
                                </span>
                            </div>
                            <h3 class="card-title">
                                <a href="#"><?php esc_html_e('Magic Unicorn', 'coloringhub'); ?></a>
                            </h3>
                            <div class="card-actions" style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                                <a href="#" class="btn btn-primary" style="flex: 1;">
                                    📄 <?php esc_html_e('Download', 'coloringhub'); ?>
                                </a>
                                <a href="#" class="btn btn-outline" style="flex: 1;">
                                    <?php esc_html_e('View', 'coloringhub'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card sample-page-card">
                        <div class="card-image" style="height: 200px; background: var(--gradient-bg); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                            🚗
                        </div>
                        <div class="card-content">
                            <div class="card-meta">
                                <span class="category-badge" style="background: var(--bg-light); color: var(--primary-color); padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 500;">
                                    <?php esc_html_e('Vehicles', 'coloringhub'); ?>
                                </span>
                                <span class="download-available" style="color: #10b981; font-weight: 500; font-size: 0.875rem;">
                                    📄 <?php esc_html_e('PDF Available', 'coloringhub'); ?>
                                </span>
                            </div>
                            <h3 class="card-title">
                                <a href="#"><?php esc_html_e('Cool Cars', 'coloringhub'); ?></a>
                            </h3>
                            <div class="card-actions" style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                                <a href="#" class="btn btn-primary" style="flex: 1;">
                                    📄 <?php esc_html_e('Download', 'coloringhub'); ?>
                                </a>
                                <a href="#" class="btn btn-outline" style="flex: 1;">
                                    <?php esc_html_e('View', 'coloringhub'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card sample-page-card">
                        <div class="card-image" style="height: 200px; background: var(--gradient-bg); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                            🌊
                        </div>
                        <div class="card-content">
                            <div class="card-meta">
                                <span class="category-badge" style="background: var(--bg-light); color: var(--primary-color); padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 500;">
                                    <?php esc_html_e('Ocean', 'coloringhub'); ?>
                                </span>
                                <span class="download-available" style="color: #10b981; font-weight: 500; font-size: 0.875rem;">
                                    📄 <?php esc_html_e('PDF Available', 'coloringhub'); ?>
                                </span>
                            </div>
                            <h3 class="card-title">
                                <a href="#"><?php esc_html_e('Ocean Adventure', 'coloringhub'); ?></a>
                            </h3>
                            <div class="card-actions" style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                                <a href="#" class="btn btn-primary" style="flex: 1;">
                                    📄 <?php esc_html_e('Download', 'coloringhub'); ?>
                                </a>
                                <a href="#" class="btn btn-outline" style="flex: 1;">
                                    <?php esc_html_e('View', 'coloringhub'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card sample-page-card">
                        <div class="card-image" style="height: 200px; background: var(--gradient-bg); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                            🚀
                        </div>
                        <div class="card-content">
                            <div class="card-meta">
                                <span class="category-badge" style="background: var(--bg-light); color: var(--primary-color); padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 500;">
                                    <?php esc_html_e('Space', 'coloringhub'); ?>
                                </span>
                                <span class="download-available" style="color: #10b981; font-weight: 500; font-size: 0.875rem;">
                                    📄 <?php esc_html_e('PDF Available', 'coloringhub'); ?>
                                </span>
                            </div>
                            <h3 class="card-title">
                                <a href="#"><?php esc_html_e('Space Explorer', 'coloringhub'); ?></a>
                            </h3>
                            <div class="card-actions" style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                                <a href="#" class="btn btn-primary" style="flex: 1;">
                                    📄 <?php esc_html_e('Download', 'coloringhub'); ?>
                                </a>
                                <a href="#" class="btn btn-outline" style="flex: 1;">
                                    <?php esc_html_e('View', 'coloringhub'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- View All Button -->
            <div style="text-align: center; margin-top: 3rem;">
                <a href="<?php echo esc_url(home_url('/coloring-pages/')); ?>" class="btn btn-primary" style="padding: 1rem 2rem;">
                    <?php esc_html_e('View All Coloring Pages', 'coloringhub'); ?>
                </a>
            </div>
        </div>
    </section>
    
    <!-- Page Content (if any Gutenberg content exists) -->
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            if (trim(get_the_content())) :
    ?>
            <section class="page-content section">
                <div class="container">
                    <div style="max-width: 800px; margin: 0 auto;">
                        <?php the_content(); ?>
                    </div>
                </div>
            </section>
    <?php
            endif;
        endwhile;
    endif;
    ?>
    
    <!-- SEO Content Section -->
    <section class="section seo-content-section" style="background: var(--bg-light);">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <h2><?php esc_html_e('Free Printable Coloring Pages for Everyone', 'coloringhub'); ?></h2>
                <p>
                    <?php esc_html_e('Welcome to ColoringHub - your ultimate destination for', 'coloringhub'); ?>
                    <strong><?php esc_html_e('free printable coloring pages', 'coloringhub'); ?></strong>! 
                    <?php esc_html_e('Whether you\'re looking for', 'coloringhub'); ?>
                    <strong><?php esc_html_e('Hello Kitty coloring sheets', 'coloringhub'); ?></strong>, 
                    <strong><?php esc_html_e('Mermaid pages', 'coloringhub'); ?></strong>, 
                    <?php esc_html_e('or beautiful', 'coloringhub'); ?>
                    <strong><?php esc_html_e('Mario coloring PDF', 'coloringhub'); ?></strong> 
                    <?php esc_html_e('files, we have something for everyone.', 'coloringhub'); ?>
                </p>
                <p>
                    <?php esc_html_e('Our collection includes', 'coloringhub'); ?>
                    <strong><?php esc_html_e('dibujos para colorear', 'coloringhub'); ?></strong> 
                    <?php esc_html_e('suitable for all ages. From simple designs perfect for toddlers to intricate patterns that challenge adults, our', 'coloringhub'); ?>
                    <strong><?php esc_html_e('coloring pages for kids and adults', 'coloringhub'); ?></strong> 
                    <?php esc_html_e('provide hours of creative fun and relaxation.', 'coloringhub'); ?>
                </p>
                <p>
                    <?php esc_html_e('All our coloring pages are completely free to download and print. Simply click the download button on any page to get your high-quality PDF file instantly!', 'coloringhub'); ?>
                </p>
            </div>
        </div>
    </section>
    
</main><!-- #main -->

<style>
/* Additional styles for the static homepage */
.featured-cards-section {
    background: var(--white);
}

.sample-pages-section {
    background: var(--white);
}

.featured-card {
    border: 1px solid var(--border-color);
    transition: all 0.3s ease;
}

.featured-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-lg);
}

.sample-page-card {
    position: relative;
    overflow: hidden;
}

.category-badge {
    display: inline-block;
}

.card-actions {
    margin-top: 1rem;
}

.card-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    flex-wrap: wrap;
    gap: 0.5rem;
}

@media (max-width: 768px) {
    .card-actions {
        flex-direction: column;
    }
    
    .card-actions .btn {
        width: 100%;
    }
    
    .grid-4 {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .grid-4 {
        grid-template-columns: 1fr;
    }
    
    .card-meta {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* Popular tags enhanced styling */
.popular-tags {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.5rem;
    margin-top: 2rem;
}

.tag-badge {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    padding: 0.75rem 1.25rem;
    border-radius: 2rem;
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--text-dark);
    transition: all 0.3s ease;
    cursor: pointer;
    border: 2px solid transparent;
    text-transform: capitalize;
}

.tag-badge:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-2px);
    box-shadow: var(--shadow);
    border-color: var(--primary-color);
}

.seo-content-section {
    border-top: 1px solid var(--border-color);
}

.seo-content-section h2 {
    margin-bottom: 2rem;
}

.seo-content-section p {
    font-size: 1.125rem;
    line-height: 1.7;
    margin-bottom: 1.5rem;
}

.seo-content-section strong {
    color: var(--primary-color);
    font-weight: 600;
}
</style>

<?php get_footer(); ?>
