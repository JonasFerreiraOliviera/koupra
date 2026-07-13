<?php
class Koupra_Nav_Walker extends Walker_Nav_Menu {
    public function start_lvl( &$output, $depth = 0, $args = null ) {}
    public function end_lvl( &$output, $depth = 0, $args = null ) {}

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes = ! empty( $item->classes ) ? implode( ' ', array_filter( (array) $item->classes ) ) : '';
        $attributes  = ' href="' . esc_url( $item->url ) . '"';
        $attributes .= $classes ? ' class="' . esc_attr( $classes ) . '"' : '';
        $output .= '<a' . $attributes . '>' . esc_html( $item->title ) . '</a>';
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}

function koupra_nav_menu( $theme_location ) {
    wp_nav_menu( array(
        'theme_location' => $theme_location,
        'container'      => false,
        'items_wrap'     => '%3$s',
        'walker'         => new Koupra_Nav_Walker(),
        'fallback_cb'    => false,
    ) );
}

function read_time() {
    $content = get_post_field('post_content', get_the_ID());
    $words = str_word_count(strip_tags($content));

    return ceil($words / 200);
}

function date_pt($timestamp) {
    $months = array(
        1 => 'jan', 2 => 'fev', 3 => 'mar', 4 => 'abr',
        5 => 'mai', 6 => 'jun', 7 => 'jul', 8 => 'ago',
        9 => 'set', 10 => 'out', 11 => 'nov', 12 => 'dez'
    );
    $day = wp_date('j', $timestamp);
    $monthly = $months[(int) wp_date('n', $timestamp)];
    $year = wp_date('Y', $timestamp);
    return "$day $monthly $year";
}

function personalized_post_time($date) {
    $now    = current_time('timestamp');
    $diff   = $now - $date;

    $one_day = DAY_IN_SECONDS; // 86400

    if ( $diff < HOUR_IN_SECONDS ) {
        $minutes = round( $diff / MINUTE_IN_SECONDS );
        return 'há ' . $minutes . 'min';
    } elseif ( $diff < $one_day ) {
        $hours = round( $diff / HOUR_IN_SECONDS );
        return 'há ' . $hours . 'h';
    } elseif ( $diff < ( $one_day * 2 ) ) {
        return 'ontem';
    } else {
        $dias = round( $diff / $one_day );
        return 'há ' . $dias . ' dias';
    }
}