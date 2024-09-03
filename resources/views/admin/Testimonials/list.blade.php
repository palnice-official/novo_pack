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
                           <h3>Testimonial</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{url('testimonials')}}">Testimonial</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->
        <!-- [ Main Content ] start -->
        <div class="row">
          
            <!-- [ stiped-table ] start -->
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                    <a href="{{route('testimonials.create')}}"><button type="submit" class="btn btn-primary">Add Testimonial</button></a>
                    <a href="{{route('show4')}}"><button type="submit" class="btn btn-primary">Update Testimonial Title</button></a>
                    </div>
                    <div class="card-body table-border-style">
                        <div class="table-responsive">
                        <table id="cbtn-selectors" class="table table-striped table-bordered nowrap">
                                            <thead>
                                                <tr style="text-transform: capitalize;">
                                                    <th>Id</th>
                                                    <th>Name</th>
                                                    <!-- <th>Subtitle</th> -->
                                                    <!-- <th>description </th> -->
                                                    <th>Image</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    @foreach ($testimonial as $t)
                                                        <td>{{ $loop->index +1 }}</td>
                                                        <td>{{ $t->title }}</td>
                                                      
                                                      
                                                       <!-- <td>{{$t ->image}}</td> -->
                                                        <td>
                                                            <img src="{{ asset('Backend/images/testimonial/' . $t->image) }}" alt="Image" title="Image" width="100px" height="100px">
                                                        </td>

                                                        <td>
                                                            <form action="{{ route('testimonials.destroy', $t->id) }}"
                                                                method="Post">
                                                                <a class="btn btn-primary"
                                                                    href="{{ route('testimonials.edit', $t->id) }}">Edit</a>
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-danger">Delete</button>
                                                            </form>
                                                        </td>
                                                        
                                                </tr>
                                                @endforeach
                                                
                                            </tbody>
                                        </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ stiped-table ] end -->
        </div>
        <!-- [ Main Content ] end -->
    </div>
</section>
<!-- [ Main Content ] end -->

@include('admin.footer')
