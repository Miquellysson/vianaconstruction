
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="main-header">
        <div class="container">
            <a href="<?php echo home_url(); ?>" class="logo">
                <?php 
                $logo_url = get_theme_mod('viana_logo', 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEgzp4Kyq4v60tzcMCWZ36AssAbQswr1xyqls9hS_set8Nhwv8_CJIK2gyBHLzdmt7JHbUwnGcxuL1B68CtSrfXY3uKGDkF1JZ5bmMq85jJxNHsCASxsEk9WgnKTWQ1ugrjXlQKRn9mVznJ3/w1200-h630-p-k-no-nu/The+top+10+websites+to+create+free+logo+for+your+blog.jpg');
                ?>
                <img src="<?php echo esc_url($logo_url); ?>" alt="<?php bloginfo('name'); ?> Logo">
            </a>
            <nav class="main-nav">
                <div class="close-btn" id="mobile-menu-close">
                    <i class="fas fa-times"></i>
                </div>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <div class="menu-toggle" id="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>

