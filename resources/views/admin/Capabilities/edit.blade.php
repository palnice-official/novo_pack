@include('admin.header')

<!-- [ Main Content ] start -->
<section class="pcoded-main-container">
    <div class="pcoded-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h3 class="m-b-10">Update Capability</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('home') }}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ url('capability') }}">Capability</a></li>
                            <li class="breadcrumb-item active">Update Capability</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->

        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <a href="{{ url('capability') }}" class="btn btn-primary mb-3">Back</a>
                        <h3 class="mb-4">Update Capability</h3>

                        <form action="{{ route('capability.update', ['capability' => $cap->id]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')

                            {{-- Title --}}
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label">Title</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="cap_title" placeholder="Title" value="{{ old('cap_title', $cap->cap_title) }}">
                                    @error('cap_title')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Image --}}
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label">
                                    Capability Image
                                    <br>
                                    <small class="text-danger">Recommended: 1093 x 456 px</small>
                                </label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control" name="cap_img" accept=".jpg,.jpeg,.png,.webp,.svg">
                                    @error('cap_img')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                    @if($cap->cap_img)
                                        <div class="mt-3">
                                            <img src="{{ asset('Backend/images/Capabilities/' . $cap->cap_img) }}" 
                                                 alt="{{ $cap->cap_img_alt }}" 
                                                 class="img-fluid rounded shadow-sm" 
                                                 style="max-width: 710px; max-height: 300px; object-fit: cover;">
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Image Alt --}}
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label">Image Alt</label>
                                <div class="col-sm-10">
                                    <input type="text" name="cap_img_alt" class="form-control" placeholder="Enter Image Alt Text" value="{{ old('cap_img_alt', $cap->cap_img_alt) }}">
                                    @error('cap_img_alt')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Description --}}
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label">Description</label>
                                <div class="col-sm-10">
                                    <textarea class="form-control textarea" rows="3" name="cap_desc" placeholder="Enter Description">{{ old('cap_desc', $cap->cap_desc) }}</textarea>
                                    @error('cap_desc')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Point Title --}}
                            <div class="form-group row">
                                <label class="col-sm-6 col-form-label">Point Title</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="cap_point_title" placeholder="Point Title" value="{{ old('cap_point_title', $cap->cap_point_title) }}">
                                    @error('cap_point_title')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Points --}}
                            @foreach (['cap_point1' => 'Point 1', 'cap_point2' => 'Point 2', 'cap_point3' => 'Point 3'] as $name => $label)
                                <div class="form-group row">
                                    <label class="col-sm-6 col-form-label">{{ $label }}</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="{{ $name }}" placeholder="{{ $label }}" value="{{ old($name, $cap->$name) }}">
                                        @error($name)
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            @endforeach

                            {{-- Submit --}}
                            <div class="form-group row">
                                <label class="col-sm-6"></label>
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary m-b-0">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->
    </div>
</section>
<!-- [ Main Content ] end -->

@include('admin.footer')
