
<?php get_header(); ?>

<main>
    <!-- =================== PAGE CONTENT SECTION =================== -->
    <section id="page-content" style="padding-top: 120px;">
        <div class="container">
            <?php while (have_posts()) : the_post(); ?>
                <div style="max-width: 800px; margin: 0 auto;">
                    <h1 style="color: var(--primary-color); margin-bottom: 30px; text-align: center;"><?php the_title(); ?></h1>
                    
                    <?php if (has_post_thumbnail()) : ?>
                        <div style="margin-bottom: 30px; text-align: center;">
                            <?php the_post_thumbnail('large', array('style' => 'max-width: 100%; height: auto; border-radius: 8px;')); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div style="font-size: 1.1rem; line-height: 1.8;">
                        <?php the_content(); ?>
                    </div>
                    
                    <?php if (comments_open() || get_comments_number()) : ?>
                        <div style="margin-top: 60px;">
                            <?php comments_template(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>

