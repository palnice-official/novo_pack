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

</style>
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
        
        <!-- start wpo-blog-pg-section -->
        <section class="wpo-blog-pg-section section-padding">
    <div class="container">
        <div class="row justify-content-center">
                    <div class="col-xl-6">
                        <div class="wpo-section-title-s2">
                            <h1>Manufacturing Capabilities</h1>
                        </div>
                    </div>
                </div>
        <div class="row justify-content-center">
            <div class="col col-lg-12">
                <div class="wpo-blog-content">
                    <div class="post format-gallery">
                        <div class="entry-media">
                            <div class="post-slider owl-carousel">
                                <img src="assets/images/blog/img-5.jpg" alt>
                                <img src="assets/images/blog/img-4.jpg" alt>
                            </div>
                        </div><br>
                        <div class="entry-details">
                            <h3><a href="blog-single.html">Industrial Profits Grow Faster in First Eight Months.</a></h3>
                            <p>Industrial is a great career path if you want to build a broad skill set that includes everything from critical thinking and strategic planning to communications. If you love rising to a challenge.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- end container -->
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