
<?php
/**
 * Instalador Automático - Tema Viana Designer Construction
 * 
 * Este arquivo pode ser usado para automatizar a configuração inicial do tema
 * Execute via WP-CLI ou através do admin do WordPress
 */

// Prevenir acesso direto
if (!defined('ABSPATH')) {
    exit;
}

class VianaThemeInstaller {
    
    public function __construct() {
        add_action('after_switch_theme', array($this, 'install_theme_data'));
        add_action('admin_menu', array($this, 'add_installer_page'));
    }
    
    /**
     * Instalar dados iniciais do tema
     */
    public function install_theme_data() {
        // Configurar opções básicas
        $this->setup_theme_options();
        
        // Criar página inicial
        $this->create_home_page();
        
        // Instalar dados de exemplo (opcional)
        if (get_option('viana_install_sample_data', false)) {
            $this->install_sample_data();
        }
        
        // Flush rewrite rules
        flush_rewrite_rules();
        
        // Marcar tema como instalado
        update_option('viana_theme_installed', true);
        update_option('viana_theme_install_date', current_time('mysql'));
    }
    
    /**
     * Configurar opções básicas do tema
     */
    private function setup_theme_options() {
        $default_options = array(
            'viana_phone1' => '+1 (341) 799-4092',
            'viana_phone2' => '+1 (415) 850-9979',
            'viana_email' => 'viana.designerconstruction01@gmail.com',
            'viana_address' => '424 Coughlan St, Vallejo, CA 94590',
            'viana_facebook' => 'https://facebook.com',
            'viana_instagram' => 'https://instagram.com',
            'viana_location_title' => 'Based in Vallejo, Serving All of California',
            'viana_location_text' => 'Our headquarters are located in Vallejo, but our team is equipped and ready to manage projects anywhere in the state of California.',
            'viana_map_embed' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3141.691948488344!2d-122.2470160846743!3d38.0531509797096!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085730a5130137b%3A0x4fca034a7aa38481!2s424%20Coughlan%20St%2C%20Vallejo%2C%20CA%2094590%2C%20USA!5e0!3m2!1sen!2s!4v1662586335358!5m2!1sen!2s" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>'
        );
        
        foreach ($default_options as $option_name => $option_value) {
            if (!get_option($option_name)) {
                update_option($option_name, $option_value);
            }
        }
        
        // Configurar opções do WordPress
        update_option('show_on_front', 'page');
        update_option('permalink_structure', '/%postname%/');
    }
    
    /**
     * Criar página inicial
     */
    private function create_home_page() {
        // Verificar se página inicial já existe
        $home_page = get_page_by_title('Home');
        
        if (!$home_page) {
            $page_data = array(
                'post_title' => 'Home',
                'post_content' => 'Welcome to Viana Designer Construction - your trusted partner for premium construction and remodeling services in California.',
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_name' => 'home'
            );
            
            $page_id = wp_insert_post($page_data);
            
            if ($page_id) {
                // Definir como página inicial
                update_option('page_on_front', $page_id);
                
                // Adicionar meta dados
                $meta_data = array(
                    '_viana_hero_title' => 'Your Vision, Our Expertise.',
                    '_viana_hero_subtitle' => 'Viana Designer Construction is your trusted partner for premium remodeling and construction services across California. From concept to completion, we build dreams.',
                    '_viana_hero_bg_image' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/18.png',
                    '_viana_about_title' => 'About Viana Designer Construction',
                    '_viana_about_text1' => 'At Viana Designer Construction, we believe that every space has the potential to be transformed into something extraordinary. With years of experience serving clients across California, we specialize in delivering high-quality remodeling and construction solutions tailored to your unique needs.',
                    '_viana_about_text2' => 'Our commitment to excellence, attention to detail, and transparent communication set us apart. We work closely with our clients from the initial design phase to the final touches, ensuring a seamless and satisfying experience.',
                    '_viana_about_image' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/17.png',
                    '_viana_license_text' => 'CSLB Licensed Contractor #1055805'
                );
                
                foreach ($meta_data as $meta_key => $meta_value) {
                    update_post_meta($page_id, $meta_key, $meta_value);
                }
            }
        }
    }
    
