
<?php
/**
 * Sidebar Template
 * Viana Designer Construction Theme
 */
?>

<aside class="main-sidebar" style="background: var(--light-gray); padding: 30px; border-radius: 8px;">
    
    <!-- Search Widget -->
    <div class="widget widget-search" style="margin-bottom: 30px;">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">Search</h3>
        <form role="search" method="get" action="<?php echo home_url('/'); ?>">
            <div style="display: flex;">
                <input type="search" name="s" placeholder="Search..." style="flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 5px 0 0 5px;">
                <button type="submit" style="padding: 10px 15px; background: var(--secondary-color); color: white; border: none; border-radius: 0 5px 5px 0; cursor: pointer;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Services Widget -->
    <div class="widget widget-services" style="margin-bottom: 30px;">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">Our Services</h3>
        <?php
        $services = get_posts(array(
            'post_type' => 'viana_service',
            'posts_per_page' => 5,
            'post_status' => 'publish'
        ));
        
        if ($services) :
        ?>
            <ul style="list-style: none; padding: 0;">
                <?php foreach ($services as $service) : ?>
                    <li style="margin-bottom: 10px;">
                        <a href="<?php echo get_permalink($service->ID); ?>" style="color: var(--dark-gray); display: flex; align-items: center; padding: 5px 0; border-bottom: 1px solid #ddd;">
                            <i class="fas fa-hammer" style="color: var(--secondary-color); margin-right: 10px;"></i>
                            <?php echo get_the_title($service->ID); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p style="text-align: center; margin-top: 15px;">
                <a href="/#services" class="btn" style="font-size: 0.9rem; padding: 8px 16px;">View All Services</a>
            </p>
        <?php endif; ?>
    </div>

    <!-- Contact Info Widget -->
    <div class="widget widget-contact" style="margin-bottom: 30px;">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">Contact Info</h3>
        <div style="color: var(--dark-gray);">
            <p style="display: flex; align-items: center; margin-bottom: 10px;">
                <i class="fas fa-phone" style="color: var(--secondary-color); margin-right: 10px; width: 20px;"></i>
                <a href="tel:<?php echo str_replace(array('(', ')', ' ', '-'), '', viana_get_option('phone1', '+13417994092')); ?>" style="color: var(--dark-gray);">
                    <?php echo viana_get_option('phone1', '+1 (341) 799-4092'); ?>
                </a>
            </p>
            <p style="display: flex; align-items: center; margin-bottom: 10px;">
                <i class="fas fa-envelope" style="color: var(--secondary-color); margin-right: 10px; width: 20px;"></i>
                <a href="mailto:<?php echo viana_get_option('email', 'viana.designerconstruction01@gmail.com'); ?>" style="color: var(--dark-gray);">
                    <?php echo viana_get_option('email', 'viana.designerconstruction01@gmail.com'); ?>
                </a>
            </p>
            <p style="display: flex; align-items: flex-start; margin-bottom: 15px;">
                <i class="fas fa-map-marker-alt" style="color: var(--secondary-color); margin-right: 10px; width: 20px; margin-top: 2px;"></i>
                <span><?php echo viana_get_option('address', '424 Coughlan St, Vallejo, CA 94590'); ?></span>
            </p>
        </div>
        <div style="text-align: center;">
            <a href="#contact" class="btn" style="font-size: 0.9rem; padding: 8px 16px;">Get Free Quote</a>
        </div>
    </div>

    <!-- Recent Testimonials Widget -->
    <div class="widget widget-testimonials">
        <h3 style="color: var(--primary-color); margin-bottom: 15px;">Client Reviews</h3>
        <?php
        $testimonials = get_posts(array(
            'post_type' => 'viana_testimonial',
            'posts_per_page' => 2,
            'post_status' => 'publish'
        ));
        
        if ($testimonials) :
            foreach ($testimonials as $testimonial) :
                $rating = get_post_meta($testimonial->ID, '_viana_testimonial_rating', true) ?: 5;
                $author = get_post_meta($testimonial->ID, '_viana_testimonial_author', true) ?: 'Happy Client';
                $stars = str_repeat('★', intval($rating));
        ?>
                <div style="background: white; padding: 15px; margin-bottom: 15px; border-radius: 5px; border-left: 3px solid var(--secondary-color);">
                    <div style="color: var(--star-color); margin-bottom: 5px; font-size: 0.9rem;">
                        <?php echo $stars; ?>
                    </div>
                    <p style="font-size: 0.9rem; margin-bottom: 10px; line-height: 1.4;">
                        "<?php echo wp_trim_words(get_the_content(null, false, $testimonial->ID), 15); ?>"
                    </p>
                    <div style="font-weight: bold; color: var(--primary-color); font-size: 0.8rem;">
                        - <?php echo esc_html($author); ?>
                    </div>
                </div>
        <?php 
            endforeach;
        ?>
            <p style="text-align: center; margin-top: 15px;">
                <a href="/#testimonials" style="color: var(--secondary-color); font-size: 0.9rem;">Read More Reviews →</a>
            </p>
        <?php endif; ?>
    </div>

</aside>

