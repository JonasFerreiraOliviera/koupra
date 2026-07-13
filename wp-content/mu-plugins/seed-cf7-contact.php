<?php
/**
 * Cria o formulário de contacto do Koupra no Contact Form 7.
 * Executa uma única vez após o CF7 estar activo.
 * Para recriar: apagar o option 'koupra_cf7_contact_id' em WP Admin → Ferramentas → Options.
 *
 * Prioridade 99 — garante que o CF7 já registou o CPT wpcf7_contact_form
 * (que acontece no init com prioridade 10) antes de este seed correr.
 */
add_action( 'init', function () {

    if ( ! post_type_exists( 'wpcf7_contact_form' ) ) return;
    if ( get_option( 'koupra_cf7_contact_id' ) ) return;

    $form_content = '<p><label>Nome<br>[text* nome placeholder "Seu nome"]</label></p>
<p><label>E-mail<br>[email* email placeholder "seu@email.com"]</label></p>
<p><label>Mensagem<br>[textarea* mensagem rows:5 placeholder "Escreva sua mensagem…"]</label></p>
<p>[submit "Enviar mensagem"]</p>';

    $host   = sanitize_text_field( wp_parse_url( home_url(), PHP_URL_HOST ) ?: 'localhost' );
    $sender = get_bloginfo( 'name' ) . ' <wordpress@' . $host . '>';

    $mail = [
        'active'             => true,
        'recipient'          => get_option( 'admin_email' ),
        'sender'             => $sender,
        'subject'            => '[' . get_bloginfo( 'name' ) . '] Mensagem de contato — [nome]',
        'body'               => "De: [nome] <[email]>\n\n[mensagem]\n\n---\nEnviado via formulário de contato do " . get_bloginfo( 'name' ),
        'additional_headers' => 'Reply-To: [email]',
        'attachments'        => '',
        'use_html'           => false,
        'excl_blank'         => false,
    ];

    $form_id = wp_insert_post( [
        'post_type'   => 'wpcf7_contact_form',
        'post_status' => 'publish',
        'post_title'  => 'Formulário de Contacto — Koupra',
        'post_name'   => 'formulario-de-contacto-koupra',
    ] );

    if ( is_wp_error( $form_id ) || $form_id < 1 ) return;

    update_post_meta( $form_id, '_form',                $form_content );
    update_post_meta( $form_id, '_mail',                $mail );
    update_post_meta( $form_id, '_mail_2',              [ 'active' => false ] );
    update_post_meta( $form_id, '_messages',            [] );
    update_post_meta( $form_id, '_additional_settings', '' );

    update_option( 'koupra_cf7_contact_id', $form_id );

}, 99 );