    /**
     * Instalar dados de exemplo
     */
    public function install_sample_data() {
        // Criar serviços de exemplo
        $this->create_sample_services();
        
        // Criar depoimentos de exemplo
        $this->create_sample_testimonials();
        
        // Criar projetos de galeria
        $this->create_sample_gallery();
    }
    
    private function create_sample_services() {
        $services = array(
            array(
                'title' => 'Complete Remodels',
                'content' => 'Full renovation services to transform and modernize any space, from kitchens to entire properties. Our experienced team handles every aspect of your remodeling project with attention to detail and quality craftsmanship.',
                'image' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/3.png'
            ),
            array(
                'title' => 'Electrical Services',
                'content' => 'Safe and efficient electrical installations, repairs, and upgrades for residential and commercial spaces. Licensed electricians ensure all work meets code requirements and safety standards.',
                'image' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/21.png'
            ),
            array(
                'title' => 'Tile Floor Installation',
                'content' => 'Professional tile installation for floors, walls, and backsplashes with precise alignment and clean finish. We work with ceramic, porcelain, natural stone, and specialty tiles.',
                'image' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/floring.png'
            ),
            array(
                'title' => 'Professional Painting',
                'content' => 'High-quality interior and exterior painting services for a clean, fresh, and lasting finish. Premium paints and professional application techniques for beautiful results.',
                'image' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/8.png'
            )
        );
        
        foreach ($services as $service) {
            $post_data = array(
                'post_title' => $service['title'],
                'post_content' => $service['content'],
                'post_status' => 'publish',
                'post_type' => 'viana_service'
            );
            
            $post_id = wp_insert_post($post_data);
            
            if ($post_id && $service['image']) {
                // Aqui você poderia fazer upload da imagem e definir como featured image
                // Por simplicidade, apenas salvamos a URL
                update_post_meta($post_id, '_viana_service_image_url', $service['image']);
            }
        }
    }
    
    private function create_sample_testimonials() {
        $testimonials = array(
            array(
                'title' => 'Outstanding Kitchen Remodel',
                'content' => 'Viana Designer Construction exceeded all our expectations! Our kitchen remodel was completed on time and within budget, and the quality is simply outstanding. Highly recommend!',
                'author' => 'Sarah M. - San Francisco, CA',
                'rating' => 5
            ),
            array(
                'title' => 'Professional Home Renovation',
                'content' => 'We hired them for a full home renovation, and they transformed our outdated house into a modern masterpiece. The team was professional, courteous, and incredibly skilled.',
                'author' => 'John D. - Sacramento, CA',
                'rating' => 5
            ),
            array(
                'title' => 'Perfect Bathroom Remodel',
                'content' => 'The bathroom remodel was flawless. Every detail was perfect, and they kept the work area clean and organized. True professionals!',
                'author' => 'Emily R. - San Jose, CA',
                'rating' => 5
            )
        );
        
        foreach ($testimonials as $testimonial) {
            $post_data = array(
                'post_title' => $testimonial['title'],
                'post_content' => $testimonial['content'],
                'post_status' => 'publish',
                'post_type' => 'viana_testimonial'
            );
            
            $post_id = wp_insert_post($post_data);
            
            if ($post_id) {
                update_post_meta($post_id, '_viana_testimonial_author', $testimonial['author']);
                update_post_meta($post_id, '_viana_testimonial_rating', $testimonial['rating']);
            }
        }
    }
    
    private function create_sample_gallery() {
        $projects = array(
            array(
                'title' => 'Modern Kitchen Renovation',
                'content' => 'Complete kitchen transformation with custom cabinets, granite countertops, and modern appliances.',
                'image' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/18.png'
            ),
            array(
                'title' => 'Luxury Bathroom Remodel',
                'content' => 'Elegant bathroom renovation featuring marble tiles, custom vanity, and premium fixtures.',
                'image' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/19-2.png'
            ),
            array(
                'title' => 'Outdoor Deck Construction',
                'content' => 'Beautiful outdoor deck with composite materials and built-in seating areas.',
                'image' => 'https://vianadesignerconstruction.com/wp-content/uploads/2025/04/20-2.png'
            )
        );
        
        foreach ($projects as $project) {
            $post_data = array(
                'post_title' => $project['title'],
                'post_content' => $project['content'],
                'post_status' => 'publish',
                'post_type' => 'viana_gallery'
            );
            
            $post_id = wp_insert_post($post_data);
            
            if ($post_id && $project['image']) {
                update_post_meta($post_id, '_viana_gallery_image_url', $project['image']);
            }
        }
    }
    
