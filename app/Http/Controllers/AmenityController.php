<?php

namespace App\Http\Controllers;

class AmenityController extends Controller
{
    public function show(string $slug)
    {
        $amenities = [

            // 1. MINI A-HOUSE
            'mini-a-frame-house' => [
                'title' => 'MINI A-FRAME HOUSE', // Updated to match screenshot
                'short_desc' => 'A cozy A-frame retreat with a private mini pool, perfect for couples or small families seeking a quiet mountain getaway.',
                'photos' => [
                    'assets/images/mini-a-house/mini-a-house-cover.jpg',
                    'assets/images/mini-a-house/mini-1.jpg',
                    'assets/images/mini-a-house/mini-2.jpg',
                    'assets/images/mini-a-house/mini-3.jpg',
                    'assets/images/mini-a-house/mini-4.jpg',
                    'assets/images/mini-a-house/mini-5.jpg',
                    'assets/images/mini-a-house/mini-6.jpg',
                    'assets/images/mini-a-house/mini-7.jpg',
                    'assets/images/mini-a-house/mini-8.jpg',
                ],
                'inclusions' => [
                    'ACCOMMODATION INCLUSIONS' => [ // Updated to match screenshot
                        '2-4 Persons Capacity',
                        'Exclusive Mini Pool',
                        'Personal Refrigerator',
                        'Dinnerwares',
                        'Use of Stove for Cooking',
                        'Cooking Utensils',
                    ],
                    'COMMON/SHARED AMENITIES' => [ // Updated to match screenshot
                        'Common Kiddie Pool Area',
                        'Fire Pits',
                        'Kitchen Area',
                        'C.R. and Bath',
                    ],
                ],
            ],
                     // 2. OPEN A-HOUSE (Updated to match screenshot)
            'open-a-frame-house' => [
                'title' => 'DATU SISIMAN OPEN A-HOUSE', // Added Datu Sisiman to match screenshot
                'short_desc' => 'A spacious 2-floor A-frame with a private pool, built for large groups and family reunions surrounded by mountain views.',
                'photos' => [
                    'assets/images/open-a-house/open-a-house-cover.jpg',
                    'assets/images/open-a-house/open-1.jpg',
                    'assets/images/open-a-house/open-2.jpg',
                    'assets/images/open-a-house/open-3.jpg',
                    'assets/images/open-a-house/open-4.jpg',
                    'assets/images/open-a-house/open-5.jpg',
                    'assets/images/open-a-house/open-6.jpg',
                    'assets/images/open-a-house/open-7.jpg',
                    'assets/images/open-a-house/open-8.jpg',
                    'assets/images/open-a-house/open-9.jpg',
                    'assets/images/open-a-house/open-10.jpg',
                    'assets/images/open-a-house/open-11.jpg',
                ],
                'inclusions' => [
                    'ACCOMMODATION INCLUSIONS' => [ // Updated to match screenshot
                        '12 Persons Capacity (3 Floors)',
                        'Own C.R. and Bath',
                        'Dinnerwares',
                        'Use of Stove for Cooking',
                        'Cooking Utensils',
                        'Own Kitchen Area',
                        'Refrigerator',
                        'Overlooking Balcony/Indoor Tent Area',
                    ],
                    'COMMON/SHARED AMENITIES' => [ // Updated to match screenshot
                        'Common Kiddie Pool Area',
                        'Fire Pits',
                    ],
                ],
            ],

            // 3. SMALL HUT
            'small-hut' => [
                'title' => 'SMALL HUT',
                'short_desc' => 'A charming, budget-friendly native hut for a simple overnight stay, offering the full Secret Forest experience close to nature.',
                'photos' => [
                    'assets/images/small-hut/small-hut-cover.jpg',
                    'assets/images/small-hut/small-hut-1.jpg',
                    'assets/images/small-hut/small-hut-2.jpg',
                    'assets/images/small-hut/small-hut-3.jpg',
                    'assets/images/small-hut/small-hut-4.jpg',
                    'assets/images/small-hut/small-hut-5.jpg',
                    'assets/images/small-hut/small-hut-6.jpg',
                ],
                'inclusions' => [
                    'Accommodation' => [
                        '2-4 Persons Capacity',
                        'Overlooking Balcony',
                        'Dinnerwares',
                        'Use of Stove for Cooking',
                        'Cooking Utensils',
                    ],
                    'Common/Shared Amenities' => [
                        'Common Kiddie Pool Area',
                        'Fire Pits',
                        'Kitchen Area',
                        'C.R. and Bath',
                    ],
                ],
            ],
             'big-hut' => [
                'title' => 'BIG HUT',
                'short_desc' => 'A spacious two-room native hut with an overlooking balcony, ideal for families or groups wanting a rustic escape.',
                'photos' => [
                    'assets/images/big-hut/big-hut-cover.jpg',
                    'assets/images/big-hut/big-hut-1.jpg',
                    'assets/images/big-hut/big-hut-2.jpg',
                    'assets/images/big-hut/big-hut-3.jpg',
                    'assets/images/big-hut/big-hut-4.jpg',
                    'assets/images/big-hut/big-hut-5.jpg',
                ],
                  'inclusions' => [
                    'ACCOMMODATION INCLUSIONS' => [
                        '8 Persons Capacity',
                        '2 Rooms',
                        'Overlooking Balcony',
                        'Dinnerwares',
                        'Use of Stove for Cooking',
                        'Cooking Utensils',
                      ],
                    'COMMON/SHARED AMENITIES' => [
                        'Common Kiddie Pool Area',
                        'Fire Pits',
                        'Kitchen Area',
                        'C.R. and Bath',
                    ],
                ],
            ],
            // 10. ACTIVITY AREA
            'activity-area' => [
                'title' => 'ACTIVITY AREA',
                'short_desc' => 'Make use of the roofed activity area for group gatherings and outdoor activities. A flexible space for team-building, games, or just hanging out.',
                'photos' => [
                    'assets/images/shared-activity/shared-1.jpg',
                    'assets/images/shared-activity/shared-2.jpg',
                    'assets/images/shared-activity/shared-3.jpg',
                    'assets/images/shared-activity/shared-4.jpg',
                    'assets/images/shared-activity/shared-5.jpg',
                ],
                // Wrap the list inside 'inclusions'
                'inclusions' => [
                    'COMMON/SHARED AMENITIES' => [
                        'Common Kiddie Pool Area',
                        'Fire Pits',
                        'Kitchen Area',
                        'C.R. and Bath',
                    ],
                ],
            ],
            'camping-area' => [
                'title' => 'CAMPING AREA',
                'short_desc' => 'Pitch your own tent and sleep under the stars in our designated camping grounds. Enjoy the crisp mountain air, shared bonfire pits, and a true back-to-nature experience.',
                'photos' => [
                    'assets/images/camping-area/camping-1.jpg',
                    'assets/images/camping-area/camping-2.jpg',
                    'assets/images/camping-area/camping-3.jpg',
                    'assets/images/camping-area/camping-4.jpg',
                    'assets/images/camping-area/camping-5.jpg',
                ],

                'inclusions' => [
                    'ACCOMMODATION INCLUSIONS' => [
                        'Bring Your Own Tent',
                        'Designated Camping Pitch',
                        'Access to Common Bonfire Area',
                    ],
                    'COMMON/SHARED AMENITIES' => [
                        'Common Kiddie Pool Area',
                        'Fire Pits',
                        'Kitchen Area',
                        'C.R. and Bath',
                    ],
                ],
            ],

            // 4. COOL MOUNTAIN BREEZE
            'mountain-breeze' => [
                'title' => 'COOL MOUNTAIN BREEZE',
                'short_desc' => 'Enjoy the crisp air and misty mountain weather, especially in the evening and early morning. The cool climate makes it the perfect escape from the busy city heat.',
                'photos' => [
                    'assets/images/amenities-3.jpg',
                    'assets/images/amenities-6.jpg',
                    'assets/images/amenities-7.jpg',
                ],
            ],

            // 5. NATURE TRAILS
            'nature-trails' => [
                'title' => 'NATURE TRAILS',
                'short_desc' => 'Explore uphill and downhill trails across the resort\'s five-hectare property. Perfect for morning jogs, bird watching, or a quiet walk to clear your mind.',
                'photos' => [
                    'assets/images/amenities-4.jpg',
                    'assets/images/nature-2.jpg',
                    'assets/images/amenities-1.jpg',
                ],
            ],

            // 6. CREEKSIDE WALKS
            'creekside-walks' => [
                'title' => 'CREEKSIDE WALKS',
                'short_desc' => 'Take a walk beside the creeks that flow around parts of the campsite. The gentle sound of flowing water adds a calming soundtrack to your stay.',
                'photos' => [
                    'assets/images/amenities-5.jpg',
                    'assets/images/amenities-6.jpg',
                    'assets/images/amenities-8.jpg',
                ],
            ],

            // 7. MOUNTAIN & FOREST VIEWS
            'mountain-forest-views' => [
                'title' => 'MOUNTAIN & FOREST VIEWS',
                'short_desc' => 'Slow down and take in the forested slopes and mountain views around Sinuda. Every direction offers a breathtaking panorama of untouched nature.',
                'photos' => [
                    'assets/images/amenities-6.jpg',
                    'assets/images/secret-forest-hero.jpg',
                    'assets/images/amenities-9.jpg',
                ],
            ],

            // 8. WATERFALLS
            'waterfalls' => [
                'title' => 'WATERFALLS',
                'short_desc' => 'Discover two waterfalls on the property, a refreshing stop along your nature walk. The cold mountain water is perfect for a quick dip after a hike.',
                'photos' => [
                    'assets/images/nature-2.jpg',
                    'assets/images/amenities-10.jpg',
                    'assets/images/amenities-1.jpg',
                ],
            ],

            // 9. BONFIRE AREA
            'bonfire-area' => [
                'title' => 'BONFIRE AREA',
                'short_desc' => 'Gather around the fire pit and share a relaxed evening with family or friends. The crackling fire and cool mountain air create the perfect night.',
                'photos' => [
                    'assets/images/amenities-7.jpg',
                    'assets/images/amenities-8.jpg',
                    'assets/images/amenities-2.jpg',
                ],
            ],

            // 10. ACTIVITY AREA

            // 11. COOKING AREA
            'cooking-area' => [
                'title' => 'COOKING AREA',
                'short_desc' => 'Prepare your meals in the shared cooking area, with cooking utensils available for guests. A communal space to swap recipes and share stories.',
                'photos' => [
                    'assets/images/amenities-9.jpg',
                    'assets/images/amenities-1.jpg',
                    'assets/images/amenities-5.jpg',
                ],
            ],

            // 12. SHARED RESORT FACILITIES
            'shared-facilities' => [
                'title' => 'SHARED RESORT FACILITIES',
                'short_desc' => 'Enjoy shared pools, dining areas, Wi-Fi, and other facilities during your visit. Everything you need for a comfortable and connected stay.',
                'photos' => [
                    'assets/images/amenities-10.jpg',
                    'assets/images/amenities-6.jpg',
                    'assets/images/amenities-7.jpg',
                ],
            ],
        ];

        // Return a 404 error page if the slug doesn't exist in the array
        abort_unless(isset($amenities[$slug]), 404);

        // Return the view and pass the specific amenity data
        return view('amenities.show', [
            'slug' => $slug,
            'amenity' => $amenities[$slug],
        ]);
    }
}
