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

<section class="pcoded-main-container">
    <div class="pcoded-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h3 class="m-b-10">Update About</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{url('about')}}">About</a></li>
                            <li class="breadcrumb-item active">Update About</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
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

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <a href="{{url('about')}}" class="btn btn-primary mb-3">Back</a>
                        <h3>Update About</h3>

                        <form action="{{route('about.update', $data->id)}}" method="POST" enctype="multipart/form-data">
                            @method('PATCH')
                            @csrf

                            <!-- Title -->
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Title</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           name="title" value="{{old('title', $data->title)}}">
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Subtitle -->
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Subtitle</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control @error('subtitle') is-invalid @enderror" 
                                           name="subtitle" value="{{old('subtitle', $data->subtitle)}}">
                                    @error('subtitle')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Description</label>
                                <div class="col-sm-12">
                                    <textarea class="textarea form-control @error('description') is-invalid @enderror" 
                                              rows="3" cols="50" name="description" 
                                              placeholder="Enter Description">{{old('description', $data->description)}}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Image Upload -->
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Image <small class="text-muted">(jpg, jpeg, png, webp, svg - Max 2MB)</small></label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                           name="image" accept=".jpg,.jpeg,.png,.webp,.svg">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($data->image)
                                        <img src="{{ asset('Backend/images/about/' . $data->image) }}" 
                                             alt="{{$data->alt_tag ?? 'About Image'}}" 
                                             style="height:150px;width:150px;margin-top:10px;object-fit:cover;">
                                    @endif
                                </div>
                            </div>

                            <!-- Image1 Upload -->
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Image 1 <small class="text-muted">(jpg, jpeg, png, webp, svg - Max 2MB)</small></label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control @error('image1') is-invalid @enderror" 
                                           name="image1" accept=".jpg,.jpeg,.png,.webp,.svg">
                                    @error('image1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($data->image1)
                                        <img src="{{ asset('Backend/images/about/' . $data->image1) }}" 
                                             alt="{{$data->alt_tag1 ?? 'About Image 1'}}" 
                                             style="height:150px;width:150px;margin-top:10px;object-fit:cover;">
                                    @endif
                                </div>
                            </div>

                            <!-- Signature Upload -->
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Signature <small class="text-muted">(jpg, jpeg, png, webp, svg - Max 2MB)</small></label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control @error('signature') is-invalid @enderror" 
                                           name="signature" accept=".jpg,.jpeg,.png,.webp,.svg">
                                    @error('signature')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($data->signature)
                                        <img src="{{ asset('Backend/images/about/' . $data->signature) }}" 
                                             alt="{{$data->signature_alt_tag ?? 'Owner Signature'}}" 
                                             style="height:100px;max-width:300px;margin-top:10px;object-fit:contain;">
                                    @endif
                                </div>
                            </div>

                            <!-- Alt Tags -->
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Alt Tag (for Image)</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control @error('alt_tag') is-invalid @enderror" 
                                           name="alt_tag" value="{{old('alt_tag', $data->alt_tag)}}" 
                                           placeholder="Descriptive text for Image">
                                    @error('alt_tag')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Alt Tag 1 (for Image 1)</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control @error('alt_tag1') is-invalid @enderror" 
                                           name="alt_tag1" value="{{old('alt_tag1', $data->alt_tag1)}}" 
                                           placeholder="Descriptive text for Image 1">
                                    @error('alt_tag1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Signature Alt Tag</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control @error('signature_alt_tag') is-invalid @enderror" 
                                           name="signature_alt_tag" value="{{old('signature_alt_tag', $data->signature_alt_tag)}}" 
                                           placeholder="Descriptive text for Signature">
                                    @error('signature_alt_tag')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Owner Details - NO CLIENT-SIDE VALIDATION -->
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Owner Name <span class="text-danger">*</span></label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control @error('owner_name') is-invalid @enderror" 
                                           name="owner_name" value="{{old('owner_name', $data->owner_name)}}" 
                                           placeholder="e.g., John.Doe or Mary-Jane">
                                    @error('owner_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Owner Designation <span class="text-danger">*</span></label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control @error('owner_designation') is-invalid @enderror" 
                                           name="owner_designation" value="{{old('owner_designation', $data->owner_designation)}}" 
                                           placeholder="e.g., Managing-Director or C.E.O">
                                    @error('owner_designation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-primary">Update About</button>
                                    <a href="{{url('about')}}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('admin.footer')