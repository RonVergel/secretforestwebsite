<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1c382b">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <style>
        :root {
            --forest-green: #286044;
            --forest-deep: #1c382b;
            --forest-ivory: #f7f6f1;
            --forest-sage: #e8eee8;
            --forest-amber: #d7a45a;
            --forest-border: #dce4dc;
            --forest-muted: #68756b;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 76px;
        }

        body {
            min-width: 320px;
            padding-top: 72px;
            color: var(--forest-deep);
            background: #fff;
        }

        .site-navbar {
            min-height: 72px;
            background: rgba(28, 56, 43, 0.97);
            box-shadow: 0 2px 16px rgba(20, 42, 32, 0.12);
        }

        .site-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
        }

        .brand-tree {
            position: relative;
            display: block;
            width: 1.8rem;
            height: 2rem;
        }

        .brand-tree::before {
            position: absolute;
            top: 0;
            left: 0.1rem;
            width: 1.6rem;
            height: 1.55rem;
            border-radius: 50% 50% 42% 42%;
            background: var(--forest-amber);
            clip-path: polygon(50% 0, 100% 48%, 77% 48%, 100% 77%, 64% 77%, 64% 100%, 36% 100%, 36% 77%, 0 77%, 23% 48%, 0 48%);
            content: "";
        }

        .brand-tree::after {
            position: absolute;
            right: 0.72rem;
            bottom: 0;
            width: 0.35rem;
            height: 0.65rem;
            background: #c28a43;
            content: "";
        }

        .wire-line {
            display: block;
            height: 0.55rem;
            border-radius: 2px;
            background: rgba(40, 96, 68, 0.2);
        }

        .wire-line-thin {
            height: 0.35rem;
        }

        .wire-line-large {
            height: 1.55rem;
        }

        .wire-line-xl {
            height: clamp(2rem, 4vw, 3.2rem);
        }

        .wire-light {
            background: rgba(255, 255, 255, 0.78);
        }

        .wire-light-muted {
            background: rgba(255, 255, 255, 0.38);
        }

        .wire-green {
            background: rgba(40, 96, 68, 0.35);
        }

        .wire-muted {
            background: rgba(104, 117, 107, 0.22);
        }

        .wire-amber {
            background: rgba(215, 164, 90, 0.72);
        }

        .eyebrow-placeholder {
            width: 5.5rem;
            height: 0.35rem;
            margin-bottom: 1rem;
            border-radius: 2px;
            background: var(--forest-amber);
        }

        .nav-placeholder {
            width: 3.25rem;
            height: 0.38rem;
            margin: 0.55rem 0.4rem;
            border-radius: 2px;
            background: rgba(255, 255, 255, 0.72);
        }

        .nav-cta-placeholder {
            display: inline-block;
            width: 7rem;
            height: 2.25rem;
            border-radius: 0.25rem;
            background: var(--forest-amber);
        }

        .hero {
            display: flex;
            min-height: calc(100vh - 72px);
            align-items: center;
            overflow: hidden;
            padding: 5rem 0;
            color: #fff;
            background:
                radial-gradient(ellipse at 82% 18%, rgba(114, 147, 112, 0.2), transparent 30%),
                linear-gradient(130deg, #1c382b, #286044 68%, #365e45);
        }

        .hero-content {
            max-width: 610px;
        }

        .hero-heading-placeholder {
            display: grid;
            gap: 0.65rem;
            max-width: 560px;
            margin-bottom: 1.3rem;
        }

        .hero-copy-placeholder {
            display: grid;
            gap: 0.55rem;
            max-width: 470px;
            margin-bottom: 1.75rem;
        }

        .action-placeholder {
            display: inline-block;
            width: 9.5rem;
            height: 3rem;
            border: 0;
            border-radius: 0.25rem;
            background: var(--forest-amber);
        }

        .action-placeholder-outline {
            border: 1px solid rgba(255, 255, 255, 0.65);
            background: rgba(255, 255, 255, 0.08);
        }

        .hero-scene {
            position: relative;
            min-height: 390px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 0;
            background:
                radial-gradient(ellipse at 70% 22%, rgba(255, 255, 255, 0.62), transparent 30%),
                linear-gradient(180deg, #dfe8df 0%, #a9c0ad 52%, #75977b 100%);
        }

        .hero-scene::before,
        .hero-scene::after {
            position: absolute;
            right: -5%;
            bottom: 0;
            left: -5%;
            height: 62%;
            background: rgba(40, 96, 68, 0.38);
            clip-path: polygon(0 75%, 22% 30%, 39% 63%, 59% 10%, 80% 60%, 100% 24%, 100% 100%, 0 100%);
            content: "";
        }

        .hero-scene::after {
            height: 38%;
            background: rgba(28, 56, 43, 0.55);
            clip-path: polygon(0 54%, 23% 16%, 45% 65%, 65% 24%, 82% 52%, 100% 20%, 100% 100%, 0 100%);
        }

        .section-pad {
            padding: 5.5rem 0;
        }

        .about-section {
            background: var(--forest-ivory);
        }

        .about-content-placeholder {
            display: grid;
            gap: 0.8rem;
            margin-bottom: 1.6rem;
        }

        .about-highlight {
            height: 100%;
            padding: 2rem;
            border: 1px solid var(--forest-border);
            border-radius: 0.75rem;
            background: #fff;
            box-shadow: 0 14px 36px rgba(28, 56, 43, 0.07);
        }

        .about-stat {
            padding: 1rem 0;
            border-bottom: 1px solid var(--forest-border);
        }

        .about-stat:last-child {
            border-bottom: 0;
        }

        .stat-lines {
            display: grid;
            gap: 0.5rem;
        }

        .amenities-section {
            background: #fff;
        }

        .section-heading {
            max-width: 700px;
            margin: 0 auto 2.5rem;
            text-align: center;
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
            padding: 1.4rem;
            border: 1px solid var(--forest-border);
            border-radius: 0.6rem;
            background: var(--forest-ivory);
        }

        .amenity-marker {
            width: 2.35rem;
            height: 2.35rem;
            margin-bottom: 1rem;
            border: 1px solid rgba(40, 96, 68, 0.2);
            border-radius: 50%;
            background: rgba(40, 96, 68, 0.1);
        }

        .amenity-card-lines {
            display: grid;
            gap: 0.6rem;
        }

        @media (min-width: 992px) {
            .amenities-container {
                max-width: none;
                padding-right: 2.5rem;
                padding-left: 2.5rem;
            }
        }

        .stays-section {
            background: var(--forest-sage);
        }

        .stay-card {
            display: flex;
            height: 100%;
            min-height: 320px;
            flex-direction: column;
            padding: 1.5rem;
            border: 1px solid var(--forest-border);
            border-radius: 0.65rem;
            background: #fff;
            box-shadow: 0 12px 30px rgba(28, 56, 43, 0.06);
        }

        .stay-card-lines {
            display: grid;
            gap: 0.85rem;
        }

        .stay-card .action-placeholder {
            width: 100%;
            height: 2.75rem;
            margin-top: auto;
        }

        .stay-tag-placeholder {
            width: 6rem;
            height: 0.45rem;
            margin-bottom: 0.15rem;
            border-radius: 2px;
            background: rgba(104, 117, 107, 0.22);
        }

        .price-placeholder {
            width: 62%;
            height: 1.15rem;
            background: rgba(40, 96, 68, 0.45);
        }

        .booking-notes {
            border: 1px solid var(--forest-border);
            border-radius: 0.75rem;
            background: var(--forest-ivory);
        }

        .booking-lines,
        .booking-list-lines {
            display: grid;
            gap: 0.75rem;
        }

        .booking-list-lines {
            margin-top: 1.25rem;
        }

        .booking-list-item {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .booking-list-item::before {
            width: 0.35rem;
            height: 0.35rem;
            flex: 0 0 auto;
            border-radius: 50%;
            background: var(--forest-green);
            content: "";
        }

        .time-card {
            height: 100%;
            min-height: 92px;
            padding: 1rem;
            border-radius: 0.45rem;
            background: #fff;
        }

        .time-card .wire-line + .wire-line {
            margin-top: 0.8rem;
        }

        .booking-bottom {
            padding-top: 1.5rem;
            border-top: 1px solid var(--forest-border);
        }

        .gallery-section {
            background: var(--forest-ivory);
        }

        .gallery-filters {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
        }

        .gallery-filter-placeholder {
            width: 4.5rem;
            height: 1.9rem;
            border: 1px solid var(--forest-border);
            border-radius: 2rem;
            background: #fff;
        }

        .gallery-placeholder {
            position: relative;
            min-height: 220px;
            overflow: hidden;
            border: 1px dashed rgba(40, 96, 68, 0.38);
            border-radius: 0;
            background:
                radial-gradient(ellipse at 72% 27%, rgba(255, 255, 255, 0.54), transparent 35%),
                linear-gradient(145deg, #e1e9df, #cddbcf);
        }

        .gallery-placeholder::before,
        .gallery-placeholder::after {
            position: absolute;
            right: -5%;
            bottom: 0;
            left: -5%;
            height: 62%;
            background: rgba(40, 96, 68, 0.2);
            clip-path: polygon(0 74%, 22% 30%, 39% 63%, 59% 10%, 80% 60%, 100% 24%, 100% 100%, 0 100%);
            content: "";
        }

        .gallery-placeholder::after {
            height: 38%;
            background: rgba(28, 56, 43, 0.28);
            clip-path: polygon(0 54%, 23% 16%, 45% 65%, 65% 24%, 82% 52%, 100% 20%, 100% 100%, 0 100%);
        }

        .directions-section {
            background: #fff;
        }

        .map-placeholder {
            position: relative;
            min-height: 340px;
            overflow: hidden;
            border: 1px solid var(--forest-border);
            border-radius: 0;
            background-color: #e9eee7;
            background-image:
                linear-gradient(32deg, transparent 47%, rgba(255, 255, 255, 0.9) 48%, rgba(255, 255, 255, 0.9) 50%, transparent 51%),
                linear-gradient(145deg, transparent 42%, rgba(40, 96, 68, 0.16) 43%, rgba(40, 96, 68, 0.16) 45%, transparent 46%),
                repeating-linear-gradient(0deg, transparent 0 43px, rgba(40, 96, 68, 0.08) 44px 45px),
                repeating-linear-gradient(90deg, transparent 0 43px, rgba(40, 96, 68, 0.08) 44px 45px);
        }

        .map-pin {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 3rem;
            height: 3rem;
            border: 5px solid rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            background: var(--forest-green);
            box-shadow: 0 6px 18px rgba(28, 56, 43, 0.25);
            transform: translate(-50%, -50%);
        }

        .map-pin::after {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0.45rem;
            height: 0.45rem;
            border-radius: 50%;
            background: #fff;
            content: "";
            transform: translate(-50%, -50%);
        }

        .direction-card {
            height: 100%;
            min-height: 160px;
            padding: 1.5rem;
            border: 1px solid var(--forest-border);
            border-radius: 0.55rem;
            background: var(--forest-ivory);
        }

        .direction-lines {
            display: grid;
            gap: 0.8rem;
        }

        .travel-note-placeholder {
            height: 5rem;
            padding: 1rem 1.2rem;
            border-radius: 0.2rem;
            background: var(--forest-ivory);
        }

        .travel-note-placeholder .wire-line + .wire-line {
            margin-top: 0.8rem;
        }

        .contact-section {
            color: #fff;
            background: var(--forest-deep);
        }

        .contact-section .wire-line {
            background: rgba(255, 255, 255, 0.25);
        }

        .contact-section .section-heading .eyebrow-placeholder {
            background: var(--forest-amber);
        }

        .contact-card {
            min-height: 120px;
            padding: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 0.55rem;
            background: rgba(255, 255, 255, 0.06);
        }

        .contact-card .wire-line + .wire-line {
            margin-top: 0.8rem;
        }

        .site-footer {
            padding: 2rem 0 3rem;
            background: #142a20;
        }

        .footer-lines {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: flex-end;
        }

        .footer-lines .wire-line {
            width: 3.5rem;
            background: rgba(255, 255, 255, 0.3);
        }

        .footer-rule {
            height: 1px;
            margin: 1rem 0;
            background: rgba(255, 255, 255, 0.25);
        }

        .mobile-booking-bar {
            display: none;
        }

        @media (max-width: 767.98px) {
            html {
                scroll-padding-top: 72px;
            }

            body {
                padding-bottom: 76px;
            }

            .hero {
                min-height: auto;
                padding: 4rem 0 3rem;
            }

            .hero-scene {
                min-height: 250px;
                margin-top: 0.5rem;
            }

            .section-pad {
                padding: 4rem 0;
            }

            .section-heading {
                margin-bottom: 2rem;
            }

            .map-placeholder {
                min-height: 240px;
            }

            .mobile-booking-bar {
                position: fixed;
                z-index: 1020;
                right: 0;
                bottom: 0;
                left: 0;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                padding: 0.75rem 1rem;
                border-top: 1px solid var(--forest-border);
                background: rgba(247, 246, 241, 0.97);
                box-shadow: 0 -4px 18px rgba(28, 56, 43, 0.1);
            }

            .mobile-booking-bar .wire-line {
                width: 7rem;
            }

            .mobile-booking-bar .action-placeholder {
                width: 6.5rem;
                height: 2.25rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark site-navbar fixed-top" aria-label="Main navigation">
            <div class="container">
                <a class="site-brand" href="#home" aria-label="Home">
                    <span class="brand-tree" aria-hidden="true"></span>
                    <span class="d-grid gap-2" aria-hidden="true">
                        <span class="wire-line wire-light" style="width: 7rem;"></span>
                        <span class="wire-line wire-light-muted wire-line-thin" style="width: 4.5rem;"></span>
                    </span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavigation" aria-controls="siteNavigation" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="siteNavigation">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 py-3 py-lg-0" aria-hidden="true">
                        <li class="nav-item"><span class="nav-placeholder"></span></li>
                        <li class="nav-item"><span class="nav-placeholder"></span></li>
                        <li class="nav-item"><span class="nav-placeholder"></span></li>
                        <li class="nav-item"><span class="nav-placeholder"></span></li>
                        <li class="nav-item"><span class="nav-placeholder"></span></li>
                        <li class="nav-item ms-lg-2"><span class="nav-cta-placeholder"></span></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero" id="home" aria-label="Hero">
            <div class="container">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-12 col-lg-6">
                        <div class="hero-content">
                            <div class="eyebrow-placeholder"></div>
                            <div class="hero-heading-placeholder">
                                <span class="wire-line wire-light wire-line-xl w-100"></span>
                                <span class="wire-line wire-light wire-line-xl w-75"></span>
                            </div>
                            <div class="hero-copy-placeholder">
                                <span class="wire-line wire-light-muted w-100"></span>
                                <span class="wire-line wire-light-muted w-90"></span>
                                <span class="wire-line wire-light-muted w-60"></span>
                            </div>
                            <div class="d-flex flex-wrap gap-3">
                                <a class="action-placeholder" href="#stays" aria-label="Explore"></a>
                                <a class="action-placeholder action-placeholder-outline" href="#directions" aria-label="Visit"></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="hero-scene" role="img" aria-label="Decorative mountain scene placeholder"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-section section-pad" id="about" aria-label="About">
            <div class="container">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-12 col-lg-7">
                        <div>
                            <div class="eyebrow-placeholder"></div>
                            <div class="about-content-placeholder">
                                <span class="wire-line wire-green wire-line-large w-100"></span>
                                <span class="wire-line wire-green wire-line-large w-75"></span>
                                <span class="wire-line wire-muted w-100"></span>
                                <span class="wire-line wire-muted w-90"></span>
                                <span class="wire-line wire-muted w-75"></span>
                                <span class="wire-line wire-muted w-90"></span>
                                <span class="wire-line wire-muted w-60"></span>
                            </div>
                            <a class="action-placeholder" href="#amenities" aria-label="Explore"></a>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div class="about-highlight" aria-hidden="true">
                            <div class="eyebrow-placeholder"></div>
                            <div class="about-stat">
                                <div class="stat-lines">
                                    <span class="wire-line wire-green w-50"></span>
                                    <span class="wire-line wire-muted wire-line-thin w-75"></span>
                                </div>
                            </div>
                            <div class="about-stat">
                                <div class="stat-lines">
                                    <span class="wire-line wire-green w-50"></span>
                                    <span class="wire-line wire-muted wire-line-thin w-75"></span>
                                </div>
                            </div>
                            <div class="about-stat">
                                <div class="stat-lines">
                                    <span class="wire-line wire-green w-50"></span>
                                    <span class="wire-line wire-muted wire-line-thin w-75"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="amenities-section section-pad" id="amenities" aria-label="Amenities">
            <div class="container amenities-container">
                <div class="section-heading" aria-hidden="true">
                    <div class="eyebrow-placeholder mx-auto"></div>
                    <div class="section-heading-lines">
                        <span class="wire-line wire-green wire-line-large w-75"></span>
                        <span class="wire-line wire-muted w-75"></span>
                        <span class="wire-line wire-muted w-50"></span>
                    </div>
                </div>
                <div class="row g-3">
                    @foreach (range(1, 11) as $amenity)
                        <div class="col-12 col-md-6 col-lg-4">
                            <article class="amenity-card" aria-hidden="true">
                                <div class="amenity-marker"></div>
                                <div class="amenity-card-lines">
                                    <span class="wire-line wire-green w-75"></span>
                                    <span class="wire-line wire-muted w-100"></span>
                                    <span class="wire-line wire-muted w-100"></span>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="stays-section section-pad" id="stays" aria-label="Stays and booking">
            <div class="container">
                <div class="section-heading" aria-hidden="true">
                    <div class="eyebrow-placeholder mx-auto"></div>
                    <div class="section-heading-lines">
                        <span class="wire-line wire-green wire-line-large w-75"></span>
                        <span class="wire-line wire-muted w-75"></span>
                        <span class="wire-line wire-muted w-50"></span>
                    </div>
                </div>
                <div class="row g-3">
                    @foreach (range(1, 5) as $stay)
                        <div class="col-12 col-md-6 col-xl-4">
                            <article class="stay-card" aria-hidden="true">
                                <div class="stay-card-lines">
                                    <span class="stay-tag-placeholder"></span>
                                    <span class="wire-line wire-green w-75"></span>
                                    <span class="wire-line wire-muted w-100"></span>
                                    <span class="wire-line wire-muted w-75"></span>
                                    <span class="wire-line price-placeholder"></span>
                                    <span class="wire-line wire-muted wire-line-thin w-90"></span>
                                </div>
                                <span class="action-placeholder mt-auto" aria-hidden="true"></span>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="booking-notes mt-4 p-4 p-lg-5" id="booking" aria-label="Booking details">
                    <div class="row g-4 align-items-start">
                        <div class="col-12 col-lg-7" aria-hidden="true">
                            <div class="eyebrow-placeholder"></div>
                            <div class="booking-lines">
                                <span class="wire-line wire-green w-75"></span>
                                <span class="wire-line wire-muted w-100"></span>
                                <span class="wire-line wire-muted w-100"></span>
                                <span class="wire-line wire-muted w-75"></span>
                            </div>
                            <div class="booking-list-lines">
                                @foreach (range(1, 3) as $item)
                                    <div class="booking-list-item"><span class="wire-line wire-muted w-90"></span></div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-12 col-lg-5">
                            <div class="row g-3">
                                <div class="col-6"><div class="time-card" aria-hidden="true"><span class="wire-line wire-muted wire-line-thin w-50"></span><span class="wire-line wire-green w-75"></span></div></div>
                                <div class="col-6"><div class="time-card" aria-hidden="true"><span class="wire-line wire-muted wire-line-thin w-50"></span><span class="wire-line wire-green w-75"></span></div></div>
                                <div class="col-12">
                                    <a class="action-placeholder w-100" href="tel:+639109005555" aria-label="Call"></a>
                                    <div class="wire-line wire-muted wire-line-thin mx-auto mt-3" style="width: 9rem;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 booking-bottom">
                            <div class="row g-4">
                                @foreach (range(1, 3) as $group)
                                    <div class="col-12 col-md-4" aria-hidden="true">
                                        <div class="booking-lines">
                                            <span class="wire-line wire-green w-75"></span>
                                            @foreach (range(1, 4) as $item)
                                                <div class="booking-list-item"><span class="wire-line wire-muted w-100"></span></div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="gallery-section section-pad" id="gallery" aria-label="Gallery">
            <div class="container">
                <div class="section-heading" aria-hidden="true">
                    <div class="eyebrow-placeholder mx-auto"></div>
                    <div class="section-heading-lines">
                        <span class="wire-line wire-green wire-line-large w-75"></span>
                        <span class="wire-line wire-muted w-75"></span>
                    </div>
                    <div class="gallery-filters">
                        @foreach (range(1, 5) as $filter)
                            <span class="gallery-filter-placeholder"></span>
                        @endforeach
                    </div>
                </div>
                <div class="row g-3">
                    @foreach (range(1, 6) as $photo)
                        <div class="col-12 col-sm-6 col-lg-4">
                            <div class="gallery-placeholder" role="img" aria-label="Decorative photo placeholder"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="directions-section section-pad" id="directions" aria-label="Directions">
            <div class="container">
                <div class="section-heading" aria-hidden="true">
                    <div class="eyebrow-placeholder mx-auto"></div>
                    <div class="section-heading-lines">
                        <span class="wire-line wire-green wire-line-large w-75"></span>
                        <span class="wire-line wire-muted w-75"></span>
                    </div>
                </div>
                <div class="row g-4 align-items-stretch">
                    <div class="col-12 col-lg-5">
                        <div class="map-placeholder h-100" role="img" aria-label="Decorative map placeholder"><span class="map-pin" aria-hidden="true"></span></div>
                    </div>
                    <div class="col-12 col-lg-7">
                        <div class="row g-3 h-100">
                            @foreach (range(1, 3) as $route)
                                <div class="{{ $route === 3 ? 'col-12' : 'col-12 col-md-6' }}" aria-hidden="true">
                                    <article class="direction-card">
                                        <div class="direction-lines">
                                            <span class="wire-line wire-green w-75"></span>
                                            <span class="wire-line wire-muted w-100"></span>
                                            <span class="wire-line wire-muted w-90"></span>
                                            <span class="wire-line wire-muted w-75"></span>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="travel-note-placeholder mt-4" aria-hidden="true">
                    <span class="wire-line wire-muted w-100"></span>
                    <span class="wire-line wire-muted w-75"></span>
                </div>
            </div>
        </section>

        <section class="contact-section section-pad" id="contact" aria-label="Contact">
            <div class="container">
                <div class="section-heading" aria-hidden="true">
                    <div class="eyebrow-placeholder mx-auto"></div>
                    <div class="section-heading-lines">
                        <span class="wire-line wire-light wire-line-large w-75"></span>
                        <span class="wire-line w-75"></span>
                    </div>
                </div>
                <div class="row g-3" aria-hidden="true">
                    @foreach (range(1, 3) as $contact)
                        <div class="col-12 col-md-4">
                            <div class="contact-card">
                                <span class="wire-line wire-amber wire-line-thin w-25"></span>
                                <span class="wire-line w-75 mt-3"></span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-4">
                    <a class="action-placeholder" href="tel:+639109005555" aria-label="Call"></a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container" aria-hidden="true">
            <div class="row align-items-center gy-3">
                <div class="col-12 col-md-6">
                    <span class="site-brand">
                        <span class="brand-tree"></span>
                        <span class="d-grid gap-2">
                            <span class="wire-line wire-light" style="width: 7rem;"></span>
                            <span class="wire-line wire-light-muted wire-line-thin" style="width: 4.5rem;"></span>
                        </span>
                    </span>
                </div>
                <div class="col-12 col-md-6">
                    <div class="footer-lines">
                        <span class="wire-line"></span>
                        <span class="wire-line"></span>
                        <span class="wire-line"></span>
                    </div>
                </div>
                <div class="col-12">
                    <div class="footer-rule"></div>
                    <span class="wire-line wire-light-muted wire-line-thin" style="width: 13rem;"></span>
                </div>
            </div>
        </div>
    </footer>

    <div class="mobile-booking-bar" aria-hidden="true">
        <span class="wire-line wire-green"></span>
        <a class="action-placeholder" href="tel:+639109005555" tabindex="-1"></a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>
