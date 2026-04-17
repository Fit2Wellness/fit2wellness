@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Seminar Schedule</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="index.html">Home</a></li>
                                <li><a href="#!">Seminar Schedule</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
		<!-- TAB
        ================================================== -->
        <section class="seminar-section pb-0">
            <div class="container">
                <div class="section-heading">
                    <span class="title-font text-primary display-25 display-md-23 d-block mb-1">Our schedule</span>
                    <h2 class="display-25 display-sm-20 display-md-20 display-xl-9 font-weight-600 mb-3">Our weekly seminar<span class="fw-bolder text-secondary"> schedule</span></h2>
                </div>
            </div>
            
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-xl-12">
                        <div class="horizontaltab tab-style2">
                            <ul class="resp-tabs-list hor_1">
                                <li>
                                    <div class="tab-box">
                                        <h6>Monday</h6>
                                    </div>
                                </li>
                                <li>
                                    <div class="tab-box">
                                        <h6>Tuesday</h6>
                                    </div>
                                </li>
                                <li>
                                    <div class="tab-box">
                                        <h6>Wednesday</h6>
                                    </div>
                                </li>
                                <li>
                                    <div class="tab-box">
                                        <h6>Thursday</h6>
                                    </div>
                                </li>
                                <li>
                                    <div class="tab-box">
                                        <h6>Friday</h6>
                                    </div>
                                </li>
                                <li>
                                    <div class="tab-box">
                                        <h6>Saturday</h6>
                                    </div>
                                </li>
                            </ul>
                            <div class="resp-tabs-container hor_1">
                                <div>
                                    <div class="row g-0">
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-md-end borders-bottom border-xl-bottom-0 border-white-opacity1">
                                                <div class="p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Exercise</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>6:00 AM - 7:00 AM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-01.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Sports nutrition summit</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-xl-end borders-bottom border-xl-bottom-0 border-white-opacity1">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Breakfast</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>8:00 AM - 9:00 AM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-02.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Real reason behind breakfast.</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-md-end border-white-opacity1 borders-bottom border-md-bottom-0">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Diet</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>12:00 PM - 1:00 PM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-03.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Diet for pregnant women</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Dinner</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>07:00 PM - 8:00 PM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-04.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Easy ways to facilitate exercise</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>  
                                </div>
                                <div>
                                    <div class="row g-0">
                                        
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-md-end borders-bottom border-xl-bottom-0 border-white-opacity1">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Breakfast</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>8:00 AM - 9:00 AM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-02.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Real reason behind breakfast.</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100  border-xl-end borders-bottom border-xl-bottom-0 border-white-opacity1">
                                                <div class="p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Exercise</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>6:00 AM - 7:00 AM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-01.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Sports nutrition summit</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-md-end border-white-opacity1 borders-bottom border-md-bottom-0">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Dinner</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>07:00 PM - 8:00 PM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-04.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Easy ways to facilitate exercise</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Diet</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>12:00 PM - 1:00 PM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-03.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Diet for pregnant women</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>  
                                </div>
                                <div>
                                    <div class="row g-0">
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-md-end borders-bottom border-xl-bottom-0 border-white-opacity1">
                                                <div class="p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Exercise</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>6:00 AM - 7:00 AM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-01.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Sports nutrition summit</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-xl-end borders-bottom border-xl-bottom-0 border-white-opacity1">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Breakfast</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>8:00 AM - 9:00 AM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-02.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Real reason behind breakfast.</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-md-end border-white-opacity1 borders-bottom border-md-bottom-0">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Diet</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>12:00 PM - 1:00 PM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-03.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Diet for pregnant women</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Dinner</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>07:00 PM - 8:00 PM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-04.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Easy ways to facilitate exercise</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>  
                                </div>
                                <div>
                                    <div class="row g-0">
                                        
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-md-end borders-bottom border-xl-bottom-0 border-white-opacity1">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Breakfast</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>8:00 AM - 9:00 AM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-02.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Real reason behind breakfast.</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100  border-xl-end borders-bottom border-xl-bottom-0 border-white-opacity1">
                                                <div class="p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Exercise</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>6:00 AM - 7:00 AM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-01.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Sports nutrition summit</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-md-end border-white-opacity1 borders-bottom border-md-bottom-0">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Dinner</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>07:00 PM - 8:00 PM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-04.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Easy ways to facilitate exercise</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Diet</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>12:00 PM - 1:00 PM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-03.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Diet for pregnant women</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>  
                                </div>
                                <div>
                                    <div class="row g-0">
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-md-end borders-bottom border-xl-bottom-0 border-white-opacity1">
                                                <div class="p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Exercise</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>6:00 AM - 7:00 AM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-01.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Sports nutrition summit</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-xl-end borders-bottom border-xl-bottom-0 border-white-opacity1">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Breakfast</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>8:00 AM - 9:00 AM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-02.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Real reason behind breakfast.</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-md-end border-white-opacity1 borders-bottom border-md-bottom-0">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Diet</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>12:00 PM - 1:00 PM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-03.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Diet for pregnant women</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Dinner</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>07:00 PM - 8:00 PM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-04.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Easy ways to facilitate exercise</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>  
                                </div>
                                <div>
                                    <div class="row g-0">
                                        
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-md-end borders-bottom border-xl-bottom-0 border-white-opacity1">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Breakfast</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>8:00 AM - 9:00 AM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-02.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Real reason behind breakfast.</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100  border-xl-end borders-bottom border-xl-bottom-0 border-white-opacity1">
                                                <div class="p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Exercise</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>6:00 AM - 7:00 AM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-01.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Sports nutrition summit</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-md-end border-white-opacity1 borders-bottom border-md-bottom-0">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Dinner</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>07:00 PM - 8:00 PM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-04.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Easy ways to facilitate exercise</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100">
                                                <div class="text-white p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Diet</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>12:00 PM - 1:00 PM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-03.jpg" class="border-radius-10" alt="...">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Diet for pregnant women</h4>
                                                        <p class="mb-0 text-white">Find an interest in digital health and health activities that will help you take action toward improving your health.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
		<!-- APPOINTMENT FORM
        ================================================== -->
        <section>
            <div class="container">
                <div class="section-heading">
                    <span class="title-font text-primary display-25 display-md-23 d-block mb-1">Appointment</span>
                    <h2 class="display-25 display-sm-20 display-md-20 display-xl-9 font-weight-600 mb-3">Our appointment<span class="fw-bolder text-secondary"> form</span></h2>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="border border-radius-10 border-color-light-black p-1-6 p-lg-2-6 z-index-9 position-relative">
                            <form class="contact quform" action="https://lifestyle.websitelayout.net/quform/appoinment.php" method="post" enctype="multipart/form-data" onclick="">
                                <div class="quform-elements">
                                    <div class="row">
                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label for="name">Your Name <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" id="name" type="text" name="name" placeholder="Your name here" />
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label for="email">Your Email <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" id="email" type="text" name="email" placeholder="Your email here" />
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label for="subject">Your Subject <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control" id="subject" type="text" name="subject" placeholder="Your subject here" />
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label for="phone">Contact Number</label>
                                                <div class="quform-input">
                                                    <input class="form-control" id="phone" type="text" name="phone" placeholder="Your phone here" />
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Text input element -->
                                        <div class="col-sm-6">
                                            <div class="quform-element form-group">
                                                <label for="date">Date <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control date form_date" data-date-format="dd MM yyyy" data-link-format="yyyy-mm-dd" size="16" type="text" id="date" name="date" value="" placeholder="Appoinment date">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Text input element -->
                                        <div class="col-sm-6">
                                            <div class="quform-element form-group">
                                                <label for="time">Time <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control date form_time" data-date="" data-date-format="hh:ii" data-link-format="hh:ii" size="16" type="text" id="time" name="time" value="" placeholder="Appoinment time">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Textarea element -->
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label for="message">Message <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <textarea class="form-control" id="message" name="message" rows="3" placeholder="Tell us a few words"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Textarea element -->

                                        <!-- Begin Captcha element -->
                                        <div class="col-md-12">
                                            <div class="quform-element">
                                                <div class="form-group">
                                                    <div class="quform-input">
                                                        <input class="form-control" id="type_the_word" type="text" name="type_the_word" placeholder="Type the below word" />
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <div class="quform-captcha">
                                                        <div class="quform-captcha-inner">
                                                            <img src="public/quform/images/captcha/courier-new-light.png" alt="...">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Captcha element -->

                                        <!-- Begin Submit button -->
                                        <div class="col-md-12">
                                            <div class="quform-submit-inner">
                                                <button class="butn border-0" type="submit">Send Message</button>
                                            </div>
                                            <div class="quform-loading-wrap text-start"><span class="quform-loading"></span></div>
                                        </div>
                                        <!-- End Submit button -->
                                    </div>

                                </div>
                            </form>
                            <div class="position-absolute end-0 bottom-0 opacity2">
                                <img src="public/img/content/testimonial-bg.png" alt="...">
                            </div>
                        </div>
                    </div>
                </div>
                <img src="public/img/content/animation2.png" class="position-absolute bottom-5 left-0 ani-top-bottom d-none d-lg-block" alt="...">
            </div>
            <div class="bg-primary p-3 rounded-circle position-absolute top-5 right-10 z-index-3 ani-top-bottom d-none d-lg-block"></div>
            
        </section>
@endsection