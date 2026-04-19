@extends('layouts.app')

@section('title', 'Appointment')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Appointment</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('appointment') }}">Appointment</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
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
