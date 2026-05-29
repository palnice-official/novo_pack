@include('admin.header')
<style>
    .form-control {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }
    textarea.form-control {
        resize: vertical;
        overflow: auto;
    }
    .invalid-feedback {
        display: none;
    }
    .is-invalid ~ .invalid-feedback {
        display: block;
    }
    .img-thumbnail {
        max-width: 100px;
        margin-right: 10px;
        margin-bottom: 10px;
    }
    h3{
         color: #000!important;
    }
</style>
<section class="pcoded-main-container">
    <div class="pcoded-content">
        <!-- Breadcrumb -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h3 class="m-b-10">Update Product</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('home') }}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ url('product') }}">Product</a></li>
                            <li class="breadcrumb-item active">Update Product</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Breadcrumb -->
        <!-- Main Form Section -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0">Update Product</h4>
                            <a href="{{ url('product') }}" class="btn btn-outline-primary btn-sm">
                                <i class="feather icon-arrow-left"></i> Back
                            </a>
                        </div>
                        <!-- Validation Error Display -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Whoops!</strong> Please fix the following issues:
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <!-- Product Edit Form -->
                        <form id="productForm" action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Category -->
                                    <div class="form-group">
                                        <label for="category_id" class="fw-bold">Category Name <span class="text-danger">*</span></label>
                                        <select id="categorySelect" name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->category_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <!-- Product Name -->
                                    <div class="form-group">
                                        <label for="name" class="fw-bold">Product Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" id="category_name" class="form-control @error('name') is-invalid @enderror"
                                               placeholder="Enter Product Name" value="{{ old('name', $product->name) }}"
                                               pattern="[A-Za-z\s\-\']{1,100}" title="Only alphabetic characters, spaces, hyphens, or apostrophes are allowed" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <!-- Slug -->
                                    <div class="form-group">
                                        <label for="slug" class="fw-bold">Slug <span class="text-danger">*</span></label>
                                        <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror"
                                               placeholder="Enter Slug" value="{{ old('slug', $product->slug) }}" required>
                                        @error('slug')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <!-- Description -->
                            <!--<div class="form-group">-->
                            <!--    <label for="description" class="fw-bold">Description <span class="text-danger">*</span></label>-->
                            <!--    <textarea class="form-control @error('description') is-invalid @enderror" id="description"-->
                            <!--              name="description" rows="5" placeholder="Enter Description" required>{{ old('description', $product->description) }}</textarea>-->
                            <!--    @error('description')-->
                            <!--        <div class="invalid-feedback">{{ $message }}</div>-->
                            <!--    @enderror-->
                            <!--</div>-->
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Description</label>
                                <div class="col-sm-12">
                                    <textarea class="textarea form-control @error('description') is-invalid @enderror"
                                              rows="50" cols="50" name="description" id="description"
                                              placeholder="Enter Description">{{ old('description', $product->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <!-- Long Description -->
                            <!--<div class="form-group">-->
                            <!--    <label for="long_desc" class="fw-bold">Long Description <span class="text-danger">*</span></label>-->
                            <!--    <textarea class="form-control @error('long_desc') is-invalid @enderror" id="long_desc"-->
                            <!--              name="long_desc" rows="10" placeholder="Enter Long Description" required>{{ old('long_desc', $product->long_desc) }}</textarea>-->
                            <!--    @error('long_desc')-->
                            <!--        <div class="invalid-feedback">{{ $message }}</div>-->
                            <!--    @enderror-->
                            <!--</div>-->
                            
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Long Description</label>
                                <div class="col-sm-12">
                                    <textarea class="textarea form-control @error('long_desc') is-invalid @enderror"
                                              rows="50" cols="50" name="description" id="long_desc"
                                              placeholder="Enter Description">{{ old('long_desc', $product->long_desc) }}</textarea>
                                    @error('long_desc')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Image -->
                                    <div class="form-group">
                                        <label for="p_img" class="fw-bold">Images <small class="text-muted">(Min 710x300px, .jpg, .jpeg, .png, .webp, .svg)</small></label>
                                        <input type="file" name="image[]" id="p_img" class="form-control @error('image.*') is-invalid @enderror"
                                               accept="image/jpeg,image/jpg,image/png,image/webp,image/svg+xml" multiple onchange="previewProductImages(event)">
                                        @error('image.*')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="mt-2" id="image_preview_container">
                                            @php
                                                $multiImages = explode('|', $product->image ?? '');
                                            @endphp
                                            @foreach ($multiImages as $image)
                                                @if (!empty($image))
                                                    <img class="img-thumbnail"
                                                         src="{{ asset('/Backend/images/products/' . $image) }}"
                                                         alt="{{ $product->alt_tag }}"
                                                         style="max-width: 100px;">
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <!-- Alt Tag -->
                                    <div class="form-group">
                                        <label for="alt_tag" class="fw-bold">Alt Tag <span class="text-danger">*</span></label>
                                        <input type="text" name="alt_tag" id="alt_tag" class="form-control @error('alt_tag') is-invalid @enderror"
                                               placeholder="Enter Alt Tag" value="{{ old('alt_tag', $product->alt_tag) }}" required>
                                        @error('alt_tag')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Meta Title -->
                                    <div class="form-group">
                                        <label for="meta_title" class="fw-bold">Meta Title</label>
                                        <input type="text" name="meta_title" class="form-control @error('meta_title') is-invalid @enderror"
                                               placeholder="Enter Meta Title" value="{{ old('meta_title', $product->meta_title) }}">
                                        @error('meta_title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <!-- Meta Description -->
                                    <div class="form-group">
                                        <label for="meta_description" class="fw-bold">Meta Description</label>
                                        <input type="text" name="meta_description" class="form-control @error('meta_description') is-invalid @enderror"
                                               placeholder="Enter Meta Description" value="{{ old('meta_description', $product->meta_description) }}">
                                        @error('meta_description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <!-- Meta Keyword -->
                                    <div class="form-group">
                                        <label for="meta_keyword" class="fw-bold">Meta Keyword</label>
                                        <input type="text" name="meta_keyword" class="form-control @error('meta_keyword') is-invalid @enderror"
                                               placeholder="Enter Meta Keyword" value="{{ old('meta_keyword', $product->meta_keyword) }}">
                                        @error('meta_keyword')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <!-- Meta Canonical -->
                                    <div class="form-group">
                                        <label for="meta_canonical" class="fw-bold">Meta Canonical</label>
                                        <input type="text" name="meta_canonical" class="form-control @error('meta_canonical') is-invalid @enderror"
                                               placeholder="Enter Meta Canonical" value="{{ old('meta_canonical', $product->meta_canonical) }}">
                                        @error('meta_canonical')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <!-- Submit -->
                            <div class="text-right mt-4">
                                <button type="submit" class="btn btn-primary px-4">Update Product</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Main Form Section -->
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
    $(document).ready(function () {
        // Generate slug from product name
        function generateSlug(name) {
            return name
                .trim()
                .toLowerCase()
                .replace(/[^a-z\s\-\']/g, '') // Remove non-alphabetic characters except spaces, hyphens, apostrophes
                .replace(/\s+/g, '-') // Replace spaces with hyphens
                .replace(/\-+/g, '-'); // Replace multiple hyphens with single hyphen
        }

        // Update slug on product name input
        $('#category_name').on('input', function () {
            var productName = $(this).val();
            var slug = generateSlug(productName);
            $('#slug').val(slug);
        });

        // Image preview function
        function previewProductImages(event) {
            const files = event.target.files;
            const previewContainer = $('#image_preview_container');
            const input = $('#p_img');

            // Clear previous errors
            input.removeClass('is-invalid');
            input.siblings('.invalid-feedback').text('').removeClass('d-block');

            if (!files.length) {
                return;
            }

            // Validate files
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/svg+xml'];
            const maxSize = 2 * 1024 * 1024; // 2MB
            let isValid = true;

            for (let file of files) {
                if (!allowedTypes.includes(file.type)) {
                    input.addClass('is-invalid');
                    input.siblings('.invalid-feedback').text('Only .jpg, .jpeg, .png, .webp, or .svg files are allowed.');
                    isValid = false;
                }
                if (file.size > maxSize) {
                    input.addClass('is-invalid');
                    input.siblings('.invalid-feedback').text('Image size must not exceed 2MB.');
                    isValid = false;
                }
            }

            if (!isValid) {
                input.val(''); // Clear invalid files
                return;
            }

            // Validate dimensions for each image
            let dimensionChecks = 0;
            for (let file of files) {
                const img = new Image();
                img.src = URL.createObjectURL(file);
                img.onload = function () {
                    if (img.width < 710 || img.height < 300) {
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text('Image dimensions must be at least 710x300 pixels.');
                        input.val(''); // Clear invalid files
                        isValid = false;
                    } else {
                        // Append preview for valid images
                        const imgElement = $('<img>').addClass('img-thumbnail')
                            .attr('src', img.src)
                            .attr('alt', $('#alt_tag').val() || 'Product Image')
                            .css('max-width', '100px');
                        previewContainer.append(imgElement);
                    }
                    URL.revokeObjectURL(img.src);
                    dimensionChecks++;
                    if (dimensionChecks === files.length && !isValid) {
                        previewContainer.find('img:not([src^="/Backend/images/products/"])').remove();
                    }
                };
                img.onerror = function () {
                    input.addClass('is-invalid');
                    input.siblings('.invalid-feedback').text('Error loading image.');
                    input.val(''); // Clear invalid files
                    isValid = false;
                    URL.revokeObjectURL(img.src);
                };
            }
        }

        // Frontend form validation
        $('#productForm').on('submit', function (e) {
            let isValid = true;
            $('.invalid-feedback').text('').removeClass('d-block'); // Clear previous error messages

            // Validate Category
            if ($('#categorySelect').val() === '') {
                $('#categorySelect').addClass('is-invalid');
                $('#categorySelect').siblings('.invalid-feedback').text('Please select a category.');
                isValid = false;
            }

            // Validate Product Name
            let productName = $('#category_name').val();
            if (!/^[A-Za-z\s\-\']{1,100}$/.test(productName)) {
                $('#category_name').addClass('is-invalid');
                $('#category_name').siblings('.invalid-feedback').text('Product name must contain only alphabetic characters, spaces, hyphens, or apostrophes.');
                isValid = false;
            }

            // Validate Description
            if ($('#description').val().trim() === '') {
                $('#description').addClass('is-invalid');
                $('#description').siblings('.invalid-feedback').text('Description is required.');
                isValid = false;
            }

            // Validate Long Description
            if ($('#long_desc').val().trim() === '') {
                $('#long_desc').addClass('is-invalid');
                $('#long_desc').siblings('.invalid-feedback').text('Long description is required.');
                isValid = false;
            }

            // Validate Alt Tag
            if ($('#alt_tag').val().trim() === '') {
                $('#alt_tag').addClass('is-invalid');
                $('#alt_tag').siblings('.invalid-feedback').text('Alt tag is required.');
                isValid = false;
            }

            // Validate Image (only if new images are uploaded)
            let files = $('#p_img')[0].files;
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/svg+xml'];
            const maxSize = 2 * 1024 * 1024; // 2MB
            for (let file of files) {
                if (!allowedTypes.includes(file.type)) {
                    $('#p_img').addClass('is-invalid');
                    $('#p_img').siblings('.invalid-feedback').text('Only .jpg, .jpeg, .png, .webp, or .svg files are allowed.');
                    isValid = false;
                }
                if (file.size > maxSize) {
                    $('#p_img').addClass('is-invalid');
                    $('#p_img').siblings('.invalid-feedback').text('Image size must not exceed 2MB.');
                    isValid = false;
                }
            }

            // Prevent form submission if validation fails
            if (!isValid) {
                e.preventDefault();
            }
        });

        // Show existing images on page load
        if ($('#image_preview_container img').length) {
            $('#image_preview_container').show();
        }
    });
</script>
@include('admin.footer')
