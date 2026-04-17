@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- BANNER
        ================================================== -->
        <section class="p-0">
            <div class="container-fluid px-0 z-index-2 position-relative">
                <div class="slider-fade-02 owl-carousel owl-theme w-100">
                    <div class="item bg-img cover-background pt-6 pb-10 pt-sm-6 pb-sm-14 py-md-16 py-lg-20 py-xxl-24 dark-overlay" data-overlay-dark="4" data-background="public/img/banner/banner-01.jpg">
                        <div class="container pt-6 pt-md-0 my-xxl-4">
                            <div class="row justify-content-end text-end align-items-center">
                                <div class="col-md-10 col-lg-8 col-xl-7">
                                    <h1 class="display-17 display-sm-11 display-md-9 display-lg-8 display-xl-3 display-xxl-2 mb-lg-3 text-white">Nutrition With <span class="text-primary">Hygienic </span>Food</h1>
                                    <p class="lead opacity7 text-white mb-1-6 mb-md-2-2">At Fit2Wellness, established in 2025, we empower you to prevent illness through balanced nutrition and healthy living habits.</p>
                                    <a href="{{route('contact')}}" class="butn-style01 secondary"><span>Get Started Now</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item bg-img cover-background pt-6 pb-10 pt-sm-6 pb-sm-14 py-md-16 py-lg-20 py-xxl-24 dark-overlay" data-overlay-dark="4" data-background="public/img/banner/banner-02.jpg">
                        <div class="container pt-6 pt-md-0 my-xxl-4">
                            <div class="row justify-content-end text-end align-items-center">
                                <div class="col-md-10 col-lg-8 col-xl-7">
                                    <h1 class="display-17 display-sm-11 display-md-9 display-lg-8 display-xl-3 display-xxl-2 mb-lg-3 text-white">Keeping Your Body at its<span class="text-primary"> Best.</span></h1>
                                    <p class="lead opacity7 text-white mb-1-6 mb-md-2-2">Discover personalized wellness plans at Fit2Wellness to maintain optimal health and vitality through expert nutrition guidance.</p>
                                    <a href="{{route('contact')}}" class="butn-style01 secondary"><span>Get Started Now</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item bg-img cover-background pt-6 pb-10 pt-sm-6 pb-sm-14 py-md-16 py-lg-20 py-xxl-24 dark-overlay" data-overlay-dark="4" data-background="public/img/banner/banner-03.jpg">
                        <div class="container pt-6 pt-md-0 my-xxl-4">
                            <div class="row justify-content-end text-end align-items-center">
                                <div class="col-md-10 col-lg-8 col-xl-7">
                                    <h1 class="display-17 display-sm-11 display-md-9 display-lg-8 display-xl-3 display-xxl-2 mb-lg-3 text-white">Loss The Fat Eat Right, <span class="text-primary">Be Right</span></h1>
                                    <p class="lead opacity7 text-white mb-1-6 mb-md-2-2">Join Fit2Wellness for sustainable weight loss programs that combine nutrition, fitness, and motivation for lasting results.</p>
                                    <a href="{{route('contact')}}" class="butn-style01 secondary"><span>Get Started Now</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ABOUT US
        ================================================== -->
        <section class="bg-light">
            <div class="container">
               <div class="row align-items-center">
                    <div class="col-lg-6 order-2 order-lg-1 mt-3">
                        <div class="pe-xxl-2-3">
                            <span class="title-font text-primary display-25 display-md-23 d-block mb-1">About Us</span>
                            <h2 class="display-25 display-sm-20 display-md-20 display-xl-9 font-weight-600 mb-3">A healthy diet is essential for good health and <span class="fw-bolder text-secondary"> Nutrition</span></h2>
                            <p class="mb-4 w-md-95 mb-xl-5">Established in 2025, Fit2Wellness is a dedicated nutrition and wellness center committed to helping you achieve optimal health through balanced eating, personalized plans, and expert guidance. Our approach focuses on prevention, energy, and sustainable habits to support your overall wellbeing.</p>
                            <div>
                                <h4 class="mb-5">Nutrition Special Features</h4>
                                <div class="row mt-n3">
                                <div class="col-sm-6">
                                    <div class="nutrition-list">
                                        <ul class="p-0 mb-0 list-unstyled">
                                            <li class="mb-3 font-weight-600 display-30 display-md-29 display-lg-30 display-xl-29 display-xxl-28"><i class="ti-angle-double-right me-2 text-secondary"></i>Personalized Meal Plans</li>
                                            <li class="mb-3 font-weight-600 display-30 display-md-29 display-lg-30 display-xl-29 display-xxl-28"><i class="ti-angle-double-right me-2 text-secondary"></i>Holistic Wellness Coaching</li>
                                            <li class="mb-3 font-weight-600 display-30 display-md-29 display-lg-30 display-xl-29 display-xxl-28"><i class="ti-angle-double-right me-2 text-secondary"></i>Weight Loss Support</li> 
                                        </ul>
                                    </div>
                                </div> 
                                <div class="col-sm-6 ">
                                    <div class="nutrition-list">
                                        <ul class="p-0 list-unstyled">
                                            <li class="mb-3 font-weight-600 display-30 display-md-29 display-lg-30 display-xl-29 display-xxl-28"><i class="ti-angle-double-right me-2 text-secondary"></i>Fitness Integration</li>
                                            <li class="mb-3 font-weight-600 display-30 display-md-29 display-lg-30 display-xl-29 display-xxl-28"><i class="ti-angle-double-right me-2 text-secondary"></i>Mind-Body Balance</li>
                                            <li class="mb-3 font-weight-600 display-30 display-md-29 display-lg-30 display-xl-29 display-xxl-28"><i class="ti-angle-double-right me-2 text-secondary"></i>Sustainable Lifestyle Changes</li>
                                        </ul>
                                    </div>
                                </div>        
                            </div>
                            </div>   
                        </div>
                    </div>
                    <div class="col-lg-6 mb-lg-0 order-1 order-lg-2">
                        <div class="row mt-1-6">
                            <div class="col-6">
                                <div class="people-story overflow-hidden border-radius-10 mb-4">
                                    <img class="border-radius-10" src="public/img/content/about-01.jpg" alt="Healthy meal preparation at Fit2Wellness">
                                </div>
                                <div class="people-story overflow-hidden border-radius-10">
                                    <img class="border-radius-10" src="public/img/content/about-02.jpg" alt="Nutrition consultation session">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="position-relative overflow-hidden">
                                   <div class="mb-5 mb-sm-10">
                                    <div class="people-story overflow-hidden border-radius-10">
                                        <img class="border-radius-10" src="public/img/content/about-03.jpg" alt="Wellness coaching in action">
                                    </div>
                                </div>
                                <div class="story-video video-column text-center">
                                    <a class="video video_btn bg-primary" href="https://www.youtube.com/watch?v=bREPaPWc2zI">
                                        <i class="fas fa-play text-center"></i>
                                    </a>
                                </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
             <div class="p-3 bg-secondary position-absolute rounded-circle top-10 right-5 ani-left-right d-none d-md-block"></div>
             <div class="p-5 bg-primary position-absolute rounded-circle bottom-5 left-5 ani-left-right d-none d-lg-block"></div>           
        </section>
        <!-- SERVICE
        ================================================== -->
        <section>
            <div class="container">
                <div class="section-heading">
                    <span class="title-font text-primary display-25 display-md-23 d-block mb-1">What we offer</span>
                    <h2 class="display-25 display-sm-20 display-md-20 display-xl-9 font-weight-600 mb-3">Our Diet & Nutrition<span class="fw-bolder text-secondary"> Services</span></h2>
                    <p class="mb-0 w-md-80 w-lg-70 w-xl-50 mx-auto">At Fit2Wellness, we provide comprehensive nutrition and wellness services tailored to your unique needs, helping you build healthier habits for life.</p>
                </div>
                <div class="service-carousel owl-carousel owl-theme gx-xxl-5 mt-n10">

                    <div class="mt-10">
                        <div class="card-style1">
                            <img src="public/img/services/service-01.jpg" alt="Balance Body & Mind service at Fit2Wellness" class="border-top-radius-10">
                            <div class="card-body p-0">
                                <div class="position-relative main-title overflow-hidden">
                                    <h3 class="title"><a href="{{route('balance-body-mind')}}">Balance Body & Mind</a></h3>
                                </div>
                                <p class="text-white opacity9 mb-0">Achieve harmony between physical health and mental wellbeing through tailored nutrition and mindfulness practices.</p>
                                <div class="card-btn-part"><a class="card-butn" href="{{route('balance-body-mind')}}">More Details <i class="ti-arrow-right align-middle ms-1"></i></a></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        <div class="card-style1">
                            <img src="public/img/services/service-02.jpg" alt="Personalized Nutrition service at Fit2Wellness" class="border-top-radius-10">
                            <div class="card-body p-0">
                                <div class="position-relative main-title overflow-hidden">
                                    <h3 class="title"><a href="{{route('personalized-nutrition')}}">Personalized Nutrition</a></h3>
                                </div>
                                <p class="text-white opacity9 mb-0">Custom meal plans designed to meet your unique dietary needs, preferences, and health goals for optimal vitality.</p>
                                <div class="card-btn-part"><a class="card-butn" href="{{route('personalized-nutrition')}}">More Details <i class="ti-arrow-right align-middle ms-1"></i></a></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        <div class="card-style1">
                            <img src="public/img/services/service-03.jpg" alt="Fitness Performance service at Fit2Wellness" class="border-top-radius-10">
                            <div class="card-body p-0">
                                <div class="position-relative main-title overflow-hidden">
                                    <h3 class="title"><a href="{{route('fitness-performance')}}">Fitness Performance</a></h3>
                                </div>
                                <p class="text-white opacity9 mb-0">Enhance your physical performance with expert-guided workouts, strength training, and recovery strategies.</p>
                                <div class="card-btn-part"><a class="card-butn" href="{{route('fitness-performance')}}">More Details <i class="ti-arrow-right align-middle ms-1"></i></a></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        <div class="card-style1">
                            <img src="public/img/services/service-04.jpg" alt="Healthy Daily Life service at Fit2Wellness" class="border-top-radius-10">
                            <div class="card-body p-0">
                                <div class="position-relative main-title overflow-hidden">
                                    <h3 class="title"><a href="{{route('healthy-daily-life')}}">Healthy Daily Life</a></h3>
                                </div>
                                <p class="text-white opacity7 mb-0">Build sustainable habits for everyday wellness, including balanced meals, hydration, sleep, and stress-relief techniques.</p>
                                <div class="card-btn-part"><a class="card-butn" href="{{route('healthy-daily-life')}}">More Details <i class="ti-arrow-right align-middle ms-1"></i></a></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        <div class="card-style1">
                            <img src="public/img/services/service-05.jpg" alt="Support & Motivation service at Fit2Wellness" class="border-top-radius-10">
                            <div class="card-body p-0">
                                <div class="position-relative main-title overflow-hidden">
                                    <h3 class="title"><a href="{{route('support-motivation')}}">Support & Motivation</a></h3>
                                </div>
                                <p class="text-white opacity7 mb-0">Stay motivated with ongoing coaching, progress tracking, and encouragement to help you maintain healthy changes long-term.</p>
                                <div class="card-btn-part"><a class="card-butn" href="{{route('support-motivation')}}">More Details <i class="ti-arrow-right align-middle ms-1"></i></a></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        <div class="card-style1">
                            <img src="public/img/services/service-06.jpg" alt="Weight Loss Programs service at Fit2Wellness" class="border-top-radius-10">
                            <div class="card-body p-0">
                                <div class="position-relative main-title overflow-hidden">
                                    <h3 class="title"><a href="{{route('weight-loss-programs')}}">Weight Loss Programs</a></h3>
                                </div>
                                <p class="text-white opacity7 mb-0">Safe and effective weight loss plans combining nutrition, exercise, and behavioral coaching for lasting results.</p>
                                <div class="card-btn-part"><a class="card-butn" href="{{route('weight-loss-programs')}}">More Details <i class="ti-arrow-right align-middle ms-1"></i></a></div>
                            </div>
                        </div>
                    </div>
                                        
                </div>
            </div>
              <div class="bg-secondary p-2-2 rounded-circle position-absolute bottom-10 left-5 d-none d-lg-block"></div>
              <div class="bg-primary p-3 rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none d-lg-block"></div>
        </section>
        <!-- EXTRA
        ================================================== -->
        <section class="bg-img cover-background extra-section dark-overlay" data-overlay-dark="9" data-background="public/img/bg/bg-06.png">
            <div class="container">
                <div class="row justify-content-left">
                    <div class="col-lg-6">
                        <span class="title-font text-primary display-25 display-md-23 d-block mb-1">Healthy Food, For Every Meal.</span>
                        <h2 class="mb-sm-2-3 display-20 display-sm-15 display-xl-9 display-xxl-6 font-weight-600 text-white">The Decision Is Yours To Make You <span class="fw-bolder text-secondary">Healthy</span></h2> 
                        <a href="{{route('contact')}}" class="butn bg-primary">Contact Us</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- COUNTER
        ================================================== -->
        <section class="p-1-9 p-md-5 bg-secondary">
            <div class="container">
                <div class="row text-center position-relative z-index-1 mt-n1-6">
                    <div class="col-sm-6 col-md-6 col-lg-3 mt-1-6 mb-sm-1-9 mb-lg-0">
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="flex-shrink-0 display-14 display-sm-12 display-lg-10 text-white title-font fw-bold w-75px w-lg-auto">
                                <span class="countup">15</span>k
                            </div>
                            <div class="flex-grow-1 ms-3 ms-xl-4 text-start">
                                <h4 class="h6 text-white mb-0 text-uppercase lh-base">Happy <br>Customers</h4>
                            </div>
                            <img src="public/img/icons/icon-02.png" class="position-absolute opacity3 left-n5 bottom-95 left-xxl-n10 bottom-lg-n50" alt="Happy customers icon">
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-3 mt-1-6 mb-sm-1-9 mb-lg-0">
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="flex-shrink-0 display-14 display-sm-12 display-lg-10 text-white title-font fw-bold w-75px w-lg-auto">
                                <span class="countup">3</span>k
                            </div>
                            <div class="flex-grow-1 ms-3 ms-xl-4 text-start">
                                <h4 class="h6 text-white mb-0 text-uppercase lh-base">Nutrition <br>Programs</h4>
                            </div>
                            <img src="public/img/icons/icon-04.png" class="position-absolute opacity3 left-70 bottom-95 left-lg-65 bottom-lg-n50" alt="Nutrition programs icon">
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-3 mt-1-6 mb-sm-0">
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="flex-shrink-0 display-14 display-sm-12 display-lg-10 text-white title-font fw-bold w-75px w-lg-auto">
                                <span class="countup">78</span>+
                            </div>
                            <div class="flex-grow-1 ms-3 ms-xl-4 text-start">
                                <h4 class="h6 text-white mb-0 text-uppercase lh-base">Nutrition <br>Certificates</h4>
                            </div>
                            <img src="public/img/icons/icon-03.png" class="position-absolute opacity3 left-n5 top-95 left-lg-20 top-lg-n60" alt="Nutrition certificates icon">
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-3 mt-1-6">
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="flex-shrink-0 display-14 display-sm-12 display-lg-10 text-white title-font fw-bold w-75px w-lg-auto">
                                <span class="countup">8</span>+
                            </div>
                            <div class="flex-grow-1 ms-3 ms-xl-4 text-start">
                                <h4 class="h6 text-white mb-0 text-uppercase lh-base">Workout <br>Sessions</h4>
                            </div>
                            <img src="public/img/icons/icon-01.png" class="position-absolute opacity3 left-70 top-95 left-lg-95 top-lg-n60" alt="Workout sessions icon">
                        </div>
                    </div>
                </div>
            </div>
        </section>
@endsection