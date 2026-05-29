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
                            <h3 class="m-b-10">Manage Specifications - {{ $category->category_name }}</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{url('category')}}">Category</a></li>
                            <li class="breadcrumb-item"><a href="#!">Specifications</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <a href="{{url('category')}}"><button type="submit" class="btn btn-primary mb-3">Back to Categories</button></a>
                        
                        <!-- Success/Error Messages -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Success!</strong> {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Error!</strong> {{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                
                        <!-- Add New Specification Form -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5>Add New Specification</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('category.specifications.store', $category->id) }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <!-- Description -->
                                        <div class="form-group col-12">
                                            <label>Description <span class="text-danger">*</span></label>
                                            <textarea class="form-control @error('description', 'createSpec') is-invalid @enderror"
                                                      name="description" rows="3"
                                                      placeholder="Enter Description">{{ old('description') }}</textarea>
                                            @error('description', 'createSpec')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Dimension -->
                                        <div class="form-group col-12">
                                            <label>Dimension <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('dimension', 'createSpec') is-invalid @enderror" 
                                                   name="dimension" value="{{ old('dimension') }}" placeholder="e.g., 100x50x30 cm">
                                            @error('dimension', 'createSpec')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Specification -->
                                        <div class="form-group col-12">
                                            <label>Specification</label>
                                            <input type="text" class="form-control @error('specification', 'createSpec') is-invalid @enderror" 
                                                   name="specification" value="{{ old('specification') }}" placeholder="Enter specification">
                                            @error('specification', 'createSpec')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Packaging -->
                                        <div class="form-group col-12">
                                            <label>Packaging <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('packaging', 'createSpec') is-invalid @enderror" 
                                                   name="packaging" value="{{ old('packaging') }}" placeholder="e.g., Box of 10">
                                            @error('packaging', 'createSpec')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="form-group col-3">
                                            <label>&nbsp;</label>
                                            <button type="submit" class="btn btn-success btn-block">Add Specification</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Specifications Table -->
                        <div class="card">
                            <div class="card-header">
                                <h5>Specifications List</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="5%">Sr.No</th>
                                                <th width="30%">Description</th>
                                                <th width="15%">Dimension</th>
                                                <th width="15%">Specification</th>
                                                <th width="15%">Packaging</th>
                                                <th width="20%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($category->specifications as $index => $spec)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $spec->description }}</td>
                                                <td>{{ $spec->dimension }}</td>
                                                <td>{{ $spec->specification }}</td>
                                                <td>{{ $spec->packaging }}</td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary" 
                                                            onclick="editSpecification({{ $spec->id }}, '{{ addslashes($spec->description) }}', '{{ $spec->dimension }}', '{{ $spec->specification }}', '{{ $spec->packaging }}')">
                                                        <i class="feather icon-edit"></i> Edit
                                                    </button>
                                                    <form action="{{ route('specifications.delete', $spec->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                onclick="return confirm('Are you sure you want to delete this specification?')">
                                                            <i class="feather icon-trash-2"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No specifications added yet.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="editForm" method="POST" action="">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Edit Specification</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <!-- Description -->
                    <div class="form-group">
                        <label>Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description', 'editSpec') is-invalid @enderror" 
                                  name="description" id="edit_description" rows="3" placeholder="Enter Description"></textarea>
                        @error('description', 'editSpec')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Dimension -->
                    <div class="form-group">
                        <label>Dimension <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('dimension', 'editSpec') is-invalid @enderror" 
                               name="dimension" id="edit_dimension">
                        @error('dimension', 'editSpec')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Specification -->
                    <div class="form-group">
                        <label>Specification</label>
                        <input type="text" class="form-control @error('specification', 'editSpec') is-invalid @enderror" 
                               name="specification" id="edit_specification">
                        @error('specification', 'editSpec')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Packaging -->
                    <div class="form-group">
                        <label>Packaging <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('packaging', 'editSpec') is-invalid @enderror" 
                               name="packaging" id="edit_packaging">
                        @error('packaging', 'editSpec')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Specification</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editSpecification(id, description, dimension, specification, packaging) {
    $('#editForm').attr('action', "{{ url('specifications') }}/" + id + "/update");
    $('#edit_description').val(description);
    $('#edit_dimension').val(dimension);
    $('#edit_specification').val(specification);
    $('#edit_packaging').val(packaging);
    $('#editModal').modal('show');
}

// Auto-open modal if there are edit validation errors
@if ($errors->editSpec->any())
    $(document).ready(function() {
        // Restore the form values from old input
        $('#edit_description').val("{{ old('description') }}");
        $('#edit_dimension').val("{{ old('dimension') }}");
        $('#edit_specification').val("{{ old('specification') }}");
        $('#edit_packaging').val("{{ old('packaging') }}");
        
        // You need to restore the form action as well
        // You might need to store the spec ID in a session variable in the controller
        @if(session('edit_spec_id'))
            $('#editForm').attr('action', "{{ url('specifications') }}/" + "{{ session('edit_spec_id') }}" + "/update");
        @endif
        
        $('#editModal').modal('show');
    });
@endif
</script>

@include('admin.footer')