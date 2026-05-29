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
                            <h3 class="m-b-10">Update Header Setting</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('home') }}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ url('header') }}">Header Setting</a></li>
                            <li class="breadcrumb-item"><a href="#!">Update Header Setting</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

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
                <strong>Whoops!</strong> Please fix the following issues:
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
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <a href="{{ url('header') }}"><button type="button" class="btn btn-primary">Back</button></a>
                        <h3 class="mt-3">Update Header Setting</h3>
                        <div class="row">
                            <div class="col-md-12">
                                <form action="{{ route('header.update', $header->id) }}" method="POST" enctype="multipart/form-data" novalidate>
                                    @csrf
                                    @method('PUT')

                                    <!-- Phone -->
                                    <div class="form-group row">
                                        <label class="col-sm-12 col-form-label">Phone <span class="text-danger">*</span></label>
                                        <div class="col-sm-12">
                                            <input type="text" class="form-control" name="phone" placeholder="Phone" value="{{ old('phone', $header->phone) }}">
                                            @error('phone')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <!-- Email -->
                                    <div class="form-group row">
                                        <label class="col-sm-12 col-form-label">Email <span class="text-danger">*</span></label>
                                        <div class="col-sm-12">
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                   name="email" placeholder="Email" value="{{ old('email', $header->email) }}">
                                            @error('email')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <!-- Logo -->
                                    <div class="form-group row">
                                        <label class="col-sm-12 col-form-label">Logo <span class="text-danger">*</span>
                                            <h6 style="font-size: 14px; color: red;">Size:(100x55px)</h6>
                                        </label>
                                        <div class="col-sm-12">
                                            <input type="file" class="form-control" name="image" accept="image/jpeg,image/jpg,image/png,image/webp,image/svg+xml">
                                            @error('image')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    @if($header->image)
                                        <div class="form-group row">
                                            <div class="col-sm-12">
                                                <img class="img-fluid card-img-top" style="height:60px;width:200px;" src="{{ asset('/Backend/images/headers/' . $header->image) }}" alt="Logo">
                                            </div>
                                        </div>
                                    @endif
                                    
                                    <!-- Logo Alt Tag -->
                                    <div class="form-group row">
                                        <label class="col-sm-12 col-form-label">Logo Alt Tag <span class="text-danger">*</span></label>
                                        <div class="col-sm-12">
                                            <input type="text" class="form-control" name="image_alt_tag" placeholder="Enter Logo Alt Tag" value="{{ old('image_alt_tag', $header->image_alt_tag) }}">
                                            @error('image_alt_tag')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <!-- Fav-Icon -->
                                    <div class="form-group row">
                                        <label class="col-sm-12 col-form-label">Fav-Icon
                                            <h6 style="font-size: 14px; color: red;">Size:(50x50px)</h6>
                                        </label>
                                        <div class="col-sm-12">
                                            <input type="file" class="form-control" name="icon" accept="image/jpeg,image/jpg,image/png,image/webp,image/svg+xml">
                                            @error('icon')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    @if($header->icon)
                                        <div class="form-group row">
                                            <label class="col-sm-12 col-form-label"></label>
                                            <div class="col-sm-12">
                                                <img class="img-fluid card-img-top" style="height:35px;width:35px;" src="{{ asset('/Backend/images/headers/' . $header->icon) }}" alt="Icon">
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Icon Alt Tag -->
                                    <div class="form-group row">
                                        <label class="col-sm-12 col-form-label">Icon Alt Tag</label>
                                        <div class="col-sm-12">
                                            <input type="text" class="form-control" name="icon_alt_tag" placeholder="Enter Icon Alt Tag" value="{{ old('icon_alt_tag', $header->icon_alt_tag) }}">
                                            @error('icon_alt_tag')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Meta Fields -->
                                    <div class="form-group row">
                                        <label class="col-sm-12 col-form-label">Meta Title</label>
                                        <div class="col-sm-12">
                                            <input type="text" class="form-control" name="meta_title" placeholder="Enter Meta Title" value="{{ old('meta_title', $header->meta_title) }}">
                                            @error('meta_title')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-12 col-form-label">Meta Description</label>
                                        <div class="col-sm-12">
                                            <input type="text" class="form-control" name="meta_description" placeholder="Enter Meta Description" value="{{ old('meta_description', $header->meta_description) }}">
                                            @error('meta_description')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-12 col-form-label">Meta Keyword</label>
                                        <div class="col-sm-12">
                                            <input type="text" class="form-control" name="meta_keyword" placeholder="Enter Meta Keyword" value="{{ old('meta_keyword', $header->meta_keyword) }}">
                                            @error('meta_keyword')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-12 col-form-label">Meta Canonical</label>
                                        <div class="col-sm-12">
                                            <input type="text" class="form-control" name="meta_canonical" placeholder="Enter Meta Canonical" value="{{ old('meta_canonical', $header->meta_canonical) }}">
                                            @error('meta_canonical')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="form-group row">
                                        <div class="col-sm-12 offset-sm-2">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->
    </div>
</section>
<!-- [ Main Content ] end -->
@include('admin.footer')
