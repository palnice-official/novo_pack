@include('admin.header')
<!-- [ Main Content ] start -->
<section class="pcoded-main-container">
    <div class="pcoded-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h3 class="m-b-10">Update Page</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{url('menu')}}">Pages</a></li>
                            <li class="breadcrumb-item"><a href="#!">Update Pages</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->
        <!-- [ Main Content ] start -->
        <div class="row">
            <!-- [ form-element ] start -->
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                    <a href="{{url('menu')}}"><button type="submit" class="btn btn-primary">Back</button></a>
                        <h3>Update Pages</h3>
                        <div class="row">                  
                            <div class="col-md-12">
                            <form id="main" action="{{route('menu.update',$data->id)}}" method="POST" enctype="multipart/form-data">
                                    @method('PUT')
                                    @csrf

                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Page Name <span class="text-danger">*</span></label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('page_name') is-invalid @enderror" 
                                                   name="page_name" id="category_name" 
                                                   placeholder="Enter Page Name" 
                                                   value="{{ old('page_name', $data->page_name) }}" d>
                                            @error('page_name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Slug <span class="text-danger">*</span></label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                                   name="slug" id="slug" 
                                                   placeholder="Enter Slug" 
                                                   value="{{ old('slug', $data->slug) }}" d>
                                            @error('slug')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Banner Image
                                            <small class="d-block text-muted">Size: 1200x400px<br>Max: 2MB<br>Types: jpg, jpeg, png, webp, svg</small>
                                        </label>
                                        <div class="col-md-12">
                                            <input type="file" class="form-control-file @error('banner_image') is-invalid @enderror" 
                                                   name="banner_image" id="p_img" 
                                                   accept=".jpg,.jpeg,.png,.webp,.svg">
                                            <small class="form-text text-muted">Leave empty to keep current image. Accepted formats: JPG, JPEG, PNG, WEBP, SVG (Max: 2MB)</small>
                                            @error('banner_image')
                                                <span class="text-danger d-block">{{ $message }}</span>
                                            @enderror
                                            <div id="imageError" class="text-danger d-block" style="display:none;"></div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label"></label>
                                        <div class="col-md-12">
                                            @if($data->banner_image)
                                                <img class="img-fluid img-thumbnail" style="max-height: 200px; max-width: 600px;" 
                                                     src="{{ asset('Backend/images/menu/'.$data->banner_image) }}" 
                                                     alt="{{ $data->alt_tag }}">
                                                <p class="text-muted mt-2">Current Image</p>
                                            @else
                                                <p class="text-muted">No image uploaded</p>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Alt Tag <span class="text-danger">*</span></label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('alt_tag') is-invalid @enderror" 
                                                   name="alt_tag" id="alt_tag" 
                                                   placeholder="Enter Alt Tag (alphabetic only, max 100 chars)" 
                                                   value="{{ old('alt_tag', $data->alt_tag) }}" 
                                                   maxlength="100" d>
                                            <small class="form-text text-muted">Alphabetic characters only, max 100 characters</small>
                                            @error('alt_tag')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <div id="altTagError" class="text-danger" style="display:none;"></div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Meta Title</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror" 
                                                   name="meta_title" 
                                                   placeholder="Enter Meta Title" 
                                                   value="{{ old('meta_title', $data->meta_title) }}">
                                            @error('meta_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Meta Keywords</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('meta_keyword') is-invalid @enderror" 
                                                   name="meta_keyword" 
                                                   placeholder="Enter Meta Keywords" 
                                                   value="{{ old('meta_keyword', $data->meta_keyword) }}">
                                            @error('meta_keyword')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Meta Description</label>
                                        <div class="col-md-12">
                                            <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                                      name="meta_description" 
                                                      placeholder="Enter Meta Description" 
                                                      rows="3">{{ old('meta_description', $data->meta_description) }}</textarea>
                                            @error('meta_description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Meta Canonical</label>
                                        <div class="col-md-12">
                                            <input type="url" class="form-control @error('meta_canonical') is-invalid @enderror" 
                                                   name="meta_canonical" 
                                                   placeholder="Enter Meta Canonical URL" 
                                                   value="{{ old('meta_canonical', $data->meta_canonical) }}">
                                            @error('meta_canonical')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-md-12"></label>
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-primary m-b-0">Update</button>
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
                                return categoryName.trim().toLowerCase().replace(/\s+/g, '-');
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
                        </script>
<!-- [ Main Content ] end -->
@include('admin.footer')
