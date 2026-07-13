<?php get_header(); ?>

<main>
    <div class="wrap" style="padding:44px 32px 72px">

        <form role="search" method="get" action="<?= esc_url( home_url( '/' ) ); ?>" style="display:flex;align-items:center;gap:14px;background:var(--card);border:2px solid var(--ink);border-radius:14px;padding:14px 20px;margin-bottom:14px">
            <label for="search-page-input" class="screen-reader-text"><?= esc_html__( 'Buscar', 'koupra' ); ?></label>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--ink)" stroke-width="2.4" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <line x1="21" y1="21" x2="16.5" y2="16.5" />
            </svg>
            <input id="search-page-input" type="search" name="s" value="<?= esc_attr( get_search_query() ); ?>" placeholder="<?= esc_attr__( 'Buscar produtos, avaliações…', 'koupra' ); ?>" autocomplete="off" style="flex:1;border:none;outline:none;background:transparent;font-family:var(--display);font-weight:600;font-size:22px;color:var(--ink)">
        </form>

        <?php if ( have_posts() ) :
            global $wp_query; ?>

            <p class="mono" style="font-size:13px;color:var(--muted);margin:0 0 32px">
                <span style="color:var(--ink);font-weight:700"><?= $wp_query->found_posts; ?> <?= $wp_query->found_posts === 1 ? 'resultado' : 'resultados'; ?></span>
                <?php if ( get_search_query() ) : ?>
                    para "<?= esc_html( get_search_query() ); ?>"
                <?php endif; ?>
            </p>

            <div style="display:flex;flex-direction:column;gap:16px">
                <?php while ( have_posts() ) : the_post(); ?>
                    <a href="<?= esc_url( get_permalink() ); ?>" class="card" style="flex-direction:row;gap:22px;padding:18px;align-items:center;text-decoration:none">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div style="width:150px;height:100px;flex:none;border-radius:10px;overflow:hidden">
                                <?= get_the_post_thumbnail( null, 'medium', [ 'style' => 'width:100%;height:100%;object-fit:cover' ] ); ?>
                            </div>
                        <?php else : ?>
                            <div class="ph" style="width:150px;height:100px;flex:none;border-radius:10px"><?= esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? get_post_type() ); ?></div>
                        <?php endif; ?>

                        <div style="flex:1;min-width:0">
                            <span class="cat"><?= esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? get_post_type() ); ?></span>
                            <h3 style="font-size:20px;margin:7px 0 8px"><?= esc_html( get_the_title() ); ?></h3>
                            <p style="margin:0;font-size:14px;color:var(--ink-soft)"><?= wp_trim_words( get_the_excerpt(), 18, '…' ); ?></p>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>

            <?php the_posts_pagination( [
                'mid_size'  => 2,
                'prev_text' => '← Anterior',
                'next_text' => 'Próxima →',
            ] ); ?>

        <?php else : ?>

            <p class="mono" style="font-size:13px;color:var(--muted);margin:0 0 32px">
                Nenhum resultado
                <?php if ( get_search_query() ) : ?>
                    para "<?= esc_html( get_search_query() ); ?>"
                <?php endif; ?>
            </p>

            <p style="font-size:16px;color:var(--ink-soft)">Tente palavras-chave diferentes ou mais genéricas.</p>

        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
