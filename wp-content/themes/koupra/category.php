<?php get_header(); ?>

<?php
$cat        = get_queried_object();
$parent_cat = $cat->parent ? get_category( $cat->parent ) : null;
$children   = get_categories( [ 'parent' => $cat->term_id, 'hide_empty' => false ] );
?>

<main>
    <div class="wrap" style="padding:44px 32px 72px">

        <div class="mono" style="font-size:12px;color:var(--muted);margin-bottom:18px">
            <a href="<?= esc_url( home_url( '/' ) ); ?>">Início</a>
            <?php if ( $parent_cat ) : ?>
                / <a href="<?= esc_url( get_category_link( $parent_cat->term_id ) ); ?>"><?= esc_html( $parent_cat->name ); ?></a>
            <?php endif; ?>
            / <span style="color:var(--ink)"><?= esc_html( $cat->name ); ?></span>
        </div>

        <h1 style="font-size:46px;margin-bottom:12px"><?= esc_html( $cat->name ); ?></h1>

        <?php if ( $cat->description ) : ?>
            <p style="font-size:16px;line-height:1.55;color:var(--ink-soft);max-width:600px;margin:0 0 32px"><?= esc_html( $cat->description ); ?></p>
        <?php else : ?>
            <div style="margin-bottom:32px"></div>
        <?php endif; ?>

        <?php if ( $children ) : ?>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;margin-bottom:32px;padding-bottom:24px;border-bottom:1px solid var(--line)">
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <a href="<?= esc_url( get_category_link( $cat->term_id ) ); ?>" class="mono" style="font-size:12px;font-weight:700;padding:9px 16px;border-radius:999px;<?= ! get_query_var('cat_child') ? 'background:var(--ink);color:var(--paper)' : 'border:1px solid rgba(20,19,15,.2);color:var(--ink-soft)'; ?>">Todos</a>
                    <?php foreach ( $children as $child ) : ?>
                        <a href="<?= esc_url( get_category_link( $child->term_id ) ); ?>" class="mono" style="font-size:12px;font-weight:700;padding:9px 16px;border-radius:999px;border:1px solid rgba(20,19,15,.2);color:var(--ink-soft)"><?= esc_html( $child->name ); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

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

            <p style="font-size:16px;color:var(--ink-soft)">Nenhum post encontrado nesta categoria.</p>

        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
