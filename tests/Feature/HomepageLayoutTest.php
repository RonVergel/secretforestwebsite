<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomepageLayoutTest extends TestCase
{
    public function test_homepage_includes_resort_photos_and_waze_directions(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('amenities-6.jpg')
            ->assertSee('nature-2.jpg')
            ->assertSee('smallhut-1.jpg')
            ->assertSee('7.5530081,125.2489481')
            ->assertSee('q=Secret+Forest+Campsite+Resort', false)
            ->assertSee('t=k', false)
            ->assertSee('https://waze.com/ul?q=Secret%20Forest%20Campsite%20Resort%2C%20Sitio%20Bacayan%2C%20Brgy.%20Sinuda%2C%20Kitaotao%2C%20Bukidnon&amp;ll=7.5530081%2C125.2489481&amp;navigate=yes', false)
            ->assertDontSee('google.com/maps/dir', false)
            ->assertSee('btn-curved-square', false)
            ->assertDontSee('rounded-pill', false)
            ->assertSee('<iframe', false);
    }

    public function test_homepage_shows_amenity_location_and_about_copy(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $this->assertSame(12, substr_count((string) $response->getContent(), '<use href="#amenity-icon-'));

        foreach ([
            'Make Room for the Outdoors',
            'A-Frame Houses & Mini Pools',
            'Camping Grounds',
            'Cool Mountain Breeze',
            'Nature Trails',
            'Creekside Walks',
            'Mountain & Forest Views',
            'Waterfalls',
            'Bonfire Area',
            'Native Huts',
            'Activity Area',
            'Cooking Area',
            'Shared Resort Facilities',
            'Sitio Bacayan, Brgy. Sinuda',
            'Use Waze for the final approach. Google Maps may show the wrong road to the resort.',
            'Navigate to Secret Forest Campsite Resort in Waze',
            'confirm the resort entrance coordinates',
            'About Secret Forest',
            'a peaceful place to step away from busy city life',
        ] as $text) {
            $response->assertSeeText($text);
        }
    }

    public function test_homepage_renders_accessible_amenity_photo_galleries(): void
    {
        $response = $this->get('/');
        $content = (string) $response->getContent();

        $response->assertOk()
            ->assertSee('id="amenityGallery"', false)
            ->assertSee('aria-label="Related amenity photos"', false)
            ->assertDontSee('id="amenityGalleryTitle"', false)
            ->assertSee('id="amenity-a-frame-houses-mini-pools"', false)
            ->assertSee('resort-ahouse-1.jpg')
            ->assertSee('resort-campsite-1.jpg')
            ->assertSee('resort-nature-1.jpg')
            ->assertSee('resort-amenities-5.jpg')
            ->assertSee('resort-amenities-6.jpg');

        $this->assertSame(12, substr_count($content, 'aria-controls="amenityGallery"'));
        $this->assertSame(12, substr_count($content, 'data-amenity-slug='));
        $this->assertSame(12, substr_count($content, 'class="amenity-photo-grid" data-amenity-photos='));
    }

    public function test_homepage_shows_section_navigation_and_resort_hero_copy(): void
    {
        $response = $this->get('/');
        $content = (string) $response->getContent();

        $response->assertOk()
            ->assertSeeText('Secret Forest Campsite Resort')
            ->assertSeeText('A cool mountain retreat in Sinuda, Bukidnon')
            ->assertSeeText('Home')
            ->assertSeeText('About Us')
            ->assertSeeText('Infinit Group')
            ->assertSeeText('Amenities')
            ->assertSeeText('Booking')
            ->assertDontSeeText('Book Now')
            ->assertSeeText('Explore Amenities')
            ->assertSee('href="'.url('/#about').'"', false)
            ->assertSee('href="'.url('/#amenities').'"', false)
            ->assertDontSee('/#booking"', false)
            ->assertDontSee('id="booking"', false)
            ->assertDontSee('mobile-booking-bar', false)
            ->assertSee('href="'.url('/#booking-inclusions').'"', false)
            ->assertDontSee('Image Gallery')
            ->assertDontSee('id="gallery"', false)
            ->assertDontSee('id="infinit-group"', false);

        foreach ([
            'https://www.infinitlms.com/',
            'https://www.infinitwebsolutions.com/',
            'https://secretforestph.com/pos/login',
        ] as $url) {
            $response->assertSee('href="'.$url.'"', false);
        }

        $navigationStart = strpos($content, '<ul class="navbar-nav');
        $navigationEnd = strpos($content, '</ul>', $navigationStart);
        $navigation = substr($content, $navigationStart, $navigationEnd - $navigationStart);
        $navigationItems = [
            'href="'.url('/#home').'"',
            'href="'.url('/#amenities').'"',
            'href="'.url('/#booking-inclusions').'"',
            'href="'.url('/#about').'"',
            'Infinit Group',
        ];
        $previousPosition = -1;

        foreach ($navigationItems as $item) {
            $itemPosition = strpos($navigation, $item);

            $this->assertNotFalse($itemPosition);
            $this->assertTrue($itemPosition > $previousPosition);
            $previousPosition = $itemPosition;
        }
    }

    public function test_homepage_carousel_starts_with_new_aerial_photo_and_includes_new_accommodation_photos(): void
    {
        $response = $this->get('/');
        $content = (string) $response->getContent();

        $response->assertOk()
            ->assertSee('assets/images/aerial-3.jpg')
            ->assertSee('assets/images/open-a-house/open-2.jpg')
            ->assertSee('assets/images/small-hut/small-hut-3.jpg');

        $carouselStart = strpos($content, '<div id="heroCarousel"');
        $carouselEnd = strpos($content, '<div class="hero-overlay"', $carouselStart);
        $carousel = substr($content, $carouselStart, $carouselEnd - $carouselStart);

        $aerialPhotoPosition = strpos($carousel, 'assets/images/aerial-3.jpg');
        $openAHousePhotoPosition = strpos($carousel, 'assets/images/open-a-house/open-2.jpg');
        $smallHutPhotoPosition = strpos($carousel, 'assets/images/small-hut/small-hut-3.jpg');

        $this->assertSame(6, substr_count($carousel, 'class="carousel-item'));
        $this->assertTrue($aerialPhotoPosition < $openAHousePhotoPosition && $openAHousePhotoPosition < $smallHutPhotoPosition);
    }

    public function test_homepage_places_text_free_amenity_cards_after_inclusions_and_removes_contact_strip(): void
    {
        $response = $this->get('/');
        $content = (string) $response->getContent();

        $response->assertOk()
            ->assertSee('id="amenity-booking"', false)
            ->assertSee('aria-label="Amenity booking wireframe"', false)
            ->assertDontSee('id="contact"', false)
            ->assertDontSee('Contact placeholder');

        $inclusionsPosition = strpos($content, 'id="booking-inclusions"');
        $bookingPosition = strpos($content, 'id="amenity-booking"');
        $staysPosition = strpos($content, 'id="stays"');
        $bookingSection = substr($content, $bookingPosition, $staysPosition - $bookingPosition);

        $this->assertTrue($inclusionsPosition < $bookingPosition && $bookingPosition < $staysPosition);
        $this->assertSame(12, substr_count($bookingSection, 'class="amenity-booking-card '));
        $this->assertStringNotContainsString('Plan your stay', $bookingSection);
        $this->assertStringNotContainsString('A-House', $bookingSection);
    }

    public function test_homepage_footer_shows_copyright_business_name_and_developer(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSeeText('Copyright '.now()->year.' Secret Forest Campsite Resort. All Rights Reserved.')
            ->assertSeeText("Secret Forest's official business name is")
            ->assertSeeText('Siang Mountain Resort.')
            ->assertSeeText('This site is developed and maintained by')
            ->assertSeeText('Infinit Solutions')
            ->assertSee('href="https://www.infinitwebsolutions.com/"', false);
    }

    public function test_homepage_shows_booking_inclusions_before_accommodation_rates(): void
    {
        $response = $this->get('/');
        $content = (string) $response->getContent();

        $response->assertOk()
            ->assertSeeText('Booking Inclusions')
            ->assertSeeText('Clean shared comfort rooms')
            ->assertSeeText('Cooking area with stove')
            ->assertSeeText('Waterfall and river trekking')
            ->assertSeeText('Free Wi-Fi')
            ->assertSeeText('A-house accommodations')
            ->assertSeeText('Exclusive mini pool')
            ->assertSeeText('Personal refrigerator')
            ->assertSeeText('1:00 PM')
            ->assertSeeText('12:00 PM the following day')
            ->assertSeeText('Accommodation & Rates')
            ->assertSeeText('A-House')
            ->assertSeeText('Small Native Hut')
            ->assertSeeText('Big Native Hut')
            ->assertSeeText('Tent Pitching')
            ->assertSeeText('Exclusive Resort Stay')
            ->assertSeeText('₱2,000.00')
            ->assertSeeText('₱2,500.00')
            ->assertSeeText('₱4,000.00')
            ->assertSeeText('₱5,000.00')
            ->assertSeeText('₱500.00')
            ->assertSeeText('+₱100.00')
            ->assertSeeText('₱10,000.00');

        $inclusionsPosition = strpos($content, 'id="booking-inclusions"');
        $staysPosition = strpos($content, 'id="stays"');

        $this->assertNotFalse($inclusionsPosition);
        $this->assertNotFalse($staysPosition);
        $this->assertTrue($inclusionsPosition < $staysPosition);
    }

    public function test_homepage_shows_booking_travel_and_guest_preparation_details(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSeeText('Reservations are required.')
            ->assertSeeText('Common Amenities')
            ->assertSeeText('Roads & Parking')
            ->assertSeeText('From Davao City')
            ->assertSeeText('Coming by public transport')
            ->assertSeeText('Road Conditions & Parking')
            ->assertSeeText('What to Bring')
            ->assertSeeText('Dining and cooking utensils')
            ->assertSeeText('What to Expect')
            ->assertSeeText('Cold spring water is available but is not recommended for drinking.')
            ->assertSee('resort-directions-map-1.jpg')
            ->assertSee('resort-directions-map-2.jpg')
            ->assertSee('resort-road-entrance.jpg')
            ->assertSee('resort-parking-area.jpg')
            ->assertSee('sketch-map.jpg');

        $content = (string) $response->getContent();
        $routeMapPosition = strpos($content, 'resort-directions-map-2.jpg');
        $sketchMapPosition = strpos($content, 'sketch-map.jpg');
        $parkingPhotoPosition = strpos($content, 'resort-parking-area.jpg');

        $this->assertTrue($routeMapPosition < $sketchMapPosition && $sketchMapPosition < $parkingPhotoPosition);
    }

    public function test_homepage_places_about_us_before_footer_after_all_amenities(): void
    {
        $response = $this->get('/');
        $content = (string) $response->getContent();

        $response->assertOk();
        $this->assertSame(12, substr_count($content, '<article class="amenity-card"'));

        $aboutPosition = strpos($content, '<section class="about-section section-pad" id="about"');
        $aboutEndPosition = strpos($content, '</section>', $aboutPosition);
        $footerPosition = strpos($content, '<footer class="site-footer">');

        $this->assertNotFalse($aboutPosition);
        $this->assertNotFalse($aboutEndPosition);
        $this->assertNotFalse($footerPosition);
        $aboutSectionContent = substr($content, $aboutPosition, $footerPosition - $aboutPosition);
        $this->assertNotFalse(strpos($aboutSectionContent, '<div class="about-location mt-5" id="directions"'));
        $this->assertSame(2, substr_count($aboutSectionContent, 'class="about-feature-icon"'));
        $aboutEndPosition += strlen('</section>');
        $this->assertSame('</main>', trim(substr($content, $aboutEndPosition, $footerPosition - $aboutEndPosition)));
    }
}
