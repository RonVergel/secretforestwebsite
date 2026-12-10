<section class="amenity-booking-section section-pad" id="amenity-booking" aria-label="Amenity booking wireframe">
    <div class="container">
        <div class="amenity-booking-heading" aria-hidden="true">
            <span class="amenity-booking-heading-title"></span>
            <span class="amenity-booking-heading-copy"></span>
            <span class="amenity-booking-heading-copy amenity-booking-heading-copy-short"></span>
        </div>

        <div class="amenity-booking-grid" aria-hidden="true">
            @foreach (range(1, 12) as $card)
                <article class="amenity-booking-card amenity-booking-card-tone-{{ ($card - 1) % 4 + 1 }}">
                    <div class="amenity-booking-card-image">
                        <span class="amenity-booking-image-shape"></span>
                    </div>
                    <div class="amenity-booking-card-body">
                        <div class="amenity-booking-card-heading">
                            <span class="amenity-booking-icon-wire"></span>
                            <span class="amenity-booking-card-copy">
                                <span class="amenity-booking-wire amenity-booking-wire-title"></span>
                                <span class="amenity-booking-wire amenity-booking-wire-copy"></span>
                            </span>
                        </div>
                        <span class="amenity-booking-wire amenity-booking-wire-description"></span>
                        <span class="amenity-booking-wire amenity-booking-wire-description amenity-booking-wire-description-short"></span>
                        <div class="amenity-booking-card-footer">
                            <span class="amenity-booking-wire amenity-booking-wire-price"></span>
                            <span class="amenity-booking-wire amenity-booking-wire-action"></span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
