<?php
/**
 * Template Name: Printables Archive
 * Template for displaying all printables at /printables
 *
 * @package ColoringHub
 */

get_header(); ?>

<main id="primary" class="site-main">
    
    <!-- PAGE HEADER START -->
    <section style="padding: 4rem 1rem; background: linear-gradient(to bottom, rgb(253, 242, 248), rgb(243, 232, 255));">
        <div style="max-width: 1024px; margin: 0 auto; text-align: center;">
            <h1 style="font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 700; color: #1f2937; margin-bottom: 1rem;">
                <?php _e('Free Printables', 'coloringhub'); ?>
            </h1>
            <p style="font-size: 1.125rem; color: #6b7280; margin-bottom: 2rem; max-width: 768px; margin-left: auto; margin-right: auto;">
                <?php _e('Discover our amazing collection of free printable worksheets, templates, planners, and more. Everything you need for educational fun and creativity!', 'coloringhub'); ?>
            </p>
            
            <!-- SEARCH BAR -->
            <div style="position: relative; max-width: 32rem; margin: 0 auto 1.5rem;">
                <form role="search" method="get" action="<?php echo esc_url(home_url('/printables/')); ?>" style="display: flex; gap: 0.5rem;">
                    <input type="search" 
                           name="s"
                           value="<?php echo get_search_query(); ?>"
                           placeholder="<?php _e('Search for Printables...', 'coloringhub'); ?>" 
                           style="flex: 1; padding: 0.75rem 1rem; border: 1px solid #e5e7eb; border-radius: 9999px; background: white; font-size: 1rem; outline: none; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); transition: all 0.2s ease;"
                           onfocus="this.style.borderColor='#ec4899'; this.style.boxShadow='0 0 0 3px rgba(236, 72, 153, 0.1)'"
                           onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='0 1px 3px 0 rgba(0, 0, 0, 0.1)'" />
                    <button type="submit" 
                            style="display: inline-flex; align-items: center; justify-content: center; padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #ec4899, #8b5cf6); color: white; border: none; border-radius: 9999px; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); transition: all 0.2s ease;"
                            onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 10px 15px -3px rgba(0, 0, 0, 0.1)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px -1px rgba(0, 0, 0, 0.1)'">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </button>
                </form>
            </div>
            
            <!-- CATEGORY BADGES -->
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.75rem;">
                <?php
                $categories = get_terms(array(
                    'taxonomy' => 'printable_category',
                    'hide_empty' => true,
                    'number' => 8
                ));
                
                if ($categories && !is_wp_error($categories)) :
                    foreach ($categories as $category) :
                ?>
                <span style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); border-radius: 9999px; font-size: 0.875rem; font-weight: 600; color: #374151; cursor: pointer; transition: all 0.3s ease; border: 1px solid rgba(255, 255, 255, 0.4);"
                      onclick="document.querySelector('input[name=s]').value='<?php echo esc_js($category->name); ?>'; document.querySelector('form[role=search]').submit();"
                      onmouseover="this.style.background='#8b5cf6'; this.style.color='white'; this.style.transform='translateY(-2px) scale(1.05)'"
                      onmouseout="this.style.background='rgba(255, 255, 255, 0.8)'; this.style.color='#374151'; this.style.transform='translateY(0) scale(1)'">
                    <?php echo esc_html($category->name); ?>
                </span>
                <?php 
                    endforeach;
                else :
                    // Fallback categories if none exist
                    $fallback_categories = array('Worksheets', 'Templates', 'Planners', 'Cards', 'Educational', 'Crafts', 'Calendars', 'Labels');
                    foreach ($fallback_categories as $category) :
                ?>
                <span style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); border-radius: 9999px; font-size: 0.875rem; font-weight: 600; color: #374151; cursor: pointer; transition: all 0.3s ease; border: 1px solid rgba(255, 255, 255, 0.4);"
                      onclick="document.querySelector('input[name=s]').value='<?php echo esc_js($category); ?>'; document.querySelector('form[role=search]').submit();"
                      onmouseover="this.style.background='#8b5cf6'; this.style.color='white'; this.style.transform='translateY(-2px) scale(1.05)'"
                      onmouseout="this.style.background='rgba(255, 255, 255, 0.8)'; this.style.color='#374151'; this.style.transform='translateY(0) scale(1)'">
                    <?php echo esc_html($category); ?>
                </span>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </section>
    <!-- PAGE HEADER END -->
    
    <!-- CARD GRID START -->
    <section style="padding: 4rem 1rem; background: white;">
        <div style="max-width: 1536px; margin: 0 auto;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                
                <?php
                // Query actual printables from WordPress
                $search_query = get_search_query();
                $paged = get_query_var('paged') ? get_query_var('paged') : 1;
                $posts_per_page = get_option('coloringhub_posts_per_page', 12);
                
                $args = array(
                    'post_type' => 'printable',
                    'posts_per_page' => $posts_per_page,
                    'post_status' => 'publish',
                    'paged' => $paged,
                );
                
                if (!empty($search_query)) {
                    $args['s'] = $search_query;
                }
                
                $printables_query = new WP_Query($args);
                
                if ($printables_query->have_posts()) :
                    while ($printables_query->have_posts()) : $printables_query->the_post();
                        $post_id = get_the_ID();
                        $categories = get_the_terms($post_id, 'printable_category');
                        $category_name = $categories && !is_wp_error($categories) ? $categories[0]->name : __('General', 'coloringhub');
                        $pdf_download = get_post_meta($post_id, 'pdf_download', true);
                        $download_count = coloringhub_get_download_count($post_id);
                        $difficulty = get_post_meta($post_id, 'difficulty_level', true);
                        $printable_type = get_post_meta($post_id, 'printable_type', true);
                ?>
                
                <!-- CARD ITEM START -->
                <div style="border-radius: 0.5rem; border: 1px solid #e5e7eb; background: white; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); transition: all 0.3s ease; cursor: pointer; overflow: hidden;"
                     onmouseover="this.style.boxShadow='0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)'; this.style.transform='translateY(-4px)'"
                     onmouseout="this.style.boxShadow='0 1px 3px 0 rgba(0, 0, 0, 0.1)'; this.style.transform='translateY(0)'">
                    
                    <!-- CARD IMAGE CONTAINER -->
                    <div style="position: relative; overflow: hidden;">
                        <a href="<?php echo esc_url(home_url('/post/' . get_post_field('post_name', $post_id))); ?>" style="display: block;">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('coloringhub-card', array(
                                    'alt' => get_the_title() . ' - ' . esc_attr__('Free printable', 'coloringhub'),
                                    'style' => 'width: 100%; height: 16rem; object-fit: cover; transition: transform 0.3s ease;',
                                    'onmouseover' => "this.style.transform='scale(1.05)'",
                                    'onmouseout' => "this.style.transform='scale(1)'"
                                )); ?>
                            <?php else : ?>
                                <div style="width: 100%; height: 16rem; background: linear-gradient(135deg, #10b981, #059669); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                                    📄
                                </div>
                            <?php endif; ?>
                            <div style="position: absolute; inset: 0; background: rgba(0, 0, 0, 0); transition: all 0.3s ease;"
                                 onmouseover="this.style.background='rgba(0, 0, 0, 0.1)'"
                                 onmouseout="this.style.background='rgba(0, 0, 0, 0)'"></div>
                        </a>
                        
                        <!-- Type and Difficulty Badges -->
                        <div style="position: absolute; top: 0.5rem; left: 0.5rem; display: flex; flex-direction: column; gap: 0.25rem;">
                            <?php if ($printable_type) : ?>
                            <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.5rem; background: rgba(16, 185, 129, 0.9); color: white; border-radius: 0.375rem; font-size: 0.75rem; font-weight: 500; text-transform: capitalize;">
                                <?php echo esc_html($printable_type); ?>
                            </span>
                            <?php endif; ?>
                            
                            <?php if ($difficulty) : ?>
                            <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.5rem; background: rgba(255, 255, 255, 0.9); color: #374151; border-radius: 0.375rem; font-size: 0.75rem; font-weight: 500; text-transform: capitalize;">
                                <?php echo esc_html($difficulty); ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- CARD CONTENT -->
                    <div style="padding: 1rem;">
                        <!-- CATEGORY BADGE AND STATS -->
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.75rem; background: #ecfdf5; color: #059669; border-radius: 9999px; font-size: 0.75rem; font-weight: 500;">
                                <?php echo esc_html($category_name); ?>
                            </span>
                            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #6b7280;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7,10 12,15 17,10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                                <span data-download-count="<?php echo $post_id; ?>"><?php echo number_format($download_count); ?></span>
                            </div>
                        </div>
                        
                        <!-- CARD TITLE -->
                        <h3 style="font-weight: 600; color: #1f2937; margin-bottom: 0.75rem; font-size: 1.125rem;">
                            <a href="<?php echo esc_url(home_url('/post/' . get_post_field('post_name', $post_id))); ?>" style="text-decoration: none; color: inherit;">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        
                        <!-- EXCERPT -->
                        <?php if (get_the_excerpt()) : ?>
                        <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 1rem; line-height: 1.4;">
                            <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
                        </p>
                        <?php endif; ?>
                        
                        <!-- ACTION BUTTONS -->
                        <div style="display: flex; gap: 0.5rem; justify-content: center;">
                            <a href="<?php echo esc_url(home_url('/printables/' . get_post_field('post_name', $post_id))); ?>"
                               style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 0.375rem; font-weight: 600; cursor: pointer; transition: all 0.2s ease; text-decoration: none; box-shadow: 0 2px 4px rgba(16, 185, 129, 0.3);"
                               onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 8px rgba(16, 185, 129, 0.4)'"
                               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(16, 185, 129, 0.3)'">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7,10 12,15 17,10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                                <?php _e('Download & Print', 'coloringhub'); ?>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- CARD ITEM END -->
                
                <?php 
                    endwhile; 
                else : 
                ?>
                
                <!-- NO POSTS FOUND -->
                <div style="grid-column: 1 / -1; text-align: center; padding: 3rem 1rem;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">📄</div>
                    <h3 style="font-size: 1.5rem; font-weight: 600; color: #1f2937; margin-bottom: 1rem;">
                        <?php _e('No printables found', 'coloringhub'); ?>
                    </h3>
                    <p style="color: #6b7280; margin-bottom: 2rem;">
                        <?php if (!empty($search_query)) : ?>
                            <?php printf(__('No printables found for "%s". Try a different search term.', 'coloringhub'), esc_html($search_query)); ?>
                        <?php else : ?>
                            <?php _e('It looks like no printables have been added yet. Check back soon!', 'coloringhub'); ?>
                        <?php endif; ?>
                    </p>
                    <a href="<?php echo esc_url(home_url('/')); ?>" 
                       style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 1rem 2rem; background: linear-gradient(135deg, #8b5cf6, #ec4899); color: white; border: none; border-radius: 0.5rem; font-weight: 600; text-decoration: none; transition: all 0.2s ease;"
                       onmouseover="this.style.transform='translateY(-2px)'"
                       onmouseout="this.style.transform='translateY(0)'">
                        <?php _e('Back to Homepage', 'coloringhub'); ?>
                    </a>
                </div>
                
                <?php endif; ?>
                
            </div>
            
            <!-- PAGINATION -->
            <?php if ($printables_query->max_num_pages > 1) : ?>
            <div style="margin-top: 3rem; text-align: center;">
                <?php
                echo paginate_links(array(
                    'total' => $printables_query->max_num_pages,
                    'current' => $paged,
                    'format' => '?paged=%#%',
                    'show_all' => false,
                    'end_size' => 1,
                    'mid_size' => 2,
                    'prev_next' => true,
                    'prev_text' => __('« Previous', 'coloringhub'),
                    'next_text' => __('Next »', 'coloringhub'),
                    'type' => 'plain',
                ));
                ?>
            </div>
            <?php endif; ?>
            
            <?php wp_reset_postdata(); ?>
        </div>
    </section>
    <!-- CARD GRID END -->
    
    <!-- LOAD MORE SECTION START -->
    <section style="padding: 3rem 1rem; background: #f9fafb; text-align: center;">
        <div style="max-width: 1024px; margin: 0 auto;">
            <h3 style="font-size: 1.5rem; font-weight: 600; color: #1f2937; margin-bottom: 1rem;">
                <?php _e('Want to see more?', 'coloringhub'); ?>
            </h3>
            <p style="color: #6b7280; margin-bottom: 2rem;">
                <?php _e('We\'re constantly adding new printables to our collection. Check back regularly for fresh designs!', 'coloringhub'); ?>
            </p>
            <a href="<?php echo esc_url(home_url('/')); ?>"
               style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 1rem 2rem; background: linear-gradient(135deg, #8b5cf6, #ec4899); color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: all 0.2s ease; font-size: 1rem; text-decoration: none;"
               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 15px -3px rgba(0, 0, 0, 0.1)'"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-7a1 1 0 011-1h2a1 1 0 011 1v7a1 1 0 001 1h3a1 1 0 001-1V10"/>
                </svg>
                <?php _e('Back to Homepage', 'coloringhub'); ?>
            </a>
        </div>
    </section>
    <!-- LOAD MORE SECTION END -->
    
</main><!-- #main -->

<style>
/* Additional responsive styles */
@media (max-width: 768px) {
    .grid-responsive {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }
}

@media (max-width: 480px) {
    .grid-responsive {
        grid-template-columns: 1fr;
    }
}

/* Enhanced pagination styles */
.page-numbers {
    display: inline-block;
    padding: 0.5rem 1rem;
    margin: 0 0.25rem;
    background: white;
    color: #374151;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    text-decoration: none;
    transition: all 0.2s ease;
}

.page-numbers:hover,
.page-numbers.current {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border-color: transparent;
}

/* Smooth transitions */
* {
    transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
}
</style>

<?php get_footer(); ?>
