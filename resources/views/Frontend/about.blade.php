<?php 
    $currentURL = url()->current(); 
    $slug = basename(parse_url($currentURL, PHP_URL_PATH)); 
    $BreadCrumb = Helper::Breadcrumb($slug);
?>
@extends('Frontend.layouts.app')
@section('content')
        <!-- start of breadcumb-section -->
        <div class="wpo-breadcumb-area" style="background: url({{ asset('/Backend/images/menu/'.$BreadCrumb->banner_image) }})no-repeat center center/cover;">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="wpo-breadcumb-wrap">
                            <h2>{{$BreadCrumb->page_name}}</h2>
                            <ul>
                                <li><a href="{{ url('/') }}">Home</a></li>
                                <li><span>{{$BreadCrumb->page_name}}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end of wpo-breadcumb-section-->


        <!-- start of wpo-about-section -->
        <section class="wpo-about-section wpo-counter-section-bg" style="margin-bottom: 120px; padding-top:120px">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-12">
                        <div class="about-left-image">
                            <img src="{{ asset('Backend/images/about/' . $about->image) }}" alt="{{$about->alt_tag}}">
                            <div class="ab-2">
                                <img src="{{ asset('Backend/images/about/' . $about->image1) }}" alt="{{$about->alt_tag}}">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="content">
                            <h2>{{$about->title}}</h2>
                            <h3>{{$about->subtitle}}</h3>
                            {!! $about->description !!}
                            <div class="ceo-content">
                                <div class="text">
                                    <h2 >{{$about->owner_name}}</h2>
                                    <span>{{$about->owner_designation}}</span>
                                </div>
                                <!--<div class="image">-->
                                <!--    <img src="{{ asset('Backend/images/about/' . $about->signature) }}" alt="{{$about->signature_alt_tag}}">-->
                                <!--</div>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="wpo-contact-pg-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-10 offset-lg-1">
                        <div class="office-info">
                            <div class="row">
                                <div class="col col-xl-4 col-lg-6 col-md-6 col-12">
                                    <div class="office-info-item" style="height: 425px;background: white;">
                                        <div class="office-info-icon">
                                        <div class="icon">
                                    <img src="{{ asset('/Backend/images/missionvission/'.$mv->mission_image) }}" alt="{$mv->mission_image_alt_tag}}">
                                </div>
                                        </div>
                                        <div class="text">
                                    <h2 style="padding:15px 0; color:#0b94d1">{{$mv->mission_title}}</h2>
                                    {!! $mv->mission_description !!}
                                </div>
                                    </div>
                                </div>
                                <div class="col col-xl-4 col-lg-6 col-md-6 col-12">
                                    <div class="office-info-item" style="height: 425px;background: white;">
                                        <div class="office-info-icon">
                                        <div class="icon">
                                    <img src="{{ asset('/Backend/images/missionvission/'.$mv->vission_image) }}" alt="{{$mv->vission_image_alt_tag}}">
                                </div>
                                        </div>
                                        <div class="text">
                                    <h2 style="padding:15px 0; color:#0b94d1">{{$mv->vission_title}}</h2>
                                    {!! $mv->vission_description !!}
                                </div>
                                    </div>
                                </div>
                                <div class="col col-xl-4 col-lg-6 col-md-6 col-12">
                                    <div class="office-info-item" style="height: 425px;background: white;">
                                        <div class="office-info-icon">
                                        <div class="icon">
                                    <img src="{{ asset('/Backend/images/missionvission/'.$mv->core_image) }}" alt="{{$mv->core_image_alt_tag}}">
                                </div>
                                        </div>
                                        <div class="text">
                                    <h2 style="padding:15px 0; color:#0b94d1">{{$mv->core_title}}</h2>
                                    {!! $mv->core_description !!}
                                </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                     
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
<!-- // section Mission & Vision end // -->

        <section class="wpo-pricing-section section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="wpo-section-title-s2">
                            <!-- <h2>Pricing</h2> -->
                            <h3>{{$title3->sub_title}}</h3>
                        </div>
                    </div>
                </div>
                <div class="wpo-pricing-wrap">
                    <div class="row">
                        @foreach($wcs as $w)
                        <div class="col col-lg-4 col-md-6 col-12">
                            <div class="wpo-pricing-item" style=" padding-top: 50px;height:400px">
                                <div class="wpo-pricing-top">
                                <div class="icon">
                                
                                <img src="{{ asset('Backend/images/whychooseus/' . $w->image) }}" alt="">
                                </div>
                                </div>
                                <div class="wpo-pricing-bottom">
                                <div class="text">
                                    <h2>{{$w->title}}</h2>
                                    {!! $w->description !!}
                                </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- start wpo-partners-section -->
        <!--<section class="wpo-partners-section">-->
        <!--    <h2>partners</h2>-->
        <!--    <div class="container">-->
        <!--        <div class="row">-->
        <!--            <div class="col col-xs-12">-->
        <!--                <div class="partner-grids partners-slider owl-carousel">-->
        <!--                    @foreach($client as $c)-->
        <!--                    <div class="grid">-->
        <!--                        <img src="{{ asset('/Backend/images/certificate/'.$c->image) }}" alt="{{$c->alt_tag}}">-->
        <!--                    </div>-->
        <!--                    @endforeach-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</section>-->
        <!-- end wpo-partners-section -->
@endsection
       