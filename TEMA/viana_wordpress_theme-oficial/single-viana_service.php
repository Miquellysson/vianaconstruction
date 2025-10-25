
<?php get_header(); ?>

<main>
    <!-- =================== SERVICE DETAIL SECTION =================== -->
    <section id="service-detail" style="padding-top: 120px;">
        <div class="container">
            <?php while (have_posts()) : the_post(); ?>
                <div style="max-width: 800px; margin: 0 auto;">
                    <?php if (has_post_thumbnail()) : ?>
                        <div style="margin-bottom: 30px;">
                            <?php the_post_thumbnail('full', array('style' => 'width: 100%; height: 400px; object-fit: cover; border-radius: 8px;')); ?>
                        </div>
                    <?php endif; ?>
                    
                    <h1 style="color: var(--primary-color); margin-bottom: 20px;"><?php the_title(); ?></h1>
                    
                    <div style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 40px;">
                        <?php the_content(); ?>
                    </div>
                    
                    <div style="text-align: center;">
                        <a href="/#contact" class="btn">Request Quote for This Service</a>
                        <a href="/#services" style="margin-left: 20px; color: var(--primary-color);">← Back to All Services</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>

