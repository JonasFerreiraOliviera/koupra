<?php
$faixa        = get_field( 'faixa_preco' );
$data_ts      = get_field( 'data_atualizacao' );
$data_fmt     = $data_ts ? date_pt( intval( $data_ts ) ) : null;
$cats         = get_the_category();
$cat_label    = $cats ? esc_html( $cats[0]->name ) : '';
?>
<a class="card guide-card" href="<?= esc_url( get_permalink() ); ?>">
    <div class="media">
        <?php if ( has_post_thumbnail() ) : ?>
            <?= get_the_post_thumbnail( null, 'medium', [ 'style' => 'width:100%;height:190px;object-fit:cover' ] ); ?>
        <?php else : ?>
            <div class="ph" style="height:190px"><?= esc_html( get_the_title() ); ?></div>
        <?php endif; ?>

        <?php if ( $faixa ) : ?>
            <span class="price-badge mono"><?= esc_html( $faixa ); ?></span>
        <?php endif; ?>
    </div>

    <div class="body">
        <?php if ( $cat_label ) : ?>
            <span class="cat"><?= $cat_label; ?></span>
        <?php endif; ?>
        <h3><?= esc_html( get_the_title() ); ?></h3>
        <p><?= wp_trim_words( get_the_excerpt(), 16, '…' ); ?></p>
        <div class="meta">
            <?php if ( $data_fmt ) : ?>
                <span>Atualizado <?= esc_html( $data_fmt ); ?></span>
            <?php else : ?>
                <span><?= personalized_post_time( get_the_time( 'U' ) ); ?></span>
            <?php endif; ?>
            <span><?= read_time(); ?> min de leitura</span>
        </div>
    </div>
</a>
