@extends('layouts.adminindex')

@section('content')

        <!-- Start Content Area  -->

        <div class="container-fluid">
            <div class="col-md-12">
                <form action="{{route('leads.store')}}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="row">

                            <div class="row">

                                <div class="col-md-3 form-group mb-3">
                                    <label for="firstname">First Name <span class="text-danger">*</span></label>                                   
                                    <input type="text" name="firstname" id="firstname" class="form-control form-control-sm rounded-0" placeholder="Enter First Name" value="{{old('firstname')}}" />
                                </div>

                                <div class="col-md-3 form-group mb-3">
                                    <label for="lastname">Last Name <span class="text-danger">*</span></label>                                   
                                    <input type="text" name="lastname" id="lastname" class="form-control form-control-sm rounded-0" placeholder="Enter Last Name" value="{{old('lastname')}}" />
                                </div>

                                <div class="col-md-3 form-group mb-3">
                                    <label for="gender_id">Gender</label> <span class="text-danger">*</span></label>                                                                 
                                    <select name="gender_id" id="gender_id" class="form-control form-control-sm rounded-0" value="{{old('gender_id')}}">                                        
                                        <option selected disabled>Choose a gender</option>
                                        @foreach ($genders as $id=>$name )                                            
                                            <option value="{{$id}}">{{$name}}</option>
                                        @endforeach
                                    </select>
                                </div>             
                                
                                <div class="col-md-3 form-group mb-3">
                                    <label for="age">Age <span class="text-danger">*</span></label>                                   
                                    <input type="number" name="age" id="age" class="form-control form-control-sm rounded-0" placeholder="Enter Age" value="{{old('age')}}" />
                                </div>

                                <div class="col-md-3 form-group mb-3">
                                    <label for="email">Email <span class="text-danger">*</span></label>                                   
                                    <input type="email" name="email" id="email" class="form-control form-control-sm rounded-0" placeholder="Enter Email" value="{{old('email')}}" />
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="country_id">Country</label>                                   
                                    <select name="country_id" id="country_id" class="form-select form-select-sm rounded-0 country_id" >
                                        <option selected disabled>Choose Country</option>
                                            @foreach($countries as $id=>$name)
                                                <option value="{{$id}}">{{$name}}</option>
                                            @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="region_id">Region</label>                                   
                                    <select name="region_id" id="region_id" class="form-select form-select-sm rounded-0 region_id" >
                                        <option selected disabled>Choose a region</option>
                                        
                                    </select>
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="city_id">City</label>                                   
                                    <select name="city_id" id="city_id" class="form-select form-select-sm rounded-0 city_id" >
                                        <option selected disabled>Choose a city</option>
                                        
                                    </select>
                                </div> 

                                <div class="col-md-12 form-group mb-3">
                                    <label for="content">Content <span class="text-danger">*</span></label>                                                                    
                                    <textarea name="content" id="content" rows="5" class="form-control form-control-sm rounded-0">{{old('content')}}</textarea>
                                </div>  

                                <div class="col-md-12 d-flex justify-content-end">                            
                                    <a href="{{route('leads.index')}}" class="btn btn-secondary btn-sm rounded-0">Cancel</a>
                                    <button type="submit" class="btn btn-primary btn-sm rounded-0 ms-3" >Submit</button>
                                </div>

                            </div>

                    </div>

                </form>
            </div>

            <hr/>

        </div>
        
        <!-- End Content Area  -->

@endsection

@section('css')
    <link href="{{asset('assets/libs/select2/select2-develop/dist/css/select2.min.css')}}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{asset('assets/libs/summernote/summernote-lite.min.css')}}" type="text/css" />
    <link rel="stylesheet" href="{{asset('assets/libs/flatpickr/flatpickr.min.css')}}" type="text/css" />

    <style type="text/css">
        /* Start Gallery */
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
        /* End Gallery */
    </style>
@endsection

@section('scripts')
<script src="{{asset('assets/libs/select2/select2-develop/dist/js/select2.min.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/libs/summernote/summernote-lite.min.js')}}" type="text/javascript"></script>
<script src="{{asset('assets/libs/flatpickr/flatpickr.js')}}" type="text/javascript"></script>


<script type="text/javascript">


        $(document).ready(function(){
            $('#post_id').select2({
                placeholder:"Choose Class"
            });
            $('#tag').select2({
                placeholder:"Choose authorize person"
            });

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

            $("#startdate,#enddate").flatpickr({
                dateFormat: "Y-m-d H:i",
                minDate:"today",
                maxDate:new Date().fp_incr(30)
            });

            // Start Multi Profile Preview

            var previewimage = function(input,output){

            if(input.files){

                var totalfiles = input.files.length;
                console.log(totalfiles);

                if(totalfiles > 0){
                    $(".gallery").addClass('removetxt');
                }else{
                    $(".gallery").removeClass('removetxt');
                }

                for(var i=0; i < totalfiles ; i++){
                    // console.log(i);

                    var filereader = new FileReader();

                    filereader.onload = function(e){
                        $($.parseHTML('<img>')).attr('src',e.target.result).appendTo(output);
                    }

                    filereader.readAsDataURL(input.files[i]);

                }

            }

            }

            $("#image").change(function(){
                previewimage(this,'label.gallery');
            })

            // End Multi Profile Preview

        });

  

</script>
@endsection
        

        






