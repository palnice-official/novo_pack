<?php 
    $currentURL = url()->current(); 
    $slug = basename(parse_url($currentURL, PHP_URL_PATH)); 
    $BreadCrumb = \App\Helpers\Helper::Breadcrumb($slug);
?>
@extends('Frontend.layouts.app')
@section('content')

        <!-- start of wpo-hero-slide-section-->
        <section class="wpo-hero-slider wpo-hero-slider-s2">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    @foreach($banner as $b)
                    <div class="swiper-slide">
                        <div class="slide-inner slide-bg-image" data-background="{{ asset('/Backend/images/banners/'.$b->banner_image) }}">
                            <!-- <div class="gradient-overlay"></div> -->
                            <div class="container-fluid">
                                <div class="slide-content">
                                    <div data-swiper-parallax="300" class="slide-title">
                                        <h2>{{$b->title}}</h2>
                                    </div>
                                    <div data-swiper-parallax="400" class="slide-text" style="text-align: right;">
                                        {!! $b->description !!}
                                    </div>
                                    <div class="clearfix"></div>
                                    <div data-swiper-parallax="500" class="slide-btns">
                                        <a href="{{url('abouts')}}" class="theme-btn">About Us</a>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end slide-inner -->
                    </div> <!-- end swiper-slide -->
                    @endforeach
                </div>
                <!-- end swiper-wrapper -->

                <!-- swipper controls -->
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </section>

        <section class="wpo-feature-section section-padding feature-section">
            <div class="wraper feature" style="padding-right:12px;">
                @foreach($feature as $c)
                    <div class="item feature-item" style="padding-left: 0;">
                        <div class="icon">
                            <img src="{{ asset($c->image) }}" alt="Feature Image" style="height:60px; width:60px;" loading="lazy">
                        </div>
                        <div class="content">
                            <h3>{{ $c->title }}</h3>
                            <span>{{ \Illuminate\Support\Str::limit(strip_tags($c->desc), 200, '...') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- start of wpo-about-section -->
        <section class="wpo-about-section wpo-counter-section-bg" style="margin-bottom: 150px;">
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
                                    <h2>{{$about->owner_name}}</h2>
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
        
        <!-- start of wpo-Counter-section -->
        <section class="wpo-counter-section section-padding ">
            <div class="wraper">
                @foreach($counter as $c)
                    <div class="item">
                        <div class="icon">
                            <img src="{{ asset('/Backend/images/banners/'.$c->image) }}" alt="{{ $c->alt_tag }}">
                        </div>
                        <div class="content">
                            @if ($c->title == 'Shipments')
                                <h2>{{ $c->number }}+</h2>
                            @else
                                <h2><span class="odometer" data-count="{{ $c->number }}">00</span>+</h2>
                            @endif
        
                            @php
                                $title = $c->title;
                                $words = explode(' ', $title);
                                $firstWord = $words[0];
                                $remainingWords = implode(' ', array_slice($words, 1));
                            @endphp
                            <h3>{{ $firstWord }}</h3>
                            <span>{{ $remainingWords }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        
        <!-- start of wpo-Product-section -->
        <section class="wpo-service-section">
            <div class="service-wrap">
                <div class="wpo-section-title" style="text-align: center;">
                    <h2>{{ $title1->title }}</h2>
                    <h3>{{ $title1->sub_title }}</h3>
                </div>

                <div class="service-slider owl-carousel owl-theme owl-nav-enabled">
                    @foreach($category as $c)
                    <div class="item">
                        <div class="image">
                            
                            <img src="{{ asset('Backend/images/category/' . $c->image) }}" width="413" height="280" alt="{{$c->alt_tag}}">
                            
                            <!--<span>{{$c->id}}</span>-->
                            <div class="line-one"></div>
                            <a href="{{ url('/productsingle', $c->slug)}}">
                            <div class="line-two"></div>
                            </a>
                        </div>
                        <div class="content">
                            <div class="icon">
                                <img src="{{ asset('Backend/images/category/' . $c->icon) }}" alt="{{$c->icon_alt_tag}}">
                            </div>
                            <h2><a href="{{ url('/productsingle', $c->slug)}}">{{$c->category_name}}</a></h2>
                            <!--<p>Sagittis fringilla a scelerisque sitro consetetur nunc. Urna est eget pellentesque.</p>-->
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- start of wpo-Application-section -->
        <section class="wpo-project-section section-padding">
            <div class="container-fluid ">
                <div class="wpo-section-title" style="text-align: center;">
                    <h2 style="color:#ffffff">{{$title2->title}}</h2>
                    <h3 style="color:#ffffff">{{$title2->sub_title}}</h3>
                </div>
                <div class="project-slider owl-carousel owl-theme owl-nav-enabled">
                    <!--@foreach($application as $a)-->
                    <!--<div class="project-card">-->
                    <!--    <div class="image">-->
                    <!--        <img src="{{ asset('Backend/images/application/' . $a->image) }}" alt="">-->
                    <!--    </div>-->
                    <!--    <div class="content">-->
                    <!--        <h3><a>{{$a->title}}</a></h3>-->
                    <!--        {!! $a->description !!}-->
                    <!--    </div>-->
                    <!--</div>-->
                    <!--@endforeach-->
                    
                    @foreach($categories as $category)
                    <div class="project-card">
                        <div class="content">
                            <h3><a>{{$category->name_of_application}}</a></h3>
                            <ul>
                                @for ($i = 1; $i <= 7; $i++)
                                    @if($category->{'point'.$i})
                                        <li>{{ $category->{'point'.$i} }}</li>
                                    @endif
                                @endfor
                            </ul>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- start of why choose us-section -->
        <section class="wpo-pricing-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="wpo-section-title-s2">
                            <!-- <h2>Pricing</h2> -->
                            <!--<h3>{{$title3->title}}</h3>-->
                            <h3>{{$title3->sub_title}}</h3>
                        </div>
                    </div>
                </div>
                <div class="wpo-pricing-wrap">
                    <div class="row">
                        @foreach($wcs as $w)
                        <div class="col col-lg-4 col-md-6 col-12">
                            <div class="wpo-pricing-item" style=" padding-top: 20px;height:370px">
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
        
        <!-- start Certificate-->
        <!--<section class="wpo-partners-section ">-->
        <!--    <h2>partners</h2>-->
        <!--    <div class="container">-->
                
        <!--        <div class="row justify-content-center">-->
        <!--            <div class="col-xl-6">-->
        <!--                <div class="wpo-section-title-s2">-->
        <!--                    <h2>{{$title6->title}}</h2>-->
        <!--                    <h3 style="color:#ffffff">{{$title6->sub_title}}</h3>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--        <div class="row">-->
        <!--            <div class="col col-xs-12">-->
        <!--                <div class="partner-grids partners-slider owl-carousel">-->
        <!--                    @foreach($client as $c)-->
        <!--                    <div class="grid">-->
        <!--                        <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal" data-img="{{ asset('/Backend/images/certificate/'.$c->image) }}">-->
        <!--                            <img src="{{ asset('/Backend/images/certificate/'.$c->image) }}" alt="{{ $c->alt_tag }}">-->
        <!--                        </a>-->
        <!--                    </div>-->
        <!--                    @endforeach-->

        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
             
             <!-- Modal -->
        <!--    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">-->
        <!--      <div class="modal-dialog modal-dialog-centered modal-lg">-->
        <!--        <div class="modal-content">-->
        <!--          <div class="modal-body text-center">-->
        <!--            <img src="" class="img-fluid" id="modalImage" style="width: 100%; height: 400px;" alt="Preview">-->
        <!--          </div>-->
        <!--        </div>-->
        <!--      </div>-->
        <!--    </div>-->
            
        <!--    <script>-->
        <!--    document.addEventListener('DOMContentLoaded', function () {-->
        <!--        const imageModal = document.getElementById('imageModal');-->
        <!--        imageModal.addEventListener('show.bs.modal', function (event) {-->
        <!--            const trigger = event.relatedTarget;-->
        <!--            const imageUrl = trigger.getAttribute('data-img');-->
        <!--            const modalImage = imageModal.querySelector('#modalImage');-->
        <!--            modalImage.src = imageUrl;-->
        <!--        });-->
        <!--    });-->
        <!--    </script>-->
        <!--</section>-->
        


        <!-- end Certificate section -->

        <!-- start of wpo-testimonial-section -->
        <!--<section class="wpo-testimonial-section section-padding" style="background: #ffffff;">-->
        <!--    <div class="container" style="margin-top: -75px;">-->
        <!--        <div class="row justify-content-center">-->
        <!--            <div class="col-12">-->
        <!--                <div class="wpo-section-title" style="text-align: center;">-->
        <!--                    <h2>{{$title4->title}}</h2>-->
        <!--                    <h3>{{$title4->title}}</h3>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--        <div class="testimonial-slide owl-carousel">-->
        <!--            @foreach($testimonial as $t)-->
        <!--            <div class="testimonial-card">-->
        <!--                <div class="content">-->
        <!--                    {!! $t->desc !!}-->
        <!--                </div>-->
        <!--                <div class="client">-->
        <!--                    <div class="client-img">-->
        <!--                        <img src="{{ asset('Backend/images/testimonial/' . $t->image) }}" alt="{{ $t->alt_tag }}">-->
        <!--                    </div>-->
        <!--                    <div class="client-text">-->
        <!--                        <h4>{{ $t->title }}</h4>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--            @endforeach-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</section>-->

        <!-- start of wpo-blog-section -->
        <section class="wpo-blog-section section-padding">
            <div class="container">
                <div class="row justify-content-left">
                    <div class="col-12">
                        <div class="wpo-section-title" style="text-align: center;">
                            <h2>{{$title5->title}}</h2>
                            <h3>{{$title5->sub_title}}</h3>
                        </div>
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
        <script>
    document.addEventListener('DOMContentLoaded', function() {
        const heroSwiper = new Swiper('.wpo-hero-slider .swiper-container', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            speed: 800,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            parallax: true,
            on: {
                init: function() {
                    this.slides.forEach(slide => {
                        const bgImage = slide.querySelector('[data-background]');
                        if (bgImage) {
                            const bg = bgImage.getAttribute('data-background');
                            bgImage.style.backgroundImage = `url(${bg})`;
                        }
                    });
                }
            }
        });
    });
    </script>
        
        @endsection
