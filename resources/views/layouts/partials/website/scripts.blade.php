<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
<script>
    const siteNavigation = document.getElementById('siteNavigation');

    siteNavigation.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.matchMedia('(max-width: 991.98px)').matches) {
                bootstrap.Collapse.getOrCreateInstance(siteNavigation).hide();
            }
        });
    });

    const amenityGrid = document.getElementById('amenityGrid');
    const amenityGallery = document.getElementById('amenityGallery');

    if (amenityGrid && amenityGallery) {
        const amenityCards = Array.from(amenityGrid.querySelectorAll('[data-amenity-index]'));
        const amenityItems = Array.from(amenityGrid.querySelectorAll('.amenity-grid-item'));
        const photoGroups = amenityGallery.querySelectorAll('[data-amenity-photos]');
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const captureCardPositions = () => new Map(
            amenityItems.map((item) => {
                const position = item.getBoundingClientRect();

                return [item, {
                    left: position.left + window.scrollX,
                    top: position.top + window.scrollY,
                }];
            })
        );

        const animateCardPositions = (previousPositions) => {
            if (prefersReducedMotion || typeof Element.prototype.animate !== 'function') {
                return;
            }

            previousPositions.forEach((previousPosition, item) => {
                const position = item.getBoundingClientRect();
                const offsetX = previousPosition.left - position.left - window.scrollX;
                const offsetY = previousPosition.top - position.top - window.scrollY;

                if (Math.abs(offsetX) < 1 && Math.abs(offsetY) < 1) {
                    return;
                }

                item.animate(
                    [
                        { transform: `translate(${offsetX}px, ${offsetY}px)` },
                        { transform: 'translate(0, 0)' },
                    ],
                    { duration: 620, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }
                );
            });
        };

        const resetAmenitySelection = () => {
            amenityCards.forEach((card) => {
                card.setAttribute('aria-expanded', 'false');
                card.closest('.amenity-grid-item').classList.remove('is-selected');
            });
            photoGroups.forEach((photoGroup) => {
                photoGroup.hidden = true;
            });
            amenityGrid.classList.remove('is-expanded');
            amenityGallery.hidden = true;
        };

        const updateAmenityHash = (hash) => {
            if (window.location.hash !== hash) {
                window.history.pushState(null, '', hash);
            }
        };

        const selectAmenity = (card, updateUrl, scrollToCard) => {
            const previousPositions = captureCardPositions();
            const selectedIndex = card.dataset.amenityIndex;

            resetAmenitySelection();

            card.setAttribute('aria-expanded', 'true');
            card.closest('.amenity-grid-item').classList.add('is-selected');
            amenityGallery.querySelector(`[data-amenity-photos="${selectedIndex}"]`).hidden = false;
            amenityGallery.hidden = false;
            amenityGrid.classList.add('is-expanded');

            if (updateUrl) {
                updateAmenityHash(`#amenity-${card.dataset.amenitySlug}`);
            }

            if (scrollToCard) {
                card.closest('.amenity-grid-item').scrollIntoView({
                    behavior: prefersReducedMotion ? 'auto' : 'smooth',
                    block: 'start',
                });
            }

            animateCardPositions(previousPositions);
        };

        const closeAmenity = (updateUrl, scrollToCard) => {
            const selectedCard = amenityCards.find((card) => card.getAttribute('aria-expanded') === 'true');

            if (!selectedCard) {
                return;
            }

            const previousPositions = captureCardPositions();

            resetAmenitySelection();

            if (updateUrl) {
                updateAmenityHash('#amenities');
            }

            if (scrollToCard) {
                selectedCard.closest('.amenity-grid-item').scrollIntoView({
                    behavior: prefersReducedMotion ? 'auto' : 'smooth',
                    block: 'center',
                });
            }

            animateCardPositions(previousPositions);
        };

        const selectAmenityFromHash = () => {
            const linkedCard = amenityCards.find((card) => `#amenity-${card.dataset.amenitySlug}` === window.location.hash);

            if (linkedCard) {
                if (linkedCard.getAttribute('aria-expanded') !== 'true') {
                    selectAmenity(linkedCard, false, true);
                }

                return;
            }

            closeAmenity(false, false);
        };

        amenityCards.forEach((card) => {
            card.addEventListener('click', () => {
                if (card.getAttribute('aria-expanded') === 'true') {
                    closeAmenity(true, true);
                    return;
                }

                selectAmenity(card, true, true);
            });
        });

        window.addEventListener('popstate', selectAmenityFromHash);
        window.addEventListener('hashchange', selectAmenityFromHash);
        selectAmenityFromHash();
    }
</script>
