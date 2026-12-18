@extends('layouts.adminindex')

@section('content')

        <!-- Start Content Area  -->

        <div class="container-fluid">
            <div class="col-md-12">
                <form action="{{route('leads.update',$lead->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                 
                     <div class="row">

                                <div class="col-md-3 form-group mb-3">
                                    <label for="firstname">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="firstname" id="firstname" class="form-control form-control-sm rounded-0" placeholder="Enter First Name" value="{{old('firstname',$lead->firstname)}}" />
                                </div>

                                <div class="col-md-3 form-group mb-3">
                                    <label for="lastname">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="lastname" id="lastname" class="form-control form-control-sm rounded-0" placeholder="Enter Last Name" value="{{old('lastname',$lead->lastname)}}" />
                                </div>

                                <div class="col-md-3 form-group mb-3">
                                    <label for="gender_id">Gender</label>
                                    <select name="gender_id" id="gender_id" class="form-control form-control-sm rounded-0" >                                        

                                        @foreach($genders as $id=>$name)
                                            <option value="{{$id}}" {{old('gender_id',$lead->gender_id) ? 'selected' : ''}}>{{$name}}</option>
                                        @endforeach

                                    </select>
                                </div>
                                
                                <div class="col-md-3 form-group mb-3">
                                    <label for="age">Age <span class="text-danger">*</span></label>                                   
                                    <input type="number" name="age" id="age" class="form-control form-control-sm rounded-0" placeholder="Enter Age" value="{{old('age',$lead->age)}}" />
                                </div>

                                <div class="col-md-3 form-group mb-3">
                                    <label for="email">Email <span class="text-danger">*</span></label>                                   
                                    <input type="email" name="email" id="email" class="form-control form-control-sm rounded-0" placeholder="Enter Email" value="{{old('email',$lead->email)}}" />
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="country_id">Country</label>                                   
                                    <select name="country_id" id="country_id" class="form-select form-select-sm rounded-0 country_id" >
                                        <option selected disabled>Choose Country</option>
                                            @foreach($countries as $id=>$name)
                                                <option value="{{$id}}" {{old('country_id',$lead->country_id) ? 'selected' : ''}}>{{$name}}</option>
                                            @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="region_id">Region</label>                                   
                                    <select name="region_id" id="region_id" class="form-select form-select-sm rounded-0 region_id" >
                                        <option selected disabled>Choose a region</option>
                                            @foreach($regions as $id=>$name)
                                                <option value="{{$id}}" {{old('region_id',$lead->region_id) ? 'selected' : ''}}>{{$name}}</option>
                                            @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="city_id">City</label>                                   
                                    <select name="city_id" id="city_id" class="form-select form-select-sm rounded-0 city_id" >
                                        <option selected disabled>Choose a city</option>
                                            @foreach($cities as $id=>$name)
                                                <option value="{{$id}}" {{old('city_id',$lead->city_id) ? 'selected' : ''}}>{{$name}}</option>
                                            @endforeach
                                    </select>
                                </div> 

                                @if($lead->isconverted())
                                    <small>This lead have already been converteed to a student. Editing is disabled.</small>
                                @endif


                                <div class="col-md-12 d-flex justify-content-end">                            
                                    <a href="{{route('leads.index')}}" class="btn btn-secondary btn-sm rounded-0">Cancel</a>
                                    <button type="submit" class="btn btn-primary btn-sm rounded-0 ms-3">Submit</button>
                                </div>

                    </div>
                      

                

                </form>
            </div>

            <hr/>

        </div>
        
        <!-- End Content Area  -->

@endsection

@section('css')

   

    
@endsection

@section('scripts')



<script type="text/javascript">


        $(document).ready(function(){
           
            // Start Dynamic Select Option 

            $(document).on('change','.country_id',function(){

                const getcountryid = $(this).val();
                console.log(getcountryid);

                let opforregion = "";
                let opforcity = "";

                $.ajax({
                    url:`/api/filter/regions/${getcountryid}`,
                    type:"GET",
                    dataType:'json',
                    success:function(response){
                        console.log(response); 
                        console.log(response.data); 

                        $('.region_id').empty();
                        $('.city_id').empty();

                        opforregion += `<option selected disabled>Choose a region</option>`;
                        opforcity += `<option selected disabled>Choose a city</option>`;

                        for(let x = 0; x < response.data.length;x++){
                            opforregion += `<option value="${response.data[x].id}">${response.data[x].name}</option>`
                        }

                        $('.region_id').append(opforregion);
                        $('.city_id').append(opforcity);
                    },
                    error:function(response){
                        console.log("Error : ", response);
                    }
                })

            });

            $(document).on('change','.region_id',function(){

                const getregionid = $(this).val();
                console.log("here region id" ,getregionid);

                let opforcity = "";

                $.ajax({
                    url:`/api/filter/cities/${getregionid}`,
                    type:"GET",
                    dataType:'json',
                    success:function(response){
                        console.log(response); 
                        console.log(response.data); 
                        
                        $('.city_id').empty();

                        opforcity += `<option selected disabled>Choose a city</option>`;

                        for(let y = 0; y < response.data.length;y++){
                            opforcity += `<option value="${response.data[y].id}">${response.data[y].name}</option>`
                        }

                        $('.city_id').append(opforcity);
                    },
                    error:function(response){
                        console.log("Error : ", response);
                    }
                })

            });

            // End Dynamic Select Option 

		});

  

</script>
@endsection
        

        






