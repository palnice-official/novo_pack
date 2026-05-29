@include('admin.header')

<section class="pcoded-main-container">
    <div class="pcoded-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h3 class="m-b-10">Update Application Category</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('home') }}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('application-category.index') }}">Application Categories</a></li>
                            <li class="breadcrumb-item"><a href="#!">Update Application Category</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <a href="{{ route('application-category.index') }}"><button type="button" class="btn btn-primary">Back</button></a>
                        <h3>Update Application Category</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <form action="{{ route('application-category.update', $applicationCategory->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-group row">
                                        <label class="col-sm-4 col-form-label">Name of Application</label>
                                        <div class="col-sm-8">
                                            <input type="text" name="name_of_application" class="form-control" value="{{ old('name_of_application', $applicationCategory->name_of_application) }}" required>
                                            @error('name_of_application')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    @for ($i = 1; $i <= 7; $i++)
                                        <div class="form-group row">
                                            <label class="col-sm-4 col-form-label">Point {{ $i }}</label>
                                            <div class="col-sm-8">
                                                <input type="text" name="point{{ $i }}" class="form-control"
                                                    value="{{ old('point'.$i, $applicationCategory->{'point'.$i}) }}">
                                            </div>
                                        </div>
                                    @endfor

                                    <div class="form-group row">
                                        <div class="col-sm-8 offset-sm-4">
                                            <button type="submit" class="btn btn-primary m-b-0">Update</button>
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

@include('admin.footer')
