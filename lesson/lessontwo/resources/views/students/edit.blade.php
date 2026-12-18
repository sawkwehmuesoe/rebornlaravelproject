@extends('layouts.adminindex')

@section('content')

        <!-- Start Content Area  -->

        <div class="container-fluid">
            <div class="col-md-12">
                <form action="{{route('students.update',$student->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                 
                     <div class="row">

                                <div class="col-md-3 form-group mb-3">
                                    <label for="firstname">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="firstname" id="firstname" class="form-control form-control-sm rounded-0" placeholder="Enter First Name" value="{{old('firstname',$student->firstname)}}"" />
                                </div>

                                <div class="col-md-3 form-group mb-3">
                                    <label for="lastname">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="lastname" id="lastname" class="form-control form-control-sm rounded-0" placeholder="Enter Last Name" value="{{old('lastname',$student->lastname)}}"" />
                                </div>

                                <div class="col-md-3 form-group mb-3">
                                    <label for="gender_id">Gender</label>
                                    <select name="gender_id" id="gender_id" class="form-control form-control-sm rounded-0" >                                        

                                        @foreach($genders as $gender)
                                            <option value="{{$gender['id']}}" {{  $gender['id'] == old('gender_id',$student->gender_id) ? 'selected' : '' }} >{{$gender['name']}}</option>
                                        @endforeach

                                    </select>
                                </div>
                                
                                <div class="col-md-3 form-group mb-3">
                                    <label for="age">Age <span class="text-danger">*</span></label>                                   
                                    <input type="number" name="age" id="age" class="form-control form-control-sm rounded-0" placeholder="Enter Age" value="{{old('age',$student->age)}}" />
                                </div>

                                <div class="col-md-3 form-group mb-3">
                                    <label for="email">Email <span class="text-danger">*</span></label>                                   
                                    <input type="email" name="email" id="email" class="form-control form-control-sm rounded-0" placeholder="Enter Email" value="{{old('email',$student->email)}}" />
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="country_id">Country</label>                                   
                                    <select name="country_id" id="country_id" class="form-select form-select-sm rounded-0 country_id" >
                                        <option selected disabled>Choose Country</option>
                                            @foreach($countries as $country)
                                                <option value="{{$country['id']}}" {{$country['id'] == $student->country_id ? 'selected' : ''}}>{{$country['name']}}</option>
                                            @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="region_id">Region</label>                                   
                                    <select name="region_id" id="region_id" class="form-select form-select-sm rounded-0 region_id" >
                                        <option selected disabled>Choose a region</option>
                                            @foreach($regions as $region)
                                                <option value="{{$region['id']}}" {{  $region['id'] == old('region_id',$student->region_id) ? 'selected' : '' }}>{{$region['name']}}</option>
                                            @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="city_id">City</label>                                   
                                    <select name="city_id" id="city_id" class="form-select form-select-sm rounded-0 city_id" >
                                        <option selected disabled>Choose a city</option>
                                            @foreach($cities as $city)
                                                <option value="{{$city['id']}}"  {{  $city['id'] == old('city_id',$student->city_id) ? 'selected' : '' }}>{{$city['name']}}</option>
                                            @endforeach
                                    </select>
                                </div> 

                                <div id="multiphone" class="col-md-3 form-group mb-3 editpage">
                                    <label for="phone">Phone <span class="text-danger">*</span></label>

                                    @foreach($studentphones as $idx=>$studentphone)

                                        <input type="hidden" name="studentphoneid[]" id="studentphoneid" value="{{$studentphone->id}}"  >

                                        <div class="input-group phonelimit">
                                            <input type="text" name="phone[]" id="phone{{$idx}}" class="form-control form-control-sm rounded-0 phone" placeholder="Enter Mobile Number" value="{{old('phone',$studentphone->phone)}}" />

                                            @if($studentphones->count() > 1)
                                                <a href="{{route('studentphones.delete',$studentphone->id)}}" class="input-group-text">
                                                    <span id="removephone" style="font-size:10px;color:red;cursor:pointer;"><i class="fas fa-minus-circle"></i></span>
                                                </a>
                                            @endif

                                            <span id="addphone" class="input-group-text" style="font-size:10px;cursor:pointer"><i class="fas fa-plus-circle"></i></span>
                                        </div> 

                                    @endforeach

                                                                      
                                </div>

                                <div class="col-md-12 form-group mb-3">
                                    <label for="remark">Remark <span class="text-danger">*</span></label>                                                                    
                                    <textarea name="remark" id="remark" class="form-control form-control-sm rounded-0" rows="5" placeholder="Enter Remark">{{$student->remark}}</textarea>
                                </div>  

                                <div class="col-md-12 d-flex justify-content-end">                            
                                    <a href="{{route('students.index')}}" class="btn btn-secondary btn-sm rounded-0">Cancel</a>
                                    <button type="submit" class="btn btn-primary btn-sm rounded-0 ms-3" >Submit</button>
                                </div>

                    </div>
                      

                

                </form>
            </div>

            <hr/>

        </div>
        
        <!-- End Content Area  -->

@endsection

@section('css')

    
    <link rel="stylesheet" href="{{asset('assets/libs/summernote/summernote-lite.min.css')}}" type="text/css" />   
    <style type="text/css">
        .gallery{
			width: 100%;
			background-color: #eee;
			color: #aaa;

			text-align: center;
			padding: 10px;

		}

		.removetxt span{
			display: none;
		}

		.gallery img{
			width: 100px;
			height: 100px;
			border: 2px dashed #000;
		}
    </style>

    
@endsection

@section('scripts')


<script src="{{asset('assets/libs/summernote/summernote-lite.min.js')}}" type="text/javascript"></script>


<script type="text/javascript">


        $(document).ready(function(){

            // Start Add or Remove Phone ( for createpage / editpage )

            // Note :: do not forget to put multiphone , createpage  or editpage , phone

            $(document).on('click','#addphone',function(){
                addnewinput();
            });

            function addnewinput(){
                const maxnumber = 3;
                let getphonelimit = $('.phonelimit').length;

                let newinput;

                if(getphonelimit < maxnumber){
                    if($('#multiphone').hasClass('createpage')){
                        newinput = `
                                    <div class="input-group phonelimit">
                                        <input type="text" name="phone[]" id="phone" class="form-control form-control-sm rounded-0 phone" placeholder="Enter Mobile Number" value="{{old('phone')}}" />
                                        <span class="input-group-text removephone" style="font-size:10px;cursor:pointer;color:red"><i class="fas fa-minus-circle"></i></span>
                                    </div>
                                `;
                        $("#multiphone").append(newinput);
                    }else if($('#multiphone').hasClass('editpage')){
                        newinput = `
                                    <div class="input-group phonelimit">
                                        <input type="text" name="newphone[]" id="newphone" class="form-control form-control-sm rounded-0 phone" placeholder="Enter Mobile Number" value="{{old('newphone')}}" />
                                        <span class="input-group-text removephone" style="font-size:10px;cursor:pointer;color:red;"><i class="fas fa-minus-circle"></i></span>
                                    </div>
                                `;
                        $("#multiphone").append(newinput);
                    }
                }
            }

            // remove ui for new input 

            $(document).on('click','.removephone',function(){
                $(this).parent().remove();
            })

            // End Add or Remove Phone ( for createpage / editpage )
           
            $("#content").summernote({
                placeholder:'Say Somethings...',
                height:120,
                toolbar:[                    
                    ['font',['bold','underline','clear']],
                    ['color',['color']],
                    ['para',['ul','ol','paragraph']],
                    ['insert',['link']]
                ]
            });

         

		});

  

</script>
@endsection
        

        






