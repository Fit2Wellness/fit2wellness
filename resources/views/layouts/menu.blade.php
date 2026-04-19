<nav class="navbar navbar-expand-lg navbar-light p-0">

    <div class="navbar-toggler bg-secondary"></div>

    <!-- start menu area -->
    <ul class="navbar-nav me-auto" id="nav" style="display: none;">

        <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
            <a href="{{ route('home') }}">Home</a>
        </li>

        <li class="{{ request()->routeIs('about-us') ? 'active' : '' }}">
            <a href="{{ route('about-us') }}">About Us</a>
        </li>

        <!-- Services Dropdown -->
        <li class="{{ request()->routeIs([
            'our-services',
            'balance-body-mind',
            'personalized-nutrition',
            'fitness-performance',
            'healthy-daily-life',
            'support-motivation',
            'weight-loss-programs'
        ]) ? 'active' : '' }}">

            <a href="#!">Services</a>
            <ul>
                <li class="{{ request()->routeIs('our-services') ? 'active' : '' }}">
                    <a href="{{ route('our-services') }}">Our Services</a>
                </li>

                <li class="{{ request()->routeIs('balance-body-mind') ? 'active' : '' }}">
                    <a href="{{ route('balance-body-mind') }}">Balance Body & Mind</a>
                </li>

                <li class="{{ request()->routeIs('personalized-nutrition') ? 'active' : '' }}">
                    <a href="{{ route('personalized-nutrition') }}">Personalized Nutrition</a>
                </li>

                <li class="{{ request()->routeIs('fitness-performance') ? 'active' : '' }}">
                    <a href="{{ route('fitness-performance') }}">Fitness & Performance</a>
                </li>

                <li class="{{ request()->routeIs('healthy-daily-life') ? 'active' : '' }}">
                    <a href="{{ route('healthy-daily-life') }}">Healthy Daily Life</a>
                </li>

                <li class="{{ request()->routeIs('support-motivation') ? 'active' : '' }}">
                    <a href="{{ route('support-motivation') }}">Support & Motivation</a>
                </li>

                <li class="{{ request()->routeIs('weight-loss-programs') ? 'active' : '' }}">
                    <a href="{{ route('weight-loss-programs') }}">Weight Loss Programs</a>
                </li>
            </ul>
        </li>

        <li class="{{ request()->routeIs('our-portfolio') ? 'active' : '' }}">
            <a href="{{ route('our-portfolio') }}">Gallery</a>
        </li>

        <li class="{{ request()->routeIs('seminar-schedule') ? 'active' : '' }}">
            <a href="{{ route('seminar-schedule') }}">Seminar Schedule</a>
        </li>

        <li class="{{ request()->routeIs('meal-plans') ? 'active' : '' }}">
            <a href="{{ route('meal-plans') }}">Meal Plans</a>
        </li>

        <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
            <a href="{{ route('contact') }}">Contact</a>
        </li>

    </ul>
    <!-- end menu area -->

    <!-- start attribute navigation -->
    <div class="attr-nav align-items-lg-center ms-auto">
        <ul>
            <li class="d-none d-xl-inline-block">
                <a href="{{ route('appointment') }}"
                   class="butn white-hover sm {{ request()->routeIs('appointment') ? 'active' : '' }}">
                   Appointment
                </a>
            </li>
            <!--<li><a href="#!">Pages</a>
                                        <ul>
                                            <li><a href="about-us.html">About Us</a></li>
                                            <li><a href="our-history.html">Our History</a></li>
                                            <li><a href="meal-plans.html">Meal Plans</a></li>
                                            <li><a href="seminar-schedule.html">Seminar Schedule</a></li>
                                            <li><a href="success-story.html">Success Story</a></li>
                                            <li>
                                                <a href="#!">Our Team</a>
                                                <ul>
                                                    <li><a href="our-team.html">Our Team</a></li>
                                                    <li><a href="team-details.html">Team Details</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="appointment.html">Appointment</a></li>
                                            <li><a href="faq.html">FAQ</a></li>
                                            <li><a href="#!">Others</a>
                                                <ul>
                                                    <li><a href="coming-soon.html">Comingsoon</a></li>
                                                    <li><a href="404-page.html">404 Page</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>-->
									
                                    <!--<li><a href="#!">Portfolio</a>
                                        <ul>
                                            <li><a href="our-portfolio.html">Our Portfolio</a></li>
                                            <li><a href="portfolio-details.html">Portfolio Details</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#!">Blog</a>
                                        <ul>
                                            <li><a href="blog-grid.html">Blog Grid</a></li>
                                            <li><a href="blog-list.html">Blog List</a></li>
                                            <li><a href="blog-details.html">Blog Details</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#!">Elements</a>
                                        <ul class="row megamenu">
                                            <li class="col-lg-3 col-sm-12">
                                                <span class="mb-0 mb-lg-3 d-block py-2 p-lg-0 px-4 px-lg-0 text-uppercase sub-title font-weight-600 display-30">Elements 01</span>
                                                <ul>
                                                    <li><a href="accordion.html"><i class="fas fa-sliders-h me-2"></i>Accordion</a></li>
                                                    <li><a href="alerts.html"><i class="far fa-bell me-2"></i>Alerts</a></li>
                                                    <li><a href="blockquotes.html"><i class="fas fa-vector-square me-2"></i>Blockquotes</a></li>
                                                    <li><a href="buttons.html"><i class="fas fa-link me-2"></i>Buttons</a></li>
                                                    <li><a href="call-to-action.html"><i class="far fa-square me-2"></i>Call to Action</a></li>
                                                    <li><a href="carousel-slider.html"><i class="far fa-images me-2"></i>Carousel Slider</a></li>
                                                </ul>
                                            </li>
                                            <li class="col-lg-3 col-sm-12">
                                                <span class="mb-0 mb-lg-3 d-block py-2 p-lg-0 px-4 px-lg-0 text-uppercase sub-title font-weight-600 display-30">Elements 02</span>
                                                <ul>
                                                    <li><a href="count-down.html"><i class="far fa-flag me-2"></i>Count Down</a></li>
                                                    <li><a href="counter.html"><i class="fas fa-compress me-2"></i>Counters</a></li>
                                                    <li><a href="dropcaps.html"><i class="far fa-closed-captioning me-2"></i>Dropcaps</a></li>
                                                    <li><a href="forms.html"><i class="fab fa-wpforms me-2"></i>Forms</a></li>
                                                    <li><a href="font-icons.html"><i class="far fa-check-square me-2"></i>Font Icons</a></li>
                                                    <li><a href="google-map.html"><i class="fas fa-map-marker-alt me-2"></i>Google Map</a></li>
                                                </ul>
                                            </li>
                                            <li class="col-lg-3 col-sm-12">
                                                <span class="mb-0 mb-lg-3 d-block py-2 p-lg-0 px-4 px-lg-0 text-uppercase sub-title font-weight-600 display-30">Elements 03</span>
                                                <ul>
                                                    <li><a href="grid-system.html"><i class="fas fa-th me-2"></i>Grid System</a></li>
                                                    <li><a href="highlights.html"><i class="fas fa-highlighter me-2"></i>Highlights</a></li>
                                                    <li><a href="icon-with-text.html"><i class="fab fa-fonticons-fi me-2"></i>Icon With Text</a></li>
                                                    <li><a href="list-styles.html"><i class="fas fa-list-ul me-2"></i>List Styles</a></li>
                                                    <li><a href="media-object.html"><i class="fas fa-photo-video me-2"></i>Media Object</a></li>
                                                    <li><a href="modal.html"><i class="fas fa-expand me-2"></i>Modal</a></li>
                                                </ul>
                                            </li>
                                            <li class="col-lg-3 col-sm-12">
                                                <span class="mb-0 mb-lg-3 d-block py-2 p-lg-0 px-4 px-lg-0 text-uppercase sub-title font-weight-600 display-30">Elements 04</span>
                                                <ul>
                                                    <li><a href="pagination.html"><i class="far fa-caret-square-right me-2"></i>Pagination</a></li>
                                                    <li><a href="progress-bar.html"><i class="fas fa-tasks me-2"></i>Progress Bars</a></li>
                                                    <li><a href="tables.html"><i class="fas fa-table me-2"></i>Tables</a></li>
                                                    <li><a href="tabs.html"><i class="fas fa-sliders-h me-2"></i>Tabs</a></li>
                                                    <li><a href="typography.html"><i class="fas fa-text-height me-2"></i>Typography</a></li>
                                                    <li><a href="videos.html"><i class="fas fa-video me-2"></i>Videos</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>
                                    <li><a href="{{ route('success-story') }}">Testimonials</a></li>-->
                                        </ul>
                                    </div>
                                <!-- end attribute navigation -->
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </header>