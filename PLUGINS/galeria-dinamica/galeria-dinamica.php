<?php
/*
Plugin Name: Projects Gallery FINAL SAFE
Description: Galeria 100% funcional sem quebrar nada - 5px spacing sem títulos
Version: FINAL-SAFE
Author: Seu Nome
*/

if ( ! defined( 'ABSPATH' ) ) exit;

// --- 1) CPT Projects ---
function pg_register_cpt_projects() {
    $slug = 'project';

    if (post_type_exists($slug)) {
        add_post_type_support($slug, 'thumbnail');
        add_post_type_support($slug, 'page-attributes');
        add_post_type_support($slug, 'editor');
        add_post_type_support($slug, 'title');
        return;
    }

    register_post_type($slug, array(
        'labels' => array('name' => 'Galeria Projetos', 'singular_name' => 'Projeto', 'menu_name' => 'Galeria Projetos'),
        'public' => true, 'show_ui' => true, 'show_in_menu' => true, 'menu_position' => 20,
        'menu_icon' => 'dashicons-images-alt2', 'supports' => array('title', 'editor', 'thumbnail', 'page-attributes'),
    ));
}
add_action('init', 'pg_register_cpt_projects');

// --- 2) Admin ---
function pg_admin_menu() {
    add_menu_page('Galeria Projetos', 'Galeria Projetos', 'manage_options', 'galeria-projetos', 'pg_admin_page', 'dashicons-images-alt2', 25);
}
add_action('admin_menu', 'pg_admin_menu');

function pg_admin_page() {
    if (isset($_POST['add_images']) && !empty($_POST['selected_media_ids'])) {
        $created_count = pg_process_media_selection();
        if ($created_count > 0) {
            echo '<div class="notice notice-success"><p>✅ ' . esc_html($created_count) . ' imagens adicionadas!</p></div>';
        }
    }
    $projects_count = wp_count_posts('project')->publish;
    ?>
    <div class="wrap">
        <h1>🖼️ Galeria de Projetos (<?php echo esc_html($projects_count); ?> imagens)</h1>
        <div class="card">
            <h2>Adicionar Novas Imagens</h2>
            <form method="post">
                <?php wp_nonce_field('pg_media_nonce', 'pg_media_nonce_field'); ?>
                <p><button type="button" class="button button-primary button-hero" id="pg-select-media">Selecionar Múltiplas Imagens</button></p>
                <div id="pg-selected-preview">
                    <p class="pg-no-images-notice">Nenhuma imagem selecionada.</p>
                </div>
                <input type="hidden" name="selected_media_ids" id="pg-selected-ids">
                <p id="pg-submit-area"><?php submit_button('Adicionar Imagens à Galeria', 'primary', 'add_images', false); ?></p>
            </form>
        </div>
    </div>
    <script>
    jQuery(document).ready(function($) {
        $('#pg-select-media').click(function(e) {
            e.preventDefault();
            var mediaFrame = wp.media({title: 'Selecionar Imagens', button: {text: 'Usar imagens'}, multiple: true, library: {type: 'image'}});
            mediaFrame.on('select', function() {
                var selection = mediaFrame.state().get('selection'), 
                    selectedIds = [], 
                    previewHtml = '<div class="pg-preview-grid">';
                
                selection.each(function(attachment) {
                    var data = attachment.toJSON();
                    selectedIds.push(data.id);
                    var thumbUrl = data.sizes && data.sizes.thumbnail ? data.sizes.thumbnail.url : data.url;
                    previewHtml += '<img src="' + thumbUrl + '" class="pg-preview-thumb">';
                });
                
                previewHtml += '</div>';
                
                $('#pg-selected-preview').empty().html(previewHtml); 
                $('#pg-selected-ids').val(selectedIds.join(',')); 
                $('#pg-submit-area').show();
            });
            mediaFrame.open();
        });
    });
    </script>
    <?php
}

