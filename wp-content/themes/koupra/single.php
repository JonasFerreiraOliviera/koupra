<?php get_header(); ?>
<?php
    $author_id   = get_post_field('post_author', get_the_ID());
    $author_name = get_the_author_meta('display_name', $author_id);

    $cats     = get_the_category();
    $main_cat = $cats ? $cats[0] : null;
?>

<main class="wrap-sm article">
    <section class="header">
        <nav aria-label="Trilha de navegação" class="mono breadcrumbs">
            <a href="<?= esc_url( home_url( '/' ) ); ?>">Início</a>
            <?php if ( $main_cat ) : ?>
                / <a href="<?= esc_url( get_category_link( $main_cat->term_id ) ); ?>"><?= esc_html( $main_cat->name ); ?></a>
            <?php endif; ?>
            / <span aria-current="page"><?= esc_html( get_the_title() ); ?></span>
        </nav>

        <span class="kicker"><?= get_the_category_list(' · '); ?></span>

        <h1><?= esc_html( get_the_title() ); ?></h1>

        <div class="excerpt"><?= esc_html( get_the_excerpt() ); ?></div>

        <div class="mono date">
            <span><?= esc_html( $author_name ); ?></span> · <?= date_pt(get_the_time('U')); ?> · <?= read_time(); ?> min de leitura
        </div>
    </section>

    <?php if ( has_post_thumbnail() ) :
        $img_id  = get_post_thumbnail_id(get_the_ID());
        $caption = wp_get_attachment_caption($img_id);
    ?>
    <figure>
        <?= wp_get_attachment_image( $img_id, 'large', false, [
                'alt' => get_the_title(), 'loading' => 'eager', 'class' => 'ph'
        ]); ?>

        <?php if ( $caption ) : ?>
            <figcaption class="mono"><?= esc_html( $caption ); ?></figcaption>
        <?php endif; ?>
    </figure>
    <?php endif; ?>

    <div class="content">
        <?php the_content(); ?>
    </div>
</main>

<?php get_footer(); ?>