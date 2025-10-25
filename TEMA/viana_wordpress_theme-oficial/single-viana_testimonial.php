
<?php get_header(); ?>

<main>
    <!-- =================== TESTIMONIAL DETAIL SECTION =================== -->
    <section id="testimonial-detail" style="padding-top: 120px;">
        <div class="container">
            <?php while (have_posts()) : the_post(); 
                $rating = get_post_meta(get_the_ID(), '_viana_testimonial_rating', true) ?: 5;
                $author = get_post_meta(get_the_ID(), '_viana_testimonial_author', true) ?: 'Cliente Satisfeito';
                $stars = str_repeat('★', intval($rating));
            ?>
                <div style="max-width: 600px; margin: 0 auto; text-align: center;">
                    <div class="testimonial-card" style="margin-bottom: 40px;">
                        <div style="font-size: 2rem; color: var(--star-color); margin-bottom: 20px;">
                            <?php echo $stars; ?>
                        </div>
                        
                        <blockquote style="font-size: 1.3rem; font-style: italic; margin-bottom: 30px; color: var(--dark-gray);">
                            "<?php the_content(); ?>"
                        </blockquote>
                        
                        <div style="font-weight: bold; color: var(--primary-color); font-size: 1.2rem;">
                            <?php echo esc_html($author); ?>
                        </div>
                    </div>
                    
                    <div>
                        <a href="/#testimonials" style="color: var(--primary-color);">← Back to All Testimonials</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>

