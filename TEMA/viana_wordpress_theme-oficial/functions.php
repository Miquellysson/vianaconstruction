
<?php
// Tema Viana Designer Construction - Functions

// Definir constantes do tema
define('VIANA_THEME_VERSION', '1.0');
define('VIANA_THEME_URL', get_template_directory_uri());
define('VIANA_THEME_PATH', get_template_directory());

// Configurações básicas do tema
function viana_theme_setup() {
    // Suporte a recursos do WordPress
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    
    // Registrar menus
    register_nav_menus(array(
        'primary' => 'Menu Principal',
        'footer' => 'Menu do Footer'
    ));
    
    // Suporte a imagens destacadas
    add_image_size('service-thumb', 300, 200, true);
    add_image_size('gallery-thumb', 400, 280, true);
}
add_action('after_setup_theme', 'viana_theme_setup');

// Enfileirar scripts e estilos
function viana_enqueue_scripts() {
    // CSS
    wp_enqueue_style('viana-style', get_stylesheet_uri(), array(), VIANA_THEME_VERSION);
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0');
    
    // JavaScript
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.0', true);
    wp_enqueue_script('viana-main', get_template_directory_uri() . '/js/main.js', array('jquery', 'swiper-js'), VIANA_THEME_VERSION, true);
}
add_action('wp_enqueue_scripts', 'viana_enqueue_scripts');

