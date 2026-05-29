<?php 
    $currentURL = url()->current(); 
    $slug = basename(parse_url($currentURL, PHP_URL_PATH)); 
    $BreadCrumb = Helper::Breadcrumb($slug);
?>

@extends('Frontend.layouts.app')

<style>
    /* Modern Clean Design - Contact Page */
    
    /* Animations */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(30px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
    }

    /* Main Section */
    .modern-contact-section {
        padding-top: 100px;
        background: #1e3c72;
        position: relative;
        overflow: hidden;
    }

    .modern-contact-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 600px;
        height: 600px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    .modern-contact-section::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
    }

    /* Header Section */
    .contact-header {
        text-align: center;
        margin-bottom: 70px;
        position: relative;
        z-index: 1;
        animation: fadeInUp 0.8s ease-out;
    }

    .contact-header h1 {
        font-size: 48px;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 15px;
        letter-spacing: -1px;
    }

    .contact-header p {
        font-size: 18px;
        color: rgba(255, 255, 255, 0.9);
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.7;
    }

    /* Main Grid Layout */
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 40px;
        position: relative;
        z-index: 1;
        animation: fadeIn 1s ease-out 0.3s both;
    }

    /* Contact Info Cards */
    .contact-info-wrapper {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .contact-info-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(255, 255, 255, 0.5);
        animation: slideInLeft 0.8s ease-out both;
    }

    .contact-info-card:nth-child(1) { animation-delay: 0.2s; }
    .contact-info-card:nth-child(2) { animation-delay: 0.3s; }
    .contact-info-card:nth-child(3) { animation-delay: 0.4s; }

    .contact-info-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.15);
        background: #ffffff;
    }

    .contact-info-card .icon-wrapper {
        width: 65px;
        height: 65px;
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(30, 60, 114, 0.3);
    }

    .contact-info-card:hover .icon-wrapper {
        transform: rotate(5deg) scale(1.1);
        box-shadow: 0 15px 40px rgba(30, 60, 114, 0.4);
    }

    .contact-info-card .icon-wrapper i:before {
        font-size: 28px;
        color: #ffffff;
    }

    .contact-info-card h3 {
        font-size: 20px;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 12px;
    }

    .contact-info-card p {
        font-size: 15px;
        color: #6c757d;
        margin-bottom: 5px;
        line-height: 1.6;
    }

    .contact-info-card a {
        color: #2a5298;
        text-decoration: none;
        transition: color 0.3s ease;
        font-weight: 500;
    }

    .contact-info-card a:hover {
        color: #1e3c72;
    }

    /* Contact Form */
    .contact-form-wrapper {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 50px;
        border-radius: 25px;
        box-shadow: 0 25px 70px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.5);
        animation: slideInRight 0.8s ease-out 0.3s both;
    }

    .contact-form-wrapper h2 {
        font-size: 32px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 10px;
    }

    .contact-form-wrapper .subtitle {
        font-size: 15px;
        color: #6c757d;
        margin-bottom: 35px;
        display: block;
    }

    .form-group {
        margin-bottom: 25px;
        animation: fadeInUp 0.6s ease-out both;
    }

    .form-group:nth-child(1) { animation-delay: 0.4s; }
    .form-group:nth-child(2) { animation-delay: 0.5s; }
    .form-group:nth-child(3) { animation-delay: 0.6s; }
    .form-group:nth-child(4) { animation-delay: 0.7s; }
    .form-group:nth-child(5) { animation-delay: 0.8s; }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 15px 20px;
        font-size: 15px;
        color: #2c3e50;
        background: #f8f9fa;
        border: 2px solid transparent;
        border-radius: 12px;
        transition: all 0.3s ease;
        font-family: inherit;
        outline: none;
    }

    .form-group textarea {
        min-height: 140px;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        background: #ffffff;
        border-color: #2a5298;
        box-shadow: 0 0 0 4px rgba(42, 82, 152, 0.1);
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: #adb5bd;
    }

    .submit-btn {
        width: 100%;
        padding: 18px;
        font-size: 16px;
        font-weight: 600;
        color: #ffffff;
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border: none;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.4s ease;
        box-shadow: 0 10px 30px rgba(30, 60, 114, 0.3);
        animation: fadeInUp 0.6s ease-out 0.9s both;
        position: relative;
        overflow: hidden;
    }

    .submit-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.6s ease;
    }

    .submit-btn:hover::before {
        left: 100%;
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(30, 60, 114, 0.4);
    }

    .submit-btn:active {
        transform: translateY(-1px);
    }

    /* Map Section */
    .map-section {
        margin-top: 0;
        padding-top: 80px;
        margin-left: -50vw;
        margin-right: -50vw;
        left: 50%;
        right: 50%;
        position: relative;
        width: 100vw;
        overflow: hidden;
        animation: fadeInUp 1s ease-out 0.5s both;
    }

    .map-section iframe {
        width: 100%;
        height: 500px;
        border: 0;
        display: block;
    }

    /* Error Message Styling */
    .error-message {
        display: block;
        margin-top: 5px;
        font-size: 12px;
        font-weight: 500;
    }

    .form-group.has-error input,
    .form-group.has-error textarea {
        border-color: #dc3545;
        background: #fff5f5;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .contact-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .contact-header h1 {
            font-size: 38px;
        }

        .contact-form-wrapper {
            padding: 40px 30px;
        }
    }

    @media (max-width: 768px) {
        .modern-contact-section {
            padding: 60px 20px;
        }

        .contact-header {
            margin-bottom: 50px;
        }

        .contact-header h1 {
            font-size: 32px;
        }

        .contact-header p {
            font-size: 16px;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .contact-form-wrapper {
            padding: 35px 25px;
        }

        .contact-form-wrapper h2 {
            font-size: 26px;
        }

        .map-section iframe {
            height: 400px;
        }

        .contact-info-card {
            padding: 30px;
        }
    }

    /* Hide default styles */
    .wpo-site-footer .social-widget ul li a {
        padding-top: 8px;
    }
    
/* Contact Form Error Styles */
.contact-form-wrapper .error-message {
    display: block !important;
    color: #dc3545 !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    margin-top: 5px !important;
    line-height: 1.4 !important;
    visibility: visible !important;
    opacity: 1 !important;
}

.contact-form-wrapper .form-group.has-error input,
.contact-form-wrapper .form-group.has-error textarea {
    border: 2px solid #dc3545 !important;
    background-color: #fff5f5 !important;
}

/* Make sure error spans are visible */
span.error-message {
    display: block !important;
    min-height: 0 !important;
}

span.error-message:empty {
    display: none !important;
}
</style>

@section('content')
    <!-- Breadcrumb Section -->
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

    <!-- Modern Contact Section -->
    <section class="modern-contact-section">
        <div class="container">
            <!-- Header -->
            <div class="contact-header">
                <h1>Get In Touch</h1>
                <p>Have a question or want to work together? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            </div>

            <!-- Main Grid -->
            <div class="contact-grid">
                <!-- Contact Info -->
                <div class="contact-info-wrapper">
                    <!-- Address Card -->
                    <div class="contact-info-card">
                        <div class="icon-wrapper">
                            <i class="fi flaticon-placeholder"></i>
                        </div>
                        <h3>Our Location</h3>
                        <p>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($footer->address) }}" target="_blank">
                                {!! $footer->address !!}
                            </a>
                        </p>
                    </div>

                    <!-- Email Card -->
                    <div class="contact-info-card">
                        <div class="icon-wrapper">
                            <i class="fi flaticon-email"></i>
                        </div>
                        <h3>Email Address</h3>
                        <p><a href="mailto:{{$footer->email1}}">{{$footer->email1}}</a></p>
                        <p><a href="mailto:{{$footer->email2}}">{{$footer->email2}}</a></p>
                    </div>

                    <!-- Phone Card -->
                    <div class="contact-info-card">
                        <div class="icon-wrapper">
                            <i class="fi flaticon-phone-call"></i>
                        </div>
                        <h3>Phone Number</h3>
                        <p><a href="tel:{{$footer->phone1}}">{{$footer->phone1}}</a></p>
                        <p><a href="tel:{{$footer->phone2}}">{{$footer->phone2}}</a></p>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form-wrapper">
                    <h2>Send Us a Message</h2>
                    <span class="subtitle">Fill out the form below and we'll get back to you shortly</span>
                    
                    <!-- Success/Error Messages -->
                    <!--@if(session('success'))-->
                    <!--    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">-->
                    <!--        <strong>Success!</strong> {{ session('success') }}-->
                    <!--        <button type="button" class="close" data-dismiss="alert" aria-label="Close">-->
                    <!--            <span aria-hidden="true">&times;</span>-->
                    <!--        </button>-->
                    <!--    </div>-->
                    <!--@endif-->
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Validation Errors:</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    
                    <form action="{{ route('inquiry_store') }}" method="post" id="contactForm">
                        @csrf
                        
                        <div class="form-row">
                            <div class="form-group @error('name') has-error @enderror">
                                <label for="contact_name">Full Name *</label>
                                <input type="text" id="contact_name" name="name" 
                                       placeholder="John Doe" 
                                       value="{{ old('name') }}"
                                       maxlength="50">
                                <span class="text-danger error-message" id="contact_name-error"></span>
                            </div>
                        
                            <div class="form-group @error('phone') has-error @enderror">
                                <label for="contact_phone">Phone Number *</label>
                                <input type="text" id="contact_phone" name="phone" 
                                       placeholder="9876543210" 
                                       value="{{ old('phone') }}"
                                       maxlength="10">
                                <span class="text-danger error-message" id="contact_phone-error"></span>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group @error('email') has-error @enderror">
                                <label for="contact_email">Email Address *</label>
                                <input type="email" id="contact_email" name="email" 
                                       placeholder="john@example.com" 
                                       value="{{ old('email') }}">
                                <span class="text-danger error-message" id="contact_email-error"></span>
                            </div>
                        
                            <div class="form-group @error('address') has-error @enderror">
                                <label for="contact_address">Address *</label>
                                <input type="text" id="contact_address" name="address" 
                                       placeholder="Your address" 
                                       value="{{ old('address') }}"
                                       maxlength="200">
                                <span class="text-danger error-message" id="contact_address-error"></span>
                            </div>
                        </div>
                        
                        <div class="form-group @error('message') has-error @enderror">
                            <label for="contact_message">Your Message (Optional)</label>
                            <textarea id="contact_message" name="message" 
                                      placeholder="Tell us more about your inquiry... (minimum 10 characters if provided)"
                                      maxlength="1000">{{ old('message') }}</textarea>
                            <span class="text-danger error-message" id="contact_message-error"></span>
                        </div>
                
                        <button type="submit" class="submit-btn">Send Message</button>
                    </form>
                </div>
            </div>

            <!-- Map Section -->
            <div class="map-section">
                <iframe src="{{ $footer->location }}" allowfullscreen loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
 <!--Add this JavaScript at the bottom, AFTER-->
