
<?php get_header(); ?>

<main>
    <!-- =================== SEARCH RESULTS SECTION =================== -->
    <section id="search-results" style="padding-top: 120px;">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto;">
                <h1 style="color: var(--primary-color); margin-bottom: 30px; text-align: center;">
                    Search Results for: "<?php echo get_search_query(); ?>"
                </h1>
                
                <?php if (have_posts()) : ?>
                    <div style="margin-bottom: 40px;">
                        <?php while (have_posts()) : the_post(); ?>
                            <article style="background-color: var(--white); padding: 30px; margin-bottom: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
                                <h2 style="margin-bottom: 15px;">
                                    <a href="<?php the_permalink(); ?>" style="color: var(--primary-color); text-decoration: none;">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>
                                
                                <?php if (has_post_thumbnail()) : ?>
                                    <div style="margin-bottom: 20px;">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('medium', array('style' => 'width: 150px; height: 100px; object-fit: cover; border-radius: 5px; float: left; margin-right: 20px;')); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                
                                <div style="margin-bottom: 20px;">
                                    <?php echo wp_trim_words(get_the_excerpt(), 30); ?>
                                </div>
                                
                                <div>
                                    <a href="<?php the_permalink(); ?>" style="color: var(--secondary-color); font-weight: bold;">Read More →</a>
                                    <span style="float: right; color: #999; font-size: 0.9rem;"><?php echo get_the_date(); ?></span>
                                </div>
                                
                                <div style="clear: both;"></div>
                            </article>
                        <?php endwhile; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <div style="text-align: center;">
                        <?php the_posts_pagination(array(
                            'mid_size' => 2,
                            'prev_text' => '← Previous',
                            'next_text' => 'Next →',
                        )); ?>
                    </div>
                    
                <?php else : ?>
                    <div style="text-align: center; padding: 60px 20px;">
                        <h2 style="color: var(--primary-color); margin-bottom: 20px;">No Results Found</h2>
                        <p style="font-size: 1.1rem; margin-bottom: 30px;">Sorry, no content matches your search criteria. Try different keywords or browse our services below.</p>
                        
                        <div style="margin-bottom: 40px;">
                            <form role="search" method="get" action="<?php echo home_url('/'); ?>" style="max-width: 400px; margin: 0 auto;">
                                <div style="display: flex;">
                                    <input type="search" name="s" value="<?php echo get_search_query(); ?>" placeholder="Try another search..." style="flex: 1; padding: 12px; border: 1px solid #ccc; border-radius: 5px 0 0 5px;">
                                    <button type="submit" class="btn" style="border-radius: 0 5px 5px 0;">Search</button>
                                </div>
                            </form>
                        </div>
                        
                        <div>
                            <a href="/#services" class="btn" style="margin-right: 20px;">View Our Services</a>
                            <a href="#contact" style="color: var(--primary-color);">Get a Quote</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>

