<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>

    <style>
        /* header */

        /* buttons */
        .btn {
            display: inline-block;
            font-weight: 700;
            font-size: 14px;
            padding: 13px 24px;
            border-radius: 9px;
            border: none
        }

        .btn-accent {
            background: var(--accent);
            color: #fff
        }

        .btn-accent:hover {
            background: #ff5c3f
        }

        .btn-ghost {
            background: var(--card);
            border: 1px solid rgba(20, 19, 15, .16);
            color: var(--ink)
        }

        .btn-ghost:hover {
            border-color: var(--ink)
        }

        .btn-dark {
            background: var(--ink);
            color: var(--paper)
        }

        .btn-dark:hover {
            background: var(--accent);
            color: #fff
        }

        /* score chip */
        .score {
            font-family: var(--mono);
            font-weight: 700;
            color: var(--ink);
            padding: 5px 9px;
            border-radius: 7px
        }

        .s-hi {
            background: var(--s-hi)
        }

        .s-good {
            background: var(--s-good)
        }

        .s-mid {
            background: var(--s-mid)
        }

        .s-low {
            background: var(--s-low)
        }

        /* grids */
        .grid {
            display: grid;
            gap: 24px
        }

        .g4 {
            grid-template-columns: repeat(4, 1fr)
        }

        .g3 {
            grid-template-columns: repeat(3, 1fr)
        }

        .g2 {
            grid-template-columns: 1fr 1fr
        }

        /* article / legal */
        .article p {
            font-size: 17.5px;
            line-height: 1.75;
            color: var(--ink);
            margin: 0 0 26px
        }

        .article blockquote {
            margin: 40px 0;
            padding: 8px 0 8px 28px;
            border-left: 4px solid var(--accent);
            font-family: var(--display);
            font-weight: 600;
            font-size: 25px;
            line-height: 1.35;
            color: var(--ink)
        }

        .legal h2 {
            font-size: 21px;
            margin: 30px 0 12px
        }

        .legal p {
            font-size: 16px;
            line-height: 1.7;
            color: var(--ink-soft);
            margin: 0 0 14px
        }

        .note {
            background: var(--card);
            border: 1px solid rgba(20, 19, 15, .1);
            border-left: 3px solid var(--s-mid);
            border-radius: 10px;
            padding: 14px 18px;
            font-size: 13.5px;
            line-height: 1.55;
            color: var(--ink-soft)
        }

        @media(max-width:900px) {

            .g4,
            .g3 {
                grid-template-columns: 1fr 1fr
            }

            .nav {
                display: none
            }

            .site-header .bar {
                gap: 16px
            }

            .site-footer .cols {
                grid-template-columns: 1fr 1fr
            }
        }

        @media(max-width:560px) {

            .g4,
            .g3,
            .g2 {
                grid-template-columns: 1fr
            }
        }
    </style>
</head>

<body>
    <?php get_template_part('/parts/common/header'); ?>