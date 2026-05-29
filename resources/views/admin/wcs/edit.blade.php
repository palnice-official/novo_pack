@include('admin.header')

<section class="pcoded-main-container">
    <div class="pcoded-content">

        <!-- Breadcrumb -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h3 class="m-b-10">Update Why Choose Us</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('home') }}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ url('wcs') }}">Why Choose Us</a></li>
                            <li class="breadcrumb-item active">Update Entry</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Breadcrumb -->

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0">Update Entry</h4>
                            <a href="{{ url('wcs') }}" class="btn btn-outline-primary btn-sm">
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

                        <!-- Update Form -->
                        <form action="{{ route('wcs.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')

                            <!-- Title -->
                            <div class="form-group">
                                <label for="title" class="fw-bold">Title</label>
                                <input type="text" name="title" class="form-control" placeholder="Enter Title" value="{{ old('title', $data->title) }}">
                                @error('title')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label for="description" class="fw-bold">Description</label>
                                <textarea name="description" class="form-control" rows="4" placeholder="Enter Description">{{ old('description', $data->description) }}</textarea>
                                @error('description')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Image -->
                            <div class="form-group">
                                <label for="image" class="fw-bold">Image <small class="text-muted">(150 x 150px)</small></label>
                                <input type="file" name="image" class="form-control" accept="image/jpeg,image/jpg,image/png,image/webp,image/svg+xml">
                                @error('image')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Current Image Preview -->
                            @if($data->image)
                            <div class="form-group">
                                <label class="fw-bold">Current Image</label><br>
                                <img src="{{ asset('Backend/images/whychooseus/' . $data->image) }}" alt="{{ $data->alt_tag }}" class="img-fluid" style="height:150px; width:150px; background-color:black;">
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
                                <button type="submit" class="btn btn-primary px-4">Update</button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
        <!-- End Update Form Section -->

    </div>
</section>

@include('admin.footer')
