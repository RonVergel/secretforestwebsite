@extends('layouts.website')

@section('title', $amenity['title'] . ' — Secret Forest Campsite Resort')

@section('content')
    <!-- Main page background: Clean White -->
    <section style="background: #ffffff; padding: 6rem 0; margin-top: 80px; min-height: 100vh;">
        <div class="container">

          <!-- Back Button -->
        <a href="{{ url('/#amenities') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; font-weight: 600; color: #ffffff; background: #1c382b; text-decoration: none; text-transform: uppercase; letter-spacing: 0.05em; padding: 0.75rem 1.5rem; border-radius: 4px; margin-bottom: 2.5rem; transition: background 0.2s ease, transform 0.2s ease;" onmouseover="this.style.background='#286044'; this.style.transform='translateX(-4px)'" onmouseout="this.style.background='#1c382b'; this.style.transform='translateX(0)'">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Back to Amenities
        </a>
            <div style="display: flex; flex-wrap: wrap; gap: 4rem; align-items: flex-start;">
                
                <!-- LEFT COLUMN: Image Slider -->
                <div style="flex: 1 1 600px; max-width: 100%;">
                    
                    <!-- The Slider Container (3:2 ratio like screenshot) -->
                    <div style="position: relative; width: 100%; padding-top: 66.66%; background: #f0f0f0; overflow: hidden;">
                        
                        @foreach($amenity['photos'] as $index => $photo)
                            <div class="amenity-slide" id="slide-{{ $index }}" style="position: absolute; inset: 0; opacity: {{ $index === 0 ? '1' : '0' }}; transition: opacity 0.4s ease; z-index: {{ $index === 0 ? '1' : '0' }};">
                                <img src="{{ asset($photo) }}" alt="{{ $amenity['title'] }} Image {{ $index + 1 }}" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; object-position: center;">
                            </div>
                        @endforeach

                        @if(count($amenity['photos']) > 1)
                            <button type="button" onclick="moveAmenitySlide(-1)" style="position: absolute; top: 50%; transform: translateY(-50%); left: 0; width: 2.5rem; height: 3.5rem; background: rgba(0,0,0,0.4); color: #fff; border: none; cursor: pointer; z-index: 10; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; transition: background 0.3s;" onmouseover="this.style.background='rgba(0,0,0,0.7)'" onmouseout="this.style.background='rgba(0,0,0,0.4)'">
                                &#10094;
                            </button>
                            
                            <button type="button" onclick="moveAmenitySlide(1)" style="position: absolute; top: 50%; transform: translateY(-50%); right: 0; width: 2.5rem; height: 3.5rem; background: rgba(0,0,0,0.4); color: #fff; border: none; cursor: pointer; z-index: 10; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; transition: background 0.3s;" onmouseover="this.style.background='rgba(0,0,0,0.7)'" onmouseout="this.style.background='rgba(0,0,0,0.4)'">
                                &#10095;
                            </button>
                        @endif
                    </div>

                </div>

                <!-- RIGHT COLUMN: Details & Metadata (NO CARD - Flat on page) -->
                <div style="flex: 1 1 350px; max-width: 100%; padding-top: 1rem;">
                    
                    <!-- Title -->
                    <h1 style="font-family: 'DM Sans', sans-serif; font-weight: 700; font-size: 2.2rem; color: #222; text-transform: uppercase; margin-bottom: 1.25rem; line-height: 1.2;">
                        {{ strtoupper($amenity['title']) }}
                    </h1>
                    
                    <!-- Description -->
                    <p style="font-size: 1rem; color: #666; line-height: 1.7; margin-bottom: 2.5rem;">
                        {{ $amenity['short_desc'] ?? $amenity['description'] ?? '' }}
                    </p>

                    <!-- Metadata List (Stacked vertically like screenshot) -->
                    <div style="display: flex; flex-direction: column; gap: 1.5rem; margin-bottom: 3rem;">
                        @foreach($amenity['details'] as $label => $value)
                            <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                                <span style="font-size: 0.95rem; font-weight: 700; color: #222; text-transform: capitalize;">{{ $label }}</span>
                                <span style="font-size: 0.85rem; color: #777;">{{ $value }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Slider Script -->
    <script>
        let currentAmenitySlide = 0;
        const totalAmenitySlides = {{ count($amenity['photos']) }};

        function moveAmenitySlide(direction) {
            const currentEl = document.getElementById('slide-' + currentAmenitySlide);
            if(currentEl) {
                currentEl.style.opacity = '0';
                currentEl.style.zIndex = '0';
            }

            currentAmenitySlide = (currentAmenitySlide + direction + totalAmenitySlides) % totalAmenitySlides;

            const nextEl = document.getElementById('slide-' + currentAmenitySlide);
            if(nextEl) {
                nextEl.style.opacity = '1';
                nextEl.style.zIndex = '1';
            }
        }
    </script>
@endsection