<section class="gallery-section section-pad" id="gallery" aria-label="Gallery">
    <div class="container">
        <div class="section-heading" aria-hidden="true">
            <div class="section-heading-lines">
                <span class="wire-line wire-green wire-line-large w-75"></span>
                <span class="wire-line wire-muted w-50"></span>
            </div>
        </div>
        <div class="row g-3">
            @foreach (range(1, 3) as $photo)
                <div class="col-12 col-md-4">
                    <div class="gallery-placeholder" role="img" aria-label="Decorative resort photo placeholder"></div>
                </div>
            @endforeach
        </div>
    </div>
</section>
