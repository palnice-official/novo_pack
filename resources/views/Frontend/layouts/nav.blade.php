 <!-- Start header -->
 <?php
$header = DB::table('headers')->where('id',1)->first(); 
$footer=DB::table('footers')->select('*')->first();
?>
 <header id="header">
    <div class="topbar">
        <div class="container-fluid">
            <div class="row">
                <div class="col col-lg-7 col-md-8 col-sm-12 col-12">
                    <div class="contact-intro">
                        <ul>
                            <li><i class="fi flaticon-email"></i><a href="mailto:{{$header->email}}"style="cursor:pointer;color:white;">{{$header->email}}</a></li>
                            <li><i class="fi flaticon-phone-call"></i><a href="Tel:{{$header->phone}}" style="cursor:pointer;color:white;" >{{$header->phone}}</a> </li>
                            <!--<li><i class="fi ti-location-pin"></i> {!! $header->address !!}</li>-->
                        </ul>
                    </div>
                </div>
                <div class="col col-lg-5 col-md-4 col-sm-12 col-12">
                    <div class="contact-info">
                        <ul>                           
                            <li><a href="{{$footer->facebook_link}}"><i class="ti-facebook"></i></a></li>
                            <li><a href="{{$footer->instagram_link}}"><i class="ti-instagram"></i></a></li>
                            <!--<li><a href="{{$footer->facebook_link}}"><i class="ti-twitter-alt"></i></a></li>-->
                            <!--<li><a href="{{$footer->google_link}}"><i class="ti-google"></i></a></li>-->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end topbar -->
    <div class="wpo-site-header wpo-site-header-s3">
        <nav class="navigation navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-3 col-3 d-lg-none dl-block">
                        <div class="mobail-menu">
                            <button type="button" class="navbar-toggler open-btn">
                                <span class="sr-only">Toggle navigation</span>
                                <span class="icon-bar first-angle"></span>
                                <span class="icon-bar middle-angle"></span>
                                <span class="icon-bar last-angle"></span>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-6">
                        <div class="navbar-header">
                            <a class="navbar-brand" href="{{url('/')}}"><img src="{{ asset('/Backend/images/headers/'.$header->image) }}"
                                alt="{{$header->image_alt_tag}}"></a>
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-1 col-1">
                        <div id="navbar" class="collapse navbar-collapse navigation-holder">
                            <button class="menu-close"><i class="ti-close"></i></button>
                            <ul class="nav navbar-nav mb-2 mb-lg-0">
                                <li>
                                    <a href="{{ url('/')}}">Home</a>
                                </li>                                                                                 
                                <li>
                                    <a @if(Route::is('abouts')) class="active" @endif href="{{ url('/abouts')}}" style="{{ request()->is('abouts') ? 'color: #0B94D1 !important;' : 'color: black !important' }}">About Us</a>
                                </li>
                                <li>
                                    <a href="{{ url('/products')}}" style="{{ request()->is('products') ? 'color: #0B94D1 !important;' : 'color: black !important' }}">Our Products</a>
                                </li>                                         
                                <li> 
                                    <a href="{{ url('/capabilities')}}" style="{{ request()->is('capabilities') ? 'color: #0B94D1 !important;' : 'color: black !important' }}">Capabilities</a>
                                </li>
                                <li>
                                    <a href="{{ url('/blog')}}" style="{{ request()->is('blog') ? 'color: #0B94D1 !important;' : 'color: black !important' }}">Blogs</a>
                                </li>
                                <li>
                                    <a href="{{ url('/contact')}}" style="{{ request()->is('contact') ? 'color: #0B94D1 !important;' : 'color: black !important' }}">Contact Us</a>
                                </li>
                            </ul>
                        </div><!-- end of nav-collapse -->
                    </div>
                    <!-- <div class="col-lg-3 col-md-2 col-2">
                        <div class="header-right">                       
                            <div class="close-form">
                                <a class="theme-btn" href="contact.html">Catalogue</a>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div><!-- end of container -->
        </nav>
    </div>
</header>
<!-- end of header -->
 