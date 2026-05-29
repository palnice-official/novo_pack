@include('admin.header')

<section class="pcoded-main-container">
    <div class="pcoded-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h3 class="m-b-10">Update Static SEO</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('home') }}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ url('menu') }}">Static SEO</a></li>
                            <li class="breadcrumb-item"><a href="#!">Update Static SEO</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <a href="{{ url('menu') }}">
                            <button type="button" class="btn btn-primary mb-3">Back</button>
                        </a>

                        <h4 class="mb-4">Update Static SEO</h4>

                        <form action="{{ route('updatestatic') }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf

                            <!-- Meta Title -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    Meta Title <span class="text-danger">*</span>
                                </label>
                                <div class="col-sm-10">
                                    <input type="text"
                                           name="meta_title"
                                           class="form-control @error('meta_title') is-invalid @enderror"
                                           placeholder="Enter Meta Title"
                                           value="{{ old('meta_title', $data->meta_title) }}"
                                           required
                                           pattern=".*[A-Za-z].*"
                                           maxlength="255">
                                    <small class="form-text text-muted">Must contain alphabetic characters (max 255 chars).</small>
                                    @error('meta_title')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Meta Keywords -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    Meta Keywords <span class="text-danger">*</span>
                                </label>
                                <div class="col-sm-10">
                                    <input type="text"
                                           name="meta_keyword"
                                           class="form-control @error('meta_keyword') is-invalid @enderror"
                                           placeholder="Enter Meta Keywords"
                                           value="{{ old('meta_keyword', $data->meta_keyword) }}"
                                           required
                                           pattern=".*[A-Za-z].*"
                                           maxlength="500">
                                    <small class="form-text text-muted">Separate keywords with commas. Must include letters.</small>
                                    @error('meta_keyword')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Meta Description -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    Meta Description <span class="text-danger">*</span>
                                </label>
                                <div class="col-sm-10">
                                    <textarea name="meta_description"
                                              class="form-control @error('meta_description') is-invalid @enderror"
                                              placeholder="Enter Meta Description"
                                              rows="3"
                                              required
                                              maxlength="500">{{ old('meta_description', $data->meta_description) }}</textarea>
                                    <small class="form-text text-muted">Provide a meaningful description (max 500 chars).</small>
                                    @error('meta_description')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Canonical URL -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">
                                    Canonical URL <span class="text-danger">*</span>
                                </label>
                                <div class="col-sm-10">
                                    <input type="url"
                                           name="meta_canonical"
                                           class="form-control @error('meta_canonical') is-invalid @enderror"
                                           placeholder="Enter Canonical URL (e.g., https://example.com/page)"
                                           value="{{ old('meta_canonical', $data->meta_canonical) }}"
                                           required
                                           pattern="^https:\/\/[a-zA-Z0-9\-\.]+\.[a-z]{2,}(\/.*)?$"
                                           maxlength="255">
                                    <small class="form-text text-muted">Must start with <strong>https://</strong> and be a valid URL.</small>
                                    @error('meta_canonical')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- OG Image Upload -->
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">OG Image</label>
                                <div class="col-sm-10">
                                    <input type="file"
                                           name="ogimage"
                                           class="form-control-file @error('ogimage') is-invalid @enderror"
                                           accept=".jpg,.jpeg,.png,.webp,.svg">
                                    <small class="form-text text-muted">Max 2MB. Types: JPG, JPEG, PNG, WEBP, SVG</small>
                                    @error('ogimage')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror

                                    @if(isset($data->ogimage) && !empty($data->ogimage))
                                        <div class="mt-3">
                                            <img src="{{ asset('Backend/images/banners/'.$data->ogimage) }}"
                                                 alt="Current OG Image"
                                                 class="img-fluid img-thumbnail"
                                                 style="max-height: 150px;">
                                            <p class="text-muted mt-1">Current Image</p>
                                        </div>
                                    @endif

                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group row mt-4">
                                <label class="col-sm-2"></label>
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary m-b-0">Update</button>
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
