<?php 
    $currentURL = url()->current(); 
    $slug = basename(parse_url($currentURL, PHP_URL_PATH)); 
    $BreadCrumb = Helper::Breadcrumb($slug);
?>

<style>
    /* Default height for desktop */
    .my-contactform {
        height: 1180px;
    }

    /* Height for mobile devices */
    @media (max-width: 768px) {     
        .my-contactform {
            height: 1702px;
        }
    }
</style>


@extends('Frontend.layouts.app')
@section('content')
        <!-- start of breadcumb-section -->
        <div class="wpo-breadcumb-area" style="background: url({{ asset('/Backend/images/menu/'.$BreadCrumb->banner_image) }})">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="wpo-breadcumb-wrap">
                            <h2>{{$BreadCrumb->page_name}}</h2>
                            <ul>
                                <li><a href="{{('/')}}">Home</a></li>
                                <li><span>{{$BreadCrumb->page_name}}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end of wpo-breadcumb-section-->

        <!-- start wpo-contact-pg-section -->
        <section class="wpo-contact-pg-section section-padding my-contactform">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-10 offset-lg-1">
                        <div class="office-info">
                            <div class="row">
                                <div class="col col-xl-4 col-lg-6 col-md-6 col-12">
                                    <div class="office-info-item"  style="
    height: 298px !important;
">
                                        <div class="office-info-icon">
                                            <div class="icon">
                                                <i class="fi flaticon-placeholder"></i>
                                            </div>
                                        </div>
                                        <div class="office-info-text">
                                            <h2>Address</h2>
                                            <p>{!! $footer->address !!}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-xl-4 col-lg-6 col-md-6 col-12">
                                    <div class="office-info-item"  style="
    height: 298px !important;
">
                                        <div class="office-info-icon">
                                            <div class="icon">
                                                <i class="fi flaticon-email"></i>
                                            </div>
                                        </div>
                                        <div class="office-info-text">
                                            <h2>Email Us</h2>
                                            <p>{{$footer->email1}}</p>
                                            <p>{{$footer->email2}}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-xl-4 col-lg-6 col-md-6 col-12">
                                    <div class="office-info-item"  style="
    height: 298px !important;
">
                                        <div class="office-info-icon">
                                            <div class="icon">
                                                <i class="fi flaticon-phone-call"></i>
                                            </div>
                                        </div>
                                        <div class="office-info-text">
                                            <h2>Call Now</h2>
                                            <p>{{$footer->phone1}}</p>
                                            <p>{{$footer->phone2}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wpo-contact-title">
                            <h2>Have Any Question?</h2>
                            <p>It is a long established fact that a reader will be distracted
                                content of a page when looking.</p>
                        </div>
                        <div class="wpo-contact-form-area">
                            <form action="{{ route('inquiry_store') }}" method="post">
                                @csrf
                                <div>
                                    <input type="text" class="form-control" name="name" id="name"
                                        placeholder="Your Name*" required>
                                </div>
                                <div>
                                    <input type="text" class="form-control" name="phone" id="name"
                                        placeholder="Your Phone*"  oninput="validateNumber(this)" pattern="\d{10,}" minlength="10" maxlength="10" id="userPhone"  title="Enter exactly 10 digits" required>
                                </div>


                                <div>
                                    <input type="email" class="form-control" name="email" id="email"
                                        placeholder="Your Email*" required>
                                </div>
                                <div>
                                    <input type="text" class="form-control" name="address" id="adress"
                                        placeholder="Adress" required>
                                </div>
                                <div class="fullwidth">
                                    <textarea class="form-control" name="message" id="note"
                                        placeholder="Message..."></textarea>
                                </div>
                                <div class="submit-area">
                                    <button type="submit" class="theme-btn">Get in Touch</button>
                                  
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end wpo-contact-pg-section -->

        <!--  start wpo-contact-map -->
        <section class="wpo-contact-map-section">
            <h2 class="hidden">Contact map</h2>
            <div class="wpo-contact-map">
                <iframe
                    src="{{ $footer->location }}"
                    allowfullscreen loading="lazy"	referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>


       @endsection