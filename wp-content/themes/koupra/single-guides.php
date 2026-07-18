<?php get_header(); ?>

<?php
    $faixa    = get_field( 'faixa_preco' );
    $data_ts  = get_field( 'data_atualizacao' );
    $data_fmt = $data_ts ? date_pt( intval( $data_ts ) ) : date_pt( get_the_time( 'U' ) );
    $produtos = get_field( 'produtos_destaque' ) ?: [];
?>

<main>
    <section class="dark guide-header">
        <div class="wrap-lg">
            <div class="mono" style="font-size:12px;color:rgba(242,239,231,.5);margin-bottom:28px">
                <a href="<?= esc_url( home_url( '/' ) ); ?>">Início</a>
                / <a href="<?= esc_url( get_post_type_archive_link( 'guides' ) ); ?>">Guias de compra</a>
                / <span style="color:var(--paper)"><?= esc_html( get_the_title() ); ?></span>
            </div>

            <span class="kicker"><?= get_the_category_list( ' · ' ); ?></span>
            <h1 style="font-size:48px;line-height:1.03;margin:16px 0 18px;max-width:700px">
                <?= esc_html( get_the_title() ); ?>
            </h1>

            <p style="font-size:17px;line-height:1.55;color:rgba(242,239,231,.72);max-width:620px;margin:0">
                <?= esc_html( get_the_excerpt() ); ?>
            </p>

            <div class="guide-meta-row">
                <?php if ( $faixa ) : ?>
                    <div class="meta-item">
                        <span>Faixa de preço</span>
                        <strong><?= esc_html( $faixa ); ?></strong>
                    </div>
                    <div class="meta-sep"></div>
                <?php endif; ?>

                <div class="meta-item">
                    <span>Atualizado</span>
                    <strong><?= esc_html( $data_fmt ); ?></strong>
                </div>

                <div class="meta-sep"></div>

                <div class="meta-item">
                    <strong><?= read_time(); ?> min</strong>
                    <span>de leitura</span>
                </div>
            </div>
        </div>
    </section>

    <?php if ( has_post_thumbnail() ) :
        $img_id  = get_post_thumbnail_id( get_the_ID() );
        $caption = wp_get_attachment_caption( $img_id );
    ?>
    <figure class="wrap-lg guide-hero">
        <?= wp_get_attachment_image( $img_id, 'large', false, [
                'alt' => get_the_title(), 'loading' => 'eager', 'class' => 'ph',
                'style' => 'width:100%;height:auto;display:block',
        ]); ?>

        <?php if ( $caption ) : ?>
            <figcaption class="mono"><?= esc_html( $caption ); ?></figcaption>
        <?php endif; ?>
    </figure>
    <?php endif; ?>

    <section class="wrap-md guide-article" style="display:block;">
        <?= apply_filters( 'the_content', get_the_content() ); ?>
    </section>

    <?php if ( ! empty( $produtos ) ) : ?>
    <section class="wrap-lg guide-products">
        <h2>Avaliações mencionadas neste guia</h2>
        <div class="grid g4">
            <?php foreach ( $produtos as $produto ) :
                setup_postdata( $GLOBALS['post'] = $produto );
                get_template_part( 'parts/common/post-card' );
            endforeach; wp_reset_postdata(); ?>
        </div>
    </section>
    <?php endif; ?>

    <?php
        $mais_guias = get_posts( [
            'post_type'      => 'guides',
            'posts_per_page' => 3,
            'exclude'        => [ get_the_ID() ],
            'orderby'        => 'date',
            'order'          => 'DESC',
        ] );
    ?>
    <?php if ( ! empty( $mais_guias ) ) : ?>
    <section class="wrap-lg guide-more">
        <div class="head">
            <h2>Mais guias de compra</h2>
            <a href="<?= esc_url( get_post_type_archive_link( 'guides' ) ); ?>">Ver todos →</a>
        </div>

        <div class="grid g3">
            <?php foreach ( $mais_guias as $post ) :
                setup_postdata( $GLOBALS['post'] = $post );
                get_template_part( 'parts/common/guide-card' );
            endforeach; wp_reset_postdata(); ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
