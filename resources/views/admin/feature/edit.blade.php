@include('admin.header')

<section class="pcoded-main-container">
    <div class="pcoded-content">

        <!-- Breadcrumb -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h3 class="m-b-10">Update Feature</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('home') }}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ url('features') }}">Feature</a></li>
                            <li class="breadcrumb-item active">Update Feature</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Form Section -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0">Update Feature</h4>
                            <a href="{{ url('features') }}" class="btn btn-outline-primary btn-sm">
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

                        <!-- Feature Update Form -->
                        <form action="{{ route('features.update', $feature->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Title -->
                            <div class="form-group">
                                <label for="title" class="fw-bold">Title</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $feature->title) }}">
                                @error('title')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label">Description</label>
                                <div class="col-sm-12">
                                    <textarea class="textarea form-control @error('description') is-invalid @enderror"
                                              rows="3" cols="50" name="desc"
                                              placeholder="Enter Description">{{ old('desc', $feature->desc) }}</textarea>
                                    @error('desc')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Image -->
                            <div class="form-group">
                                <label for="image" class="fw-bold">Icon <small class="text-muted">(jpg, jpeg, png, webp, svg)</small></label>
                                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp,.svg">
                                @error('image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Current Image Preview -->
                            @if($feature->image)
                            <div class="form-group">
                                <label class="fw-bold">Current Icon</label>
                                <div>
                                    <img src="{{ asset($feature->image) }}" alt="Feature Icon" style="height: 150px; width: auto;">
                                </div>
                            </div>
                            @endif

                            <!-- Submit -->
                            <div class="text-right mt-4">
                                <button type="submit" class="btn btn-primary px-4">Update Feature</button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@include('admin.footer')
