@extends('layouts.app')

@section('title', 'Healthy Daily Life')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Healthy Daily Life</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('healthy-daily-life') }}">Healthy Daily Life</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
        <!-- HEALTHY-DAILY-LIFE
        ================================================== -->
        <section>
            <div class="container">
                <div class="row">
                    <!-- service left -->
                    <div class="col-lg-8">
                        <div>
                            <div class="row g-md-2 mb-1-9 mb-md-2-2">
                                <div class="col-md-8">
                                    <div>
                                        <img src="public/img/services/service-detail-04.jpg" class="border-radius-10" alt="Healthy daily life">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="row g-md-2">
                                        <div class="col-sm-12">
                                            <div class="d-none d-md-block">
                                                <img src="public/img/content/healthy-daily-life-01.jpg" class="border-radius-10" alt="Healthy food">
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="d-none d-md-block">
                                                <img src="public/img/content/healthy-daily-life-02.jpg" class="border-radius-10" alt="Daily wellness habit">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h3 class="h4 mb-3">Healthy Daily Life</h3>
                            <p class="w-95">
                                Healthy daily life is built on balanced habits that support energy, mood, and long-term wellbeing. This includes eating nutrient-dense meals, staying hydrated, moving your body regularly, prioritizing rest, and managing stress.
                            </p>
                            <p class="w-95">
                                Small, consistent choices—such as choosing whole foods, planning meals ahead, taking short activity breaks, and practicing mindful breathing—create a stronger foundation for physical and mental health. A healthy lifestyle should feel practical, enjoyable, and sustainable.
                            </p>
                            <h3 class="h4 mb-3">Our Challenges And Solutions</h3>
                            <p>Maintaining a healthy routine can be difficult when life gets busy. Common obstacles include limited time, irregular meals, fatigue, and confusing nutrition advice. Our goal is to simplify healthy living with realistic strategies that fit your everyday schedule.</p>
                            <div class="row mb-5 mt-lg-n1-9 align-items-center">
                                <div class="col-md-5 mt-lg-1-9 order-2 order-md-1">
                                    <div class="bg-light p-4 ps-xl-5 position-relative shadow challenges-table">
                                        <h2 class="h4">Challenges</h2>
                                        <ul class="list-style1 mb-0 ">
                                            <li><i class="ti-check-box text-secondary me-3 font-weight-500 align-middle"></i>Busy schedules and meal timing</li>
                                            <li><i class="ti-check-box text-secondary me-3 font-weight-500 align-middle"></i>Poor hydration and snack choices</li>
                                            <li><i class="ti-check-box text-secondary me-3 font-weight-500 align-middle"></i>Low energy and inconsistent sleep</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-7 mt-lg-1-9 order-1 order-md-2">
                                    <div>
                                        <img src="public/img/content/healthy-daily-life-03.jpg" class="shadow health-img" alt="Wellness support">
                                    </div>
                                </div>
                            </div>
                            <p class="mb-2-9">A healthy daily life is more than a diet plan. It is a set of habits that adapt to your routine and support your priorities. By addressing food, movement, sleep, and mindset together, you create a lifestyle that helps you feel balanced, strong, and resilient.</p>
                            <div class="row mt-n1-9 mb-5 align-items-center">
                                <div class="col-md-7 mt-lg-1-9">
                                    <div>
                                        <img src="public/img/content/healthy-daily-life-04.jpg" class="shadow health-img" alt="Healthy lifestyle">
                                    </div>
                                </div>
                                <div class="col-md-5 mt-lg-1-9">
                                    <div class="bg-light p-4 ps-xl-5 position-relative shadow solution-table">
                                        <h2 class="h4">Solutions</h2>
                                        <ul class="list-style1 mb-0">
                                            <li><i class="ti-check-box text-secondary me-3 font-weight-500 align-middle"></i>Personalized meal planning</li>
                                            <li><i class="ti-check-box text-secondary me-3 font-weight-500 align-middle"></i>Daily movement and stretching routines</li>
                                            <li><i class="ti-check-box text-secondary me-3 font-weight-500 align-middle"></i>Hydration, sleep, and stress support</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!--
                            <div class="mb-2-2">
                                <h3 class="h4 mb-3">Our Nutrition Trainer</h3>
                                <p class="mb-1-9 w-lg-95">Our nutrition trainers help you build a healthy daily life with personalized guidance and simple tools. We focus on practical food choices, meal timing, and lifestyle habits that improve digestion, energy, and mental clarity.</p>
                                <div class="row mt-n1-9">
                                    <div class="col-sm-6 col-md-4 mt-2-9">
                                        <div class="card card-style5 border-0 border-radius-10">
                                            <div class="card-image position-relative">
                                                <div class="card-icons">
                                                    <span class="card-icon ti-plus"></span>
                                                    <a href="#!" class="card-icon fab fa-twitter"></a>
                                                    <a href="#!" class="card-icon fab fa-facebook-f"></a>
                                                    <a href="#!" class="card-icon fab fa-instagram"></a>
                                                </div>
                                                <a href="#!" class="card-inner-img position-relative overflow-hidden">
                                                    <img src="public/img/team/team-01.jpg" alt="Nutrition trainer">
                                                </a>
                                            </div>
                                            <div class="card-body text-center py-4">
                                                <h3 class="mb-1 display-29 display-sm-28"><a href="team-details.html">Daniel Hook</a></h3>
                                                <p class="mb-0">Diet & Nutrition</p>
                                            </div>
                                        </div>
                                    </div>  
                                    <div class="col-sm-6 col-md-4 mt-2-9">
                                        <div class="card card-style5 border-0 border-radius-10">
                                            <div class="card-image position-relative">
                                                <div class="card-icons">
                                                    <span class="card-icon ti-plus"></span>
                                                    <a href="#!" class="card-icon fab fa-twitter"></a>
                                                    <a href="#!" class="card-icon fab fa-facebook-f"></a>
                                                    <a href="#!" class="card-icon fab fa-facebook-f"></a>
                                                    <a href="#!" class="card-icon fab fa-instagram"></a>
                                                </div>
                                                <a href="#!" class="card-inner-img position-relative overflow-hidden">
                                                    <img src="public/img/team/team-02.jpg" alt="Nutrition expert">
                                                </a>
                                            </div>
                                            <div class="card-body text-center py-4">
                                                <h3 class="mb-1 display-29 display-sm-28"><a href="team-details.html">Holly Parent</a></h3>
                                                <p class="mb-0">Executive Officer</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 mt-2-9">
                                        <div class="card card-style5 border-0 border-radius-10">
                                            <div class="card-image position-relative">
                                                <div class="card-icons">
                                                    <span class="card-icon ti-plus"></span>
                                                    <a href="#!" class="card-icon fab fa-twitter"></a>
                                                    <a href="#!" class="card-icon fab fa-facebook-f"></a>
                                                    <a href="#!" class="card-icon fab fa-instagram"></a>
                                                </div>
                                                <a href="#!" class="card-inner-img position-relative overflow-hidden">
                                                    <img src="public/img/team/team-03.jpg" alt="Nutrition coach">
                                                </a>
                                            </div>
                                            <div class="card-body text-center py-4">
                                                <h3 class="mb-1 display-29 display-sm-28"><a href="team-details.html">Jona Johnson</a></h3>
                                                <p class="mb-0">General Nutrition</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            -->
                        </div>
                    </div>
                    <!-- end service left --> 

                    <!-- service right -->
                    <div class="col-lg-4 mb-2-9 mb-lg-0">
                        <div class="service-details-sidebar ps-lg-1-6">
                            <aside class="widget widget-nav-menu">
                                <h4 class="widget-title title-font text-primary">Our Services</h4>
                                <div class="widget-body">
                                    <ul class="list-style3">
                                        <li><a href="{{route('balance-body-mind')}}">Balance Body & Mind</a></li>
                                        <li><a href="{{route('personalized-nutrition')}}">Personalized Nutrition</a></li>
                                        <li><a href="{{route('fitness-performance')}}">Fitness & Performance</a></li>
                                        <li class="active"><a href="{{route('healthy-daily-life')}}">Healthy Daily Life</a></li>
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
