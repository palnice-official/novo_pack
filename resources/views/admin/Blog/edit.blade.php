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
        color: #dc3545;
    }
</style>
<!-- [ Main Content ] start -->
<section class="pcoded-main-container">
    <div class="pcoded-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h3 class="m-b-10">Update Blog</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{url('Blog')}}">Blog</a></li>
                            <li class="breadcrumb-item"><a href="#!">Update Blog</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->
        <!-- [ Main Content ] start -->
        <div class="row">
            <!-- [ form-element ] start -->
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <a href="{{url('Blog')}}"><button type="submit" class="btn btn-primary">Back</button></a>
                        <h3>Update Blog</h3>
                        <div class="row">
                            <div class="col-md-12">
                                <!-- Validation Error Summary -->
                                @if ($errors->any())
                                    <div class="alert alert-danger mt-3">
                                        <strong>Whoops!</strong> Please fix the following issues:
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <form id="main" action="{{ route('Blog.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                                    @method('PUT')
                                    @csrf
                                  
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label">Title</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" id="category_name" placeholder="Enter Title" value="{{ old('title', $data->title) }}">
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <span class="messages"></span>
                                        </div>
                                    </div>
                                  
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label">Slug</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('slug') is-invalid @enderror" name="slug" id="slug" placeholder="Enter Slug" value="{{ old('slug', $data->slug) }}">
                                            @error('slug')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <span class="messages"></span>
                                        </div>
                                    </div>
                                  
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label">Short Description</label>
                                        <div class="col-md-12">
                                            <textarea class="textarea form-control @error('short_description') is-invalid @enderror" rows="3" cols="50" name="short_description" placeholder="Enter Short Description">{{ old('short_description', $data->short_description) }}</textarea>
                                            @error('short_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                   
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label">Long Description</label>
                                        <div class="col-md-12">
                                            <textarea class="textarea form-control @error('long_description') is-invalid @enderror" rows="3" cols="50" name="long_description" placeholder="Enter Long Description">{{ old('long_description', $data->long_description) }}</textarea>
                                            @error('long_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                  
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label">Image <h6 style="font-size: 14px; color: red;">Size: (710 x 300px)</h6></label>
                                        <div class="col-md-12">
                                            <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" id="p_img" accept=".jpg,.jpeg,.png,.webp,.svg">
                                            @error('image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <span class="messages"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label"></label>
                                        <div class="col-md-12">
                                            @if($data->image)
                                                <img class="img-fluid card-img-top" style="height: 300px; width: 710px;" src="{{ asset('Backend/images/blogs/' . $data->image) }}" alt="{{ $data->alt_tag }}">
                                            @else
                                                <p>No image available</p>
                                            @endif
                                        </div>
                                    </div>
                                  
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label">Alt Tag</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('alt_tag') is-invalid @enderror" name="alt_tag" id="p_name" placeholder="Enter Alt Tag For Image" value="{{ old('alt_tag', $data->alt_tag) }}">
                                            @error('alt_tag')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <span class="messages"></span>
                                        </div>
                                    </div>
                                  
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label">Banner Image <h6 style="font-size: 14px; color: red;">Size: (710 x 300px)</h6></label>
                                        <div class="col-md-12">
                                            <input type="file" class="form-control @error('banner_image') is-invalid @enderror" name="banner_image" id="p_img" accept=".jpg,.jpeg,.png,.webp,.svg">
                                            @error('banner_image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <span class="messages"></span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label"></label>
                                        <div class="col-md-12">
                                            @if($data->banner_image)
                                                <img class="img-fluid card-img-top" style="height: 300px; width: 710px;" src="{{ asset('Backend/images/blogs/' . $data->banner_image) }}" alt="{{ $data->banner_alt_tag }}">
                                            @else
                                                <p>No banner image available</p>
                                            @endif
                                        </div>
                                    </div>
                                  
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label">Banner Alt Tag</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('banner_alt_tag') is-invalid @enderror" name="banner_alt_tag" id="p_name" placeholder="Enter Alt Tag For Banner Image" value="{{ old('banner_alt_tag', $data->banner_alt_tag) }}">
                                            @error('banner_alt_tag')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <span class="messages"></span>
                                        </div>
                                    </div>
                                  
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label">Posted By</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('posted_by') is-invalid @enderror" name="posted_by" id="p_name" placeholder="Enter Posted by" value="{{ old('posted_by', $data->posted_by) }}">
                                            @error('posted_by')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <span class="messages"></span>
                                        </div>
                                    </div>
                                  
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label">Meta Title</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror" name="meta_title" placeholder="Enter Meta Title" value="{{ old('meta_title', $data->meta_title) }}">
                                            @error('meta_title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <span class="messages"></span>
                                        </div>
                                    </div>
                                  
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label">Meta Description</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('meta_description') is-invalid @enderror" name="meta_description" placeholder="Enter Meta Description" value="{{ old('meta_description', $data->meta_description) }}">
                                            @error('meta_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <span class="messages"></span>
                                        </div>
                                    </div>
                                  
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label">Meta Keyword</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('meta_keyword') is-invalid @enderror" name="meta_keyword" placeholder="Enter Meta Keyword" value="{{ old('meta_keyword', $data->meta_keyword) }}">
                                            @error('meta_keyword')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <span class="messages"></span>
                                        </div>
                                    </div>
                                  
                                    <div class="form-group">
                                        <label class="col-md-12 col-form-label">Meta Canonical</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('meta_canonical') is-invalid @enderror" name="meta_canonical" placeholder="Enter Meta Canonical" value="{{ old('meta_canonical', $data->meta_canonical) }}">
                                            @error('meta_canonical')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <span class="messages"></span>
                                        </div>
                                    </div>
                                  
                                    <div class="form-group">
                                        <label class="col-md-12"></label>
                                        <div class="col-md-12 text-right">
                                            <button type="submit" class="btn btn-primary m-b-0">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ form-element ] end -->
        </div>
        <!-- [ Main Content ] end -->
    </div>
</section>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
    // Function to generate slug from category name
    function generateSlug(categoryName) {
        return categoryName.trim().toLowerCase().replace(/\s+/g, '_');
    }
 
    // Event listener for category name input
    $('#category_name').on('input', function() {
        // Get the value of the category name input
        var categoryName = $(this).val();
        // Generate the slug based on the category name
        var slug = generateSlug(categoryName);
        // Update the value of the slug input
        $('#slug').val(slug);
    });

    // Basic frontend validation (optional enhancement)
    $('#main').on('submit', function(e) {
        let isValid = true;
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('').hide();

        // Example: Check if fields are empty (basic check, backend handles detailed validation)
        $('input[required], textarea[required]').each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid');
                $(this).siblings('.invalid-feedback').text('This field is required.').show();
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('Please fill all required fields correctly.');
        }
    });
</script>
<!-- [ Main Content ] end -->
@include('admin.footer')