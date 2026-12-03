<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;0,8..60,700;1,8..60,400&family=Source+Sans+3:wght@400;600&display=swap"
    rel="stylesheet">

<style>
    :root {
        --ink: #1b1b1b;
        --ink-soft: #5a5a5a;
        --rule: #d6d2c8;
        --bg: #f5efe6;
        --accent: #9b1c1c;
        --serif: "Source Serif 4", Georgia, "Times New Roman", serif;
        --sans: "Source Sans 3", system-ui, -apple-system, "Segoe UI", sans-serif;
    }

    html {
        background-color: #fff8f8;
    }

    p {
        margin: 0;
    }

    body.container {
        background-color: var(--bg);
        color: var(--ink);
        font-family: var(--serif);
        font-size: 1.0625rem;
        line-height: 1.6;
        padding: 0 1.5rem;
        gap: 0 !important;
        box-shadow: 0 0 0 1px rgba(60, 40, 10, .3), 0 14px 40px rgba(60, 40, 10, .35);
    }

    main {
        flex: 1;
        padding: 2rem 0 3rem;
    }

    a {
        color: inherit;
    }

    hr {
        border: 0;
        border-top: 1px solid var(--rule);
        opacity: 1;
        margin: 1.5rem 0;
    }

    .top-strip {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: .5rem 0;
        font-family: var(--sans);
        font-size: 13px;
        color: var(--ink-soft);
        border-bottom: 1px solid var(--rule);
    }

    .top-strip a {
        text-decoration: none;
        color: var(--ink);
        font-size: 15px
    }

    .top-strip a:hover {
        text-decoration: underline;
    }

    .masthead {
        text-align: center;
        padding: 2.5rem 0 2.25rem;
    }

    .stats {
        margin: 6rem 0 6rem;
        padding: 1.75rem 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    }

    .stat {
        padding: .25rem 1rem;
        text-align: center;
        border-left: 1px solid var(--rule);
    }

    .stat:first-child {
        border-left: 0;
    }

    .stat-number {
        font-family: var(--serif);
        font-weight: 700;
        font-size: clamp(2.4rem, 5vw, 3.4rem);
        line-height: 1.1;
        letter-spacing: -.02em;
        color: var(--ink);
    }

    .stat-label {
        margin-top: .35rem;
        font-family: var(--sans);
        font-size: 13px;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--ink-soft);
    }

    @media (max-width: 575px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .stat {
            padding: 1rem 0;
            border-left: 0;
            border-top: 1px solid var(--rule);
        }

        .stat:first-child {
            border-top: 0;
            padding-top: 0;
        }
    }

    .nameplate {
        font-family: "Anton";
        font-weight: 500;
        font-size: clamp(2.2rem, 6vw, 5.6rem);
        letter-spacing: -.02em;
        line-height: 1;
        color: var(--ink);
        text-decoration: none;
    }

    .nameplate:hover {
        color: var(--ink);
    }

    .main-nav {
        border-top: 2px solid var(--ink);
        border-bottom: 1px solid var(--ink);
        background-color: var(--bg);
        padding: 0;
        z-index: 1030;
    }

    .main-nav .nav-link {
        font-family: var(--sans);
        font-size: 15px;
        font-weight: 600;
        color: var(--ink);
        padding: .65rem 1.1rem .65rem 0;
    }

    .main-nav .nav-link:hover {
        color: var(--accent);
    }

    .main-nav .nav-link.active {
        text-decoration: underline;
        text-decoration-thickness: 2px;
        text-underline-offset: 6px;
    }

    .main-nav .navbar-toggler {
        border-radius: 0;
        border-color: var(--rule);
        margin: .4rem 0;
    }

    .headline {
        font-family: var(--serif);
        font-weight: 700;
        line-height: 1.15;
        letter-spacing: -.01em;
    }

    .headline-xl {
        font-size: clamp(1.9rem, 4vw, 2.8rem);
    }

    .headline-lg {
        font-size: 1.5rem;
    }

    .headline-md {
        font-size: 1.2rem;
    }

    .headline-sm {
        font-size: 1.02rem;
        line-height: 1.3;
    }

    .deck {
        font-size: 1.15rem;
        color: var(--ink-soft);
        line-height: 1.5;
    }

    .meta {
        font-family: var(--sans);
        font-size: 13px;
        color: var(--ink-soft);
    }

    .meta strong {
        font-weight: 600;
        color: var(--ink);
    }

    .section-label {
        font-family: var(--sans);
        font-size: 13px;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        padding-bottom: .4rem;
        margin-bottom: 1rem;
        border-bottom: 1px solid var(--ink);
    }

    .story-link {
        color: var(--ink);
        text-decoration: none;
    }

    .story-link:hover {
        color: var(--accent);
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .story-img {
        display: block;
        width: 100%;
        object-fit: cover;
        aspect-ratio: 3 / 2;
        margin-bottom: .6rem;
    }

    .story-img.wide {
        aspect-ratio: 16 / 9;
    }

    .story-img.thumb {
        width: 96px;
        aspect-ratio: 1;
        margin: 0;
        flex-shrink: 0;
    }

    figure {
        margin: 0;
    }

    figcaption {
        font-family: var(--sans);
        font-size: 12.5px;
        color: var(--ink-soft);
        margin-top: .4rem;
    }

    .story-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .story-list li {
        padding: .8rem 0;
        border-bottom: 1px solid var(--rule);
    }

    .story-list li:first-child {
        padding-top: 0;
    }

    .story-list li:last-child {
        border-bottom: 0;
    }

    .ranked {
        counter-reset: rank;
    }

    .ranked li {
        counter-increment: rank;
        display: flex;
        gap: .8rem;
    }

    .ranked li::before {
        content: counter(rank);
        font-family: var(--serif);
        font-size: 1.6rem;
        font-weight: 700;
        line-height: 1;
        color: var(--rule);
        min-width: 1.2rem;
    }

    @media (min-width: 992px) {
        .side-col {
            border-left: 1px solid var(--rule);
            padding-left: 1.5rem;
        }
    }

    .content p {
        margin-bottom: 1.15rem;
    }

    .content h2 {
        font-size: 1.4rem;
        font-weight: 700;
        margin: 2rem 0 .6rem;
    }

    .btn-ink {
        display: inline-block;
        background-color: var(--ink);
        color: #fff;
        font-family: var(--sans);
        font-size: 15px;
        font-weight: 600;
        padding: .55rem 1.2rem;
        border: 0;
        border-radius: 2px;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-ink:hover {
        background-color: var(--accent);
        color: #fff;
    }

    .contact-form .form-label {
        font-family: var(--sans);
        font-size: 14px;
        font-weight: 600;
        margin-bottom: .25rem;
    }

    .contact-form .form-control,
    .contact-form .form-select {
        font-family: var(--serif);
        border: 1px solid #b9b4a8;
        border-radius: 2px;
        background-color: #fff;
        color: var(--ink);
    }

    .contact-form .form-control:focus,
    .contact-form .form-select:focus {
        border-color: var(--ink);
        box-shadow: none;
    }

    .accordion-item {
        background: transparent;
        border: 0;
        border-bottom: 1px solid var(--rule);
        border-radius: 0;
    }

    .accordion-button {
        background: transparent;
        color: var(--ink);
        font-family: var(--serif);
        font-weight: 600;
        font-size: 1.05rem;
        padding-left: 0;
        box-shadow: none;
        border-radius: 0 !important;
    }

    .accordion-button:not(.collapsed) {
        background: transparent;
        color: var(--ink);
        box-shadow: none;
    }

    .accordion-button:focus {
        box-shadow: none;
    }

    .accordion-body {
        padding: 0 0 1.1rem;
        color: var(--ink-soft);
    }

    .paper-footer {
        margin-top: auto;
        border-top: 2px solid var(--ink);
        padding: 1.25rem 0 1.75rem;
        font-family: var(--sans);
        font-size: 13px;
        color: var(--ink-soft);
        text-align: center;
    }

    .paper-footer .footer-motto {
        font-family: var(--serif);
        font-style: italic;
        font-size: 1rem;
        color: var(--ink);
        margin-bottom: .5rem;
    }

    .paper-footer a {
        color: inherit;
        text-decoration: none;
        margin: 0 .6rem;
    }

    .paper-footer a:hover {
        text-decoration: underline;
    }

    @media (max-width: 575px) {
        body.container {
            padding: 0 1rem;
        }
    }
</style>
