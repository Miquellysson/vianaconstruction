
<?php
/**
 * Arquivo de desinstalação do tema Viana Designer Construction
 * 
 * Este arquivo é executado quando o tema é deletado
 */

// Prevenir acesso direto
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

/**
 * Remover dados do tema (opcional - use com cuidado)
 * 
 * Descomente as funções abaixo apenas se você quiser remover
 * TODOS os dados do tema ao deletá-lo. Isso incluirá:
 * - Configurações do tema
 * - Posts customizados (serviços, depoimentos, galeria)
 * - Mensagens de contato
 * - Metadados relacionados
 */

function viana_uninstall_theme() {
    // ATENÇÃO: Descomente apenas se você tem certeza que quer remover todos os dados
    
    /*
    // Remover posts customizados
    $post_types = array('viana_service', 'viana_testimonial', 'viana_gallery', 'viana_contact');
    
    foreach ($post_types as $post_type) {
        $posts = get_posts(array(
            'post_type' => $post_type,
            'numberposts' => -1,
            'post_status' => array('publish', 'private', 'draft', 'trash')
        ));
        
        foreach ($posts as $post) {
            wp_delete_post($post->ID, true); // true = força exclusão permanente
        }
    }
    
    // Remover opções do tema
    $options_to_delete = array(
        'viana_phone1',
        'viana_phone2', 
        'viana_email',
        'viana_address',
        'viana_facebook',
        'viana_instagram',
        'viana_location_title',
        'viana_location_text',
        'viana_map_embed',
        'viana_theme_installed',
        'viana_theme_install_date',
        'viana_sample_data_installed'
    );
    
    foreach ($options_to_delete as $option) {
        delete_option($option);
    }
    
    // Remover metadados de páginas
    global $wpdb;
    
    $meta_keys_to_delete = array(
        '_viana_hero_title',
        '_viana_hero_subtitle', 
        '_viana_hero_bg_image',
        '_viana_about_title',
        '_viana_about_text1',
        '_viana_about_text2',
        '_viana_about_image',
        '_viana_license_text',
        '_viana_testimonial_author',
        '_viana_testimonial_rating',
        '_viana_contact_name',
        '_viana_contact_email',
        '_viana_contact_service',
        '_viana_contact_ip',
        '_viana_contact_user_agent',
        '_viana_service_image_url',
        '_viana_gallery_image_url'
    );
    
    foreach ($meta_keys_to_delete as $meta_key) {
        $wpdb->delete(
            $wpdb->postmeta,
            array('meta_key' => $meta_key),
            array('%s')
        );
    }
    
    // Limpar cache
    wp_cache_flush();
    
    // Log da desinstalação
    error_log('Tema Viana Designer Construction desinstalado em ' . date('Y-m-d H:i:s'));
    */
}

// Executar desinstalação
// viana_uninstall_theme();

?>

