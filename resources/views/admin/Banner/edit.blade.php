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
        <!-- Breadcrumb -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h3 class="m-b-10">Update Banner</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('home') }}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ url('banner') }}">Banner</a></li>
                            <li class="breadcrumb-item active">Edit Banner</li>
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
                            <h4 class="mb-0">Edit Banner</h4>
                            <a href="{{ url('banner') }}" class="btn btn-outline-primary btn-sm">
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
                        <!-- Banner Edit Form -->
                        <form action="{{ route('banner.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Title -->
                                    <div class="form-group">
                                        <label for="title" class="fw-bold">Title</label>
                                        <input type="text" name="title" class="form-control" placeholder="Enter Title"
                                               value="{{ old('title', $banner->title) }}">
                                        @error('title')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <!-- Sub Title -->
                                    <div class="form-group" >
                                        <label for="subtitle" class="fw-bold">Sub-Title</label>
                                        <input type="text" name="subtitle" class="form-control" placeholder="Enter Sub-Title"
                                               value="{{ old('subtitle', $banner->subtitle) }}">
                                        @error('subtitle')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <!-- Description -->
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Description</label>
                                <div class="col-sm-12">
                                    <textarea class="textarea form-control @error('description') is-invalid @enderror"
                                              rows="3" cols="50" name="description"
                                              placeholder="Enter Description">{{old('description', $banner->description)}}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Banner Image -->
                                    <div class="form-group">
                                        <label for="banner_image" class="fw-bold">Banner Image <small class="text-muted">(710 x 300px)</small></label>
                                        <input type="file" name="banner_image" class="form-control" onchange="previewBannerImage(event)" accept="image/jpeg,image/jpg,image/png,image/webp,image/svg+xml">
                                        @error('banner_image')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                   
                                        <div class="mt-2">
                                            <img id="banner_image_preview"
                                                 src="{{ $banner->banner_image ? asset('storage/' . $banner->banner_image) : '' }}"
                                                 alt="{{ $banner->alt_tag }}"
                                                 class="img-thumbnail"
                                                 style="max-width: 200px; {{ $banner->banner_image ? '' : 'display:none;' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <!-- Alt Tag -->
                                    <div class="form-group">
                                        <label for="alt_tag" class="fw-bold">Alt Tag</label>
                                        <input type="text" name="alt_tag" class="form-control" placeholder="Enter Alt Tag"
                                               value="{{ old('alt_tag', $banner->alt_tag) }}">
                                        @error('alt_tag')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <!-- Submit -->
                            <div class="text-right mt-4">
                                <button type="submit" class="btn btn-primary px-4">Update Banner</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Main Form Section -->
    </div>
</section>
<script>
function previewBannerImage(event) {
    const file = event.target.files[0];
   
    // Check if a file was selected
    if (!file) {
        return;
    }
   
    // Optional: Validate file type
    if (!file.type.startsWith('image/')) {
        alert('Please select an image file');
        return;
    }
   
    const reader = new FileReader();
   
    reader.onload = function(e) {
        const preview = document.getElementById('banner_image_preview');
        preview.src = e.target.result;
        preview.style.display = 'block';
    }
   
    reader.onerror = function() {
        alert('Error reading file');
    }
   
    reader.readAsDataURL(file);
}
</script>
@include('admin.footer')