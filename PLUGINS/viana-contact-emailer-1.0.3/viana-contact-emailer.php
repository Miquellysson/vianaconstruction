<?php
/**
 * Plugin Name: Viana Contact Emailer (Bridge)
 * Description: Envia e-mail quando o tema salva uma nova mensagem no CPT "viana_contact". Só dispara quando tiver ao menos Nome ou E-mail. Compatível com PHP 5.6+ e envia uma única vez por post.
 * Version: 1.0.3
 * Author: ChatGPT
 * License: GPLv2 or later
 * Text Domain: viana-contact-emailer
 */

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'Viana_Contact_Emailer_Bridge' ) ) :

class Viana_Contact_Emailer_Bridge {
    const OPTION   = 'vce_settings';
    const SENTFLAG = '_vce_sent_email_at';

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'admin_menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );

        // 1) save_post do CPT (apenas se já houver dados mínimos)
        add_action( 'save_post_viana_contact', array( $this, 'maybe_send_email_on_save' ), 10, 3 );

        // 2) Quando metas forem gravadas/atualizadas (garante dados completos)
        add_action( 'added_post_meta',  array( $this, 'maybe_send_email_after_meta' ), 10, 4 );
        add_action( 'updated_post_meta',array( $this, 'maybe_send_email_after_meta' ), 10, 4 );
    }

    public function admin_menu() {
        add_options_page(
            __( 'Viana Contact Emailer', 'viana-contact-emailer' ),
            __( 'Contact Emailer', 'viana-contact-emailer' ),
            'manage_options',
            'vce-settings',
            array( $this, 'render_settings' )
        );
    }

    public function register_settings() {
        register_setting( 'vce_group', self::OPTION, array(
            'type' => 'array',
            'sanitize_callback' => array( $this, 'sanitize' ),
            'default' => array(
                'to'      => get_option( 'admin_email' ),
                'from'    => '',
                'subject' => 'Nova mensagem de contato',
                'template'=> '<h2>Nova mensagem de contato</h2>
                              <p><strong>Nome:</strong> {{name}}</p>
                              <p><strong>Email:</strong> {{email}}</p>
                              <p><strong>Serviço:</strong> {{service}}</p>
                              <p><strong>Mensagem:</strong><br>{{message}}</p>
                              <hr><small>Post: {{post_title}} (#{{post_id}}) — {{date}}</small>',
            ),
        ) );
    }

    public function sanitize( $in ) {
        $out = array();
        $out['to']      = isset($in['to'])      ? sanitize_text_field( $in['to'] ) : get_option( 'admin_email' );
        $out['from']    = isset($in['from'])    ? sanitize_text_field( $in['from'] ) : '';
        $out['subject'] = isset($in['subject']) ? sanitize_text_field( $in['subject'] ) : 'Nova mensagem de contato';
        $out['template']= isset($in['template'])? wp_kses_post( $in['template'] ) : '';
        return $out;
    }

    public function render_settings() {
        if ( ! current_user_can( 'manage_options' ) ) return;
        $o = get_option( self::OPTION, array() );
        $name = self::OPTION; ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Viana Contact Emailer', 'viana-contact-emailer' ); ?></h1>
            <p><?php esc_html_e( 'Este plugin envia e-mails quando o tema salva uma mensagem de contato (viana_contact).', 'viana-contact-emailer' ); ?></p>
            <form method="post" action="options.php">
                <?php settings_fields( 'vce_group' ); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th><label for="vce_to"><?php esc_html_e( 'Enviar para (To)', 'viana-contact-emailer' ); ?></label></th>
                        <td><input id="vce_to" class="regular-text" type="email" name="<?php echo esc_attr( $name ); ?>[to]" value="<?php echo esc_attr( isset($o['to'])?$o['to']:'' ); ?>" required></td>
                    </tr>
                    <tr>
                        <th><label for="vce_from"><?php esc_html_e( 'Remetente (From)', 'viana-contact-emailer' ); ?></label></th>
                        <td><input id="vce_from" class="regular-text" type="text" name="<?php echo esc_attr( $name ); ?>[from]" value="<?php echo esc_attr( isset($o['from'])?$o['from']:'' ); ?>" placeholder="Nome &lt;email@dominio.com&gt;"></td>
                    </tr>
                    <tr>
                        <th><label for="vce_subject"><?php esc_html_e( 'Assunto', 'viana-contact-emailer' ); ?></label></th>
                        <td><input id="vce_subject" class="regular-text" type="text" name="<?php echo esc_attr( $name ); ?>[subject]" value="<?php echo esc_attr( isset($o['subject'])?$o['subject']:'' ); ?>"></td>
                    </tr>
                    <tr>
                        <th><label for="vce_tpl"><?php esc_html_e( 'Template do e-mail (HTML)', 'viana-contact-emailer' ); ?></label></th>
                        <td>
                            <textarea id="vce_tpl" class="large-text code" rows="12" name="<?php echo esc_attr( $name ); ?>[template]"><?php echo esc_textarea( isset($o['template'])?$o['template']:'' ); ?></textarea>
                            <p class="description"><?php esc_html_e( 'Placeholders:', 'viana-contact-emailer' ); ?> <code>{{name}}</code>, <code>{{email}}</code>, <code>{{service}}</code>, <code>{{message}}</code>, <code>{{post_title}}</code>, <code>{{post_id}}</code>, <code>{{date}}</code></p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    /** save_post: envia apenas se já houver nome OU email */
    public function maybe_send_email_on_save( $post_id, $post, $update ) {
        if ( ! is_object( $post ) ) return;
        if ( $post->post_type !== 'viana_contact' ) return;
        if ( get_post_meta( $post_id, self::SENTFLAG, true ) ) return;

        $payload = $this->collect_payload( $post_id, $post );
        if ( empty( $payload['name'] ) && empty( $payload['email'] ) ) {
            return; // aguarda metas
        }
        $this->dispatch( $payload );
    }

    /** metas: quando chegarem, envia (se não enviou) */
    public function maybe_send_email_after_meta( $meta_id, $post_id, $meta_key, $meta_value ) {
        $post = get_post( $post_id );
        if ( ! $post || $post->post_type !== 'viana_contact' ) return;
        if ( get_post_meta( $post_id, self::SENTFLAG, true ) ) return;

        $interested = array( '_viana_contact_name', '_viana_contact_email', '_viana_contact_service' );
        if ( ! in_array( $meta_key, $interested, true ) ) return;

        $payload = $this->collect_payload( $post_id, $post );
        if ( empty( $payload['name'] ) && empty( $payload['email'] ) ) {
            return;
        }
        $this->dispatch( $payload );
    }

    private function collect_payload( $post_id, $post ) {
        $name    = get_post_meta( $post_id, '_viana_contact_name', true );
        $email   = get_post_meta( $post_id, '_viana_contact_email', true );
        $service = get_post_meta( $post_id, '_viana_contact_service', true );
        $message = is_object($post) ? $post->post_content : '';

        // Fallback via POST no mesmo request
        if ( empty($name)    && isset($_POST['name']) )    $name    = sanitize_text_field( wp_unslash( $_POST['name'] ) );
        if ( empty($email)   && isset($_POST['email']) )   $email   = sanitize_email( wp_unslash( $_POST['email'] ) );
        if ( empty($service) && isset($_POST['service']) ) $service = sanitize_text_field( wp_unslash( $_POST['service'] ) );
        if ( empty($message) && isset($_POST['message']) ) $message = sanitize_textarea_field( wp_unslash( $_POST['message'] ) );

        return array(
            'post_id'    => (int) $post_id,
            'post_title' => get_the_title( $post_id ),
            'date'       => current_time( 'mysql' ),
            'name'       => $name,
            'email'      => $email,
            'service'    => $service,
            'message'    => $message,
        );
    }

    private function dispatch( $data ) {
        $o = get_option( self::OPTION, array() );
        $to      = ( isset($o['to'])      && $o['to'] )      ? $o['to']      : get_option( 'admin_email' );
        $subject = ( isset($o['subject']) && $o['subject'] ) ? $o['subject'] : __( 'Nova mensagem de contato', 'viana-contact-emailer' );

        $template = isset($o['template']) ? $o['template'] : '';
        if ( empty( $template ) ) {
            $template = '<h2>Nova mensagem de contato</h2>
                         <p><strong>Nome:</strong> {{name}}</p>
                         <p><strong>Email:</strong> {{email}}</p>
                         <p><strong>Serviço:</strong> {{service}}</p>
                         <p><strong>Mensagem:</strong><br>{{message}}</p>
                         <hr><small>Post: {{post_title}} (#{{post_id}}) — {{date}}</small>';
        }

        $repl = array(
            '{{name}}'       => esc_html( isset($data['name']) ? $data['name'] : '' ),
            '{{email}}'      => esc_html( isset($data['email']) ? $data['email'] : '' ),
            '{{service}}'    => esc_html( isset($data['service']) ? $data['service'] : '' ),
            '{{message}}'    => nl2br( wp_kses_post( isset($data['message']) ? $data['message'] : '' ) ),
            '{{post_title}}' => esc_html( isset($data['post_title']) ? $data['post_title'] : '' ),
            '{{post_id}}'    => (string) ( isset($data['post_id']) ? (int)$data['post_id'] : 0 ),
            '{{date}}'       => esc_html( isset($data['date']) ? $data['date'] : '' ),
        );

        $body = strtr( $template, $repl );

        $headers = array( 'Content-Type: text/html; charset=UTF-8' );
        if ( isset($o['from']) && $o['from'] ) $headers[] = 'From: ' . $o['from'];
        if ( ! empty( $data['email'] ) ) {
            $name_for_reply = isset($data['name']) ? $data['name'] : '';
            $headers[] = 'Reply-To: ' . $name_for_reply . ' <' . $data['email'] . '>';
        }

        wp_mail( $to, $subject, $body, $headers );
        if ( ! empty( $data['post_id'] ) ) {
            update_post_meta( (int)$data['post_id'], self::SENTFLAG, current_time( 'mysql' ) );
        }
    }
}

new Viana_Contact_Emailer_Bridge();

endif;
