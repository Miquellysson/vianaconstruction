
<?php get_header(); ?>

<main>
    <!-- =================== 404 ERROR SECTION =================== -->
    <section id="error-404" style="padding: 120px 0; text-align: center;">
        <div class="container">
            <div style="max-width: 600px; margin: 0 auto;">
                <h1 style="font-size: 6rem; color: var(--secondary-color); margin-bottom: 20px;">404</h1>
                <h2 style="color: var(--primary-color); margin-bottom: 30px;">Oops! Page Not Found</h2>
                <p style="font-size: 1.2rem; margin-bottom: 40px; color: var(--dark-gray);">
                    Sorry, the page you are looking for doesn't exist or has been moved. Let's get you back on track.
                </p>
                
                <div style="margin-bottom: 40px;">
                    <a href="<?php echo home_url(); ?>" class="btn" style="margin-right: 20px;">Go Home</a>
                    <a href="#contact" style="color: var(--primary-color); text-decoration: underline;">Contact Us</a>
                </div>
                
                <div style="background-color: var(--light-gray); padding: 30px; border-radius: 8px;">
                    <h3 style="color: var(--primary-color); margin-bottom: 20px;">What can you do?</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 10px;"><a href="/#about" style="color: var(--secondary-color);">Learn About Our Company</a></li>
                        <li style="margin-bottom: 10px;"><a href="/#services" style="color: var(--secondary-color);">View Our Services</a></li>
                        <li style="margin-bottom: 10px;"><a href="/#gallery" style="color: var(--secondary-color);">Check Our Work Gallery</a></li>
                        <li style="margin-bottom: 10px;"><a href="/#contact" style="color: var(--secondary-color);">Get a Free Quote</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>

