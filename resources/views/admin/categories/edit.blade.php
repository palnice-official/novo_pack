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
        <!-- breadcrumb -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h3 class="m-b-10">Update Category</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('home') }}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ url('category') }}">Category</a></li>
                            <li class="breadcrumb-item"><a href="#!">Update Category</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- main content -->
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <a href="{{ url('category') }}"><button type="button" class="btn btn-primary">Back</button></a>
                        <h3>Update Category</h3>
                        <div class="row">
                            <div class="col-md-12">
                                <form action="{{ route('category.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <!-- Category Name -->
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Category Name <span class="text-danger">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control @error('category_name') is-invalid @enderror"
                                                   name="category_name" id="category_name" placeholder="Enter Category Name" value="{{ old('category_name', $data->category_name) }}">
                                            @error('category_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Slug -->
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Slug <span class="text-danger">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control @error('slug') is-invalid @enderror"
                                                   name="slug" id="slug" placeholder="Enter Slug" value="{{ old('slug', $data->slug) }}">
                                            @error('slug')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div class="form-group row">
                                        <label class="col-sm-12 col-form-label">Description <span class="text-danger">*</span></label>
                                        <div class="col-sm-12">
                                            <textarea class="textarea form-control @error('description') is-invalid @enderror"
                                                      rows="3" cols="50" name="description" placeholder="Enter Description">{{ old('description', $data->description) }}</textarea>
                                            @error('description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Image -->
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Image <span class="text-danger">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="file" class="form-control @error('image') is-invalid @enderror"
                                                   name="image" accept=".jpg,.jpeg,.png,.webp,.svg">
                                            @error('image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            @if($data->image)
                                                <img class="img-fluid mt-2" style="height: 300px; width: 710px;" src="{{ asset('Backend/images/category/' . $data->image) }}" alt="{{ $data->alt_tag }}">
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Alt Tag -->
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Alt Tag <span class="text-danger">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control @error('alt_tag') is-invalid @enderror"
                                                   name="alt_tag" value="{{ old('alt_tag', $data->alt_tag) }}" placeholder="Enter Alt Tag">
                                            @error('alt_tag')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Icon -->
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Icon <span class="text-danger">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="file" class="form-control @error('icon') is-invalid @enderror"
                                                   name="icon" accept=".jpg,.jpeg,.png,.webp,.svg">
                                            @error('icon')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            @if($data->icon)
                                                <img class="img-fluid mt-2" style="height: 300px; width: 710px;" src="{{ asset('Backend/images/category/' . $data->icon) }}" alt="{{ $data->icon_alt_tag }}">
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Icon Alt Tag -->
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Icon Alt Tag <span class="text-danger">*</span></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control @error('icon_alt_tag') is-invalid @enderror"
                                                   name="icon_alt_tag" value="{{ old('icon_alt_tag', $data->icon_alt_tag) }}" placeholder="Enter Icon Alt Tag">
                                            @error('icon_alt_tag')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Meta Fields (Optional) -->
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Meta Title</label>
                                        <div class="col-sm-10">
                                            <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $data->meta_title) }}" placeholder="Enter Meta Title">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Meta Description</label>
                                        <div class="col-sm-10">
                                            <input type="text" name="meta_description" class="form-control" value="{{ old('meta_description', $data->meta_description) }}" placeholder="Enter Meta Description">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Meta Keyword</label>
                                        <div class="col-sm-10">
                                            <input type="text" name="meta_keyword" class="form-control" value="{{ old('meta_keyword', $data->meta_keyword) }}" placeholder="Enter Meta Keyword">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Meta Canonical</label>
                                        <div class="col-sm-10">
                                            <input type="text" name="meta_canonical" class="form-control" value="{{ old('meta_canonical', $data->meta_canonical) }}" placeholder="Enter Meta Canonical">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-10 offset-sm-2">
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

    </div>
</section>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
    $('#category_name').on('input', function() {
        let slug = $(this).val().trim().toLowerCase().replace(/\s+/g, '_');
        $('#slug').val(slug);
    });
</script>
@include('admin.footer')
