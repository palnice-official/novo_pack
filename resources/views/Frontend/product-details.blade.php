<?php 
    $currentURL = url()->current(); 
    $slug = basename(parse_url($currentURL, PHP_URL_PATH)); 
    $BreadCrumb = Helper::ProductSeo($slug);
?>
<style>
    .product-details ul li {
    margin-left: 40px !important;
}
.wpo-site-footer .social-widget ul li a {
        padding-top: 8px;
    }
    
.line-1 {
  height: 5px;
  background: linear-gradient(to right, #000b47 0%, #96a0d6 50%, white 70%);

}
</style>
@extends('Frontend.layouts.app')
@section('content')
        <!-- start of breadcumb-section -->
        <div class="wpo-breadcumb-area" style="background: url({{ asset('https://rndtd.com/demos/novo_pack/Backend/images/menu/certificate-1759839524.png') }})no-repeat center center/cover;">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="wpo-breadcumb-wrap">
                            <h2>{{$BreadCrumb->name}}</h2>
                            <ul>
                                <li><a href="{{ url('/') }}">Home</a></li>
                                 <li><a>Products</a></li>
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
                                                <img src="{{ asset('Backend/images/products/'.$image) }}"  width="475" height="475" alt>
                                            </div>
                                        @endforeach    
                                    </div>
                                </div>
                                <div class="product-buttons" style="
                                    margin-top: 10px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                ">
                                <button type="button" class="btn btn-primary inquiry-btn" data-toggle="modal" data-target="#inquiryModal" style=" width: 40%;">
                                    Inquiry
                                </button>
                              
                            </div>
                            </div>
                           
                        </div>
                      
                    </div>
                    <div class="col col-lg-6 col-12">
                        <div class="product-details" style="padding: 20px;">
                            <h2>{{$product->name}}</h2>
                            <div class="line-1"></div>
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
                                    {!! $product->long_desc !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end of container -->
        </section>
        <!-- end of wpo-shop-single-section -->
   <!-- Inquiry Modal -->
   <div class="modal fade" id="inquiryModal" tabindex="-1" role="dialog" aria-labelledby="inquiryModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="inquiryModalLabel">Inquiry Form</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('inquiry_store') }}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="name">Your Name*</label>
                                <input type="text" class="form-control" name="name" id="name" placeholder="Your Name" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Your Phone*</label>
                                <input type="text" class="form-control" name="phone" id="phone" placeholder="Your Phone" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Your Email*</label>
                                <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
                            </div>
                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" class="form-control" name="address" id="address" placeholder="Address" required>
                            </div>
                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea class="form-control" name="message" id="message" rows="4" placeholder="Message..."></textarea>
                            </div>
                            <div class="submit-area" style="margin-top:5px;">
                                <button type="submit" class="btn btn-primary btn-block" style="width: 100%;">Get in Touch</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
       @endsection