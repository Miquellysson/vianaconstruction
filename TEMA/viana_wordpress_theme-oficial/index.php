
<?php get_header(); ?>

<main>
    <!-- =================== HERO SECTION =================== -->
    <section id="home" style="background-image: linear-gradient(rgba(13, 44, 79, 0.7), rgba(13, 44, 79, 0.7)), url('<?php echo esc_url(get_post_meta(get_the_ID(), '_viana_hero_bg_image', true) ?: 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/18.png'); ?>');">
        <div class="container">
            <h1><?php echo esc_html(get_post_meta(get_the_ID(), '_viana_hero_title', true) ?: 'Your Vision, Our Expertise.'); ?></h1>
            <p><?php echo esc_html(get_post_meta(get_the_ID(), '_viana_hero_subtitle', true) ?: 'Viana Designer Construction is your trusted partner for premium remodeling and construction services across California. From concept to completion, we build dreams.'); ?></p>
            <a href="#contact" class="btn">Get a Free Quote</a>
        </div>
    </section>

    <!-- =================== TRUST BAR =================== -->
    <section id="trust-bar">
        <div class="container">
            <span><i class="fas fa-check-circle"></i> Licensed & Insured</span>
            <span><i class="fas fa-star"></i> 5-Star Rated</span>
            <span><i class="fas fa-award"></i> Quality Craftsmanship</span>
            <span><i class="fas fa-calendar-alt"></i> On Time & On Budget</span>
        </div>
    </section>

    <!-- =================== ABOUT SECTION =================== -->
    <section id="about">
        <div class="container">
            <div class="about-content">
                <h2><?php echo esc_html(get_post_meta(get_the_ID(), '_viana_about_title', true) ?: 'About Viana Designer Construction'); ?></h2>
                <p><?php echo esc_html(get_post_meta(get_the_ID(), '_viana_about_text1', true) ?: 'At Viana Designer Construction, we believe that every space has the potential to be transformed into something extraordinary. With years of experience serving clients across California, we specialize in delivering high-quality remodeling and construction solutions tailored to your unique needs.'); ?></p>
                <p><?php echo esc_html(get_post_meta(get_the_ID(), '_viana_about_text2', true) ?: 'Our commitment to excellence, attention to detail, and transparent communication set us apart. We work closely with our clients from the initial design phase to the final touches, ensuring a seamless and satisfying experience. Whether it\'s a dream kitchen, a luxurious bathroom, a complete home renovation, or a commercial build-out, our skilled team is dedicated to bringing your vision to life.'); ?></p>
                <p class="license"><?php echo esc_html(get_post_meta(get_the_ID(), '_viana_license_text', true) ?: 'CSLB Licensed Contractor #1055805'); ?></p>
                <a href="#contact" class="btn">Learn More & Get a Quote</a>
            </div>
            <div class="about-image">
                <img src="<?php echo esc_url(get_post_meta(get_the_ID(), '_viana_about_image', true) ?: 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/17.png'); ?>" alt="Viana Designer Construction Team">
            </div>
        </div>
    </section>

    <!-- =================== SERVICES SECTION =================== -->
    <section id="services">
        <div class="container">
            <h2>Our Comprehensive Services</h2>
            <div class="services-grid">
                <?php
                $services = new WP_Query(array(
                    'post_type' => 'viana_service',
                    'posts_per_page' => -1,
                    'post_status' => 'publish'
                ));
                
                if ($services->have_posts()) :
                    while ($services->have_posts()) : $services->the_post();
                ?>
                    <div class="service-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('service-thumb'); ?>
                        <?php endif; ?>
                        <div class="service-card-content">
                            <h3><?php the_title(); ?></h3>
                            <p><?php echo wp_trim_words(get_the_content(), 20); ?></p>
                        </div>
                    </div>
                <?php 
                    endwhile;
                    wp_reset_postdata();
                else:
                    // Services padrão caso não existam posts
                    $default_services = array(
                        array('title' => 'Complete Remodels', 'desc' => 'Full renovation services to transform and modernize any space, from kitchens to entire properties.', 'img' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/3.png'),
                        array('title' => 'Electrical Services', 'desc' => 'Safe and efficient electrical installations, repairs, and upgrades for residential and commercial spaces.', 'img' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/21.png'),
                        array('title' => 'Tile Floor Installation', 'desc' => 'Professional tile installation for floors, walls, and backsplashes with precise alignment and clean finish.', 'img' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/floring.png'),
                        array('title' => 'General Contracting', 'desc' => 'Comprehensive maintenance solutions to keep your property in top condition.', 'img' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/4.png'),
                        array('title' => 'Concrete Work', 'desc' => 'Professional concrete services for driveways, foundations, and structural elements.', 'img' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/5.png'),
                        array('title' => 'Professional Painting', 'desc' => 'High-quality interior and exterior painting services for a clean, fresh, and lasting finish.', 'img' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/8.png')
                    );
                    
                    foreach ($default_services as $service) :
                ?>
                    <div class="service-card">
                        <img src="<?php echo esc_url($service['img']); ?>" alt="<?php echo esc_attr($service['title']); ?>">
                        <div class="service-card-content">
                            <h3><?php echo esc_html($service['title']); ?></h3>
                            <p><?php echo esc_html($service['desc']); ?></p>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </section>

    <!-- =================== GALLERY SECTION =================== -->
    <section id="gallery">
        <div class="container">
            <h2>Our Recent Projects</h2>
            <div class="swiper gallery-swiper">
                <div class="swiper-wrapper">
                    <?php
                    $gallery = new WP_Query(array(
                        'post_type' => 'viana_gallery',
                        'posts_per_page' => -1,
                        'post_status' => 'publish'
                    ));
                    
                    if ($gallery->have_posts()) :
                        while ($gallery->have_posts()) : $gallery->the_post();
                            if (has_post_thumbnail()) :
                    ?>
                        <div class="swiper-slide">
                            <?php the_post_thumbnail('gallery-thumb', array('alt' => get_the_title())); ?>
                        </div>
                    <?php 
                            endif;
                        endwhile;
                        wp_reset_postdata();
                    else:
                        // Galeria padrão
                        $default_gallery = array(
                            'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/18.png',
                            'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/19-2.png',
                            'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/20-2.png',
                            'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/21-1.png',
                            'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/22-1.png',
                            'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/23.png'
                        );
                        
                        foreach ($default_gallery as $index => $image) :
                    ?>
                        <div class="swiper-slide">
                            <img src="<?php echo esc_url($image); ?>" alt="Project <?php echo ($index + 1); ?>">
                        </div>
                    <?php endforeach; endif; ?>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
            <div class="gallery-button-wrapper">
                <a href="#contact" class="btn">Request a Consultation</a>
            </div>
        </div>
    </section>

    <!-- =================== TESTIMONIALS SECTION =================== -->
    <section id="testimonials">
        <div class="container">
            <h2>What Our Clients Say</h2>
            <div class="swiper testimonials-swiper">
                <div class="swiper-wrapper">
                    <?php
                    $testimonials = new WP_Query(array(
                        'post_type' => 'viana_testimonial',
                        'posts_per_page' => -1,
                        'post_status' => 'publish'
                    ));
                    
                    if ($testimonials->have_posts()) :
                        while ($testimonials->have_posts()) : $testimonials->the_post();
                            $rating = get_post_meta(get_the_ID(), '_viana_testimonial_rating', true) ?: 5;
                            $author = get_post_meta(get_the_ID(), '_viana_testimonial_author', true) ?: 'Cliente Satisfeito';
                            $stars = str_repeat('★', intval($rating));
                    ?>
                        <div class="swiper-slide">
                            <div class="testimonial-card">
                                <div>
                                    <div class="testimonial-rating"><?php echo $stars; ?></div>
                                    <p><?php echo wp_trim_words(get_the_content(), 30); ?></p>
                                </div>
                                <div class="testimonial-author"><?php echo esc_html($author); ?></div>
                            </div>
                        </div>
                    <?php 
                        endwhile;
                        wp_reset_postdata();
                    else:
                        // Depoimentos padrão
                        $default_testimonials = array(
                            array('text' => 'Viana Designer Construction exceeded all our expectations! Our kitchen remodel was completed on time and within budget, and the quality is simply outstanding. Highly recommend!', 'author' => 'Sarah M. - San Francisco, CA', 'rating' => 5),
                            array('text' => 'We hired them for a full home renovation, and they transformed our outdated house into a modern masterpiece. The team was professional, courteous, and incredibly skilled.', 'author' => 'John D. - Sacramento, CA', 'rating' => 5),
                            array('text' => 'The bathroom remodel was flawless. Every detail was perfect, and they kept the work area clean and organized. True professionals!', 'author' => 'Emily R. - San Jose, CA', 'rating' => 5)
                        );
                        
                        foreach ($default_testimonials as $testimonial) :
                            $stars = str_repeat('★', $testimonial['rating']);
                    ?>
                        <div class="swiper-slide">
                            <div class="testimonial-card">
                                <div>
                                    <div class="testimonial-rating"><?php echo $stars; ?></div>
                                    <p><?php echo esc_html($testimonial['text']); ?></p>
                                </div>
                                <div class="testimonial-author"><?php echo esc_html($testimonial['author']); ?></div>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>
    </section>

    <!-- =================== LOCATION SECTION =================== -->
    <section id="location">
        <div class="container">
            <h2>Our Location & Service Area</h2>
            <div class="location-wrapper">
                <div class="map-container">
                    <?php echo wp_kses_post(viana_get_option('map_embed', '<iframe src="https://lh3.googleusercontent.com/H5e6-RL6JCOW7EAoYhByDZW0ZtPEvC7mO0X0AwUqS97DWPE4mu0P7PcxhV0_gnn_0cPXjSNWCDJI4Ia6vACSKr81KZ6lH5UDcFNYVCs=w450" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>')); ?>
                </div>
                <div class="service-area-info">
                    <h3><?php echo esc_html(viana_get_option('location_title', 'Based in Vallejo, Serving All of California')); ?></h3>
                    <p><?php echo esc_html(viana_get_option('location_text', 'Our headquarters are located in Vallejo, but our team is equipped and ready to manage projects anywhere in the state of California.')); ?></p>
                    <p>From Northern California's wine country to the bustling cities of Southern California, we bring our commitment to quality and excellence to every job site. No project is too far. Contact us to discuss how we can serve you in your city.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- =================== CONTACT SECTION =================== -->
    <section id="contact">
        <div class="container">
            <h2>Ready to Start Your Project?</h2>
            <div class="contact-wrapper">
                <div class="contact-info">
                    <h3>Get in Touch</h3>
                    <p>Let's build something great together. Contact us for a free, no-obligation quote. We are ready to answer your questions.</p>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <a href="tel:<?php echo str_replace(array('(', ')', ' ', '-'), '', viana_get_option('phone1', '+13417994092')); ?>"><?php echo viana_get_option('phone1', '+1 (341) 799-4092'); ?></a><br>
                            <a href="tel:<?php echo str_replace(array('(', ')', ' ', '-'), '', viana_get_option('phone2', '+14158509979')); ?>"><?php echo viana_get_option('phone2', '+1 (415) 850-9979'); ?></a>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:<?php echo viana_get_option('email', 'viana.designerconstruction01@gmail.com'); ?>" style="word-break: break-all;"><?php echo viana_get_option('email', 'viana.designerconstruction01@gmail.com'); ?></a>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo viana_get_option('address', '424 Coughlan St, Vallejo, CA 94590'); ?></span>
                    </div>
                </div>
                <div class="contact-form">
                    <h3>Send Us a Message</h3>
                    <form action="<?php echo admin_url('admin-post.php'); ?>" method="POST">
                        <input type="hidden" name="action" value="viana_contact_form">
                        <?php wp_nonce_field('viana_contact_form', 'viana_contact_nonce'); ?>
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="service">Service of Interest</label>
                            <select id="service" name="service">
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Complete Remodels">Complete Remodels</option>
                                <option value="Electrical Services">Electrical Services</option>
                                <option value="Tile Floor Installation">Tile Floor Installation</option>
                                <option value="Roof Renovation">Roof Renovation</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" required></textarea>
                        </div>
                        <button type="submit" class="btn">Send My Request</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>

