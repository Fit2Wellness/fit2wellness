@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Weight Loss Programs</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('weight-loss-programs') }}">Weight Loss Programs</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
        <!-- WEIGHT LOSS PROGRAMS
        ================================================== -->
        <section>
            <div class="container">
                <div class="row">

                    <!-- service left -->
                    <div class="col-lg-8 mb-2-9 mb-lg-0">
                        <div>
                            <div class="mb-1-9">
                                <img src="public/img/services/service-detail-06.jpg" class="border-radius-10" alt="Weight loss program">
                            </div>
                            <h3 class="h4 mb-3">Weight Loss Programs</h3>
                            <p class="w-lg-95 mb-1-9">
                                Our weight loss programs are designed to help you lose weight safely and sustainably through a combination of nutrition, exercise, and habit coaching. We focus on real food, balanced portions, and gradual lifestyle changes so you can keep the results long term.
                            </p>
                            <div class="row align-items-center mb-1-9 mt-n1-6">
                                <div class="col-md-6 mt-1-6">
                                    <img src="public/img/content/weight-loss-program-01.jpg" class="border-radius-10" alt="Healthy meal planning">
                                </div>
                                <div class="col-md-6 mt-1-6">
                                    <div class="ps-xl-3">
                                        <h3 class="h4 mb-3">Planning And Prep</h3>
                                        <ul class="list-style2 mb-0">
                                            <li>Personalized meal planning for your goals</li>
                                            <li>Practical tips for grocery shopping and cooking</li>
                                            <li>Snack ideas that keep hunger under control</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <p>We work with you to build a realistic plan that fits your daily schedule. This includes meal structure, portion control, hydration habits, and activity recommendations that support steady weight loss without deprivation.</p>
                            <div class="row align-items-center mb-1-9 mt-n1-6">
                                <div class="col-md-6 order-2 order-md-1 mt-1-6">
                                    <div class="pe-xl-3">
                                        <h3 class="h4 mb-3">Services Offered</h3>
                                        <ul class="list-style2 mb-0">
                                            <li>Customized nutrition plans</li>
                                            <li>Exercise and movement guidance</li>
                                            <li>Behavior change and stress support</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6 order-1 order-md-2 mt-1-6 mb-xl-0">
                                    <img src="public/img/content/weight-loss-program-02.jpg" class="border-radius-10" alt="Program support">
                                </div>
                            </div>
                            <div>
                                <h3 class="h4 mb-4">Frequently Asked Questions</h3>
                                <div class="accordion" id="accordion">
                                    <div class="card">
                                        <h2 class="card-header" id="headingOne">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">How can I start a nutrition diet?</button>
                                        </h2>
                                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordion">
                                            <div class="card-body">
                                                Start with a consultation to review your current eating habits, health goals, and lifestyle. From there we create a balanced nutrition plan with meals and snacks that support weight loss while keeping you nourished and satisfied.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <h2 class="card-header" id="headingTwo">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">What fees do you charge?</button>
                                        </h2>
                                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordion">
                                            <div class="card-body">
                                                Our fees depend on the level of support you choose. Options include one-on-one coaching, structured meal plans, and regular progress follow-ups, all offered with transparent pricing to match your needs and budget.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <h2 class="card-header" id="headingThree">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">How does your weight loss program work?</button>
                                        </h2>
                                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordion">
                                            <div class="card-body">
                                                Our program combines personalized nutrition, regular movement, and habit-building strategies. We help you set realistic milestones, adjust your plan as needed, and provide accountability so you can lose weight steadily and keep it off.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <h2 class="card-header" id="headingFour">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">How long do I need to follow the advice?</button>
                                        </h2>
                                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordion">
                                            <div class="card-body">
                                                Healthy habits take time to become routine. We recommend following a structured plan for at least 8-12 weeks, then continuing with maintenance guidance to support long-term success and prevent weight regain.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end service left -->

                    <!-- service right -->
                    <div class="col-lg-4">
                        <div class="service-details-sidebar ps-lg-1-6">
                            <aside class="widget widget-nav-menu">
                                <h4 class="widget-title title-font text-primary">Our Services</h4>
                                <div class="widget-body">
                                    <ul class="list-style3">
                                        <li><a href="{{route('balance-body-mind')}}">Balance Body & Mind</a></li>
                                        <li><a href="{{route('personalized-nutrition')}}">Personalized Nutrition</a></li>
                                        <li><a href="{{route('fitness-performance')}}">Fitness & Performance</a></li>
                                        <li><a href="{{route('healthy-daily-life')}}">Healthy Daily Life</a></li>
                                        <li><a href="{{route('support-motivation')}}">Support & Motivation</a></li>
                                        <li class="active"><a href="{{route('weight-loss-programs')}}">Weight Loss Programs</a></li>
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
                                    <img src="public/img/content/service-banner.jpg" class="border-top-radius-10" alt="Service support">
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
                    <!-- end service right -->

                </div>
            </div>
        </section>
@endsection
