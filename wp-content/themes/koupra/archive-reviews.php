<?php get_header(); ?>

<main>
    <div class="wrap" style="padding:44px 32px 72px">

        <div class="mono" style="font-size:12px;color:var(--muted);margin-bottom:18px">
            <a href="<?= esc_url( home_url( '/' ) ); ?>">Início</a>
            / <span style="color:var(--ink)">Avaliações</span>
        </div>

        <h1 style="font-size:46px;margin-bottom:32px">Avaliações</h1>

        <?php if ( have_posts() ) : ?>

            <div class="grid g3">
                <?php while ( have_posts() ) : the_post();
                    get_template_part( 'parts/common/post-card' );
                endwhile; ?>
            </div>

            <?php the_posts_pagination( [
                'mid_size'  => 2,
                'prev_text' => '← Anterior',
                'next_text' => 'Próxima →',
            ] ); ?>

        <?php else : ?>

            <p style="font-size:16px;color:var(--ink-soft)">Nenhuma avaliação encontrada.</p>

        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
