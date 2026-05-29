<?php 
    $currentURL = url()->current(); 
    $slug = basename(parse_url($currentURL, PHP_URL_PATH)); 
    $BreadCrumb = Helper::Breadcrumb($slug);
?>
@extends('Frontend.layouts.app')
@section('content')
<style>
    .wpo-blog-pg-section {
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
}

.wpo-blog-content {
    margin: 0 auto;
}

.post-slider {
    margin: 0 auto;
    width: 80%;
}

.owl-carousel .item img {
    display: block;
    width: 100%;
    height: 200px; /* Set your desired height here */
    object-fit: cover; /* Ensures images cover the area while maintaining aspect ratio */
}
.mylist li {
    margin-left:13px !important;
}
</style>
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

        <section class="wpo-about-section section-padding">
            @foreach($datas as $data)
                <div class="container">
                    <section id="about" class="about-area about-p pt-120 p-relative">
                            <div class="container">
                                <div class="row align-items-center">
                                    <div class="col-lg-12 col-md-12 col-sm-12 pr-30 pb-30">
                                        <div class="about-title second-atitle pb-25">  
                                            </br>
                                            <h3>{{$data->cap_title}}</h3>  
                                            <br>
                                        </div>
                                            
                                        <!--<div class="s-about-img p-relative  wow fadeInLeft  animated"   data-animation="fadeInLeft" data-delay=".4s" style="margin-bottom:15px;">-->
                                        <!--    <img src="{{ asset('/Backend/images/Capabilities/' . $data->cap_img) }}" alt="img" style="box-shadow: 0px 0px 5px 0px rgb(0 0 0 / 40%);">    -->
                                        <!--</div>-->
                                    </div>
                                    
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <div class="about-content s-about-content wow fadeInRight animated" data-animation="fadeInRight" data-delay=".4s">
                                            {!! $data->cap_desc !!}
                                        
                                            @if($data->cap_point_title || $data->cap_point1 || $data->cap_point2 || $data->cap_point3)
                                                <div class="about-title second-atitle pb-10" style="text-align: justify;">
                                                    <div class="title-strong" style="font-size: 17px; color: #1b1c1d; font-weight: bold; margin-top: 10px;">
                                                        {{$data->cap_point_title}}
                                                    </div>
                                                </div>
                                                <ul class="list-style-one mylist" style="font-size: 17px; color: #1b1c1d; text-align: justify;">
                                                    @if($data->cap_point1)
                                                        <li style="text-align: left;">{{$data->cap_point1}}</li>
                                                    @endif
                                                    @if($data->cap_point2)
                                                        <li>{{$data->cap_point2}}</li>
                                                    @endif
                                                    @if($data->cap_point3)
                                                        <li>{{$data->cap_point3}}</li>
                                                    @endif
                                                </ul>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>   
                    </section>                           
                </div>
            @endforeach      
		</section>
        </div>
        </section>

<script>
    $(document).ready(function(){
        $('.owl-carousel').owlCarousel({
            items: 1,
            loop: true,
            margin: 10,
            nav: true,
            dots: true,
            center: true
        });
    });
