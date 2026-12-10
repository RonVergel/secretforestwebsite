<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomepageLayoutTest extends TestCase
{
    public function test_homepage_includes_resort_photos_and_google_map(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('amenities-6.jpg')
            ->assertSee('nature-2.jpg')
            ->assertSee('smallhut-1.jpg')
            ->assertSee('7.5530081,125.2489481')
            ->assertSee('q=Secret+Forest+Campsite+Resort', false)
            ->assertSee('t=k', false)
            ->assertSee('google.com/maps/dir/?api=1', false)
            ->assertSee('destination=7.5530081%2C125.2489481', false)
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
            'The resort advises that Google Maps may show the wrong final access road.',
            'Get Directions in Google Maps',
            'About Secret Forest',
            'a peaceful place to step away from busy city life',
        ] as $text) {
            $response->assertSeeText($text);
        }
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
            ->assertSeeText('Image Gallery')
            ->assertSeeText('Book Now')
            ->assertSeeText('Explore Amenities')
            ->assertSee('href="#about"', false)
            ->assertSee('href="#amenities"', false)
            ->assertSee('href="#booking"', false)
            ->assertSee('href="#gallery"', false)
            ->assertDontSee('id="infinit-group"', false);

        $navigationStart = strpos($content, '<ul class="navbar-nav');
        $navigationEnd = strpos($content, '</ul>', $navigationStart);
        $navigation = substr($content, $navigationStart, $navigationEnd - $navigationStart);
        $navigationItems = [
            'href="#home"',
            'href="#amenities"',
            'href="#booking"',
            'href="#gallery"',
            'href="#about"',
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
            ->assertSeeText('12:00 PM the following day');

        $inclusionsPosition = strpos($content, 'id="booking-inclusions"');
        $staysPosition = strpos($content, 'id="stays"');

        $this->assertNotFalse($inclusionsPosition);
        $this->assertNotFalse($staysPosition);
        $this->assertTrue($inclusionsPosition < $staysPosition);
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
