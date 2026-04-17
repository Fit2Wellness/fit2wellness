@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Support & Motivation</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('support-motivation') }}">Support & Motivation</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
        <!-- SUPPORT & MOTIVATION
        ================================================== -->
        <section>
            <div class="container">
                <div class="row">
                     <!-- service left -->
                    <div class="col-lg-8 mb-2-9 mb-lg-0">
                        <div>
                            <div class="mb-1-9">
                                <img src="public/img/services/service-detail-05.jpg" class="border-radius-10" alt="Support and motivation">
                            </div>
                            <h3 class="h4 mb-3">Support & Motivation</h3>
                            <p class="w-95">
                                True progress comes from combining expert guidance with ongoing motivation. Our support and motivation services help you stay committed to your wellness journey by creating structure, tracking progress, and reinforcing positive habits.
                            </p>
                            <p class="w-95">
                                We help clients build confidence, maintain consistency, and stay focused through regular check-ins, emotional support, and practical tools. This makes healthy changes more sustainable and easier to continue over time.
                            </p>
                            <div class="row mb-1-6 mt-n1-6">
                                <div class="col-sm-4 mt-1-6">
                                    <img src="public/img/content/support-motivation-01.jpg" class="border-radius-10 w-100" alt="Motivation coaching">
                                </div>
                                <div class="col-sm-4 mt-1-6">
                                    <div>
                                        <img src="public/img/content/support-motivation-02.jpg" class="border-radius-10 w-100" alt="Wellness support">
                                    </div>
                                </div>
                                <div class="col-sm-4 mt-1-6">
                                    <div>
                                        <img src="public/img/content/support-motivation-03.jpg" class="border-radius-10 w-100" alt="Health encouragement">
                                    </div>
                                </div>
                            </div>
                            <p class="w-95">
                                Support and motivation are essential for lasting change. When you have an accountability partner and a plan tailored to your needs, you are more likely to overcome obstacles, stay energized, and reach your health goals.
                            </p>
                            <h3 class="h4 mb-3">Our Strategies</h3>
                            <p class="w-95">We combine personalized coaching with mindset tools, habit-building techniques, and progress tracking. This helps you stay motivated through every step of your journey, whether you are improving nutrition, increasing activity, or managing stress.</p>
                            <div class="row mb-1-6">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <ul class="list-style2 mb-0">
                                        <li>Personal goal setting</li>
                                        <li>Habit coaching and consistency</li>
                                        <li>Regular progress reviews</li>
                                    </ul>
                                </div>
                                <div class="col-sm-6">
                                    <ul class="list-style2 mb-3 mb-sm-0">
                                        <li>Accountability and encouragement</li>
                                        <li>Nutrition and activity support</li>
                                        <li>Stress management guidance</li>
                                    </ul>
                                </div>
                            </div>
                            <blockquote class="blog-blockquote bg-primary text-white p-5 border-radius-10 mb-2-2">
                                <p class="title-font">"Working with the Fit2Wellness team helped me stay focused and build healthy habits that finally lasted."</p>
                                <cite>– Satisfied Client</cite>
                            </blockquote>
                            <div>
                                <h3 class="h4 mb-4">Frequently Asked Questions</h3>
                                <div class="accordion" id="accordion">
                                    <div class="card">
                                        <h2 class="card-header" id="headingOne">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">How can I start a nutrition diet?</button>
                                        </h2>
                                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordion">
                                            <div class="card-body">
                                                We begin with a consultation to understand your lifestyle, goals, and preferences. From there, we build a practical nutrition plan that fits your routine and helps you develop lasting healthy habits.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <h2 class="card-header" id="headingTwo">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">What fees do you charge?</button>
                                        </h2>
                                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordion">
                                            <div class="card-body">
                                                Our pricing depends on the level of coaching and support you choose. We offer flexible packages for one-on-one coaching, ongoing check-ins, and full wellness programs designed to fit different budgets.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <h2 class="card-header" id="headingThree">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">How does your weight loss program work?</button>
                                        </h2>
                                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordion">
                                            <div class="card-body">
                                                Our weight loss program pairs personalized nutrition with sustainable activity and mindset coaching. We focus on healthy meal choices, realistic goals, and building habits that support long-term success.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <h2 class="card-header" id="headingFour">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">How long do I need to follow the advice?</button>
                                        </h2>
                                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordion">
                                            <div class="card-body">
                                                Healthy habits become more effective over time. We recommend following the plan until your goals are met, then continuing with maintenance guidance to keep your results and stay motivated.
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
                                        <li class="active"><a href="{{route('support-motivation')}}">Support & Motivation</a></li>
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
                                    <img src="public/img/content/service-banner.jpg" class="border-top-radius-10" alt="Support service banner">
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
