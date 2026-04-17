@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- PAGE TITLE
        ================================================== -->
        <section class="page-title-section bg-img cover-background" data-overlay-dark="55" data-background="public/img/bg/bg-03.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h1>Meal Plans</h1>
                        <div class="breadcrumb">
                            <ul>
                                <li><a href="index.html">Home</a></li>
                                <li><a href="#!">Meal Plans</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-transparent border-width-2 border-solid border-secondary p-3 d-sm-inline-block rounded-circle position-absolute bottom-10 left-5 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-secondary p-1-6 d-lg-block rounded-circle position-absolute top-25 right-25 ani-top-bottom d-none z-index-3"></div>
            <div class="bg-white p-2 d-sm-inline-block rounded-circle position-absolute top-40 left-25 ani-left-right d-none z-index-3"></div>
        </section>
		<!-- MEAL PLANS INFO
        ================================================== -->
        <section class="pb-0 meal-about-section">
            <div class="container">
                <div class="row align-items-center mt-n1-6">
                    <div class="col-lg-6 order-2 mt-1-6 order-lg-1">
                        <div class="pe-lg-1-6 pe-xl-10">
                            <h2 class="display-25 display-sm-20 display-md-20 display-xl-9 font-weight-600 mb-3">Meal plans for a healthy<span class="fw-bolder text-secondary"> diet and lifestyle</span></h2>
                            <p class="mb-4 display-sm-28">We connect natural and organic product sellers and buyers.We find the best organic product manufacturers and suppliers. </p>
                            <div class="mb-2-2">
                                <div class="progress-text">
                                    <div class="row mb-2">
                                        <div class="col-6">Healthy</div>
                                        <div class="col-6 text-end">90%</div>
                                    </div>
                                </div>
                                <div class="custom-progress progress mb-3">
                                    <div class="animated custom-bar progress-bar slideInLeft bg-primary" style="width:90%" aria-valuemax="100" aria-valuemin="0" aria-valuenow="10" role="progressbar"></div>
                                </div>
                                <div class="progress-text">
                                    <div class="row mb-2">
                                        <div class="col-6">Full nutrition</div>
                                        <div class="col-6 text-end">95%</div>
                                    </div>
                                </div>
                                <div class="custom-progress progress mb-4">
                                    <div class="animated custom-bar progress-bar slideInLeft bg-primary" style="width:95%" aria-valuemax="100" aria-valuemin="0" aria-valuenow="10" role="progressbar"></div>
                                </div>
                            </div>
                            <a href="about-us.html" class="butn secondary">Read More</a>
                        </div>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2 mt-1-6">
                        <div class="position-relative">
                            <div class="row mt-n1-6 align-items-center">
                                <div class="col-6 mt-1-6">
                                    <div class="meal-plan overflow-hidden border-radius-10">
                                        <img src="public/img/content/about-05.jpg" class="border-radius-10 img-01" alt="...">
                                    </div>
                                </div>
                                <div class="col-6 mt-1-6">
                                    <div class="meal-plan overflow-hidden border-radius-10">
                                        <img src="public/img/content/about-06.jpg" class="border-radius-10 img-02" alt="...">
                                    </div>
                                    <div class="bg-primary mt-1-6 border-radius-10 p-3 p-sm-4 d-none d-sm-block">
                                        <h3 class="text-white display-28 display-xl-23">Food License</h3>
                                        <p class="mb-0 text-white display-30 display-xl-29">Composition totals is very clean with nutrition.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
		<!-- MEAL PLANS
        ================================================== -->
        <section class="meal-section">
            <div class="container">
                <div class="section-heading">
                    <span class="title-font text-primary display-25 display-md-23 d-block mb-1">Our meal plan</span>
                    <h2 class="display-25 display-sm-20 display-md-20 display-xl-9 font-weight-600 mb-3">Our weekly<span class="fw-bolder text-secondary"> meal plan</span></h2>
                    <p class="mb-0 w-md-80 w-lg-70 w-xl-50 mx-auto">We connect buyers and sellers of natural, organic, environmentally sound products. We find the best suppliers and makers of natural and organic products.</p>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-10">
                        <div class="horizontaltab tab-style1">
                            <ul class="resp-tabs-list hor_1">
                                <li>
                                    <div class="tab-box">
                                        <h6>Breakfast</h6>
                                    </div>
                                </li>
                                <li>
                                    <div class="tab-box">
                                        <h6>Lunch</h6>
                                    </div>
                                </li>
                                <li>
                                    <div class="tab-box">
                                        <h6>Snakes</h6>
                                    </div>
                                </li>
                                <li>
                                    <div class="tab-box">
                                        <h6>Dinner</h6>
                                    </div>
                                </li>
                            </ul>
                            <div class="resp-tabs-container hor_1">
                                <div>
                                    <div class="row mt-n1-6 g-0 justify-content-center align-items-center mb-1-6 mb-md-2-2 mb-xl-2-8">
                                        <div class="col-lg-6 mt-1-6">
                                            <div class="meal-detail position-relative overflow-hidden border-radius-10">
                                                <div class="meal-story">
                                                    <img src="public/img/content/Salad-01.jpg" class="border-radius-10" alt="...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 ps-lg-5 mt-1-6">
                                            <h4>Mushroom bucatini</h4>
                                            <p>Healthy desserts shockingly high in protein. A natural way of improving your health.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">1020 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>120 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>56 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>27 g</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-n1-6 g-0 justify-content-center align-items-center mb-1-6 mb-md-2-2 mb-xl-2-8">
                                        <div class="col-lg-6 pe-lg-5 mt-1-6 order-2 order-lg-1">
                                            <h4>Greek green salad</h4>
                                            <p>Healthy desserts shockingly high in protein. A natural way of improving your health.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">1000 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>110 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>39 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>05 g</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mt-1-6 order-1 order-lg-2">
                                            <div class="meal-detail position-relative overflow-hidden border-radius-10">
                                                <div class="meal-story">
                                                    <img src="public/img/content/salad-02.jpg" class="border-radius-10" alt="...">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="row mt-n1-6 g-0 justify-content-center align-items-center mb-1-6 mb-md-2-2 mb-xl-2-8">
                                        <div class="col-lg-6 mt-1-6">
                                            <div class="meal-detail position-relative overflow-hidden border-radius-10">
                                                <div class="meal-story">
                                                    <img src="public/img/content/salad-03.jpg" class="border-radius-10" alt="...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 ps-lg-5 mt-1-6">
                                            <h4>Greek Salad</h4>
                                            <p>Healthy desserts shockingly high in protein. A natural way of improving your health.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">900 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>100 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>52 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>02 g</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-n1-6 g-0 justify-content-center align-items-center mb-1-6 mb-md-2-2 mb-xl-2-8">
                                        <div class="col-lg-6 pe-lg-5 mt-1-6 order-2 order-lg-1">
                                            <h4>Mix Fruits Honey</h4>
                                            <p>Healthy desserts shockingly high in protein. A natural way of improving your health.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">1010 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>80 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>90 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>10 g</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mt-1-6 order-1 order-lg-2">
                                            <div class="meal-detail position-relative overflow-hidden border-radius-10">
                                                <div class="meal-story">
                                                    <img src="public/img/content/salad-04.jpg" class="border-radius-10" alt="...">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="row mt-n1-6 g-0 justify-content-center align-items-center mb-1-6 mb-md-2-2 mb-xl-2-8">
                                        <div class="col-lg-6 mt-1-6">
                                            <div class="meal-detail position-relative overflow-hidden border-radius-10">
                                                <div class="meal-story">
                                                    <img src="public/img/content/salad-05.jpg" class="border-radius-10" alt="...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 ps-lg-5 mt-1-6">
                                            <h4>Lemon corns</h4>
                                            <p>Healthy desserts shockingly high in protein. A natural way of improving your health.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">1030 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>70 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>30 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>01 g</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-n1-6 g-0 justify-content-center align-items-center mb-1-6 mb-md-2-2 mb-xl-2-8">
                                        <div class="col-lg-6 pe-lg-5 mt-1-6 order-2 order-lg-1">
                                            <h4>Makhana</h4>
                                            <p>Healthy desserts shockingly high in protein. A natural way of improving your health.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">1011 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>47 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>43 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>10 g</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mt-1-6 order-1 order-lg-2">
                                            <div class="meal-detail position-relative overflow-hidden border-radius-10">
                                                <div class="meal-story">
                                                    <img src="public/img/content/salad-06.jpg" class="border-radius-10" alt="...">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="row mt-n1-6 g-0 justify-content-center align-items-center mb-1-6 mb-md-2-2 mb-xl-2-8">
                                        <div class="col-lg-6 mt-1-6">
                                            <div class="meal-detail position-relative overflow-hidden border-radius-10">
                                                <div class="meal-story">
                                                    <img src="public/img/content/salad-07.jpg" class="border-radius-10" alt="...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 ps-lg-5 mt-1-6">
                                            <h4>Mix vegetable salad</h4>
                                            <p>Healthy desserts shockingly high in protein. A natural way of improving your health.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">1000 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>50 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>26 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>03 g</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-n1-6 g-0 justify-content-center align-items-center mb-1-6 mb-md-2-2 mb-xl-2-8">
                                        <div class="col-lg-6 pe-lg-5 mt-1-6 order-2 order-lg-1">
                                            <h4>Mexican salad</h4>
                                            <p>Healthy desserts shockingly high in protein. A natural way of improving your health.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">1030 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>80 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>51 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>06 g</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mt-1-6 order-1 order-lg-2">
                                            <div class="meal-detail position-relative overflow-hidden border-radius-10">
                                                <div class="meal-story">
                                                    <img src="public/img/content/salad-08.jpg" class="border-radius-10" alt="...">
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
            <img src="public/img/content/animation2.png" class="position-absolute bottom-5 right-5 ani-top-bottom d-none d-xl-block" alt="...">
            <img src="public/img/content/animation3.png" class="position-absolute left-0 top-15 ani-left-right d-none d-xl-block" alt="...">
        </section>
@endsection