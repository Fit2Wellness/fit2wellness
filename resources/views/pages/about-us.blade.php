@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>About Us</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('about-us') }}">About Us</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
        <!-- ABOUTUS
        ================================================== -->
        <section class="about-section position-relative pb-0">
            <div class="container">
                <div class="row align-items-center mt-n1-6">
                    <div class="col-md-6 z-index-9 mt-1-6">
                        <div class="mb-0 mb-md-3">
                            <span class="title-font display-25 text-capitalize font-weight-800 text-secondary">About Us</span>
                            <h2 class="display-25 display-sm-20 display-xl-9 font-weight-500 text-white mb-0">We suggest using nutrition to fend off sickness.</h2>
                            <p class="mt-4 mb-3 text-white">Established in 2025, Fit2Wellness is a dedicated nutrition and wellness center focused on helping individuals build stronger health through balanced eating, expert guidance, and practical lifestyle support.</p>
                            <p class="text-white">Our team creates personalized nutrition plans and wellness coaching that prioritize prevention, energy, and long-term wellbeing. We believe healthy habits should be simple, sustainable, and tailored to each person's needs.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mt-1-6">
                        <div class="d-flex justify-content-md-end ms-2 ms-md-0">
                            <div class="d-flex justify-content-center align-items-center position-relative">
                                <div class="flex-shrink-0 display-20 display-sm-15 display-lg-5 fw-bold counter-count">
                                    <span class="countup">25</span><span class="customer-services">k</span>
                                </div>
                                <div class="flex-grow-1 ms-4 text-start">
                                    <h4 class="h6 mb-0 text-secondary display-28 display-sm-25 display-md-23 display-xl-18 fw-bolder">Happy <br>Customers</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="position-relative z-index-9 video-about mt-3">
                    <div class="p-0">
                        <img src="public/img/bg/bg-02.jpg" class="border-radius-10" alt="...">   
                    </div>
                    <div class="story-video video-column position-absolute top-50 start-50 translate-middle">
                        <a class="video video_btn" href="https://www.youtube.com/watch?v=bREPaPWc2zI">
                            <i class="fas fa-play text-center"></i>
                        </a>            
                    </div>
                    </div>
                </div>
                <div class="bg-primary p-2-0 rounded-circle position-absolute bottom-5 right-10 z-index-3 d-none d-md-block"></div>
                <div class="bg-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-5 right-10 z-index-3 ani-left-right d-none"></div>
                <img src="public/img/content/animation5.png" class="position-absolute top-30 top-md-5 left-60 left-md-30 ani-left-right d-none d-sm-block" alt="...">
            </div>
        </section>
@endsection
