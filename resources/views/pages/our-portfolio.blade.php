@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Portfolio Style 01</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="index.html">Home</a></li>
                                <li><a href="#!">Portfolio Style 01</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
		<!-- PORTFOLIO STYLE 1
        ================================================== -->
        <section>
            <div class="container">
                <div class="row">
                    <div class="filtering col-sm-12 text-center">
                        <span data-filter='*' class="active">All</span>
                        <span data-filter='.nutritonist'>Nutritonist</span>
                        <span data-filter='.weightloss'>Weight Loss</span>
                        <span data-filter='.health'>Health</span>
                        <span data-filter='.fitness'>Fitness</span>
                    </div>
                </div>
                <div class="row portfolio-gallery-isotope mt-n1-6 mt-lg-n2-9">
                    <div class="col-sm-6 col-lg-4 mt-1-6 mt-lg-2-9 nutritonist" data-src="public/img/portfolio/portfolio-01.jpg" data-sub-html="<h4 class='text-white'>Vegetarian Diet</h4><p>Nutritonist</p>">
                        <div class="portfolio-style-01 position-relative">
                            <div class="port-img">
                                <img src="public/img/portfolio/portfolio-01.jpg" class="border-radius-10" alt="...">
                            </div>
                            <div class="portfolio-overlay">
                               <h4 class="h5 mb-0 mb-md-2 text-white"><a href="portfolio-details.html" class="text-white portfolio-link">Vegetarian Diet</a></h4>
                               <span class="text-white display-30 display-md-29">Nutritonist</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4 mt-1-6 mt-lg-2-9 weightloss" data-src="public/img/portfolio/portfolio-02.jpg" data-sub-html="<h4 class='text-white'>Pilates Exercises #02</h4><p>Weight Loss</p>">
                       <div class="portfolio-style-01 position-relative">
                            <div class="port-img">
                                <img src="public/img/portfolio/portfolio-02.jpg" class="border-radius-10" alt="...">
                            </div>
                            <div class="portfolio-overlay">
                               <h4 class="h5 mb-0 mb-md-2 text-white"><a href="portfolio-details.html" class="text-white portfolio-link">Weight Loss</a></h4>
                               <span class="text-white display-30 display-md-29">Pilates Exercises</span>
                            </div>
                        </div> 
                    </div>
                    <div class="col-sm-6 col-lg-4 mt-1-6 mt-lg-2-9 health" data-src="public/img/portfolio/portfolio-03.jpg" data-sub-html="<h4 class='text-white'>Pregnancy Diet #03</h4><p>Health</p>">
                       <div class="portfolio-style-01 position-relative">
                            <div class="port-img">
                                <img src="public/img/portfolio/portfolio-03.jpg" class="border-radius-10" alt="...">
                            </div>
                            <div class="portfolio-overlay">
                               <h4 class="h5 mb-0 mb-md-2 text-white"><a href="portfolio-details.html" class="text-white portfolio-link">Health</a></h4>
                               <span class="text-white display-30 display-md-29">Pregnancy Diet</span> 
                            </div>
                        </div> 
                    </div>
                    <div class="col-sm-6 col-lg-4 mt-1-6 mt-lg-2-9 fitness" data-src="public/img/portfolio/portfolio-04.jpg" data-sub-html="<h4 class='text-white'>Physical Activity #04</h4><p>Fitness</p>">
                       <div class="portfolio-style-01 position-relative">
                            <div class="port-img">
                                <img src="public/img/portfolio/portfolio-04.jpg" class="border-radius-10" alt="...">
                            </div>
                            <div class="portfolio-overlay">
                               <h4 class="h5 mb-0 mb-md-2 text-white"><a href="portfolio-details.html" class="text-white portfolio-link">Fitness</a></h4>
                               <span class="text-white display-30 display-md-29">Physical Activity</span> 
                            </div>
                        </div> 
                    </div>
                    <div class="col-sm-6 col-lg-4 mt-1-6 mt-lg-2-9 health" data-src="public/img/portfolio/portfolio-05.jpg" data-sub-html="<h4 class='text-white'>Eat Healthy Food #05</h4><p>Health</p>">
                       <div class="portfolio-style-01 position-relative">
                                <div class="port-img">
                                    <img src="public/img/portfolio/portfolio-05.jpg" class="border-radius-10" alt="...">
                                </div>
                            <div class="portfolio-overlay">
                               <h4 class="h5 mb-0 mb-md-2 text-white"><a href="portfolio-details.html" class="text-white portfolio-link">Health</a></h4>
                               <span class="text-white display-30 display-md-29">Eat Healthy Food</span>
                            </div>
                        </div> 
                    </div>
                    <div class="col-sm-6 col-lg-4 mt-1-6 mt-lg-2-9 fitness" data-src="public/img/portfolio/portfolio-06.jpg" data-sub-html="<h4 class='text-white'>Yoga For Strength #06</h4><p>Fitness</p>">
                       <div class="portfolio-style-01 position-relative">
                            <div class="port-img">
                                <img src="public/img/portfolio/portfolio-06.jpg" class="border-radius-10" alt="...">
                            </div>
                            <div class="portfolio-overlay">
                               <h4 class="h5 mb-0 mb-md-2 text-white"><a href="portfolio-details.html" class="text-white portfolio-link">Fitness</a></h4>
                               <span class="text-white display-30 display-md-29">Yoga For Strength</span> 
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </section>
@endsection