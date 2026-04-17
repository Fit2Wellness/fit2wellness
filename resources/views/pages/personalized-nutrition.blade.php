@extends('layouts.app')

@section('title', 'Personalized Nutrition')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Personalized Nutrition</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('personalized-nutrition') }}">Personalized Nutrition</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
        <!-- PERSONALIZED NUTRITION
        ================================================== -->
        <section>
            <div class="container">
                <div class="row">
                    <!-- service left -->
                    <div class="col-lg-8 mb-2-9 mb-lg-0">
                        <div>
                            <img class="mb-2-6 border-radius-10" src="public/img/services/service-detail-02.jpg" alt="Personalized nutrition service illustration">
                            <h3 class="h4 mb-3">Personalized Nutrition</h3>
                            <p class="w-95">
                                Personalized nutrition involves tailoring dietary recommendations to an individual's unique genetic makeup, lifestyle, health goals, and preferences. Unlike generic diets, this approach ensures that nutrition plans are customized to optimize health, prevent diseases, and enhance overall wellbeing.
                            </p>
                            <p class="w-95">
                                Our experts assess factors such as age, gender, activity level, medical history, and food sensitivities to create bespoke meal plans. This method promotes sustainable eating habits, improves nutrient absorption, and supports long-term health outcomes.
                            </p>
                            <div class="row mb-2-2">
                                <div class="col-lg-12">
                                    <h3 class="mb-3">Why Is It Best?</h3>
                                    <p class="w-95 mb-1-9">Personalized nutrition stands out because it addresses individual differences, leading to more effective results. By considering personal data, it helps in achieving specific goals like weight management, energy boost, or managing chronic conditions, making it superior to one-size-fits-all approaches.</p>
                                    
                                    <div class="row mt-n1-9 align-items-center">
                                        <div class="col-xl-6 order-2 order-xl-1 mt-1-9">
                                            <div>
                                                <div class="d-flex mb-1-9">
                                                    <div class="flex-shrink-0">
                                                        <div class="about-icon">
                                                            <img src="public/img/icons/icon-13.png" alt="Heart healthy icon">
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h4 class="h5">Heart Healthy</h4>
                                                        <p class="mb-0">Focuses on foods that support cardiovascular health, reducing cholesterol and blood pressure through balanced, nutrient-rich diets.</p>
                                                    </div>
                                                </div>
                                                <div class="d-flex mb-1-9">
                                                    <div class="flex-shrink-0">
                                                        <div class="about-icon">
                                                            <img src="public/img/icons/icon-14.png" alt="Diabetic icon">
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h4 class="h5">Diabetic</h4>
                                                        <p class="mb-0">Tailored plans to manage blood sugar levels with appropriate carbohydrate intake and glycemic control.</p>
                                                    </div>
                                                </div>
                                                <div class="d-flex mb-1-9">
                                                    <div class="flex-shrink-0">
                                                        <div class="about-icon">
                                                            <img src="public/img/icons/icon-16.png" alt="Low sodium icon">
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h4 class="h5">Low Sodium</h4>
                                                        <p class="mb-0">Emphasizes low-sodium options to protect heart health and reduce the risk of hypertension.</p>
                                                    </div>
                                                </div>
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0">
                                                        <div class="about-icon">
                                                            <img src="public/img/icons/icon-15.png" alt="Low carb icon">
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h4 class="h5">Low Carb</h4>
                                                        <p class="mb-0">Designed to limit carbohydrates for weight loss, improved insulin sensitivity, and metabolic health.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 order-1 order-xl-2 mt-1-9">
                                            <div>
                                                <img src="public/img/content/about-04.jpg" class="border-radius-10" alt="Nutrition benefits illustration">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--
                            <h3 class="h4 mb-3">Our Nutrition Trainer</h3>
                            <p class="mb-1-9 w-lg-95">Our certified nutrition trainers specialize in personalized plans that consider how nutrients interact with your body's unique needs. From initial assessment to ongoing support, we guide you through consumption, absorption, and utilization of nutrients for optimal health, growth, and disease prevention.</p>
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
                                                <img src="public/img/team/team-01.jpg" alt="Daniel Hook profile">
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
                                                <a href="#!" class="card-icon fab fa-instagram"></a>
                                            </div>
                                            <a href="#!" class="card-inner-img position-relative overflow-hidden">
                                                <img src="public/img/team/team-02.jpg" alt="Holly Parent profile">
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
                                                <img src="public/img/team/team-03.jpg" alt="Jona Johnson profile">
                                            </a>
                                        </div>
                                        <div class="card-body text-center py-4">
                                            <h3 class="mb-1 display-29 display-sm-28"><a href="team-details.html">Jona Johnson</a></h3>
                                            <p class="mb-0">General Nutrition</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            -->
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
                                        <li class="active"><a href="{{route('personalized-nutrition')}}">Personalized Nutrition</a></li>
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
                                    <img src="public/img/content/service-banner.jpg" class="border-top-radius-10" alt="Service banner">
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
