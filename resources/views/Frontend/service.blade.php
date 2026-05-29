
@extends('Frontend.layouts.app')
@section('content')

        <!-- start of breadcumb-section -->
        <div class="wpo-breadcumb-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="wpo-breadcumb-wrap">
                            <h2>Service</h2>
                            <ul>
                                <li><a href="{{ url('/') }}">Home</a></li>
                                <li><span>Service</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end of wpo-breadcumb-section-->

        <!-- start of wpo-service-section -->
        <section class="wpo-service-section s2 section-padding">
            <div class="service-wrap">
                <div class="wpo-section-title">
                    <h2>What We Offer</h2>
                    <h3>Our Services</h3>
                </div>
                <div class="service-slider owl-carousel">
                    <div class="item">
                        <div class="image">
                            <img src="assets/images/service/1.jpg" alt="">
                            <span>01</span>
                            <div class="line-one"></div>
                            <div class="line-two"></div>
                        </div>
                        <div class="content">
                            <div class="icon">
                                <img src="assets/images/service/icon-1.svg" alt="">
                            </div>
                            <h2><a href="{{('/servicedetails')}}">Power & Energy Sectors</a></h2>
                            <p>Sagittis fringilla a scelerisque sitro consetetur nunc. Urna est eget
                                pellentesque.</p>
                        </div>
                    </div>
                    <div class="item">
                        <div class="image">
                            <img src="assets/images/service/2.jpg" alt="">
                            <span>02</span>
                            <div class="line-one"></div>
                            <div class="line-two"></div>
                        </div>
                        <div class="content">
                            <div class="icon">
                                <img src="assets/images/service/icon-2.svg" alt="">
                            </div>
                            <h2><a href="{{('/servicedetails')}}">Architectures & Design</a></h2>
                            <p>Sagittis fringilla a scelerisque sitro consetetur nunc. Urna est eget
                                pellentesque.</p>
                        </div>
                    </div>
                    <div class="item">
                        <div class="image">
                            <img src="assets/images/service/3.jpg" alt="">
                            <span>03</span>
                            <div class="line-one"></div>
                            <div class="line-two"></div>
                        </div>
                        <div class="content">
                            <div class="icon">
                                <img src="assets/images/service/icon-3.svg" alt="">
                            </div>
                            <h2><a href="{{('/servicedetails')}}">Explore Tiling & Painiting</a></h2>
                            <p>Sagittis fringilla a scelerisque sitro consetetur nunc. Urna est eget
                                pellentesque.</p>
                        </div>
                    </div>
                    <div class="item">
                        <div class="image">
                            <img src="assets/images/service/4.jpg" alt="">
                            <span>04</span>
                            <div class="line-one"></div>
                            <div class="line-two"></div>
                        </div>
                        <div class="content">
                            <div class="icon">
                                <img src="assets/images/service/icon-4.svg" alt="">
                            </div>
                            <h2><a href="{{('/servicedetails')}}">Petroleum Production</a></h2>
                            <p>Sagittis fringilla a scelerisque sitro consetetur nunc. Urna est eget
                                pellentesque.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        @endsection