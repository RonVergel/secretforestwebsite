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
            --forest-sage: #e9ecd8;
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
            color: var(--forest-deep);
            background: #fff;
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

        .nav-placeholder {
            width: 3.25rem;
            height: 0.38rem;
            margin: 0.55rem 0.4rem;
            border-radius: 0;
            background: rgba(40, 96, 68, 0.58);
        }

        .nav-cta-placeholder {
            display: inline-block;
            width: 7rem;
            height: 2.25rem;
            border-radius: 0.25rem;
            background: var(--forest-deep);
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

        .hero-scene {
            position: absolute;
            inset: 0;
            overflow: hidden;
            background-image: url("{{ asset('assets/images/secret-forest-hero.jpg') }}");
            background-position: center 52%;
            background-size: cover;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(28, 56, 43, 0.78), rgba(28, 56, 43, 0.42) 48%, rgba(28, 56, 43, 0.12));
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 760px;
        }

        .hero-heading-placeholder {
            display: grid;
            gap: 0.8rem;
            margin-bottom: 1.5rem;
        }

        .hero-copy-placeholder {
            display: grid;
            max-width: 540px;
            gap: 0.55rem;
            margin-bottom: 2rem;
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

        .about-image-placeholder,
        .gallery-placeholder,
        .map-placeholder {
            position: relative;
            overflow: hidden;
            border-radius: 0;
        }

        .about-image-placeholder {
            min-height: 370px;
            background:
                radial-gradient(ellipse at 72% 24%, rgba(255, 255, 255, 0.54), transparent 34%),
                linear-gradient(145deg, #dfe8df, #a9c0ad 58%, #75977b);
        }

        .about-image-placeholder::before,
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

        .about-image-placeholder::after,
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

        .about-copy-placeholder {
            display: grid;
            gap: 0.8rem;
            margin: 1.5rem 0;
        }

        .about-highlight {
            height: 100%;
            padding: 1.75rem;
            border: 1px solid var(--forest-border);
            border-radius: 0;
            background: #fff;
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
            border: 1px solid rgba(40, 96, 68, 0.18);
            border-radius: 0;
            background: rgba(40, 96, 68, 0.1);
        }

        .highlight-lines {
            display: grid;
            flex: 1;
            gap: 0.55rem;
            padding-top: 0.2rem;
        }

        .experience-section {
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

        .experience-item {
            height: 100%;
            padding: 1.5rem;
            border: 1px solid var(--forest-border);
            border-radius: 0;
            background: var(--forest-ivory);
        }

        .experience-item .highlight-icon {
            margin-bottom: 1.25rem;
        }

        .experience-lines {
            display: grid;
            gap: 0.65rem;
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
            min-height: 350px;
            border: 1px solid var(--forest-border);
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
            border-radius: 0;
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
            border-radius: 0;
            background: #fff;
            content: "";
            transform: translate(-50%, -50%);
        }

        .direction-lines {
            display: grid;
            gap: 0.85rem;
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
                background: linear-gradient(90deg, rgba(28, 56, 43, 0.72), rgba(28, 56, 43, 0.36));
            }

            .hero-scene {
                background-position: 45% center;
            }

            .section-pad {
                padding: 4rem 0;
            }

            .about-image-placeholder,
            .map-placeholder {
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
        <nav class="navbar navbar-expand-lg navbar-light site-navbar fixed-top" aria-label="Main navigation">
            <div class="container">
                <a class="site-brand" href="#home" aria-label="Home">
                    <img class="site-logo" src="{{ asset('assets/images/secret-forest-logo.png') }}" alt="Secret Forest Campsite Resort">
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
                        <li class="nav-item ms-lg-2"><span class="nav-cta-placeholder"></span></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero" id="home" aria-label="Hero">
            <div class="hero-scene" role="img" aria-label="Secret Forest campsite beneath a misty mountain sky"></div>
            <div class="hero-overlay" aria-hidden="true"></div>
            <div class="container">
                <div class="hero-content" aria-hidden="true">
                    <div class="hero-heading-placeholder">
                        <span class="wire-line wire-light wire-line-title w-100"></span>
                        <span class="wire-line wire-light wire-line-title w-90"></span>
                    </div>
                    <div class="hero-copy-placeholder">
                        <span class="wire-line wire-light-muted w-100"></span>
                        <span class="wire-line wire-light-muted w-75"></span>
                    </div>
                    <a class="action-placeholder" href="#booking" aria-label="Booking action placeholder"></a>
                </div>
            </div>
        </section>

        <section class="about-section section-pad" id="about" aria-label="About the resort">
            <div class="container">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-12 col-lg-6">
                        <div class="about-image-placeholder" role="img" aria-label="Decorative resort image placeholder"></div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div aria-hidden="true">
                            <div class="wire-line wire-green wire-line-large w-100"></div>
                            <div class="wire-line wire-green wire-line-large w-75 mt-2"></div>
                            <div class="about-copy-placeholder">
                                <span class="wire-line wire-muted w-100"></span>
                                <span class="wire-line wire-muted w-100"></span>
                                <span class="wire-line wire-muted w-75"></span>
                            </div>
                        </div>
                        <div class="about-highlight">
                            <div class="highlight-item">
                                <span class="highlight-icon" aria-hidden="true"></span>
                                <div class="highlight-lines" aria-hidden="true">
                                    <span class="wire-line wire-green w-75"></span>
                                    <span class="wire-line wire-muted wire-line-thin w-100"></span>
                                </div>
                            </div>
                            <div class="highlight-item">
                                <span class="highlight-icon" aria-hidden="true"></span>
                                <div class="highlight-lines" aria-hidden="true">
                                    <span class="wire-line wire-green w-75"></span>
                                    <span class="wire-line wire-muted wire-line-thin w-100"></span>
                                </div>
                            </div>
                            <div class="highlight-item">
                                <span class="highlight-icon" aria-hidden="true"></span>
                                <div class="highlight-lines" aria-hidden="true">
                                    <span class="wire-line wire-green w-75"></span>
                                    <span class="wire-line wire-muted wire-line-thin w-100"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="experience-section section-pad" id="experiences" aria-label="Experiences and amenities">
            <div class="container">
                <div class="section-heading" aria-hidden="true">
                    <div class="section-heading-lines">
                        <span class="wire-line wire-green wire-line-large w-75"></span>
                        <span class="wire-line wire-muted w-75"></span>
                    </div>
                </div>
                <div class="row g-3">
                    @foreach (range(1, 3) as $experience)
                        <div class="col-12 col-md-4">
                            <article class="experience-item" aria-hidden="true">
                                <span class="highlight-icon d-block"></span>
                                <div class="experience-lines">
                                    <span class="wire-line wire-green w-75"></span>
                                    <span class="wire-line wire-muted w-100"></span>
                                    <span class="wire-line wire-muted w-75"></span>
                                </div>
                            </article>
                        </div>
                    @endforeach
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

        <section class="about-section section-pad" id="directions" aria-label="Location and directions">
            <div class="container">
                <div class="section-heading" aria-hidden="true">
                    <div class="section-heading-lines">
                        <span class="wire-line wire-green wire-line-large w-75"></span>
                        <span class="wire-line wire-muted w-50"></span>
                    </div>
                </div>
                <div class="row g-4 align-items-stretch">
                    <div class="col-12 col-lg-6">
                        <div class="map-placeholder h-100" role="img" aria-label="Decorative map placeholder"><span class="map-pin" aria-hidden="true"></span></div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="direction-lines h-100 justify-content-center p-3 p-lg-4" aria-hidden="true">
                            <span class="wire-line wire-green wire-line-medium w-75"></span>
                            <span class="wire-line wire-muted w-100"></span>
                            <span class="wire-line wire-muted w-100"></span>
                            <span class="wire-line wire-muted w-75"></span>
                            <span class="wire-line wire-green wire-line-medium w-50 mt-3"></span>
                            <span class="wire-line wire-muted w-100"></span>
                            <span class="wire-line wire-muted w-75"></span>
                        </div>
                    </div>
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

    <div class="mobile-booking-bar" aria-hidden="true">
        <span class="wire-line wire-green"></span>
        <a class="action-placeholder" href="tel:+639109005555" tabindex="-1"></a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>
