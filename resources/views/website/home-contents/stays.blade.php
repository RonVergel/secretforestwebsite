<section class="stays-section section-pad" id="stays" aria-label="Accommodation and rates">
    <div class="container">
        <div class="section-heading" aria-hidden="true">
            <div class="section-heading-lines">
                <span class="wire-line wire-green wire-line-large w-75"></span>
                <span class="wire-line wire-muted w-75"></span>
            </div>
        </div>
        <div class="row g-3">
            @foreach (range(1, 5) as $stay)
                <div class="col-12 col-md-6 col-xl-4">
                    <article class="stay-card" aria-hidden="true">
                        <div class="stay-card-lines">
                            <span class="wire-line wire-green w-75"></span>
                            <span class="wire-line wire-muted w-100"></span>
                            <span class="wire-line wire-muted w-75"></span>
                            <span class="stay-price-placeholder"></span>
                            <span class="wire-line wire-muted wire-line-thin w-75"></span>
                        </div>
                        <span class="action-placeholder" aria-hidden="true"></span>
                    </article>
                </div>
            @endforeach
        </div>

        <div class="booking-panel mt-4 p-4 p-lg-5" id="booking" aria-label="Reservation information">
            <div class="row g-4 align-items-center">
                <div class="col-12 col-lg-7" aria-hidden="true">
                    <div class="booking-panel-lines">
                        <span class="wire-line wire-green wire-line-medium w-75"></span>
                        <span class="wire-line wire-muted w-100"></span>
                        <span class="wire-line wire-muted w-75"></span>
                    </div>
                    <div class="booking-list-lines">
                        @foreach (range(1, 3) as $item)
                            <div class="booking-list-item"><span class="wire-line wire-muted w-75"></span></div>
                        @endforeach
                    </div>
                </div>
                <div class="col-12 col-lg-5">
                    <div class="row g-3">
                        <div class="col-6"><div class="booking-time" aria-hidden="true"><span class="wire-line wire-muted wire-line-thin w-50"></span><span class="wire-line wire-green w-75"></span></div></div>
                        <div class="col-6"><div class="booking-time" aria-hidden="true"><span class="wire-line wire-muted wire-line-thin w-50"></span><span class="wire-line wire-green w-75"></span></div></div>
                        <div class="col-12">
                            <a class="action-placeholder w-100" href="tel:+639109005555" aria-label="Contact placeholder"></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
