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
                            <h3 class="m-b-10">Update Counter</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{url('counter')}}">Counter</a></li>
                            <li class="breadcrumb-item"><a href="#!">Update Counter</a></li>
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
                    <a href="{{url('counter')}}"><button type="submit" class="btn btn-primary">Back</button></a>
                        <h3>Update Counter</h3>
                        <div class="row">                  
                            <div class="col-md-6">
                            <form id="main" action="{{route('counter.update',$data->id)}}" method="POST" enctype="multipart/form-data" >
                                                @method('PUT')
                                                @csrf

                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Title</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="title" placeholder="Title" value="{{$data->title}}">
                                                      <span class="messages"></span>
                                                   </div>
                                                </div>
                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Number</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="number" placeholder="Number" value="{{$data->number}}">
                                                      <span class="messages"></span>
                                                   </div>
                                                </div>
                                                
                                                  <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Icon<h6 style="font-size: 14px; color: red;">Size:(710 X 300px)</h6></label>
                                                    <div class="col-sm-10">
                                                       <input type="file" class="form-control" name="image" id="p_img">
                                                       <span class="messages"></span>

                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label"></label>
                                                    <div class="col-sm-10">
                                                        <img class="form-control"  style="height: 300px; width: 710px;" src="{{ asset('/Backend/images/banners/'.$data->image) }}" alt="Card image cap"><br><br><br>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Alt Tag</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="alt_tag" placeholder="Alt Tag" value="{{$data->alt_tag}}">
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
