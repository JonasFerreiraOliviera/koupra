<?php
    function define_post_property() {
		register_post_type(
        'reviews',
            array(
                'public' => true,
                'labels' => array(
                    'name'              => 'Avaliações',
                    'singular_name'     => 'Avaliação',
                    'add_new_item'      => 'Add nova Avaliação',
                    'all_items'         => 'Todas as Avaliações',
                ),
                'show_in_rest'          => true,
                'capability_type'       => 'post',
                'supports'              => array('editor','title','excerpt','thumbnail','revisions'),
                'taxonomies'            => array('category','post_tag'),
                'menu_icon'             => 'dashicons-money',
                'rewrite'               => ['slug' => 'reviews'],
                'has_archive'           => true,

                'publicly_queryable'    => true,
                'show_in_nav_menus'     => true
            )
        );

        register_post_type(
            'guides',
            array(
                'public' => true,
                'labels' => array(
                    'name'              => 'Guias de compra',
                    'singular_name'     => 'Guia',
                    'add_new_item'      => 'Adicionar guia',
                    'all_items'         => 'Todos os guias',
                ),
                'show_in_rest'          => true,
                'capability_type'       => 'post',
                'supports'              => array('editor','title','excerpt','thumbnail','revisions'),
                'taxonomies'            => array('category','post_tag'),
                'menu_icon'             => 'dashicons-book',
                'rewrite'               => ['slug' => 'guides'],
                'has_archive'           => true,

                'publicly_queryable'    => true,
                'show_in_nav_menus'     => true
            )
        );
	}


    function regist_theme_post_types() {
        define_post_property();
    }
    
    add_action('init', 'regist_theme_post_types' );