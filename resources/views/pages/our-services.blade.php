@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Our Services</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="#!">Our Services</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
		<!-- SERVICE
        ================================================== -->
        <section>
            <div class="container">
                <div class="section-heading">
                    <span class="text-primary title-font display-25 display-md-23 d-block mb-1">What we offer</span>
                    <h2 class="display-25 display-sm-20 display-md-20 display-xl-9 font-weight-600 mb-3">Providing best <span class="fw-bolder text-secondary">Services</span></h2>
                </div>
                <div class="row gx-xxl-5 mt-n10">
                    <div class="col-md-4 mt-10">
                        <div class="card-style1">
                            <img src="public/img/services/service-01.jpg" alt="..." class="border-top-radius-10">
                            <div class="card-body p-0">
                                <div class="position-relative main-title overflow-hidden">
                                    <h3 class="title"><a href="{{route('balance-body-mind')}}">Balance Body & Mind</a></h3>
                                </div>
                                <p class="text-white opacity9 mb-0">Our nutrition team love the benefits of exercise and healthy food.</p>
                                <div class="card-btn-part"><a class="card-butn" href="{{route('balance-body-mind')}}">More Details <i class="ti-arrow-right align-middle ms-1"></i></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mt-10">
                        <div class="card-style1">
                            <img src="public/img/services/service-02.jpg" alt="..." class="border-top-radius-10">
                            <div class="card-body p-0">
                                <div class="position-relative main-title overflow-hidden">
                                    <h3 class="title"><a href="{{route('personalized-nutrition')}}">Personalized Nutrition</a></h3>
                                </div>
                                <p class="text-white opacity9 mb-0">Our nutrition team love the benefits of exercise and healthy food.</p>
                                <div class="card-btn-part"><a class="card-butn" href="{{route('personalized-nutrition')}}">More Details <i class="ti-arrow-right align-middle ms-1"></i></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mt-10">
                        <div class="card-style1">
                            <img src="public/img/services/service-03.jpg" alt="..." class="border-top-radius-10">
                            <div class="card-body p-0">
                                <div class="position-relative main-title overflow-hidden">
                                    <h3 class="title"><a href="{{route('fitness-performance')}}">Fitness Performance</a></h3>
                                </div>
                                <p class="text-white opacity9 mb-0">Our nutrition team love the benefits of exercise and healthy food.</p>
                                <div class="card-btn-part"><a class="card-butn" href="{{route('fitness-performance')}}">More Details <i class="ti-arrow-right align-middle ms-1"></i></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mt-10">
                        <div class="card-style1">
                            <img src="public/img/services/service-04.jpg" alt="..." class="border-top-radius-10">
                            <div class="card-body p-0">
                                <div class="position-relative main-title overflow-hidden">
                                    <h3 class="title"><a href="{{route('healthy-daily-life')}}">Healthy Daily Life</a></h3>
                                </div>
                                <p class="text-white opacity7 mb-0">Our nutrition team love the benefits of exercise and healthy food.</p>
                                <div class="card-btn-part"><a class="card-butn" href="{{route('healthy-daily-life')}}">More Details <i class="ti-arrow-right align-middle ms-1"></i></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mt-10">
                        <div class="card-style1">
                            <img src="public/img/services/service-05.jpg" alt="..." class="border-top-radius-10">
                            <div class="card-body p-0">
                                <div class="position-relative main-title overflow-hidden">
                                    <h3 class="title"><a href="{{route('support-motivation')}}">Support & Motivation</a></h3>
                                </div>
                                <p class="text-white opacity7 mb-0">Our nutrition team love the benefits of exercise and healthy food.</p>
                                <div class="card-btn-part"><a class="card-butn" href="{{route('support-motivation')}}">More Details <i class="ti-arrow-right align-middle ms-1"></i></a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mt-10">
                        <div class="card-style1">
                            <img src="public/img/services/service-06.jpg" alt="..." class="border-top-radius-10">
                            <div class="card-body p-0">
                                <div class="position-relative main-title overflow-hidden">
                                    <h3 class="title"><a href="{{route('weight-loss-programs')}}">Weight Loss Programs</a></h3>
                                </div>
                                <p class="text-white opacity7 mb-0">Our nutrition team love the benefits of exercise and healthy food.</p>
                                <div class="card-btn-part"><a class="card-butn" href="{{route('weight-loss-programs')}}">More Details <i class="ti-arrow-right align-middle ms-1"></i></a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
		<!-- EXTRA
        ================================================== -->
        <section class="bg-img cover-background extra-section dark-overlay" data-overlay-dark="9" data-background="public/img/bg/bg-06.png">
            <div class="container">
                <div class="row justify-content-left">
                    <div class="col-lg-6">
                        <span class="title-font text-primary display-25 display-md-23 d-block mb-1">Healty Food, For Breakfast.</span>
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
                            <img src="public/img/icons/icon-02.png" class="position-absolute opacity3 left-n5 bottom-95 left-xxl-n10 bottom-lg-n50" alt="...">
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
                            <img src="public/img/icons/icon-04.png" class="position-absolute opacity3 left-70 bottom-95 left-lg-65 bottom-lg-n50" alt="...">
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
                            <img src="public/img/icons/icon-03.png" class="position-absolute opacity3 left-n5 top-95 left-lg-20 top-lg-n60" alt="...">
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
                            <img src="public/img/icons/icon-01.png" class="position-absolute opacity3 left-70 top-95 left-lg-95 top-lg-n60" alt="...">
                        </div>
                    </div>
                </div>
            </div>
        </section>
@endsection