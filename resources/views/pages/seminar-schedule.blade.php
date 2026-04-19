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
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('seminar-schedule') }}">Seminar Schedule</a></li>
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
                                <li><div class="tab-box"><h6>Monday</h6></div></li>
                                <li><div class="tab-box"><h6>Tuesday</h6></div></li>
                                <li><div class="tab-box"><h6>Wednesday</h6></div></li>
                                <li><div class="tab-box"><h6>Thursday</h6></div></li>
                                <li><div class="tab-box"><h6>Friday</h6></div></li>
                                <li><div class="tab-box"><h6>Saturday</h6></div></li>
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
                                                        <img src="public/img/content/seminar-01.jpg" class="border-radius-10" alt="Morning workout session">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Morning Movement Habits</h4>
                                                        <p class="mb-0 text-white">Start your week with energizing movement, posture work, and simple routines that improve circulation and focus.</p> 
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
                                                        <img src="public/img/content/seminar-02.jpg" class="border-radius-10" alt="Healthy breakfast ideas">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Smart Breakfast Choices</h4>
                                                        <p class="mb-0 text-white">Learn quick breakfast ideas that support energy, satiety, and stable blood sugar throughout the morning.</p> 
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
                                                        <img src="public/img/content/seminar-03.jpg" class="border-radius-10" alt="Balanced lunch planning">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Balanced Lunch Planning</h4>
                                                        <p class="mb-0 text-white">Discover how balanced meals can keep you full, focused, and strong through the afternoon.</p> 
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
                                                        <img src="public/img/content/seminar-04.jpg" class="border-radius-10" alt="Healthy evening meals">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Evening Recovery Meals</h4>
                                                        <p class="mb-0 text-white">Learn how a mindful dinner supports digestion, restful sleep, and next-day energy.</p> 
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
                                                        <img src="public/img/content/seminar-02.jpg" class="border-radius-10" alt="Morning nutrition">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Protein-Packed Starts</h4>
                                                        <p class="mb-0 text-white">Build better breakfasts with protein, fiber, and healthy fats for lasting strength and appetite control.</p> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <div class="bg-dark text-center h-100 border-xl-end borders-bottom border-xl-bottom-0 border-white-opacity1">
                                                <div class="p-4 p-lg-5 seminar-detail position-relative">
                                                    <div class="mb-1-6">
                                                        <p class="display-25 text-secondary fw-bolder mb-0">Exercise</p>
                                                        <h6 class="font-weight-500 text-white"><i class="far fa-clock me-2 display-30"></i>6:00 AM - 7:00 AM</h6>
                                                    </div>
                                                    <div class="mb-1-6">
                                                        <img src="public/img/content/seminar-01.jpg" class="border-radius-10" alt="Cardio session">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Cardio & Mobility</h4>
                                                        <p class="mb-0 text-white">Improve stamina and joint flexibility with low-impact cardio and guided mobility exercises.</p> 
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
                                                        <img src="public/img/content/seminar-04.jpg" class="border-radius-10" alt="Dinner planning">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Meal Timing for Recovery</h4>
                                                        <p class="mb-0 text-white">Find the best dinner habits to support muscle repair, sleep quality, and next-day performance.</p> 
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
                                                        <img src="public/img/content/seminar-03.jpg" class="border-radius-10" alt="Quick lunch ideas">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Quick Lunch Prep</h4>
                                                        <p class="mb-0 text-white">Plan balanced lunches that are easy to prepare and keep you energized through the afternoon.</p> 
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
                                                        <img src="public/img/content/seminar-01.jpg" class="border-radius-10" alt="Strength training">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Strength Training Basics</h4>
                                                        <p class="mb-0 text-white">Learn safe strength-building techniques to improve posture, balance, and daily performance.</p> 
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
                                                        <img src="public/img/content/seminar-02.jpg" class="border-radius-10" alt="Breakfast nutrition">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Meal Timing for Metabolism</h4>
                                                        <p class="mb-0 text-white">Understand how timing your morning meal supports metabolism and steady energy release.</p> 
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
                                                        <img src="public/img/content/seminar-03.jpg" class="border-radius-10" alt="Hormone balance nutrition">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Balanced Eating for Hormones</h4>
                                                        <p class="mb-0 text-white">Explore food choices that support hormonal balance, digestion, and mood throughout the week.</p> 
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
                                                        <img src="public/img/content/seminar-04.jpg" class="border-radius-10" alt="Light dinner options">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Light Evening Meals</h4>
                                                        <p class="mb-0 text-white">Find out how lighter dinner choices can improve sleep and recovery after a busy day.</p> 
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
                                                        <img src="public/img/content/seminar-01.jpg" class="border-radius-10" alt="Core stability class">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Core Stability Session</h4>
                                                        <p class="mb-0 text-white">Build core strength and stability to support better posture and reduce everyday strain.</p> 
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
                                                        <img src="public/img/content/seminar-02.jpg" class="border-radius-10" alt="Healthy smoothie ideas">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Smoothies & Snack Ideas</h4>
                                                        <p class="mb-0 text-white">Try easy breakfast and snack combinations that help keep cravings in check all day.</p> 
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
                                                        <img src="public/img/content/seminar-03.jpg" class="border-radius-10" alt="Mindful lunch choices">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Mindful Lunch Planning</h4>
                                                        <p class="mb-0 text-white">Learn how to choose meals that support steady energy and digestive comfort through the afternoon.</p> 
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
                                                        <img src="public/img/content/seminar-04.jpg" class="border-radius-10" alt="Family dinner guide">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Family-Friendly Dinners</h4>
                                                        <p class="mb-0 text-white">Create balanced evening meals that the whole family can enjoy while staying on track with wellness goals.</p> 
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
                                                        <img src="public/img/content/seminar-01.jpg" class="border-radius-10" alt="Outdoor walking">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Outdoor Movement</h4>
                                                        <p class="mb-0 text-white">Enjoy a guided outdoor session focused on walking, stretching, and fresh-air recovery.</p> 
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
                                                        <img src="public/img/content/seminar-02.jpg" class="border-radius-10" alt="Brunch ideas">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Balanced Brunch Ideas</h4>
                                                        <p class="mb-0 text-white">Discover brunch recipes that blend healthy ingredients with satisfying flavor for the weekend.</p> 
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
                                                        <img src="public/img/content/seminar-03.jpg" class="border-radius-10" alt="Recovery nutrition">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Nutrition for Recovery</h4>
                                                        <p class="mb-0 text-white">Learn the best foods to support recovery after a week of activity and prepare for the next week.</p> 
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
                                                        <img src="public/img/content/seminar-04.jpg" class="border-radius-10" alt="Rest day dinner">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Rest Day Dinner Planning</h4>
                                                        <p class="mb-0 text-white">Create nourishing dinners that support recovery, relaxation, and gentle digestion on rest days.</p> 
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
                                                        <img src="public/img/content/seminar-01.jpg" class="border-radius-10" alt="Outdoor walking">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Outdoor Movement</h4>
                                                        <p class="mb-0 text-white">Enjoy a guided outdoor session focused on walking, stretching, and fresh-air recovery.</p> 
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
                                                        <img src="public/img/content/seminar-02.jpg" class="border-radius-10" alt="Brunch ideas">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Balanced Brunch Ideas</h4>
                                                        <p class="mb-0 text-white">Discover brunch recipes that blend healthy ingredients with satisfying flavor for the weekend.</p> 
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
                                                        <img src="public/img/content/seminar-03.jpg" class="border-radius-10" alt="Recovery nutrition">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Nutrition for Recovery</h4>
                                                        <p class="mb-0 text-white">Learn the best foods to support recovery after a week of activity and prepare for the next week.</p> 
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
                                                        <img src="public/img/content/seminar-04.jpg" class="border-radius-10" alt="Rest day dinner">
                                                    </div>
                                                    <div>
                                                        <h4 class="text-secondary display-lg-25">Rest Day Dinner Planning</h4>
                                                        <p class="mb-0 text-white">Create nourishing dinners that support recovery, relaxation, and gentle digestion on rest days.</p> 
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
                    <h2 class="display-25 display-sm-20 display-md-20 display-xl-9 font-weight-600 mb-3">Make <span class="fw-bolder text-secondary"> an appointment</span></h2>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="border border-radius-10 border-color-light-black p-1-6 p-lg-2-6 z-index-9 position-relative">
                            @if (request()->boolean('submitted') || session('success'))
                                <div class="alert alert-success mb-4" role="alert">
                                    Your appointment request has been submitted successfully.
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger mb-4" role="alert">
                                    Please correct the highlighted fields and try again.
                                </div>
                            @endif

                            <form id="appointment-form" class="contact needs-validation" action="{{ route('appointment.submit') }}" method="post" novalidate>
                                @csrf
                                <div class="quform-elements">
                                    <div class="row">
                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label for="name">Your Name <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control @error('name') is-invalid @enderror" id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Your name here" required />
                                                    <div class="invalid-feedback">Please enter your name.</div>
                                                    @error('name')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label for="email">Your Email <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Your email here" required />
                                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                                    @error('email')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label for="subject">Your Subject <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control @error('subject') is-invalid @enderror" id="subject" type="text" name="subject" value="{{ old('subject') }}" placeholder="Your subject here" required />
                                                    <div class="invalid-feedback">Please enter your appointment subject.</div>
                                                    @error('subject')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <label for="phone">Contact Number</label>
                                                <div class="quform-input">
                                                    <input class="form-control @error('phone') is-invalid @enderror" id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="Your phone here" />
                                                    @error('phone')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Text input element -->
                                        <div class="col-sm-6">
                                            <div class="quform-element form-group">
                                                <label for="date">Date <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control date form_date @error('date') is-invalid @enderror" data-date-format="yyyy-mm-dd" data-link-format="yyyy-mm-dd" size="16" type="text" id="date" name="date" value="{{ old('date') }}" placeholder="Appointment date" autocomplete="off" required>
                                                    <div class="invalid-feedback">Please choose an appointment date.</div>
                                                    @error('date')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Text input element -->
                                        <div class="col-sm-6">
                                            <div class="quform-element form-group">
                                                <label for="time">Time <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <input class="form-control date form_time @error('time') is-invalid @enderror" data-date="" data-date-format="hh:ii" data-link-format="hh:ii" size="16" type="text" id="time" name="time" value="{{ old('time') }}" placeholder="Appointment time" autocomplete="off" required>
                                                    <div class="invalid-feedback">Please choose an appointment time.</div>
                                                    @error('time')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Textarea element -->
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <label for="message">Message <span class="quform-required">*</span></label>
                                                <div class="quform-input">
                                                    <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="3" placeholder="Tell us a few words" required>{{ old('message') }}</textarea>
                                                    <div class="invalid-feedback">Please enter your message.</div>
                                                    @error('message')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Textarea element -->

                                        <!-- Begin Submit button -->
                                        <div class="col-md-12">
                                            <div class="quform-submit-inner">
                                                <button class="butn border-0 g-recaptcha" type="submit" data-sitekey="6Lc_Dr4sAAAAAN2sJPLq2ZLbAJgvzJBp6rFudpDX" data-callback="onAppointmentSubmit" data-action="submit">Send Message</button>
                                            </div>
                                            <div class="quform-loading-wrap text-start"><span class="quform-loading"></span></div>
                                        </div>
                                        <!-- End Submit button -->
                                    </div>

                                </div>
                            </form>
                            <div class="position-absolute end-0 bottom-0 opacity2">
                                <img src="public/img/content/testimonial-bg.png" alt="Appointment form background decoration">
                            </div>
                        </div>
                    </div>
                </div>
                <img src="public/img/content/animation2.png" class="position-absolute bottom-5 left-0 ani-top-bottom d-none d-lg-block" alt="Decorative animation graphic">
            </div>
            <div class="bg-primary p-3 rounded-circle position-absolute top-5 right-10 z-index-3 ani-top-bottom d-none d-lg-block"></div>
            
        </section>
        <script>
            (() => {
                'use strict';

                document.querySelectorAll('.needs-validation').forEach((form) => {
                    form.addEventListener('submit', (event) => {
                        if (!form.checkValidity()) {
                            event.preventDefault();
                            event.stopPropagation();
                        }

                        form.classList.add('was-validated');
                    }, false);
                });
            })();
        </script>
@endsection
