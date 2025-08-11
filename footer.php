<footer id="colophon" class="site-footer">
        <div class="container">
            <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3') || is_active_sidebar('footer-4')) : ?>
                <div class="footer-content">
                    <?php if (is_active_sidebar('footer-1')) : ?>
                        <div class="footer-section">
                            <?php dynamic_sidebar('footer-1'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (is_active_sidebar('footer-2')) : ?>
                        <div class="footer-section">
                            <?php dynamic_sidebar('footer-2'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (is_active_sidebar('footer-3')) : ?>
                        <div class="footer-section">
                            <?php dynamic_sidebar('footer-3'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (is_active_sidebar('footer-4')) : ?>
                        <div class="footer-section">
                            <?php dynamic_sidebar('footer-4'); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else : ?>
                <!-- Default footer content -->
                <div class="footer-content">
                    <div class="footer-section">
                        <div class="footer-widget">
                            <div class="footer-logo">
                                <div class="logo-icon">🎨</div>
                                <span class="logo-text"><?php bloginfo('name'); ?></span>
                            </div>
                            <p><?php bloginfo('description'); ?></p>
                            
                            <?php
                            // Social Media Links
                            $social_networks = array(
                                'facebook' => 'Facebook',
                                'twitter' => 'Twitter', 
                                'instagram' => 'Instagram',
                                'pinterest' => 'Pinterest',
                                'youtube' => 'YouTube'
                            );
                            
                            $has_social = false;
                            foreach ($social_networks as $network => $label) {
                                if (get_theme_mod("social_{$network}")) {
                                    $has_social = true;
                                    break;
                                }
                            }
                            
                            if ($has_social) :
                            ?>
                            <div class="social-links" style="margin-top: 1rem;">
                                <?php foreach ($social_networks as $network => $label) : 
                                    $url = get_theme_mod("social_{$network}");
                                    if ($url) :
                                ?>
                                <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener" style="margin-right: 0.5rem; color: #d1d5db; font-size: 1.25rem;" aria-label="<?php echo esc_attr($label); ?>">
                                    <?php
                                    switch ($network) {
                                        case 'facebook': echo '📘'; break;
                                        case 'twitter': echo '🐦'; break;
                                        case 'instagram': echo '📷'; break;
                                        case 'pinterest': echo '📌'; break;
                                        case 'youtube': echo '📺'; break;
                                    }
                                    ?>
                                </a>
                                <?php endif; endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="footer-section">
                        <div class="footer-widget">
                            <h3><?php esc_html_e('Recent Posts', 'coloringhub'); ?></h3>
                            <ul>
                                <?php
                                $recent_posts = wp_get_recent_posts(array(
                                    'numberposts' => 4,
                                    'post_status' => 'publish'
                                ));
                                
                                foreach ($recent_posts as $post) :
                                ?>
                                    <li>
                                        <a href="<?php echo esc_url(get_permalink($post['ID'])); ?>">
                                            <?php echo esc_html($post['post_title']); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="footer-section">
                        <div class="footer-widget">
                            <h3><?php esc_html_e('Quick Links', 'coloringhub'); ?></h3>
                            <ul>
                                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'coloringhub'); ?></a></li>
                                <li><a href="<?php echo esc_url(home_url('/about/')); ?>"><?php esc_html_e('About', 'coloringhub'); ?></a></li>
                                <li><a href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Contact', 'coloringhub'); ?></a></li>
                                <li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php esc_html_e('Privacy Policy', 'coloringhub'); ?></a></li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="footer-section">
                        <div class="footer-widget">
                            <h3><?php esc_html_e('Popular Keywords', 'coloringhub'); ?></h3>
                            <div class="footer-tags">
                                <?php
                                $keywords = get_theme_mod('site_keywords', 'free printable coloring pages, dibujos para colorear, Hello Kitty coloring sheets, Elmo pages');
                                $keywords_array = explode(', ', $keywords);
                                
                                foreach (array_slice($keywords_array, 0, 4) as $keyword) :
                                ?>
                                    <span class="footer-tag"><?php echo esc_html($keyword); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved. Free coloring pages for kids and educational printables.', 'coloringhub'); ?></p>
            </div>
        </div>
    </footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
