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
    .preview-img {
        height: 300px;
        width: 710px;
        object-fit: cover;
        margin-bottom: 15px;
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
                            <h3 class="m-b-10">Update Counter</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('home') }}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ url('counter') }}">Counter</a></li>
                            <li class="breadcrumb-item active">Update Counter</li>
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
                            <h4 class="mb-0">Edit Counter</h4>
                            <a href="{{ url('counter') }}" class="btn btn-outline-primary btn-sm">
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

                        <!-- Counter Update Form -->
                        <form action="{{ route('counter.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Title -->
                                    <div class="form-group">
                                        <label for="title" class="fw-bold">Title</label>
                                        <input type="text" name="title" class="form-control" placeholder="Enter Title" value="{{ old('title', $data->title) }}">
                                        @error('title')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Number -->
                                    <div class="form-group">
                                        <label for="number" class="fw-bold">Number</label>
                                        <input type="text" name="number" class="form-control" placeholder="Enter Number" value="{{ old('number', $data->number) }}">
                                        @error('number')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Icon -->
                                    <div class="form-group">
                                        <label for="image" class="fw-bold">Icon <small class="text-muted">(Recommended size: 710 x 300px)</small></label>
                                        <input type="file" name="image" class="form-control" accept="image/jpeg,image/jpg,image/png,image/webp,image/svg+xml">
                                        @error('image')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Current Image Preview -->
                                    @if($data->image)
                                        <div class="form-group">
                                            <label class="fw-bold">Current Icon</label>
                                            <img class="preview-img" src="{{ asset('/Backend/images/banners/' . $data->image) }}" alt="Current Icon">
                                        </div>
                                    @endif

                                    <!-- Alt Tag -->
                                    <div class="form-group">
                                        <label for="alt_tag" class="fw-bold">Alt Tag</label>
                                        <input type="text" name="alt_tag" class="form-control" placeholder="Enter Alt Tag" value="{{ old('alt_tag', $data->alt_tag) }}">
                                        @error('alt_tag')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- Submit -->
                                    <div class="text-right mt-4">
                                        <button type="submit" class="btn btn-primary px-4">Update Counter</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
        <!-- End Main Form Section -->

    </div>
</section>
@include('admin.footer')
