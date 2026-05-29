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
    .required-label::after {
        content: " *";
        color: red;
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
                            <h3 class="m-b-10">Update Client</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('home') }}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ url('Clients') }}">Clients</a></li>
                            <li class="breadcrumb-item active">Edit Client</li>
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
                            <h4 class="mb-0">Update Client Details</h4>
                            <a href="{{ url('Clients') }}" class="btn btn-outline-primary btn-sm">
                                <i class="feather icon-arrow-left"></i> Back
                            </a>
                        </div>

                        <!-- Validation Errors -->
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

                        <!-- Edit Client Form -->
                        <form action="{{ route('Clients.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                            @method('PUT')
                            @csrf

                            <div class="row">

                                <!-- Image Upload -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="fw-bold required-label">Client Image</label>
                                        <input type="file" name="image" class="form-control"
                                               accept="image/jpeg,image/jpg,image/png,image/webp,image/svg+xml">
                                        @error('image')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Current Image Preview -->
                                <div class="col-md-12 mb-3">
                                    <label class="fw-bold">Current Image:</label>
                                    <div>
                                        <img src="{{ asset('Backend/images/certificate/' . $data->image) }}" 
                                             alt="{{ $data->alt_tag }}" 
                                             class="img-thumbnail shadow-sm" 
                                             style="max-width: 200px;">
                                    </div>
                                </div>

                                <!-- Alt Tag -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="fw-bold required-label">Alt Tag</label>
                                        <input type="text" name="alt_tag" class="form-control"
                                               placeholder="Enter Alt Tag" value="{{ old('alt_tag', $data->alt_tag) }}">
                                        @error('alt_tag')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                            </div>

                            <!-- Submit -->
                            <div class="text-right mt-4">
                                <button type="submit" class="btn btn-primary px-4">Update Client</button>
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
