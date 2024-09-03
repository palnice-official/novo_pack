<?php 
    $currentURL = url()->current(); 
    $slug = basename(parse_url($currentURL, PHP_URL_PATH)); 
    $BreadCrumb = Helper::ProductSeo($slug);
?>
@extends('Frontend.layouts.app')
@section('content')
        <!-- start of breadcumb-section -->
        <div class="wpo-breadcumb-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="wpo-breadcumb-wrap">
                            <h2>{{$BreadCrumb->name}}</h2>
                            <ul>
                                <li><a href="{{('/')}}">Home</a></li>
                                <li><span>{{$BreadCrumb->name}}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end of wpo-breadcumb-section-->

        <!-- start wpo-blog-pg-section -->
        <section class="wpo-blog-pg-section">
            <div class="container">
                
                <div class="row" style="margin-top:80px;">
                    <div class="col col-lg-6">
                        <div class="wpo-blog-content">
                            <div class="post format-gallery">
                                <div class="entry-media">
                                    @php
                                        $multiImages = explode('|', $product->image);
                                    @endphp
                                    <div class="post-slider owl-carousel">
                                        @foreach ($multiImages as $image)
                                            <div class="item">
                                                <img src="{{ asset('Backend/images/products/'.$image) }}" alt>
                                            </div>
                                        @endforeach    
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col col-lg-6 col-12">
                        <div class="product-details">
                            <h2>{{$product->name}}</h2>
                            {!! $product->description !!}
                        </div> <!-- end product details -->
                    </div> <!-- end col -->
                </div>
                
            </div> <!-- end container -->
        </section>
        
         <!-- start wpo-shop-single-section -->
        <section class="wpo-shop-single-section" style="margin-bottom:100px;">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="product-info">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="Description-tab" data-bs-toggle="tab"
                                        href="#Description" role="tab" aria-controls="Description"
                                        aria-selected="true">Description</a>
                                </li>
                            </ul>

                            <!-- Tab panes -->
                            <div class="tab-content">
                                <div role="tabpanel" class="tab-pane active" id="Description">
                                    {!! $product->description !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end of container -->
        </section>
        <!-- end of wpo-shop-single-section -->

       @endsection