</script>


        <!--<section class="wpo-project-section section-padding ">-->
        <!--    <div class="container-fluid ">-->
        <!--        <div class="wpo-section-title" style="padding-left:542px">-->
                   
        <!--            <h3>Manufacturing Capabilities</h3>-->
        <!--        </div>-->

        <!--        <div class="project-slider owl-carousel">-->
        <!--            <div class="project-card">-->
        <!--                <div class="image">-->
        <!--                    <img src="assets/images/project/1.jpg" alt="" style="height:500px;">-->
        <!--                </div>-->
        <!--                <div class="content">-->
        <!--                    <h3><a href="{{('/productdetails')}}">Custom Fabrication</a></h3>-->
        <!--                    <p>Quis id at rhoncus consequat. Aliquam in. Velit phasellus augue tristique integer arcu.-->
        <!--                        Elit-->
        <!--                        sed vestibulum tristique suspendisse ut sit.</p>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--            <div class="project-card">-->
        <!--                <div class="image">-->
        <!--                    <img src="assets/images/project/2.jpg" alt="" style="height:500px;">-->
        <!--                </div>-->
        <!--                <div class="content">-->
        <!--                    <h3><a href="{{('/productdetails')}}">Custom Fabrication</a></h3>-->
        <!--                    <p>Quis id at rhoncus consequat. Aliquam in. Velit phasellus augue tristique integer arcu.-->
        <!--                        Elit-->
        <!--                        sed vestibulum tristique suspendisse ut sit.</p>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--            <div class="project-card">-->
        <!--                <div class="image">-->
        <!--                    <img src="assets/images/project/3.jpg" alt="" style="height:500px;">-->
        <!--                </div>-->
        <!--                <div class="content">-->
        <!--                    <h3><a href="{{('/productdetails')}}">Custom Fabrication</a></h3>-->
        <!--                    <p>Quis id at rhoncus consequat. Aliquam in. Velit phasellus augue tristique integer arcu.-->
        <!--                        Elit-->
        <!--                        sed vestibulum tristique suspendisse ut sit.</p>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--            <div class="project-card">-->
        <!--                <div class="image">-->
        <!--                    <img src="assets/images/project/4.jpg" alt="" style="height:500px;">-->
        <!--                </div>-->
        <!--                <div class="content">-->
        <!--                    <h3><a href="{{('/productdetails')}}">Custom Fabrication</a></h3>-->
        <!--                    <p>Quis id at rhoncus consequat. Aliquam in. Velit phasellus augue tristique integer arcu.-->
        <!--                        Elit-->
        <!--                        sed vestibulum tristique suspendisse ut sit.</p>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</section>-->
        
       
 <!-- start of wpo-service-section -->
 <!--<section class="wpo-service-section section-padding">-->
 <!--           <div class="service-wrap">-->
 <!--               <div class="wpo-section-title" style="padding-left:542px">-->
                  
 <!--                   <h3>Quality Assurance</h3>-->
 <!--               </div>-->
 <!--               <div class="service-slider owl-carousel">-->
 <!--                   <div class="item">-->
 <!--                       <div class="image">-->
 <!--                           <img src="assets/images/service/1.jpg" alt="">-->
                            
 <!--                       </div>-->
 <!--                       <div class="content">-->
                           
 <!--                           <h2><a href="{{('/servicedetails')}}">Power & Energy Sectors</a></h2>-->
 <!--                           <p>Sagittis fringilla a scelerisque sitro consetetur nunc. Urna est eget pellentesque.</p>-->
 <!--                       </div>-->
 <!--                   </div>-->
 <!--                   <div class="item">-->
 <!--                       <div class="image">-->
 <!--                           <img src="assets/images/service/2.jpg" alt="">-->
                            
 <!--                       </div>-->
 <!--                       <div class="content">-->
                            
 <!--                           <h2><a href="{{('/servicedetails')}}">Architectures & Design</a></h2>-->
 <!--                           <p>Sagittis fringilla a scelerisque sitro consetetur nunc. Urna est eget pellentesque.</p>-->
 <!--                       </div>-->
 <!--                   </div>-->
 <!--                   <div class="item">-->
 <!--                       <div class="image">-->
 <!--                           <img src="assets/images/service/3.jpg" alt="">-->
                            
 <!--                       </div>-->
 <!--                       <div class="content">-->
                            
 <!--                           <h2><a href="{{('/servicedetails')}}">Explore Tiling & Painiting</a></h2>-->
 <!--                           <p>Sagittis fringilla a scelerisque sitro consetetur nunc. Urna est eget pellentesque.</p>-->
 <!--                       </div>-->
 <!--                   </div>-->
 <!--                   <div class="item">-->
 <!--                       <div class="image">-->
 <!--                           <img src="assets/images/service/4.jpg" alt="">-->
                            
 <!--                       </div>-->
 <!--                       <div class="content">-->
                            
 <!--                           <h2><a href="{{('/servicedetails')}}">Petroleum Production</a></h2>-->
 <!--                           <p>Sagittis fringilla a scelerisque sitro consetetur nunc. Urna est eget pellentesque.</p>-->
 <!--                       </div>-->
 <!--                   </div>-->
 <!--               </div>-->
 <!--           </div>-->
 <!--       </section>-->
       @endsection