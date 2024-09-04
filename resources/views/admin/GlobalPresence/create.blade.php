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
                            <h3 class="m-b-10">Add globalpresence</h3>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{url('home')}}"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{url('global')}}">Client</a></li>
                            <li class="breadcrumb-item"><a href="#!">Create globalpresence</a></li>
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
                    <a href="{{url('global')}}"><button type="submit" class="btn btn-primary">Back</button></a>
                        <h3>Add globalpresence</h3>
                        <div class="row">                  
                            <div class="col-md-6">
                                <form id="main" action="{{route('global.store')}}" method="POST" enctype="multipart/form-data" >
                                                @csrf
            
                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Name</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="name" id="name" placeholder="Enter name" required>
                                                      <span class="messages"></span>
                                                   </div>
                                                </div>

                                                <div class="col-sm-2">
                                                        <button type="button" style="font-size:12px !important;" class="btn btn-primary" id="fetchCoordinates">Fetch Coordinates</button>
                                                </div>









                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Longatitude</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="long" id="long" placeholder="Enter long" required>
                                                      <span class="messages"></span>
                                                   </div>
                                                </div>

                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Latitude</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" class="form-control" name="lan" id="lan" placeholder="Enter lan" required>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  
    $(document).ready(function() {
      console.log('here');
        $('#fetchCoordinates').click(function() {
            var countryName = $('#name').val();

            $.ajax({
                url: '{{ route("country.coordinates") }}',
                method: 'GET',
                data: {
                    country: countryName
                },
                success: function(response) {
                    // Handle success response
                    console.log(response);
                    // Here you can update your UI with the latitude and longitude values
                    $('#lon').val(response.longitude);
                $('#lat').val(response.latitude);
                },
                error: function(xhr, status, error) {
                    // Handle error response
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>
@include('admin.footer')
