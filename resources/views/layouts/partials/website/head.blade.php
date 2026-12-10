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

    .site-navbar .dropdown-toggle {
        border: 0;
        background: transparent;
    }

    .site-navbar .dropdown-toggle:active,
    .site-navbar .dropdown-toggle.show {
        color: var(--forest-green);
        background: transparent;
    }

    .site-navbar .dropdown-toggle:focus-visible {
        outline: 2px solid var(--forest-green);
        outline-offset: 3px;
    }

    .site-navbar .dropdown-menu {
        min-width: 14rem;
        padding: 0.5rem;
        border: 1px solid var(--forest-border);
        border-radius: 0.5rem;
        background: var(--forest-ivory);
        box-shadow: 0 0.75rem 1.75rem rgba(28, 56, 43, 0.16);
    }

    .site-navbar .dropdown-item {
        padding: 0.65rem 0.8rem;
        border-radius: 0.25rem;
        color: var(--forest-deep);
        font-weight: 500;
        transition: color 180ms ease, background-color 180ms ease;
    }

    .site-navbar .dropdown-item:hover,
    .site-navbar .dropdown-item:focus-visible {
        color: var(--forest-deep);
        background: var(--forest-sage);
    }

    .site-navbar .dropdown-item:active {
        color: #fff;
        background: var(--forest-green);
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

    .section-pad {
        padding: 5.5rem 0;
    }

    .about-section {
        background: var(--forest-ivory);
    }

    .map-placeholder {
        position: relative;
        overflow: hidden;
        border-radius: 0;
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
        display: flex;
        height: 100%;
        min-height: 168px;
        padding: 1.5rem;
        border: 1px solid var(--forest-border);
        border-radius: 0;
        background: var(--forest-ivory);
        text-align: center;
        transition: border-color 280ms ease, background-color 280ms ease;
    }

    .amenity-grid-item {
        scroll-margin-top: 6rem;
        transition:
            flex-basis 620ms cubic-bezier(0.22, 1, 0.36, 1),
            max-width 620ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .amenity-card-toggle {
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: center;
        width: 100%;
        padding: 0;
        border: 0;
        background: transparent;
        color: inherit;
        font: inherit;
        text-align: center;
        cursor: pointer;
    }

    .amenity-card-toggle:focus-visible {
        outline: 3px solid var(--forest-green);
        outline-offset: 4px;
    }

    .amenity-card:hover,
    .amenity-card:focus-within {
        border-color: var(--forest-green);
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

    .amenity-lines .amenity-card-title {
        display: block;
        margin: 0;
        color: var(--forest-deep);
        font-size: 1.1rem;
        font-weight: 600;
    }

    .amenity-lines .amenity-card-description {
        display: block;
        margin: 0;
        color: var(--forest-muted);
        line-height: 1.6;
    }

    .amenity-grid.is-expanded {
        align-items: start;
    }

    .amenity-grid.is-expanded .amenity-grid-item.is-selected {
        order: 0;
    }

    .amenity-grid.is-expanded .amenity-grid-item:not(.is-selected) {
        order: 2;
    }

    .amenity-grid.is-expanded .amenity-gallery-column {
        order: 1;
    }

    .amenity-grid.is-expanded .amenity-grid-item.is-selected .amenity-card {
        border-color: var(--forest-green);
        background: var(--forest-sage);
    }

    .amenity-gallery-column[hidden],
    .amenity-photo-grid[hidden] {
        display: none;
    }

    .amenity-gallery-column:not([hidden]) {
        animation: amenity-gallery-enter 560ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @keyframes amenity-gallery-enter {
        from {
            opacity: 0;
            transform: translateY(0.5rem);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .amenity-photo-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .amenity-photo {
        min-width: 0;
        margin: 0;
    }

    .amenity-photo img {
        display: block;
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
    }

    .amenity-photo figcaption {
        padding: 0.65rem 0;
        color: var(--forest-muted);
        font-size: 0.9rem;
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

    .amenity-booking-section {
        background: #fff;
    }

    .amenity-booking-heading {
        display: grid;
        justify-items: center;
        gap: 0.7rem;
        max-width: 42rem;
        margin: 0 auto 2.5rem;
    }

    .amenity-booking-heading-title,
    .amenity-booking-heading-copy {
        display: block;
        background: var(--forest-border);
    }

    .amenity-booking-heading-title {
        width: min(58%, 18rem);
        height: 1.4rem;
        background: rgba(40, 96, 68, 0.62);
    }

    .amenity-booking-heading-copy {
        width: min(100%, 34rem);
        height: 0.55rem;
    }

    .amenity-booking-heading-copy-short {
        width: min(70%, 24rem);
    }

    .amenity-booking-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }

    .amenity-booking-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--forest-border);
        background: #fff;
    }

    .amenity-booking-card-image {
        position: relative;
        overflow: hidden;
        aspect-ratio: 16 / 10;
        background: linear-gradient(145deg, #dbe7d4 0 36%, #9cb48e 37% 64%, #41674f 65%);
    }

    .amenity-booking-card-tone-2 .amenity-booking-card-image {
        background: linear-gradient(145deg, #e4e9d8 0 34%, #b6c69a 35% 63%, #597d61 64%);
    }

    .amenity-booking-card-tone-3 .amenity-booking-card-image {
        background: linear-gradient(145deg, #e4e8d8 0 34%, #83a28a 35% 63%, #365d49 64%);
    }

    .amenity-booking-card-tone-4 .amenity-booking-card-image {
        background: linear-gradient(145deg, #e7e8d4 0 33%, #a9ba8d 34% 62%, #466a50 63%);
    }

    .amenity-booking-card-image::before {
        position: absolute;
        right: -5%;
        bottom: -28%;
        left: -5%;
        height: 72%;
        background: rgba(28, 56, 43, 0.36);
        clip-path: polygon(0 66%, 22% 30%, 43% 55%, 68% 12%, 100% 65%, 100% 100%, 0 100%);
        content: "";
    }

    .amenity-booking-card-image::after {
        position: absolute;
        top: 12%;
        right: 12%;
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        background: rgba(215, 164, 90, 0.82);
        content: "";
    }

    .amenity-booking-card-body {
        padding: 1rem;
    }

    .amenity-booking-card-heading {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.85rem;
    }

    .amenity-booking-icon-wire {
        width: 2.25rem;
        height: 2.25rem;
        flex: 0 0 2.25rem;
        border: 1px solid var(--forest-border);
        background: var(--forest-sage);
    }

    .amenity-booking-card-copy {
        display: grid;
        flex: 1;
        gap: 0.45rem;
    }

    .amenity-booking-wire {
        display: block;
        height: 0.5rem;
        background: var(--forest-border);
    }

    .amenity-booking-wire-title {
        width: 68%;
        height: 0.8rem;
        background: rgba(40, 96, 68, 0.62);
    }

    .amenity-booking-wire-copy {
        width: 100%;
        background: rgba(104, 117, 107, 0.24);
    }

    .amenity-booking-wire-description {
        width: 88%;
        height: 0.42rem;
        margin-bottom: 0.4rem;
    }

    .amenity-booking-wire-description-short {
        width: 58%;
    }

    .amenity-booking-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-top: 0.9rem;
        padding-top: 0.85rem;
        border-top: 1px solid var(--forest-border);
    }

    .amenity-booking-wire-price {
        width: 28%;
        height: 0.6rem;
        background: rgba(215, 164, 90, 0.78);
    }

    .amenity-booking-wire-action {
        width: 6rem;
        height: 2rem;
        background: var(--forest-deep);
    }

    .stays-section {
        background: var(--forest-sage);
    }

    .booking-policy-note {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem 0.6rem;
        padding: 1rem 1.25rem;
        border: 1px solid var(--forest-border);
        border-left: 4px solid var(--forest-green);
        background: #fff;
        color: var(--forest-muted);
    }

    .booking-policy-note strong {
        color: var(--forest-deep);
    }

    .booking-rate-table-wrapper {
        border: 1px solid var(--forest-border);
        background: #fff;
    }

    .booking-rate-table {
        min-width: 850px;
        --bs-table-bg: #fff;
        --bs-table-border-color: var(--forest-border);
    }

    .booking-rate-table thead th {
        color: #fff;
        background: var(--forest-deep);
        font-size: 0.78rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .booking-rate-table tbody th {
        min-width: 10rem;
        color: var(--forest-deep);
        font-family: var(--forest-display-font);
        font-size: 1.05rem;
    }

    .booking-rate-table td {
        min-width: 11rem;
        color: var(--forest-muted);
        line-height: 1.5;
    }

    .booking-rate-features {
        display: grid;
        gap: 0.25rem;
        margin: 0;
        padding: 0;
        color: var(--forest-muted);
        font-size: 0.88rem;
        list-style: none;
    }

    .booking-rate-features li::before {
        margin-right: 0.45rem;
        color: var(--forest-green);
        content: "\2022";
    }

    .booking-rate-prices {
        display: grid;
        min-width: 12rem;
        gap: 0.45rem;
    }

    .booking-rate-prices div {
        display: flex;
        flex-direction: column;
        gap: 0.1rem;
    }

    .booking-rate-prices strong {
        color: var(--forest-green);
        font-size: 1rem;
    }

    .booking-rate-prices small {
        color: var(--forest-muted);
        font-size: 0.78rem;
    }

    .booking-info-card {
        height: 100%;
        padding: 1.5rem;
        border: 1px solid var(--forest-border);
        background: #fff;
    }

    .booking-info-card h3 {
        margin-bottom: 1rem;
        color: var(--forest-deep);
        font-family: var(--forest-display-font);
        font-size: 1.35rem;
        font-weight: 600;
    }

    .booking-info-card h4 {
        margin: 1.1rem 0 0.45rem;
        color: var(--forest-deep);
        font-size: 0.95rem;
        font-weight: 700;
    }

    .booking-info-card p {
        color: var(--forest-muted);
        line-height: 1.65;
    }

    .booking-info-list {
        display: grid;
        gap: 0.55rem;
        margin: 0 0 1rem;
        padding-left: 1.1rem;
        color: var(--forest-muted);
        line-height: 1.55;
    }

    .booking-info-list li::marker {
        color: var(--forest-green);
    }

    .booking-info-list-two-col {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.65rem 1.25rem;
    }

    .booking-road-note {
        color: var(--forest-deep) !important;
        font-weight: 600;
    }

    .waze-destination-note {
        color: var(--forest-muted);
        font-size: 0.85rem;
        line-height: 1.55;
    }

    .booking-contact-panel {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        padding: 1.5rem 1.75rem;
        border: 1px solid var(--forest-deep);
        background: var(--forest-deep);
        color: #fff;
        scroll-margin-top: 6rem;
    }

    .booking-contact-panel .booking-inclusion-label {
        color: var(--forest-amber);
    }

    .booking-contact-panel h3 {
        margin-bottom: 0.5rem;
        color: #fff;
        font-family: var(--forest-display-font);
        font-size: 1.5rem;
        font-weight: 600;
    }

    .booking-contact-panel p {
        color: rgba(255, 255, 255, 0.78);
    }

    .booking-contact-panel .btn {
        flex: 0 0 auto;
    }

    .booking-travel-section {
        scroll-margin-top: 6rem;
    }

    .booking-guide-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .booking-guide-figure {
        display: flex;
        min-width: 0;
        flex-direction: column;
        margin: 0;
        border: 1px solid var(--forest-border);
        background: #fff;
    }

    .booking-guide-figure img {
        display: block;
        width: 100%;
        height: auto;
        max-height: 230px;
        background: var(--forest-ivory);
        object-fit: contain;
    }

    .booking-guide-figure figcaption {
        padding: 0.8rem 1rem;
        color: var(--forest-muted);
        font-size: 0.85rem;
        line-height: 1.5;
    }

    .booking-guide-grid-parking .booking-guide-figure img {
        max-height: 200px;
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

    .site-footer {
        padding: 2.5rem 0;
        background: var(--forest-deep);
        color: rgba(255, 255, 255, 0.88);
    }

    .site-footer .site-logo {
        filter: brightness(0) invert(1);
    }

    .site-footer .site-brand {
        display: inline-block;
        margin-bottom: 1rem;
    }

    .footer-copyright {
        margin-bottom: 0.35rem;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .footer-business-name,
    .footer-credit {
        margin-bottom: 0.35rem;
        font-size: 0.85rem;
    }

    .footer-credit a {
        color: var(--forest-amber);
        text-decoration: none;
    }

    .footer-credit a:hover,
    .footer-credit a:focus-visible {
        color: #fff;
        text-decoration: underline;
    }

    .mobile-booking-bar {
        display: none;
    }

    @media (min-width: 768px) and (max-width: 991.98px) {
        .amenity-booking-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 768px) {
        .booking-inclusions-section {
            scroll-margin-top: 6rem;
        }

        .amenity-grid.is-expanded .amenity-grid-item.is-selected {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
        }

        .amenity-grid.is-expanded .amenity-gallery-column {
            flex: 0 0 66.666667%;
            max-width: 66.666667%;
        }
    }

    @media (max-width: 767.98px) {
        html {
            scroll-padding-top: 72px;
        }

        .amenity-grid-item {
            scroll-margin-top: 0;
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

        .amenity-photo-grid {
            grid-template-columns: 1fr;
        }

        .booking-info-list-two-col,
        .booking-guide-grid {
            grid-template-columns: 1fr;
        }

        .booking-contact-panel {
            align-items: stretch;
            flex-direction: column;
        }

        .booking-contact-panel .btn {
            width: 100%;
        }

        .amenity-booking-grid {
            grid-template-columns: 1fr;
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

        .amenity-card,
        .amenity-grid-item,
        .amenity-gallery-column:not([hidden]) {
            animation: none;
            transition: none;
        }
    }
</style>
