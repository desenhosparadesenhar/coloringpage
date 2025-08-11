<?php
/**
 * Template Name: About Us
 * The template for displaying the About Us page
 *
 * @package ColoringHub
 */

get_header(); ?>

<!-- ABOUT PAGE START -->
<div class="min-h-screen bg-gradient-to-b from-pink-50 to-purple-50">
    
    <!-- ABOUT HEADER START -->
    <section class="py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center">
            <!-- HERO ICON -->
            <div class="w-20 h-20 mx-auto mb-8 bg-gradient-to-r from-pink-500 to-purple-600 rounded-full flex items-center justify-center shadow-lg">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
            </div>
            
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                About ColoringHub
            </h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Welcome to ColoringHub, where creativity meets joy! We're passionate about bringing the therapeutic benefits of coloring to children and adults worldwide.
            </p>
        </div>
    </section>
    <!-- ABOUT HEADER END -->
    
    <!-- ABOUT SECTION START -->
    <section class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            
            <!-- MAIN CONTENT CARD -->
            <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-lg p-8 md:p-12 mb-12">
                <div class="prose prose-lg max-w-none">
                    
                    <!-- OUR STORY -->
                    <div class="mb-12">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center">Our Story</h2>
                        
                        <p class="text-gray-700 text-lg leading-relaxed mb-6">
                            ColoringHub was born from a simple belief: <strong class="text-pink-600">creativity should be accessible to everyone, everywhere</strong>. What started as a small collection of hand-drawn coloring pages has blossomed into a vibrant community where families, educators, and individuals discover the meditative joy of coloring.
                        </p>
                        
                        <p class="text-gray-700 text-lg leading-relaxed mb-6">
                            Our mission is simple yet powerful — to provide <strong class="text-purple-600">completely free, high-quality printable coloring pages</strong> that spark imagination, reduce stress, and bring people together through the timeless art of coloring. Every design is carefully crafted to inspire creativity while providing a peaceful escape from the digital world.
                        </p>
                        
                        <p class="text-gray-700 text-lg leading-relaxed">
                            Whether you're a parent seeking screen-free activities, a teacher looking for educational resources, or an adult discovering the therapeutic benefits of coloring, ColoringHub is here to support your creative journey with our ever-growing collection of original, thoughtfully designed pages.
                        </p>
                    </div>
                    
                </div>
            </div>
            
            <!-- FEATURES GRID START -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                
                <!-- FEATURE 1 -->
                <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-sm hover:shadow-lg transition-all duration-300 p-6 text-center group hover:scale-105">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-r from-green-400 to-green-600 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M3 6h18l-2 13H5L3 6z"/>
                            <path d="M3 6L2 4H1"/>
                            <path d="M9 9v7"/>
                            <path d="M12 9v7"/>
                            <path d="M15 9v7"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">100% Free</h3>
                    <p class="text-gray-600">All our coloring pages are completely free to download and print. No subscriptions, no hidden costs.</p>
                </div>
                
                <!-- FEATURE 2 -->
                <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-sm hover:shadow-lg transition-all duration-300 p-6 text-center group hover:scale-105">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-r from-blue-400 to-blue-600 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Family-Friendly</h3>
                    <p class="text-gray-600">Safe, age-appropriate content designed for children and enjoyed by adults. Perfect for family bonding time.</p>
                </div>
                
                <!-- FEATURE 3 -->
                <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-sm hover:shadow-lg transition-all duration-300 p-6 text-center group hover:scale-105">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-r from-purple-400 to-purple-600 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14,2 14,8 20,8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">High Quality</h3>
                    <p class="text-gray-600">Professional-grade designs optimized for printing. Crystal clear lines and perfect proportions every time.</p>
                </div>
                
                <!-- FEATURE 4 -->
                <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-sm hover:shadow-lg transition-all duration-300 p-6 text-center group hover:scale-105">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-r from-pink-400 to-pink-600 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Fresh Content</h3>
                    <p class="text-gray-600">New designs added regularly. From trending characters to seasonal themes, there's always something new.</p>
                </div>
                
                <!-- FEATURE 5 -->
                <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-sm hover:shadow-lg transition-all duration-300 p-6 text-center group hover:scale-105">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-r from-orange-400 to-orange-600 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M9 12l2 2 4-4"/>
                            <circle cx="12" cy="12" r="10"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Educational</h3>
                    <p class="text-gray-600">Many designs incorporate learning elements like letters, numbers, and educational themes for skill development.</p>
                </div>
                
                <!-- FEATURE 6 -->
                <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-sm hover:shadow-lg transition-all duration-300 p-6 text-center group hover:scale-105">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-r from-teal-400 to-teal-600 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"/>
                            <line x1="16" y1="8" x2="2" y2="22"/>
                            <line x1="17.5" y1="15" x2="9" y2="15"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Stress Relief</h3>
                    <p class="text-gray-600">Scientifically proven to reduce anxiety and promote mindfulness. Take a moment to relax and unwind.</p>
                </div>
                
            </div>
            <!-- FEATURES GRID END -->
            
            <!-- CALL TO ACTION -->
            <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-lg p-8 text-center">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Ready to Start Your Creative Journey?</h3>
                <p class="text-gray-600 mb-8 text-lg">
                    Join thousands of happy colorers and discover your next favorite design. Start exploring our collection today!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="<?php echo esc_url(home_url('/coloring-pages/')); ?>" 
                       class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-pink-500 to-purple-600 text-white rounded-full hover:from-pink-600 hover:to-purple-700 transition-all duration-200 shadow-lg font-semibold">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-2">
                            <circle cx="12" cy="12" r="10"/>
                            <polygon points="10,8 16,12 10,16 10,8"/>
                        </svg>
                        Browse Coloring Pages
                    </a>
                    
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" 
                       class="inline-flex items-center justify-center px-8 py-4 bg-white/60 border border-gray-200 text-gray-700 rounded-full hover:bg-white/80 transition-all duration-200 shadow-sm font-semibold">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mr-2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        Get in Touch
                    </a>
                </div>
            </div>
            
        </div>
    </section>
    <!-- ABOUT SECTION END -->
    
    <!-- PAGE CONTENT (Gutenberg blocks if any) -->
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            if (trim(get_the_content())) :
    ?>
            <section class="py-12 px-4 sm:px-6 lg:px-8">
                <div class="max-w-4xl mx-auto">
                    <div class="rounded-lg border bg-white/40 backdrop-blur-md shadow-lg p-8">
                        <?php the_content(); ?>
                    </div>
                </div>
            </section>
    <?php
            endif;
        endwhile;
    endif;
    ?>
    
</div>
<!-- ABOUT PAGE END -->

<style>
/* ADDITIONAL ABOUT STYLES */
.prose {
    color: #374151;
}

.prose h2 {
    color: #111827;
}

.prose strong {
    font-weight: 600;
}

/* RESPONSIVE IMPROVEMENTS */
@media (max-width: 768px) {
    .grid-cols-1.md\:grid-cols-2.lg\:grid-cols-3 {
        grid-template-columns: 1fr;
    }
    
    .flex-col.sm\:flex-row {
        flex-direction: column;
    }
}

@media (min-width: 768px) and (max-width: 1024px) {
    .grid-cols-1.md\:grid-cols-2.lg\:grid-cols-3 {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* BUTTON HOVER EFFECTS */
.group:hover .group-hover\:scale-110 {
    transform: scale(1.1);
}

/* SMOOTH TRANSITIONS */
* {
    transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
}
</style>

<?php get_footer(); ?>
