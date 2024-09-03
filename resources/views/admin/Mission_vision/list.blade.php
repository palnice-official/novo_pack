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
                            <h3 class="m-b-10">Update Mission Vision</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a>
                            </li>
                            <li class="breadcrumb-item"><a href="{{url('MissionVision')}}">Mission Vision</a></li>
                            <li class="breadcrumb-item"><a href="#!">Update Mission Vision</a></li>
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
                        <a href="{{url('MissionVision')}}"><button type="submit" class="btn btn-primary">Back</button></a>
                        <h3>Update Mission Vision</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <form action="{{ route('MissionVision.update',$data->id) }}" method="POST"
                                                enctype="multipart/form-data">
                                                {{ method_field('PATCH') }}
                                                {{ csrf_field() }}

                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Mission Title</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="mission_title" id="p_name" placeholder="Enter Mission Title" value="{{$data->mission_title}}">
                                                      <span class="messages"></span>
                                                   </div>
                                                </div>
                                              
                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Mission Description</label>
                                                    <div class="col-sm-10">
                                                     <textarea class="textarea" rows="3" cols="50" type="text" name="mission_description" class="form-control" placeholder="Enter Description">{{$data->mission_description}}</textarea>
                                                       <span class="messages"></span>
                                                    </div>
                                                 </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Mission Image<h6 style="font-size: 14px; color: red;">Size:(100X 55px)</h6></label>
                                                    <div class="col-sm-10">
                                                       <input type="file" class="form-control" name="mission_image" id="p_img">
                                                       <span class="messages"></span>

                                                    </div>
                                                 </div>

                                                 <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label"></label>
                                                    <div class="col-sm-10">
                                                        <img class="img-fluid card-img-top" style="height:200px;width:200px;" src="{{ asset('/Backend/images/missionvission/'.$data->mission_image) }}" alt="{{$data->mission_image_alt_tag}}"><br><br>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Mission Alt tag</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="mission_image_alt_tag" id="p_name" placeholder="Enter Mission Alt Tag" value="{{$data->mission_image_alt_tag}}">
                                                      <span class="messages"></span>
                                                   </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Vision Title</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="vission_title" id="p_name" placeholder="Enter Vission Title" value="{{$data->vission_title}}">
                                                      <span class="messages"></span>
                                                   </div>
                                                </div>
                                              
                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Vission Description</label>
                                                    <div class="col-sm-10">
                                                     <textarea class="textarea" rows="3" cols="50" type="text" name="vission_description" class="form-control" placeholder="Enter Vission Description">{{$data->vission_description}}</textarea>
                                                       <span class="messages"></span>
                                                    </div>
                                                 </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Vission Image<h6 style="font-size: 14px; color: red;">Size:(100X 55px)</h6></label>
                                                    <div class="col-sm-10">
                                                       <input type="file" class="form-control" name="vission_image" id="p_img">
                                                       <span class="messages"></span>

                                                    </div>
                                                 </div>

                                                 <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label"></label>
                                                    <div class="col-sm-10">
                                                        <img class="img-fluid card-img-top" style="height:200px;width:200px;" src="{{ asset('/Backend/images/missionvission/'.$data->vission_image) }}" alt="{{$data->vission_image_alt_tag}}"><br><br>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Vission Alt tag</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="vission_image_alt_tag" id="p_name" placeholder="Enter Vission Alt Tag" value="{{$data->vission_image_alt_tag}}">
                                                      <span class="messages"></span>
                                                   </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Core Title</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="core_title" id="p_name" placeholder="Enter Core Title" value="{{$data->core_title}}">
                                                      <span class="messages"></span>
                                                   </div>
                                                </div>
                                              
                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Core Description</label>
                                                    <div class="col-sm-10">
                                                     <textarea class="textarea" rows="3" cols="50" type="text" name="core_description" class="form-control" placeholder="Enter Core Description">{{$data->core_description}}</textarea>
                                                       <span class="messages"></span>
                                                    </div>
                                                 </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Core Image<h6 style="font-size: 14px; color: red;">Size:(100X 55px)</h6></label>
                                                    <div class="col-sm-10">
                                                       <input type="file" class="form-control" name="core_image" id="p_img">
                                                       <span class="messages"></span>

                                                    </div>
                                                 </div>

                                                 <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label"></label>
                                                    <div class="col-sm-10">
                                                        <img class="img-fluid card-img-top" style="height:200px;width:200px;" src="{{ asset('/Backend/images/missionvission/'.$data->core_image) }}" alt="{{$data->core_image_alt_tag}}"><br><br>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Core Alt tag</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="core_image_alt_tag" id="p_name" placeholder="Enter Core Alt Tag" value="{{$data->core_image_alt_tag}}">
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
