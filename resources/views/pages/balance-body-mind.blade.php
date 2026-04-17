@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Balance Body & Mind</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('balance-body-mind') }}">Balance Body & Mind</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
        <!-- BALANCE BODY & MIND
        ================================================== -->
        <section>
            <div class="container">
                <div class="row">
                    <!-- service right -->
                    <div class="col-lg-8 mb-2-9 mb-lg-0">
                        <div>
                            <div class="position-relative balance-section">
                                <img src="public/img/services/service-detail-01.jpg" class="mb-10 border-radius-10" alt="...">
                                <h3 class="display-29 display-sm-26 display-lg-23 mb-0">How To Balance Body And Mind</h3>
                            </div>
                            <p class="w-95">
                                Achieving balance between body and mind is essential for overall wellness. It involves nurturing physical health through proper nutrition, exercise, and rest, while also cultivating mental clarity through mindfulness and stress management. By integrating these practices, you can enhance your energy levels, reduce stress, and improve your quality of life.
                            </p>
                            <p class="w-95">
                                Our approach focuses on holistic strategies that promote harmony between your physical and mental states. This includes personalized nutrition plans, regular physical activity, and techniques to foster mental resilience, ensuring you feel balanced and empowered in daily life.
                            </p>
                            <div>
                                <h3 class="h4 mb-3">Our Strategies</h3>
                                <p class="w-95 mb-5">Nutrition plays a key role in balancing body and mind by providing the essential nutrients needed for brain function and physical vitality. We emphasize whole foods, mindful eating, and tailored plans to support your unique needs.</p>
                                <div class="row mt-n1-9 mb-1-6">
                                    <div class="col-sm-4 mt-1-9">
                                        <div class="text-center">
                                            <img src="public/img/icons/icon-06.png" class="mb-3 bg-primary p-3 border-radius-10" alt="...">
                                            <h4 class="display-29 display-md-28 mb-3">Regular Exercise</h4>
                                            <p class="mb-0">Incorporate daily physical activity to boost endorphins, improve mood, and strengthen the body-mind connection.</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mt-1-9">
                                        <div class="text-center">
                                            <img src="public/img/icons/icon-05.png" class="mb-3 bg-primary p-3 border-radius-10" alt="...">
                                            <h4 class="display-29 display-md-28 mb-3">Meditation</h4>
                                            <p class="mb-0">Practice mindfulness meditation to reduce stress, enhance focus, and promote mental clarity.</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mt-1-9">
                                        <div class="text-center">
                                            <img src="public/img/icons/icon-08.png" class="mb-3 bg-primary p-3 border-radius-10" alt="...">
                                            <h4 class="display-29 display-md-28 mb-3">Do More Yoga</h4>
                                            <p class="mb-0">Engage in yoga to improve flexibility, balance, and inner peace through breath and movement.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row align-items-xl-center">
                                <h3>Key Benefits</h3>
                                <p>Balancing body and mind through nutrition and wellness practices leads to improved health outcomes, including better mental health, sustained energy, and overall vitality.</p>
                                <div class="col-md-6 mb-1-6 mb-md-0">
                                    <div>
                                       <img src="public/img/content/balance-body-mind.jpg" class="border-radius-10" alt="..."> 
                                    </div>
                                    <div class="px-md-4 py-4">
                                        <ul class="list-style2 mb-0">
                                            <h3 class="h4 mb-3">About Mind</h3>
                                            <li>Enhanced mental clarity</li>
                                            <li>Reduced stress and anxiety</li>
                                            <li>Improved focus and concentration</li>
                                            <li>Better emotional regulation</li>
                                            <li>Increased mindfulness</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div>
                                       <img src="public/img/content/balance-body-mind2.jpg" class="border-radius-10" alt="..."> 
                                    </div>
                                    <div class="px-md-4 py-4">
                                        <ul class="list-style2 mb-0">
                                            <h3 class="h4 mb-3">About Body</h3>
                                            <li>Boosted physical energy</li>
                                            <li>Improved digestion and metabolism</li>
                                            <li>Strengthened immune system</li>
                                            <li>Better sleep quality</li>
                                            <li>Enhanced muscle tone and flexibility</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end service right -->

                    <!-- service left -->
                    <div class="col-lg-4">
                        <div class="service-details-sidebar ps-lg-1-6">
                            <aside class="widget widget-nav-menu">
                                <h4 class="widget-title title-font text-primary">Our Services</h4>
                                <div class="widget-body">
                                    <ul class="list-style3">
                                        <li class="active"><a href="{{route('balance-body-mind')}}">Balance Body & Mind</a></li>
                                        <li><a href="{{route('personalized-nutrition')}}">Personalized Nutrition</a></li>
                                        <li><a href="{{route('fitness-performance')}}">Fitness & Performance</a></li>
                                        <li><a href="{{route('healthy-daily-life')}}">Healthy Daily Life</a></li>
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
                                    <img src="public/img/content/service-banner.jpg" class="border-top-radius-10" alt="...">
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
                    <!-- end service left -->
                    
                    

                    
                </div>
            </div>
        </section>
@endsection
