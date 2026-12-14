<header>
    <nav class="navbar navbar-expand-lg navbar-light site-navbar fixed-top" aria-label="Main navigation">
        <div class="container">
            <a class="site-brand" href="{{ url('/#home') }}" aria-label="Home">
                <img class="site-logo" src="{{ asset('assets/images/secret-forest-logo.png') }}" alt="Secret Forest Campsite Resort">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavigation" aria-controls="siteNavigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="siteNavigation">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 py-3 py-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/#home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/#amenities') }}">Amenities</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/#booking-inclusions') }}">Booking</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/#about') }}">About Us</a></li>
                    <li class="nav-item dropdown">
                        <button class="nav-link dropdown-toggle" id="infinitGroupDropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">Infinit Group</button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="infinitGroupDropdown">
                            <li><a class="dropdown-item" href="https://www.infinitlms.com/" target="_blank" rel="noopener noreferrer">Infinit LMS</a></li>
                            <li><a class="dropdown-item" href="https://www.infinitwebsolutions.com/" target="_blank" rel="noopener noreferrer">Infinit Web Solutions</a></li>
                            <li><a class="dropdown-item" href="https://secretforestph.com/pos/login" target="_blank" rel="noopener noreferrer">Infinit POS</a></li>
                        </ul>
                    </li>
                    <li class="nav-item ms-lg-2"><a class="btn nav-booking-button btn-curved-square px-4" href="#booking">Book Now</a></li>
                </ul>
            </div>
        </div>
    </nav>
