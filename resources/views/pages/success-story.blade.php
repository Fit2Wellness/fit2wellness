@extends('layouts.app')

@section('title', 'Success Stories')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Success Stories</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('success-story') }}">Success Stories</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
        <!-- SUCCESS STORY
        ================================================== -->
        <section class="success-section">
            <div class="container">
                <div class="section-heading">
                    <span class="title-font text-primary display-25 display-md-23 d-block mb-1">Change your life</span>
                    <h2 class="display-25 display-sm-20 display-md-20 display-xl-9 font-weight-600 mb-3">All our success<span class="fw-bolder text-secondary">  stories</span></h2>
                </div>
                <div class="row g-0 justify-content-center align-items-center mb-10">
                    <div class="col-md-8 order-2 order-md-1">
                        <div class="text-start success-box bg-white py-4 py-lg-5 ps-4 ps-lg-5 pe-1-6 pe-md-10 shadow">
                            <div>
                                <h4 class="text-primary mb-3">" Fit2Wellness transformed my health with personalized nutrition that made eating enjoyable and effective! "</h4>
                                <p class="mb-5">Thanks to their tailored meal plans and coaching, I lost 15 kg sustainably and feel more energetic than ever. The support was incredible throughout my journey.</p>
                                <div class="autor position-relative">
                                    <h4 class="h5">Priya Sharma</h4>
                                    <span>Weight Loss Client</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 order-1 order-md-2">
                        <div class="px-lg-8 px-xl-20">
                            <div class="success-img position-relative overflow-hidden border-radius-10">
                                <img src="public/img/content/success-story-01.jpg" alt="Priya Sharma's weight loss success story at Fit2Wellness">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-0 justify-content-center align-items-center mt-n1-6 mb-10">
                    <div class="col-md-4">
                        <div class="px-lg-8 px-xl-20">
                            <div class="success-story position-relative overflow-hidden border-radius-10">
                                <img src="public/img/content/success-story-02.jpg" alt="Ravi Kumar's fitness improvement testimonial">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="text-start success-box text-md-end bg-white py-4 py-lg-5 ps-1-6 ps-md-10 pe-4 pe-lg-5 shadow">
                            <div>
                                <h4 class="text-primary mb-3">" The fitness and performance program at Fit2Wellness boosted my stamina and strength remarkably. "</h4>
                                <p class="mb-5">Their expert guidance on workouts and nutrition helped me achieve my fitness goals faster than I imagined. Highly recommend for anyone serious about health.</p>
                                <div class="autor odd position-relative">
                                    <h4 class="h5">Ravi Kumar</h4>
                                    <span>Fitness Enthusiast</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-0 justify-content-center align-items-center mt-n1-6 mb-10">
                    <div class="col-md-8 order-2 order-md-1">
                        <div class="text-start success-box bg-white py-4 py-lg-5 ps-4 ps-lg-5 pe-1-6 pe-md-10 shadow">
                            <div>
                                <h4 class="text-primary mb-3">" Fit2Wellness helped me balance my body and mind, leading to better sleep and reduced stress. "</h4>
                                <p class="mb-5">Their holistic approach with nutrition and wellness coaching made a huge difference in my daily life. I feel more focused and happier overall.</p>
                                <div class="autor position-relative">
                                    <h4 class="h5">Anjali Patel</h4>
                                    <span>Wellness Client</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 order-1 order-md-2">
                        <div class="px-lg-8 px-xl-20">
                            <div class="success-img position-relative overflow-hidden border-radius-10">
                                <img src="public/img/content/success-story-03.jpg" alt="Anjali Patel's wellness transformation story">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-0 justify-content-center align-items-center mt-n1-6">
                    <div class="col-md-4">
                        <div class="px-lg-8 px-xl-20">
                            <div class="success-story position-relative overflow-hidden border-radius-10">
                                <img src="public/img/content/success-story-04.jpg" alt="Vikram Singh's healthy lifestyle success">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="text-start success-box text-md-end bg-white py-4 py-lg-5 ps-1-6 ps-md-10 pe-4 pe-lg-5 shadow">
                            <div>
                                <h4 class="text-primary mb-3">" Adopting healthy daily habits through Fit2Wellness has improved my digestion and energy levels significantly. "</h4>
                                <p class="mb-5">Their practical meal plans and lifestyle tips are easy to follow and have made healthy eating a part of my routine. Grateful for the positive change!</p>
                                <div class="autor odd position-relative">
                                    <h4 class="h5">Vikram Singh</h4>
                                    <span>Nutrition Client</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
@endsection
