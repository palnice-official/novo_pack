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
        
        <!-- start of wpo-service-section -->
        <section class="wpo-service-section-s2 s2 section-padding">
            <div class="container">
                <div class="row">
                    @foreach($category as $c)
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="service-card">
                            <div class="image">
                                 
                                <img src="{{ asset('Backend/images/category/' . $c->image) }}"  width="413" height="280" alt="{{$c->alt_tag}}">
                                
                                <!--<span>{{$c->id}}</span>-->
                                <div class="line-one"></div>
                                <a href="{{ url('/productsingle', $c->slug)}}">
                                <div class="line-two"></div>
                                </a>
                            </div>
                            <div class="content" style="height: 130px;">
                                <div class="icon">
                                    <img src="{{ asset('Backend/images/category/' . $c->icon) }}" alt="{{$c->icon_alt_tag}}">
                                </div>
                                <h2><a href="{{ url('/productsingle', $c->slug)}}">{{$c->category_name}}</a></h2>
                                </p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

       @endsection