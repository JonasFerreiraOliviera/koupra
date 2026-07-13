<?php
// CPT 'guides' is registered in mu-plugins/newposts.php.
// This file only adds the ACF field group on top of it.

add_action( 'acf/init', function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

    acf_add_local_field_group( [
        'key'    => 'group_guides',
        'title'  => 'Detalhes do guia',
        'fields' => [
            [
                'key'          => 'field_guides_faixa_preco',
                'label'        => 'Faixa de preço',
                'name'         => 'faixa_preco',
                'type'         => 'text',
                'instructions' => 'Ex: R$ 800 – R$ 4.000',
                'placeholder'  => 'R$ 800 – R$ 4.000',
            ],
            [
                'key'            => 'field_guides_data_atualizacao',
                'label'          => 'Data de atualização',
                'name'           => 'data_atualizacao',
                'type'           => 'date_picker',
                'display_format' => 'd/m/Y',
                'return_format'  => 'U',
            ],
            [
                'key'           => 'field_guides_produtos_destaque',
                'label'         => 'Produtos em destaque',
                'name'          => 'produtos_destaque',
                'type'          => 'relationship',
                'post_type'     => [ 'reviews' ],
                'filters'       => [ 'search' ],
                'max'           => 6,
                'return_format' => 'object',
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'guides',
                ],
            ],
        ],
        'position'              => 'normal',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
    ] );
} );
