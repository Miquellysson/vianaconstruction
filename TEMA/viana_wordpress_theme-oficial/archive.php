
<?php get_header(); ?>

<main>
    <!-- =================== ARCHIVE SECTION =================== -->
    <section id="archive" style="padding-top: 120px;">
        <div class="container">
            <div style="display: flex; gap: 40px;">
                
                <!-- Main Content -->
                <div style="flex: 2;">
                    <h1 style="color: var(--primary-color); margin-bottom: 30px; text-align: center;">
                        <?php
                        if (is_category()) {
                            echo 'Category: ' . single_cat_title('', false);
                        } elseif (is_tag()) {
                            echo 'Tag: ' . single_tag_title('', false);
                        } elseif (is_author()) {
                            echo 'Author: ' . get_the_author();
                        } elseif (is_date()) {
                            echo 'Archive: ' . get_the_date('F Y');
                        } elseif (is_post_type_archive('viana_service')) {
                            echo 'All Services';
                        } elseif (is_post_type_archive('viana_testimonial')) {
                            echo 'Client Testimonials';
                        } elseif (is_post_type_archive('viana_gallery')) {
                            echo 'Project Gallery';
                        } else {
                            echo 'Archives';
                        }
                        ?>
                    </h1>
                    
                    <?php if (have_posts()) : ?>
                        <div class="archive-grid" style="display: grid; gap: 30px;">
                            <?php while (have_posts()) : the_post(); ?>
                                <article class="archive-item" style="background: var(--white); padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: transform 0.3s ease;">
                                    
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div style="margin-bottom: 20px;">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_post_thumbnail('medium', array(
                                                    'style' => 'width: 200px; height: 150px; object-fit: cover; border-radius: 5px; float: left; margin-right: 20px;'
                                                )); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <h2 style="margin-bottom: 15px;">
                                        <a href="<?php the_permalink(); ?>" style="color: var(--primary-color); text-decoration: none;">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>
                                    
                                    <?php if (get_post_type() == 'viana_testimonial') : ?>
                                        <?php
                                        $rating = get_post_meta(get_the_ID(), '_viana_testimonial_rating', true) ?: 5;
                                        $author = get_post_meta(get_the_ID(), '_viana_testimonial_author', true);
                                        $stars = str_repeat('★', intval($rating));
                                        ?>
                                        <div style="color: var(--star-color); margin-bottom: 10px;">
                                            <?php echo $stars; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div style="margin-bottom: 20px; line-height: 1.6;">
                                        <?php echo wp_trim_words(get_the_content(), 25); ?>
                                    </div>
                                    
                                    <?php if (get_post_type() == 'viana_testimonial' && $author) : ?>
                                        <div style="font-weight: bold; color: var(--primary-color); margin-bottom: 15px;">
                                            - <?php echo esc_html($author); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <a href="<?php the_permalink(); ?>" style="color: var(--secondary-color); font-weight: bold; text-decoration: none;">
                                            Read More →
                                        </a>
                                        <span style="color: #999; font-size: 0.9rem;">
                                            <?php echo get_the_date(); ?>
                                        </span>
                                    </div>
                                    
                                    <div style="clear: both;"></div>
                                </article>
                            <?php endwhile; ?>
                        </div>
                        
                        <!-- Pagination -->
                        <div style="text-align: center; margin-top: 40px;">
                            <?php the_posts_pagination(array(
                                'mid_size' => 2,
                                'prev_text' => '← Previous',
                                'next_text' => 'Next →',
                            )); ?>
                        </div>
                        
                    <?php else : ?>
                        <div style="text-align: center; padding: 60px 20px;">
                            <h2 style="color: var(--primary-color); margin-bottom: 20px;">No Content Found</h2>
                            <p style="margin-bottom: 30px;">Sorry, no content available in this archive.</p>
                            <a href="<?php echo home_url(); ?>" class="btn">Go to Homepage</a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Sidebar -->
                <div style="flex: 1;">
                    <?php get_sidebar(); ?>
                </div>
                
            </div>
        </div>
    </section>
</main>

<style>
.archive-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

@media (max-width: 768px) {
    #archive .container > div {
        flex-direction: column;
    }
    
    .archive-item .post-thumbnail img {
        float: none !important;
        width: 100% !important;
        height: 200px !important;
        margin-right: 0 !important;
        margin-bottom: 15px !important;
    }
}
</style>

<?php get_footer(); ?>

