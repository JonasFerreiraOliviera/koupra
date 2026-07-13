<?php get_header(); ?>

<main>
    <?php
        $cats     = get_the_category();
        $main_cat = $cats ? $cats[0] : null;
    ?>
    <section class="dark header">
        <div class="wrap-lg">
            <div class="mono" style="font-size:12px;color:rgba(242,239,231,.5);margin-bottom:28px">
                <a href="<?= esc_url( home_url( '/' ) ); ?>">Início</a>
                <?php if ( $main_cat ) : ?>
                    / <a href="<?= esc_url( get_category_link( $main_cat->term_id ) ); ?>"><?= esc_html( $main_cat->name ); ?></a>
                <?php endif; ?>
                / <span style="color:var(--paper)"><?= esc_html( get_the_title() ); ?></span>
            </div>

            <div class="info">
                <div>
                    <span class="kicker"><?= get_the_category_list(' · '); ?></span>
                    <h1><?= esc_html( get_the_title() ); ?></h1>

                    <p class="excerpt"><?= esc_html( get_the_excerpt() ); ?></p>

                    <?php
                        $nota   = floatval( get_field('nota_geral') );
                        $geral_note = $nota > 0 ? number_format( $nota, 1 ) : null;

                        if ( $nota >= 9 ) {
                            $scale = 'high';
                            $tier_label = 'TOPO DE LINHA';
                        } elseif ( $nota >= 7 ) {
                            $scale = 'medium';
                            $tier_label = 'BOM CUSTO-BENEFÍCIO';
                        } else {
                            $scale = 'low';
                            $tier_label = 'ENTRADA';
                        }
                    ?>
                    <?php if ( $geral_note ) : ?>
                    <div class="review-info" data-note="<?= esc_attr( $scale ); ?>">
                        <div class="rev-note">
                            <span><?= $geral_note; ?></span>
                            <span class="mono">/10</span>
                        </div>

                        <div class="separator"></div>

                        <div class="rev-description">
                            <div class="mono d-title"><?= esc_html( $tier_label ); ?></div>

                            <div class="mono desc">
                                <?= esc_html( get_field('baseado') ); ?> · <?= date_pt(get_the_time('U')); ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <figure>
                    <?= wp_get_attachment_image( get_post_thumbnail_id( get_the_ID() ), 'large', false, [
                        'alt' => get_the_title( get_the_ID() ), 'loading' => 'eager', 'class' => 'ph'
                    ]); ?>
                </figure>
            </div>
        </div>
    </section>

    <section class="wrap-lg article">
        <div><?= apply_filters( 'the_content', get_the_content() ); ?></div>

        <aside>
            <?php $client_notes = get_field('clients_notes'); ?>
            <?php if($client_notes) : ?>
                <div class="review-details">
                    <h3>O que os clientes avaliam</h3>

                    <?php foreach($client_notes as $note) : ?>
                        <?php 
                            if($note['note'] >= 9) {
                                $scale = 'high';
                            } elseif ($note['note'] >= 7) {
                                $scale = 'medium';
                            } else {
                                $scale = 'low';
                            }    
                        ?>
                        <div class="detail" data-note="<?= $scale; ?>">
                            <div class="info">
                                <span class="name"><?= esc_html( $note['title'] ); ?></span>
                                <span class="mono d-note"><?= number_format(floatval($note['note']), 1); ?></span>
                            </div>

                            <div class="rank">
                                <div style="width:<?= min( floatval($note['note']) * 10, 100 ); ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>


            <?php
                $price_list = get_field('price_list') ?: [];
                $prices = [];
                foreach ( $price_list as $row ) {
                    $p = $row['price'];
                    if ( $p !== '' && $p !== null && $p !== false ) {
                        $prices[] = floatval($p);
                    }
                }
                $min_price   = $prices ? min($prices) : null;
                $store_count = count($prices);
            ?>
            <div class="dark best-price">
                <span class="mono">Melhor preço</span>
                <?php if ($min_price !== null): ?>
                    <div class="price">R$ <?= number_format($min_price, 2, ',', '.'); ?></div>
                    <div class="mono store">em <?= $store_count; ?> <?= $store_count === 1 ? 'loja' : 'lojas'; ?></div>
                    <button class="btn btn-accent" id="btn-ver-ofertas" type="button">Ver ofertas</button>
                <?php endif; ?>
                <div class="mono desc">Preços de referência · contém links de afiliado</div>
            </div>
        </aside>
    </section>
</main>

<?php if ( ! empty($price_list) ): ?>
    <dialog id="modal-ofertas" aria-labelledby="modal-title">
        <div class="modal-header">
            <h3 id="modal-title">Ofertas disponíveis</h3>
            <button class="modal-close" aria-label="Fechar">&#x2715;</button>
        </div>
        <div class="modal-body">
            <?php foreach ( $price_list as $row ):
                $store = $row['store'];
                $price = $row['price'];
                if ( ! $store || empty($store['url']) ) continue;
            ?>
            <a href="<?= esc_url($store['url']); ?>"
            target="<?= esc_attr($store['target'] ?: '_blank'); ?>"
            rel="noopener noreferrer"
            class="offer-row">
                <span class="offer-store"><?= esc_html($store['title']); ?></span>
                <span class="offer-price">R$&nbsp;<?= number_format(floatval($price), 2, ',', '.'); ?></span>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="modal-footer">
            <span class="mono">Preços de referência · contém links de afiliado</span>
        </div>
    </dialog>
<?php endif; ?>

<?php get_footer(); ?>
