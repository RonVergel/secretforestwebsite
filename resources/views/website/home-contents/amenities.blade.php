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
                ['A-Frame Houses & Mini Pools', 'Stay overnight in an A-frame house with a private mini pool, suited for up to four guests.', 'ahouse', 'a-frame-houses'],
                ['Camping Grounds', 'Pitch your own tent and wake up to the cool mountain air and surrounding scenery.', 'tent', 'camping-grounds'],
                ['Cool Mountain Breeze', 'Enjoy the crisp air and misty mountain weather, especially in the evening and early morning.', 'breeze', 'mountain-breeze'],
                ['Nature Trails', 'Explore uphill and downhill trails across the resort\'s five-hectare property.', 'trail', 'nature-trails'],
                ['Creekside Walks', 'Take a walk beside the creeks that flow around parts of the campsite.', 'creek', 'creekside-walks'],
                ['Mountain & Forest Views', 'Slow down and take in the forested slopes and mountain views around Sinuda.', 'mountain', 'mountain-forest-views'],
                ['Waterfalls', 'Discover two waterfalls on the property, a refreshing stop along your nature walk.', 'waterfall', 'waterfalls'],
                ['Bonfire Area', 'Gather around the fire pit and share a relaxed evening with family or friends.', 'bonfire', 'bonfire-area'],
                ['Native Huts', 'Choose a small or big native hut for a simple overnight stay close to nature.', 'hut', 'native-huts'],
                ['Activity Area', 'Make use of the roofed activity area for group gatherings and outdoor activities.', 'activity', 'activity-area'],
                ['Cooking Area', 'Prepare your meals in the shared cooking area, with cooking utensils available for guests.', 'cooking', 'cooking-area'],
                ['Shared Resort Facilities', 'Enjoy shared pools, dining areas, Wi-Fi, and other facilities during your visit.', 'facilities', 'shared-facilities'],
            ] as [$title, $description, $icon, $slug])
                <div class="col-12 col-md-6 col-lg-4">
                    <a class="amenity-card" href="{{ route('amenities.show', $slug) }}" aria-label="View details about {{ $title }}">
                        <svg class="highlight-icon d-block" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <use href="#amenity-icon-{{ $icon }}"></use>
                        </svg>
                        <div class="amenity-lines">
                            <h3>{{ $title }}</h3>
                            <p>{{ $description }}</p>
                        </div>
                        <span class="amenity-card-link">
                            View details
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"></path>
                                <path d="m13 6 6 6-6 6"></path>
                            </svg>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .amenities-section .amenity-card {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 168px;
        padding: 1.5rem;
        border: 1px solid var(--forest-border);
        border-radius: 0;
        background: var(--forest-ivory);
        color: inherit;
        text-align: center;
        text-decoration: none;
        transition: transform 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease, border-color 0.25s ease;
        will-change: transform;
        outline: none;
    }

    .amenities-section .amenity-card:hover,
    .amenities-section .amenity-card:focus-visible {
        background: #ffffff;
        border-color: var(--forest-green);
        box-shadow: 0 10px 24px rgba(28, 56, 43, 0.14);
        transform: translateY(-3px);
        color: inherit;
        text-decoration: none;
    }

    .amenities-section .amenity-card:focus-visible {
        outline: 2px solid var(--forest-green);
        outline-offset: 3px;
    }

    .amenities-section .amenity-card .highlight-icon {
        margin-right: auto;
        margin-left: auto;
        margin-bottom: 1.25rem;
        transition: background-color 0.25s ease, color 0.25s ease, transform 0.25s ease;
    }

    .amenities-section .amenity-card:hover .highlight-icon,
    .amenities-section .amenity-card:focus-visible .highlight-icon {
        background: var(--forest-green);
        color: #fff;
        transform: scale(1.05);
    }

    .amenities-section .amenity-lines {
        display: grid;
        gap: 0.65rem;
    }

    .amenities-section .amenity-lines h3 {
        margin: 0;
        color: var(--forest-deep);
        font-family: var(--forest-display-font);
        font-size: 1.1rem;
        font-weight: 600;
        transition: color 0.25s ease;
    }

    .amenities-section .amenity-lines p {
        margin: 0;
        color: var(--forest-muted);
        line-height: 1.6;
    }

    .amenities-section .amenity-card:hover .amenity-lines h3,
    .amenities-section .amenity-card:focus-visible .amenity-lines h3 {
        color: var(--forest-green);
    }

    /* "View details" affordance that appears on hover/focus */
    .amenities-section .amenity-card-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        margin-top: auto;
        padding-top: 1rem;
        color: var(--forest-green);
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        opacity: 0;
        transform: translateY(6px);
        transition: opacity 0.25s ease, transform 0.25s ease;
    }

    .amenities-section .amenity-card:hover .amenity-card-link,
    .amenities-section .amenity-card:focus-visible .amenity-card-link {
        opacity: 1;
        transform: translateY(0);
    }

    .amenities-section .amenity-card-link svg {
        transition: transform 0.25s ease;
    }

    .amenities-section .amenity-card:hover .amenity-card-link svg,
    .amenities-section .amenity-card:focus-visible .amenity-card-link svg {
        transform: translateX(3px);
    }

    /* On touch devices (no hover), always show the link hint */
    @media (hover: none) {
        .amenities-section .amenity-card-link {
            opacity: 1;
            transform: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .amenities-section .amenity-card,
        .amenities-section .amenity-card .highlight-icon,
        .amenities-section .amenity-card-link,
        .amenities-section .amenity-card-link svg {
            transition: none;
        }
        .amenities-section .amenity-card:hover,
        .amenities-section .amenity-card:focus-visible {
            transform: none;
        }
    }
</style>