    /**
     * Adicionar página do instalador no admin
     */
    public function add_installer_page() {
        if (!get_option('viana_theme_installed')) {
            add_theme_page(
                'Instalador Viana',
                'Instalador Viana',
                'manage_options',
                'viana-installer',
                array($this, 'installer_page_callback')
            );
        }
    }
    
    public function installer_page_callback() {
        if (isset($_POST['install_sample_data']) && current_user_can('manage_options')) {
            check_admin_referer('viana_install_sample_data');
            
            $this->install_sample_data();
            update_option('viana_sample_data_installed', true);
            
            echo '<div class="notice notice-success"><p>Dados de exemplo instalados com sucesso!</p></div>';
        }
        ?>
        <div class="wrap">
            <h1>Instalador do Tema Viana Designer Construction</h1>
            
            <div style="background: white; padding: 20px; margin: 20px 0; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <h2>🎉 Tema Instalado com Sucesso!</h2>
                <p>O tema Viana Designer Construction foi instalado e configurado automaticamente.</p>
                
                <h3>✅ O que foi configurado:</h3>
                <ul>
                    <li>Informações de contato padrão</li>
                    <li>Página inicial criada e configurada</li>
                    <li>Configurações de permalink</li>
                    <li>Opções básicas do tema</li>
                </ul>
                
                <h3>📝 Próximos Passos:</h3>
                <ol>
                    <li>Vá em <strong>Aparência → Personalizar → Logo da Empresa</strong> para adicionar seu logo</li>
                    <li>Acesse <strong>Aparência → Configurações Viana</strong> para atualizar informações de contato</li>
                    <li>Adicione seus serviços em <strong>Serviços → Adicionar Novo</strong></li>
                    <li>Adicione depoimentos em <strong>Depoimentos → Adicionar Novo</strong></li>
                    <li>Adicione projetos em <strong>Galeria → Adicionar Novo</strong></li>
                </ol>
                
                <?php if (!get_option('viana_sample_data_installed')) : ?>
                <h3>🚀 Dados de Exemplo (Opcional)</h3>
                <p>Instale dados de exemplo para ver como o tema funciona:</p>
                <form method="post" style="margin: 20px 0;">
                    <?php wp_nonce_field('viana_install_sample_data'); ?>
                    <input type="submit" name="install_sample_data" class="button button-primary" value="Instalar Dados de Exemplo" />
                </form>
                <?php else : ?>
                <p><strong>✅ Dados de exemplo já instalados!</strong></p>
                <?php endif; ?>
                
                <h3>📚 Documentação</h3>
                <p>Para mais informações, consulte:</p>
                <ul>
                    <li><a href="<?php echo get_template_directory_uri(); ?>/README.md" target="_blank">README.md - Documentação Principal</a></li>
                    <li><a href="<?php echo get_template_directory_uri(); ?>/INSTALLATION.md" target="_blank">INSTALLATION.md - Guia de Instalação Detalhado</a></li>
                    <li><a href="<?php echo get_template_directory_uri(); ?>/CHANGELOG.md" target="_blank">CHANGELOG.md - Histórico de Alterações</a></li>
                </ul>
                
                <div style="background: #f0f8ff; padding: 15px; border-left: 4px solid #0073aa; margin: 20px 0;">
                    <p><strong>💡 Dica:</strong> Depois de configurar tudo, você pode visitar seu site para ver como ficou!</p>
                    <p><a href="<?php echo home_url(); ?>" class="button" target="_blank">Ver Site →</a></p>
                </div>
            </div>
        </div>
        <?php
    }
}

// Inicializar instalador se estamos no admin
if (is_admin()) {
    new VianaThemeInstaller();
}

/**
 * Função para uso via WP-CLI
 */
if (defined('WP_CLI') && WP_CLI) {
    WP_CLI::add_command('viana install', function($args, $assoc_args) {
        $installer = new VianaThemeInstaller();
        $installer->install_theme_data();
        
        if (isset($assoc_args['sample-data'])) {
            $installer->install_sample_data();
            WP_CLI::success('Theme installed with sample data!');
        } else {
            WP_CLI::success('Theme installed successfully!');
        }
    });
}
?>