function pg_process_media_selection() {
    if (!current_user_can('manage_options')) {
        return 0;
    }

    if (!isset($_POST['pg_media_nonce_field']) || !wp_verify_nonce($_POST['pg_media_nonce_field'], 'pg_media_nonce')) {
        return 0;
    }

    $media_ids = array_map('intval', explode(',', sanitize_text_field($_POST['selected_media_ids'] ?? '')));
    $slug = 'project';
    $created_count = 0; 
    $existing_count = wp_count_posts($slug)->publish;

    foreach ($media_ids as $attachment_id) {
        if (wp_attachment_is_image($attachment_id)) {
            $new_post_title = sanitize_text_field('Projeto #' . ($existing_count + $created_count + 1));
            
            $new_post_id = wp_insert_post(array(
                'post_title' => $new_post_title, 
                'post_status' => 'publish', 
                'post_type' => $slug, 
                'menu_order' => $existing_count + $created_count + 1
            ));

            if ($new_post_id) { 
                set_post_thumbnail($new_post_id, $attachment_id);
                $created_count++; 
            }
        }
    }
    return $created_count;
}

function pg_admin_scripts_and_styles($hook) {
    if ($hook !== 'toplevel_page_galeria-projetos') { 
        return;
    }
    wp_enqueue_media(); 
    wp_enqueue_script('jquery'); 

    add_action('admin_head', 'pg_admin_inline_styles');
}
add_action('admin_enqueue_scripts', 'pg_admin_scripts_and_styles');

