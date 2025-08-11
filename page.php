<?php
/**
 * The template for displaying all pages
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
            
            <!-- Page Header -->
            <section class="page-header" style="background: var(--gradient-bg); padding: 4rem 0; text-align: center;">
                <div class="container">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="grid grid-2" style="align-items: center; gap: 3rem; text-align: left;">
                            <div>
                                <h1 class="page-title"><?php the_title(); ?></h1>
                                
                                <?php if (has_excerpt()) : ?>
                                    <div class="page-excerpt" style="font-size: 1.125rem; color: var(--text-light); margin-top: 1rem;">
                                        <?php the_excerpt(); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div>
                                <?php the_post_thumbnail('coloringhub-featured', array('style' => 'border-radius: 1rem; box-shadow: var(--shadow-lg);')); ?>
                            </div>
                        </div>
                    <?php else : ?>
                        <h1 class="page-title"><?php the_title(); ?></h1>
                        
                        <?php if (has_excerpt()) : ?>
                            <div class="page-excerpt" style="font-size: 1.125rem; color: var(--text-light); margin-top: 1rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                                <?php the_excerpt(); ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </section>
            
            <!-- Page Content -->
            <section class="page-content section">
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
                    </div>
                </div>
            </section>
            
            <!-- Check for download links in content -->
            <?php
            $download_link = coloringhub_get_download_link(get_the_content());
            if ($download_link) :
            ?>
            <section class="download-cta" style="background: var(--bg-light); padding: 3rem 0; text-align: center;">
                <div class="container">
                    <h2><?php esc_html_e('Download Available', 'coloringhub'); ?></h2>
                    <p style="margin-bottom: 2rem; color: var(--text-light);">
                        <?php esc_html_e('This page includes a downloadable PDF file.', 'coloringhub'); ?>
                    </p>
                    <a href="<?php echo esc_url($download_link); ?>" class="btn btn-primary" download>
                        📄 <?php esc_html_e('Download PDF', 'coloringhub'); ?>
                    </a>
                </div>
            </section>
            <?php endif; ?>
            
        </article><!-- #post-<?php the_ID(); ?> -->
        
        <!-- Comments (if enabled for pages) -->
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

<?php get_footer(); ?>
