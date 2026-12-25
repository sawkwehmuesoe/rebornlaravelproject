@extends('layouts.adminindex')

@section('content')

        <!-- Start Content Area  -->

        <div class="container-fluid">
            <div class="col-md-12">
                <form action="{{route('posts.store')}}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="row">

                        <div class="col-md-4">
                            
                            <div class="row">                        

                                <div class="col-md-12 form-group mb-3">                                

                                    <label for="image" class="gallery">
                                        <span>Choose Image</span>
                                    </label>
                                    <input type="file" name="image" id="image" class="form-control form-control-sm rounded-0" hidden />
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="startdate">Start Date <span class="text-danger">*</span></label>                                   
                                    <input type="date" name="startdate" id="startdate" class="form-control form-control-sm rounded-0" value="{{old('startdate',$gettoday)}}" />
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="enddate">End Date <span class="text-danger">*</span></label>                                   
                                    <input type="date" name="enddate" id="enddate" class="form-control form-control-sm rounded-0" value="{{old('enddate',$gettoday)}}" />
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="starttime">Start Time <span class="text-danger">*</span></label>                                   
                                    <input type="time" name="starttime" id="starttime" class="form-control form-control-sm rounded-0" value="{{old('starttime',$gettime)}}" />
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="endtime">End Time <span class="text-danger">*</span></label>                                   
                                    <input type="time" name="endtime" id="endtime" class="form-control form-control-sm rounded-0" value="{{old('endtime',$gettime)}}" />
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="endtime">Days <span class="text-danger">*</span></label>                                   

                                    <div class="d-flex flex-wrap">
                                        @foreach($days as $idx=>$day)
                                            <div class="form-check form-switch mx-3">
                                                <input type="checkbox" name="day_id[]" id="day_id{$idx}" class="form-check-input" value="{{ $day->id }}" checked /><label for="day_id{$idx}" class="form-label">{{$day->name}}</label>
                                            </div>
                                        @endforeach
                                    </div>

                                </div>
                                
                            </div>

                        </div>

                        <div class="col-md-8">

                            <div class="row">

                                <div class="col-md-12 form-group mb-3">
                                    <label for="title">Title <span class="text-danger">*</span></label>                                   
                                    <input type="text" name="title" id="title" class="form-control form-control-sm rounded-0" placeholder="Enter Title" value="{{old('title')}}" />
                                </div>

                                <div class="col-md-6 form-group mb-3">
                                    <label for="type_id">Type <span class="text-danger">*</span></label>                                    
                                    <select name="type_id" id="type_id" class="form-control form-control-sm rounded-0" value="{{old('type_id')}}" >                                        
                                        @foreach($types as $type)
                                            <option value="{{$type->id}}" {{old('type_id') == $type->id ? 'selected' : ''}}>{{$type->name}}</option>
                                        @endforeach
                                    </select>
                                </div>  
                                
                                
                                <div class="col-md-6 form-group mb-3">
                                    <label for="fee">Fees <span class="text-danger">*</span></label>                                   
                                    <input type="number" name="fee" id="fee" class="form-control form-control-sm rounded-0" placeholder="Class Fee" value="{{old('fee')}}" />
                                </div>
                               

                                <div class="col-md-12 form-group mb-3">
                                    <label for="content">Content <span class="text-danger">*</span></label>                                                                    
                                    <textarea name="content" id="content" rows="5" class="form-control form-control-sm rounded-0">{{old('content')}}</textarea>
                                </div> 
                                
                                <div class="col-md-3 form-group mb-3">
                                    <label for="tag_id">Tag <span class="text-danger">*</span></label>                                    
                                    <select name="tag_id" id="tag_id" class="form-control form-control-sm rounded-0" value="{{old('tag_id')}}" >                                        
                                        @foreach($tags as $tag)
                                            <option value="{{$tag->id}}" {{old('tag_id') == $tag->id ? 'selected' : ''}}>{{$tag->name}}</option>
                                        @endforeach
                                    </select>
                                </div>  

                                <div class="col-md-3 form-group mb-3">
                                    <label for="attshow">Show on Att Form <span class="text-danger">*</span></label>                                    
                                    <select name="attshow" id="attshow" class="form-control form-control-sm rounded-0" value="{{old('attshow')}}" >                                        
                                        @foreach($attshows as $attshow)
                                            <option value="{{$attshow->id}}" {{old('attshow') == $tag->id ? 'selected' : ''}}>{{$attshow->name}}</option>
                                        @endforeach
                                    </select>
                                </div> 

                                <div class="col-md-3 form-group mb-3">
                                    <label for="status_id">Status<span class="text-danger">*</span></label>                                    
                                    <select name="status_id" id="status_id" class="form-control form-control-sm rounded-0" value="{{old('status_id')}}" >                                        
                                        @foreach($statuses as $status)
                                            <option value="{{$status->id}}" {{old('status') == $tag->id ? 'selected' : ''}}>{{$status->name}}</option>
                                        @endforeach
                                    </select>
                                </div>  

                                <div class="col-md-12 d-flex justify-content-end">                            
                                    <a href="{{route('posts.index')}}" class="btn btn-secondary btn-sm rounded-0">Cancel</a>
                                    <button type="submit" class="btn btn-primary btn-sm rounded-0 ms-3" >Submit</button>
                                </div>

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
        

        






