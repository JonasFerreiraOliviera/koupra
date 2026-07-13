<?php
$nota   = floatval( get_field( 'nota_geral' ) );
$nota_f = $nota > 0 ? number_format( $nota, 1 ) : null;

if ( $nota_f ) {
    if ( $nota >= 9 )     $score_class = 's-hi';
    elseif ( $nota >= 7 ) $score_class = 's-good';
    elseif ( $nota >= 5 ) $score_class = 's-mid';
    else                  $score_class = 's-low';
}

$cats      = get_the_category();
$cat_label = $cats ? esc_html( $cats[0]->name ) : '';
?>
<a class="card" href="<?= esc_url( get_permalink() ); ?>">
    <div class="media">
        <?php if ( has_post_thumbnail() ) : ?>
            <?= get_the_post_thumbnail( null, 'medium', [ 'style' => 'width:100%;height:200px;object-fit:cover' ] ); ?>
        <?php else : ?>
            <div class="ph" style="height:200px"><?= esc_html( get_the_title() ); ?></div>
        <?php endif; ?>

        <?php if ( $nota_f ) : ?>
            <span class="score <?= $score_class; ?>"><?= $nota_f; ?></span>
        <?php endif; ?>
    </div>
    <div class="body">
        <?php if ( $cat_label ) : ?>
            <span class="cat"><?= $cat_label; ?></span>
        <?php endif; ?>
        <h3 style="font-size:20px"><?= esc_html( get_the_title() ); ?></h3>
        <p style="font-size:14px"><?= wp_trim_words( get_the_excerpt(), 16, '…' ); ?></p>
        <div class="meta" style="justify-content:space-between">
            <span><?= personalized_post_time( get_the_time( 'U' ) ); ?></span>
            <?php $baseado = get_field('baseado'); ?>
            <?php if ( $baseado ) : ?>
                <span class="mono" style="font-size:12px;color:var(--muted)"><?= esc_html($baseado); ?></span>
            <?php endif; ?>
        </div>
    </div>
</a>
