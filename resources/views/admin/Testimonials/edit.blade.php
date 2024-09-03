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
                            <h3 class="m-b-10">Update Testimonial</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{url('testimonials')}}">Testimonial</a></li>
                            <li class="breadcrumb-item"><a href="#!">Update Testimonial</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->
        <!-- [ Main Content ] start -->
        <div class="row">
            <!-- [ form-element ] start -->
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                    <a href="{{url('testimonials')}}"><button type="submit" class="btn btn-primary">Back</button></a>
                        <h3>Update Testimonial</h3>
                        <div class="row">                  
                            <div class="col-md-6">
                            <form action="{{ route('testimonials.update',$testimonial->id)}}" method="POST"
                                                enctype="multipart/form-data">
                                                {{ method_field('PATCH') }}
                                                {{ csrf_field() }}

                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Name</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="title" id="limitedText" placeholder="Name" value="{{$testimonial->title}}">
                                                      <span class="messages"></span>
                                                   </div>
                                                </div>
                                               
                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Description</label>
                                                    <div class="col-sm-10">
                                                     <textarea class="" rows="10" cols="70" type="text" id="" name="desc" class="form-control" placeholder="Enter Description">{{$testimonial->desc}}</textarea>
                                                       <span class="messages"></span>
                                                    </div>
                                                 </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Profile Image<h6 style="font-size: 14px; color: red;">Size:(80 X 80px)</h6></label>
                                                    <div class="col-sm-10">
                                                       <input type="file" class="form-control" name="image" id="p_img">
                                                       <span class="messages"></span>

                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label"></label>
                                                    <div class="col-sm-10">
                                                        <img class="form-control"  style="height: 300px; width: 710px;" src="{{ asset('/Backend/images/testimonial/'.$testimonial->image) }}" alt="Card image cap"><br><br><br>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Alt Tag</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="alt_tag" id="limitedText" placeholder="Enter Alt Tag" value="{{$testimonial->alt_tag}}">
                                                      <span class="messages"></span>
                                                   </div>
                                                </div>
                                                
                                                <div class="form-group row">                                                                                                 
                                                    <label class="col-sm-2"></label>
                                                   <div class="col-sm-10">
                                                      <button type="submit" class="btn btn-primary m-b-0">Submit</button>
                                                   </div>
                                                </div>
                                             </form>
                            </div> 
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ form-element ] end -->
        </div>
        <!-- [ Main Content ] end -->

    </div>
</section>
<!-- [ Main Content ] end -->
@include('admin.footer')
