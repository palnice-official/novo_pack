<?php 
    $currentURL = url()->current(); 
    $slug = basename(parse_url($currentURL, PHP_URL_PATH)); 
    $BreadCrumb = Helper::BlogSeo($slug);

?>

<style>

 /* Height for mobile devices */
 @media (max-width: 768px) {     
        .myrow {
           display: block !important;
        }
    }
</style>


@extends('Frontend.layouts.app')
@section('content')

        <!-- start of breadcumb-section -->
        <div class="wpo-breadcumb-area" style="background: url({{ asset('/Backend/images/blogs/'.$BreadCrumb->banner_image) }})">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="wpo-breadcumb-wrap">
                            <h2>{{$BreadCrumb->title}}</h2>
                            <ul>
                                <li><a href="{{('/')}}">Home</a></li>
                                <li><span>{{$BreadCrumb->title}}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end of wpo-breadcumb-section-->

        <!-- start wpo-blog-single-section -->
        <section class="wpo-blog-single-section section-padding">
            <div class="container">
                <div class="row  myrow">
                    <div class="col col-lg-8">
                        <div class="wpo-blog-content">
                            <div class="post format-standard-image">
                                <div class="entry-media">
                                    <img src="{{ asset('/Backend/images/blogs/'.$blog->image) }}" alt="{{$blog->alt_tag}}">
                                </div>
                                <div class="entry-meta">
                                    <ul>
                                        <li><i class="fi flaticon-user"></i> By <a href="#">{{$blog->posted_by}}</a> </li>
                                        <li><i class="fi flaticon-calendar"></i>{{ \Carbon\Carbon::parse($blog->created_at)->format('M d, Y') }}</li>
                                    </ul>
                                </div>
                                <h2>{{$blog->title}}</h2>
                                {!! $blog->short_description !!}
                                {!! $blog->long_description !!}        
                            </div>
                            
                        </div>
                    </div>
                    <div class="col col-lg-4">
                        <div class="blog-sidebar">
                            <div class="widget recent-post-widget">
                                <h3>Related Posts</h3>
                                <div class="posts">
                                    @foreach($latest_blog as $b)
                                    <div class="post">
                                        <div class="img-holder">
                                            <img src="{{ asset('/Backend/images/blogs/'.$b->image) }}" alt="{{$b->alt_tag}}">
                                        </div>
                                        <div class="details">
                                            <h4><a href="{{ url('/blogdetails/'.$b->slug) }}">{{$b->title}}</a>
                                            </h4>
                                            <span class="date">{{ \Carbon\Carbon::parse($b->created_at)->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end wpo-blog-single-section -->


       @endsection