function pg_admin_inline_styles() {
    ?>
    <style>
        #pg-submit-area { display: none; }
        .pg-preview-grid { display: flex; gap: 15px; padding: 10px 0; flex-wrap: wrap; }
        .pg-preview-thumb { width: 100px; height: 100px; object-fit: cover; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .pg-no-images-notice { color: #777; font-style: italic; padding: 20px 0; margin: 0; }
        .toplevel_page_galeria-projetos .card {
            background: #fff;
            padding: 1px 20px 20px;
            margin-top: 20px;
            border: 1px solid #ccd0d4;
            box-shadow: 0 1px 1px rgba(0,0,0,.04);
        }
    </style>
    <?php
}

// --- 3) MODAL MELHORADO COM NAVEGAÇÃO E SWIPE ---
function pg_isolated_modal() {
    ?>
    <style>
    #gallery .swiper-slide { margin-right: 5px !important; }
    #gallery .swiper-slide:last-child { margin-right: 0 !important; }
    #gallery .swiper-wrapper { margin-right: -5px; }
    #gallery h1, #gallery h2, #gallery h3, #gallery h4, #gallery h5, #gallery h6 { display: none !important; }

    #pg-isolated-modal {
        position: fixed; top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.95);
        z-index: 999999;
        display: none;
        align-items: center; justify-content: center;
        -webkit-backdrop-filter: blur(5px);
        backdrop-filter: blur(5px);
    }
    #pg-isolated-inner {
        width: 100%; height: 100%;
        display: flex; align-items: center; justify-content: center;
    }
    #pg-isolated-modal img {
        max-width: 95vw; max-height: 95vh;
        object-fit: contain;
        transition: opacity 0.3s ease, transform 0.3s ease;
        opacity: 0;
        transform: scale(0.95);
    }
    #pg-isolated-modal img.pg-loaded {
        opacity: 1;
        transform: scale(1);
    }

    .pg-modal-btn {
        position: fixed;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        border: none;
        font-size: 40px;
        cursor: pointer;
        padding: 10px 15px;
        border-radius: 50%;
        width: 60px; height: 60px;
        display: flex; align-items: center; justify-content: center;
        line-height: 1;
        transition: background 0.2s ease;
        z-index: 1000000;
        -webkit-tap-highlight-color: transparent;
    }
    .pg-modal-btn:hover { background: rgba(255, 255, 255, 0.2); }
    #pg-modal-prev { left: 15px; }
    #pg-modal-next { right: 15px; }
    #pg-modal-close {
        top: 15px; right: 15px;
        left: auto;
        transform: none;
        width: 45px; height: 45px;
        font-size: 30px;
    }
    .pg-modal-btn.pg-hidden { display: none; }
    </style>

    <div id="pg-isolated-modal">
        <div id="pg-isolated-inner">
            <img id="pg-isolated-img" src="" alt="">
        </div>
        <button id="pg-modal-prev" class="pg-modal-btn" aria-label="Anterior">&lsaquo;</button>
        <button id="pg-modal-next" class="pg-modal-btn" aria-label="Próximo">&rsaquo;</button>
        <button id="pg-modal-close" class="pg-modal-btn" aria-label="Fechar">&times;</button>
    </div>

    <script>
    (function(){
        var modal = document.getElementById('pg-isolated-modal');
        if (!modal) return;

        var imgEl = document.getElementById('pg-isolated-img');
        var prevBtn = document.getElementById('pg-modal-prev');
        var nextBtn = document.getElementById('pg-modal-next');
        var closeBtn = document.getElementById('pg-modal-close');

        var galleryItems = [];
        var currentIndex = -1;
        var touchstartX = 0;
        var touchendX = 0;

        function showImage(index) {
            if (index < 0 || index >= galleryItems.length) return;
            
            var imageUrl = galleryItems[index];
            if (!imageUrl) return;

            currentIndex = index;
            imgEl.classList.remove('pg-loaded');

            var tempImg = new Image();
            tempImg.onload = function() {
                imgEl.src = imageUrl;
                imgEl.classList.add('pg-loaded');
            };
            tempImg.src = imageUrl;

            prevBtn.classList.toggle('pg-hidden', currentIndex === 0);
            nextBtn.classList.toggle('pg-hidden', currentIndex === galleryItems.length - 1);
        }

        function showNext() {
            if (currentIndex < galleryItems.length - 1) {
                showImage(currentIndex + 1);
            }
        }

        function showPrev() {
            if (currentIndex > 0) {
                showImage(currentIndex - 1);
            }
        }

        window.pgShowModal = function(index) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            showImage(index);
        };

        window.pgHideModal = function() {
            modal.style.display = 'none';
            imgEl.src = '';
            imgEl.classList.remove('pg-loaded');
            document.body.style.overflow = '';
        };

        function handleSwipe() {
            if (touchendX < touchstartX - 50) showNext();
            if (touchendX > touchstartX + 50) showPrev();
        }

        function initGallery() {
            var galleryImages = document.querySelectorAll('#gallery .swiper-slide img:not([data-pg-modal-initialized])');
            if (galleryImages.length === 0) return false;

            var newGalleryItems = [];
            galleryImages.forEach(function(img) {
                img.dataset.pgModalInitialized = 'true';

                var src = img.dataset.src || img.currentSrc || img.src;

                if (!src || typeof src !== 'string' || src.trim() === '') {
                    return; 
                }

                var fullSizeSrc = src.replace(/-\d+x\d+(\.[^.]+)$/, '$1');
                var itemIndex = newGalleryItems.push(fullSizeSrc) - 1;

                img.style.cursor = 'pointer';
                img.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    galleryItems = newGalleryItems;
                    pgShowModal(itemIndex);
                });
            });
            return newGalleryItems.length > 0;
        }

        document.addEventListener('DOMContentLoaded', function() {
            var attempts = 0;
            var maxAttempts = 20;
            var galleryInitCheck = setInterval(function() {
                if (initGallery() || attempts > maxAttempts) {
                    clearInterval(galleryInitCheck);
                }
                attempts++;
            }, 500);

            closeBtn.addEventListener('click', pgHideModal);
            modal.addEventListener('click', function(e) {
                if (e.target === modal) pgHideModal();
            });
            nextBtn.addEventListener('click', showNext);
            prevBtn.addEventListener('click', showPrev);

            document.addEventListener('keydown', function(e) {
                if (modal.style.display !== 'flex') return;
                if (e.key === 'Escape') pgHideModal();
                if (e.key === 'ArrowRight') showNext();
                if (e.key === 'ArrowLeft') showPrev();
            });

            modal.addEventListener('touchstart', function(event) {
                touchstartX = event.changedTouches[0].screenX;
            }, { passive: true });

            modal.addEventListener('touchend', function(event) {
                touchendX = event.changedTouches[0].screenX;
                handleSwipe();
            }, { passive: true });
        });
    })();
    </script>
    <?php
}
add_action('wp_footer', 'pg_isolated_modal', 50);