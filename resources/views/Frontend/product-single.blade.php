<?php 
    $currentURL = url()->current(); 
    $slug = basename(parse_url($currentURL, PHP_URL_PATH)); 
    $BreadCrumb = Helper::CategorySEo($slug);
?>
@extends('Frontend.layouts.app')
@section('content')
<style>
    .product-buttons {
    margin-top: 20px;
}

.product-buttons .btn {
    margin-right: 10px;
    padding: 10px 20px;
    text-decoration: none;
    color: #fff;
    border-radius: 4px;
}

.inquiry-btn {
    background-color: #007bff; /* Primary color for Inquiry button */
}

.more-details-btn {
    background-color: #223158; /* Secondary color for More Details button */
}

.inquiry-btn:hover, .more-details-btn:hover {
    opacity: 0.8; /* Hover effect */
}

/* Custom styling for the modal form */
.modal-header {
    background-color: #007bff;
    color: #fff;
}

.modal-title {
    font-weight: bold;
}

.close {
    color: #fff;
    opacity: 1;
}

.close:hover, .close:focus {
    color: #000;
    opacity: 1;
}

.modal-body {
    padding: 2rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-control {
    border-radius: 0.25rem;
    border: 1px solid #ced4da;
    padding: 0.75rem 1rem;
}

.form-control:focus {
    border-color: #80bdff;
    outline: 0;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
}

.btn-primary {
    background-color: #007bff;
    border-color: #007bff;
    padding: 0.75rem 1.25rem;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 0.25rem;
}

.btn-primary:hover, .btn-primary:focus {
    background-color: #0056b3;
    border-color: #004085;
}

.submit-area {
    margin-top: 1rem;
    text-align: center;
}

#loader {
    display: none;
    margin-top: 10px;
}
.line-1 {
  height: 5px;
  background: linear-gradient(to right, #000b47 0%, #96a0d6 50%, white 70%);

}
.product-details ul li {
    margin-left: 40px !important;
}

</style>
 <!-- start of breadcumb-section -->
 <div class="wpo-breadcumb-area" style="background: url({{ asset('https://rndtd.com/demos/novo_pack/Backend/images/menu/certificate-1759826298.png') }}) no-repeat center center/cover;">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="wpo-breadcumb-wrap" >
                            <h2>{{$BreadCrumb->category_name}}</h2>
                            <ul>
                                <li><a href="{{ url('/') }}">Home</a></li>
                                <li><span>{{$BreadCrumb->category_name}}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end of wpo-breadcumb-section-->
        
        <!-- start wpo-blog-pg-section -->
        <!--<section class="wpo-blog-pg-section">
            <div class="container">
                @foreach($product1 as $p)
                <div class="row" style="margin-top:80px;">
                    <div class="col col-lg-6">
                        <div class="wpo-blog-content">
                            <div class="post format-gallery">
                                <div class="entry-media">
                                    @php
                                        $multiImages = explode('|', $p->image);
                                    @endphp
                                    <div class="post-slider owl-carousel">
                                        @foreach ($multiImages as $image)
                                            <div class="item">
                                                <img src="{{ asset('Backend/images/products/'.$image) }}" width="475" height="475" alt>
                                            </div>
                                        @endforeach    
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col col-lg-6 col-12">
                        <div class="product-details" style="padding: 20px;">
                            <h2>{{$p->name}}</h2>
                            <div class="line-1"></div>
                             <img src="{{ asset('line.png') }}"  style=" width: 376px;margin-left: -17px;"> 
                            {!! $p->description !!}
                            <div class="product-buttons">
                                <button type="button" class="btn btn-primary inquiry-btn" data-toggle="modal" data-target="#inquiryModal">
                                    Inquiry
                                </button>
                                <a href="{{url('/productdetails',$p->slug)}}" class="btn btn-secondary more-details-btn">More Details</a>
                            </div>
                        </div> 
                    </div> 
                </div>
                <hr style="color:black;">
                @endforeach
            </div> <!-- end container -->
        <!--</section>-->
        
        <section class="wpo-blog-pg-section">
            <div class="container">
                <div class="row" style="margin-top:80px;">
                    <div class="col col-lg-6">
                        <div class="wpo-blog-content">
                            <div class="post format-gallery">
                                <div class="entry-media">
                                    @if($category->image)
                                        <img src="{{ asset('Backend/images/category/'.$category->image) }}" width="475" height="475" alt="{{ $category->category_name }}">
                                    @else
                                        <img src="{{ asset('Backend/images/category/default.jpg') }}" width="475" height="475" alt="{{ $category->category_name }}">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col col-lg-6 col-12">
                        <div class="product-details" style="padding: 20px;">
                            <!--@if($category->icon)-->
                            <!--    <img src="{{ asset('Backend/images/category/'.$category->icon) }}" alt="icon" style="width: 50px; height: 50px; margin-bottom: 10px;">-->
                            <!--@endif-->
                           <h2>{{$category->category_name}}</h2>
                            <div class="line-1"></div>
                            @if($category->description)
                                <p style="padding-top:30px;">{!! $category->description !!}</p>
                            @endif
                        </div>
                    </div>
                </div>
                <hr style="color:black;">
            </div>
        </section>
        
        <div class="container mb-5">
        <div class="specifications-table">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 5%;">Sr.No</th>
                            <th style="width: 30%;">Description</th>
                            <th style="width: 15%;">Dimension</th>
                            <th style="width: 15%;">Specification</th>
                            <th style="width: 15%;">Packaging</th>
                            <th style="width: 20%;" class="text-center">Enquiry</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($category->specifications as $index => $spec)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $spec->description ?? '-' }}</td>
                            <td>{{ $spec->dimension ?? '-' }}</td>
                            <td>{{ $spec->specification ?? '-' }}</td>
                            <td>{{ $spec->packaging ?? '-' }}</td>
                            <td class="text-center">
                                <a href="javascript:void(0)" 
                                   class="whatsapp-btn"
                                   onclick="sendWhatsAppEnquiry('{{ $category->category_name }}', '{{ $spec->description }}', '{{ $spec->dimension }}', '{{ $spec->specification }}', '{{ $spec->packaging }}')">
                                    <i class="fab fa-whatsapp"></i>
                                    Enquire Now
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted">No specifications available for this category.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

        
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
                            <div class="submit-area">
                                <button type="submit" class="btn btn-primary btn-block">Get in Touch</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
<script>
        function sendWhatsAppEnquiry(categoryName, description, dimension, specification, packaging) {
            // Your WhatsApp number (with country code, without + sign)
            const phoneNumber = '917300005026'; //your actual WhatsApp number
            
            // Prepare the message
            let message = `Hello! I'm interested in the following product:\n\n`;
            message += `*Category:* ${categoryName}\n`;
            message += `*Description:* ${description || 'N/A'}\n`;
            message += `*Dimension:* ${dimension || 'N/A'}\n`;
            message += `*Specification:* ${specification || 'N/A'}\n`;
            message += `*Packaging:* ${packaging || 'N/A'}\n\n`;
            message += `Please provide more information and pricing details.`;
            
            // Encode the message for URL
            const encodedMessage = encodeURIComponent(message);
            
            // Create WhatsApp URL
            const whatsappURL = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;
            
            // Open WhatsApp
            window.open(whatsappURL, '_blank');
        }
    </script>

@endsection