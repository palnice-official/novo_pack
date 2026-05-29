<!-- start of wpo-site-footer-section -->
<?php
$footer=DB::table('footers')->select('*')->first();
?>
<footer class="wpo-site-footer">
            <div class="wpo-upper-footer">
                <div class="container">
                    <div class="row">
                        <div class="col col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="widget about-widget">
                                <div class="logo widget-title">
                                    <a href="{{ url('/') }}">
                                      <img src="{{ asset('/Backend/images/blogs/'.$footer->image) }}" alt="{{$footer->alt_tag}}">
                                    </a>
                                </div>
                                {!! $footer->news_description !!}
                                <div class="social-widget">
                                    <ul>
                                        <li><a href="{{$footer->facebook_link}}"><i class="ti-facebook"></i></a></li>
                                     
                                        <li><a href="{{$footer->instagram_link}}"><i class="ti-instagram"></i></a></li>
                                        <!-- <li><a href="{{$footer->google_link}}"><i class="ti-google"></i></a></li> -->
                                    </ul>
                                </div>
                            </div>
                        </div>

                    

                        <div class="col col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="widget link-widget">
                                <div class="widget-title">
                                    <h3>Navigation</h3>
                                </div>
                                <ul>
                                    <li><a href="{{ url('/')}}">Home</a></li>
                                    <li><a href="{{ url('/abouts')}}">About Us</a></li>
                                   <li> <a href="{{ url('/products')}}">Our Products</a></li>
                                   <li> <a href="{{ url('/capabilities')}}">Capabilities</a></li>
                                    <!-- <li><a href="service-single.html">service</a></li> -->
                                    <li><a href="{{ url('/blog')}}">Blogs</a></li>
                                    <li><a href="{{ url('/contact')}}">Contact Us</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="widget newsletter-widget">
                                <div class="widget-title">
                                    <h3>Address</h3>
                                </div>
                                {!! $footer->address !!}
                                <div class="email-from">
                                    <iframe
                    src="{{ $footer->location }}"
                    allowfullscreen loading="lazy"	referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- end container -->
            </div>
            <div class="wpo-lower-footer">
                <div class="container">
                    <div class="row">
                        <div class="col col-xs-12">
                            <p class="copyright"> Copyright &copy; {{ date('Y') }} 
                            <a href="https://novopacks.in" target="_blank" rel="noopener noreferrer">NOVOPACKS.</a>
                             All Rights Reserved. <span>Designed & Developed by</span> 
                            <a href="https://www.rndtechnosoft.com/" style="color:#ffffff;">RnD Technosoft</a>.
                                </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end of wpo-site-footer-section -->