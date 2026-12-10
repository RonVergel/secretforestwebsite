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
