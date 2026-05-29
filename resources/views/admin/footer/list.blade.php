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
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    .is-invalid {
        border-color: #dc3545;
    }
    .is-invalid ~ .invalid-feedback {
        display: block;
    }
    .::after {
        content: '*';
        color: red;
        margin-left: 4px;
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
                            <h3 class="m-b-10">Update Footer Setting</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{url('footer')}}">Footer Setting</a></li>
                            <li class="breadcrumb-item"><a href="#!">Update Footer Setting</a></li>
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
                        <a href="{{url('footer')}}"><button type="button" class="btn btn-primary">Back</button></a>
                        <h3>Update Footer Setting</h3>
                        
                        <!-- Success/Error Messages -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
                                <strong>Success!</strong> {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                    
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="row">
                            <div class="col-md-12">
                                <form id="footerForm" action="{{route('footer.update', $footer->id)}}" method="POST" enctype="multipart/form-data" novalidate>
                                    @method('PUT')
                                    @csrf
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label ">Newsletter Paragraph</label>
                                        <div class="col-md-12">
                                            <textarea class="textarea form-control @error('news_description') is-invalid @enderror" rows="3" cols="50" type="text" name="news_description" class="form-control" placeholder="Enter Description">{{$footer->news_description}}</textarea>
                                            
                                            @error('news_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label ">Instagram Link</label>
                                        <div class="col-md-12">
                                            <input type="url" class="form-control @error('instagram_link') is-invalid @enderror" name="instagram_link" placeholder="https://instagram.com/..." value="{{ old('instagram_link', $footer->instagram_link) }}">
                                            @error('instagram_link')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label ">Facebook Link</label>
                                        <div class="col-md-12">
                                            <input type="url" class="form-control @error('facebook_link') is-invalid @enderror" name="facebook_link" placeholder="https://facebook.com/..." value="{{ old('facebook_link', $footer->facebook_link) }}">
                                            @error('facebook_link')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label ">Google Link</label>
                                        <div class="col-md-12">
                                            <input type="url" class="form-control @error('google_link') is-invalid @enderror" name="google_link" placeholder="https://google.com/..." value="{{ old('google_link', $footer->google_link) }}">
                                            @error('google_link')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label ">Location</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('location') is-invalid @enderror" name="location" placeholder="Enter Location" value="{{ old('location', $footer->location) }}">
                                            @error('location')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label ">Phone</label>
                                        <div class="col-md-12">
                                            <input type="tel" class="form-control @error('phone1') is-invalid @enderror" name="phone1" placeholder="Enter Phone Number" pattern="[7-9][0-9]{9}" value="{{ old('phone1', $footer->phone1) }}">
                                            @error('phone1')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Phone 2</label>
                                        <div class="col-md-12">
                                            <input type="tel" class="form-control @error('phone2') is-invalid @enderror" name="phone2" placeholder="Enter Second Phone Number" pattern="[7-9][0-9]{9}" value="{{ old('phone2', $footer->phone2) }}">
                                            @error('phone2')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label ">Email</label>
                                        <div class="col-md-12">
                                            <input type="email" class="form-control @error('email1') is-invalid @enderror" name="email1" placeholder="Enter Email Address" value="{{ old('email1', $footer->email1) }}">
                                            @error('email1')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Email 2</label>
                                        <div class="col-md-12">
                                            <input type="email" class="form-control @error('email2') is-invalid @enderror" name="email2" placeholder="Enter Second Email Address" value="{{ old('email2', $footer->email2) }}">
                                            @error('email2')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label ">Address</label>
                                        <div class="col-md-12">
                                            
                                            <textarea class="textarea @error('address') is-invalid @enderror" rows="3" cols="50" type="text" name="address" class="form-control" placeholder="Enter Address">{{ old('address', $footer->address) }}</textarea>
                                            @error('address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Logo <h6 style="font-size: 14px; color: red;">Size: 100x100px (jpg, jpeg, png, webp, svg, max 2MB)</h6></label>
                                        <div class="col-md-12">
                                            <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept=".jpg,.jpeg,.png,.webp,.svg">
                                            @error('image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label"></label>
                                        <div class="col-md-12">
                                            <img class="img-fluid card-img-top" style="height: 100px; width: 100px;" src="{{ asset('/Backend/images/blogs/' . $footer->image) }}" alt="{{ $footer->alt_tag }}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Alt Tag</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('alt_tag') is-invalid @enderror" name="alt_tag" placeholder="Enter Alt Tag" value="{{ old('alt_tag', $footer->alt_tag) }}">
                                            @error('alt_tag')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Meta Title</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror" name="meta_title" placeholder="Enter Meta Title" value="{{ old('meta_title', $footer->meta_title) }}">
                                            @error('meta_title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Meta Description</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('meta_description') is-invalid @enderror" name="meta_description" placeholder="Enter Meta Description" value="{{ old('meta_description', $footer->meta_description) }}">
                                            @error('meta_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Meta Keyword</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control @error('meta_keyword') is-invalid @enderror" name="meta_keyword" placeholder="Enter Meta Keyword" value="{{ old('meta_keyword', $footer->meta_keyword) }}">
                                            @error('meta_keyword')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12 col-form-label">Meta Canonical</label>
                                        <div class="col-md-12">
                                            <input type="url" class="form-control @error('meta_canonical') is-invalid @enderror" name="meta_canonical" placeholder="Enter Meta Canonical" value="{{ old('meta_canonical', $footer->meta_canonical) }}">
                                            @error('meta_canonical')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-md-12"></label>
                                        <div class="col-md-12">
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
<!-- [ Main Content ] end -->
@include('admin.footer')