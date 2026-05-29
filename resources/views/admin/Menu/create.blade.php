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
                            <h3 class="m-b-10">Add Page</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{url('menu')}}">Pages</a></li>
                            <li class="breadcrumb-item"><a href="#!">Create Pages</a></li>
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
                        <h3>Add Pages</h3>
                        <div class="row">                  
                            <div class="col-md-12">
                                <form id="main" action="{{route('menu.store')}}" method="POST" enctype="multipart/form-data" >
                                                @csrf

                                                <div class="form-group row">
                                                   <label class="col-sm-12 col-form-label">Page Name</label>
                                                   <div class="col-sm-12">
                                                      <input type="text" class="form-control @error('page_name') is-invalid @enderror" name="page_name" id="category_name" placeholder="Enter Page Name" col-sm-12>
                                                        @error('page_name')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                   </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                   <label class="col-sm-12 col-form-label">Slug</label>
                                                   <div class="col-sm-12">
                                                      <input type="text" class="form-control @error('slug') is-invalid @enderror" name="slug" id="slug" placeholder="Enter Slug" col-sm-12>
                                                        @error('slug')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                   </div>
                                                </div>

                                                <div class="form-group row">
                                                   <label class="col-sm-12 col-form-label">Banner Image</label>
                                                   <div class="col-sm-12">
                                                      <input type="file" class="form-control @error('banner_image') is-invalid @enderror" name="banner_image" id="p_img" accept=".jpg,.jpeg,.png,.webp,.svg" >
                                                        @error('banner_image')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                   </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                    <label class="col-sm-12 col-form-label">Alt Tag</label>
                                                    <div class="col-sm-12">
                                                       <input type="text" class="form-control @error('alt_tag') is-invalid @enderror" name="alt_tag" placeholder="Enter Alt Tag">
                                                        @error('alt_tag')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-12 col-form-label">Meta Title</label>
                                                    <div class="col-sm-12">
                                                       <input type="text" class="form-control @error('meta_title') is-invalid @enderror" name="meta_title" placeholder="Enter Meta Title">
                                                       @error('meta_title')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                    <label class="col-sm-12 col-form-label">Meta Keywords</label>
                                                    <div class="col-sm-12">
                                                       <input type="text" class="form-control @error('meta_keyword') is-invalid @enderror" name="meta_keyword" placeholder="Enter Meta Keyword">
                                                       @error('meta_keyword')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                    <label class="col-sm-12 col-form-label">Meta Description</label>
                                                    <div class="col-sm-12">
                                                       <input type="text" class="form-control @error('meta_description') is-invalid @enderror" name="meta_description" placeholder="Enter Meta Description">
                                                       @error('meta_description')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                    <label class="col-sm-12 col-form-label">Meta Canonical</label>
                                                    <div class="col-sm-12">
                                                       <input type="text" class="form-control @error('meta_canonical') is-invalid @enderror" name="meta_canonical" placeholder="Enter Meta Canonical">
                                                       @error('meta_canonical')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                   <label class="col-sm-12"></label>
                                                   <div class="col-sm-12">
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
