<?php get_header(); ?>

<main>
    <div class="wrap" style="padding:44px 32px 72px">

        <div class="mono" style="font-size:12px;color:var(--muted);margin-bottom:18px">
            <a href="<?= esc_url( home_url( '/' ) ); ?>">Início</a>
            / <span style="color:var(--ink)">Guias de compra</span>
        </div>

        <span class="kicker">Decida melhor</span>
        <h1 style="font-size:46px;margin:8px 0 12px">Guias de compra</h1>
        <p style="font-size:16px;line-height:1.55;color:var(--ink-soft);max-width:600px;margin:0 0 36px">
            Comparamos os produtos mais bem avaliados de cada categoria — com nota de quem comprou, especificações e onde encontrar o melhor preço.
        </p>

        <?php if ( have_posts() ) : ?>

            <div class="grid g3">
                <?php while ( have_posts() ) : the_post();
                    get_template_part( 'parts/common/guide-card' );
                endwhile; ?>
            </div>

            <?php the_posts_pagination( [
                'mid_size'  => 2,
                'prev_text' => '← Anterior',
                'next_text' => 'Próxima →',
            ] ); ?>

        <?php else : ?>

            <p style="font-size:16px;color:var(--ink-soft)">Nenhum guia publicado ainda.</p>

        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
