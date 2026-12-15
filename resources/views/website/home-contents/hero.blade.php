<section class="hero" id="home" aria-label="Hero">
    <div id="heroCarousel" class="carousel slide carousel-fade hero-carousel" data-bs-ride="carousel" data-bs-interval="6000" data-bs-pause="hover" aria-roledescription="carousel" aria-label="Secret Forest campsite views">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Show aerial campsite view"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Show misty forest view"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Show open A-house"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Show forest canopy view"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4" aria-label="Show small native hut"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="5" aria-label="Show native huts"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active" role="group" aria-roledescription="slide" aria-label="1 of 6">
                <img class="hero-scene" src="{{ asset('assets/images/aerial-3.jpg') }}" alt="Aerial view of Secret Forest campsite, cabins, tents, and pools surrounded by forest">
            </div>
            <div class="carousel-item" role="group" aria-roledescription="slide" aria-label="2 of 6">
                <img class="hero-scene" src="{{ asset('assets/images/secret-forest-hero.jpg') }}" alt="Misty mountain forest surrounding Secret Forest campsite">
            </div>
            <div class="carousel-item" role="group" aria-roledescription="slide" aria-label="3 of 6">
                <img class="hero-scene" src="{{ asset('assets/images/open-a-house/open-2.jpg') }}" alt="Open A-house accommodation at Secret Forest resort">
            </div>
            <div class="carousel-item" role="group" aria-roledescription="slide" aria-label="4 of 6">
                <img class="hero-scene" src="{{ asset('assets/images/secret-forest-aerial.jpg') }}" alt="Aerial view of tents and cabins at Secret Forest campsite surrounded by forest">
            </div>
            <div class="carousel-item" role="group" aria-roledescription="slide" aria-label="5 of 6">
                <img class="hero-scene" src="{{ asset('assets/images/small-hut/small-hut-3.jpg') }}" alt="Small native hut at Secret Forest resort">
            </div>
            <div class="carousel-item" role="group" aria-roledescription="slide" aria-label="6 of 6">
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
