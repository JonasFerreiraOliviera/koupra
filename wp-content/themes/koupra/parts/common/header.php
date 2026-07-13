<header class="site-header">
    <div class="wrap bar">
        <a class="brand" href="<?= esc_url( home_url() ); ?>">
            <?= esc_html( get_bloginfo('name') ); ?><span class="dot"></span>
        </a>

        <nav class="nav">
            <?php koupra_nav_menu( 'primary' ); ?>
        </nav>
        
        <div style="margin-left:auto;display:flex;align-items:center;gap:20px;">

            <form class="search-pill" role="search" method="get" action="<?= esc_url( home_url( '/' ) ); ?>">
                <label for="header-search" class="screen-reader-text"><?= esc_html__( 'Buscar', 'koupra' ); ?></label>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <line x1="21" y1="21" x2="16.5" y2="16.5" />
                </svg>
                <input id="header-search" type="search" name="s" placeholder="<?= esc_attr__( 'Buscar produtos, avaliações…', 'koupra' ); ?>" value="<?= esc_attr( get_search_query() ); ?>" autocomplete="off" />
            </form>

            <button type="button" class="hamburger" aria-label="Abrir menu" aria-expanded="false" aria-controls="mobile-nav-panel">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>

<div class="mobile-nav-overlay" id="mobile-nav-overlay"></div>

<nav class="mobile-nav-panel" id="mobile-nav-panel">
    <div class="mobile-nav-header">
        <a class="brand" href="<?= esc_url( home_url() ); ?>">
            <?= esc_html( get_bloginfo('name') ); ?><span class="dot"></span>
        </a>
        <button type="button" class="mobile-nav-close" aria-label="Fechar menu">&times;</button>
    </div>

    <div class="mobile-nav-links">
        <?php koupra_nav_menu( 'primary' ); ?>
    </div>

    <form class="search-pill" role="search" method="get" action="<?= esc_url( home_url( '/' ) ); ?>">
        <label for="mobile-search" class="screen-reader-text"><?= esc_html__( 'Buscar', 'koupra' ); ?></label>
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <line x1="21" y1="21" x2="16.5" y2="16.5" />
        </svg>
        <input id="mobile-search" type="search" name="s" placeholder="<?= esc_attr__( 'Buscar produtos, avaliações…', 'koupra' ); ?>" value="<?= esc_attr( get_search_query() ); ?>" autocomplete="off" />
    </form>
</nav>