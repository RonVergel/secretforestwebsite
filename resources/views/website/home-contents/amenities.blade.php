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
        @php
            $amenities = [
                [
                    'title' => 'A-Frame Houses & Mini Pools',
                    'description' => 'Stay overnight in an A-frame house with a private mini pool, suited for up to four guests.',
                    'icon' => 'ahouse',
                    'slug' => 'a-frame-houses-mini-pools',
                    'photos' => [
                        ['file' => 'resort-ahouse-1.jpg', 'alt' => 'A-frame accommodation beside a private pool', 'caption' => 'A-frame house and mini pool'],
                        ['file' => 'amenities-6.jpg', 'alt' => 'Resort swimming pool overlooking forested hills', 'caption' => 'A pool with a mountain view'],
                    ],
                ],
                [
                    'title' => 'Camping Grounds',
                    'description' => 'Pitch your own tent and wake up to the cool mountain air and surrounding scenery.',
                    'icon' => 'tent',
                    'slug' => 'camping-grounds',
                    'photos' => [
                        ['file' => 'resort-campsite-1.jpg', 'alt' => 'Tents set up at the campsite among forested mountains', 'caption' => 'Campsite among the mountains'],
                        ['file' => 'resort-amenities-6.jpg', 'alt' => 'Tents set up in the resort camping grounds', 'caption' => 'Tents at the camping grounds'],
                    ],
                ],
                [
                    'title' => 'Cool Mountain Breeze',
                    'description' => 'Enjoy the crisp air and misty mountain weather, especially in the evening and early morning.',
                    'icon' => 'breeze',
                    'slug' => 'cool-mountain-breeze',
                    'photos' => [
                        ['file' => 'secret-forest-hero.jpg', 'alt' => 'Mountain campsite surrounded by forest', 'caption' => 'Mountain air at the campsite'],
                        ['file' => 'secret-forest-aerial.jpg', 'alt' => 'Forest canopy surrounding the resort', 'caption' => 'The resort among the forested hills'],
                    ],
                ],
                [
                    'title' => 'Nature Trails',
                    'description' => 'Explore uphill and downhill trails across the resort\'s five-hectare property.',
                    'icon' => 'trail',
                    'slug' => 'nature-trails',
                    'photos' => [
                        ['file' => 'resort-nature-1.jpg', 'alt' => 'Rocky nature trail beside a forest stream', 'caption' => 'A trail through the forest'],
                        ['file' => 'nature-2.jpg', 'alt' => 'Waterfall and stream among dense forest plants', 'caption' => 'A forest walk to the falls'],
                    ],
                ],
                [
                    'title' => 'Creekside Walks',
                    'description' => 'Take a walk beside the creeks that flow around parts of the campsite.',
                    'icon' => 'creek',
                    'slug' => 'creekside-walks',
                    'photos' => [
                        ['file' => 'resort-nature-1.jpg', 'alt' => 'Shallow creek flowing through the forest', 'caption' => 'A creek through the forest'],
                        ['file' => 'resort-nature-3.jpg', 'alt' => 'Visitor enjoying the clear creek', 'caption' => 'A quiet moment by the creek'],
                    ],
                ],
                [
                    'title' => 'Mountain & Forest Views',
                    'description' => 'Slow down and take in the forested slopes and mountain views around Sinuda.',
                    'icon' => 'mountain',
                    'slug' => 'mountain-forest-views',
                    'photos' => [
                        ['file' => 'secret-forest-aerial.jpg', 'alt' => 'Aerial view of the resort nestled in forest', 'caption' => 'The resort from above'],
                        ['file' => 'secret-forest-hero.jpg', 'alt' => 'Mountain scenery around the campsite', 'caption' => 'Forest and mountain scenery'],
                    ],
                ],
                [
                    'title' => 'Waterfalls',
                    'description' => 'Discover two waterfalls on the property, a refreshing stop along your nature walk.',
                    'icon' => 'waterfall',
                    'slug' => 'waterfalls',
                    'photos' => [
                        ['file' => 'nature-2.jpg', 'alt' => 'Waterfall flowing through the forest', 'caption' => 'A waterfall on the property'],
                        ['file' => 'resort-nature-1.jpg', 'alt' => 'Forest stream running over rocks', 'caption' => 'The stream below the falls'],
                    ],
                ],
                [
                    'title' => 'Bonfire Area',
                    'description' => 'Gather around the fire pit and share a relaxed evening with family or friends.',
                    'icon' => 'bonfire',
                    'slug' => 'bonfire-area',
                    'photos' => [
                        ['file' => 'resort-campsite-1.jpg', 'alt' => 'Campsite with tents and shared outdoor space', 'caption' => 'The campsite gathering area'],
                        ['file' => 'secret-forest-aerial.jpg', 'alt' => 'Open campsite clearing surrounded by forest', 'caption' => 'Open space at the campsite'],
                    ],
                ],
                [
                    'title' => 'Native Huts',
                    'description' => 'Choose a small or big native hut for a simple overnight stay close to nature.',
                    'icon' => 'hut',
                    'slug' => 'native-huts',
                    'photos' => [
                        ['file' => 'smallhut-1.jpg', 'alt' => 'Native huts with green roofs at the resort', 'caption' => 'Native huts among the hills'],
                        ['file' => 'resort-amenities-1.jpg', 'alt' => 'Resort huts and nearby shared facilities', 'caption' => 'Huts and shared facilities'],
                    ],
                ],
                [
                    'title' => 'Activity Area',
                    'description' => 'Make use of the roofed activity area for group gatherings and outdoor activities.',
                    'icon' => 'activity',
                    'slug' => 'activity-area',
                    'photos' => [
                        ['file' => 'resort-amenities-3.jpg', 'alt' => 'Covered resort area set up for guests', 'caption' => 'The covered activity area'],
                        ['file' => 'secret-forest-aerial.jpg', 'alt' => 'Aerial view of the resort grounds and shared spaces', 'caption' => 'Shared spaces around the resort'],
                    ],
                ],
                [
                    'title' => 'Cooking Area',
                    'description' => 'Prepare your meals in the shared cooking area, with cooking utensils available for guests.',
                    'icon' => 'cooking',
                    'slug' => 'cooking-area',
                    'photos' => [
                        ['file' => 'resort-amenities-5.jpg', 'alt' => 'Covered shared dining area with tables at the resort', 'caption' => 'Shared dining space'],
                        ['file' => 'smallhut-1.jpg', 'alt' => 'Outdoor tables beside native huts', 'caption' => 'Outdoor dining tables'],
                    ],
                ],
                [
                    'title' => 'Shared Resort Facilities',
                    'description' => 'Enjoy shared pools, dining areas, Wi-Fi, and other facilities during your visit.',
                    'icon' => 'facilities',
                    'slug' => 'shared-resort-facilities',
                    'photos' => [
                        ['file' => 'amenities-6.jpg', 'alt' => 'Resort swimming pool overlooking forested hills', 'caption' => 'Shared swimming pool'],
                        ['file' => 'resort-amenities-5.jpg', 'alt' => 'Covered shared dining area with tables at the resort', 'caption' => 'Dining and gathering area'],
                        ['file' => 'resort-amenities-1.jpg', 'alt' => 'Native huts and shared facilities at the resort', 'caption' => 'Huts and shared facilities'],
                    ],
                ],
            ];
        @endphp
        <div class="section-heading">
            <h2 class="section-title">Make Room for the Outdoors</h2>
            <p class="section-description">Enjoy mountain air, forest trails, and relaxing places to stay at Secret Forest Campsite Resort.</p>
        </div>
        <div class="row g-3 amenity-grid" id="amenityGrid">
            @foreach ($amenities as $index => $amenity)
                <div class="col-12 col-md-6 col-lg-4 amenity-grid-item" id="amenity-{{ $amenity['slug'] }}" data-amenity-card="{{ $index }}">
                    <article class="amenity-card">
                        <button class="amenity-card-toggle" type="button" aria-expanded="false" aria-controls="amenityGallery" aria-label="Show or hide photos for {{ $amenity['title'] }}" data-amenity-index="{{ $index }}" data-amenity-slug="{{ $amenity['slug'] }}">
                            <svg class="highlight-icon d-block" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <use href="#amenity-icon-{{ $amenity['icon'] }}"></use>
                            </svg>
                            <span class="amenity-lines">
                                <span class="amenity-card-title" role="heading" aria-level="3">{{ $amenity['title'] }}</span>
                                <span class="amenity-card-description">{{ $amenity['description'] }}</span>
                            </span>
                        </button>
                    </article>
                </div>
            @endforeach
            <div class="col-12 col-md-8 amenity-gallery-column" id="amenityGallery" role="region" hidden aria-label="Related amenity photos">
                @foreach ($amenities as $index => $amenity)
                    <div class="amenity-photo-grid" data-amenity-photos="{{ $index }}" hidden>
                        @foreach ($amenity['photos'] as $photo)
                            <figure class="amenity-photo">
                                <img src="{{ asset('assets/images/' . $photo['file']) }}" alt="{{ $photo['alt'] }}" loading="lazy">
                                <figcaption>{{ $photo['caption'] }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
