<?php //Template name: Koupra Blog ?>
<?php get_header(); ?>

<main class="wrap">
    <section class="titles">
        <div class="mono">
            <a href="<?= home_url(); ?>">Início</a> / <span>Notícias</span>
        </div>

        <span class="kicker">Radar</span>
        <h1>Notícias</h1>
    </section>

    <?php
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $query = new WP_Query([
            'post_type'      => 'post',
            'posts_per_page' => 10,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'paged'          => $paged,
        ]);
        $posts = $query->posts;
    ?>

    <section class="posts">
        <?php if ( ! empty($posts) ): ?>
            <?php
                $featured = array_shift($posts);
                setup_postdata( $GLOBALS['post'] = $featured );
                $cat = get_the_category($featured->ID);
                $cat_name = $cat ? esc_html($cat[0]->name) : '';
                $time_ago = personalized_post_time( get_the_time('U', $featured->ID) );
                $mins = ceil( str_word_count( strip_tags( get_post_field('post_content', $featured->ID) ) ) / 200 );
            ?>

            <a href="<?= esc_url( get_the_permalink($featured->ID) ); ?>" class="card first">
                <figure class="ph">
                    <?= wp_get_attachment_image( get_post_thumbnail_id($featured->ID), 'large', false, [
                        'alt' => get_the_title($featured->ID), 'loading' => 'eager', 'class' => 'ph',
                    ]); ?>
                </figure>

                <div class="body">
                    <div class="categories">
                        <?php if ($cat_name): ?><span class="cat"><?= $cat_name; ?></span><?php endif; ?>
                        <span class="mono"><?= $time_ago; ?> · <?= $mins; ?> min</span>
                    </div>

                    <h2><?= esc_html( get_the_title($featured->ID) ); ?></h2>
                    <p><?= wp_trim_words( get_the_excerpt($featured->ID), 25 ); ?></p>
                    <span class="mono read-more">Ler matéria →</span>
                </div>
            </a>

            <?php if ( ! empty($posts) ): ?>
                <div class="grid g3">
                    <?php foreach ($posts as $post):
                        setup_postdata( $GLOBALS['post'] = $post );
                        get_template_part( 'parts/common/post-card' );
                    endforeach; wp_reset_postdata(); ?>
                </div>
            <?php endif; ?>

        <?php endif; ?>
    </section>

    <?php if ( $query->max_num_pages > 1 ): ?>
        <nav class="pagination" style="padding:40px 0 64px;text-align:center">
            <?= paginate_links([
                'total'   => $query->max_num_pages,
                'current' => $paged,
                'prev_text' => '← Anterior',
                'next_text' => 'Próxima →',
            ]); ?>
        </nav>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
