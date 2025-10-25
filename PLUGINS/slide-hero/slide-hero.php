<?php
/*
Plugin Name: Slide Hero
Description: Gerencia Projetos Recentes e cria slider dinâmico no hero com até 5 imagens configuráveis, além de atualizar a seção Recent Projects.
Version: 1.2
Author: Seu Nome
*/

if ( ! defined( 'ABSPATH' ) ) exit;

// --- 1) Registrar Custom Post Type Projects ---
function sh_register_cpt_projects() {
    $labels = array(
        'name'               => 'Projetos Recentes',
        'singular_name'      => 'Projeto',
        'add_new'            => 'Adicionar Novo',
        'add_new_item'       => 'Adicionar Novo Projeto',
        'edit_item'          => 'Editar Projeto',
        'all_items'          => 'Todos os Projetos',
        'menu_name'          => 'Projetos Recentes',
        'name_admin_bar'     => 'Projeto',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-portfolio',
        'supports'           => array('title', 'thumbnail', 'editor', 'page-attributes'),
        'capability_type'    => 'post',
    );

    register_post_type('project', $args);
}
add_action('init', 'sh_register_cpt_projects');

// --- 2) Registrar configurações de slider hero ---
function sh_register_hero_settings() {
    register_setting('sh_options_group', 'sh_hero_images', [
        'sanitize_callback' => 'sh_sanitize_hero_images',
        'default' => []
    ]);
    register_setting('sh_options_group', 'sh_hero_opacity', [
        'default'           => 0.7,
        'sanitize_callback' => 'floatval'
    ]);

    add_settings_section('sh_hero_section', 'Configurações do Slide Hero', null, 'slide-hero');

    add_settings_field('sh_hero_images_field', 'Imagens do Slider (máx. 5)', 'sh_hero_images_callback', 'slide-hero', 'sh_hero_section');
    add_settings_field('sh_hero_opacity_field', 'Opacidade do Overlay (0 a 1)', 'sh_hero_opacity_callback', 'slide-hero', 'sh_hero_section');
}
add_action('admin_init', 'sh_register_hero_settings');

function sh_sanitize_hero_images($input) {
    $output = [];
    if (is_array($input)) {
        $count = 0;
        foreach ($input as $url) {
            if ($count >= 5) break; // Limite 5 imagens
            $clean_url = esc_url_raw(trim($url));
            if ($clean_url) $output[] = $clean_url;
            $count++;
        }
    }
    return $output;
}

function sh_hero_images_callback() {
    $images = get_option('sh_hero_images', []);
    ?>
    <p>Adicione URLs das imagens para o slider (máximo 5). Use URLs completas da Biblioteca de Mídia.</p>
    <?php
    for ($i = 0; $i < 5; $i++) {
        $val = isset($images[$i]) ? esc_url($images[$i]) : '';
        echo '<input type="text" name="sh_hero_images[]" value="'. $val .'" size="70" placeholder="URL da imagem '.($i+1).'" style="margin-bottom:5px;display:block;">';
    }
}

function sh_hero_opacity_callback() {
    $opacity = floatval(get_option('sh_hero_opacity', 0.7));
    ?>
    <input type="number" name="sh_hero_opacity" value="<?php echo $opacity; ?>" step="0.05" min="0" max="1" style="width:60px;">
    <p><small>Opacidade do overlay escuro, entre 0 (transparente) e 1 (opaco).</small></p>
    <?php
}

// --- 3) Criar menu admin ---
function sh_admin_menu() {
    add_menu_page(
        'Slide Hero',
        'Slide Hero',
        'manage_options',
        'slide-hero',
        'sh_admin_page',
        'dashicons-images-alt2',
        25
    );
}
add_action('admin_menu', 'sh_admin_menu');

function sh_admin_page() {
    ?>
    <div class="wrap">
        <h1>Slide Hero - Configurações</h1>
        <form method="post" action="options.php">
            <?php
                settings_fields('sh_options_group');
                do_settings_sections('slide-hero');
                submit_button();
            ?>
        </form>
        <hr style="margin:30px 0;">
        <h2>Gerencie seus Projetos Recentes</h2>
        <p>Use o menu lateral <strong>Projetos Recentes</strong> para adicionar e editar projetos com título, descrição e imagem destacada.</p>
    </div>
    <?php
}

