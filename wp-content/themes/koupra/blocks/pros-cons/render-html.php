<?php

function koupra_pros_cons_items_from_text( $text ) {
    $lines = preg_split( '/\r\n|\r|\n/', (string) $text );
    $lines = array_map( 'trim', $lines );
    $lines = array_filter( $lines, function ( $line ) {
        return $line !== '';
    } );

    return array_values( $lines );
}

function koupra_pros_cons_render_column( $title, $items, $accent_var, $prefix ) {
    if ( empty( $items ) ) {
        return '';
    }

    $rows = array_map( function ( $item ) use ( $prefix ) {
        return $prefix . ' ' . esc_html( $item );
    }, $items );

    $title_html = '';
    $title      = trim( (string) $title );

    if ( $title !== '' ) {
        $title_html = '<h3 class="mono" style="font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:' . esc_attr( $accent_var ) . ';margin-bottom:14px">' . esc_html( $title ) . '</h3>';
    }

    return '<div style="background:var(--card);border:1px solid rgba(20,19,15,.1);border-left:3px solid ' . esc_attr( $accent_var ) . ';border-radius:12px;padding:22px 24px">'
        . $title_html
        . '<div style="font-size:14.5px;line-height:1.9;color:var(--ink-soft)">' . implode( '<br>', $rows ) . '</div></div>';
}

function koupra_pros_cons_render_html( $attributes ) {
    $pros = koupra_pros_cons_items_from_text( isset( $attributes['pros'] ) ? $attributes['pros'] : '' );
    $cons = koupra_pros_cons_items_from_text( isset( $attributes['cons'] ) ? $attributes['cons'] : '' );

    if ( empty( $pros ) && empty( $cons ) ) {
        return '';
    }

    $title_pros = isset( $attributes['titlePros'] ) ? $attributes['titlePros'] : 'Clientes elogiam';
    $title_cons = isset( $attributes['titleCons'] ) ? $attributes['titleCons'] : 'Clientes reclamam';

    $columns = koupra_pros_cons_render_column( $title_pros, $pros, 'var(--s-hi)', '+' )
        . koupra_pros_cons_render_column( $title_cons, $cons, 'var(--s-low)', '–' );

    return '<div class="grid g2" style="margin:32px 0 40px;gap:20px">' . $columns . '</div>';
}
