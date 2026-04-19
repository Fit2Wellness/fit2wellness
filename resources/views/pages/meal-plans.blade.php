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
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('meal-plans') }}">Meal Plans</a></li>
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
                            <p class="mb-4 display-sm-28">Our meal plans are designed to support balanced nutrition, sustained energy, and everyday convenience. Each plan includes wholesome recipes, portion guidance, and practical tips for healthier eating.</p>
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
                            <a href="{{ route('about-us') }}" class="butn secondary">Read More</a>
                        </div>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2 mt-1-6">
                        <div class="position-relative">
                            <div class="row mt-n1-6 align-items-center">
                                <div class="col-6 mt-1-6">
                                    <div class="meal-plan overflow-hidden border-radius-10">
                                        <img src="public/img/content/about-05.jpg" class="border-radius-10 img-01" alt="Healthy meal planning">
                                    </div>
                                </div>
                                <div class="col-6 mt-1-6">
                                    <div class="meal-plan overflow-hidden border-radius-10">
                                        <img src="public/img/content/about-06.jpg" class="border-radius-10 img-02" alt="Balanced diet">
                                    </div>
                                    <div class="bg-primary mt-1-6 border-radius-10 p-3 p-sm-4 d-none d-sm-block">
                                        <h3 class="text-white display-28 display-xl-23">Clean Nutrition</h3>
                                        <p class="mb-0 text-white display-30 display-xl-29">Smart meal plans built for real life and long-term wellbeing.</p>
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
                    <p class="mb-0 w-md-80 w-lg-70 w-xl-50 mx-auto">Choose a weekly meal plan designed to keep you nourished and energized with simple, wholesome meals for breakfast, lunch, snacks and dinner.</p>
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
                                        <h6>Snacks</h6>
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
                                                    <img src="public/img/content/Salad-01.jpg" class="border-radius-10" alt="Veggie omelette bowl">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 ps-lg-5 mt-1-6">
                                            <h4>Veggie Omelette Bowl</h4>
                                            <p>A protein-rich breakfast with eggs, spinach, tomatoes and mushrooms to start your day with steady energy.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">420 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>22 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>28 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>24 g</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-n1-6 g-0 justify-content-center align-items-center mb-1-6 mb-md-2-2 mb-xl-2-8">
                                        <div class="col-lg-6 pe-lg-5 mt-1-6 order-2 order-lg-1">
                                            <h4>Greek Yogurt Parfait</h4>
                                            <p>Greek yogurt topped with berries, nuts and seeds for a balanced meal that supports digestion and fullness.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">320 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>36 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>20 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>12 g</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mt-1-6 order-1 order-lg-2">
                                            <div class="meal-detail position-relative overflow-hidden border-radius-10">
                                                <div class="meal-story">
                                                    <img src="public/img/content/salad-02.jpg" class="border-radius-10" alt="Greek yogurt parfait">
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
                                                    <img src="public/img/content/salad-03.jpg" class="border-radius-10" alt="Grilled chicken salad">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 ps-lg-5 mt-1-6">
                                            <h4>Grilled Chicken Salad</h4>
                                            <p>Lean chicken breast with mixed greens, quinoa and a light lemon dressing for a satisfying midday meal.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">520 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>40 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>38 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>18 g</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-n1-6 g-0 justify-content-center align-items-center mb-1-6 mb-md-2-2 mb-xl-2-8">
                                        <div class="col-lg-6 pe-lg-5 mt-1-6 order-2 order-lg-1">
                                            <h4>Avocado Quinoa Bowl</h4>
                                            <p>A nourishing bowl with avocado, roasted vegetables, and quinoa to keep your afternoon balanced and energized.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">580 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>55 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>22 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>24 g</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mt-1-6 order-1 order-lg-2">
                                            <div class="meal-detail position-relative overflow-hidden border-radius-10">
                                                <div class="meal-story">
                                                    <img src="public/img/content/salad-04.jpg" class="border-radius-10" alt="Avocado quinoa bowl">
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
                                                    <img src="public/img/content/salad-05.jpg" class="border-radius-10" alt="Fruit & nut mix">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 ps-lg-5 mt-1-6">
                                            <h4>Fresh Fruit & Nut Mix</h4>
                                            <p>A quick snack with seasonal fruit, walnuts, and almonds to keep hunger at bay between meals.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">250 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>28 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>6 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>14 g</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-n1-6 g-0 justify-content-center align-items-center mb-1-6 mb-md-2-2 mb-xl-2-8">
                                        <div class="col-lg-6 pe-lg-5 mt-1-6 order-2 order-lg-1">
                                            <h4>Roasted Chickpea Snack</h4>
                                            <p>Crunchy chickpeas seasoned with herbs for a high-fiber snack that supports fullness and digestion.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">220 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>30 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>10 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>8 g</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mt-1-6 order-1 order-lg-2">
                                            <div class="meal-detail position-relative overflow-hidden border-radius-10">
                                                <div class="meal-story">
                                                    <img src="public/img/content/salad-06.jpg" class="border-radius-10" alt="Roasted chickpea snack">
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
                                                    <img src="public/img/content/salad-07.jpg" class="border-radius-10" alt="Salmon with quinoa">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 ps-lg-5 mt-1-6">
                                            <h4>Salmon with Quinoa</h4>
                                            <p>Lean salmon, quinoa and roasted vegetables deliver protein, healthy fats, and a nourishing dinner option.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">610 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>45 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>36 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>24 g</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-n1-6 g-0 justify-content-center align-items-center mb-1-6 mb-md-2-2 mb-xl-2-8">
                                        <div class="col-lg-6 pe-lg-5 mt-1-6 order-2 order-lg-1">
                                            <h4>Vegetable Stir-Fry</h4>
                                            <p>A colorful mix of vegetables, lean protein, and a light sauce that supports recovery and restful sleep.</p>
                                            <div class="mt-3">
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Calories</h4>
                                                    <span class="seprator"></span>
                                                    <span class="text-muted font-weight-600">470 kcal</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Carbohydrates</h4>
                                                    <span class="seprator"></span>
                                                    <span>50 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Protein</h4>
                                                    <span class="seprator"></span>
                                                    <span>22 g</span>
                                                </div>
                                                <div class="nutritional-info">
                                                    <h4 class="h6 mb-0">Fat</h4>
                                                    <span class="seprator"></span>
                                                    <span>16 g</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mt-1-6 order-1 order-lg-2">
                                            <div class="meal-detail position-relative overflow-hidden border-radius-10">
                                                <div class="meal-story">
                                                    <img src="public/img/content/salad-08.jpg" class="border-radius-10" alt="Vegetable stir-fry">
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
            <img src="public/img/content/animation2.png" class="position-absolute bottom-5 right-5 ani-top-bottom d-none d-xl-block" alt="animation graphic">
            <img src="public/img/content/animation3.png" class="position-absolute left-0 top-15 ani-left-right d-none d-xl-block" alt="animation graphic">
        </section>
@endsection
