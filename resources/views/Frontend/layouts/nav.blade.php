<!-- Start header -->
<?php
$header = DB::table('headers')->where('id',1)->first(); 
$footer=DB::table('footers')->select('*')->first();
?>
<header id="header">

    <div class="wpo-site-header wpo-site-header-s3">
        <nav class="navigation navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <!--<div class="col-lg-3 col-md-3 col-3 d-lg-none dl-block">-->
                    <!--    <div class="mobail-menu">-->
                    <!--        <button type="button" class="navbar-toggler open-btn">-->
                    <!--            <span class="sr-only">Toggle navigation</span>-->
                    <!--            <span class="icon-bar first-angle"></span>-->
                    <!--            <span class="icon-bar middle-angle"></span>-->
                    <!--            <span class="icon-bar last-angle"></span>-->
                    <!--        </button>-->
                    <!--    </div>-->
                    <!--</div>-->

                    <div class="col-lg-2 col-md-6 col-6">
                        <div class="navbar-header text-center">
                            <a class="navbar-brand" href="{{ url('/') }}">
                                @if(isset($header) && $header->image)
                                    <img src="{{ asset('/Backend/images/headers/' . $header->image) }}" 
                                         alt="{{ $header->image_alt_tag ?? 'Site Logo' }}" 
                                         style="width: auto; display: inline-block;">
                                @else
                                    <img src="{{ asset('/Backend/images/headers/default-logo.png') }}" 
                                         alt="Default Logo" 
                                         style="max-height: 60px; width: auto; display: inline-block;">
                                @endif
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-7 col-md-1 col-1">
                        <div id="navbar" class="collapse navbar-collapse navigation-holder">
                            <button class="menu-close"><i class="ti-close"></i></button>
                            <ul class="nav navbar-nav mb-2 mb-lg-0 justify-content-start text-start" style="padding: 15px 20px;">
                                <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
                                <li><a href="{{ url('/abouts') }}" class="{{ request()->is('abouts') ? 'active' : '' }}">About Us</a></li>
                                <li><a href="{{ url('/products') }}" class="{{ request()->is('products') ? 'active' : '' }}">Our Products</a></li>
                                <li><a href="{{ url('/capabilities') }}" class="{{ request()->is('capabilities') ? 'active' : '' }}">Capabilities</a></li>
                                <li><a href="{{ url('/blog') }}" class="{{ request()->is('blog') ? 'active' : '' }}">Blogs</a></li>
                                <li><a href="{{ url('/contact') }}" class="{{ request()->is('contact') ? 'active' : '' }}">Contact Us</a></li>
                                <li class="d-lg-none">
                                    <a class="theme-btn" href="#" data-toggle="modal" data-target="#catalogueModal" >
                                        Download Catalogue
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-2 col-2">
                        <div class="header-right">
                            <div class="close-form">
                                <a class="theme-btn" href="#" data-toggle="modal" data-target="#catalogueModal">Download Catalogue</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-3 d-lg-none d-flex justify-content-end">
                        <div class="mobail-menu" style="">
                            <button type="button" class="navbar-toggler open-btn">
                                <span class="sr-only">Toggle navigation</span>
                                <span class="icon-bar first-angle"></span>
                                <span class="icon-bar middle-angle"></span>
                                <span class="icon-bar last-angle"></span>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </nav>
    </div>

    <script>
    window.addEventListener('scroll', function() {
        const header = document.querySelector('.wpo-site-header');
        if (window.scrollY > 100) {
            header.classList.add('sticky');
        } else {
            header.classList.remove('sticky');
        }
    });
    </script>
</header>

<!-- Catalogue Modal -->
<div class="modal fade" id="catalogueModal" tabindex="-1" role="dialog" aria-labelledby="catalogueModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header" style="padding-top:50px;">
                <h5 class="modal-title" id="catalogueModalLabel">Contact Us</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="catalogueForm" action="{{ route('catalogue_inquiry_store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="modal_name">Name *</label>
                        <input type="text" class="form-control" id="modal_name" name="name" >
                        <small class="text-danger" id="modal_name_error"></small>
                    </div>
                    <div class="form-group">
                        <label for="modal_email">Email *</label>
                        <input type="email" class="form-control" id="modal_email" name="email" >
                        <small class="text-danger" id="modal_email_error"></small>
                    </div>
                    <div class="form-group">
                        <label for="modal_phone">Phone *</label>
                        <input type="tel" class="form-control" id="modal_phone" name="phone" >
                        <small class="text-danger" id="modal_phone_error"></small>
                    </div>
                    <div class="form-group">
                        <label for="modal_address">Address *</label>
                        <input type="text" class="form-control" id="modal_address" name="address">
                        <small class="text-danger" id="modal_address_error"></small>
                    </div>
                    <div class="form-group">
                        <label for="modal_message">Message (Optional)</label>
                        <textarea class="form-control" id="modal_message" name="message" rows="3"></textarea>
                        <small class="text-danger" id="modal_message_error"></small>
                    </div>
                    <button type="submit" class="theme-btn" style="width:100%;">Get in Touch</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Styling -->
