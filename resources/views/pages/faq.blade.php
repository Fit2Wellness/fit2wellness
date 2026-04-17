@extends('layouts.app')

@section('title', 'FAQ')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>FAQ</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('faq') }}">FAQ</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
        <!-- FAQ
        ================================================== -->
        <section class="faq-section pb-0">
            <div class="container">
                <div class="row justify-content-center align-items-center mt-n1-6">
                    <div class="col-lg-6 mt-1-6 order-2 order-lg-1">
                        <div class=" position-relative me-lg-5">
                            <div class="section-heading text-start">
                                <span class="title-font text-primary display-25 display-md-23 d-block mb-1">Question Form</span>
                                <h2 class="display-25 display-sm-20 display-md-20 display-xl-9 font-weight-600 mb-3">Ask Your<span class="fw-bolder text-secondary"> Questions</span></h2>
                            </div>
                            <form class="contact quform" action="https://lifestyle.websitelayout.net/quform/contact.php" method="post" enctype="multipart/form-data" onclick="">
                                <div class="quform-elements">
                                    <div class="row">

                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <div class="quform-input">
                                                    <input class="form-control" id="name" type="text" name="name" placeholder="Your name here*" />
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <div class="quform-input">
                                                    <input class="form-control" id="email" type="text" name="email" placeholder="Your email here*" />
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <div class="quform-input">
                                                    <input class="form-control" id="subject" type="text" name="subject" placeholder="Your subject here*" />
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Text input element -->
                                        <div class="col-md-6">
                                            <div class="quform-element form-group">
                                                <div class="quform-input">
                                                    <input class="form-control" id="phone" type="text" name="phone" placeholder="Your phone here" />
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Text input element -->

                                        <!-- Begin Textarea element -->
                                        <div class="col-md-12">
                                            <div class="quform-element form-group">
                                                <div class="quform-input">
                                                    <textarea class="form-control" id="message" name="message" rows="3" placeholder="Tell us a few words*"></textarea>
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
                                                            <img src="quform/images/captcha/courier-new-light.png" alt="Captcha for form verification">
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
                        </div>
                    </div>
                    <div class="col-lg-6 mt-1-6 order-1 order-lg-2">
                        <div class="faq-image position-relative border-radius-10 overflow-hidden">
                            <img src="public/img/bg/bg-05.jpg" alt="Fit2Wellness nutrition consultation">
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-secondary p-2-2 rounded-circle position-absolute bottom-0 left-0 d-none d-xxl-block"></div>
            <div class="bg-primary p-3 rounded-circle position-absolute bottom-5 left-0 ani-top-bottom d-none d-xxl-block"></div>
        </section>
        <!-- FAQ QUESTIONS
        ================================================== -->
        <section>
            <div class="container">
                <div class="section-heading">
                    <span class="title-font text-primary display-25 display-md-23 d-block mb-1">Faq</span>
                    <h2 class="display-25 display-sm-20 display-md-20 display-xl-9 font-weight-600 mb-3">Frequently Asked<span class="fw-bolder text-secondary">  Questions</span></h2>
                </div>
                <div class="row justify-content-center mt-n1-6">
                    <div class="col-lg-6 mt-1-6">
                        <div class="accordion" id="accordion">
                            <div class="card">
                                <h2 class="card-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">How can I start a nutrition diet?</button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordion">
                                    <div class="card-body">
                                        Starting a nutrition diet at Fit2Wellness is simple. Begin with a consultation to assess your goals and preferences. We'll create a personalized meal plan focusing on balanced nutrients, portion control, and sustainable habits to support energy, weight management, and overall health.
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <h2 class="card-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">How do I get good health with nutrients?</button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordion">
                                    <div class="card-body">
                                        Good health comes from nutrient-dense foods like vegetables, fruits, lean proteins, whole grains, and healthy fats. At Fit2Wellness, we guide you to incorporate these into your diet, ensuring you get essential vitamins, minerals, and macronutrients for optimal body function, immunity, and vitality.
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <h2 class="card-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">How does your weight loss program work?</button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordion">
                                    <div class="card-body">
                                        Our weight loss programs combine personalized nutrition plans, exercise guidance, and behavioral coaching. We focus on creating a calorie deficit through balanced meals, portion control, and activity, while building habits for long-term success and preventing rebound weight gain.
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <h2 class="card-header" id="headingFour">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">How long do I need to follow the advice?</button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordion">
                                    <div class="card-body">
                                        The duration varies by individual goals. For weight loss or habit-building, we recommend 3-6 months initially, with ongoing support. At Fit2Wellness, our aim is to teach sustainable practices so you can maintain healthy habits independently for life.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mt-1-6">
                        <div class="accordion" id="accordion1">
                            <div class="card">
                                <h2 class="card-header" id="headingFive">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="true" aria-controls="collapseFive">How long will it take to get my results?</button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse show" aria-labelledby="headingFive" data-bs-parent="#accordion1">
                                    <div class="card-body">
                                        Results timeline depends on your starting point and goals. Many clients see improvements in energy and digestion within 2-4 weeks, while weight loss or fitness gains may take 1-3 months. Fit2Wellness provides regular check-ins to track progress and adjust plans.
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <h2 class="card-header" id="headingSix">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="true" aria-controls="collapseSix">What is a diet & nutrition health center?</button>
                                </h2>
                                <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#accordion1">
                                    <div class="card-body">
                                        A diet and nutrition health center like Fit2Wellness offers expert guidance on healthy eating, personalized meal plans, and wellness coaching. Established in 2025, we focus on preventive health through balanced nutrition, fitness integration, and support for sustainable lifestyle changes.
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <h2 class="card-header" id="headingSeven">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="true" aria-controls="collapseSeven">What is the natural way of improving our health?</button>
                                </h2>
                                <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#accordion1">
                                    <div class="card-body">
                                        Natural health improvement involves whole foods, regular movement, adequate sleep, and stress management. At Fit2Wellness, we emphasize nutrient-rich diets, hydration, mindfulness, and exercise to boost immunity, energy, and mental clarity without relying on processed supplements.
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <h2 class="card-header" id="headingEight">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="true" aria-controls="collapseEight">What fees do you charge?</button>
                                </h2>
                                <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#accordion1">
                                    <div class="card-body">
                                        Fees vary by service. Consultations start at affordable rates, with packages for meal plans, coaching, and programs. Contact Fit2Wellness for a personalized quote based on your needs. We offer flexible options to make wellness accessible.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <img src="public/img/content/animation1.png" class="position-absolute top-10 right-5 ani-left-right d-none d-lg-block" alt="Decorative animation graphic">
            </div>
        </section>
@endsection
