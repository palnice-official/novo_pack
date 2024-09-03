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
                            <h3 class="m-b-10">Update Header Setting</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a>
                            </li>
                            <li class="breadcrumb-item"><a href="{{url('header')}}">Header Setting</a></li>
                            <li class="breadcrumb-item"><a href="#!">Update Header Setting</a></li>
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
                        <a href="{{url('header')}}"><button type="submit" class="btn btn-primary">Back</button></a>
                        <h3>Update Header Setting</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <form id="main" action="{{route('header.update',$header->id)}}" method="POST" enctype="multipart/form-data" >
                                                   @method('PUT')
                                                   @csrf

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Phone</label>
                                                    <div class="col-sm-10">
                                                       <input type="text" class="form-control" name="phone" id="p_name" placeholder="phone" value="{{$header->phone}}">
                                                       <span class="messages"></span>
                                                    </div>
                                                 </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Email</label>
                                                    <div class="col-sm-10">
                                                       <input type="email" class="form-control" name="email" id="p_email" placeholder="email" value="{{$header->email}}">
                                                       <span class="messages"></span>
                                                    </div>
                                                 </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Logo<h6 style="font-size: 14px; color: red;">Size:(100X 55px)</h6></label>
                                                    <div class="col-sm-10">
                                                       <input type="file" class="form-control" name="image" id="p_img">
                                                       <span class="messages"></span>

                                                    </div>
                                                 </div>

                                                 <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label"></label>
                                                    <div class="col-sm-10">
                                                        <img class="img-fluid card-img-top" style="height:60px;width:200px;" src="{{ asset('/Backend/images/headers/'.$header->image) }}" alt="Image"><br><br>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Logo Alt Tag</label>
                                                    <div class="col-sm-10">
                                                       <input type="text" class="form-control" name="image_alt_tag" id="p_email" placeholder="Enter Logo Alt Tag" value="{{$header->image_alt_tag}}">
                                                       <span class="messages"></span>
                                                    </div>
                                                 </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Fav-Icon<h6 style="font-size: 14px; color: red;">Size:(50X50px)</h6></label>
                                                    <div class="col-sm-10">
                                                       <input type="file" class="form-control" name="icon" id="p_img">
                                                       <span class="messages"></span>

                                                    </div>
                                                 </div>

                                                 <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label"></label>
                                                    <div class="col-sm-10">
                                                        <img class="img-fluid card-img-top" style="height:35px; width:35px;" src="{{ asset('/Backend/images/headers/'.$header->icon) }}" alt="Image"><br><br>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Icon Alt Tag</label>
                                                    <div class="col-sm-10">
                                                       <input type="text" class="form-control" name="icon_alt_tag" id="p_email" placeholder="Enter Icon Alt Tag" value="{{$header->icon_alt_tag}}">
                                                       <span class="messages"></span>
                                                    </div>
                                                 </div>
                                                 
                                                 <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Meta Title</label>
                                                    <div class="col-sm-10">
                                                     <input type="text" name="meta_title" class="form-control" placeholder="Enter Meta Title" value="{{$header->meta_title}}">
                                                     <span class="messages"></span>
                                                    </div>
                                                 </div>
                                                 
                                                 <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Meta Description</label>
                                                    <div class="col-sm-10">
                                                     <input type="text" name="meta_description" class="form-control" placeholder="Enter Meta Description" value="{{$header->meta_description}}">
                                                     <span class="messages"></span>
                                                    </div>
                                                 </div>
                                                 
                                                 <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Meta Keyword</label>
                                                    <div class="col-sm-10">
                                                     <input type="text" name="meta_keyword" class="form-control" placeholder="Enter Meta Keyword" value="{{$header->meta_keyword}}">
                                                     <span class="messages"></span>
                                                    </div>
                                                 </div>
                                                 
                                                 <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Meta Canonical</label>
                                                    <div class="col-sm-10">
                                                     <input type="text" name="meta_canonical" class="form-control" placeholder="Enter Meta Canonical" value="{{$header->meta_canonical}}">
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
