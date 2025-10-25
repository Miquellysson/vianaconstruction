
<!-- =================== FOOTER =================== -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-column">
                    <h4>Viana Designer Construction</h4>
                    <p>Transforming spaces with quality, integrity, and unmatched craftsmanship across California.</p>
                </div>
                <div class="footer-column">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#gallery">Our Work</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Contact Info</h4>
                    <ul>
                        <li><i class="fas fa-phone"></i><a href="tel:<?php echo str_replace(array('(', ')', ' ', '-'), '', viana_get_option('phone1', '+13417994092')); ?>"><?php echo viana_get_option('phone1', '+1 (341) 799-4092'); ?></a></li>
                        <li><i class="fas fa-phone"></i><a href="tel:<?php echo str_replace(array('(', ')', ' ', '-'), '', viana_get_option('phone2', '+14158509979')); ?>"><?php echo viana_get_option('phone2', '+1 (415) 850-9979'); ?></a></li>
                        <li><i class="fas fa-envelope"></i><a href="mailto:<?php echo viana_get_option('email', 'viana.designerconstruction01@gmail.com'); ?>"><?php echo viana_get_option('email', 'viana.designerconstruction01@gmail.com'); ?></a></li>
                        <li><i class="fas fa-map-marker-alt"></i><span><?php echo viana_get_option('address', '424 Coughlan St, Vallejo, CA'); ?></span></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Follow Us</h4>
                    <div class="social-icons">
                        <a href="<?php echo viana_get_option('instagram', 'https://instagram.com'); ?>" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="<?php echo viana_get_option('facebook', 'https://facebook.com'); ?>" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                © <?php echo date('Y'); ?> Viana Designer Construction. All Rights Reserved. | CSLB #1055805
            </div>
        </div>
    </footer>

    <!-- =================== FLOATING PHONE BUTTON =================== -->
    <a href="tel:<?php echo str_replace(array('(', ')', ' ', '-'), '', viana_get_option('phone1', '+13417994092')); ?>" id="floating-phone-btn" aria-label="Call Us">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
            <path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/>
        </svg>
    </a>

    <?php wp_footer(); ?>
</body>
</html>

