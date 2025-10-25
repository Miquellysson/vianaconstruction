
-- Dados de Exemplo para o Tema Viana Designer Construction
-- Execute este SQL após ativar o tema para popular com dados de exemplo

-- Inserir serviços de exemplo
INSERT INTO wp_posts (post_title, post_content, post_status, post_type, post_date, post_date_gmt) VALUES
('Complete Remodels', 'Full renovation services to transform and modernize any space, from kitchens to entire properties. Our experienced team handles every aspect of your remodeling project with attention to detail and quality craftsmanship.', 'publish', 'viana_service', NOW(), NOW()),
('Electrical Services', 'Safe and efficient electrical installations, repairs, and upgrades for residential and commercial spaces. Licensed electricians ensure all work meets code requirements and safety standards.', 'publish', 'viana_service', NOW(), NOW()),
('Tile Floor Installation', 'Professional tile installation for floors, walls, and backsplashes with precise alignment and clean finish. We work with ceramic, porcelain, natural stone, and specialty tiles.', 'publish', 'viana_service', NOW(), NOW()),
('General Contracting', 'Comprehensive construction management services for residential and commercial projects. From permits to final inspection, we handle every detail of your construction project.', 'publish', 'viana_service', NOW(), NOW()),
('Concrete Work', 'Professional concrete services including foundations, driveways, sidewalks, and decorative concrete. Quality materials and expert craftsmanship for long-lasting results.', 'publish', 'viana_service', NOW(), NOW()),
('Professional Painting', 'High-quality interior and exterior painting services for a clean, fresh, and lasting finish. Premium paints and professional application techniques for beautiful results.', 'publish', 'viana_service', NOW(), NOW());

-- Inserir depoimentos de exemplo
INSERT INTO wp_posts (post_title, post_content, post_status, post_type, post_date, post_date_gmt) VALUES
('Outstanding Kitchen Remodel', 'Viana Designer Construction exceeded all our expectations! Our kitchen remodel was completed on time and within budget, and the quality is simply outstanding. Highly recommend!', 'publish', 'viana_testimonial', NOW(), NOW()),
('Professional Home Renovation', 'We hired them for a full home renovation, and they transformed our outdated house into a modern masterpiece. The team was professional, courteous, and incredibly skilled.', 'publish', 'viana_testimonial', NOW(), NOW()),
('Perfect Bathroom Remodel', 'The bathroom remodel was flawless. Every detail was perfect, and they kept the work area clean and organized. True professionals!', 'publish', 'viana_testimonial', NOW(), NOW()),
('Excellent Electrical Work', 'Their electrical team was fantastic. Quick, efficient, and fixed all our issues with no fuss. Very happy with the service.', 'publish', 'viana_testimonial', NOW(), NOW()),
('Beautiful Tile Work', 'We love our new tile floors! The installation was done expertly, and the crew was very respectful of our home. Looks amazing!', 'publish', 'viana_testimonial', NOW(), NOW());

-- Inserir projetos de galeria de exemplo
INSERT INTO wp_posts (post_title, post_content, post_status, post_type, post_date, post_date_gmt) VALUES
('Modern Kitchen Renovation', 'Complete kitchen transformation with custom cabinets, granite countertops, and modern appliances.', 'publish', 'viana_gallery', NOW(), NOW()),
('Luxury Bathroom Remodel', 'Elegant bathroom renovation featuring marble tiles, custom vanity, and premium fixtures.', 'publish', 'viana_gallery', NOW(), NOW()),
('Outdoor Deck Construction', 'Beautiful outdoor deck with composite materials and built-in seating areas.', 'publish', 'viana_gallery', NOW(), NOW()),
('Commercial Office Build-out', 'Professional office space construction with modern design and functionality.', 'publish', 'viana_gallery', NOW(), NOW()),
('Home Addition Project', 'Two-story home addition including new bedroom, bathroom, and family room.', 'publish', 'viana_gallery', NOW(), NOW());

