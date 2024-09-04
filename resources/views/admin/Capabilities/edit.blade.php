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
                            <h3 class="m-b-10">Update capability</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{url('capability')}}">capability</a></li>
                            <li class="breadcrumb-item"><a href="#!">Update capability</a></li>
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
                    <a href="{{url('capability')}}"><button type="submit" class="btn btn-primary">Back</button></a>
                        <h3>Update capability</h3>
                        <div class="row">                  
                            <div class="col-md-6">
                                <form action="{{ route('capability.update', ['capability' => $cap->id]) }}" method="POST" enctype="multipart/form-data">
                                {{ method_field('PATCH') }}
                                {{ csrf_field() }}
                                <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Title</label>
                                            <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="cap_title"  placeholder="Title" value="{{$cap->cap_title}}" />
                                                        <span class="messages"></span>
                                            </div>
                                </div>
                            
                            
                                
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">cap Image<h6 style="font-size: 14px; color: red;">Size:(1093 X 456px)</h6>
                                        </label>
                                    <div class="col-sm-10">
                                        <input type="file" class="form-control" name="cap_img">
                                        <span class="messages"></span>
                                
                                    </div>
                                </div>
                                
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label"></label>
                                    <div class="col-sm-10">
                                        <img class="form-control" style="height: 300px; width: 710px;"
                                            src="{{ asset('/Backend/images/Capabilities/' . $cap->cap_img) }}" alt="{{$cap->cap_img_alt}}"><br><br><br>
                                    </div>
                                </div>
                                
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Alt Tag</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="cap_img_alt" class="form-control" placeholder="Enter Alt Tag For cap Image"
                                            value="{{$cap->cap_img_alt}}"  />
                                        <span class="messages"></span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Description</label>
                                    <div class="col-sm-10">
                                        <textarea class="textarea" rows="3" cols="50" type="text" name="cap_desc" class="form-control"
                                            placeholder="Enter cap_desc">{{$cap->cap_desc}}</textarea>
                                        <span class="messages"></span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Point Title</label>
                                            <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="cap_point_title"  placeholder="Title" value="{{$cap->cap_point_title}}" />
                                                        <span class="messages"></span>
                                            </div>
                                </div>
                                <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Point 1</label>
                                            <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="cap_point1"  placeholder="Title" value="{{$cap->cap_point1}}" />
                                                        <span class="messages"></span>
                                            </div>
                                </div>
                                <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Point 2</label>
                                            <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="cap_point2"  placeholder="Title" value="{{$cap->cap_point2}}" />
                                                        <span class="messages"></span>
                                            </div>
                                </div>
                                <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Point 3</label>
                                            <div class="col-sm-10">
                                                        <input type="text" class="form-control" name="cap_point3"  placeholder="Title" value="{{$cap->cap_point3}}" />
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
