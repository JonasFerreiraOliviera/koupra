<?php //Template name: Koupra Contact ?>
<?php get_header(); ?>

<?php
    $cf7_id        = get_field('cf7_form_id');
    $email_geral   = get_field('email_geral');
    $email_com     = get_field('email_comercial');
    $email_priv    = get_field('email_privacidade');
    $dados_empresa = get_field('dados_empresa');
?>

<main>
    <div class="wrap-lg contact-wrap">

        <nav aria-label="Trilha de navegação" class="mono breadcrumbs">
            <a href="<?= esc_url( home_url('/') ); ?>">Início</a>
            / <span aria-current="page">Contato</span>
        </nav>

        <span class="kicker">Fale com a gente</span>
        <h1>Contato</h1>
        <p class="contact-intro">Dúvidas, sugestões de produto, correções ou parcerias? Escreva pra gente. Respondemos em até 2 dias úteis.</p>

        <div class="contact-grid">

            <div class="contact-form-box">
                <?php if ( $cf7_id ) : ?>
                    <?= do_shortcode( '[contact-form-7 id="' . intval($cf7_id) . '"]' ); ?>
                <?php else : ?>
                    <p class="mono" style="font-size:13px;color:var(--muted)">Formulário não configurado. Selecione um formulário CF7 nas opções desta página.</p>
                <?php endif; ?>
            </div>

            <aside class="contact-aside">
                <h3>Canais diretos</h3>

                <?php if ( $email_geral ) : ?>
                <div class="contact-channel">
                    <div class="ch-label">Fale conosco</div>
                    <a href="mailto:<?= esc_attr($email_geral); ?>"><?= esc_html($email_geral); ?></a>
                </div>
                <?php endif; ?>

                <?php if ( $email_com ) : ?>
                <div class="contact-channel">
                    <div class="ch-label">Publicidade e parcerias</div>
                    <a href="mailto:<?= esc_attr($email_com); ?>"><?= esc_html($email_com); ?></a>
                </div>
                <?php endif; ?>

                <?php if ( $email_priv ) : ?>
                <div class="contact-channel">
                    <div class="ch-label">Privacidade (DPO)</div>
                    <a href="mailto:<?= esc_attr($email_priv); ?>"><?= esc_html($email_priv); ?></a>
                </div>
                <?php endif; ?>

                <?php if ( $dados_empresa ) : ?>
                <div class="contact-company">
                    <div class="ch-label">Dados da empresa</div>
                    <div class="ch-data"><?= wp_kses( nl2br($dados_empresa), ['br' => []] ); ?></div>
                </div>
                <?php endif; ?>
            </aside>

        </div>
    </div>
</main>

<?php get_footer(); ?>