-- Adicionar meta dados para depoimentos (ratings e autores)
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
((SELECT ID FROM wp_posts WHERE post_title = 'Outstanding Kitchen Remodel' AND post_type = 'viana_testimonial'), '_viana_testimonial_rating', '5'),
((SELECT ID FROM wp_posts WHERE post_title = 'Outstanding Kitchen Remodel' AND post_type = 'viana_testimonial'), '_viana_testimonial_author', 'Sarah M. - San Francisco, CA'),
((SELECT ID FROM wp_posts WHERE post_title = 'Professional Home Renovation' AND post_type = 'viana_testimonial'), '_viana_testimonial_rating', '5'),
((SELECT ID FROM wp_posts WHERE post_title = 'Professional Home Renovation' AND post_type = 'viana_testimonial'), '_viana_testimonial_author', 'John D. - Sacramento, CA'),
((SELECT ID FROM wp_posts WHERE post_title = 'Perfect Bathroom Remodel' AND post_type = 'viana_testimonial'), '_viana_testimonial_rating', '5'),
((SELECT ID FROM wp_posts WHERE post_title = 'Perfect Bathroom Remodel' AND post_type = 'viana_testimonial'), '_viana_testimonial_author', 'Emily R. - San Jose, CA'),
((SELECT ID FROM wp_posts WHERE post_title = 'Excellent Electrical Work' AND post_type = 'viana_testimonial'), '_viana_testimonial_rating', '5'),
((SELECT ID FROM wp_posts WHERE post_title = 'Excellent Electrical Work' AND post_type = 'viana_testimonial'), '_viana_testimonial_author', 'Michael B. - Oakland, CA'),
((SELECT ID FROM wp_posts WHERE post_title = 'Beautiful Tile Work' AND post_type = 'viana_testimonial'), '_viana_testimonial_rating', '5'),
((SELECT ID FROM wp_posts WHERE post_title = 'Beautiful Tile Work' AND post_type = 'viana_testimonial'), '_viana_testimonial_author', 'Jessica L. - San Diego, CA');

-- Inserir configurações padrão do tema
INSERT INTO wp_options (option_name, option_value) VALUES
('viana_phone1', '+1 (341) 799-4092'),
('viana_phone2', '+1 (415) 850-9979'),
('viana_email', 'viana.designerconstruction01@gmail.com'),
('viana_address', '424 Coughlan St, Vallejo, CA 94590'),
('viana_facebook', 'https://facebook.com'),
('viana_instagram', 'https://instagram.com'),
('viana_location_title', 'Based in Vallejo, Serving All of California'),
('viana_location_text', 'Our headquarters are located in Vallejo, but our team is equipped and ready to manage projects anywhere in the state of California.'),
('viana_map_embed', '<iframe src="https://upload.wikimedia.org/wikipedia/commons/c/c4/Night_falls_on_Mare_Island.jpeg" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>');

-- Criar página inicial de exemplo
INSERT INTO wp_posts (post_title, post_content, post_status, post_type, post_date, post_date_gmt, post_name) VALUES
('Home', 'Welcome to Viana Designer Construction - your trusted partner for premium construction and remodeling services in California.', 'publish', 'page', NOW(), NOW(), 'home');

-- Adicionar meta dados para a página inicial
SET @page_id = LAST_INSERT_ID();
INSERT INTO wp_postmeta (post_id, meta_key, meta_value) VALUES
(@page_id, '_viana_hero_title', 'Your Vision, Our Expertise.'),
(@page_id, '_viana_hero_subtitle', 'Viana Designer Construction is your trusted partner for premium remodeling and construction services across California. From concept to completion, we build dreams.'),
(@page_id, '_viana_hero_bg_image', 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/18.png'),
(@page_id, '_viana_about_title', 'About Viana Designer Construction'),
(@page_id, '_viana_about_text1', 'At Viana Designer Construction, we believe that every space has the potential to be transformed into something extraordinary. With years of experience serving clients across California, we specialize in delivering high-quality remodeling and construction solutions tailored to your unique needs.'),
(@page_id, '_viana_about_text2', 'Our commitment to excellence, attention to detail, and transparent communication set us apart. We work closely with our clients from the initial design phase to the final touches, ensuring a seamless and satisfying experience. Whether it\'s a dream kitchen, a luxurious bathroom, a complete home renovation, or a commercial build-out, our skilled team is dedicated to bringing your vision to life.'),
(@page_id, '_viana_about_image', 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/17.png'),
(@page_id, '_viana_license_text', 'CSLB Licensed Contractor #1055805');

-- Configurar a página como página inicial
UPDATE wp_options SET option_value = 'page' WHERE option_name = 'show_on_front';
UPDATE wp_options SET option_value = @page_id WHERE option_name = 'page_on_front';

