<?php

namespace App\Http\Controllers;

class AmenityController extends Controller
{
    public function show(string $slug)
    {
        $amenities = [
            
            // 1. A-FRAME HOUSES
            'a-frame-houses' => [
                'title' => 'A-FRAME HOUSES & MINI POOLS',
                'short_desc' => 'Stay overnight in an A-frame house with a private mini pool, suited for up to four guests. Perfect for couples and small families looking for a quiet mountain retreat.',
                'photos' => [
                    'assets/images/amenities-1.jpg',
                    'assets/images/amenities-2.jpg',
                    'assets/images/amenities-3.jpg',
                ],
                'details' => [
                    'Capacity' => 'Up to 4 Guests',
                    'Mini Pool' => 'Private & Exclusive',
                    'Refrigerator' => 'Personal Ref Included',
                    'Check-in' => '1:00 PM',
                    'Check-out' => '12:00 PM (Next day)',
                    'Categories' => 'Overnight Stay, A-Frame',
                ],
            ],

            // 2. CAMPING GROUNDS
            'camping-grounds' => [
                'title' => 'CAMPING GROUNDS',
                'short_desc' => 'Pitch your own tent and wake up to the cool mountain air and surrounding scenery. A true outdoor experience surrounded by pine trees and fresh air.',
                'photos' => [
                    'assets/images/amenities-2.jpg',
                    'assets/images/amenities-4.jpg',
                    'assets/images/amenities-5.jpg',
                ],
                'details' => [
                    'Capacity' => 'Bring Your Own Tent',
                    'Cooking Area' => 'Shared Stove & Utensils',
                    'Facilities' => 'Access to Comfort Rooms',
                    'Bonfire' => 'Shared Fire Pit',
                    'Wi-Fi' => 'Available in Common Areas',
                    'Categories' => 'Camping, Outdoor',
                ],
            ],

            // 3. COOL MOUNTAIN BREEZE
            'mountain-breeze' => [
                'title' => 'COOL MOUNTAIN BREEZE',
                'short_desc' => 'Enjoy the crisp air and misty mountain weather, especially in the evening and early morning. The cool climate makes it the perfect escape from the busy city heat.',
                'photos' => [
                    'assets/images/amenities-3.jpg',
                    'assets/images/amenities-6.jpg',
                    'assets/images/amenities-7.jpg',
                ],
                'details' => [
                    'Climate' => 'Cool & Crisp Year-round',
                    'Best Time' => 'Early Morning & Evening',
                    'Location' => 'Elevated Mountain Area',
                    'Experience' => 'Misty Mornings',
                    'Categories' => 'Nature, Relaxation',
                ],
            ],

            // 4. NATURE TRAILS
            'nature-trails' => [
                'title' => 'NATURE TRAILS',
                'short_desc' => 'Explore uphill and downhill trails across the resort\'s five-hectare property. Perfect for morning jogs, bird watching, or a quiet walk to clear your mind.',
                'photos' => [
                    'assets/images/amenities-4.jpg',
                    'assets/images/nature-2.jpg',
                    'assets/images/amenities-1.jpg',
                ],
                'details' => [
                    'Area' => '5 Hectares',
                    'Difficulty' => 'Beginner to Moderate',
                    'Best For' => 'Hiking & Photography',
                    'Guide' => 'Self-Guided (Maps available)',
                    'Categories' => 'Adventure, Hiking',
                ],
            ],

            // 5. CREEKSIDE WALKS
            'creekside-walks' => [
                'title' => 'CREEKSIDE WALKS',
                'short_desc' => 'Take a walk beside the creeks that flow around parts of the campsite. The gentle sound of flowing water adds a calming soundtrack to your stay.',
                'photos' => [
                    'assets/images/amenities-5.jpg',
                    'assets/images/amenities-6.jpg',
                    'assets/images/amenities-8.jpg',
                ],
                'details' => [
                    'Water Source' => 'Natural Mountain Creek',
                    'Location' => 'Surrounding the Campsite',
                    'Best For' => 'Relaxing & Meditating',
                    'Footwear' => 'Water-friendly shoes recommended',
                    'Categories' => 'Nature, Relaxation',
                ],
            ],

            // 6. MOUNTAIN & FOREST VIEWS
            'mountain-forest-views' => [
                'title' => 'MOUNTAIN & FOREST VIEWS',
                'short_desc' => 'Slow down and take in the forested slopes and mountain views around Sinuda. Every direction offers a breathtaking panorama of untouched nature.',
                'photos' => [
                    'assets/images/amenities-6.jpg',
                    'assets/images/secret-forest-hero.jpg',
                    'assets/images/amenities-9.jpg',
                ],
                'details' => [
                    'Scenery' => 'Forested Slopes & Mountains',
                    'Location' => 'Sinuda, Kitaotao, Bukidnon',
                    'Best Time' => 'Sunrise & Sunset',
                    'Vibe' => 'Peaceful & Secluded',
                    'Categories' => 'Scenic Views, Nature',
                ],
            ],

            // 7. WATERFALLS
            'waterfalls' => [
                'title' => 'WATERFALLS',
                'short_desc' => 'Discover two waterfalls on the property, a refreshing stop along your nature walk. The cold mountain water is perfect for a quick dip after a hike.',
                'photos' => [
                    'assets/images/nature-2.jpg',
                    'assets/images/amenities-10.jpg',
                    'assets/images/amenities-1.jpg',
                ],
                'details' => [
                    'Total Waterfalls' => '2 On-Property',
                    'Access' => 'Via Nature Trails',
                    'Water Flow' => 'Varies by Season',
                    'Best For' => 'Swimming & Photography',
                    'Categories' => 'Adventure, Nature',
                ],
            ],

            // 8. BONFIRE AREA
            'bonfire-area' => [
                'title' => 'BONFIRE AREA',
                'short_desc' => 'Gather around the fire pit and share a relaxed evening with family or friends. The crackling fire and cool mountain air create the perfect night.',
                'photos' => [
                    'assets/images/amenities-7.jpg',
                    'assets/images/amenities-8.jpg',
                    'assets/images/amenities-2.jpg',
                ],
                'details' => [
                    'Setup' => 'Shared Fire Pit',
                    'Best Time' => 'After Sunset',
                    'Wood/Firestarter' => 'Available on-site',
                    'Atmosphere' => 'Cozy & Communal',
                    'Categories' => 'Social, Evening Activity',
                ],
            ],

            // 9. NATIVE HUTS
            'native-huts' => [
                'title' => 'NATIVE HUTS',
                'short_desc' => 'Choose a small or big native hut for a simple overnight stay close to nature. A budget-friendly option that still gives you the full Secret Forest experience.',
                'photos' => [
                    'assets/images/smallhut-1.jpg',
                    'assets/images/amenities-9.jpg',
                    'assets/images/amenities-3.jpg',
                ],
                'details' => [
                    'Sizes' => 'Small & Big Huts',
                    'Price Range' => 'Budget-Friendly',
                    'Vibe' => 'Rustic & Close to Nature',
                    'Facilities' => 'Shared Comfort Rooms',
                    'Categories' => 'Overnight Stay, Native',
                ],
            ],

            // 10. ACTIVITY AREA
            'activity-area' => [
                'title' => 'ACTIVITY AREA',
                'short_desc' => 'Make use of the roofed activity area for group gatherings and outdoor activities. A flexible space for team-building, games, or just hanging out.',
                'photos' => [
                    'assets/images/amenities-8.jpg',
                    'assets/images/amenities-10.jpg',
                    'assets/images/amenities-4.jpg',
                ],
                'details' => [
                    'Setup' => 'Roofed & Open-Air',
                    'Best For' => 'Group Gatherings',
                    'Capacity' => 'Flexible for Teams',
                    'Inclusions' => 'Included with every stay',
                    'Categories' => 'Facilities, Group Activities',
                ],
            ],

            // 11. COOKING AREA
            'cooking-area' => [
                'title' => 'COOKING AREA',
                'short_desc' => 'Prepare your meals in the shared cooking area, with cooking utensils available for guests. A communal space to swap recipes and share stories.',
                'photos' => [
                    'assets/images/amenities-9.jpg',
                    'assets/images/amenities-1.jpg',
                    'assets/images/amenities-5.jpg',
                ],
                'details' => [
                    'Stove' => 'Provided',
                    'Utensils' => 'Provided',
                    'Dining Wares' => 'Provided',
                    'Dining Area' => 'Adjacent to Cooking Area',
                    'Categories' => 'Facilities, Self-Catering',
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
                'details' => [
                    'Swimming Pool' => 'Shared Access',
                    'Wi-Fi' => 'Free in Common Areas',
                    'Comfort Rooms' => 'Clean Shared CRs',
                    'Trekking' => 'Waterfall & River Access',
                    'Categories' => 'Facilities, Inclusions',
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