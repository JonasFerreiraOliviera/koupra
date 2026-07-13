<?php get_header(); ?>

<main>
    <?php $featuredPost = get_field('hero_destaque'); ?>
    <?php if( $featuredPost ): ?>
        <section class="dark">
            <div class="wrap hero">
                <div class="hero-content">
                    <div class="titles">
                        <span class="kicker"><?= esc_html( get_bloginfo('name') ); ?> Destaca</span>
                        <span class="separator"></span>
                        <span class="mono category">
                            <?php
                                $hero_cats = get_the_category($featuredPost->ID);
                                if ($hero_cats) {
                                    echo esc_html(implode(' · ', wp_list_pluck($hero_cats, 'name')));
                                }
                            ?>
                        </span>
                    </div>

                        <h1><?= esc_html( get_the_title($featuredPost->ID) ); ?></h1>
                        <p class="excerpt">
                            <?= esc_html( get_the_excerpt($featuredPost->ID) ); ?>
                        </p>

                        <?php
                            $hero_nota = floatval( get_field('nota_geral', $featuredPost->ID) );
                            if ( $hero_nota >= 9 )      $hero_tier = 'TOPO DE LINHA';
                            elseif ( $hero_nota >= 7 )  $hero_tier = 'BOM CUSTO-BENEFÍCIO';
                            else                         $hero_tier = 'ENTRADA';
                        ?>
                        <div class="notes">
                            <a class="btn btn-accent" href="<?= esc_url( get_the_permalink($featuredPost->ID) ); ?>">
                                Ver mais detalhes →
                            </a>

                            <?php if ( $hero_nota > 0 ) : ?>
                            <div class="info">
                                <span class="d_note"><?= number_format($hero_nota, 1); ?></span>
                                <div class="details">
                                    <span class="mono">NOTA / 10</span>
                                    <span class="mono"><?= esc_html($hero_tier); ?></span>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                </div>

                    <figure style="position:relative">
                        <?= wp_get_attachment_image( get_post_thumbnail_id($featuredPost->ID), 'large', false, [
                            'alt' => get_the_title($featuredPost->ID), 'loading' => 'eager', 'class' => 'ph'
                        ]); ?>
                    </figure>
                </div>
        </section>
    <?php endif; ?>

    <!-- avaliações recentes -->
    <section class="wrap recent-reviews">
        <div class="head">
            <div>
                <span class="kicker">Fresquinho</span>
                <h2 class="sec-title">Avaliações recentes</h2>
            </div>

            <a href="<?= esc_url( get_post_type_archive_link( 'reviews' ) ); ?>" target="_self">Ver todas</a>
        </div>

        <?php $reviews = get_posts( array('post_type' => 'reviews', 'posts_per_page' => 4, 'orderby' => 'date', 'order' => 'DESC', 'no_found_rows' => true) ); ?>
        <?php if(!empty($reviews)) : ?>
            <div class="grid g4">
                <?php foreach( $reviews as $review ) :
                    setup_postdata( $GLOBALS['post'] = $review );
                    get_template_part( 'parts/common/post-card' );
                endforeach; wp_reset_postdata(); ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- guias de compra -->
    <?php $guides = get_posts( array('post_type' => 'guides', 'posts_per_page' => 3, 'orderby' => 'date', 'order' => 'DESC', 'no_found_rows' => true) ); ?>
    <?php if ( ! empty($guides) ) : ?>
        <section class="wrap" style="margin-top:48px">
            <div style="background:var(--ink);border-radius:20px;padding:48px 56px">
                <span class="kicker">Decida melhor</span>
                <h2 class="sec-title" style="color:#FFF;margin:8px 0 36px">Guias de compra</h2>

                <div class="grid g3">
                    <?php foreach( $guides as $i => $guide ) :
                        $num      = str_pad( $i + 1, 2, '0', STR_PAD_LEFT );
                        $produtos = get_field('produtos_destaque', $guide->ID) ?: [];
                        $faixa    = get_field('faixa_preco', $guide->ID);
                        $data_ts  = get_field('data_atualizacao', $guide->ID);
                        $cats     = get_the_category($guide->ID);
                        $cat_name = $cats ? $cats[0]->name : '';

                        if ( count($produtos) > 0 ) {
                            $n = count($produtos);
                            $meta_footer = $n . ' modelo' . ($n === 1 ? '' : 's') . ' comparado' . ($n === 1 ? '' : 's') . ' →';
                        } elseif ( $data_ts ) {
                            $meta_footer = 'Atualizado ' . date_pt( intval($data_ts) ) . ' →';
                        } elseif ( $faixa ) {
                            $meta_footer = esc_html($faixa) . ' →';
                        } elseif ( $cat_name ) {
                            $meta_footer = 'Guia por ' . esc_html($cat_name) . ' →';
                        } else {
                            $meta_footer = 'Ver guia →';
                        }
                    ?>
                    <a href="<?= esc_url( get_permalink($guide->ID) ); ?>"
                       style="display:flex;flex-direction:column;gap:16px;background:rgba(242,239,231,.06);border:1px solid rgba(242,239,231,.1);border-radius:16px;padding:32px;text-decoration:none;transition:border-color .2s"
                       onmouseover="this.style.borderColor='rgba(242,239,231,.28)'" onmouseout="this.style.borderColor='rgba(242,239,231,.1)'">
                        <span class="mono" style="font-size:36px;font-weight:700;color:var(--accent);line-height:1"><?= $num; ?></span>
                        <div style="flex:1">
                            <h3 style="font-size:20px;color:var(--paper);margin:0 0 10px;line-height:1.25"><?= esc_html( get_the_title($guide->ID) ); ?></h3>
                            <p style="font-size:14px;line-height:1.55;color:rgba(242,239,231,.6);margin:0"><?= wp_trim_words( get_the_excerpt($guide->ID), 18, '…' ); ?></p>
                        </div>
                        <span class="mono" style="font-size:12px;color:rgba(242,239,231,.5)"><?= $meta_footer; ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- notícias + ranking -->

    <?php $news = get_posts( array('post_type' => 'post', 'posts_per_page' => 5, 'orderby' => 'date', 'order' => 'DESC', 'no_found_rows' => true) ); ?>
    <?php if(!empty($news)) : ?>
        <section class="wrap news">
            <div>
                <span class="kicker">Radar</span>
                <h2 class="sec-title" style="margin-bottom:26px">Notícias</h2>

                <?php foreach($news as $post) : ?>
                    <a class="new-article" href="<?= esc_url( get_the_permalink($post->ID) ); ?>">
                        <figure class="ph">
                            <?= wp_get_attachment_image( get_post_thumbnail_id($post->ID), 'medium', false, [
                                'alt' => get_the_title($post->ID), 'loading' => 'lazy', 'decoding' => 'async',
                            ]); ?>
                        </figure>

                        <div>
                            <div class="info">
                                <span class="mono category">
                                    <?php
                                        $cat = get_the_category( $post->ID );
                                        $names = wp_list_pluck( $cat, 'name' );
                                        echo esc_html( implode( ', ', $names ) );
                                    ?>
                                </span>
                                <span class="mono time">
                                    <?= personalized_post_time(get_the_time('U', $post->ID)); ?>
                                </span>
                            </div>

                            <h3><?= esc_html( get_the_title($post->ID) ); ?></h3>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <div>
                <span class="kicker">Ranking</span>

                <h2 class="sec-title" style="margin-bottom:26px">Mais bem avaliados</h2>

                <?php
                $top_reviews = get_posts([
                    'post_type'      => 'reviews',
                    'posts_per_page' => 5,
                    'meta_key'       => 'nota_geral',
                    'orderby'        => 'meta_value_num',
                    'order'          => 'DESC',
                    'no_found_rows'  => true,
                ]);
                ?>
                <?php if ( ! empty($top_reviews) ): ?>
                <div style="background:var(--card);border:1px solid rgba(20,19,15,.1);border-radius:16px;overflow:hidden">
                    <?php foreach ( $top_reviews as $i => $item ):
                        $nota = floatval( get_field('nota_geral', $item->ID) );
                        $nota_fmt = number_format($nota, 1);
                        if ( $nota >= 9 ) $score_class = 's-hi';
                        elseif ( $nota >= 7 ) $score_class = 's-good';
                        elseif ( $nota >= 5 ) $score_class = 's-mid';
                        else $score_class = 's-low';
                        $cat = get_the_category($item->ID);
                        $cat_name = $cat ? esc_html($cat[0]->name) : '';
                        $is_last = $i === count($top_reviews) - 1;
                    ?>
                    <a href="<?= esc_url( get_the_permalink($item->ID) ); ?>"
                       style="display:flex;align-items:center;gap:16px;padding:16px 20px;<?= $is_last ? '' : 'border-bottom:1px solid rgba(20,19,15,.08)'; ?>">
                        <span style="font-family:var(--display);font-weight:700;font-size:20px;color:rgba(20,19,15,.28);width:22px"><?= $i + 1; ?></span>
                        <div style="flex:1">
                            <h3 style="font-size:15px"><?= esc_html( get_the_title($item->ID) ); ?></h3>
                            <?php if ( $cat_name ): ?>
                            <span class="mono" style="font-size:11px;color:var(--muted)"><?= $cat_name; ?></span>
                            <?php endif; ?>
                        </div>
                        <span class="score <?= $score_class; ?>"><?= $nota_fmt; ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
