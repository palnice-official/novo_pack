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
                            <h3 class="m-b-10">Add Application Category</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ url('home') }}"><i class="feather icon-home"></i></a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('application-category.index') }}">Application Categories</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="#!">Create Application Category</a>
                            </li>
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

                        <a href="{{ route('application-category.index') }}">
                            <button type="button" class="btn btn-primary mb-3">Back</button>
                        </a>

                        <h3>Add Application Category</h3>
                        <div class="row">
                            <div class="col-md-8">
                                <form action="{{ route('application-category.store') }}" method="POST">
                                    @csrf

                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label">Name of Application <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <input type="text"
                                                class="form-control @error('name_of_application') is-invalid @enderror"
                                                name="name_of_application"
                                                value="{{ old('name_of_application') }}"
                                                placeholder="Enter Name of Application"
                                                required
                                                pattern="[A-Za-z\- ]+"
                                                title="Only letters, spaces, and hyphens are allowed">
                                            @error('name_of_application')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    @for ($i = 1; $i <= 7; $i++)
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">Point {{ $i }}</label>
                                            <div class="col-sm-9">
                                                <input type="text"
                                                    name="point{{ $i }}"
                                                    class="form-control @error('point'.$i) is-invalid @enderror"
                                                    value="{{ old('point'.$i) }}"
                                                    placeholder="Enter Point {{ $i }}">
                                                @error('point'.$i)
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    @endfor

                                    <div class="form-group row">
                                        <label class="col-sm-3"></label>
                                        <div class="col-sm-9">
                                            <button type="submit" class="btn btn-primary m-b-0">Submit</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->

    </div>
</section>
<!-- [ Main Content ] end -->
@include('admin.footer')
