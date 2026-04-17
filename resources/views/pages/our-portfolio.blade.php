@extends('layouts.app')

@section('title', 'Our Portfolio')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Our Portfolio</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('our-portfolio') }}">Our Portfolio</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
        <!-- PORTFOLIO
        ================================================== -->
        <section>
            <div class="container">
                <div class="section-heading">
                    <span class="title-font text-primary display-25 display-md-23 d-block mb-1">Our work</span>
                    <h2 class="display-25 display-sm-20 display-md-20 display-xl-9 font-weight-600 mb-3">Showcasing our <span class="fw-bolder text-secondary">success stories</span></h2>
                    <p class="mb-0 w-md-80 w-lg-70 w-xl-50 mx-auto">Explore our portfolio of nutrition and wellness transformations, featuring personalized plans, fitness achievements, and healthy lifestyle successes at Fit2Wellness.</p>
                </div>
                <div class="row">
                    <div class="filtering col-sm-12 text-center">
                        <span data-filter='*' class="active">All</span>
                        <span data-filter='.nutrition'>Nutrition</span>
                        <span data-filter='.weightloss'>Weight Loss</span>
                        <span data-filter='.health'>Health</span>
                        <span data-filter='.fitness'>Fitness</span>
                    </div>
                </div>
                <div class="row portfolio-gallery-isotope mt-n1-6 mt-lg-n2-9">
                    <div class="col-sm-6 col-lg-4 mt-1-6 mt-lg-2-9 nutrition" data-src="public/img/portfolio/portfolio-01.jpg" data-sub-html="<h4 class='text-white'>Personalized Nutrition Plan</h4><p>Custom meal planning for balanced health</p>">
                        <div class="portfolio-style-01 position-relative">
                            <div class="port-img">
                                <img src="public/img/portfolio/portfolio-01.jpg" class="border-radius-10" alt="Personalized nutrition success story">
                            </div>
                            <div class="portfolio-overlay">
                               <h4 class="h5 mb-0 mb-md-2 text-white"><a href="{{ route('personalized-nutrition') }}" class="text-white portfolio-link">Personalized Nutrition</a></h4>
                               <span class="text-white display-30 display-md-29">Balanced meal plans</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4 mt-1-6 mt-lg-2-9 weightloss" data-src="public/img/portfolio/portfolio-02.jpg" data-sub-html="<h4 class='text-white'>Sustainable Weight Loss</h4><p>Long-term results through coaching</p>">
                       <div class="portfolio-style-01 position-relative">
                            <div class="port-img">
                                <img src="public/img/portfolio/portfolio-02.jpg" class="border-radius-10" alt="Weight loss transformation">
                            </div>
                            <div class="portfolio-overlay">
                               <h4 class="h5 mb-0 mb-md-2 text-white"><a href="{{ route('weight-loss-programs') }}" class="text-white portfolio-link">Weight Loss Success</a></h4>
                               <span class="text-white display-30 display-md-29">Sustainable habits</span>
                            </div>
                        </div> 
                    </div>
                    <div class="col-sm-6 col-lg-4 mt-1-6 mt-lg-2-9 health" data-src="public/img/portfolio/portfolio-03.jpg" data-sub-html="<h4 class='text-white'>Holistic Health Improvement</h4><p>Body and mind balance</p>">
                       <div class="portfolio-style-01 position-relative">
                            <div class="port-img">
                                <img src="public/img/portfolio/portfolio-03.jpg" class="border-radius-10" alt="Health and wellness achievement">
                            </div>
                            <div class="portfolio-overlay">
                               <h4 class="h5 mb-0 mb-md-2 text-white"><a href="{{ route('balance-body-mind') }}" class="text-white portfolio-link">Holistic Health</a></h4>
                               <span class="text-white display-30 display-md-29">Body & mind balance</span> 
                            </div>
                        </div> 
                    </div>
                    <div class="col-sm-6 col-lg-4 mt-1-6 mt-lg-2-9 fitness" data-src="public/img/portfolio/portfolio-04.jpg" data-sub-html="<h4 class='text-white'>Fitness Performance Boost</h4><p>Strength and endurance training</p>">
                       <div class="portfolio-style-01 position-relative">
                            <div class="port-img">
                                <img src="public/img/portfolio/portfolio-04.jpg" class="border-radius-10" alt="Fitness performance improvement">
                            </div>
                            <div class="portfolio-overlay">
                               <h4 class="h5 mb-0 mb-md-2 text-white"><a href="{{ route('fitness-performance') }}" class="text-white portfolio-link">Fitness Performance</a></h4>
                               <span class="text-white display-30 display-md-29">Strength & endurance</span> 
                            </div>
                        </div> 
                    </div>
                    <div class="col-sm-6 col-lg-4 mt-1-6 mt-lg-2-9 health" data-src="public/img/portfolio/portfolio-05.jpg" data-sub-html="<h4 class='text-white'>Daily Wellness Routine</h4><p>Healthy habits for everyday life</p>">
                       <div class="portfolio-style-01 position-relative">
                                <div class="port-img">
                                    <img src="public/img/portfolio/portfolio-05.jpg" class="border-radius-10" alt="Daily wellness routine success">
                                </div>
                            <div class="portfolio-overlay">
                               <h4 class="h5 mb-0 mb-md-2 text-white"><a href="{{ route('healthy-daily-life') }}" class="text-white portfolio-link">Daily Wellness</a></h4>
                               <span class="text-white display-30 display-md-29">Healthy habits</span>
                            </div>
                        </div> 
                    </div>
                    <div class="col-sm-6 col-lg-4 mt-1-6 mt-lg-2-9 fitness" data-src="public/img/portfolio/portfolio-06.jpg" data-sub-html="<h4 class='text-white'>Motivation & Support</h4><p>Coaching for lasting change</p>">
                       <div class="portfolio-style-01 position-relative">
                            <div class="port-img">
                                <img src="public/img/portfolio/portfolio-06.jpg" class="border-radius-10" alt="Support and motivation success">
                            </div>
                            <div class="portfolio-overlay">
                               <h4 class="h5 mb-0 mb-md-2 text-white"><a href="{{ route('support-motivation') }}" class="text-white portfolio-link">Motivation & Support</a></h4>
                               <span class="text-white display-30 display-md-29">Lasting change</span> 
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </section>
@endsection
