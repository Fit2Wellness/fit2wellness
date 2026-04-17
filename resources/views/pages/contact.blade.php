@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Contact Us</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="index.html">Home</a></li>
                                <li><a href="#!">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
		<!-- CONTACT FORM
        ================================================== -->
        <section>
            <div class="container">
                <div class="section-heading">
                    <span class="title-font text-primary display-25 display-md-23 d-block mb-1">Quick contact</span>
                    <h2 class="display-25 display-sm-20 display-md-20 display-xl-9 font-weight-600 mb-3">Get In Touch<span class="fw-bolder text-secondary"> With Us</span></h2>
                </div>
            </div>
                
            <div class="container">
                <div class="row g-0">
                    <div class="col-lg-5 bg-img cover-background primary-overlay d-table" data-overlay-dark="9" data-background="public/img/content/contact-image.jpg">
                        <div class="px-5 px-lg-10 py-5 py-lg-0 d-table-cell align-middle position-relative z-index-1">
                            <div class="d-flex mb-4 pb-3 border-bottom border-color-light-white">
                                <div class="flex-shrink-0 mt-2">
                                    <i class="fas fa-phone-alt text-white fs-2"></i>
                                </div>
                                <div class="flex-grow-1 ms-4">
                                    <h3 class="h5 text-white">Phone Number</h3>
                                    <span class="text-white d-block mb-1">+91 8667200540</span>
                                </div>
                            </div>
                            <div class="d-flex mb-4 pb-3 border-bottom border-color-light-white">
                                <div class="flex-shrink-0 mt-2">
                                    <i class="far fa-envelope-open text-white fs-2"></i>
                                </div>
                                <div class="flex-grow-1 ms-4">
                                    <h3 class="h5 text-white">Email Address</h3>
                                    <span class="text-white d-block mb-1">support@fit2wellness.in</span>
                                </div>
                            </div>
                            <div class="d-flex mb-4 pb-3 border-bottom border-color-light-white">
                                <div class="flex-shrink-0 mt-2">
                                    <i class="fas fa-map-marker-alt text-white fs-2"></i>
                                </div>
                                <div class="flex-grow-1 ms-4">
                                    <h3 class="h5 text-white">Loaction</h3>
                                    <address class="text-white d-block mb-0 w-md-80 w-xl-70">No 101, A-1, Mgr Nagar, Edayarpalayam, Coimbatore, Tamil Nadu 641025</address>
                                </div>
                            </div>
                            <ul class="contact-social-icons">
                                <li>
                                    <a href="#!"><i class="fab fa-facebook-f"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-youtube"></i></a>
                                </li>
                                <li>
                                    <a href="#!"><i class="fab fa-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="p-2-2 p-lg-2-9 shadow h-100">
                            <h2 class="mb-4">Get In Touch</h2>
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
                                                <button class="butn border-0 g-recaptcha" type="submit" data-sitekey="6Le4srwsAAAAAPrjRjc8TTEwvz7Peik-UEgAaS_K" data-callback="onAppointmentSubmit" data-action="submit">Send Message</button>
                                            </div>
                                            <div class="quform-loading-wrap text-start"><span class="quform-loading"></span></div>
                                        </div>
                                        <!-- End Submit button -->
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </section>    
        <iframe class="map-h520" id="gmap_canvas" src="https://www.google.com/maps/embed?pb=!1m27!1m12!1m3!1d125312.86400404194!2d76.8430383108629!3d11.036601066331135!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m12!3e6!4m4!1s0x3ba859a0f3ec67b5%3A0xf8099dcd775088c8!3m2!1d11.036612199999999!2d76.9254402!4m5!1s0x3ba859a0f3ec67b5%3A0xf8099dcd775088c8!2sNo%20101%2C%20A-1%2C%20Mgr%20Nagar%2C%20Edayarpalayam%2C%20Coimbatore%2C%20Tamil%20Nadu%20641025!3m2!1d11.036612199999999!2d76.9254402!5e0!3m2!1sen!2sin!4v1761273992736!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        <!--<iframe class="map-h520" id="gmap_canvas" src="https://maps.google.com/maps?q=london&amp;t=&amp;z=13&amp;ie=UTF8&amp;iwloc=&amp;output=embed"></iframe>-->     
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
