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

       <!-- start of wpo-blog-section -->
       <section class="wpo-blog-section section-padding">
            <div class="container">
                <div class="row justify-content-left">
                    <div class="col-12">
                        <!-- <div class="wpo-section-title">
                            <h2>blog</h2>
                            <h3>nwes & articles</h3>
                        </div> -->
                    </div>
                </div>
                <div class="row">
                    @foreach($blog as $b)
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="blog-card">
                            <div class="image">
                                <a href="{{ url('blogdetails',$b->slug)}}"><img src="{{ asset('/Backend/images/blogs/'.$b->image) }}" alt="{{$b->alt_tag}}"></a>
                            </div>
                            <div class="content">
                                <ul>
                                    <li>{{ \Carbon\Carbon::parse($b->created_at)->format('M d, Y') }}</li>
                                    <li>{{$b->created_by}}</li>
                                </ul>
                                <h2><a href="{{ url('blogdetails',$b->slug)}}">{{$b->title}}</a></h2>
                                {!! $b->short_description !!}
                                <a href="{{ url('blogdetails',$b->slug)}}">READ MORE <i class="ti-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>


      @endsection