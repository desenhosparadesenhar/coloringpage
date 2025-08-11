<?php
/**
 * Template part for displaying hero section
 *
 * @package ColoringHub
 */

$hero_title = get_theme_mod('hero_title', 'Discover Free Printable Coloring Pages for Kids and Adults!');
$hero_subtitle = get_theme_mod('hero_subtitle', 'Explore free printable coloring pages for all ages. From kids\' favorites to intricate designs for adults, start your coloring fun now!');
$hero_background = null;

// Try to get ACF fields if available
if (function_exists('get_sub_field')) {
    $hero_title = get_sub_field('title') ?: $hero_title;
    $hero_subtitle = get_sub_field('subtitle') ?: $hero_subtitle;
    $hero_background = get_sub_field('background_image');
}
?>

<section class="hero-section" <?php if ($hero_background) : ?>style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('<?php echo esc_url($hero_background['url']); ?>');"<?php endif; ?>>
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">
                <?php echo wp_kses_post($hero_title); ?>
            </h1>
            <p class="hero-subtitle">
                <?php echo esc_html($hero_subtitle); ?>
            </p>
            
            <!-- Search Bar -->
            <div class="search-container">
                <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="search-form">
                    <input type="search" 
                           class="search-input" 
                           placeholder="<?php esc_attr_e('Search for free printable coloring pages...', 'coloringhub'); ?>" 
                           value="<?php echo get_search_query(); ?>" 
                           name="s" 
                           aria-label="<?php esc_attr_e('Search coloring pages', 'coloringhub'); ?>" />
                    <input type="hidden" name="post_type" value="coloring_page" />
                    <button type="submit" class="search-button" aria-label="<?php esc_attr_e('Search', 'coloringhub'); ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </button>
                </form>
            </div>
            
            <!-- Popular Keywords Tags -->
            <div class="popular-tags">
                <?php
                $popular_keywords = array(
                    'Hello Kitty coloring pages', 'Elmo coloring sheets', 'dibujos para colorear',
                    'mandala para colorear PDF', 'animal coloring pages', 'dinosaur coloring pages',
                    'princess coloring pages', 'free printable coloring pages'
                );
                
                foreach (array_slice($popular_keywords, 0, 6) as $keyword) :
                ?>
                    <span class="badge badge-secondary tag-badge" role="button" tabindex="0" 
                          onclick="document.querySelector('.search-input').value='<?php echo esc_js($keyword); ?>'; document.querySelector('.search-form').submit();">
                        <?php echo esc_html($keyword); ?>
                    </span>
                <?php endforeach; ?>
            </div>
            
            <!-- Hero CTA Buttons -->
            <div class="hero-actions">
                <a href="<?php echo esc_url(get_post_type_archive_link('coloring_page')); ?>" 
                   class="btn btn-primary btn-large">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7,10 12,15 17,10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    <?php esc_html_e('Browse All Pages', 'coloringhub'); ?>
                </a>
                <a href="#categories" class="btn btn-outline btn-large">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M9.53 16.122a3 3 0 0 0-5.78 1.128 2.25 2.25 0 0 1-2.4 2.245 4.5 4.5 0 0 0 8.4-2.245c0-.399-.078-.78-.22-1.128Zm0 0a15.998 15.998 0 0 0 3.388-1.62m-5.043-.025a15.994 15.994 0 0 1 1.622-3.395m3.42 3.42a15.995 15.995 0 0 0 4.764-4.648l3.876-5.814a1.151 1.151 0 0 0-1.597-1.597L14.146 6.32a15.996 15.996 0 0 0-4.649 4.763m3.42 3.42a6.776 6.776 0 0 0-3.42-3.42"/>
                    </svg>
                    <?php esc_html_e('View Categories', 'coloringhub'); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.hero-section {
    background: linear-gradient(135deg, rgb(252 231 243) 0%, rgb(233 213 255) 50%, rgb(219 234 254) 100%);
    padding: 5rem 0;
    text-align: center;
    position: relative;
    background-size: cover;
    background-position: center;
}

.hero-content {
    max-width: 900px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

.hero-title {
    font-size: clamp(2rem, 5vw, 4rem);
    font-weight: 700;
    margin-bottom: 1.5rem;
    line-height: 1.2;
    color: #1f2937;
}

.hero-subtitle {
    font-size: 1.25rem;
    color: #6b7280;
    margin-bottom: 2.5rem;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.6;
}

.search-container {
    max-width: 500px;
    margin: 0 auto 2rem;
    position: relative;
}

.search-form {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.search-input {
    flex: 1;
    height: 3.5rem;
    padding: 0 1.5rem;
    border: 2px solid rgba(255, 255, 255, 0.8);
    border-radius: 2rem;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    font-size: 1.125rem;
    outline: none;
    transition: all 0.3s;
}

.search-input:focus {
    background: rgba(255, 255, 255, 1);
    border-color: hsl(var(--primary));
    box-shadow: 0 0 0 3px hsl(var(--primary) / 0.2);
}

.search-button {
    height: 3.5rem;
    width: 3.5rem;
    background: linear-gradient(to right, hsl(var(--primary)), hsl(var(--accent)));
    color: white;
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.search-button:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
}

.popular-tags {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0.75rem;
    margin-bottom: 3rem;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}

.tag-badge {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.4);
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 0.5rem 1rem;
    border-radius: 1.5rem;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
}

.tag-badge:hover {
    background: rgba(255, 255, 255, 1);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.hero-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-large {
    padding: 0.875rem 2rem;
    font-size: 1.125rem;
    font-weight: 600;
    border-radius: 0.75rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-primary {
    background: hsl(var(--primary));
    color: hsl(var(--primary-foreground));
    box-shadow: 0 4px 12px hsl(var(--primary) / 0.3);
}

.btn-primary:hover {
    background: hsl(var(--primary) / 0.9);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px hsl(var(--primary) / 0.4);
}

.btn-outline {
    background: rgba(255, 255, 255, 0.9);
    color: hsl(var(--foreground));
    border: 2px solid rgba(255, 255, 255, 0.6);
}

.btn-outline:hover {
    background: rgba(255, 255, 255, 1);
    border-color: hsl(var(--primary));
    color: hsl(var(--primary));
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .hero-section {
        padding: 3rem 0;
    }
    
    .search-form {
        flex-direction: column;
        gap: 1rem;
    }
    
    .search-input,
    .search-button {
        width: 100%;
        border-radius: 0.75rem;
    }
    
    .search-button {
        height: 3rem;
    }
    
    .hero-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-large {
        width: 100%;
        max-width: 300px;
        justify-content: center;
    }
}
</style>
