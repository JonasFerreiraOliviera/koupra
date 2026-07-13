<footer class="site-footer">
    <div class="wrap cols">
        <div class="brand-info">
            <a href="<?= home_url(); ?>" class="brand">
                <?= get_bloginfo('name'); ?><span class="dot"></span>
            </a>
            <p>
                <?php
                    $tagline = get_bloginfo('description');
                    echo esc_html( $tagline ?: 'Reunimos as avaliações de quem já comprou nas principais lojas e transformamos em uma nota clara — para você comprar com confiança.' );
                ?>
            </p>
        </div>
        <div>
            <h4>Seções</h4>
            <div class="lnk"><?php koupra_nav_menu( 'footer-sections' ); ?></div>
        </div>
        <div>
            <h4>Sobre</h4>
            <div class="lnk"><?php koupra_nav_menu( 'footer-about' ); ?></div>
        </div>
        <?php /* Newsletter: integrar com MC4WP ou endpoint próprio antes de activar */ ?>
    </div>
    <div class="footer-bottom">
        <div class="wrap inner"><span>© <?= date('Y'); ?> <?= get_bloginfo('name'); ?></span>
            <div style="display:flex;gap:22px"><?php koupra_nav_menu( 'footer-legal' ); ?></div>
        </div>
    </div>
</footer>