<style>
.modal-dialog {
  padding-top:50px;
  max-width: 500px;
  margin: 1.75rem auto;
}

.modal-content {
  border-radius: 10px;
  overflow: hidden;
}

.modal-body {
  max-height: 70vh;
  overflow-y: auto;
}

body.modal-open {
  overflow: visible !important;
  padding-right: 0 !important;
}

.modal-header .close {
  position: absolute;
  right: 20px;
  top: 20px;
  z-index: 10;
  font-size: 1.5rem;
  color: #000;
  opacity: 1;
}

@media (max-width: 768px) {
  .modal-dialog {
    margin: 20px;
  }
  .modal-body {
    max-height: 60vh;
  }
}

/* Contact Form Error Styles */
#catalogueForm .has-error input,
#catalogueForm .has-error textarea {
    border: 2px solid #dc3545 !important;
    background-color: #fff5f5 !important;
}

#catalogueForm .text-danger {
    display: block;
    color: #dc3545;
    font-size: 12px;
    font-weight: 500;
    margin-top: 5px;
}
</style>

<!-- Modal Validation Script -->
<script>
window.addEventListener('load', function() {
    const nameInput = document.getElementById('modal_name');
    const phoneInput = document.getElementById('modal_phone');
    const emailInput = document.getElementById('modal_email');
    const addressInput = document.getElementById('modal_address');
    const messageInput = document.getElementById('modal_message');
    const form = document.getElementById('catalogueForm');

    const errors = {
        name: { 
            numbers: 'Numbers are not allowed.', 
            invalid: 'Only letters, spaces, hyphens, dots allowed.', 
            minLength: 'At least 2 characters required.', 
            required: 'Name is required.' 
        },
        phone: { 
            numbers: 'Only numbers allowed.', 
            invalid: 'Phone must be 10 digits.', 
            sequential: 'Invalid phone number (sequential digits not allowed).',
            repeated: 'Invalid phone number (all same digits not allowed).',
            required: 'Phone is required.' 
        },
        email: { 
            invalid: 'Enter a valid email address.', 
            format: 'Email format is incorrect.',
            required: 'Email is required.' 
        },
        address: { 
            minLength: 'At least 5 characters required.', 
            numbersOnly: 'Address cannot contain only numbers.',
            required: 'Address is required.' 
        },
        message: { 
            minLength: 'At least 10 characters required if provided.' 
        }
    };

    function showError(fieldName, message) {
        const errorSpan = document.getElementById('modal_' + fieldName + '_error');
        const input = document.getElementById('modal_' + fieldName);
        if(errorSpan) { errorSpan.textContent = message; }
        if(input) { input.closest('.form-group').classList.add('has-error'); }
    }

    function clearError(fieldName) {
        const errorSpan = document.getElementById('modal_' + fieldName + '_error');
        const input = document.getElementById('modal_' + fieldName);
        if(errorSpan) { errorSpan.textContent = ''; }
        if(input) { input.closest('.form-group').classList.remove('has-error'); }
    }

    // Phone validation functions
    function isSequentialPhone(phone) {
        // Check for sequential ascending (0123456789, 1234567890)
        for(let i = 0; i < phone.length - 1; i++) {
            let isSequential = true;
            for(let j = 0; j < phone.length - 1; j++) {
                if(parseInt(phone[j + 1]) !== (parseInt(phone[j]) + 1) % 10) {
                    isSequential = false;
                    break;
                }
            }
            if(isSequential) return true;
        }
        
        // Check for sequential descending (9876543210, 8765432109, etc)
        for(let i = 0; i < phone.length - 1; i++) {
            let isSequential = true;
            for(let j = 0; j < phone.length - 1; j++) {
                let expected = parseInt(phone[j]) - 1;
                if(expected < 0) expected = 9;
                if(parseInt(phone[j + 1]) !== expected) {
                    isSequential = false;
                    break;
                }
            }
            if(isSequential) return true;
        }
        return false;
    }

    function isRepeatedDigits(phone) {
        // Check if all digits are the same (9999999999, 0000000000, etc)
        return /^(\d)\1{9}$/.test(phone);
    }

    function validatePhone(phone) {
        if(!phone || phone.length !== 10) {
            return { valid: false, error: errors.phone.invalid };
        }
        if(isRepeatedDigits(phone)) {
            return { valid: false, error: errors.phone.repeated };
        }
        if(isSequentialPhone(phone)) {
            return { valid: false, error: errors.phone.sequential };
        }
        return { valid: true };
    }

    // Email validation function
    function validateEmail(email) {
        // Basic format check
        const basicPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(!basicPattern.test(email)) {
            return { valid: false, error: errors.email.invalid };
        }

        // More strict validation
        const strictPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if(!strictPattern.test(email)) {
            return { valid: false, error: errors.email.format };
        }

        // Check for invalid patterns
        const parts = email.split('@');
        const localPart = parts[0];
        const domainPart = parts[1];

        // Local part should not start/end with dot or have consecutive dots
        if(localPart.startsWith('.') || localPart.endsWith('.') || /\.\./.test(localPart)) {
            return { valid: false, error: errors.email.format };
        }

        // Domain should have valid format
        if(domainPart.startsWith('.') || domainPart.endsWith('.') || 
           domainPart.startsWith('-') || domainPart.endsWith('-')) {
            return { valid: false, error: errors.email.format };
        }

        return { valid: true };
    }

    // Address validation function
    function validateAddress(address) {
        if(!address || address.trim().length < 5) {
            return { valid: false, error: errors.address.minLength };
        }

        // Check if address contains only numbers, spaces, and basic punctuation
        const onlyNumbersPattern = /^[\d\s,.-]+$/;
        if(onlyNumbersPattern.test(address.trim())) {
            return { valid: false, error: errors.address.numbersOnly };
        }

        // Address must contain at least some letters
        if(!/[a-zA-Z]/.test(address)) {
            return { valid: false, error: errors.address.numbersOnly };
        }

        return { valid: true };
    }

    // Name validation
    nameInput.addEventListener('input', function() {
        const value = this.value;
        if(/\d/.test(value)) { 
            showError('name', errors.name.numbers); 
            this.value = value.replace(/\d/g,''); 
            return; 
        }
        if(/[^a-zA-Z\s.\-]/.test(value)) { 
            showError('name', errors.name.invalid); 
            this.value = value.replace(/[^a-zA-Z\s.\-]/g,''); 
            return; 
        }
        if(value.trim().length >= 2) clearError('name');
    });

    // Phone validation with blur event for complete validation
    phoneInput.addEventListener('input', function() { 
        this.value = this.value.replace(/\D/g,'').substring(0,10); 
        if(this.value.length === 10) {
            const validation = validatePhone(this.value);
            if(validation.valid) {
                clearError('phone');
            } else {
                showError('phone', validation.error);
            }
        } else if(this.value.length > 0) {
            clearError('phone');
        }
    });

    phoneInput.addEventListener('blur', function() {
        if(this.value.length === 10) {
            const validation = validatePhone(this.value);
            if(!validation.valid) {
                showError('phone', validation.error);
            }
        }
    });

    // Email validation
    emailInput.addEventListener('blur', function() {
        const value = this.value.trim();
        if(value) {
            const validation = validateEmail(value);
            if(validation.valid) {
                clearError('email');
            } else {
                showError('email', validation.error);
            }
        }
    });

    emailInput.addEventListener('input', function() {
        if(this.value.trim()) {
            // Clear error while typing, will validate on blur
            const hasError = document.getElementById('modal_email_error').textContent;
            if(hasError) {
                const validation = validateEmail(this.value.trim());
                if(validation.valid) clearError('email');
            }
        }
    });

    // Address validation
    addressInput.addEventListener('blur', function() {
        const value = this.value.trim();
        if(value) {
            const validation = validateAddress(value);
            if(validation.valid) {
                clearError('address');
            } else {
                showError('address', validation.error);
            }
        }
    });

    addressInput.addEventListener('input', function() {
        if(this.value.trim().length >= 5) {
            const validation = validateAddress(this.value.trim());
            if(validation.valid) clearError('address');
        }
    });

    // Message validation
    messageInput.addEventListener('input', function() { 
        const value = this.value.trim();
        if(!value) {
            clearError('message');
        } else if(value.length >= 10) {
            clearError('message');
        }
    });

    // Form submission validation
    form.addEventListener('submit', function(e) {
        let isValid = true;

        // Name validation
        if(!nameInput.value.trim() || nameInput.value.trim().length < 2) { 
            showError('name', errors.name.minLength); 
            isValid = false; 
        }

        // Phone validation
        const phoneValidation = validatePhone(phoneInput.value.trim());
        if(!phoneValidation.valid) {
            showError('phone', phoneValidation.error);
            isValid = false;
        }

        // Email validation
        const emailValidation = validateEmail(emailInput.value.trim());
        if(!emailValidation.valid) {
            showError('email', emailValidation.error);
            isValid = false;
        }

        // Address validation
        const addressValidation = validateAddress(addressInput.value.trim());
        if(!addressValidation.valid) {
            showError('address', addressValidation.error);
            isValid = false;
        }

        // Message validation (optional field)
        const messageValue = messageInput.value.trim();
        if(messageValue && messageValue.length < 10) { 
            showError('message', errors.message.minLength); 
            isValid = false; 
        }

        if(!isValid) {
            e.preventDefault();
            const firstError = form.querySelector('.has-error');
            if(firstError) firstError.scrollIntoView({ behavior:'smooth', block:'center' });
        }
    });
});
</script>

<!-- Laravel Session Success Popup -->
@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'success',
        title: 'Thank You!',
        text: '{{ session('success') }}',
        confirmButtonColor: '#007bff',
        confirmButtonText: 'OK'
    }).then(() => {
        // Close the modal
        $('#catalogueModal').modal('hide');
        
        // Reset form
        document.getElementById('catalogueForm').reset();
    });
});
</script>
@endif