// --- 4) Função para os projetos ---
function sh_get_projects_slides_html() {
    $args = array(
        'post_type'       => 'project',
        'posts_per_page'  => -1,
        'orderby'         => 'menu_order',
        'order'           => 'ASC'
    );
    $projects = new WP_Query($args);

    $slides_html = '';
    if ($projects->have_posts()) {
        while($projects->have_posts()) {
            $projects->the_post();
            $thumb   = get_the_post_thumbnail_url(get_the_ID(), 'medium');
            $title   = get_the_title();
            $content = get_the_content();

            $slide  = '<div class="swiper-slide" style="width:auto; cursor:pointer; text-align:center;">';
            $slide .= '<img src="'. esc_url($thumb) .'" style="width:100%; max-width:250px; border-radius:5px;" class="sh-project-thumb" />';
            $slide .= '<h3 style="margin:5px 0 0 0; font-size:1.1em;">'. esc_html($title) .'</h3>';
            $slide .= '<div class="sh-project-content" style="display:none;">'. wp_kses_post($content) .'</div>';
            $slide .= '</div>';

            $slides_html .= $slide;
        }
        wp_reset_postdata();
    } else {
        $slides_html = '<div class="swiper-slide"><p>Nenhum projeto encontrado.</p></div>';
    }

    return $slides_html;
}

// --- 5) Incluir jQuery ---
function sh_enqueue_scripts() {
    wp_enqueue_script('jquery');
}
add_action('wp_enqueue_scripts', 'sh_enqueue_scripts');

// --- 6) Injetar script para slider hero e projetos ---
function sh_inject_frontend_script() {
    $hero_images = get_option('sh_hero_images', []);
    $opacity     = floatval(get_option('sh_hero_opacity', 0.7));
    $slides_html = sh_get_projects_slides_html();

    // Criar array JS de imagens para slider hero
    $hero_images_js = json_encode($hero_images);
    ?>
<script>
jQuery(document).ready(function($){
    // --- Slider simples para background do hero ---
    var images = <?php echo $hero_images_js; ?>;
    var opacity = <?php echo $opacity; ?>;
    var index = 0;
    var hero = $('#home');
    if(images.length > 0 && hero.length){
        function setHeroBg(i){
            hero.css('background-image', 'linear-gradient(rgba(13,44,79,'+opacity+'), rgba(13,44,79,'+opacity+')), url('+images[i]+')');
            hero.css('opacity', '1');
            hero.css('transform', 'translateY(0)');
            hero.css('transition', 'background-image 1s ease-in-out');
        }

        setHeroBg(index);

        setInterval(function(){
            index++;
            if(index >= images.length) index = 0;
            setHeroBg(index);
        }, 5000); // Troca a cada 5 segundos
    }

    // --- Substituir slides do swiper dentro #gallery para projetos ---
    var swiperWrapper = $('#gallery .swiper-wrapper');
    if(swiperWrapper.length) {
        swiperWrapper.html(`<?php echo addslashes($slides_html); ?>`);

        if (window.gallerySwiper && typeof window.gallerySwiper.update === 'function') {
            window.gallerySwiper.update();
        }

        // Modal dos projetos
        $('.sh-project-thumb').off('click').on('click', function(event){
            event.preventDefault();
            if (typeof event.stopPropagation === 'function') event.stopPropagation();
            if (typeof event.stopImmediatePropagation === 'function') event.stopImmediatePropagation();

            var $thumb = $(this);
            var imgSrc = $thumb.attr('src');
            var content = $thumb.siblings('.sh-project-content').html() || '';
            var title = $thumb.siblings('h3').text() || '';

            if (typeof window.pgShowModal === 'function') {
                var caption = '';
                if (title) {
                    caption += '<h3 class="pg-modal-title">' + title + '</h3>';
                }
                if (content) {
                    caption += '<div class="pg-modal-body">' + content + '</div>';
                }
                window.pgShowModal(imgSrc, caption || null);
                return;
            }

            if($('#sh-project-modal').length === 0){
                $('body').append(`
                    <div id="sh-project-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.85);justify-content:center;align-items:center;z-index:9999;cursor:pointer;">
                        <div style="background:#fff;padding:20px;max-width:80%;max-height:80%;overflow:auto;border-radius:8px;position:relative;">
                            <span id="sh-project-close" style="position:absolute;top:5px;right:10px;cursor:pointer;font-size:28px;font-weight:bold;">&times;</span>
                            <img id="sh-project-modal-img" src="" style="max-width:100%; border-radius:5px; margin-bottom:15px;" />
                            <div id="sh-project-modal-content" style="font-size:1em; line-height:1.4;"></div>
                        </div>
                    </div>
                `);
            }
            $('#sh-project-modal-img').attr('src', imgSrc);
            $('#sh-project-modal-content').html(content);
            $('#sh-project-modal').fadeIn();

            $('#sh-project-close, #sh-project-modal').off('click').on('click', function(e){
                if(e.target.id === 'sh-project-modal' || e.target.id === 'sh-project-close'){
                    $('#sh-project-modal').fadeOut();
                }
            });
        });
    }
});
</script>
    <?php
}
add_action('wp_footer', 'sh_inject_frontend_script');
