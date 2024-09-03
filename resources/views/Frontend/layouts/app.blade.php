<?php
$header = DB::table('headers')->select('*')->first();
?>

<!DOCTYPE html>
<html lang="en">
   
<head>
@include('Frontend.layouts.head')
   

   </head>
   <body class="home8">
     
    <!-- start page-wrapper -->
    <div class="page-wrapper">
        <!-- start preloader -->
        <div class="preloader">
            <div class="vertical-centered-box">
                <div class="content">
                    <div class="loader-circle"></div>
                    <div class="loader-line-mask">
                        <div class="loader-line"></div>
                        </div>
                        <img src="{{ asset('/Backend/images/headers/'.$header->image) }}" alt="{{$header->image_alt_tag}}" height="150px" width="150px">
                    </div>
                </div>
            </div>
        </div>
        <!-- end preloader -->
   @include('Frontend.layouts.nav')
        @yield('content')
        @include('Frontend.layouts.footer')

        @include('Frontend.layouts.script')
   </body>

</html>