// Adicionar campos personalizados ao admin
function viana_add_meta_boxes() {
    add_meta_box(
        'viana_home_settings',
        'Configurações da Página Inicial',
        'viana_home_meta_box_callback',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'viana_add_meta_boxes');

// Callback para campos personalizados
function viana_home_meta_box_callback($post) {
    wp_nonce_field('viana_save_meta_box_data', 'viana_meta_box_nonce');
    
    // Buscar valores existentes
    $hero_title = get_post_meta($post->ID, '_viana_hero_title', true);
    $hero_subtitle = get_post_meta($post->ID, '_viana_hero_subtitle', true);
    $hero_bg_image = get_post_meta($post->ID, '_viana_hero_bg_image', true);
    $about_title = get_post_meta($post->ID, '_viana_about_title', true);
    $about_text1 = get_post_meta($post->ID, '_viana_about_text1', true);
    $about_text2 = get_post_meta($post->ID, '_viana_about_text2', true);
    $about_image = get_post_meta($post->ID, '_viana_about_image', true);
    $license_text = get_post_meta($post->ID, '_viana_license_text', true);
    
    echo '<table class="form-table">';
    
    // Hero Section
    echo '<tr><td colspan="2"><h3>Seção Hero (Principal)</h3></td></tr>';
    echo '<tr><th><label for="viana_hero_title">Título Principal:</label></th>';
    echo '<td><input type="text" id="viana_hero_title" name="viana_hero_title" value="' . esc_attr($hero_title) . '" style="width: 100%;" /></td></tr>';
    
    echo '<tr><th><label for="viana_hero_subtitle">Subtítulo:</label></th>';
    echo '<td><textarea id="viana_hero_subtitle" name="viana_hero_subtitle" rows="3" style="width: 100%;">' . esc_textarea($hero_subtitle) . '</textarea></td></tr>';
    
    echo '<tr><th><label for="viana_hero_bg_image">URL da Imagem de Fundo:</label></th>';
    echo '<td><input type="url" id="viana_hero_bg_image" name="viana_hero_bg_image" value="' . esc_url($hero_bg_image) . '" style="width: 100%;" /></td></tr>';
    
    // About Section
    echo '<tr><td colspan="2"><h3>Seção Sobre Nós</h3></td></tr>';
    echo '<tr><th><label for="viana_about_title">Título da Seção:</label></th>';
    echo '<td><input type="text" id="viana_about_title" name="viana_about_title" value="' . esc_attr($about_title) . '" style="width: 100%;" /></td></tr>';
    
    echo '<tr><th><label for="viana_about_text1">Primeiro Parágrafo:</label></th>';
    echo '<td><textarea id="viana_about_text1" name="viana_about_text1" rows="4" style="width: 100%;">' . esc_textarea($about_text1) . '</textarea></td></tr>';
    
    echo '<tr><th><label for="viana_about_text2">Segundo Parágrafo:</label></th>';
    echo '<td><textarea id="viana_about_text2" name="viana_about_text2" rows="4" style="width: 100%;">' . esc_textarea($about_text2) . '</textarea></td></tr>';
    
    echo '<tr><th><label for="viana_about_image">URL da Imagem:</label></th>';
    echo '<td><input type="url" id="viana_about_image" name="viana_about_image" value="' . esc_url($about_image) . '" style="width: 100%;" /></td></tr>';
    
    echo '<tr><th><label for="viana_license_text">Texto da Licença:</label></th>';
    echo '<td><input type="text" id="viana_license_text" name="viana_license_text" value="' . esc_attr($license_text) . '" style="width: 100%;" /></td></tr>';
    
    echo '</table>';
}

// Salvar campos personalizados
function viana_save_meta_box_data($post_id) {
    if (!isset($_POST['viana_meta_box_nonce'])) {
        return;
    }
    if (!wp_verify_nonce($_POST['viana_meta_box_nonce'], 'viana_save_meta_box_data')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (isset($_POST['post_type']) && 'page' == $_POST['post_type']) {
        if (!current_user_can('edit_page', $post_id)) {
            return;
        }
    } else {
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
    }
    
    // Salvar os campos
    $fields = array(
        'viana_hero_title' => '_viana_hero_title',
        'viana_hero_subtitle' => '_viana_hero_subtitle',
        'viana_hero_bg_image' => '_viana_hero_bg_image',
        'viana_about_title' => '_viana_about_title',
        'viana_about_text1' => '_viana_about_text1',
        'viana_about_text2' => '_viana_about_text2',
        'viana_about_image' => '_viana_about_image',
        'viana_license_text' => '_viana_license_text'
    );
    
    foreach ($fields as $field => $meta_key) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post', 'viana_save_meta_box_data');

// Custom Post Type para Serviços
function viana_create_services_post_type() {
    register_post_type('viana_service',
        array(
            'labels' => array(
                'name' => 'Serviços',
                'singular_name' => 'Serviço',
                'add_new' => 'Adicionar Novo',
                'add_new_item' => 'Adicionar Novo Serviço',
                'edit_item' => 'Editar Serviço',
                'new_item' => 'Novo Serviço',
                'view_item' => 'Ver Serviço',
                'search_items' => 'Buscar Serviços',
                'not_found' => 'Nenhum serviço encontrado',
                'not_found_in_trash' => 'Nenhum serviço na lixeira'
            ),
            'public' => true,
            'has_archive' => false,
            'menu_icon' => 'dashicons-hammer',
            'supports' => array('title', 'editor', 'thumbnail'),
            'show_in_rest' => true,
        )
    );
}
add_action('init', 'viana_create_services_post_type');

// Custom Post Type para Depoimentos
function viana_create_testimonials_post_type() {
    register_post_type('viana_testimonial',
        array(
            'labels' => array(
                'name' => 'Depoimentos',
                'singular_name' => 'Depoimento',
                'add_new' => 'Adicionar Novo',
                'add_new_item' => 'Adicionar Novo Depoimento',
                'edit_item' => 'Editar Depoimento',
                'new_item' => 'Novo Depoimento',
                'view_item' => 'Ver Depoimento',
                'search_items' => 'Buscar Depoimentos',
                'not_found' => 'Nenhum depoimento encontrado',
                'not_found_in_trash' => 'Nenhum depoimento na lixeira'
            ),
            'public' => true,
            'has_archive' => false,
            'menu_icon' => 'dashicons-format-quote',
            'supports' => array('title', 'editor'),
            'show_in_rest' => true,
        )
    );
}
add_action('init', 'viana_create_testimonials_post_type');

// Custom Post Type para Galeria
function viana_create_gallery_post_type() {
    register_post_type('viana_gallery',
        array(
            'labels' => array(
                'name' => 'Galeria',
                'singular_name' => 'Projeto',
                'add_new' => 'Adicionar Novo',
                'add_new_item' => 'Adicionar Novo Projeto',
                'edit_item' => 'Editar Projeto',
                'new_item' => 'Novo Projeto',
                'view_item' => 'Ver Projeto',
                'search_items' => 'Buscar Projetos',
                'not_found' => 'Nenhum projeto encontrado',
                'not_found_in_trash' => 'Nenhum projeto na lixeira'
            ),
            'public' => true,
            'has_archive' => false,
            'menu_icon' => 'dashicons-format-gallery',
            'supports' => array('title', 'thumbnail'),
            'show_in_rest' => true,
        )
    );
}
add_action('init', 'viana_create_gallery_post_type');

// Adicionar campos personalizados para depoimentos
function viana_add_testimonial_meta_boxes() {
    add_meta_box(
        'viana_testimonial_details',
        'Detalhes do Depoimento',
        'viana_testimonial_meta_box_callback',
        'viana_testimonial',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'viana_add_testimonial_meta_boxes');

function viana_testimonial_meta_box_callback($post) {
    wp_nonce_field('viana_save_testimonial_data', 'viana_testimonial_nonce');
    
    $author = get_post_meta($post->ID, '_viana_testimonial_author', true);
    $rating = get_post_meta($post->ID, '_viana_testimonial_rating', true);
    
    echo '<table class="form-table">';
    echo '<tr><th><label for="viana_testimonial_author">Autor do Depoimento:</label></th>';
    echo '<td><input type="text" id="viana_testimonial_author" name="viana_testimonial_author" value="' . esc_attr($author) . '" style="width: 100%;" /></td></tr>';
    
    echo '<tr><th><label for="viana_testimonial_rating">Avaliação (1-5 estrelas):</label></th>';
    echo '<td><select id="viana_testimonial_rating" name="viana_testimonial_rating">';
    for ($i = 1; $i <= 5; $i++) {
        $selected = ($rating == $i) ? 'selected' : '';
        echo '<option value="' . $i . '" ' . $selected . '>' . $i . ' estrela' . ($i > 1 ? 's' : '') . '</option>';
    }
    echo '</select></td></tr>';
    echo '</table>';
}

// Salvar dados do depoimento
function viana_save_testimonial_data($post_id) {
    if (!isset($_POST['viana_testimonial_nonce'])) {
        return;
    }
    if (!wp_verify_nonce($_POST['viana_testimonial_nonce'], 'viana_save_testimonial_data')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (isset($_POST['viana_testimonial_author'])) {
        update_post_meta($post_id, '_viana_testimonial_author', sanitize_text_field($_POST['viana_testimonial_author']));
    }
    if (isset($_POST['viana_testimonial_rating'])) {
        update_post_meta($post_id, '_viana_testimonial_rating', intval($_POST['viana_testimonial_rating']));
    }
}
add_action('save_post', 'viana_save_testimonial_data');

// Página de configurações do tema
function viana_add_theme_settings_page() {
    add_theme_page(
        'Configurações do Tema',
        'Configurações Viana',
        'manage_options',
        'viana-settings',
        'viana_settings_page_callback'
    );
}
add_action('admin_menu', 'viana_add_theme_settings_page');

function viana_settings_page_callback() {
    if (isset($_POST['submit'])) {
        // Salvar configurações
        $contact_fields = array(
            'phone1' => sanitize_text_field($_POST['viana_phone1']),
            'phone2' => sanitize_text_field($_POST['viana_phone2']),
            'email' => sanitize_email($_POST['viana_email']),
            'address' => sanitize_text_field($_POST['viana_address']),
            'facebook' => esc_url_raw($_POST['viana_facebook']),
            'instagram' => esc_url_raw($_POST['viana_instagram']),
            'location_title' => sanitize_text_field($_POST['viana_location_title']),
            'location_text' => sanitize_textarea_field($_POST['viana_location_text']),
            'map_embed' => wp_kses_post($_POST['viana_map_embed'])
        );
        
        foreach ($contact_fields as $key => $value) {
            update_option('viana_' . $key, $value);
        }
        
        echo '<div class="notice notice-success"><p>Configurações salvas com sucesso!</p></div>';
    }
    
    // Buscar valores salvos
    $phone1 = get_option('viana_phone1', '+1 (341) 799-4092');
    $phone2 = get_option('viana_phone2', '+1 (415) 850-9979');
    $email = get_option('viana_email', 'viana.designerconstruction01@gmail.com');
    $address = get_option('viana_address', '424 Coughlan St, Vallejo, CA 94590');
    $facebook = get_option('viana_facebook', 'https://facebook.com');
    $instagram = get_option('viana_instagram', 'https://instagram.com');
    $location_title = get_option('viana_location_title', 'Based in Vallejo, Serving All of California');
    $location_text = get_option('viana_location_text', 'Our headquarters are located in Vallejo, but our team is equipped and ready to manage projects anywhere in the state of California.');
    $map_embed = get_option('viana_map_embed', '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3141.691948488344!2d-122.2470160846743!3d38.0531509797096!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085730a5130137b%3A0x4fca034a7aa38481!2s424%20Coughlan%20St%2C%20Vallejo%2C%20CA%2094590%2C%20USA!5e0!3m2!1sen!2s!4v1662586335358!5m2!1sen!2s" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>');
    
    ?>
    <div class="wrap">
        <h1>Configurações do Tema Viana</h1>
        <form method="post" action="">
            <table class="form-table">
                <tr>
                    <th colspan="2"><h2>Informações de Contato</h2></th>
                </tr>
                <tr>
                    <th scope="row">Telefone 1:</th>
                    <td><input type="text" name="viana_phone1" value="<?php echo esc_attr($phone1); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Telefone 2:</th>
                    <td><input type="text" name="viana_phone2" value="<?php echo esc_attr($phone2); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Email:</th>
                    <td><input type="email" name="viana_email" value="<?php echo esc_attr($email); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Endereço:</th>
                    <td><input type="text" name="viana_address" value="<?php echo esc_attr($address); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th colspan="2"><h2>Redes Sociais</h2></th>
                </tr>
                <tr>
                    <th scope="row">Facebook URL:</th>
                    <td><input type="url" name="viana_facebook" value="<?php echo esc_url($facebook); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Instagram URL:</th>
                    <td><input type="url" name="viana_instagram" value="<?php echo esc_url($instagram); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th colspan="2"><h2>Seção de Localização</h2></th>
                </tr>
                <tr>
                    <th scope="row">Título:</th>
                    <td><input type="text" name="viana_location_title" value="<?php echo esc_attr($location_title); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Texto:</th>
                    <td><textarea name="viana_location_text" rows="4" class="large-text"><?php echo esc_textarea($location_text); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row">Código do Mapa (iframe):</th>
                    <td><textarea name="viana_map_embed" rows="6" class="large-text"><?php echo esc_textarea($map_embed); ?></textarea></td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// Função auxiliar para obter configurações
function viana_get_option($option, $default = '') {
    return get_option('viana_' . $option, $default);
}

// Custom Post Type para Mensagens de Contato
function viana_create_contact_post_type() {
    register_post_type('viana_contact',
        array(
            'labels' => array(
                'name' => 'Mensagens de Contato',
                'singular_name' => 'Mensagem',
                'add_new' => 'Nova Mensagem',
                'add_new_item' => 'Adicionar Nova Mensagem',
                'edit_item' => 'Ver Mensagem',
                'new_item' => 'Nova Mensagem',
                'view_item' => 'Ver Mensagem',
                'search_items' => 'Buscar Mensagens',
                'not_found' => 'Nenhuma mensagem encontrada',
                'not_found_in_trash' => 'Nenhuma mensagem na lixeira'
            ),
            'public' => false,
            'show_ui' => true,
            'show_in_menu' => true,
            'menu_icon' => 'dashicons-email-alt',
            'supports' => array('title', 'editor'),
            'capabilities' => array(
                'create_posts' => false, // Remove "Add New" button
            ),
            'map_meta_cap' => true,
        )
    );
}
add_action('init', 'viana_create_contact_post_type');

// Processar formulário de contato
function viana_process_contact_form() {
    // Verificar nonce
    if (!isset($_POST['viana_contact_nonce']) || !wp_verify_nonce($_POST['viana_contact_nonce'], 'viana_contact_form')) {
        wp_die('Erro de segurança. Tente novamente.');
    }
    
    // Sanitizar dados
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $service = sanitize_text_field($_POST['service']);
    $message = sanitize_textarea_field($_POST['message']);
    
    // Validar dados obrigatórios
    if (empty($name) || empty($email) || empty($message)) {
        wp_redirect(add_query_arg('contact_error', 'missing_fields', wp_get_referer()));
        exit;
    }
    
    if (!is_email($email)) {
        wp_redirect(add_query_arg('contact_error', 'invalid_email', wp_get_referer()));
        exit;
    }
    
    // Criar post para a mensagem
    $post_data = array(
        'post_title' => 'Contact from: ' . $name . ' - ' . date('Y-m-d H:i'),
        'post_content' => $message,
        'post_status' => 'private',
        'post_type' => 'viana_contact',
        'post_author' => 1
    );
    
    $post_id = wp_insert_post($post_data);
    
    if ($post_id) {
        // Adicionar meta dados
        update_post_meta($post_id, '_viana_contact_name', $name);
        update_post_meta($post_id, '_viana_contact_email', $email);
        update_post_meta($post_id, '_viana_contact_service', $service);
        update_post_meta($post_id, '_viana_contact_ip', $_SERVER['REMOTE_ADDR']);
        update_post_meta($post_id, '_viana_contact_user_agent', $_SERVER['HTTP_USER_AGENT']);
        
        // Redirecionar com sucesso
        wp_redirect(add_query_arg('contact_success', '1', wp_get_referer() . '#contact'));
    } else {
        // Erro ao salvar
        wp_redirect(add_query_arg('contact_error', 'save_failed', wp_get_referer()));
    }
    exit;
}
add_action('admin_post_viana_contact_form', 'viana_process_contact_form');
add_action('admin_post_nopriv_viana_contact_form', 'viana_process_contact_form');

// Adicionar campos personalizados para mensagens de contato
function viana_add_contact_meta_boxes() {
    add_meta_box(
        'viana_contact_details',
        'Detalhes da Mensagem',
        'viana_contact_meta_box_callback',
        'viana_contact',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'viana_add_contact_meta_boxes');

function viana_contact_meta_box_callback($post) {
    $name = get_post_meta($post->ID, '_viana_contact_name', true);
    $email = get_post_meta($post->ID, '_viana_contact_email', true);
    $service = get_post_meta($post->ID, '_viana_contact_service', true);
    $ip = get_post_meta($post->ID, '_viana_contact_ip', true);
    $user_agent = get_post_meta($post->ID, '_viana_contact_user_agent', true);
    
    echo '<table class="form-table">';
    echo '<tr><th><strong>Nome:</strong></th><td>' . esc_html($name) . '</td></tr>';
    echo '<tr><th><strong>Email:</strong></th><td><a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a></td></tr>';
    echo '<tr><th><strong>Serviço de Interesse:</strong></th><td>' . esc_html($service) . '</td></tr>';
    echo '<tr><th><strong>Data/Hora:</strong></th><td>' . get_the_date('d/m/Y H:i:s', $post->ID) . '</td></tr>';
    echo '<tr><th><strong>IP Address:</strong></th><td>' . esc_html($ip) . '</td></tr>';
    echo '<tr><th><strong>User Agent:</strong></th><td>' . esc_html($user_agent) . '</td></tr>';
    echo '</table>';
    
    echo '<h3>Mensagem:</h3>';
    echo '<div style="background: #f9f9f9; padding: 15px; border-radius: 5px; margin-top: 10px;">';
    echo nl2br(esc_html($post->post_content));
    echo '</div>';
}

// Customizar colunas na lista de mensagens de contato
function viana_contact_columns($columns) {
    return array(
        'cb' => $columns['cb'],
        'title' => 'Mensagem',
        'contact_name' => 'Nome',
        'contact_email' => 'Email',
        'contact_service' => 'Serviço',
        'date' => 'Data'
    );
}
add_filter('manage_viana_contact_posts_columns', 'viana_contact_columns');

function viana_contact_column_content($column, $post_id) {
    switch ($column) {
        case 'contact_name':
            echo esc_html(get_post_meta($post_id, '_viana_contact_name', true));
            break;
        case 'contact_email':
            $email = get_post_meta($post_id, '_viana_contact_email', true);
            echo '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>';
            break;
        case 'contact_service':
            echo esc_html(get_post_meta($post_id, '_viana_contact_service', true));
            break;
    }
}
add_action('manage_viana_contact_posts_custom_column', 'viana_contact_column_content', 10, 2);

// Exibir notificações de contato no admin
function viana_contact_admin_notices() {
    if (isset($_GET['contact_success'])) {
        echo '<div class="notice notice-success is-dismissible"><p>Mensagem enviada com sucesso! Entraremos em contato em breve.</p></div>';
        echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            setTimeout(function() {
                window.location.href = window.location.href.split("?")[0] + "#contact";
            }, 100);
        });
        </script>';
    }
    
    if (isset($_GET['contact_error'])) {
        $error_message = 'Erro ao enviar mensagem. Tente novamente.';
        switch ($_GET['contact_error']) {
            case 'missing_fields':
                $error_message = 'Preencha todos os campos obrigatórios.';
                break;
            case 'invalid_email':
                $error_message = 'Email inválido. Verifique e tente novamente.';
                break;
            case 'save_failed':
                $error_message = 'Erro no servidor. Tente novamente ou entre em contato por telefone.';
                break;
        }
        echo '<div class="notice notice-error is-dismissible"><p>' . esc_html($error_message) . '</p></div>';
    }
}
add_action('wp_head', 'viana_contact_admin_notices');

// Adicionar widget de dashboard para mensagens recentes
function viana_add_dashboard_widget() {
    wp_add_dashboard_widget(
        'viana_recent_contacts',
        'Mensagens de Contato Recentes',
        'viana_dashboard_widget_content'
    );
}
add_action('wp_dashboard_setup', 'viana_add_dashboard_widget');

function viana_dashboard_widget_content() {
    $recent_contacts = get_posts(array(
        'post_type' => 'viana_contact',
        'posts_per_page' => 5,
        'post_status' => 'private'
    ));
    
    if ($recent_contacts) {
        echo '<ul>';
        foreach ($recent_contacts as $contact) {
            $name = get_post_meta($contact->ID, '_viana_contact_name', true);
            $email = get_post_meta($contact->ID, '_viana_contact_email', true);
            echo '<li>';
            echo '<strong>' . esc_html($name) . '</strong> (' . esc_html($email) . ')<br>';
            echo '<small>' . get_the_date('d/m/Y H:i', $contact->ID) . '</small>';
            echo '</li>';
        }
        echo '</ul>';
        echo '<p><a href="' . admin_url('edit.php?post_type=viana_contact') . '">Ver todas as mensagens →</a></p>';
    } else {
        echo '<p>Nenhuma mensagem de contato ainda.</p>';
    }
}

// Limpar dados ao desinstalar o tema
function viana_theme_cleanup() {
    // Remover custom post types e dados relacionados se necessário
}
register_deactivation_hook(__FILE__, 'viana_theme_cleanup');

// Adicionar suporte a logo personalizado
function viana_theme_customizer($wp_customize) {
    // Seção do logo
    $wp_customize->add_section('viana_logo_section', array(
        'title' => 'Logo da Empresa',
        'priority' => 30,
    ));
    
    // Campo do logo
    $wp_customize->add_setting('viana_logo', array(
        'default' => 'https://i.ytimg.com/vi/-imsRwiOWWI/maxresdefault.jpg',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'viana_logo', array(
        'label' => 'Upload do Logo',
        'section' => 'viana_logo_section',
        'settings' => 'viana_logo',
    )));
}
add_action('customize_register', 'viana_theme_customizer');
?>

