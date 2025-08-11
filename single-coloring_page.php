<?php
/**
 * Single Coloring Page Template
 *
 * @package ColoringHub
 */

get_header(); ?>

<main id="primary" class="site-main">
    <?php while (have_posts()) : the_post(); 
        $post_id = get_the_ID();
        $categories = get_the_terms($post_id, 'coloring_category');
        $tags = get_the_terms($post_id, 'coloring_tag');
        $difficulty = get_post_meta($post_id, 'difficulty_level', true);
        $pdf_download = get_post_meta($post_id, 'pdf_download', true);
        $download_count = coloringhub_get_download_count($post_id);
    ?>
    
    <!-- HERO SECTION -->
    <section style="padding: 2rem 1rem; background: linear-gradient(to bottom, rgb(253, 242, 248), rgb(243, 232, 255));">
        <div style="max-width: 1200px; margin: 0 auto;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center;">
                
                <!-- IMAGE SIDE -->
                <div style="position: relative;">
                    <?php if (has_post_thumbnail()) : ?>
                        <div style="border-radius: 1rem; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
                            <?php the_post_thumbnail('coloringhub-featured', array(
                                'alt' => get_the_title() . ' - ' . esc_attr__('Free printable coloring page', 'coloringhub'),
                                'style' => 'width: 100%; height: auto; display: block;'
                            )); ?>
                        </div>
                    <?php else : ?>
                        <div style="width: 100%; aspect-ratio: 4/3; background: linear-gradient(135deg, #8b5cf6, #ec4899); border-radius: 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 4rem;">
                            🎨
                        </div>
                    <?php endif; ?>
                    
                    <!-- LABELS -->
                    <div style="position: absolute; top: 1rem; left: 1rem; display: flex; flex-direction: column; gap: 0.5rem;">
                        <?php if ($categories && !is_wp_error($categories)) : ?>
                            <span style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; background: rgba(139, 92, 246, 0.9); color: white; border-radius: 9999px; font-size: 0.875rem; font-weight: 600;">
                                <?php echo esc_html($categories[0]->name); ?>
                            </span>
                        <?php endif; ?>
                        
                        <?php if ($difficulty) : ?>
                            <span style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.9); color: #374151; border-radius: 9999px; font-size: 0.875rem; font-weight: 600; text-transform: capitalize;">
                                <?php echo esc_html($difficulty); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- CONTENT SIDE -->
                <div>
                    <h1 style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 700; color: #1f2937; margin-bottom: 1rem; line-height: 1.2;">
                        <?php the_title(); ?>
                    </h1>
                    
                    <div style="display: flex; align-items: center; gap: 2rem; margin-bottom: 1.5rem; font-size: 0.875rem; color: #6b7280;">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7,10 12,15 17,10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            <span><?php echo number_format($download_count); ?> <?php _e('downloads', 'coloringhub'); ?></span>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12,6 12,12 16,14"/>
                            </svg>
                            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                <?php echo esc_html(get_the_date()); ?>
                            </time>
                        </div>
                    </div>
                    
                    <?php if (get_the_excerpt()) : ?>
                    <p style="font-size: 1.125rem; color: #6b7280; margin-bottom: 2rem; line-height: 1.6;">
                        <?php the_excerpt(); ?>
                    </p>
                    <?php endif; ?>
                    
                    <!-- ACTION BUTTONS -->
                    <div style="display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap;">
                        <?php if ($pdf_download) : ?>
                            <!-- Download & Print Button -->
                            <a href="<?php echo esc_url($pdf_download); ?>"
                               style="display: inline-flex; align-items: center; justify-content: center; gap: 0.75rem; padding: 1rem 2rem; background: #8b5cf6; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: all 0.2s ease; text-decoration: none; font-size: 1rem;"
                               onmouseover="this.style.background='#7c3aed'; this.style.transform='translateY(-2px)'"
                               onmouseout="this.style.background='#8b5cf6'; this.style.transform='translateY(0)'"
                               download
                               onclick="coloringHubIncrementDownload(<?php echo esc_js($post_id); ?>)">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7,10 12,15 17,10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                                <?php _e('Download & Print', 'coloringhub'); ?>
                            </a>

                            <!-- View Button -->
                            <a href="<?php echo esc_url($pdf_download); ?>"
                               style="display: inline-flex; align-items: center; justify-content: center; gap: 0.75rem; padding: 1rem 2rem; background: #10b981; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: all 0.2s ease; text-decoration: none; font-size: 1rem;"
                               onmouseover="this.style.background='#059669'; this.style.transform='translateY(-2px)'"
                               onmouseout="this.style.background='#10b981'; this.style.transform='translateY(0)'"
                               target="_blank"
                               onclick="coloringHubIncrementDownload(<?php echo esc_js($post_id); ?>)">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <?php _e('View', 'coloringhub'); ?>
                            </a>
                        <?php else : ?>
                            <button onclick="alert('No PDF URL configured for this coloring page. Please contact admin.');"
                                    style="display: inline-flex; align-items: center; justify-content: center; gap: 0.75rem; padding: 1rem 2rem; background: #6b7280; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: all 0.2s ease; font-size: 1rem;"
                                    disabled>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7,10 12,15 17,10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                                <?php _e('No PDF Available', 'coloringhub'); ?>
                            </button>
                        <?php endif; ?>
                    </div>
                    
                    <!-- TAGS -->
                    <?php if ($tags && !is_wp_error($tags)) : ?>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                        <?php foreach ($tags as $tag) : ?>
                            <span style="display: inline-flex; align-items: center; padding: 0.375rem 0.75rem; background: #f3f4f6; color: #6b7280; border-radius: 9999px; font-size: 0.875rem;">
                                #<?php echo esc_html($tag->name); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CONTENT SECTION -->
    <?php if (trim(get_the_content())) : ?>
    <section style="padding: 3rem 1rem; background: white;">
        <div style="max-width: 800px; margin: 0 auto;">
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- RELATED POSTS -->
    <?php
    $related_args = array(
        'post_type' => 'coloring_page',
        'posts_per_page' => 6,
        'post_status' => 'publish',
        'post__not_in' => array($post_id),
    );
    
    if ($categories && !is_wp_error($categories)) {
        $category_ids = wp_list_pluck($categories, 'term_id');
        $related_args['tax_query'] = array(
            array(
                'taxonomy' => 'coloring_category',
                'field' => 'term_id',
                'terms' => $category_ids,
            ),
        );
    }
    
    $related_query = new WP_Query($related_args);
    
    if ($related_query->have_posts()) :
    ?>
    <section style="padding: 4rem 1rem; background: #f9fafb;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <h2 style="font-size: 2rem; font-weight: 700; color: #1f2937; margin-bottom: 2rem; text-align: center;">
                <?php _e('More Coloring Pages You\'ll Love', 'coloringhub'); ?>
            </h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
                    <?php get_template_part('template-parts/page-card'); ?>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
    <?php 
        wp_reset_postdata();
    endif; 
    ?>
    
    <?php endwhile; ?>
</main>

<style>
@media (max-width: 768px) {
    section:first-child > div > div {
        grid-template-columns: 1fr !important;
        gap: 2rem !important;
    }
    
    section:first-child div[style*="flex"] {
        flex-direction: column !important;
        align-items: stretch !important;
    }
}

.entry-content img {
    max-width: 100%;
    height: auto;
    border-radius: 0.5rem;
    margin: 1rem 0;
}

.entry-content h2,
.entry-content h3,
.entry-content h4 {
    color: #1f2937;
    margin-top: 2rem;
    margin-bottom: 1rem;
}

.entry-content p {
    color: #6b7280;
    line-height: 1.7;
    margin-bottom: 1rem;
}

.entry-content a {
    color: #8b5cf6;
    text-decoration: underline;
}

.entry-content ul,
.entry-content ol {
    padding-left: 1.5rem;
    margin-bottom: 1rem;
}

.entry-content li {
    color: #6b7280;
    margin-bottom: 0.5rem;
}
</style>

<?php get_footer(); ?>
