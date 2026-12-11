@extends('layouts.auth.authindex')
@section('caption','Contact Info')
@section('content')

{{-- start reactjs or vue.js --}}

            
    <form id="stepform" class="mt-3" action="{{ route('register.storestep3') }}" method="POST" >
        @csrf
            
        <div class="form-group mb-3">                    
            <label for="country_id">Country <span>*</span></label>
            <select name="country_id" id="country_id" class="form-select form-select-sm rounded-0 country_id" >
                <option selected disabled>Choose a country</option>
                
                    @foreach ($countries as $country)
                            <option value="{{$country['id']}}">{{$country->name}}</option>
                    @endforeach
               
            </select>                   
        </div>

        <div class="form-group mb-3">                    
            <label for="region_id">Region <span>*</span></label>
            <select name="region_id" id="region_id" class="form-select form-select-sm rounded-0 region_id" >
                <option selected disabled>Choose a region</option>              
            </select>                   
        </div>

        <div class="form-group mb-3">                    
            <label for="city_id">City <span>*</span></label>
            <select name="city_id" id="city_id" class="form-select form-select-sm rounded-0 city_id" >
                <option selected disabled>Choose a city</option>              
            </select>                   
        </div>

        <div class="d-grid">
            <button type="submit" id="submitbtn" class="btn btn-info rounded-0">Next</button>
        </div> 

                
    </form>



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

            })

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

            })

        });

  

    </script>

@endsection