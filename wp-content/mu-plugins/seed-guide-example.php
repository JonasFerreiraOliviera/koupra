<?php
/**
 * Seeder temporário — cria o guia de exemplo "Melhores monitores gamer 2026".
 * APAGAR este ficheiro depois de verificar que o guia foi criado no WP admin.
 */

add_action( 'init', function () {
    if ( get_option( 'koupra_seed_guide_done' ) ) return;

    // Evita criação duplicada
    $exists = get_posts( [
        'post_type'   => 'guides',
        'post_status' => 'any',
        'name'        => 'melhores-monitores-gamer-2026',
        'numberposts' => 1,
    ] );
    if ( $exists ) {
        update_option( 'koupra_seed_guide_done', true );
        return;
    }

    // ── 1. Garantir categoria Hardware ─────────────────────────────────────
    $cat = get_category_by_slug( 'hardware' );
    if ( ! $cat ) {
        $cat_id = wp_insert_term( 'Hardware', 'category', [ 'slug' => 'hardware' ] );
        $cat_id = is_wp_error( $cat_id ) ? 0 : $cat_id['term_id'];
    } else {
        $cat_id = $cat->term_id;
    }

    // ── 2. Conteúdo do artigo ───────────────────────────────────────────────
    $content = '<!-- wp:paragraph -->
<p>Escolher um monitor gamer não precisa ser uma aposta. Reunimos as notas reais de clientes das maiores lojas — Mercado Livre, Amazon, Kabum e Magazine Luiza — e selecionamos os modelos mais bem avaliados de 2026 em cada faixa de preço.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">O que considerar antes de comprar</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Antes de olhar para as especificações, defina o seu uso principal. Quem joga FPS competitivo (CS2, Valorant) prioriza <strong>taxa de atualização</strong> (144 Hz ou mais) acima de tudo. Quem usa o monitor para RPGs, filmes e criação de conteúdo ganha mais com um <strong>painel IPS de boa reprodução de cor</strong>.</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list">
<li><strong>Taxa de atualização:</strong> 144 Hz é o mínimo para jogos; 240 Hz para competitivo sério</li>
<li><strong>Tipo de painel:</strong> IPS (cores + ângulo), VA (contraste), TN (resposta rápida, cores fracas)</li>
<li><strong>Resolução:</strong> 1080p suficiente até 27"; 1440p ideal entre 27"–32"; 4K exige GPU potente</li>
<li><strong>Tempo de resposta:</strong> 1 ms GtG elimina ghosting; verifique se é GtG real ou MPRT</li>
<li><strong>Conectividade:</strong> HDMI 2.1 para consoles; DisplayPort para PC em alta taxa de atualização</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Melhores monitores por faixa de preço</h2>
<!-- /wp:heading -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Melhor custo-benefício — até R$ 1.200</h3>
<!-- /wp:heading -->

<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">LG 24GQ50F</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>O monitor mais bem avaliado da faixa de entrada nas plataformas brasileiras. Painel VA de 24" com 165 Hz e 1 ms MPRT. A maioria dos compradores elogia a fluidez para o preço, mas reclamam da calibração de fábrica um pouco fria — ajustável nos menus.</p>
<!-- /wp:paragraph -->

<!-- wp:koupra/pros-cons {"titlePros":"Clientes elogiam","pros":"Fluidez notável para o preço\nSem banding visível em gradientes escuros\nMenu OSD simples e intuitivo","titleCons":"Clientes reclamam","cons":"Cor de fábrica fria (precisa calibrar)\nSuporte sem ajuste de altura\nHDR400 sem diferença prática"} /-->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th>Especificação</th><th>Valor</th></tr></thead><tbody><tr><td>Tamanho</td><td>24"</td></tr><tr><td>Painel</td><td>VA</td></tr><tr><td>Resolução</td><td>1920 × 1080</td></tr><tr><td>Taxa de atualização</td><td>165 Hz</td></tr><tr><td>Tempo de resposta</td><td>1 ms MPRT</td></tr><tr><td>Conectores</td><td>2× HDMI 2.0, 1× DisplayPort 1.2</td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Melhor equilíbrio — R$ 1.200 a R$ 2.500</h3>
<!-- /wp:heading -->

<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Samsung Odyssey G5 27"</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>O mais bem avaliado da sua faixa no Brasil. Curva 1000R, painel VA de 27" com 165 Hz e resolução 1440p — a combinação que a maioria dos jogadores considera o "ponto ideal". Mais de 3.800 compradores destacam a qualidade de imagem para jogos em mundo aberto e RPG.</p>
<!-- /wp:paragraph -->

<!-- wp:koupra/pros-cons {"titlePros":"Clientes elogiam","pros":"Resolução 1440p faz diferença real em 27\"\nCurva agradável sem ser exagerada\nContraste nativo forte (VA)\nCompatível com FreeSync Premium Pro","titleCons":"Clientes reclamam","cons":"Ghosting visível em brancos rápidos\nSem USB hub integrado\nBrilho máximo moderado para quartos claros"} /-->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th>Especificação</th><th>Valor</th></tr></thead><tbody><tr><td>Tamanho</td><td>27"</td></tr><tr><td>Painel</td><td>VA curvo 1000R</td></tr><tr><td>Resolução</td><td>2560 × 1440 (1440p)</td></tr><tr><td>Taxa de atualização</td><td>165 Hz</td></tr><tr><td>Tempo de resposta</td><td>1 ms MPRT</td></tr><tr><td>Conectores</td><td>2× HDMI 2.0, 1× DisplayPort 1.2</td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Melhor para criação + jogos — acima de R$ 2.500</h3>
<!-- /wp:heading -->

<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">ASUS ProArt PA279CRV</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>O monitor mais bem avaliado do segmento profissional nas lojas brasileiras. IPS 4K 144 Hz com cobertura de 99% do espaço de cor P3, calibrado de fábrica. Quem cria vídeo, foto ou streaming e quer o mesmo monitor para jogar encontra a melhor nota por real gasto.</p>
<!-- /wp:paragraph -->

<!-- wp:koupra/pros-cons {"titlePros":"Clientes elogiam","pros":"Cores precisas sem calibração adicional\n4K nítido para texto e edição\nUSB-C com Power Delivery 96W\nSuporte ergonômico completo","titleCons":"Clientes reclamam","cons":"Preço ainda alto\n4K exige GPU da geração atual para 144 Hz\nBrilho insuficiente para HDR percetível"} /-->

<!-- wp:heading -->
<h2 class="wp-block-heading">Tabela comparativa rápida</h2>
<!-- /wp:heading -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th>Modelo</th><th>Nota</th><th>Painel</th><th>Taxa</th><th>Resolução</th><th>Preço aprox.</th></tr></thead><tbody><tr><td>LG 24GQ50F</td><td>8.4</td><td>VA</td><td>165 Hz</td><td>1080p</td><td>~R$ 850</td></tr><tr><td>Samsung Odyssey G5 27"</td><td>9.1</td><td>VA curvo</td><td>165 Hz</td><td>1440p</td><td>~R$ 1.600</td></tr><tr><td>LG 27GP850-B</td><td>8.9</td><td>IPS</td><td>180 Hz</td><td>1440p</td><td>~R$ 1.900</td></tr><tr><td>ASUS TUF VG27AQ</td><td>8.7</td><td>IPS</td><td>170 Hz</td><td>1440p</td><td>~R$ 2.100</td></tr><tr><td>ASUS ProArt PA279CRV</td><td>9.3</td><td>IPS</td><td>144 Hz</td><td>4K</td><td>~R$ 3.600</td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Perguntas frequentes</h2>
<!-- /wp:heading -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">144 Hz ou 240 Hz — vale a diferença de preço?</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Para a maioria dos jogadores, não. A diferença entre 144 Hz e 240 Hz é perceptível apenas em jogos competitivos onde você consistentemente mantém mais de 144 FPS. Para jogos de 60–120 FPS, o salto de 60 Hz para 144 Hz é muito mais notável do que de 144 para 240.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">IPS ou VA para jogos?</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>IPS</strong> tem cores melhores, ângulos de visão amplos e sem ghosting — ideal para FPS e jogos com cenários claros. <strong>VA</strong> tem contraste nativo muito superior (negros mais profundos) — ideal para RPGs, horror e qualquer jogo com cenas escuras.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Preciso de G-Sync ou FreeSync?</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Se você tem GPU NVIDIA, prefira um monitor com <strong>G-Sync Compatible</strong>. Se tem AMD, qualquer <strong>FreeSync Premium</strong> serve. A sincronização adaptativa elimina o tearing sem a latência do V-Sync.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Conclusão</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Para a maioria dos jogadores brasileiros em 2026, o intervalo de 27" 1440p 165 Hz representa o equilíbrio certo entre preço, fluidez e qualidade de imagem. Os modelos nesta faixa têm as notas mais altas entre compradores reais nas plataformas nacionais.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><em>As notas deste guia vêm de avaliações reais de clientes nas maiores lojas do Brasil. Este artigo contém links de afiliado — se você comprar por eles, recebemos uma comissão sem custo adicional para você.</em></p>
<!-- /wp:paragraph -->';

    // ── 3. Inserir o post ───────────────────────────────────────────────────
    $post_id = wp_insert_post( [
        'post_type'    => 'guides',
        'post_status'  => 'publish',
        'post_title'   => 'Melhores monitores gamer em 2026: guia completo para escolher o seu',
        'post_name'    => 'melhores-monitores-gamer-2026',
        'post_excerpt' => 'Comparamos os monitores gamer mais bem avaliados pelos compradores — com nota real, especificações e onde achar o melhor preço em cada faixa.',
        'post_content' => $content,
        'post_category'=> $cat_id ? [ $cat_id ] : [],
    ] );

    if ( is_wp_error( $post_id ) || ! $post_id ) return;

    // ── 4. Campos ACF ───────────────────────────────────────────────────────
    if ( function_exists( 'update_field' ) ) {
        update_field( 'faixa_preco',       'R$ 850 – R$ 3.600', $post_id );
        update_field( 'data_atualizacao',  strtotime( '2026-07-12' ), $post_id );
    }

    // ── 5. Marcar como feito ────────────────────────────────────────────────
    update_option( 'koupra_seed_guide_done', true );
}, 20 );
