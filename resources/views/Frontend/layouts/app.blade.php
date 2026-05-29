<?php
$header = DB::table('headers')->select('*')->first();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    @include('Frontend.layouts.head')

    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    (function(){
        var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
        s1.async=true;
        s1.src='https://embed.tawk.to/68e0a8c1243dae1952ff0bf6/1j6mp6d0m';
        s1.charset='UTF-8';
        s1.setAttribute('crossorigin','*');
        s0.parentNode.insertBefore(s1,s0);
    })();
    </script>
    <!--End of Tawk.to Script-->

    <style>
        /* Hide page until preloader finishes */
        .page-wrapper {
            display: none;
        }
        body.loaded .page-wrapper {
            display: block;
        }
        
        body.loaded .preloader {
            opacity: 0;
            pointer-events: none;
        }
    </style>
</head>

<body class="home8">
    
    <!-- ✅ Move preloader OUTSIDE page-wrapper -->
    <div class="preloader">
        <div class="vertical-centered-box">
            <div class="content">
                <div class="loader-circle"></div>
                <div class="loader-line-mask">
                    <div class="loader-line"></div>
                </div>
                <img src="{{ asset('/Backend/images/headers/'.$header->image) }}" 
                     alt="{{ $header->image_alt_tag }}" 
                     height="350px" width="350px">
            </div>
        </div>
    </div>
    <!-- end preloader -->

    <!-- start page-wrapper -->
    <div class="page-wrapper">
        @include('Frontend.layouts.nav')
        @yield('content')
        @include('Frontend.layouts.footer')
    </div>
    <!-- end page-wrapper -->
     <!-- Page-specific Scripts -->
    @stack('scripts')
    @include('Frontend.layouts.script')

    <!-- ✅ Hide preloader after load -->
    <script>
    window.addEventListener("load", function() {
        document.body.classList.add("loaded");
        setTimeout(() => {
            document.querySelector(".preloader").style.display = "none";
        }, 600); // matches fade transition time
    });
    </script>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
