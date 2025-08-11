<?php
/**
 * The main template file for blog posts
 *
 * @package ColoringHub
 */

get_header(); ?>

<!-- BLOG PAGE START -->
<div class="min-h-screen bg-gradient-to-b from-pink-50 to-purple-50">
    
    <!-- BLOG HEADER START -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                ColoringHub Blog
            </h1>
            <p class="text-lg text-gray-600 mb-8 max-w-3xl mx-auto">
                Discover tips, tutorials, and inspiration for your coloring adventures. From technique guides to creative ideas, explore our latest articles!
            </p>
            
            <!-- SEARCH BAR -->
            <div class="relative max-w-2xl mx-auto mb-6">
                <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="flex">
                    <input type="search" 
                           name="s"
                           value="<?php echo get_search_query(); ?>"
                           placeholder="Search blog posts..." 
                           class="flex-1 px-6 py-3 text-base border border-gray-200 rounded-l-full focus:outline-none focus:ring-2 focus:ring-pink-400/50 focus:border-pink-400 placeholder:text-gray-600 bg-white shadow-sm" />
                    <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-pink-500 to-purple-600 text-white rounded-r-full hover:from-pink-600 hover:to-purple-700 transition-all duration-200 shadow-lg border-0 flex items-center justify-center">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-5 h-5">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </button>
                </form>
            </div>
            
            <!-- BLOG CATEGORIES -->
            <div class="flex flex-wrap justify-center gap-3 mb-12">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/60 backdrop-blur-sm border border-gray-200 text-sm font-semibold text-gray-700 hover:scale-105 hover:bg-white/80 transition-all duration-200 cursor-pointer shadow-sm">
                    All Posts
                </div>
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/60 backdrop-blur-sm border border-gray-200 text-sm font-semibold text-gray-700 hover:scale-105 hover:bg-white/80 transition-all duration-200 cursor-pointer shadow-sm">
                    Coloring Tips
                </div>
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/60 backdrop-blur-sm border border-gray-200 text-sm font-semibold text-gray-700 hover:scale-105 hover:bg-white/80 transition-all duration-200 cursor-pointer shadow-sm">
                    Tutorials
                </div>
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/60 backdrop-blur-sm border border-gray-200 text-sm font-semibold text-gray-700 hover:scale-105 hover:bg-white/80 transition-all duration-200 cursor-pointer shadow-sm">
                    New Releases
                </div>
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/60 backdrop-blur-sm border border-gray-200 text-sm font-semibold text-gray-700 hover:scale-105 hover:bg-white/80 transition-all duration-200 cursor-pointer shadow-sm">
                    Art Inspiration
                </div>
            </div>
        </div>
    </section>
    <!-- BLOG HEADER END -->
    
    <!-- BLOG LIST START -->
    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <?php if (have_posts()) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php while (have_posts()) : the_post(); ?>
                        <!-- BLOG POST CARD START -->
                        <article class="group">
                            <a href="<?php the_permalink(); ?>" class="block">
                                <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer hover:scale-105">
                                    <!-- POST THUMBNAIL -->
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div class="relative overflow-hidden rounded-t-lg">
                                            <?php the_post_thumbnail('medium', array(
                                                'class' => 'w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300',
                                                'loading' => 'lazy'
                                            )); ?>
                                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-300"></div>
                                        </div>
                                    <?php else : ?>
                                        <div class="relative overflow-hidden rounded-t-lg bg-gradient-to-br from-pink-100 to-purple-100 h-48 flex items-center justify-center">
                                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400">
                                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- POST CONTENT -->
                                    <div class="p-6">
                                        <!-- POST META -->
                                        <div class="flex items-center justify-between mb-3">
                                            <?php
                                            $categories = get_the_category();
                                            if (!empty($categories)) :
                                            ?>
                                                <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold bg-white/60 border-gray-200 text-gray-700">
                                                    <?php echo esc_html($categories[0]->name); ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <time datetime="<?php echo get_the_date('c'); ?>" class="text-xs text-gray-500">
                                                <?php echo get_the_date(); ?>
                                            </time>
                                        </div>
                                        
                                        <!-- POST TITLE -->
                                        <h2 class="font-semibold text-gray-900 mb-3 text-lg leading-tight group-hover:text-pink-600 transition-colors duration-200">
                                            <?php the_title(); ?>
                                        </h2>
                                        
                                        <!-- POST EXCERPT -->
                                        <p class="text-sm text-gray-600 mb-4 line-clamp-3">
                                            <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                                        </p>
                                        
                                        <!-- READ MORE BUTTON -->
                                        <div class="flex items-center justify-between">
                                            <span class="inline-flex items-center text-sm font-medium text-pink-600 group-hover:text-pink-700 transition-colors duration-200">
                                                Read More
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="ml-1 w-4 h-4">
                                                    <path d="m9 18 6-6-6-6"/>
                                                </svg>
                                            </span>
                                            
                                            <!-- READING TIME -->
                                            <span class="text-xs text-gray-500">
                                                <?php echo do_shortcode('[reading_time]'); ?> min read
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </article>
                        <!-- BLOG POST CARD END -->
                    <?php endwhile; ?>
                </div>
                
                <!-- PAGINATION START -->
                <div class="mt-12 flex justify-center">
                    <div class="flex items-center space-x-2">
                        <?php
                        $pagination_links = paginate_links(array(
                            'type' => 'array',
                            'prev_text' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>',
                            'next_text' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>',
                        ));
                        
                        if ($pagination_links) :
                            foreach ($pagination_links as $link) :
                                echo '<div class="inline-flex items-center justify-center w-10 h-10 text-sm border border-gray-200 rounded-lg bg-white/60 backdrop-blur-sm hover:bg-white/80 transition-all duration-200">' . $link . '</div>';
                            endforeach;
                        endif;
                        ?>
                    </div>
                </div>
                <!-- PAGINATION END -->
                
            <?php else : ?>
                <!-- NO POSTS FOUND -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-pink-100 to-purple-100 rounded-full flex items-center justify-center">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gray-400">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14,2 14,8 20,8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No Posts Found</h3>
                    <p class="text-gray-600 mb-6">We're working on creating amazing content for you. Check back soon!</p>
                    <a href="<?php echo esc_url(home_url('/')); ?>" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-pink-500 to-purple-600 text-white rounded-full hover:from-pink-600 hover:to-purple-700 transition-all duration-200 shadow-lg">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-2">
                            <path d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-7a1 1 0 011-1h2a1 1 0 011 1v7a1 1 0 001 1h3a1 1 0 001-1V10"/>
                        </svg>
                        Back to Homepage
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- BLOG LIST END -->
    
</div>
<!-- BLOG PAGE END -->

<style>
/* ADDITIONAL BLOG STYLES */
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* RESPONSIVE IMPROVEMENTS */
@media (max-width: 768px) {
    .grid-cols-1.md\:grid-cols-2.lg\:grid-cols-3 {
        grid-template-columns: 1fr;
    }
}

@media (min-width: 768px) and (max-width: 1024px) {
    .grid-cols-1.md\:grid-cols-2.lg\:grid-cols-3 {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* PAGINATION STYLES */
.pagination a, .pagination span {
    color: #6b7280;
    text-decoration: none;
    transition: all 0.2s ease;
}

.pagination .current {
    background: linear-gradient(to right, #ec4899, #8b5cf6);
    color: white;
    border-color: transparent;
}

.pagination a:hover {
    background: rgba(255, 255, 255, 0.8);
    color: #ec4899;
}
</style>

<?php get_footer(); ?>
