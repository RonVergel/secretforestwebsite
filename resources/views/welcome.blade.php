<!doctype html>
<html lang="en">
<head>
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
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light site-navbar fixed-top" aria-label="Main navigation">
            <div class="container">
                <a class="site-brand" href="#home" aria-label="Home">
                    <img class="site-logo" src="{{ asset('assets/images/secret-forest-logo.png') }}" alt="Secret Forest Campsite Resort">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavigation" aria-controls="siteNavigation" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="siteNavigation">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 py-3 py-lg-0">
                        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="#amenities">Amenities</a></li>
                        <li class="nav-item"><a class="nav-link" href="#booking">Booking</a></li>
                        <li class="nav-item"><a class="nav-link" href="#gallery">Image Gallery</a></li>
                        <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                        <li class="nav-item"><span class="nav-link disabled" aria-disabled="true">Infinit Group</span></li>
                        <li class="nav-item ms-lg-2"><a class="btn nav-booking-button btn-curved-square px-4" href="#booking">Book Now</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero" id="home" aria-label="Hero">
            <div id="heroCarousel" class="carousel slide carousel-fade hero-carousel" data-bs-ride="carousel" data-bs-interval="6000" data-bs-pause="hover" aria-roledescription="carousel" aria-label="Secret Forest campsite views">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Show forest view"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Show aerial campsite view"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Show pool view"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Show waterfall view"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4" aria-label="Show native hut view"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active" role="group" aria-roledescription="slide" aria-label="1 of 5">
                        <img class="hero-scene" src="{{ asset('assets/images/secret-forest-hero.jpg') }}" alt="Misty mountain forest surrounding Secret Forest campsite">
                    </div>
                    <div class="carousel-item" role="group" aria-roledescription="slide" aria-label="2 of 5">
                        <img class="hero-scene" src="{{ asset('assets/images/secret-forest-aerial.jpg') }}" alt="Aerial view of tents and cabins at Secret Forest campsite surrounded by forest">
                    </div>
                    <div class="carousel-item" role="group" aria-roledescription="slide" aria-label="3 of 5">
                        <img class="hero-scene" src="{{ asset('assets/images/amenities-6.jpg') }}" alt="Resort pool reflecting the mountain sunset">
                    </div>
                    <div class="carousel-item" role="group" aria-roledescription="slide" aria-label="4 of 5">
                        <img class="hero-scene" src="{{ asset('assets/images/nature-2.jpg') }}" alt="Waterfall flowing through the forest">
                    </div>
                    <div class="carousel-item" role="group" aria-roledescription="slide" aria-label="5 of 5">
                        <img class="hero-scene" src="{{ asset('assets/images/smallhut-1.jpg') }}" alt="Native huts on the Secret Forest mountain hillside">
                    </div>
                </div>
                <div class="hero-overlay" aria-hidden="true"></div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Previous slide">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Next slide">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            <div class="container">
                <div class="hero-content">
                    <h1>Secret Forest Campsite Resort</h1>
                    <p>A cool mountain retreat in Sinuda, Bukidnon, for overnight stays, camping, and time outdoors among the forest.</p>
                    <a class="btn btn-light btn-curved-square px-4 py-3 fw-semibold" href="#amenities">Explore Amenities</a>
                </div>
            </div>
        </section>

        <section class="amenities-section section-pad" id="amenities" aria-label="Amenities">
            <div class="container">
                <svg class="amenity-icon-definitions" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
                    <symbol id="amenity-icon-ahouse" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 11 9-8 9 8"></path>
                        <path d="M5 10v10h14V10M9 20v-6h6v6"></path>
                        <path d="M2 22h20"></path>
                    </symbol>
                    <symbol id="amenity-icon-tent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 20 9-16 9 16H3Z"></path>
                        <path d="M12 4v16m-3 0 3-6 3 6"></path>
                    </symbol>
                    <symbol id="amenity-icon-breeze" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 14a4 4 0 0 1 .8-7.9A6 6 0 0 1 17 8h1a3 3 0 0 1 0 6H5Z"></path>
                        <path d="M4 18h9m-11 3h7"></path>
                    </symbol>
                    <symbol id="amenity-icon-trail" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 22V4m0 1h12l-2 3 2 3H6"></path>
                        <path d="M6 15h9l-2 2 2 2H6"></path>
                    </symbol>
                    <symbol id="amenity-icon-creek" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7c3 0 3 3 6 3s3-3 6-3 3 3 6 3M3 14c3 0 3 3 6 3s3-3 6-3 3 3 6 3"></path>
                        <path d="M5 21h14"></path>
                    </symbol>
                    <symbol id="amenity-icon-mountain" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m2 20 7-12 5 8 3-5 5 9H2Z"></path>
                        <path d="m7 20 2-4 2 3m4 1 2-4 3 4"></path>
                    </symbol>
                    <symbol id="amenity-icon-waterfall" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18l-3 4H6L3 6Z"></path>
                        <path d="M8 11v7m4-7v10m4-10v7M5 21h14"></path>
                    </symbol>
                    <symbol id="amenity-icon-bonfire" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22c-4 0-7-2.8-7-6.5 0-2.8 1.8-4.3 4-6.5 0 2.5 1 3.2 2 4 0-4 2-6.3 4-8 0 4 4 6.7 4 10.5C19 19.5 16 22 12 22Z"></path>
                        <path d="M12 22c-1.5-1-2-2.2-2-3.5s1-2.2 2-3.5c1 1.3 2 2.2 2 3.5S13.5 21 12 22Z"></path>
                    </symbol>
                    <symbol id="amenity-icon-hut" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m2 11 10-7 10 7M4 10h16M6 10v11m12-11v11M3 21h18M9 21v-6h6v6"></path>
                        <path d="m5 7-2 3m6-5-2 5m6-6v6m4-5 2 5m2-3 2 3"></path>
                    </symbol>
                    <symbol id="amenity-icon-activity" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9h18L12 4 3 9Zm2 0v12m14-12v12M3 21h18"></path>
                        <path d="M9 21v-5h6v5"></path>
                    </symbol>
                    <symbol id="amenity-icon-cooking" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 10h16l-1 10H5L4 10Zm-1-3h18M9 7V4h6v3m-3-3V2"></path>
                    </symbol>
                    <symbol id="amenity-icon-facilities" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12h18l-2 7H5l-2-7Z"></path>
                        <path d="M6 12V6a3 3 0 0 1 6 0v6m0 0V4a3 3 0 0 1 6 0v2"></path>
                        <path d="M3 22c2 1 4-1 6 0s4-1 6 0 4-1 6 0"></path>
                    </symbol>
                </svg>
                <div class="section-heading">
                    <h2 class="section-title">Make Room for the Outdoors</h2>
                    <p class="section-description">Enjoy mountain air, forest trails, and relaxing places to stay at Secret Forest Campsite Resort.</p>
                </div>
                <div class="row g-3">
                    @foreach ([
                        ['A-Frame Houses & Mini Pools', 'Stay overnight in an A-frame house with a private mini pool, suited for up to four guests.', 'ahouse'],
                        ['Camping Grounds', 'Pitch your own tent and wake up to the cool mountain air and surrounding scenery.', 'tent'],
                        ['Cool Mountain Breeze', 'Enjoy the crisp air and misty mountain weather, especially in the evening and early morning.', 'breeze'],
                        ['Nature Trails', 'Explore uphill and downhill trails across the resort\'s five-hectare property.', 'trail'],
                        ['Creekside Walks', 'Take a walk beside the creeks that flow around parts of the campsite.', 'creek'],
                        ['Mountain & Forest Views', 'Slow down and take in the forested slopes and mountain views around Sinuda.', 'mountain'],
                        ['Waterfalls', 'Discover two waterfalls on the property, a refreshing stop along your nature walk.', 'waterfall'],
                        ['Bonfire Area', 'Gather around the fire pit and share a relaxed evening with family or friends.', 'bonfire'],
                        ['Native Huts', 'Choose a small or big native hut for a simple overnight stay close to nature.', 'hut'],
                        ['Activity Area', 'Make use of the roofed activity area for group gatherings and outdoor activities.', 'activity'],
                        ['Cooking Area', 'Prepare your meals in the shared cooking area, with cooking utensils available for guests.', 'cooking'],
                        ['Shared Resort Facilities', 'Enjoy shared pools, dining areas, Wi-Fi, and other facilities during your visit.', 'facilities'],
                    ] as [$title, $description, $icon])
                        <div class="col-12 col-md-6 col-lg-4">
                            <article class="amenity-card">
                                <svg class="highlight-icon d-block" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <use href="#amenity-icon-{{ $icon }}"></use>
                                </svg>
                                <div class="amenity-lines">
                                    <h3>{{ $title }}</h3>
                                    <p>{{ $description }}</p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="booking-inclusions-section section-pad" id="booking-inclusions" aria-label="Booking inclusions">
            <div class="container">
                <div class="section-heading">
                    <h2 class="section-title">Booking Inclusions</h2>
                    <p class="section-description">Enjoy shared resort amenities throughout your stay, with a few extra comforts in A-house accommodations.</p>
                </div>
                <div class="row g-3 g-lg-4 align-items-stretch">
                    <div class="col-12 col-lg-8">
                        <article class="booking-inclusion-card">
                            <span class="booking-inclusion-label">Included with every stay</span>
                            <h3>Shared resort amenities</h3>
                            <ul class="booking-inclusion-list booking-inclusion-list-shared">
                                <li>Clean shared comfort rooms</li>
                                <li>Cooking area with stove</li>
                                <li>Cooking utensils</li>
                                <li>Dining wares</li>
                                <li>Dining area</li>
                                <li>Open, roofed activity area</li>
                                <li>Swimming pool</li>
                                <li>Bonfire area</li>
                                <li>Waterfall and river trekking</li>
                                <li>Free Wi-Fi</li>
                            </ul>
                        </article>
                    </div>
                    <div class="col-12 col-lg-4">
                        <aside class="booking-inclusion-card booking-inclusion-card-feature">
                            <span class="booking-inclusion-label">A-house accommodations</span>
                            <h3>Extra comforts</h3>
                            <p>These are also included when you book an A-house:</p>
                            <ul class="booking-inclusion-list">
                                <li>Exclusive mini pool</li>
                                <li>Personal refrigerator</li>
                            </ul>
                        </aside>
                    </div>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-12 col-md-6">
                        <div class="booking-schedule-card">
                            <span>Check-in</span>
                            <strong>1:00 PM</strong>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="booking-schedule-card">
                            <span>Check-out</span>
                            <strong>12:00 PM the following day</strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="stays-section section-pad" id="stays" aria-label="Accommodation and rates">
            <div class="container">
                <div class="section-heading" aria-hidden="true">
                    <div class="section-heading-lines">
                        <span class="wire-line wire-green wire-line-large w-75"></span>
                        <span class="wire-line wire-muted w-75"></span>
                    </div>
                </div>
                <div class="row g-3">
                    @foreach (range(1, 5) as $stay)
                        <div class="col-12 col-md-6 col-xl-4">
                            <article class="stay-card" aria-hidden="true">
                                <div class="stay-card-lines">
                                    <span class="wire-line wire-green w-75"></span>
                                    <span class="wire-line wire-muted w-100"></span>
                                    <span class="wire-line wire-muted w-75"></span>
                                    <span class="stay-price-placeholder"></span>
                                    <span class="wire-line wire-muted wire-line-thin w-75"></span>
                                </div>
                                <span class="action-placeholder" aria-hidden="true"></span>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="booking-panel mt-4 p-4 p-lg-5" id="booking" aria-label="Reservation information">
                    <div class="row g-4 align-items-center">
                        <div class="col-12 col-lg-7" aria-hidden="true">
                            <div class="booking-panel-lines">
                                <span class="wire-line wire-green wire-line-medium w-75"></span>
                                <span class="wire-line wire-muted w-100"></span>
                                <span class="wire-line wire-muted w-75"></span>
                            </div>
                            <div class="booking-list-lines">
                                @foreach (range(1, 3) as $item)
                                    <div class="booking-list-item"><span class="wire-line wire-muted w-75"></span></div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-12 col-lg-5">
                            <div class="row g-3">
                                <div class="col-6"><div class="booking-time" aria-hidden="true"><span class="wire-line wire-muted wire-line-thin w-50"></span><span class="wire-line wire-green w-75"></span></div></div>
                                <div class="col-6"><div class="booking-time" aria-hidden="true"><span class="wire-line wire-muted wire-line-thin w-50"></span><span class="wire-line wire-green w-75"></span></div></div>
                                <div class="col-12">
                                    <a class="action-placeholder w-100" href="tel:+639109005555" aria-label="Contact placeholder"></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="gallery-section section-pad" id="gallery" aria-label="Gallery">
            <div class="container">
                <div class="section-heading" aria-hidden="true">
                    <div class="section-heading-lines">
                        <span class="wire-line wire-green wire-line-large w-75"></span>
                        <span class="wire-line wire-muted w-50"></span>
                    </div>
                </div>
                <div class="row g-3">
                    @foreach (range(1, 3) as $photo)
                        <div class="col-12 col-md-4">
                            <div class="gallery-placeholder" role="img" aria-label="Decorative resort photo placeholder"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="contact-section section-pad" id="contact" aria-label="Contact information">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-12 col-lg-8" aria-hidden="true">
                        <div class="wire-line wire-light wire-line-large w-75"></div>
                        <div class="wire-line wire-light-muted mt-3 w-75"></div>
                        <div class="wire-line wire-light-muted mt-2 w-50"></div>
                    </div>
                    <div class="col-12 col-lg-4 text-lg-end">
                        <a class="action-placeholder" href="tel:+639109005555" aria-label="Contact placeholder"></a>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-section section-pad" id="about" aria-label="About us">
            <div class="container">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-12 col-lg-6">
                        <div class="about-copy">
                            <h2>About Secret Forest</h2>
                            <p>Secret Forest is a mountain campsite in Sinuda, Kitaotao, Bukidnon - a peaceful place to step away from busy city life and enjoy the cool mountain air.</p>
                            <p>Stay overnight in an A-frame house or native hut, or bring a tent and spend time outdoors among the forest, trails, and mountain scenery.</p>
                        </div>
                        <div class="about-highlight">
                            <div class="highlight-item">
                                <svg class="about-feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 4C11 4 5 8.5 5 15a5 5 0 0 0 5 5c6.5 0 10-6 10-16Z"></path>
                                    <path d="M5 19c3-4 6.5-7 11-10"></path>
                                </svg>
                                <div class="highlight-lines">
                                    <h3>Space to slow down</h3>
                                    <p>Find a quieter pace surrounded by mountain air and forest scenery.</p>
                                </div>
                            </div>
                            <div class="highlight-item">
                                <svg class="about-feature-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m3 20 9-16 9 16H3Z"></path>
                                    <path d="M12 4v16m-4-7h8"></path>
                                </svg>
                                <div class="highlight-lines">
                                    <h3>Stay your way</h3>
                                    <p>Choose an overnight hut or house, or bring a tent for a camping stay.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="about-logo-panel">
                            <img class="site-logo" src="{{ asset('assets/images/secret-forest-logo.png') }}" alt="Secret Forest Campsite Resort logo">
                        </div>
                    </div>
                </div>
                <div class="about-location mt-5" id="directions" aria-label="Location and directions">
                    <div class="section-heading">
                        <h2 class="section-title">Find Secret Forest Campsite Resort</h2>
                        <p class="section-description">Satellite map and directions to Sitio Bacayan, Brgy. Sinuda, Kitaotao, Bukidnon.</p>
                    </div>
                    <div class="row g-4 align-items-stretch">
                        <div class="col-12 col-lg-6">
                            <div class="map-placeholder">
                                <iframe class="map-frame" src="https://maps.google.com/maps?q=Secret+Forest+Campsite+Resort&amp;ll=7.5530081,125.2489481&amp;t=k&amp;z=17&amp;output=embed" title="Satellite map of Secret Forest Campsite Resort" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="direction-copy h-100 d-flex flex-column justify-content-center p-3 p-lg-4">
                                <h3>Sitio Bacayan, Brgy. Sinuda</h3>
                                <p>Kitaotao, Bukidnon, Philippines</p>
                                <p>From Davao City, the resort is about 15-20 minutes beyond the Davao-Bukidnon checkpoint. Turn right onto the bypass road after Sinuda National High School.</p>
                                <p>Coming from Bukidnon, turn left before Sinuda National High School.</p>
                                <p><strong>Road note:</strong> The resort advises that Google Maps may show the wrong final access road. Follow the turn instructions above and call ahead if unsure.</p>
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <a class="btn btn-success btn-curved-square px-4" href="https://www.google.com/maps/dir/?api=1&amp;destination=7.5530081%2C125.2489481&amp;travelmode=driving" target="_blank" rel="noopener noreferrer">Get Directions in Google Maps</a>
                                    <a class="text-success" href="tel:+639109005555">Call +63 910 900 5555</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container" aria-hidden="true">
            <div class="row align-items-center gy-3">
                <div class="col-12 col-md-6">
                    <a class="site-brand" href="#home" aria-label="Home">
                        <img class="site-logo" src="{{ asset('assets/images/secret-forest-logo.png') }}" alt="Secret Forest Campsite Resort">
                    </a>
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
                    <span class="wire-line wire-muted wire-line-thin" style="width: 13rem;"></span>
                </div>
            </div>
        </div>
    </footer>

    <div class="mobile-booking-bar">
        <a class="btn nav-booking-button btn-curved-square px-4" href="#booking">Book Now</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    <script>
        const siteNavigation = document.getElementById('siteNavigation');

        siteNavigation.querySelectorAll('a[href^="#"]').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.matchMedia('(max-width: 991.98px)').matches) {
                    bootstrap.Collapse.getOrCreateInstance(siteNavigation).hide();
                }
            });
        });
    </script>
</body>
</html>
