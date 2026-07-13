<?php
add_action( 'acf/init', function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

    acf_add_local_field_group( [
        'key'    => 'group_contact_page',
        'title'  => 'Opções da página de Contacto',
        'fields' => [
            [
                'key'           => 'field_contact_cf7_id',
                'label'         => 'Formulário CF7',
                'name'          => 'cf7_form_id',
                'type'          => 'post_object',
                'instructions'  => 'Selecione o formulário Contact Form 7 a exibir nesta página.',
                'post_type'     => [ 'wpcf7_contact_form' ],
                'return_format' => 'id',
                'allow_null'    => 1,
                'ui'            => 1,
            ],
            [
                'key'         => 'field_contact_email_geral',
                'label'       => 'E-mail geral',
                'name'        => 'email_geral',
                'type'        => 'text',
                'placeholder' => 'contato@seudominio.com.br',
            ],
            [
                'key'         => 'field_contact_email_comercial',
                'label'       => 'E-mail comercial / parcerias',
                'name'        => 'email_comercial',
                'type'        => 'text',
                'placeholder' => 'comercial@seudominio.com.br',
            ],
            [
                'key'         => 'field_contact_email_privacidade',
                'label'       => 'E-mail privacidade (DPO)',
                'name'        => 'email_privacidade',
                'type'        => 'text',
                'placeholder' => 'privacidade@seudominio.com.br',
            ],
            [
                'key'          => 'field_contact_dados_empresa',
                'label'        => 'Dados da empresa',
                'name'         => 'dados_empresa',
                'type'         => 'textarea',
                'instructions' => 'Ex: Koupra Ltda · Rua X, 123, São Paulo/SP · CNPJ 00.000.000/0001-00',
                'rows'         => 2,
                'new_lines'    => 'br',
            ],
        ],
        'location' => [
            [ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'pages/contact.php' ] ],
        ],
        'position'              => 'normal',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
    ] );
} );
