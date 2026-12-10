<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#1c382b">
<meta name="description" content="Visit Secret Forest Campsite Resort for mountain air, overnight stays, and camping in Sinuda, Kitaotao, Bukidnon.">
<title>Secret Forest Campsite Resort</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --forest-green: #286044;
        --forest-deep: #1c382b;
        --forest-ivory: #f7f6f1;
        --forest-sage: #e9ecd8;
        --forest-amber: #d7a45a;
        --forest-border: #dce4dc;
        --forest-muted: #68756b;
        --forest-display-font: "Fraunces", Georgia, "Times New Roman", serif;
    }

    html {
        scroll-behavior: smooth;
        scroll-padding-top: 76px;
    }

    body {
        min-width: 320px;
        color: var(--forest-deep);
        background: #fff;
        font-family: "DM Sans", sans-serif;
    }

    .site-navbar {
        min-height: 110px;
        padding: 0.25rem 0;
        background: var(--forest-sage);
        box-shadow: 0 2px 16px rgba(20, 42, 32, 0.1);
    }

    .site-brand {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
    }

    .site-logo {
        display: block;
        width: 9rem;
        height: auto;
    }

    .wire-line {
        display: block;
        height: 0.55rem;
        border-radius: 0;
        background: rgba(40, 96, 68, 0.2);
    }

    .wire-line-thin {
        height: 0.35rem;
    }

    .wire-line-medium {
        height: 0.85rem;
    }

    .wire-line-large {
        height: 1.45rem;
    }

    .wire-line-title {
        height: clamp(2.2rem, 5vw, 4.5rem);
    }

    .wire-light {
        background: rgba(255, 255, 255, 0.88);
    }

    .wire-light-muted {
        background: rgba(255, 255, 255, 0.48);
    }

    .wire-green {
        background: rgba(40, 96, 68, 0.38);
    }

    .wire-muted {
        background: rgba(104, 117, 107, 0.22);
    }

    .site-navbar .nav-link {
        color: var(--forest-deep);
        font-size: 0.82rem;
        font-weight: 600;
        letter-spacing: 0.025em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .site-navbar .nav-link:hover,
    .site-navbar .nav-link:focus {
        color: var(--forest-green);
    }

    .site-navbar .nav-link.disabled {
        color: var(--forest-muted);
        cursor: default;
    }

    .nav-booking-button {
        color: #fff;
        background: var(--forest-deep);
    }

    .btn-curved-square {
        border-radius: 0.25rem;
    }

    .nav-booking-button:hover,
    .nav-booking-button:focus {
        color: #fff;
        background: var(--forest-green);
    }

    .hero {
        position: relative;
        display: flex;
        min-height: 100vh;
        min-height: 100svh;
        align-items: center;
        overflow: hidden;
        padding: 8rem 0 5rem;
        color: #fff;
        background: var(--forest-deep);
    }

    .hero-carousel {
        position: absolute;
        inset: 0;
        z-index: 0;
        overflow: hidden;
    }

    .hero-carousel .carousel-inner,
    .hero-carousel .carousel-item {
        height: 100%;
    }

    .hero-scene {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center 52%;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        z-index: 1;
        pointer-events: none;
        background:
            linear-gradient(90deg, rgba(28, 56, 43, 0.78), rgba(28, 56, 43, 0.42) 48%, rgba(28, 56, 43, 0.12)),
            linear-gradient(rgba(40, 96, 68, 0.18), rgba(28, 56, 43, 0.24));
    }

    .hero-carousel .carousel-control-prev,
    .hero-carousel .carousel-control-next,
    .hero-carousel .carousel-indicators {
        z-index: 3;
    }

    .hero-carousel .carousel-indicators {
        margin-bottom: 2rem;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 760px;
    }

    .hero-content h1 {
        max-width: 760px;
        margin-bottom: 1.25rem;
        font-size: clamp(2.6rem, 5.5vw, 4.75rem);
        font-weight: 700;
        line-height: 1.08;
        text-shadow: 0 2px 16px rgba(0, 0, 0, 0.22);
    }

    .hero-content h1,
    .section-title,
    .amenity-lines h3,
    .direction-copy h3,
    .about-copy h2,
    .highlight-lines h3 {
        font-family: var(--forest-display-font);
    }

    .hero-content p {
        max-width: 570px;
        margin-bottom: 2rem;
        color: rgba(255, 255, 255, 0.92);
        font-size: clamp(1.05rem, 2vw, 1.25rem);
        line-height: 1.65;
        text-shadow: 0 1px 8px rgba(0, 0, 0, 0.2);
    }

    .action-placeholder {
        display: inline-block;
        width: 10rem;
        height: 3.25rem;
        border: 0;
        border-radius: 0.25rem;
        background: var(--forest-deep);
    }

    .section-pad {
        padding: 5.5rem 0;
    }

    .about-section {
        background: var(--forest-ivory);
    }

    .gallery-placeholder,
    .map-placeholder {
        position: relative;
        overflow: hidden;
        border-radius: 0;
    }

    .gallery-placeholder::before {
        position: absolute;
        right: -5%;
        bottom: 0;
        left: -5%;
        height: 62%;
        background: rgba(40, 96, 68, 0.32);
        clip-path: polygon(0 74%, 22% 30%, 39% 63%, 59% 10%, 80% 60%, 100% 24%, 100% 100%, 0 100%);
        content: "";
    }

    .gallery-placeholder::after {
        position: absolute;
        right: -5%;
        bottom: 0;
        left: -5%;
        height: 38%;
        background: rgba(28, 56, 43, 0.48);
        clip-path: polygon(0 54%, 23% 16%, 45% 65%, 65% 24%, 82% 52%, 100% 20%, 100% 100%, 0 100%);
        content: "";
    }

    .about-copy h2 {
        margin-bottom: 1rem;
        color: var(--forest-deep);
        font-size: clamp(2rem, 3.5vw, 2.75rem);
        font-weight: 600;
    }

    .about-copy p {
        color: var(--forest-muted);
        line-height: 1.75;
    }

    .about-highlight {
        height: 100%;
        padding: 1.75rem;
        border: 1px solid var(--forest-border);
        border-radius: 0;
        background: #fff;
    }

    .about-logo-panel {
        display: flex;
        min-height: 350px;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        border: 1px solid var(--forest-border);
        background: #fff;
    }

    .about-logo-panel .site-logo {
        width: min(100%, 22rem);
    }

    .highlight-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid var(--forest-border);
    }

    .highlight-item:last-child {
        border-bottom: 0;
    }

    .highlight-icon {
        width: 2.5rem;
        height: 2.5rem;
        flex: 0 0 auto;
        padding: 0.45rem;
        border: 1px solid rgba(40, 96, 68, 0.18);
        border-radius: 0;
        color: var(--forest-green);
        background: rgba(40, 96, 68, 0.1);
    }

    .amenity-icon-definitions {
        position: absolute;
        width: 0;
        height: 0;
        overflow: hidden;
    }

    .about-feature-icon {
        width: 2.5rem;
        height: 2.5rem;
        flex: 0 0 auto;
        padding: 0.4rem;
        border: 1px solid rgba(40, 96, 68, 0.18);
        border-radius: 0;
        color: var(--forest-green);
        background: rgba(40, 96, 68, 0.1);
    }

    .highlight-lines {
        display: grid;
        flex: 1;
        gap: 0.55rem;
        padding-top: 0.2rem;
    }

    .highlight-lines h3 {
        margin: 0;
        color: var(--forest-deep);
        font-size: 1.05rem;
        font-weight: 600;
    }

    .highlight-lines p {
        margin: 0;
        color: var(--forest-muted);
        line-height: 1.6;
    }

    .amenities-section {
        background: #fff;
    }

    .booking-inclusions-section {
        background: var(--forest-ivory);
    }

    .section-heading {
        max-width: 700px;
        margin: 0 auto 2.5rem;
        text-align: center;
    }

    .section-title {
        margin-bottom: 0.75rem;
        color: var(--forest-deep);
        font-size: clamp(2rem, 3.5vw, 2.75rem);
        font-weight: 600;
    }

    .section-description {
        max-width: 42rem;
        margin: 0 auto;
        color: var(--forest-muted);
        line-height: 1.7;
    }

    .section-heading-lines {
        display: grid;
        justify-items: center;
        gap: 0.7rem;
        margin: 0 auto;
    }

    .amenity-card {
        height: 100%;
        min-height: 168px;
        padding: 1.5rem;
        border: 1px solid var(--forest-border);
        border-radius: 0;
        background: var(--forest-ivory);
        text-align: center;
    }

    .amenity-card .highlight-icon {
        margin-right: auto;
        margin-left: auto;
        margin-bottom: 1.25rem;
    }

    .amenity-lines {
        display: grid;
        gap: 0.65rem;
    }

    .amenity-lines h3 {
        margin: 0;
        color: var(--forest-deep);
        font-size: 1.1rem;
        font-weight: 600;
    }

    .amenity-lines p {
        margin: 0;
        color: var(--forest-muted);
        line-height: 1.6;
    }

    .booking-inclusion-card {
        height: 100%;
        padding: 1.75rem;
        border: 1px solid var(--forest-border);
        background: #fff;
    }

    .booking-inclusion-card-feature {
        background: var(--forest-sage);
    }

    .booking-inclusion-label {
        display: block;
        margin-bottom: 0.75rem;
        color: var(--forest-green);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .booking-inclusion-card h3 {
        margin-bottom: 1.25rem;
        color: var(--forest-deep);
        font-family: var(--forest-display-font);
        font-size: 1.35rem;
        font-weight: 600;
    }

    .booking-inclusion-card p {
        color: var(--forest-muted);
        line-height: 1.65;
    }

    .booking-inclusion-list {
        display: grid;
        gap: 0.9rem 1.5rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .booking-inclusion-list-shared {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .booking-inclusion-list li {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        color: var(--forest-muted);
        line-height: 1.55;
    }

    .booking-inclusion-list li::before {
        width: 0.45rem;
        height: 0.45rem;
        flex: 0 0 auto;
        margin-top: 0.5rem;
        background: var(--forest-green);
        content: "";
    }

    .booking-schedule-card {
        height: 100%;
        padding: 1.25rem 1.5rem;
        border: 1px solid var(--forest-border);
        background: #fff;
    }

    .booking-schedule-card span {
        display: block;
        margin-bottom: 0.4rem;
        color: var(--forest-muted);
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .booking-schedule-card strong {
        color: var(--forest-deep);
        font-size: 1.1rem;
        font-weight: 600;
    }

    .stays-section {
        background: var(--forest-sage);
    }

    .stay-card {
        display: flex;
        min-height: 250px;
        height: 100%;
        flex-direction: column;
        padding: 1.4rem;
        border: 1px solid var(--forest-border);
        border-radius: 0;
        background: #fff;
    }

    .stay-card-lines {
        display: grid;
        gap: 0.75rem;
    }

    .stay-price-placeholder {
        width: 60%;
        height: 1.1rem;
        margin-top: 0.45rem;
        background: rgba(40, 96, 68, 0.42);
    }

    .stay-card .action-placeholder {
        width: 100%;
        height: 2.5rem;
        margin-top: auto;
    }

    .booking-panel {
        border: 1px solid var(--forest-border);
        border-radius: 0;
        background: var(--forest-ivory);
    }

    .booking-panel-lines,
    .booking-list-lines {
        display: grid;
        gap: 0.7rem;
    }

    .booking-list-lines {
        margin-top: 1rem;
    }

    .booking-list-item {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .booking-list-item::before {
        width: 0.35rem;
        height: 0.35rem;
        flex: 0 0 auto;
        border-radius: 0;
        background: var(--forest-green);
        content: "";
    }

    .booking-time {
        min-height: 5.5rem;
        padding: 1rem;
        border-radius: 0;
        background: #fff;
    }

    .booking-time .wire-line + .wire-line {
        margin-top: 0.75rem;
    }

    .gallery-section {
        background: var(--forest-ivory);
    }

    .gallery-placeholder {
        min-height: 270px;
        border: 1px solid var(--forest-border);
        background:
            radial-gradient(ellipse at 70% 22%, rgba(255, 255, 255, 0.54), transparent 35%),
            linear-gradient(145deg, #e1e9df, #a9c0ad);
    }

    .map-placeholder {
        height: 100%;
        min-height: 350px;
        border: 1px solid var(--forest-border);
        background: #e9eee7;
    }

    .map-frame {
        display: block;
        width: 100%;
        height: 100%;
        min-height: 350px;
        border: 0;
    }

    .direction-copy {
        color: var(--forest-muted);
        line-height: 1.7;
    }

    .direction-copy h3 {
        margin-bottom: 0.75rem;
        color: var(--forest-deep);
        font-size: 1.5rem;
        font-weight: 600;
    }

    .direction-copy p:last-of-type {
        margin-bottom: 1rem;
    }

    .contact-section {
        color: var(--forest-deep);
        background: var(--forest-ivory);
    }

    .contact-section .wire-line {
        background: rgba(40, 96, 68, 0.3);
    }

    .site-footer {
        padding: 2rem 0;
        background: var(--forest-deep);
    }

    .site-footer .site-logo {
        filter: brightness(0) invert(1);
    }

    .footer-lines {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 1rem;
    }

    .footer-lines .wire-line {
        width: 3.5rem;
        background: rgba(255, 255, 255, 0.55);
    }

    .footer-rule {
        height: 1px;
        margin: 1rem 0;
        background: rgba(255, 255, 255, 0.22);
    }

    .site-footer .wire-muted {
        background: rgba(255, 255, 255, 0.4);
    }

    .mobile-booking-bar {
        display: none;
    }

    @media (max-width: 767.98px) {
        html {
            scroll-padding-top: 72px;
        }

        .hero {
            min-height: 100vh;
            min-height: 100svh;
            padding: 7rem 0 4rem;
        }

        .site-navbar {
            min-height: 86px;
        }

        .site-logo {
            width: 7rem;
        }

        .hero-overlay {
            background:
                linear-gradient(90deg, rgba(28, 56, 43, 0.76), rgba(28, 56, 43, 0.38)),
                linear-gradient(rgba(40, 96, 68, 0.2), rgba(28, 56, 43, 0.28));
        }

        .hero-scene {
            object-position: 45% center;
        }

        .section-pad {
            padding: 4rem 0;
        }

        .booking-inclusion-list-shared {
            grid-template-columns: 1fr;
        }

        .map-placeholder {
            min-height: 250px;
        }

        .map-frame {
            min-height: 250px;
        }

        .about-logo-panel {
            min-height: 250px;
        }

        .gallery-placeholder {
            min-height: 220px;
        }

        .mobile-booking-bar {
            position: fixed;
            z-index: 1020;
            right: 0;
            bottom: 0;
            left: 0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 1rem;
            padding: 0.75rem 1rem;
            border-top: 1px solid var(--forest-border);
            background: rgba(247, 246, 241, 0.97);
            box-shadow: 0 -4px 18px rgba(28, 56, 43, 0.1);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        html {
            scroll-behavior: auto;
        }
    }
</style>