<script>
window.addEventListener('load', function() {
    console.log('=== CONTACT FORM VALIDATION STARTING ===');

    // Get form elements
    const nameInput = document.getElementById('contact_name');
    const phoneInput = document.getElementById('contact_phone');
    const emailInput = document.getElementById('contact_email');
    const addressInput = document.getElementById('contact_address');
    const messageInput = document.getElementById('contact_message');
    const form = document.getElementById('contactForm');

    if (!nameInput || !phoneInput || !form) {
        console.error('ERROR: Form elements not found!');
        return;
    }

    // Error messages
    const errors = {
        name: {
            numbers: 'Numbers are not allowed in Full Name.',
            invalid: 'Only alphabets, spaces, hyphens (-), and dots (.) are allowed.',
            minLength: 'Full Name must be at least 2 characters.',
            required: 'Full Name is required.'
        },
        phone: {
            invalid: 'Enter a valid 10-digit mobile number (starting with 6-9).',
            required: 'Phone Number is required.'
        },
        email: {
            invalid: 'Please enter a valid email address.',
            required: 'Email Address is required.'
        },
        address: {
            minLength: 'Address must be at least 5 characters.',
            numbersOnly: 'Address cannot contain only numbers.',
            required: 'Address is required.'
        },
        message: {
            minLength: 'Message must be at least 10 characters if provided.',
            numbersOnly: 'Message cannot contain only numbers.'
        }
    };

    // === Helper Functions ===
    function showError(field, msg) {
        const errorSpan = document.getElementById('contact_' + field + '-error');
        const input = document.getElementById('contact_' + field);
        if (errorSpan) {
            errorSpan.textContent = msg;
            errorSpan.style.cssText =
                'display:block;color:#dc3545;font-size:12px;margin-top:5px;font-weight:500;';
        }
        if (input) {
            const group = input.closest('.form-group');
            if (group) group.classList.add('has-error');
        }
    }

    function clearError(field) {
        const errorSpan = document.getElementById('contact_' + field + '-error');
        const input = document.getElementById('contact_' + field);
        if (errorSpan) {
            errorSpan.textContent = '';
            errorSpan.style.display = 'none';
        }
        if (input) {
            const group = input.closest('.form-group');
            if (group) group.classList.remove('has-error');
        }
    }

    // === NAME VALIDATION ===
    function validateName(name) {
        if (!name.trim()) return { valid: false, error: errors.name.required };
        if (/\d/.test(name)) return { valid: false, error: errors.name.numbers };
        if (/[^a-zA-Z\s.\-]/.test(name))
            return { valid: false, error: errors.name.invalid };
        if (name.trim().length < 2)
            return { valid: false, error: errors.name.minLength };
        return { valid: true };
    }

    nameInput.addEventListener('input', function() {
        const result = validateName(this.value);
        if (result.valid) clearError('name');
        else showError('name', result.error);
    });

    nameInput.addEventListener('blur', function() {
        const result = validateName(this.value);
        if (result.valid) clearError('name');
        else showError('name', result.error);
    });

    // === PHONE VALIDATION ===
    function validatePhone(phone) {
        if (!phone) return { valid: false, error: errors.phone.required };
        if (!/^\d{10}$/.test(phone)) return { valid: false, error: errors.phone.invalid };
        if (!/^[6-9]/.test(phone)) return { valid: false, error: errors.phone.invalid };
        if (/^(\d)\1{9}$/.test(phone)) return { valid: false, error: errors.phone.invalid };
        return { valid: true };
    }

    phoneInput.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '').substring(0, 10);
        const result = validatePhone(this.value);
        if (result.valid || !this.value) clearError('phone');
        else showError('phone', result.error);
    });

    phoneInput.addEventListener('blur', function() {
        const result = validatePhone(this.value.trim());
        if (result.valid) clearError('phone');
        else showError('phone', result.error);
    });

    // === EMAIL VALIDATION ===
    function validateEmail(email) {
        if (!email.trim()) return { valid: false, error: errors.email.required };
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email))
            return { valid: false, error: errors.email.invalid };
        return { valid: true };
    }

    emailInput.addEventListener('input', function() {
        const result = validateEmail(this.value);
        if (result.valid) clearError('email');
        else showError('email', result.error);
    });

    emailInput.addEventListener('blur', function() {
        const result = validateEmail(this.value);
        if (result.valid) clearError('email');
        else showError('email', result.error);
    });

    // === ADDRESS VALIDATION ===
    function validateAddress(address) {
        if (!address.trim()) return { valid: false, error: errors.address.required };
        if (address.trim().length < 5)
            return { valid: false, error: errors.address.minLength };
        const onlyNumbersPattern = /^[\d\s,.-]+$/;
        if (onlyNumbersPattern.test(address))
            return { valid: false, error: errors.address.numbersOnly };
        if (!/[a-zA-Z]/.test(address))
            return { valid: false, error: errors.address.numbersOnly };
        return { valid: true };
    }

    addressInput.addEventListener('input', function() {
        const result = validateAddress(this.value);
        if (result.valid) clearError('address');
        else showError('address', result.error);
    });

    addressInput.addEventListener('blur', function() {
        const result = validateAddress(this.value);
        if (result.valid) clearError('address');
        else showError('address', result.error);
    });

    // === MESSAGE VALIDATION ===
    function validateMessage(message) {
        if (!message.trim()) return { valid: true }; // optional
        const onlyNumbersPattern = /^[\d\s,.-]+$/;
        if (onlyNumbersPattern.test(message))
            return { valid: false, error: errors.message.numbersOnly };
        if (message.trim().length < 10)
            return { valid: false, error: errors.message.minLength };
        return { valid: true };
    }

    messageInput.addEventListener('input', function() {
        const result = validateMessage(this.value);
        if (result.valid) clearError('message');
        else showError('message', result.error);
    });

    messageInput.addEventListener('blur', function() {
        const result = validateMessage(this.value);
        if (result.valid) clearError('message');
        else showError('message', result.error);
    });

    // === FORM SUBMIT VALIDATION ===
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const fields = {
            name: validateName(nameInput.value),
            phone: validatePhone(phoneInput.value),
            email: validateEmail(emailInput.value),
            address: validateAddress(addressInput.value),
            message: validateMessage(messageInput.value)
        };

        let isValid = true;
        for (const [field, result] of Object.entries(fields)) {
            if (!result.valid) {
                showError(field, result.error);
                isValid = false;
            } else clearError(field);
        }

        if (isValid) {
            console.log('✅ Form is valid, submitting...');
            this.submit();
        } else {
            console.log('❌ Form has validation errors');
            const firstError = document.querySelector('.has-error');
            if (firstError)
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    console.log('=== VALIDATION SETUP COMPLETE ===');
});
</script>


@endsection

