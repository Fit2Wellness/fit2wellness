@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Fitness & Performance</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('fitness-performance') }}">Fitness & Performance</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
        <!-- FITNESS & PERFORMANCE
        ================================================== -->
        <section>
            <div class="container">
                <div class="row">
                    <!-- service right -->
                    <div class="col-lg-8 mb-2-9 mb-lg-0">
                        <div>
                            <img class="mb-2-2 border-radius-10" src="public/img/services/service-detail-03.jpg" alt="Fitness training">
                            <h3 class="mb-3">Fitness & Performance</h3>
                            <p class="w-95">
                                Fitness and performance are about creating a strong, resilient body that can handle daily demands and reach higher goals. Our programs blend strength, mobility, endurance, and recovery to help clients move better, feel stronger, and maintain long-term health.
                            </p>
                            <p class="w-95">
                                We use a balanced approach that combines exercise, nutrition, and lifestyle coaching. With targeted training plans and consistent support, you can improve energy, reduce injury risk, and build a sustainable routine that supports both physical and mental wellbeing.
                            </p>
                                <blockquote class="fitness-blockquote border-radius-10 text-center mb-5">
                                    <p class="title-font">"The right fitness plan empowers you to perform your best every day and feel confident in your body."</p>
                                    <cite>– Fit2Wellness Coach</cite>
                                </blockquote>
                                <h3 class="mb-3">Schedule Exercise</h3>
                                <p>We create tailored exercise schedules that match your fitness level, goals, and daily routine. This includes strength training, cardio, flexibility work, and recovery strategies to keep progress consistent and safe.</p>
                                <div class="row align-items-center mt-n3 mb-4">
                                    <div class="col-md-6 mt-3">
                                        <ul class="list-unstyled list-style2 mb-0">
                                            <li>Strength and conditioning</li>
                                            <li>Mobility and flexibility</li>
                                            <li>Cardio and endurance</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <ul class="list-unstyled list-style2 mb-0">
                                            <li>Progress tracking</li>
                                            <li>Recovery and sleep support</li>
                                            <li>Nutrition guidance</li>
                                        </ul>
                                    </div>
                                </div>
                                <div>
                                    <img class="mb-2-9 border-radius-10" src="public/img/content/fitness-performance-02.jpg" alt="Workout plan">
                                </div>
                                <h3 class="mb-3">Why You Need Regular Exercise</h3>
                                <p>Regular exercise supports the cardiovascular system, boosts metabolism, improves mood, and strengthens muscles and bones. Consistent activity also helps maintain healthy blood pressure and supports mental clarity, energy, and resilience.</p>
                                <div>
                                    <h3 class="h4 mb-4">Frequently Asked Questions</h3>
                                    <div class="accordion" id="accordion">
                                        <div class="card">
                                            <h2 class="card-header" id="headingOne">
                                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">How do I start a nutrition plan?</button>
                                            </h2>
                                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordion">
                                                <div class="card-body">
                                                    Start with a simple assessment of your current eating habits, goals, and lifestyle. We then build a balanced plan focused on whole foods, portion control, and meals that support your fitness goals and daily energy needs.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <h2 class="card-header" id="headingTwo">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">What fees do you charge?</button>
                                            </h2>
                                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordion">
                                                <div class="card-body">
                                                    Our fees depend on the program and level of coaching you choose. We offer one-on-one training, group plans, and nutrition support with transparent pricing designed to fit different budgets and goals.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <h2 class="card-header" id="headingThree">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">How does the weight loss program work?</button>
                                            </h2>
                                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordion">
                                                <div class="card-body">
                                                    Our weight loss program combines personalized nutrition, consistent exercise, and habit coaching. We focus on realistic goals, healthy meal choices, and gradual progress so you can lose weight safely and keep it off.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                    <!-- end service right -->

                    <!-- service left -->
                    <div class="col-lg-4">
                        <div class="service-details-sidebar ps-lg-1-6">
                            <aside class="widget widget-nav-menu">
                                <h4 class="widget-title title-font text-primary">Our Services</h4>
                                <div class="widget-body">
                                    <ul class="list-style3">
                                        <li><a href="{{route('balance-body-mind')}}">Balance Body & Mind</a></li>
                                        <li><a href="{{route('personalized-nutrition')}}">Personalized Nutrition</a></li>
                                        <li class="active"><a href="{{route('fitness-performance')}}">Fitness & Performance</a></li>
                                        <li><a href="{{route('healthy-daily-life')}}">Healthy Daily Life</a></li>
                                        <li><a href="{{route('support-motivation')}}">Support & Motivation</a></li>
                                        <li><a href="{{route('weight-loss-programs')}}">Weight Loss Programs</a></li>
                                    </ul>
                                </div>
                            </aside>
                            <aside class="widget widget-address">
                                <h4 class="widget-title title-font text-primary">Contact Info</h4>
                                <div class="widget-body">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="flex-shrink-0">
                                            <div class="contact-icon">
                                                <i class="far fa-envelope"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1">Email Address</h6>
                                            <p class="mb-0">support@fit2wellness.in</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="flex-shrink-0">
                                            <div class="contact-icon">
                                                <i class="fas fa-mobile-alt"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1">Phone Number</h6>
                                            <p class="mb-0">(+91) 8667200540</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="contact-icon">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1">Location</h6>
                                            <p class="mb-0">No 101, A-1, Mgr Nagar, Edayarpalayam, Coimbatore, Tamil Nadu 641025</p>
                                        </div>
                                    </div>
                                </div>
                            </aside>
                            <aside class="widget widget-brochure">
                                <h4 class="widget-title title-font text-primary">Brochures</h4>
                                <div class="widget-body">
                                    <ul class="widget-brochure">
                                        <li>
                                            <a href="#!" class="letter-spacing-1"><i class="far fa-file-pdf"></i>Download.pdf</a>
                                        </li>
                                        <li>
                                            <a href="#!" class="letter-spacing-1"><i class="far fa-file-alt"></i>Download.txt</a>
                                        </li>
                                    </ul>
                                </div>
                            </aside>
                            <aside class="bg-secondary border-radius-10">
                                <div class="banner-wrapper">
                                    <img src="public/img/content/service-banner.jpg" class="border-top-radius-10" alt="Contact support">
                                    <div class="p-2-2 position-relative border-bottom-radius-10 bg-secondary text-center">
                                        <div class="icon-boxs bg-primary">
                                            <i class="ti-headphone-alt fs-1 text-white"></i>
                                        </div>
                                        <h4 class="mb-3 text-white">How Can We Help?</h4>
                                        <ul class="text-center list-unstyled mb-0">
                                            <li class="text-white mb-2"><i class="fa fa-phone small text-white me-2"></i><a href="#!" class="text-white">(+91) 8667200540</a></li>
                                            <li class="text-white"><i class="fa fa-envelope-open small text-white me-2"></i><a href="#!" class="text-white">support@fit2wellness.in</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </aside>
                        </div>
                    </div>
                    <!-- end service left -->
                </div>
            </div>
        </section>
@endsection
