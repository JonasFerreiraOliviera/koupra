<?php //Template name: Koupra Privacidade 
?>
<?php get_header(); ?>

<main>
    <div class="wrap-sm legal" style="padding:48px 32px 80px">
        <nav aria-label="Trilha de navegação" class="mono" style="font-size:12px;color:var(--muted);margin-bottom:18px">
            <a href="<?= esc_url(home_url('/')); ?>">Início</a>
             / <span aria-current="page" style="color:var(--ink)">Política de Privacidade</span>
        </nav>
        
        <h1 style="font-size:44px;margin-bottom:10px">
            <?= get_the_title(); ?>
        </h1>
        
        <?=  get_the_content(); ?>

        <?php
            $contact_page = get_page_by_path('contato');
            $contact_url  = $contact_page ? get_permalink($contact_page->ID) : home_url('/contato/');
        ?>
        <div style="border-top:1px solid var(--line);padding-top:22px;margin-top:8px;font-size:14px;color:var(--ink-soft)">
            Dúvidas? Fale com a gente na 
            <a href="<?= esc_url($contact_url); ?>" style="color:var(--accent);font-weight:700">página de contato</a>.
        </div>
    </div>
</main>

<?php get_footer(); ?>