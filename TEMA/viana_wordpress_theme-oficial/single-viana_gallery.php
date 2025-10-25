
<?php get_header(); ?>

<main>
    <!-- =================== GALLERY PROJECT DETAIL SECTION =================== -->
    <section id="gallery-detail" style="padding-top: 120px;">
        <div class="container">
            <?php while (have_posts()) : the_post(); ?>
                <div style="max-width: 1000px; margin: 0 auto;">
                    <?php if (has_post_thumbnail()) : ?>
                        <div style="margin-bottom: 30px; text-align: center;">
                            <?php the_post_thumbnail('full', array('style' => 'max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 8px 30px rgba(0,0,0,0.1);')); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div style="text-align: center;">
                        <h1 style="color: var(--primary-color); margin-bottom: 20px;"><?php the_title(); ?></h1>
                        
                        <?php if (get_the_content()) : ?>
                            <div style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto;">
                                <?php the_content(); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div>
                            <a href="#contact" class="btn">Start Your Project Like This</a>
                            <a href="/#gallery" style="margin-left: 20px; color: var(--primary-color);">← Back to Gallery</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>

